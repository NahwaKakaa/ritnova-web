<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Support\AboutContent;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/** Halaman publik Tentang RITNOVA, Catatan Founder, dan media foto yang diunggah admin. */
class AboutController extends Controller
{
    public function index(): View
    {
        $content = AboutContent::current();
        $visible = AboutContent::visibleSections($content);

        $links = collect([
            'LinkedIn' => $content['about_founder_linkedin'] ?? '',
            'Google Scholar' => $content['about_founder_scholar'] ?? '',
            'ResearchGate' => $content['about_founder_researchgate'] ?? '',
        ])->filter(fn (string $url) => trim($url) !== '')->all();

        $settings = SiteSetting::current();

        return view('about.index', [
            'mode' => $content['about_mode'] ?? 'brand',
            'content' => $content,
            'visible' => $visible,
            'founder' => [
                'name' => $content['about_founder_name'],
                'role' => $content['about_founder_role'],
                'focus' => $content['about_founder_focus'],
                'affiliation' => $content['about_founder_affiliation'],
                'photoUrl' => AboutContent::photoUrl($content['about_founder_photo'] ?? null),
                'bioParagraphs' => AboutContent::paragraphs($content['about_founder_bio']),
                'links' => $links,
            ],
            'programParagraphs' => AboutContent::paragraphs($content['about_program_body']),
            'programPhotoUrl' => AboutContent::photoUrl($content['about_program_photo'] ?? null),
            'noteTeaserParagraphs' => array_slice(AboutContent::paragraphs($content['about_note_body']), 0, 2),
            'showAcknowledgements' => ($content['about_show_acknowledgements'] ?? '0') === '1',
            'contacts' => [
                'researcher' => $settings['contact_researcher'] ?? null,
                'technical' => $settings['contact_technical'] ?? null,
            ],
        ]);
    }

    public function foundersNote(): View
    {
        $content = AboutContent::current();
        $visible = AboutContent::visibleSections($content);

        // Pembatasan di sisi server untuk mode Research atau saat section note tidak berstatus published.
        if (! ($visible['note'] ?? false)) {
            abort(404);
        }

        return view('about.founders-note', [
            'content' => $content,
            'notePhotoUrl' => AboutContent::photoUrl($content['about_note_photo'] ?? null),
            'noteParagraphs' => AboutContent::paragraphs($content['about_note_body']),
            'founderName' => $content['about_founder_name'],
        ]);
    }

    public function media(string $file): BinaryFileResponse
    {
        $safe = basename($file);
        $path = Storage::disk('public')->path('about/'.$safe);

        if (! is_file($path)) {
            abort(404);
        }

        return response()->file($path, [
            'Cache-Control' => 'public, max-age=604800',
        ]);
    }
}

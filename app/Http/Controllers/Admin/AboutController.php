<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\SiteSetting;
use App\Support\AboutContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/** Pengelolaan halaman Tentang RITNOVA, profil & foto founder, serta mode publikasi RCT. */
class AboutController extends Controller
{
    public function index(): View
    {
        return view('admin.about.index', [
            'values' => AboutContent::current(),
            'sections' => AboutContent::sectionLabels(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $sectionRules = [];
        foreach (array_keys(AboutContent::sectionLabels()) as $section) {
            $sectionRules['about_section_'.$section] = ['required', 'in:published,hidden'];
        }

        $data = $request->validate(array_merge([
            'about_mode' => ['required', 'in:brand,research'],
            'about_show_acknowledgements' => ['nullable', 'boolean'],
            'about_acknowledgements_text' => ['nullable', 'string', 'max:2000'],

            'about_hero_title' => ['required', 'string', 'max:255'],
            'about_hero_subtitle' => ['required', 'string', 'max:500'],

            'about_program_title' => ['required', 'string', 'max:255'],
            'about_program_body' => ['required', 'string', 'max:5000'],

            'about_founder_name' => ['required', 'string', 'max:255'],
            'about_founder_role' => ['required', 'string', 'max:255'],
            'about_founder_focus' => ['required', 'string', 'max:255'],
            'about_founder_affiliation' => ['required', 'string', 'max:255'],
            'about_founder_bio' => ['required', 'string', 'max:5000'],
            'about_founder_linkedin' => ['nullable', 'url:https,http', 'max:500'],
            'about_founder_scholar' => ['nullable', 'url:https,http', 'max:500'],
            'about_founder_researchgate' => ['nullable', 'url:https,http', 'max:500'],

            'about_note_title' => ['required', 'string', 'max:255'],
            'about_note_subtitle' => ['required', 'string', 'max:255'],
            'about_note_body' => ['required', 'string', 'max:12000'],

            'about_closing_title' => ['required', 'string', 'max:255'],
            'about_closing_body' => ['required', 'string', 'max:2000'],

            'founder_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'note_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'program_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'reset_founder_photo' => ['nullable', 'boolean'],
            'reset_note_photo' => ['nullable', 'boolean'],
            'reset_program_photo' => ['nullable', 'boolean'],
        ], $sectionRules), [
            'about_founder_linkedin.url' => 'Tautan LinkedIn harus diawali http:// atau https://.',
            'about_founder_scholar.url' => 'Tautan Google Scholar harus diawali http:// atau https://.',
            'about_founder_researchgate.url' => 'Tautan ResearchGate harus diawali http:// atau https://.',
            'founder_photo.image' => 'Foto founder harus berupa gambar (JPG, PNG, atau WEBP).',
            'note_photo.image' => 'Foto Catatan Founder harus berupa gambar (JPG, PNG, atau WEBP).',
            'program_photo.image' => 'Gambar Who We Are harus berupa gambar (JPG, PNG, atau WEBP).',
        ]);

        $old = AboutContent::current();
        $new = [];

        foreach (array_keys($old) as $key) {
            if (in_array($key, ['about_founder_photo', 'about_note_photo', 'about_program_photo'], true)) {
                continue;
            }
            if ($key === 'about_show_acknowledgements') {
                $new[$key] = $request->boolean('about_show_acknowledgements') ? '1' : '0';
                continue;
            }
            $new[$key] = trim((string) ($data[$key] ?? ''));
        }

        $new['about_founder_photo'] = $this->handlePhotoUpload(
            $request,
            'founder_photo',
            'reset_founder_photo',
            $old['about_founder_photo'],
            'images/syabil-gema-syuhada.jpg',
            'founder'
        );

        $new['about_note_photo'] = $this->handlePhotoUpload(
            $request,
            'note_photo',
            'reset_note_photo',
            $old['about_note_photo'],
            'images/syabil-founders-note.jpg',
            'founders-note'
        );

        $new['about_program_photo'] = $this->handlePhotoUpload(
            $request,
            'program_photo',
            'reset_program_photo',
            $old['about_program_photo'],
            'images/orbit-sirkadian-manusia-teknologi.jpg',
            'program'
        );

        foreach ($new as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        $changed = array_keys(array_diff_assoc($new, $old));
        if ($changed) {
            AuditLog::record(
                'about_settings_updated',
                null,
                array_intersect_key($old, array_flip($changed)),
                array_intersect_key($new, array_flip($changed))
            );
        }

        return back()->with('status', 'Halaman Tentang & profil founder berhasil disimpan.');
    }

    private function handlePhotoUpload(
        Request $request,
        string $fileField,
        string $resetField,
        string $currentPath,
        string $defaultPath,
        string $prefix
    ): string {
        if ($request->hasFile($fileField)) {
            $file = $request->file($fileField);
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = $prefix.'-'.now()->format('YmdHis').'-'.substr(md5((string) random_int(1, 999999)), 0, 6).'.'.$ext;
            $file->storeAs('about', $filename, 'public');
            $this->deleteStoredPhotoIfCustom($currentPath);

            return AboutContent::MEDIA_PREFIX.$filename;
        }

        if ($request->boolean($resetField)) {
            $this->deleteStoredPhotoIfCustom($currentPath);

            return $defaultPath;
        }

        return $currentPath;
    }

    private function deleteStoredPhotoIfCustom(string $path): void
    {
        if (! str_starts_with($path, AboutContent::MEDIA_PREFIX)) {
            return;
        }

        $file = basename(substr($path, strlen(AboutContent::MEDIA_PREFIX)));
        Storage::disk('public')->delete('about/'.$file);
    }
}

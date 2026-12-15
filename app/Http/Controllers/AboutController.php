<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\View\View;

/** Halaman publik Tentang RITNOVA dan Catatan Founder sesuai TOR v1.0. */
class AboutController extends Controller
{
    public function index(): View
    {
        $visible = $this->visibleSections();
        $founder = config('ritnova.about.founder', []);
        $links = collect($founder['links'] ?? [])
            ->filter(fn (?string $url) => $url !== null && trim($url) !== '')
            ->all();

        $settings = SiteSetting::current();

        return view('about.index', [
            'mode' => $this->mode(),
            'visible' => $visible,
            'founder' => array_merge($founder, ['links' => $links]),
            'showAcknowledgements' => (bool) config('ritnova.about.show_acknowledgements', false),
            'contacts' => [
                'researcher' => $settings['contact_researcher'] ?? null,
                'technical' => $settings['contact_technical'] ?? null,
            ],
        ]);
    }

    public function foundersNote(): View
    {
        $visible = $this->visibleSections();

        // Pembatasan di sisi server untuk mode Research atau saat section note tidak berstatus published.
        if (! ($visible['note'] ?? false)) {
            abort(404);
        }

        return view('about.founders-note', [
            'founder' => config('ritnova.about.founder', []),
        ]);
    }

    private function mode(): string
    {
        $mode = config('ritnova.about.mode', 'brand');

        return in_array($mode, ['research', 'brand'], true) ? $mode : 'brand';
    }

    /** @return array<string, bool> */
    private function visibleSections(): array
    {
        $configured = config('ritnova.about.sections', []);
        $isResearch = $this->mode() === 'research';

        $visible = [];
        foreach ($configured as $key => $status) {
            $isPublished = $status === 'published';
            if ($isResearch && in_array($key, ['change', 'note'], true)) {
                $isPublished = false;
            }
            $visible[$key] = $isPublished;
        }

        return $visible;
    }
}

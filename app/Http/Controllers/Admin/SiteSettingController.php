<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Info penelitian (Beranda kelompok pembanding) dan kontak di halaman Bantuan dan Informasi. */
class SiteSettingController extends Controller
{
    public function index(): View
    {
        return view('admin.settings.index', ['values' => SiteSetting::current()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'study_title' => ['nullable', 'string', 'max:255'],
            'study_summary' => ['nullable', 'string', 'max:2000'],
            'guide_url' => ['nullable', 'url:https,http', 'max:500'],
            'contact_technical' => ['nullable', 'string', 'max:500'],
            'contact_researcher' => ['nullable', 'string', 'max:500'],
            'health_help' => ['nullable', 'string', 'max:1000'],
        ], ['guide_url.url' => 'Tautan panduan harus diawali http:// atau https://.']);

        foreach (array_keys(SiteSetting::FIELDS) as $key) {
            $value = trim((string) ($data[$key] ?? ''));
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value === '' ? null : $value]);
        }

        return back()->with('status', 'Info dan kontak peserta disimpan.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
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

        $old = SiteSetting::current();
        $new = [];
        foreach (array_keys(SiteSetting::FIELDS) as $key) {
            $value = trim((string) ($data[$key] ?? ''));
            $new[$key] = $value === '' ? null : $value;
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $new[$key]]);
        }
        $changed = array_keys(array_diff_assoc(array_map('strval', $new), array_map('strval', $old)));
        if ($changed) {
            AuditLog::record('site_settings_updated', null, array_intersect_key($old, array_flip($changed)), array_intersect_key($new, array_flip($changed)));
        }

        return back()->with('status', 'Info dan kontak peserta disimpan.');
    }
}

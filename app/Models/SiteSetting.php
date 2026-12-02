<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;

/** Teks yang diatur admin: info penelitian dan kontak di halaman Bantuan. */
class SiteSetting extends Model
{
    use Auditable;

    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];

    /** Kunci yang boleh diatur, dengan label untuk form admin. */
    public const FIELDS = [
        'study_title' => 'Judul penelitian',
        'study_summary' => 'Ringkasan penelitian untuk peserta',
        'guide_url' => 'Tautan panduan penggunaan website',
        'contact_technical' => 'Kontak bantuan teknis',
        'contact_researcher' => 'Kontak peneliti',
        'health_help' => 'Informasi bantuan bila ada keluhan kesehatan tidur',
    ];

    public static function get(string $key): ?string
    {
        $value = static::find($key)?->value;

        return $value === null || trim($value) === '' ? null : $value;
    }

    /** @return array<string, string|null> */
    public static function current(): array
    {
        $rows = static::pluck('value', 'key');

        return collect(self::FIELDS)->mapWithKeys(fn ($label, $key) => [$key => ($v = $rows[$key] ?? null) !== null && trim($v) !== '' ? $v : null])->all();
    }
}

<?php

namespace App\Support;

use App\Models\AuditLog;

/**
 * Label audit log yang bisa dibaca peneliti.
 */
final class AuditLabel
{
    public const ACTIONS = [
        'login' => 'Masuk',
        'consent_withdrawn' => 'Persetujuan ditarik',
        'consent_published' => 'Dokumen persetujuan diterbitkan',
        'export_dataset' => 'Ekspor dataset',
        'export_reminders' => 'Ekspor target pengingat',
        'group_assigned' => 'Kelompok ditetapkan',
        'participant_status' => 'Status peserta diubah',
        'participants_imported' => 'Impor peserta',
        'participant_code_changed' => 'Kode peserta diubah',
        'participant_deleted' => 'Peserta dihapus',
        'password_changed' => 'Kata sandi diganti',
        'password_reset' => 'Kata sandi dibuat ulang',
        'schedule_regenerated' => 'Jadwal standar dibuat ulang',
        'windows_defaulted' => 'Jendela pengukuran diisi jadwal standar',
        'site_settings_updated' => 'Info dan kontak peserta diubah',
        'article_schedule_updated' => 'Jadwal rilis artikel pembanding diubah',
        'participants_bulk_deleted' => 'Peserta dihapus massal',
        'instrument_installed' => 'Instrumen dipasang dari berkas data',
        'quiz_updated' => 'Butir cek pemahaman diubah',
        'instrument_items_updated' => 'Butir instrumen diubah',
        'instrument_deleted' => 'Instrumen dihapus',
        'scores_recomputed' => 'Skor dihitung ulang',
        'staff_created' => 'Akun tim dibuat',
        'staff_status' => 'Status akun tim diubah',
        'created' => 'Dibuat',
        'updated' => 'Diubah',
        'deleted' => 'Dihapus',
    ];

    public const OBJECTS = [
        'SleepDiary' => 'catatan tidur',
        'SessionProgress' => 'progres sesi',
        'LearningSession' => 'konten sesi',
        'CohortSessionSchedule' => 'jadwal sesi',
        'AssessmentWindow' => 'jendela pengukuran',
        'AssessmentResponse' => 'pengukuran',
        'Consent' => 'persetujuan',
        'ConsentVersion' => 'dokumen persetujuan',
        'Cohort' => 'kohort',
        'Goal' => 'target',
        'WeeklyReflection' => 'refleksi',
        'Instrument' => 'instrumen',
        'User' => 'akun',
        'Faq' => 'FAQ',
    ];

    public static function object(?string $type): ?string
    {
        return $type ? (self::OBJECTS[class_basename($type)] ?? class_basename($type)) : null;
    }

    public static function action(AuditLog $log): string
    {
        $label = self::ACTIONS[$log->action] ?? $log->action;
        $object = self::object($log->auditable_type);

        return in_array($log->action, ['created', 'updated', 'deleted'], true) && $object
            ? ucfirst($object).' '.mb_strtolower($label)
            : $label;
    }
}

<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Participant;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('landing');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/about/founders-note', [AboutController::class, 'foundersNote'])->name('about.founders-note');
Route::get('/about/media/{file}', [AboutController::class, 'media'])->where('file', '[A-Za-z0-9._-]+')->name('about.media');

// Simulator SJL (slider) — tanpa menyimpan data; dipakai di landing & SJL Check.
Route::post('/sjl/simulasi', \App\Http\Controllers\SjlSimulatorController::class)->middleware('throttle:90,1')->name('sjl.simulate');

// --- Autentikasi ---
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [LoginController::class, 'show'])->name('login');
    Route::post('/masuk', [LoginController::class, 'store'])->middleware('throttle:10,1');
});
Route::post('/keluar', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// PDF informasi studi untuk dokumen persetujuan (peserta: hanya versi terbit).
Route::get('/dokumen-persetujuan/{version}', [Admin\ConsentVersionController::class, 'document'])->middleware('auth')->name('consent.document');

// --- Peserta ---
Route::middleware(['auth', 'role:participant'])->group(function () {
    // Layar 03: consent wajib sebelum fitur lain.
    Route::get('/persetujuan', [Participant\ConsentController::class, 'show'])->name('consent.show');
    Route::post('/persetujuan', [Participant\ConsentController::class, 'store'])->name('consent.store');

    Route::middleware('consented')->group(function () {
        // Layar 04: onboarding & baseline T0.
        Route::get('/persiapan', [Participant\OnboardingController::class, 'show'])->name('onboarding');
        Route::post('/persiapan/profil', [Participant\OnboardingController::class, 'saveProfile'])->name('onboarding.profile');
        Route::post('/persiapan/skrining', [Participant\OnboardingController::class, 'saveScreening'])->name('onboarding.screening');
        Route::post('/persiapan/selesai', [Participant\OnboardingController::class, 'complete'])->name('onboarding.complete');

        // Layar 05: dashboard.
        Route::get('/beranda', Participant\DashboardController::class)->name('dashboard');
        Route::get('/menu', [Participant\AccountController::class, 'menu'])->name('menu');

        // Layar 08–09: Sleep Tracker (kedua kelompok, sesuai protokol).
        Route::get('/catatan-tidur', [Participant\DiaryController::class, 'index'])->name('diary.index');
        Route::get('/catatan-tidur/baru', [Participant\DiaryController::class, 'create'])->name('diary.create');
        Route::post('/catatan-tidur', [Participant\DiaryController::class, 'store'])->name('diary.store');
        Route::get('/catatan-tidur/{diary}/ubah', [Participant\DiaryController::class, 'edit'])->name('diary.edit');
        Route::put('/catatan-tidur/{diary}', [Participant\DiaryController::class, 'update'])->name('diary.update');

        // Layar 15: pengukuran T0/T1/T2 (kedua kelompok).
        Route::get('/pengukuran', [Participant\AssessmentController::class, 'index'])->name('assessments.index');
        Route::get('/pengukuran/{phase}/{instrument:code}', [Participant\AssessmentController::class, 'show'])->name('assessments.show');
        Route::post('/pengukuran/{phase}/{instrument:code}', [Participant\AssessmentController::class, 'store'])->name('assessments.store');

        // Layar 16: pengingat & notifikasi web.
        Route::get('/notifikasi', [Participant\NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifikasi/baca-semua', [Participant\NotificationController::class, 'markAllRead'])->name('notifications.read');
        Route::get('/pengingat', [Participant\AccountController::class, 'reminders'])->name('reminders.edit');
        Route::put('/pengingat', [Participant\AccountController::class, 'updateReminders'])->name('reminders.update');

        // Layar 17: bantuan, privasi, profil.
        Route::get('/bantuan', [Participant\AccountController::class, 'help'])->name('help');
        Route::get('/profil', [Participant\AccountController::class, 'profile'])->name('profile');
        Route::put('/profil/kata-sandi', [Participant\AccountController::class, 'updatePassword'])->name('profile.password');
        Route::post('/persetujuan/tarik', [Participant\ConsentController::class, 'withdraw'])->name('consent.withdraw');

        // Edukasi kesehatan tidur standar: hanya kelompok pembanding.
        Route::middleware('group:comparison')->group(function () {
            Route::get('/edukasi', [Participant\EducationController::class, 'index'])->name('education.index');
            Route::get('/edukasi/{article:week}', [Participant\EducationController::class, 'show'])->name('education.show')->whereNumber('article');
            Route::post('/edukasi/{article:week}/aktif', [Participant\EducationController::class, 'heartbeat'])->name('education.heartbeat')->whereNumber('article')->middleware('throttle:20,1');
            Route::post('/edukasi/{article:week}/selesai', [Participant\EducationController::class, 'complete'])->name('education.complete')->whereNumber('article');
        });

        // Konten intervensi: hanya kelompok intervensi.
        Route::middleware('group:intervention')->group(function () {
            // Layar 06, 07, 19, 20.
            Route::get('/belajar', [Participant\LearningController::class, 'index'])->name('learning.index');
            Route::get('/belajar/{session:number}', [Participant\LearningController::class, 'show'])->name('learning.show');
            Route::post('/belajar/{session:number}/media', [Participant\LearningController::class, 'trackMedia'])->name('learning.media');
            Route::post('/belajar/{session:number}/kuis', [Participant\LearningController::class, 'submitQuiz'])->name('learning.quiz');
            Route::post('/belajar/{session:number}/aksi', [Participant\LearningController::class, 'submitAction'])->name('learning.action');
            Route::post('/belajar/{session:number}/selesai', [Participant\LearningController::class, 'complete'])->name('learning.complete');

            // Layar 10–11: SJL Check.
            Route::get('/sjl-check', [Participant\SjlController::class, 'show'])->name('sjl');
            Route::post('/sjl-check', [Participant\SjlController::class, 'calculate'])->name('sjl.calculate');

            // Layar 18 + 14: progres sesi & insights.
            Route::get('/progres', Participant\ProgressController::class)->name('progress');

            // Layar 12–13: goals & refleksi mingguan.
            Route::get('/target', [Participant\GoalController::class, 'index'])->name('goals.index');
            Route::post('/target', [Participant\GoalController::class, 'store'])->name('goals.store');
            Route::patch('/target/{goal}', [Participant\GoalController::class, 'review'])->name('goals.review');
            Route::get('/refleksi', [Participant\ReflectionController::class, 'index'])->name('reflection.index');
            Route::post('/refleksi', [Participant\ReflectionController::class, 'store'])->name('reflection.store');
        });
    });
});

// --- Peneliti / Admin ---
// Peneliti: melihat, mengelola konten sesi, dan mengekspor data.
// Admin: semua itu ditambah perubahan yang memengaruhi protokol (peserta, kelompok, jadwal, akses).
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:researcher,admin'])->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    Route::get('/peserta', [Admin\ParticipantController::class, 'index'])->name('participants.index');
    Route::get('/peserta/{participant}', [Admin\ParticipantController::class, 'show'])->name('participants.show')->whereNumber('participant');

    Route::get('/skrining', Admin\ScreeningController::class)->name('screening.index');
    Route::get('/paparan', [Admin\ExposureController::class, 'index'])->name('exposure.index');
    Route::get('/pengukuran', [Admin\MeasurementController::class, 'index'])->name('measurements.index');
    Route::get('/kualitas-diary', [Admin\DiaryQualityController::class, 'index'])->name('diary-quality.index');

    Route::get('/konten', [Admin\ContentController::class, 'index'])->name('content.index');
    Route::get('/konten/{learningSession}', [Admin\ContentController::class, 'edit'])->name('content.edit');
    Route::put('/konten/{learningSession}', [Admin\ContentController::class, 'update'])->name('content.update');

    Route::get('/jadwal', [Admin\ScheduleController::class, 'index'])->name('schedule.index');

    Route::get('/artikel', [Admin\ArticleController::class, 'index'])->name('articles.index');
    Route::get('/artikel/keterbacaan', [Admin\ArticleController::class, 'reads'])->name('articles.reads');
    Route::get('/artikel/{article}', [Admin\ArticleController::class, 'edit'])->name('articles.edit')->whereNumber('article');
    Route::put('/artikel/{article}', [Admin\ArticleController::class, 'update'])->name('articles.update')->whereNumber('article');

    Route::get('/info-kontak', [Admin\SiteSettingController::class, 'index'])->name('settings.index');
    Route::put('/info-kontak', [Admin\SiteSettingController::class, 'update'])->name('settings.update');

    Route::get('/instrumen', [Admin\InstrumentController::class, 'index'])->name('instruments.index');
    Route::get('/instrumen/baru', [Admin\InstrumentController::class, 'create'])->name('instruments.create');
    Route::post('/instrumen', [Admin\InstrumentController::class, 'store'])->name('instruments.store');
    Route::get('/instrumen/{instrument}', [Admin\InstrumentController::class, 'edit'])->name('instruments.edit');
    Route::put('/instrumen/{instrument}', [Admin\InstrumentController::class, 'update'])->name('instruments.update');
    Route::post('/instrumen/{instrument}/duplikat', [Admin\InstrumentController::class, 'duplicate'])->name('instruments.duplicate');
    Route::post('/instrumen/{instrument}/hitung-ulang', [Admin\InstrumentController::class, 'recompute'])->name('instruments.recompute');
    Route::delete('/instrumen/{instrument}', [Admin\InstrumentController::class, 'destroy'])->name('instruments.destroy');

    Route::get('/persetujuan', [Admin\ConsentVersionController::class, 'index'])->name('consent.index');
    Route::get('/persetujuan/{version}', [Admin\ConsentVersionController::class, 'edit'])->name('consent.edit')->whereNumber('version');

    Route::get('/faq', [Admin\FaqController::class, 'index'])->name('faq.index');
    Route::put('/faq', [Admin\FaqController::class, 'update'])->name('faq.update');

    Route::get('/tentang', [Admin\AboutController::class, 'index'])->name('about.index');
    Route::put('/tentang', [Admin\AboutController::class, 'update'])->name('about.update');

    Route::get('/ekspor', [Admin\ExportController::class, 'index'])->name('export.index');
    Route::get('/ekspor/pengingat', [Admin\ExportController::class, 'reminders'])->name('export.reminders');
    Route::get('/ekspor/semua.xlsx', [Admin\ExportController::class, 'workbook'])->name('export.workbook');
    Route::get('/ekspor/kamus-data', [Admin\ExportController::class, 'dictionary'])->name('export.dictionary');
    Route::get('/ekspor/{dataset}', [Admin\ExportController::class, 'download'])->name('export.download');

    Route::get('/audit', [Admin\AuditLogController::class, 'index'])->name('audit.index');

    Route::middleware('role:admin')->group(function () {
        Route::post('/peserta/impor', [Admin\ParticipantController::class, 'import'])->name('participants.import');
        Route::patch('/peserta/{participant}/kelompok', [Admin\ParticipantController::class, 'updateGroup'])->name('participants.group');
        Route::post('/peserta/{participant}/kata-sandi', [Admin\ParticipantController::class, 'resetPassword'])->name('participants.password');
        Route::patch('/peserta/{participant}/status', [Admin\ParticipantController::class, 'updateStatus'])->name('participants.status');
        Route::patch('/peserta/{participant}/kode', [Admin\ParticipantController::class, 'updateCode'])->name('participants.code');
        Route::post('/peserta/hapus', [Admin\ParticipantController::class, 'reviewBulkDelete'])->name('participants.bulk-review');
        Route::delete('/peserta/hapus', [Admin\ParticipantController::class, 'bulkDestroy'])->name('participants.bulk-destroy');
        Route::delete('/peserta/{participant}', [Admin\ParticipantController::class, 'destroy'])->name('participants.destroy');

        Route::put('/jadwal', [Admin\ScheduleController::class, 'update'])->name('schedule.update');
        Route::put('/artikel-jadwal', [Admin\ArticleController::class, 'updateSchedule'])->name('articles.schedule');
        Route::post('/jadwal/standar', [Admin\ScheduleController::class, 'regenerate'])->name('schedule.regenerate');
        Route::put('/pengukuran/jendela', [Admin\MeasurementController::class, 'updateWindows'])->name('measurements.windows');
        Route::post('/pengukuran/jendela/standar', [Admin\MeasurementController::class, 'defaultWindows'])->name('measurements.windows.defaults');

        Route::get('/persetujuan/baru', [Admin\ConsentVersionController::class, 'create'])->name('consent.create');
        Route::post('/persetujuan', [Admin\ConsentVersionController::class, 'store'])->name('consent.store');
        Route::put('/persetujuan/{version}', [Admin\ConsentVersionController::class, 'update'])->name('consent.update');
        Route::post('/persetujuan/{version}/terbitkan', [Admin\ConsentVersionController::class, 'publish'])->name('consent.publish');
        Route::delete('/persetujuan/{version}', [Admin\ConsentVersionController::class, 'destroy'])->name('consent.destroy');

        Route::get('/akses', [Admin\StaffController::class, 'index'])->name('staff.index');
        Route::post('/akses', [Admin\StaffController::class, 'store'])->name('staff.store');
        Route::post('/akses/{staff}/kata-sandi', [Admin\StaffController::class, 'resetPassword'])->name('staff.password');
        Route::patch('/akses/{staff}/status', [Admin\StaffController::class, 'updateStatus'])->name('staff.status');
    });
});

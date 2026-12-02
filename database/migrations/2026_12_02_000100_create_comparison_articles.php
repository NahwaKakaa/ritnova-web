<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Edukasi kesehatan tidur standar untuk kelompok pembanding (permintaan peneliti, 30 Nov 2026).
        Schema::create('comparison_articles', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('week')->unique();   // 1..4, rilis Senin minggu ke-n
            $table->string('title');
            $table->longText('body')->nullable();             // diisi peneliti; kosong = belum siap
            $table->string('read_estimate', 30)->default('7–10 menit');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
        });

        Schema::create('comparison_article_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('comparison_article_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('version');
            $table->string('title');
            $table->longText('body')->nullable();
            $table->foreignId('edited_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->nullable();
            $table->unique(['comparison_article_id', 'version']);
        });

        // Jadwal rilis per kohort; tanpa baris = jadwal standar (Senin minggu ke-n, 19.00).
        Schema::create('cohort_article_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cohort_id')->constrained()->cascadeOnDelete();
            $table->foreignId('comparison_article_id')->constrained()->cascadeOnDelete();
            $table->timestamp('release_at');
            $table->timestamps();
            $table->unique(['cohort_id', 'comparison_article_id']);
        });

        // Log akses artikel per peserta.
        Schema::create('article_reads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('comparison_article_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('version_opened');
            $table->timestamp('first_opened_at');
            $table->timestamp('last_opened_at');
            $table->unsignedInteger('open_count')->default(1);
            $table->unsignedInteger('active_seconds')->default(0); // waktu halaman aktif dibuka
            $table->timestamp('completed_at')->nullable();
            $table->unsignedInteger('completed_version')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'comparison_article_id']);
        });

        // Teks yang bisa diubah admin: info penelitian dan kontak bantuan.
        Schema::create('site_settings', function (Blueprint $table) {
            $table->string('key', 60)->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        $now = now();
        DB::table('comparison_articles')->insert(collect([
            1 => 'Mengenal Kesehatan Tidur dan Social Jetlag',
            2 => 'Faktor yang Memengaruhi Pola Tidur',
            3 => 'Pentingnya Tidur bagi Kesehatan',
            4 => 'Prinsip Dasar Kebiasaan Tidur Sehat',
        ])->map(fn ($title, $week) => ['week' => $week, 'title' => $title, 'body' => null, 'read_estimate' => '7–10 menit', 'version' => 1, 'created_at' => $now, 'updated_at' => $now])->values()->all());
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('article_reads');
        Schema::dropIfExists('cohort_article_schedules');
        Schema::dropIfExists('comparison_article_versions');
        Schema::dropIfExists('comparison_articles');
    }
};

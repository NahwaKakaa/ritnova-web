<?php

namespace Tests\Feature;

use App\Models\ArticleRead;
use App\Models\ComparisonArticle;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\Concerns\CreatesParticipants;
use Tests\TestCase;

/** Dashboard kelompok pembanding (spesifikasi peneliti, 30 Nov 2026). */
class ComparisonEducationTest extends TestCase
{
    use CreatesParticipants, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function week1(): ComparisonArticle
    {
        $a = ComparisonArticle::where('week', 1)->firstOrFail();
        $a->update(['body' => "Paragraf pertama.\n\n## Subjudul\n\n<script>alert(1)</script>"]);

        return $a->fresh();
    }

    public function test_four_articles_exist_with_monday_release(): void
    {
        $this->assertSame([1, 2, 3, 4], ComparisonArticle::orderBy('week')->pluck('week')->all());
        $user = $this->participant('comparison');
        $start = $user->cohort->starts_on;

        $at = ComparisonArticle::where('week', 2)->first()->releaseAtFor($user->cohort);
        $this->assertTrue($at->isMonday());
        $this->assertSame('19:00', $at->format('H:i'));
        $this->assertSame($start->copy()->startOfWeek(Carbon::MONDAY)->addWeek()->toDateString(), $at->toDateString());
    }

    public function test_comparison_reads_article_and_access_is_logged_with_version(): void
    {
        $article = $this->week1();
        $user = $this->participant('comparison');
        Carbon::setTestNow($article->releaseAtFor($user->cohort)->addHour());

        $this->actingAs($user)->get('/edukasi')->assertOk()->assertSee('Mengenal Kesehatan Tidur dan Social Jetlag')->assertSee('Belum terbit');
        $this->actingAs($user)->get('/edukasi/1')->assertOk()->assertSee('Tandai Sudah Dibaca')
            ->assertSee('Subjudul</h2>', false)->assertDontSee('<script>alert(1)</script>', false);
        $this->actingAs($user)->get('/edukasi/2')->assertNotFound();

        $this->actingAs($user)->postJson('/edukasi/1/aktif', ['seconds' => 15])->assertOk();
        $this->actingAs($user)->postJson('/edukasi/1/aktif', ['seconds' => 9999])->assertOk();
        $this->actingAs($user)->post('/edukasi/1/selesai')->assertRedirect(route('education.index'));

        $read = ArticleRead::where('user_id', $user->id)->firstOrFail();
        $this->assertSame(45, $read->active_seconds);
        $this->assertSame($article->version, $read->version_opened);
        $this->assertSame($article->version, $read->completed_version);
        $this->assertNotNull($read->completed_at);
        Carbon::setTestNow();
    }

    public function test_intervention_cannot_open_articles_and_comparison_cannot_open_intervention(): void
    {
        $this->week1();
        $intervention = $this->participant('intervention');
        $comparison = $this->participant('comparison');

        $this->actingAs($intervention)->get('/edukasi')->assertNotFound();
        $this->actingAs($intervention)->get('/edukasi/1')->assertNotFound();
        foreach (['/belajar', '/belajar/1', '/sjl-check', '/progres', '/target', '/refleksi'] as $url) {
            $this->actingAs($comparison)->get($url)->assertNotFound();
        }
    }

    public function test_comparison_diary_is_neutral_and_menu_matches_spec(): void
    {
        $user = $this->participant('comparison');
        $user->sleepDiaries()->create(['diary_date' => now()->subDay()->toDateString(), 'day_type' => 'workday', 'status' => 'complete',
            'sleep_onset' => now()->subDay()->setTime(23, 30), 'sleep_offset' => now()->setTime(6, 15)]);

        $this->actingAs($user)->get('/catatan-tidur')->assertOk()
            ->assertSee('Riwayat pencatatan')->assertSee('06.15')
            ->assertDontSee('Tujuh malam terakhir')->assertDontSee('SJL');
        $this->actingAs($user)->get('/beranda')->assertOk()
            ->assertSee('Edukasi Tidur')->assertSee('Catatan Tidur')->assertSee('Pengukuran')->assertSee('Bantuan')
            ->assertSee('Informasi penelitian')->assertDontSee('SJL Check')->assertDontSee('Belajar');
    }

    public function test_admin_edits_article_with_versioning_and_monitors_reads(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();
        $article = ComparisonArticle::where('week', 3)->first();

        $this->actingAs($admin)->put('/admin/artikel/'.$article->id, ['title' => $article->title, 'read_estimate' => '7–10 menit', 'body' => 'Isi versi baru.'])
            ->assertRedirect();
        $this->assertSame(2, $article->fresh()->version);
        $this->assertSame([2, 1], $article->versions()->pluck('version')->all());

        $this->actingAs($admin)->put('/admin/artikel/'.$article->id, ['title' => $article->title, 'read_estimate' => '8 menit', 'body' => 'Isi versi baru.']);
        $this->assertSame(2, $article->fresh()->version);

        $this->actingAs($admin)->get('/admin/artikel')->assertOk()->assertSee('Jadwal rilis');
        $this->actingAs($admin)->get('/admin/artikel/keterbacaan')->assertOk()->assertSee('Log akses');
        $this->actingAs($admin)->put('/admin/artikel-jadwal', ['release' => [$article->id => '2027-01-11T08:00']])->assertRedirect();
        $this->assertSame('2027-01-11 08:00', $article->fresh()->releaseAtFor(\App\Models\Cohort::first())->format('Y-m-d H:i'));
    }

    public function test_settings_show_on_help_page_and_export_has_article_reads(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();
        $this->actingAs($admin)->put('/admin/info-kontak', ['contact_technical' => 'WA 0812-0000-0000 (Nahwa)', 'guide_url' => 'bukan-url'])->assertSessionHasErrors('guide_url');
        $this->actingAs($admin)->put('/admin/info-kontak', ['contact_technical' => 'WA 0812-0000-0000', 'health_help' => 'Hubungi Puskesmas kampus.'])->assertSessionHasNoErrors();
        $this->assertSame('WA 0812-0000-0000', SiteSetting::get('contact_technical'));

        $user = $this->participant('comparison');
        $this->actingAs($user)->get('/bantuan')->assertOk()->assertSee('Bantuan dan Informasi')->assertSee('WA 0812-0000-0000')
            ->assertSee('Panduan penggunaan')->assertDontSee('Mengapa data belum cukup untuk SJL?');

        $this->actingAs($admin)->get('/admin/ekspor/article_reads')->assertOk();
    }
}

<?php

namespace Tests\Feature;

use App\Models\Cohort;
use App\Models\CohortSessionSchedule;
use App\Models\ConsentVersion;
use App\Models\LearningSession;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InfographicCarouselTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_save_multi_panel_infographic_urls_and_participant_sees_carousel(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::firstWhere('role', User::ROLE_ADMIN);
        $session = LearningSession::firstWhere('number', 1);

        $panelList = implode("\n", [
            '/media/sessions/s01/panel-01.jpg',
            '/media/sessions/s01/panel-02.jpg',
            '/media/sessions/s01/panel-03.jpg',
            '/media/sessions/s01/panel-04.jpg',
            '/media/sessions/s01/panel-05.jpg',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.content.update', $session), [
                'title' => $session->title,
                'objective' => $session->objective,
                'media_type' => 'infographic',
                'media_url' => $panelList,
                'media_alt_text' => 'Infografis Tiga Jam Kehidupan',
                'estimated_minutes' => 7,
                'quiz' => [
                    ['question' => 'Pertanyaan 1?', 'options' => "A\nB", 'correct' => 1],
                ],
            ])
            ->assertRedirect();

        $session->refresh();
        $this->assertCount(5, $session->panelUrls());

        // Buka jadwal sesi 1 untuk peserta intervensi
        $cohort = Cohort::first();
        CohortSessionSchedule::where('cohort_id', $cohort->id)
            ->where('learning_session_id', $session->id)
            ->update([
                'release_at' => now()->subDay(),
                'close_at' => now()->addDays(7),
            ]);

        $participant = User::create([
            'username' => 'RV-CAROUSEL',
            'name' => 'Peserta Carousel',
            'role' => User::ROLE_PARTICIPANT,
            'cohort_id' => $cohort->id,
            'study_group' => User::GROUP_INTERVENTION,
            'password' => 'password',
            'status' => 'active',
        ]);

        $consent = ConsentVersion::first();
        $participant->consents()->create([
            'consent_version_id' => $consent->id,
            'agreed_at' => now(),
        ]);

        $this->actingAs($participant)
            ->get(route('learning.show', $session))
            ->assertOk()
            ->assertSee('data-infographic-carousel', false)
            ->assertSee('Panel 1 / 5')
            ->assertSee('/media/sessions/s01/panel-01.jpg', false)
            ->assertSee('/media/sessions/s01/panel-05.jpg', false);
    }

    public function test_admin_rejects_invalid_media_url_lines(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::firstWhere('role', User::ROLE_ADMIN);
        $session = LearningSession::firstWhere('number', 1);

        $this->actingAs($admin)
            ->put(route('admin.content.update', $session), [
                'title' => $session->title,
                'media_type' => 'infographic',
                'media_url' => "https://example.com/p1.jpg\ninvalid-path.jpg",
                'quiz' => [
                    ['question' => 'Pertanyaan 1?', 'options' => "A\nB", 'correct' => 1],
                ],
            ])
            ->assertSessionHasErrors('media_url');
    }
}

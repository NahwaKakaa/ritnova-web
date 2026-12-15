<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\AboutContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AboutPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_links_to_about(): void
    {
        $this->get(route('landing'))
            ->assertOk()
            ->assertSee(route('about'), false)
            ->assertSee('Tentang');
    }

    public function test_about_and_founders_note_render_in_brand_mode(): void
    {
        config(['ritnova.about.mode' => 'brand']);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Science, technology, and the rhythm of human life.')
            ->assertSee('From Awareness to Autonomy.')
            ->assertSee('Built on Science. Designed for Humans.')
            ->assertSee('Syabil Gema Syuhada, S.K.M.')
            ->assertSee('The Science of the Overlooked');

        $this->get(route('about.founders-note'))
            ->assertOk()
            ->assertSee('The Science of the Overlooked')
            ->assertSee('Tidur adalah salah satunya.')
            ->assertSee('Founder &amp; Research Initiator of RITNOVA', false);
    }

    public function test_research_mode_gates_change_and_founders_note_on_server(): void
    {
        config(['ritnova.about.mode' => 'research']);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Science, technology, and the rhythm of human life.')
            ->assertDontSee('From Awareness to Autonomy.')
            ->assertDontSee('Baca refleksi lengkap');

        $this->get(route('about.founders-note'))
            ->assertNotFound();
    }

    public function test_admin_can_update_about_content_founder_photo_and_mode(): void
    {
        Storage::fake('public');

        $admin = User::create([
            'username' => 'admin-test',
            'name' => 'Admin Test',
            'role' => User::ROLE_ADMIN,
            'password' => 'password',
            'status' => 'active',
        ]);
        $defaults = AboutContent::defaults();

        $payload = array_merge($defaults, [
            'about_mode' => 'brand',
            'about_founder_name' => 'Syabil Gema Syuhada, S.K.M., M.K.M.',
            'founder_photo' => UploadedFile::fake()->image('founder.jpg', 600, 800),
        ]);

        foreach (array_keys(AboutContent::sectionLabels()) as $section) {
            $payload['about_section_'.$section] = 'published';
        }

        $this->actingAs($admin)
            ->get(route('admin.about.index'))
            ->assertOk()
            ->assertSee('Profil &amp; Foto Founder', false);

        $this->actingAs($admin)
            ->put(route('admin.about.update'), $payload)
            ->assertRedirect()
            ->assertSessionHas('status');

        $current = AboutContent::current();
        $this->assertSame('Syabil Gema Syuhada, S.K.M., M.K.M.', $current['about_founder_name']);
        $this->assertStringStartsWith(AboutContent::MEDIA_PREFIX, $current['about_founder_photo']);

        $file = basename(substr($current['about_founder_photo'], strlen(AboutContent::MEDIA_PREFIX)));
        Storage::disk('public')->assertExists('about/'.$file);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Syabil Gema Syuhada, S.K.M., M.K.M.')
            ->assertSee(route('about.media', ['file' => $file]), false);

        $this->get(route('about.media', ['file' => $file]))
            ->assertOk();
    }

    public function test_participant_cannot_access_admin_about_settings(): void
    {
        $participant = User::create([
            'username' => 'peserta-test',
            'name' => 'Peserta Test',
            'role' => User::ROLE_PARTICIPANT,
            'password' => 'password',
            'status' => 'active',
        ]);

        $this->actingAs($participant)
            ->get(route('admin.about.index'))
            ->assertForbidden();
    }
}

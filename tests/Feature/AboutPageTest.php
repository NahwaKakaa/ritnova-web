<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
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
}

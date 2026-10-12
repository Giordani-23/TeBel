<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_can_be_visited_by_guest(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Belajar fokus, tanpa')
            ->assertSee('Teknologi tenang untuk atensi penuh')
            ->assertSee('Buka Ruang Fokus')
            ->assertDontSee('Pelajari Cara Kerja');
    }

    public function test_home_page_shows_user_labels_when_logged_in(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Pelajari Cara Kerja')
            ->assertSee('Buka Sesi Belajar');
    }

    public function test_about_page_can_be_visited_by_guest(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Tentang')
            ->assertSee('Jaminan Privasi')
            ->assertSee('Lokal & Privat')
            ->assertSee('Konfigurasi Sesi');
    }

    public function test_about_page_links_learn_more_from_home(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('home'))
            ->assertSee(route('about'), false);
    }

    public function test_public_pages_never_mention_the_forbidden_timer_name(): void
    {
        $forbidden = 'Pomodoro';

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee($forbidden, false);

        $this->get(route('about'))
            ->assertOk()
            ->assertDontSee($forbidden, false);
    }
}

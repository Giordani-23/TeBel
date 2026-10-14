<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SessionFlowTest extends TestCase
{
    use RefreshDatabase;

    private function settings(): array
    {
        return [
            'study_minutes' => 25,
            'break_minutes' => 5,
            'repetitions' => 4,
        ];
    }

    /** Sesi normal setelah lolos halaman aturan + mengatur timer. */
    private function readySession(): array
    {
        return [
            'study.camera_ok' => true,
            'study.settings' => $this->settings(),
        ];
    }

    public function test_guest_is_redirected_to_login_from_every_flow_page(): void
    {
        foreach (['sesi.aturan', 'sesi.gesture', 'sesi.timer', 'sesi.mulai', 'sesi.review'] as $route) {
            $this->get(route($route))->assertRedirect(route('login'));
        }

        $this->post(route('sesi.timer.store'), $this->settings())
            ->assertRedirect(route('login'));

        $this->post(route('sesi.aturan.store'))
            ->assertRedirect(route('login'));
    }

    public function test_rules_page_renders_with_camera_prompt(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('sesi.aturan'))
            ->assertOk()
            ->assertSee('Sebelum mulai, baca ini')
            ->assertSee('Kamera harus tetap aktif sepanjang sesi berlangsung.')
            ->assertSee('Mengerti, lanjut')
            ->assertSee('Data video diproses di peramban lokal')
            ->assertSee(route('sesi.aturan.store'), false)
            ->assertSee('getUserMedia', false);
    }

    public function test_rules_form_grants_camera_and_redirects_to_gesture(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('sesi.aturan.store'))
            ->assertRedirect(route('sesi.gesture'));

        $this->assertTrue(session('study.camera_ok'));
    }

    public function test_gesture_page_redirects_to_rules_without_camera(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('sesi.gesture'))
            ->assertRedirect(route('sesi.aturan'));
    }

    public function test_gesture_page_renders_all_five_gestures(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['study.camera_ok' => true])
            ->get(route('sesi.gesture'))
            ->assertOk()
            ->assertSee('Kenalan dulu sama gesture-nya')
            ->assertSee('Lompat istirahat')
            ->assertSee('Tutup notifikasi')
            ->assertSee('Sensor kamera aktif')
            ->assertSee('Siap, lanjut atur timer')
            ->assertSee('opsional');
    }

    public function test_timer_page_redirects_to_rules_without_camera(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('sesi.timer'))
            ->assertRedirect(route('sesi.aturan'));
    }

    public function test_timer_page_shows_defaults_and_estimate(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['study.camera_ok' => true])
            ->get(route('sesi.timer'))
            ->assertOk()
            ->assertSee('Atur sesi belajarmu')
            ->assertSee('Estimasi total waktu: 2 jam (termasuk istirahat)')
            ->assertSee('Mulai Belajar')
            ->assertSee('name="study_minutes"', false)
            ->assertSee('name="break_minutes"', false)
            ->assertSee('name="repetitions"', false);
    }

    public function test_timer_form_stores_settings_and_redirects_to_session(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['study.camera_ok' => true])
            ->from(route('sesi.timer'))
            ->post(route('sesi.timer.store'), [
                'study_minutes' => 50,
                'break_minutes' => 10,
                'repetitions' => 2,
            ])
            ->assertRedirect(route('sesi.mulai'));

        $this->assertSame([
            'study_minutes' => 50,
            'break_minutes' => 10,
            'repetitions' => 2,
        ], session('study.settings'));
    }

    public function test_timer_form_redirects_to_rules_without_camera(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('sesi.timer.store'), $this->settings())
            ->assertRedirect(route('sesi.aturan'));

        $this->assertNull(session('study.settings'));
    }

    public function test_timer_form_rejects_out_of_range_values(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['study.camera_ok' => true])
            ->post(route('sesi.timer.store'), [
                'study_minutes' => 300,
                'break_minutes' => 0,
                'repetitions' => 99,
            ])
            ->assertSessionHasErrors(['study_minutes', 'break_minutes', 'repetitions']);

        $this->assertNull(session('study.settings'));
    }

    public function test_session_page_redirects_to_rules_without_camera(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['study.settings' => $this->settings()])
            ->get(route('sesi.mulai'))
            ->assertRedirect(route('sesi.aturan'));
    }

    public function test_session_page_redirects_to_timer_without_settings(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['study.camera_ok' => true])
            ->get(route('sesi.mulai'))
            ->assertRedirect(route('sesi.timer'));
    }

    public function test_session_page_renders_with_settings(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession($this->readySession())
            ->get(route('sesi.mulai'))
            ->assertOk()
            ->assertSee('SESI BELAJAR AKTIF')
            ->assertSee('Repetisi')
            ->assertSee('HAND GESTURE')
            ->assertSee('Berhenti');
    }

    public function test_review_page_redirects_home_without_settings(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('sesi.review'))
            ->assertRedirect(route('home'))
            ->assertSessionHas('status');
    }

    public function test_review_page_renders_with_settings(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession($this->readySession())
            ->get(route('sesi.review'))
            ->assertOk()
            ->assertSee('Sesi selesai — ceritain yuk')
            ->assertSee('Mapel yang dipelajari')
            ->assertSee('Apa yang kamu pelajari?')
            ->assertSee('Waktu fokus')
            ->assertSee('method="POST"', false)
            ->assertSee(route('sesi.store'), false);
    }

    public function test_review_form_submits_and_redirects_home_with_flash(): void
    {
        $user = User::factory()->create();
        $startedAt = now()->subMinutes(30);

        $this->actingAs($user)
            ->withSession($this->readySession())
            ->post(route('sesi.store'), [
                'subject' => 'Algoritma Sorting',
                'notes' => 'Latihan bubble sort vs merge sort.',
                'planned_study_minutes' => 25,
                'planned_break_minutes' => 5,
                'planned_repetitions' => 4,
                'completed_repetitions' => 4,
                'study_seconds' => 6000,
                'focus_seconds' => 5400,
                'drowsy_count' => 1,
                'face_covered_count' => 0,
                'face_lost_count' => 2,
                'end_reason' => 'completed',
                'started_at' => $startedAt->toIso8601String(),
                'ended_at' => $startedAt->copy()->addSeconds(6000)->toIso8601String(),
            ])
            ->assertRedirect(route('home'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('study_sessions', [
            'user_id' => $user->id,
            'subject' => 'Algoritma Sorting',
            'focus_percent' => 90,
        ]);
    }

    public function test_no_flow_page_mentions_the_forbidden_timer_name(): void
    {
        $user = User::factory()->create();

        foreach (['sesi.aturan', 'sesi.gesture', 'sesi.timer'] as $route) {
            $this->actingAs($user)
                ->withSession(['study.camera_ok' => true])
                ->get(route($route))
                ->assertOk()
                ->assertDontSee('Pomodoro', false);
        }

        foreach (['sesi.mulai', 'sesi.review'] as $route) {
            $this->actingAs($user)
                ->withSession($this->readySession())
                ->get(route($route))
                ->assertOk()
                ->assertDontSee('Pomodoro', false);
        }
    }
}

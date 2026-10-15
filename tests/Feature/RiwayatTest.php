<?php

namespace Tests\Feature;

use App\Models\StudySession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RiwayatTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_visit_riwayat_and_sees_empty_state(): void
    {
        $this->get(route('riwayat'))
            ->assertOk()
            ->assertSee('Riwayat Belajar')
            ->assertSee('Mode tamu aktif')
            ->assertSee('Profil Tamu')
            ->assertSee('Belum ada riwayat belajar')
            ->assertSee('Masuk untuk mulai')
            ->assertSee('Semua Subjek')
            ->assertSee('Ekspor Log');
    }

    public function test_user_sees_metrics_trend_insight_and_sessions(): void
    {
        $user = User::factory()->create();

        StudySession::factory()->count(3)->create([
            'user_id' => $user->id,
            'subject' => 'Struktur Data',
            'started_at' => now()->subDays(2)->setTime(20, 0),
        ]);

        $this->actingAs($user)
            ->get(route('riwayat'))
            ->assertOk()
            ->assertSee('Arsip Aktivitas Kognitif')
            ->assertSee('Tren Fokus Sesi')
            ->assertSee('Tip Berdasarkan Analisis')
            ->assertSee('Tercatat Bulan Ini')
            ->assertSee('Struktur Data');
    }

    public function test_user_only_sees_own_sessions(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        StudySession::factory()->create([
            'user_id' => $user->id,
            'subject' => 'Sesi Milik Sendiri',
            'started_at' => now()->subDay(),
        ]);
        StudySession::factory()->create([
            'user_id' => $other->id,
            'subject' => 'Sesi Milik Orang Lain',
            'started_at' => now()->subDay(),
        ]);

        $this->actingAs($user)
            ->get(route('riwayat'))
            ->assertOk()
            ->assertSee('Sesi Milik Sendiri')
            ->assertDontSee('Sesi Milik Orang Lain');
    }

    public function test_search_filter_by_subject_works(): void
    {
        $user = User::factory()->create();

        StudySession::factory()->create([
            'user_id' => $user->id,
            'subject' => 'Kalkulus Lanjut',
            'started_at' => now()->subDay(),
        ]);
        StudySession::factory()->create([
            'user_id' => $user->id,
            'subject' => 'Jaringan Komputer',
            'started_at' => now()->subDays(2),
        ]);

        $response = $this->actingAs($user)
            ->get(route('riwayat', ['q' => 'Kalkulus']))
            ->assertOk()
            ->assertSee('Kalkulus Lanjut');

        $this->assertSame(
            ['Kalkulus Lanjut'],
            $response->viewData('sessions')->pluck('subject')->values()->all(),
        );
    }

    public function test_subject_filter_works(): void
    {
        $user = User::factory()->create();

        StudySession::factory()->create([
            'user_id' => $user->id,
            'subject' => 'Algoritma',
            'started_at' => now()->subDay(),
        ]);
        StudySession::factory()->create([
            'user_id' => $user->id,
            'subject' => 'Basis Data',
            'started_at' => now()->subDays(2),
        ]);

        $response = $this->actingAs($user)
            ->get(route('riwayat', ['mapel' => 'Algoritma']))
            ->assertOk()
            ->assertSee('Algoritma');

        $this->assertSame(
            ['Algoritma'],
            $response->viewData('sessions')->pluck('subject')->values()->all(),
        );
    }

    public function test_date_range_filter_works(): void
    {
        $user = User::factory()->create();

        StudySession::factory()->create([
            'user_id' => $user->id,
            'subject' => 'Sesi Baru',
            'started_at' => now()->subDays(2),
        ]);
        StudySession::factory()->create([
            'user_id' => $user->id,
            'subject' => 'Sesi Lama',
            'started_at' => now()->subDays(20),
        ]);

        $response = $this->actingAs($user)
            ->get(route('riwayat', ['rentang' => '7']))
            ->assertOk()
            ->assertSee('Sesi Baru');

        $this->assertSame(
            ['Sesi Baru'],
            $response->viewData('sessions')->pluck('subject')->values()->all(),
        );
    }

    public function test_sessions_are_paginated_ten_per_page(): void
    {
        $user = User::factory()->create();

        StudySession::factory()->count(11)->create([
            'user_id' => $user->id,
            'started_at' => now()->subDay(),
        ]);

        $response = $this->actingAs($user)->get(route('riwayat'))->assertOk();

        $this->assertSame(10, $response->viewData('sessions')->count());
        $this->assertSame(11, $response->viewData('sessions')->total());

        $pageTwo = $this->actingAs($user)->get(route('riwayat', ['page' => 2]))->assertOk();

        $this->assertSame(2, $pageTwo->viewData('sessions')->currentPage());
        $this->assertSame(1, $pageTwo->viewData('sessions')->count());
    }

    public function test_show_returns_json_for_own_session(): void
    {
        $user = User::factory()->create();
        $session = StudySession::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->getJson(route('riwayat.show', $session))
            ->assertOk()
            ->assertJsonPath('id', $session->id)
            ->assertJsonPath('subject', $session->subject)
            ->assertJsonStructure(['focus_percent', 'focus_category', 'end_reason_label', 'dominant_cause']);
    }

    public function test_show_forbids_access_to_someone_elses_session(): void
    {
        $user = User::factory()->create();
        $otherSession = StudySession::factory()->create(['user_id' => User::factory()->create()->id]);

        $this->actingAs($user)
            ->getJson(route('riwayat.show', $otherSession))
            ->assertForbidden();
    }

    public function test_guest_cannot_open_show_and_export(): void
    {
        $session = StudySession::factory()->create();

        $this->get(route('riwayat.show', $session))->assertRedirect(route('login'));
        $this->get(route('riwayat.export'))->assertRedirect(route('login'));
    }

    public function test_export_downloads_csv_of_own_sessions_only(): void
    {
        $user = User::factory()->create();

        StudySession::factory()->create([
            'user_id' => $user->id,
            'subject' => 'Mapel Export Aman',
            'started_at' => now()->subDay(),
        ]);
        StudySession::factory()->create([
            'user_id' => User::factory()->create()->id,
            'subject' => 'Milik Orang Lain',
            'started_at' => now()->subDay(),
        ]);

        $response = $this->actingAs($user)->get(route('riwayat.export'));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('content-type'));

        ob_start();
        $response->sendContent();
        $csv = ob_get_clean();

        $this->assertStringContainsString('Mapel Export Aman', $csv);
        $this->assertStringNotContainsString('Milik Orang Lain', $csv);
    }

    public function test_search_placeholder_uses_student_friendly_term_and_burger_exists(): void
    {
        // Brief §3.3: "mata kuliah" diganti "mata pelajaran".
        // Brief Bagian 5.6: burger menu untuk layar kecil (Fase 7).
        $this->get(route('riwayat'))
            ->assertOk()
            ->assertSee('mata pelajaran', false)
            ->assertDontSee('mata kuliah', false)
            ->assertSee('id="nav-burger"', false);
    }
}

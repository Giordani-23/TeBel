<?php

namespace Tests\Feature;

use App\Models\StudySession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudySessionStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_store_session(): void
    {
        $this->postJson(route('sesi.store'), $this->validPayload())
            ->assertUnauthorized();
    }

    public function test_valid_payload_stores_session_with_recomputed_focus_percent(): void
    {
        $user = User::factory()->create();

        $payload = $this->validPayload([
            'study_seconds' => 1500,
            'focus_seconds' => 1350, // 90%
        ]);

        $response = $this->actingAs($user)
            ->postJson(route('sesi.store'), $payload)
            ->assertCreated()
            ->assertJsonPath('session.focus_percent', 90);

        $this->assertDatabaseHas('study_sessions', [
            'user_id' => $user->id,
            'subject' => 'Struktur Data',
            'focus_percent' => 90,
        ]);

        $this->assertSame($user->id, StudySession::first()->user_id);
        $response->assertJsonPath('session.focus_category', 'Fokus Tinggi');
    }

    public function test_user_id_from_input_is_ignored(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('sesi.store'), $this->validPayload(['user_id' => $other->id]))
            ->assertCreated();

        $this->assertDatabaseHas('study_sessions', ['user_id' => $user->id]);
        $this->assertDatabaseMissing('study_sessions', ['user_id' => $other->id]);
    }

    public function test_focus_percent_from_input_is_ignored_and_recomputed(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('sesi.store'), $this->validPayload([
                'study_seconds' => 1000,
                'focus_seconds' => 700, // 70% menurut server
                'focus_percent' => 99, // dibuang — tidak boleh dipercaya
            ]))
            ->assertCreated()
            ->assertJsonPath('session.focus_percent', 70)
            ->assertJsonPath('session.focus_category', 'Fokus Baik');
    }

    public function test_focus_seconds_greater_than_study_seconds_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('sesi.store'), $this->validPayload([
                'study_seconds' => 600,
                'focus_seconds' => 700,
            ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('focus_seconds');

        $this->assertDatabaseCount('study_sessions', 0);
    }

    public function test_invalid_end_reason_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('sesi.store'), $this->validPayload(['end_reason' => 'give_up']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('end_reason');
    }

    public function test_completed_repetitions_cannot_exceed_planned(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('sesi.store'), $this->validPayload([
                'planned_repetitions' => 2,
                'completed_repetitions' => 3,
            ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('completed_repetitions');
    }

    public function test_absurd_study_seconds_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('sesi.store'), $this->validPayload([
                'planned_study_minutes' => 25,
                'planned_repetitions' => 1,
                'study_seconds' => 999999,
                'focus_seconds' => 999999,
            ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('study_seconds');
    }

    public function test_missing_subject_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('sesi.store'), $this->validPayload(['subject' => '']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('subject');
    }

    /**
     * Payload valid dasar — bisa dioverride per test.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        $startedAt = now()->subHour();

        return array_merge([
            'subject' => 'Struktur Data',
            'notes' => 'Latihan stack dan queue.',
            'planned_study_minutes' => 25,
            'planned_break_minutes' => 5,
            'planned_repetitions' => 1,
            'completed_repetitions' => 1,
            'study_seconds' => 1500,
            'focus_seconds' => 1350,
            'drowsy_count' => 1,
            'face_covered_count' => 0,
            'face_lost_count' => 0,
            'end_reason' => 'completed',
            'started_at' => $startedAt->toIso8601String(),
            'ended_at' => $startedAt->copy()->addSeconds(1500)->toIso8601String(),
        ], $overrides);
    }
}

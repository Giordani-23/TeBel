<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudySessionRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class StudySessionController extends Controller
{
    /**
     * Simpan hasil sesi belajar — dipanggil form halaman review (HTML)
     * atau fetch mesin timer (JSON, Fase 6).
     * user_id selalu dari auth, focus_percent dihitung ulang di server.
     */
    public function store(StoreStudySessionRequest $request): JsonResponse|RedirectResponse
    {
        $data = $request->safe()->only([
            'subject',
            'notes',
            'planned_study_minutes',
            'planned_break_minutes',
            'planned_repetitions',
            'completed_repetitions',
            'study_seconds',
            'focus_seconds',
            'drowsy_count',
            'face_covered_count',
            'face_lost_count',
            'end_reason',
            'started_at',
            'ended_at',
        ]);

        // Hitung ulang di server — jangan percaya focus_percent dari klien.
        // focus_percent sengaja tidak ada di $fillable, jadi di-set terpisah.
        $session = $request->user()->studySessions()->make($data);
        $session->focus_percent = $data['study_seconds'] > 0
            ? (int) round($data['focus_seconds'] / $data['study_seconds'] * 100)
            : 0;
        $session->save();

        if (! $request->expectsJson()) {
            return redirect()
                ->route('home')
                ->with('status', 'Sesi belajar tersimpan. Kerja bagus!');
        }

        return response()->json([
            'message' => 'Sesi belajar tersimpan.',
            'session' => [
                'id' => $session->id,
                'focus_percent' => $session->focus_percent,
                'focus_category' => $session->focus_category,
            ],
        ], 201);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\StudySession;
use App\Services\FocusInsight;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RiwayatController extends Controller
{
    public function __construct(private readonly FocusInsight $focusInsight) {}

    /**
     * Halaman Riwayat Belajar — tampilan berbeda untuk tamu dan user login.
     */
    public function index(Request $request): View
    {
        $filters = [
            'q' => (string) $request->query('q', ''),
            'mapel' => (string) $request->query('mapel', ''),
            'rentang' => (string) $request->query('rentang', ''),
        ];

        $user = $request->user();

        if (! $user) {
            return view('history.index', [
                'filters' => $filters,
                'subjects' => collect(),
                'sessions' => null,
                'metrics' => null,
                'trend' => collect(),
                'trendChart' => [],
                'insight' => '',
            ]);
        }

        $base = StudySession::query()->forUser($user->id);

        $sessions = (clone $base)
            ->search($filters['q'] !== '' ? $filters['q'] : null)
            ->inRange($filters['rentang'] !== '' ? $filters['rentang'] : null)
            ->when($filters['mapel'] !== '', fn ($query) => $query->where('subject', $filters['mapel']))
            ->orderByDesc('started_at')
            ->paginate(10)
            ->withQueryString();

        // 6 sesi terakhir (berurutan waktu) untuk grafik tren + insight.
        $trend = (clone $base)->orderByDesc('started_at')->limit(6)->get()->reverse()->values();

        $monthSessions = (clone $base)->where('started_at', '>=', now()->startOfMonth())->get();

        return view('history.index', [
            'sessions' => $sessions,
            'trend' => $trend,
            'trendChart' => $this->buildTrendChart($trend),
            'insight' => $this->focusInsight->forSessions($trend),
            'subjects' => (clone $base)->distinct()->orderBy('subject')->pluck('subject'),
            'filters' => $filters,
            'metrics' => [
                'total_this_month' => $monthSessions->count(),
                'average_this_month' => $monthSessions->isEmpty()
                    ? null
                    : round($monthSessions->avg('focus_percent'), 1),
            ],
        ]);
    }

    /**
     * Data rincian satu sesi (JSON) untuk modal — hanya milik sendiri.
     */
    public function show(StudySession $session): JsonResponse
    {
        Gate::authorize('view', $session);

        return response()->json([
            'id' => $session->id,
            'subject' => $session->subject,
            'notes' => $session->notes,
            'started_at_label' => $session->started_at_label,
            'time_of_day' => $session->time_of_day,
            'planned_study_minutes' => $session->planned_study_minutes,
            'planned_break_minutes' => $session->planned_break_minutes,
            'planned_repetitions' => $session->planned_repetitions,
            'completed_repetitions' => $session->completed_repetitions,
            'duration_formatted' => $session->duration_formatted,
            'study_minutes' => $session->study_minutes,
            'focus_percent' => $session->focus_percent,
            'focus_category' => $session->focus_category,
            'drowsy_count' => $session->drowsy_count,
            'face_covered_count' => $session->face_covered_count,
            'face_lost_count' => $session->face_lost_count,
            'end_reason_label' => $session->end_reason_label,
            'dominant_cause' => $session->dominant_cause,
        ]);
    }

    /**
     * Ekspor CSV riwayat milik user login (tombol "Ekspor Log" di PNG).
     */
    public function export(Request $request): StreamedResponse
    {
        $user = $request->user();
        abort_unless($user !== null, 403);

        $filename = 'riwayat-tebel-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($user) {
            $out = fopen('php://output', 'w');

            // BOM supaya Excel membaca UTF-8 dengan benar.
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'Tanggal',
                'Jam Mulai',
                'Mapel',
                'Materi',
                'Durasi (menit)',
                'Skor Fokus (%)',
                'Kantuk',
                'Wajah Tertutup',
                'Wajah Hilang',
                'Alasan Berakhir',
            ]);

            StudySession::query()
                ->forUser($user->id)
                ->orderByDesc('started_at')
                ->chunk(200, function ($rows) use ($out) {
                    foreach ($rows as $session) {
                        fputcsv($out, [
                            $session->started_at->format('Y-m-d'),
                            $session->started_at->format('H:i'),
                            $session->subject,
                            $session->notes,
                            $session->study_minutes,
                            $session->focus_percent,
                            $session->drowsy_count,
                            $session->face_covered_count,
                            $session->face_lost_count,
                            $session->end_reason,
                        ]);
                    }
                });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Susun koordinat SVG untuk grafik tren (tanpa library chart).
     *
     * @param  Collection<int, StudySession>  $trend
     * @return array<int, array{x: float, y: float, label: string, date: string}>
     */
    private function buildTrendChart(Collection $trend): array
    {
        if ($trend->isEmpty()) {
            return [];
        }

        $minScore = 60;
        $maxScore = 100;
        $width = 1000;
        $height = 170;
        $padLeft = 50;
        $padRight = 30;
        $padTop = 30;
        $padBottom = 35;

        $innerWidth = $width - $padLeft - $padRight;
        $innerHeight = $height - $padTop - $padBottom;
        $count = $trend->count();

        $points = [];

        foreach ($trend as $index => $session) {
            $x = $count === 1
                ? $padLeft + $innerWidth / 2
                : $padLeft + $index * $innerWidth / ($count - 1);

            $score = max($minScore, min($maxScore, $session->focus_percent));
            $y = $padTop + (($maxScore - $score) / ($maxScore - $minScore)) * $innerHeight;

            $points[] = [
                'x' => round($x, 1),
                'y' => round($y, 1),
                'label' => $session->focus_percent.'%',
                'date' => $session->started_at->format('j M'),
            ];
        }

        return $points;
    }
}

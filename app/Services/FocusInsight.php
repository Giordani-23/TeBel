<?php

namespace App\Services;

use App\Models\StudySession;
use Illuminate\Support\Collection;

/**
 * Insight rule-based untuk halaman Riwayat (Bagian 6.4 brief).
 * Murni aturan sederhana — bukan AI, bukan API eksternal — supaya mudah dites.
 */
class FocusInsight
{
    /**
     * Susun kalimat insight dari koleksi sesi (biasanya 6 sesi terakhir).
     *
     * @param  Collection<int, StudySession>  $sessions
     */
    public function forSessions(Collection $sessions): string
    {
        $minSessions = (int) config('tebel.insight.min_sessions', 3);

        if ($sessions->count() < $minSessions) {
            return 'Belum cukup data, selesaikan beberapa sesi lagi untuk melihat analisis pola belajarmu.';
        }

        $drowsyThreshold = (int) config('tebel.insight.drowsy_threshold', 2);
        $faceLostThreshold = (int) config('tebel.insight.face_lost_threshold', 3);
        $eveningHour = (int) config('tebel.insight.evening_hour', 19);

        $majority = fn (int $part, Collection $whole): bool => $part * 2 > $whole->count();

        // Aturan 1: mayoritas sesi mengantuk dan dimulai pada malam hari.
        $sleepy = $sessions->filter(fn (StudySession $s): bool => $s->drowsy_count >= $drowsyThreshold);
        $sleepyEvening = $sleepy->filter(
            fn (StudySession $s): bool => (int) $s->started_at->format('G') >= $eveningHour,
        );

        if ($majority($sleepy->count(), $sessions) && $majority($sleepyEvening->count(), $sleepy)) {
            return 'Kamu sering menoleh atau mengantuk saat belajar di malam hari. '
                .'Coba atur jadwal belajar di waktu kamu lebih segar dan posisikan layar sejajar '
                .'dengan mata untuk meminimalkan leher lelah.';
        }

        // Aturan 2: wajah cukup sering hilang dari jangkauan kamera.
        $faceLost = $sessions->filter(fn (StudySession $s): bool => $s->face_lost_count >= $faceLostThreshold);

        if ($majority($faceLost->count(), $sessions)) {
            return 'Wajahmu cukup sering hilang dari jangkauan kamera. Pastikan posisi kamera '
                .'sejajar wajah dan pencahayaan ruangan cukup supaya deteksi tetap stabil.';
        }

        // Aturan 3: rata-rata skor fokus termasuk tinggi.
        $average = (int) round($sessions->avg('focus_percent'));
        $highThreshold = (int) config('tebel.focus.high_threshold', 85);

        if ($average >= $highThreshold) {
            return "Konsistensi fokusmu bagus (rata-rata {$average}%). Pertahankan ritme ini dan "
                .'manfaatkan kartu riwayat untuk melihat jam belajar yang paling efektif bagimu.';
        }

        return 'Fokusmu masih berfluktuasi. Coba mulai dari sesi pendek 25 menit, '
            .'istirahatkan mata sejenak, dan posisikan layar sejajar dengan pandanganmu.';
    }
}

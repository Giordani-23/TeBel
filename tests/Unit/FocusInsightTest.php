<?php

namespace Tests\Unit;

use App\Models\StudySession;
use App\Services\FocusInsight;
use Illuminate\Support\Collection;
use Tests\TestCase;

class FocusInsightTest extends TestCase
{
    public function test_belum_cukup_data_kurang_dari_tiga_sesi(): void
    {
        $sessions = $this->sessions([
            ['focus_percent' => 90, 'drowsy_count' => 0, 'face_lost_count' => 0, 'hour' => 10],
            ['focus_percent' => 88, 'drowsy_count' => 0, 'face_lost_count' => 0, 'hour' => 14],
        ]);

        $message = (new FocusInsight)->forSessions($sessions);

        $this->assertStringContainsString('Belum cukup data', $message);
    }

    public function test_mayoritas_mengantuk_malam_memicu_pesan_malam_hari(): void
    {
        $sessions = $this->sessions([
            ['focus_percent' => 65, 'drowsy_count' => 4, 'face_lost_count' => 0, 'hour' => 21],
            ['focus_percent' => 76, 'drowsy_count' => 3, 'face_lost_count' => 1, 'hour' => 20],
            ['focus_percent' => 88, 'drowsy_count' => 2, 'face_lost_count' => 0, 'hour' => 19],
            ['focus_percent' => 92, 'drowsy_count' => 2, 'face_lost_count' => 0, 'hour' => 18],
            ['focus_percent' => 84, 'drowsy_count' => 0, 'face_lost_count' => 3, 'hour' => 9],
            ['focus_percent' => 90, 'drowsy_count' => 0, 'face_lost_count' => 0, 'hour' => 16],
        ]);

        $message = (new FocusInsight)->forSessions($sessions);

        $this->assertStringContainsString('malam hari', $message);
    }

    public function test_mayoritas_wajah_hilang_memicu_pesan_kamera(): void
    {
        $sessions = $this->sessions([
            ['focus_percent' => 80, 'drowsy_count' => 0, 'face_lost_count' => 4, 'hour' => 10],
            ['focus_percent' => 82, 'drowsy_count' => 0, 'face_lost_count' => 5, 'hour' => 13],
            ['focus_percent' => 84, 'drowsy_count' => 1, 'face_lost_count' => 3, 'hour' => 15],
            ['focus_percent' => 90, 'drowsy_count' => 0, 'face_lost_count' => 0, 'hour' => 9],
        ]);

        $message = (new FocusInsight)->forSessions($sessions);

        $this->assertStringContainsString('kamera', $message);
    }

    public function test_rata_rata_tinggi_memicu_pesan_positif(): void
    {
        $sessions = $this->sessions([
            ['focus_percent' => 90, 'drowsy_count' => 0, 'face_lost_count' => 0, 'hour' => 10],
            ['focus_percent' => 88, 'drowsy_count' => 1, 'face_lost_count' => 0, 'hour' => 14],
            ['focus_percent' => 92, 'drowsy_count' => 0, 'face_lost_count' => 0, 'hour' => 16],
        ]);

        $message = (new FocusInsight)->forSessions($sessions);

        $this->assertStringContainsString('rata-rata 90%', $message);
    }

    public function test_kondisi_bawaan_memicu_pesan_fluktuasi(): void
    {
        $sessions = $this->sessions([
            ['focus_percent' => 70, 'drowsy_count' => 1, 'face_lost_count' => 1, 'hour' => 10],
            ['focus_percent' => 65, 'drowsy_count' => 1, 'face_lost_count' => 0, 'hour' => 14],
            ['focus_percent' => 72, 'drowsy_count' => 1, 'face_lost_count' => 1, 'hour' => 16],
        ]);

        $message = (new FocusInsight)->forSessions($sessions);

        $this->assertStringContainsString('berfluktuasi', $message);
    }

    /**
     * Bangun koleksi sesi tanpa menyentuh database (unit test murni).
     *
     * @param  array<int, array{focus_percent: int, drowsy_count: int, face_lost_count: int, hour: int}>  $rows
     * @return Collection<int, StudySession>
     */
    private function sessions(array $rows): Collection
    {
        $sessions = collect();

        foreach ($rows as $index => $row) {
            $session = new StudySession([
                'subject' => 'Mapel Contoh',
                'study_seconds' => 1500,
                'focus_seconds' => 1500 * $row['focus_percent'] / 100,
                'drowsy_count' => $row['drowsy_count'],
                'face_covered_count' => 0,
                'face_lost_count' => $row['face_lost_count'],
            ]);
            $session->focus_percent = $row['focus_percent'];
            $session->started_at = now()->subDays(count($rows) - $index)->setTime($row['hour'], 0);

            $sessions->push($session);
        }

        return $sessions;
    }
}

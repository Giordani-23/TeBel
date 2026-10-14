<?php

namespace Database\Seeders;

use App\Models\StudySession;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seeder demo — HANYA untuk environment local (Bagian 7.4 brief).
 * Membuat user demo + 6 sesi contoh yang meniru frame "Riwayat Belajar User (Fix)".
 * Jalankan: php artisan db:seed --class=DemoSeeder
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isLocal()) {
            $this->command?->warn('DemoSeeder dilewati: hanya berjalan di environment local.');

            return;
        }

        $user = User::firstOrCreate(
            ['email' => 'demo@tebel.test'],
            [
                'name' => 'Demo Mahasiswa',
                'nickname' => 'Demo',
                'password' => 'password',
            ],
        );

        if ($user->studySessions()->exists()) {
            $this->command?->info('Data demo sudah ada — dilewati.');

            return;
        }

        /*
         * 6 sesi contoh: tanggal & skor mengikuti brief §7.4, mapel mengikuti PNG.
         * Sesi malam hari dengan kantuk tinggi disengaja agar insight "malam hari" terpicu.
         */
        $sessions = [
            [
                'subject' => 'Struktur Data: Stack & Queue',
                'notes' => 'Latihan implementasi stack dan queue dengan array serta studi kasus validasi tanda kurung.',
                'study_minutes' => 25,
                'focus_percent' => 92,
                'drowsy_count' => 1,
                'face_covered_count' => 0,
                'face_lost_count' => 0,
                'end_reason' => 'completed',
                'started_at' => now()->setDate(2026, 10, 1)->setTime(18, 15),
            ],
            [
                'subject' => 'Sistem Operasi: Manajemen Memori Virtual',
                'notes' => 'Baca materi paging, page fault, dan algoritma replacement LRU/Clock. Dua repetisi penuh.',
                'study_minutes' => 50,
                'focus_percent' => 88,
                'drowsy_count' => 2,
                'face_covered_count' => 1,
                'face_lost_count' => 0,
                'end_reason' => 'completed',
                'started_at' => now()->setDate(2026, 9, 30)->setTime(19, 30),
            ],
            [
                'subject' => 'Kalkulus Lanjut: Integral Lipat Dua',
                'notes' => 'Latihan soal integral lipat dua pada daerah persegi dan lingkaran.',
                'study_minutes' => 25,
                'focus_percent' => 76,
                'drowsy_count' => 3,
                'face_covered_count' => 0,
                'face_lost_count' => 1,
                'end_reason' => 'user_stopped',
                'started_at' => now()->setDate(2026, 9, 29)->setTime(20, 30),
            ],
            [
                'subject' => 'Jaringan Komputer: Protokol TCP/IP & Subnetting',
                'notes' => 'Ringkasan OSI vs TCP/IP dan latihan perhitungan subnet CIDR.',
                'study_minutes' => 40,
                'focus_percent' => 84,
                'drowsy_count' => 0,
                'face_covered_count' => 0,
                'face_lost_count' => 3,
                'end_reason' => 'completed',
                'started_at' => now()->setDate(2026, 9, 27)->setTime(9, 15),
            ],
            [
                'subject' => 'Pemrograman Web: Asynchronous JavaScript & Promise',
                'notes' => 'Praktik callback, promise chain, dan async/await pada fetch API.',
                'study_minutes' => 30,
                'focus_percent' => 65,
                'drowsy_count' => 4,
                'face_covered_count' => 1,
                'face_lost_count' => 0,
                'end_reason' => 'user_stopped',
                'started_at' => now()->setDate(2026, 9, 25)->setTime(21, 0),
            ],
            [
                'subject' => 'Algoritma & Kompleksitas: Notasi Big-O',
                'notes' => 'Analisis kompleksitas bubble sort, merge sort, dan binary search.',
                'study_minutes' => 35,
                'focus_percent' => 90,
                'drowsy_count' => 0,
                'face_covered_count' => 2,
                'face_lost_count' => 0,
                'end_reason' => 'completed',
                'started_at' => now()->setDate(2026, 9, 22)->setTime(16, 45),
            ],
        ];

        foreach ($sessions as $data) {
            // SeedCommand berjalan dalam Model::unguarded(), jadi key apa pun ikut terisi.
            // 'study_minutes' hanya accessor (bukan kolom) — buang sebelum konstruksi model.
            $minutes = $data['study_minutes'];
            $focusPercent = $data['focus_percent'];
            $studySeconds = $minutes * 60;
            $startedAt = $data['started_at'];
            unset($data['study_minutes'], $data['focus_percent']);

            // focus_percent tidak ada di $fillable (server yang menghitung saat store),
            // jadi di-set terpisah di sini karena datanya tepercaya dari seeder.
            $session = new StudySession([
                ...$data,
                'user_id' => $user->id,
                'planned_study_minutes' => min($minutes, 25),
                'planned_break_minutes' => 5,
                'planned_repetitions' => max(1, (int) ceil($minutes / 25)),
                'completed_repetitions' => max(1, (int) ceil($minutes / 25)),
                'study_seconds' => $studySeconds,
                'focus_seconds' => (int) round($studySeconds * $focusPercent / 100),
                'ended_at' => $startedAt->copy()->addSeconds($studySeconds),
            ]);
            $session->focus_percent = $focusPercent;
            $session->save();
        }

        $this->command?->info('DemoSeeder selesai: 1 user demo + 6 sesi contoh.');
    }
}

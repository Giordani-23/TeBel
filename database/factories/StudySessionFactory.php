<?php

namespace Database\Factories;

use App\Models\StudySession;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudySession>
 */
class StudySessionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subjects = [
            ['Struktur Data: Stack & Queue', 'Latihan implementasi stack dan queue dengan array serta studi kasus validasi tanda kurung.'],
            ['Sistem Operasi: Manajemen Memori Virtual', 'Baca materi paging, page fault, dan algoritma replacement LRU/Clock.'],
            ['Kalkulus Lanjut: Integral Lipat Dua', 'Latihan soal integral lipat dua pada daerah persegi dan lingkaran.'],
            ['Jaringan Komputer: Protokol TCP/IP & Subnetting', 'Ringkasan OSI vs TCP/IP dan latihan perhitungan subnet CIDR.'],
            ['Pemrograman Web: Asynchronous JavaScript & Promise', 'Praktik callback, promise chain, dan async/await pada fetch API.'],
            ['Algoritma & Kompleksitas: Notasi Big-O', 'Analisis kompleksitas bubble sort, merge sort, dan binary search.'],
            ['Basis Data: Normalisasi 1NF sampai 3NF', 'Redesain tabel penjualan sampai bentuk normal ketiga.'],
            ['Matematika Diskrit: Graf dan Pohon', 'Latihan BFS, DFS, dan penentuan pohon penjangkau minimum.'],
        ];

        [$subject, $notes] = $this->faker->randomElement($subjects);

        $plannedStudy = $this->faker->randomElement([15, 20, 25, 30, 35, 40, 50]);
        $plannedReps = $this->faker->numberBetween(1, 4);
        $studySeconds = $plannedStudy * 60 * $this->faker->numberBetween(1, $plannedReps);
        $focusPercent = $this->faker->numberBetween(55, 96);

        $startedAt = $this->faker->dateTimeBetween('-21 days', '-1 day');

        return [
            'user_id' => User::factory(),
            'subject' => $subject,
            'notes' => $notes,
            'planned_study_minutes' => $plannedStudy,
            'planned_break_minutes' => $this->faker->numberBetween(3, 10),
            'planned_repetitions' => $plannedReps,
            'completed_repetitions' => $this->faker->numberBetween(1, $plannedReps),
            'study_seconds' => $studySeconds,
            'focus_seconds' => (int) round($studySeconds * $focusPercent / 100),
            'focus_percent' => $focusPercent, // hanya default; saat store selalu dihitung ulang
            'drowsy_count' => $this->faker->numberBetween(0, 4),
            'face_covered_count' => $this->faker->numberBetween(0, 3),
            'face_lost_count' => $this->faker->numberBetween(0, 3),
            'end_reason' => $this->faker->randomElement(['completed', 'completed', 'user_stopped']),
            'started_at' => $startedAt,
            'ended_at' => (clone $startedAt)->modify("+{$studySeconds} seconds"),
        ];
    }
}

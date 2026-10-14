<?php

/*
 * Konfigurasi inti TeBel.
 * Disengaja dipisah dari config bawaan Laravel supaya Kristo gampang
 * menyetel batas timer dan ambang deteksi tanpa menyentuh kode.
 * Semua nilai bisa di-override lewat .env (lihat .env.example).
 */
return [

    // Batas & default Setting Timer (Bagian 6.7 dokumen brief)
    'timer' => [
        'study' => [
            'min' => (int) env('TEBEL_STUDY_MIN', 5),
            'max' => (int) env('TEBEL_STUDY_MAX', 120),
            'step' => 5,
            'default' => (int) env('TEBEL_STUDY_DEFAULT', 25),
        ],
        'break' => [
            'min' => (int) env('TEBEL_BREAK_MIN', 1),
            'max' => (int) env('TEBEL_BREAK_MAX', 30),
            'step' => 1,
            'default' => (int) env('TEBEL_BREAK_DEFAULT', 5),
        ],
        'repetitions' => [
            'min' => (int) env('TEBEL_REPETITIONS_MIN', 1),
            'max' => (int) env('TEBEL_REPETITIONS_MAX', 10),
            'step' => 1,
            'default' => (int) env('TEBEL_REPETITIONS_DEFAULT', 4),
        ],
    ],

    // Waktu (detik) — dipakai untuk menguji cepat tanpa menunggu 5 menit asli (Bagian 9)
    'timing' => [
        'no_response_seconds' => (int) env('TEBEL_NO_RESPONSE_SECONDS', 300),
        'calibration_seconds' => (int) env('TEBEL_CALIBRATION_SECONDS', 3),
        'face_lost_seconds' => (int) env('TEBEL_FACE_LOST_SECONDS', 2),
    ],

    // Kategori focus badge di Riwayat (Bagian 6.4)
    'focus' => [
        'high_threshold' => (int) env('TEBEL_FOCUS_HIGH', 85),
        'good_threshold' => (int) env('TEBEL_FOCUS_GOOD', 70),
    ],

    // Ambang analisis riwayat — dipakai service FocusInsight (Bagian 6.4)
    'insight' => [
        'min_sessions' => (int) env('TEBEL_INSIGHT_MIN_SESSIONS', 3),
        'drowsy_threshold' => (int) env('TEBEL_INSIGHT_DROWSY', 2),
        'face_lost_threshold' => (int) env('TEBEL_INSIGHT_FACE_LOST', 3),
        'evening_hour' => (int) env('TEBEL_INSIGHT_EVENING_HOUR', 19),
    ],

];

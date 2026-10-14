/**
 * Semua ambang batas deteksi dikumpulkan di sini (brief §6.12).
 * Nilai awal = tebakan terbaik; setel ulang lewat overlay ?debug=1.
 */
export const detectionConfig = {
    // Kamera & pipeline
    camera: { width: 1280, height: 720 },
    wasmPath: '/mediapipe/wasm',
    faceModel: '/models/face_landmarker.task',
    gestureModel: '/models/gesture_recognizer.task',
    faceFps: 12,
    gestureFps: 9,

    // Penghalus sinyal (EMA — exponential moving average)
    emaAlpha: 0.4,

    // Wajah hilang (brief: ≥ 2 dtk pause; kembali ≥ 1 dtk lanjut)
    faceLostMs: 2000,
    faceReturnMs: 1000,

    // Mengantuk: eyeBlink ≥ 0.55 terus ≥ 1.5 dtk
    drowsyBlink: 0.55,
    drowsyMs: 1500,

    // Menguap: jawOpen ≥ 0.6 terus ≥ 1.5 dtk
    yawnJaw: 0.6,
    yawnMs: 1500,

    // Menoleh: |yaw| ≥ 25° terus ≥ 3 dtk
    lookAwayDeg: 25,
    lookAwayMs: 3000,

    // Wajah tertutup (heuristik warna, bukan model): stabil ≥ 3 dtk
    coverageMs: 3000,
    coverageDistance: 35,
    coverageCalibrateMs: 3000,

    // Gesture: stabil ≥ 1 dtk, skor ≥ 0.6, cooldown 2 dtk, Berhenti tahan 2 dtk
    gestureMinScore: 0.6,
    gestureStableMs: 1000,
    gestureCooldownMs: 2000,
    stopHoldMs: 2000,

    // Lambaian: ≥ 3 perubahan arah horizontal dalam 1.5 dtk, amplitudo ≥ 8% lebar frame
    waveWindowMs: 1500,
    waveMinChanges: 3,
    waveMinAmplitude: 0.08,
    waveCooldownMs: 3000,
};

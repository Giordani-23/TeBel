/**
 * Deteksi lambaian tangan (tutup notifikasi) — brief §6.12:
 * telapak terbuka bergerak horizontal: arah berbalik ≥ 3 kali dalam 1.5 dtk
 * dengan amplitudo ≥ 8% lebar frame. Konteksnya yang membedakan dari
 * "Open_Palm diam = Mulai": pemakaian wave hanya saat alert tampil (Fase 6).
 */
import { detectionConfig as cfg } from './config.js';

export function createWaveDetector(config = cfg) {
    let samples = [];
    let lastDirection = 0;
    let lastX = null;
    let changes = 0;
    let extremes = { min: Infinity, max: -Infinity };
    let lastFiredAt = 0;

    /**
     * @param {Array} landmarks landmark tangan dari GestureRecognizer
     * @param {number} now performance.now()
     * @returns {boolean} true tepat saat lambaian terpicu
     */
    function push(landmarks, now) {
        if (!landmarks || !landmarks.length) {
            lastX = null;

            return false;
        }

        // Pergelangan (0) lebih stabil daripada ujung jari.
        const x = landmarks[0].x;

        if (lastX !== null) {
            const delta = x - lastX;

            if (Math.abs(delta) > 0.004) {
                const direction = delta > 0 ? 1 : -1;

                if (lastDirection !== 0 && direction !== lastDirection) {
                    const amplitude = (extremes.max - extremes.min);

                    if (amplitude >= config.waveMinAmplitude) {
                        changes += 1;
                    }

                    // Mulai gelombang baru dari titik balik terakhir.
                    extremes = { min: x, max: x };
                }

                lastDirection = direction;
            }

            extremes.min = Math.min(extremes.min, x);
            extremes.max = Math.max(extremes.max, x);
        } else {
            extremes = { min: x, max: x };
        }

        lastX = x;
        samples.push(now);
        prune(now);

        const inWindow = samples.length >= 1 + config.waveMinChanges;
        const cooledDown = now - lastFiredAt >= config.waveCooldownMs;

        if (inWindow && changes >= config.waveMinChanges && cooledDown) {
            lastFiredAt = now;
            reset();

            return true;
        }

        return false;
    }

    function prune(now) {
        const cutoff = now - config.waveWindowMs;
        samples = samples.filter((t) => t >= cutoff);

        // Perubahan arah "di luar jendela" tidak dihitung — reset saat jendela bergeser habis.
        if (!samples.length) {
            changes = 0;
            lastDirection = 0;
        }
    }

    function reset() {
        samples = [];
        lastDirection = 0;
        lastX = null;
        changes = 0;
        extremes = { min: Infinity, max: -Infinity };
    }

    return { push, reset };
}

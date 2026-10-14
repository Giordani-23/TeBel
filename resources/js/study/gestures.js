/**
 * Aksi gesture (brief §6.12): satu tangan, skor ≥ 0.6,
 * stabil ≥ 1 dtk (Berhenti = tahan 2 dtk), cooldown 2 dtk antar aksi.
 * Peta: Open_Palm=mulai, Closed_Fist=jeda, Pointing_Up=berhenti, Victory=lompat.
 * Lambaian TIDAK di sini — lihat waveDetector.js (hanya aktif saat alert).
 */
import { detectionConfig as cfg } from './config.js';

const GESTURE_MAP = {
    Open_Palm: 'mulai',
    Closed_Fist: 'jeda',
    Pointing_Up: 'berhenti',
    Victory: 'lompat',
};

export function createGestureActions(config = cfg) {
    let candidate = null;
    let candidateSince = 0;
    let lastFiredAt = { mulai: 0, jeda: 0, berhenti: 0, lompat: 0 };

    /**
     * @param {string|null} categoryName nama gesture dari recognizer ('' bila none)
     * @param {number} score kepercayaan 0..1
     * @param {number} now performance.now()
     * @returns {{action:string|null, progress:number}} progress 0..1 menuju pemicuan
     */
    function update(categoryName, score, now) {
        const action = GESTURE_MAP[categoryName] || null;

        if (!action || score < config.gestureMinScore) {
            candidate = null;

            return { action: null, progress: 0 };
        }

        if (candidate !== action) {
            candidate = action;
            candidateSince = now;
        }

        const holdMs = action === 'berhenti' ? config.stopHoldMs : config.gestureStableMs;
        const elapsed = now - candidateSince;
        const progress = Math.min(1, elapsed / holdMs);

        if (elapsed < holdMs) {
            return { action: null, progress };
        }

        if (now - lastFiredAt[action] < config.gestureCooldownMs) {
            return { action: null, progress: 1 };
        }

        lastFiredAt[action] = now;
        candidate = null;

        return { action, progress: 0 };
    }

    function reset() {
        candidate = null;
        candidateSince = 0;
    }

    return { update, reset };
}

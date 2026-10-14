/**
 * Metrik wajah dari FaceLandmarker: eyeBlink, jawOpen, yaw,
 * plus state bertahan (kantuk, menguap, menoleh, wajah hilang).
 * Semua angka dihaluskan dengan EMA supaya tidak berkedip.
 */
import { detectionConfig as cfg } from './config.js';

const RAD2DEG = 180 / Math.PI;

function ema(prev, next, alpha) {
    if (prev === null || prev === undefined) {
        return next;
    }

    return alpha * next + (1 - alpha) * prev;
}

/** yaw dari matriks transformasi (kolom mayor 4×4); null kalau tidak tersedia. */
function yawFromMatrix(data) {
    if (!data || data.length < 16) {
        return null;
    }

    return Math.atan2(-data[8], data[0]) * RAD2DEG;
}

/** cadangan: rasio posisi hidung terhadap kedua pipi (±90° saat pipi tersentuh). */
function yawFromNoseRatio(landmarks) {
    if (!landmarks || landmarks.length < 455) {
        return null;
    }

    const nose = landmarks[1];
    const leftCheek = landmarks[234];
    const rightCheek = landmarks[454];
    const span = rightCheek.x - leftCheek.x;

    if (!span) {
        return null;
    }

    return ((nose.x - leftCheek.x) / span - 0.5) * 180;
}

export function createFaceMetrics(config = cfg) {
    const smooth = {
        eyeBlink: null,
        jawOpen: null,
        yawDeg: null,
    };

    const sustained = {
        closedSince: null,
        jawSince: null,
        awaySince: null,
        missingSince: null,
        presentSince: null,
    };

    let facePresent = false;
    let faceLostActive = false;

    function update(blendshapes, landmarks, matrixData, now) {
        facePresent = true;

        if (sustained.presentSince === null) {
            sustained.presentSince = now;
        }

        // Wajah kembali bertahan faceReturnMs → tutup state wajah hilang.
        if (faceLostActive && now - sustained.presentSince >= config.faceReturnMs) {
            faceLostActive = false;
            sustained.missingSince = null;
        }

        const cats = categoriesOf(blendshapes);
        const eyeBlinkRaw = (num(cats.eyeBlinkLeft) + num(cats.eyeBlinkRight)) / 2;
        const jawOpenRaw = num(cats.jawOpen);

        let yawRaw = yawFromMatrix(matrixData && matrixData.data);

        if (yawRaw === null) {
            yawRaw = yawFromNoseRatio(landmarks);
        }

        if (yawRaw === null) {
            yawRaw = 0;
        }

        smooth.eyeBlink = ema(smooth.eyeBlink, eyeBlinkRaw, config.emaAlpha);
        smooth.jawOpen = ema(smooth.jawOpen, jawOpenRaw, config.emaAlpha);
        smooth.yawDeg = ema(smooth.yawDeg, yawRaw, config.emaAlpha);

        const eyesClosed = smooth.eyeBlink >= config.drowsyBlink;
        sustained.closedSince = hold(sustained.closedSince, eyesClosed, now);
        const drowsyByEyes = sustained.closedSince !== null
            && now - sustained.closedSince >= config.drowsyMs;

        const jawOpen = smooth.jawOpen >= config.yawnJaw;
        sustained.jawSince = hold(sustained.jawSince, jawOpen, now);
        const yawning = sustained.jawSince !== null
            && now - sustained.jawSince >= config.yawnMs;

        const lookingAway = Math.abs(smooth.yawDeg) >= config.lookAwayDeg;
        sustained.awaySince = hold(sustained.awaySince, lookingAway, now);
        const lookAwayActive = sustained.awaySince !== null
            && now - sustained.awaySince >= config.lookAwayMs;

        return {
            facePresent: true,
            faceLostActive,
            eyeBlink: round(smooth.eyeBlink),
            jawOpen: round(smooth.jawOpen),
            yawDeg: round(smooth.yawDeg),
            drowsyByEyes,
            yawning,
            drowsy: drowsyByEyes || yawning,
            lookAwayActive,
            focused: !faceLostActive && !drowsyByEyes && !yawning && !lookAwayActive,
        };
    }

    /** Dipanggil tiap tick wajah ketika TIDAK ada wajah di frame. */
    function updateMissing(now) {
        facePresent = false;
        sustained.presentSince = null;

        if (sustained.missingSince === null) {
            sustained.missingSince = now;
        }

        if (!faceLostActive && now - sustained.missingSince >= config.faceLostMs) {
            faceLostActive = true;
        }

        return {
            facePresent: false,
            faceLostActive,
            eyeBlink: round(smooth.eyeBlink),
            jawOpen: round(smooth.jawOpen),
            yawDeg: round(smooth.yawDeg),
            drowsyByEyes: false,
            yawning: false,
            drowsy: false,
            lookAwayActive: false,
            focused: false,
        };
    }

    return { update, updateMissing };
}

/** Simpan "sejak" hanya selama kondisi terpenuhi; reset saat kondisi lepas. */
function hold(since, active, now) {
    if (!active) {
        return null;
    }

    return since === null ? now : since;
}

function categoriesOf(blendshapes) {
    const map = {};

    if (blendshapes && blendshapes.length && blendshapes[0].categories) {
        for (const cat of blendshapes[0].categories) {
            map[cat.categoryName] = cat.score;
        }
    }

    return map;
}

function num(value) {
    return typeof value === 'number' ? value : 0;
}

function round(value) {
    return Math.round((value || 0) * 1000) / 1000;
}

/**
 * Heuristik "wajah tertutup" (masker/penutup) — brief §6.12:
 * SAAT KALIBRASI ambil sampel warna pipi (referensi kulit) vs area
 * bawah hidung–dagu. SELAMA SESI ukur jarak warna yang sama; bila
 * melewati ambang DAN stabil ≥ 3 dtk → wajah dianggap tertutup.
 *
 * INI BUKAN MODEL TERLATIH — murni heuristik warna. Keterbatasan:
 * pencahayaan buruk, kacamata, kulit gelap, warna masker mirip kulit.
 * Canvas 64×64 hanya hidup di memori; tidak pernah dikirim ke mana pun.
 */
import { detectionConfig as cfg } from './config.js';

const SAMPLE = 64;
const CHEEK_L = 50;
const CHEEK_R = 280;
const MOUTH_TOP = 6;
const MOUTH_BOT = 164;

function patchColor(ctx, landmark) {
    // Video di-mirror di CSS (scaleX(-1)); sampel ikut dicerminkan supaya
    // koordinat landmark (yang sudah relatif terhadap frame asli) cocok.
    const x = Math.round((1 - landmark.x) * (SAMPLE - 1));
    const y = Math.round(landmark.y * (SAMPLE - 1));
    const data = ctx.getImageData(
        Math.min(SAMPLE - 1, Math.max(0, x - 1)),
        Math.min(SAMPLE - 1, Math.max(0, y - 1)),
        3,
        3,
    ).data;

    let r = 0;
    let g = 0;
    let b = 0;
    const pixels = data.length / 4;

    for (let i = 0; i < data.length; i += 4) {
        r += data[i];
        g += data[i + 1];
        b += data[i + 2];
    }

    return [r / pixels, g / pixels, b / pixels];
}

function avg(a, b) {
    return [(a[0] + b[0]) / 2, (a[1] + b[1]) / 2, (a[2] + b[2]) / 2];
}

function colorDistance(a, b) {
    return Math.sqrt(
        (a[0] - b[0]) ** 2 + (a[1] - b[1]) ** 2 + (a[2] - b[2]) ** 2,
    );
}

/** Ambil pasangan warna (pipi vs mulut) dari frame video sekarang. */
export function sampleCoverage(video, landmarks) {
    if (!landmarks || landmarks.length < MOUTH_BOT) {
        return null;
    }

    const canvas = document.createElement('canvas');
    canvas.width = SAMPLE;
    canvas.height = SAMPLE;
    const ctx = canvas.getContext('2d', { willReadFrequently: true });
    ctx.drawImage(video, 0, 0, SAMPLE, SAMPLE);

    const cheek = avg(
        patchColor(ctx, landmarks[CHEEK_L]),
        patchColor(ctx, landmarks[CHEEK_R]),
    );
    const mouth = avg(
        patchColor(ctx, landmarks[MOUTH_TOP]),
        patchColor(ctx, landmarks[MOUTH_BOT]),
    );

    return { cheek, mouth, distance: colorDistance(cheek, mouth) };
}

export function createFaceCoverage(config = cfg) {
    let baseline = null;
    let calibrateUntil = 0;
    let overSince = null;

    /** Mulai jendela kalibrasi (panggil saat sesi masuk fase kalibrasi/belajar awal). */
    function startCalibration(now) {
        baseline = null;
        calibrateUntil = now + config.coverageCalibrateMs;
        overSince = null;
    }

    /**
     * Hitung status tertutup dari frame sekarang.
     * @returns {{covered:boolean, score:number, calibrated:boolean}}
     */
    function update(video, landmarks, now) {
        const sample = sampleCoverage(video, landmarks);

        if (!sample) {
            return { covered: false, score: 0, calibrated: baseline !== null };
        }

        // Fase kalibrasi: kumpulkan rata-rata jarak warna wajah terbuka.
        if (now <= calibrateUntil) {
            if (baseline === null) {
                baseline = sample.distance;
            } else {
                baseline = baseline * 0.8 + sample.distance * 0.2;
            }

            return { covered: false, score: round(sample.distance), calibrated: false };
        }

        if (baseline === null) {
            // Kalibrasi terlewat (mis. wajah tidak terlihat di awal) — pakai nilai saat pertama terlihat.
            baseline = sample.distance;

            return { covered: false, score: round(sample.distance), calibrated: false };
        }

        const delta = sample.distance - baseline;
        const over = delta > config.coverageDistance;

        overSince = over ? (overSince ?? now) : null;
        const covered = overSince !== null && now - overSince >= config.coverageMs;

        return { covered, score: round(delta), calibrated: true };
    }

    function reset() {
        baseline = null;
        calibrateUntil = 0;
        overSince = null;
    }

    return { startCalibration, update, reset };
}

function round(value) {
    return Math.round(value * 10) / 10;
}

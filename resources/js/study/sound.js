/**
 * Suara peringatan tanpa file audio (brief §6.10): semua nada dibuat
 * langsung dengan Web Audio API (oscillator) — ringan dan offline.
 *
 * Kebijakan autoplay: AudioContext hanya boleh "berbunyi" setelah
 * interaksi pengguna pertama. unlockAudio() dipanggil saat klik/tekan
 * pertama di halaman sesi; sebelum itu semua panggilan diam-diam di-skip.
 */
let ctx = null;
let muted = false;

function ensureContext() {
    if (!ctx) {
        const AudioCtor = window.AudioContext || window.webkitAudioContext;

        if (!AudioCtor) {
            return null;
        }

        ctx = new AudioCtor();
    }

    if (ctx.state === 'suspended') {
        ctx.resume().catch(function () {});
    }

    return ctx;
}

/** Panggil sekali dari gesture pengguna pertama (klik / tombol). */
export function unlockAudio() {
    ensureContext();
}

export function setMuted(value) {
    muted = !!value;
}

export function isMuted() {
    return muted;
}

export function toggleMuted() {
    muted = !muted;

    return muted;
}

/** Satu nada: frekuensi Hz, durasi ms, offset ms, tipe gelombang. */
function tone(freq, durationMs, options = {}) {
    if (muted) {
        return;
    }

    const ac = ensureContext();

    if (!ac) {
        return;
    }

    const start = ac.currentTime + (options.delay || 0) / 1000;
    const duration = durationMs / 1000;
    const gain = options.gain || 0.08;
    const osc = ac.createOscillator();
    const amp = ac.createGain();

    osc.type = options.type || 'sine';
    osc.frequency.value = freq;

    // Envelope halus supaya tidak "mek" (pop) di awal & akhir.
    amp.gain.setValueAtTime(0, start);
    amp.gain.linearRampToValueAtTime(gain, start + 0.02);
    amp.gain.setValueAtTime(gain, start + duration - 0.04);
    amp.gain.linearRampToValueAtTime(0, start + duration);

    osc.connect(amp);
    amp.connect(ac.destination);
    osc.start(start);
    osc.stop(start + duration + 0.05);
}

export const sound = {
    /** Kantuk / menguap: dua nada pelan turun — membangunkan tanpa kaget. */
    drowsy() {
        tone(523, 160);
        tone(392, 200, { delay: 190 });
    },

    /** Menoleh: nada pendek pendek dua kali, lebih tipis. */
    lookAway() {
        tone(440, 120, { gain: 0.05 });
        tone(440, 120, { delay: 160, gain: 0.05 });
    },

    /** Wajah tertutup: tiga nada rendah berkepanjangan — nada serius. */
    faceCovered() {
        tone(330, 220, { gain: 0.1 });
        tone(330, 220, { delay: 260, gain: 0.1 });
        tone(330, 220, { delay: 520, gain: 0.1 });
    },

    /** Menunggu lanjut: dua nada naik ceria — "ayo balik belajar". */
    waiting() {
        tone(659, 150, { gain: 0.07 });
        tone(784, 220, { delay: 170, gain: 0.07 });
    },

    /** Blok belajar tuntas: tiga nada naik (success chime). */
    cycleDone() {
        tone(523, 140, { gain: 0.07 });
        tone(659, 140, { delay: 150, gain: 0.07 });
        tone(784, 240, { delay: 300, gain: 0.07 });
    },

    /** Kalibrasi selesai: satu nada tipis lembut. */
    calibrated() {
        tone(784, 120, { gain: 0.04 });
    },
};

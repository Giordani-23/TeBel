/**
 * Siklus hidup kamera (brief §6.12): 1280×720, selalu audio:false,
 * error dibedakan per jenis supaya pesannya ramah.
 */
export async function openCamera(config) {
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        const err = new Error('Peramban ini tidak mendukung akses kamera.');
        err.kind = 'unsupported';
        throw err;
    }

    try {
        return await navigator.mediaDevices.getUserMedia({
            video: {
                width: { ideal: config.camera.width },
                height: { ideal: config.camera.height },
                facingMode: 'user',
            },
            audio: false,
        });
    } catch (cause) {
        const err = new Error(describeCameraError(cause));
        err.kind = cause && cause.name ? cause.name : 'unknown';
        throw err;
    }
}

function describeCameraError(cause) {
    switch (cause && cause.name) {
        case 'NotAllowedError':
        case 'SecurityError':
            return 'Izin kamera ditolak. Nyalakan izinnya lewat ikon gembok di address bar.';
        case 'NotFoundError':
        case 'OverconstrainedError':
            return 'Kamera tidak ditemukan di perangkat ini.';
        case 'NotReadableError':
        case 'AbortError':
            return 'Kamera sedang dipakai aplikasi lain. Tutup aplikasi itu lalu coba lagi.';
        default:
            return 'Kamera tidak dapat dijalankan. Coba muat ulang halaman.';
    }
}

export function stopCamera(stream) {
    if (stream) {
        stream.getTracks().forEach((track) => track.stop());
    }
}

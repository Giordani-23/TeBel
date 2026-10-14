@extends('layouts.flow')

@section('title', 'Aturan Sesi')

@section('content')
<div class="rules-page">
    {{-- Latar: feed webcam asli yang diblur — sumber cahaya & gerak tetap terasa nyata --}}
    <video class="rules-bg-video" autoplay playsinline muted aria-hidden="true"></video>
    <div class="rules-bg-fallback" aria-hidden="true"></div>
    <div class="rules-vignette" aria-hidden="true"></div>

    {{-- Overlay telemetri dekoratif (opacity rendah, sesuai mockup) --}}
    <span class="telemetry telemetry--tl">
        <span class="telemetry-dot"></span> CAM PREVIEW &bull; 1080P 60FPS
    </span>
    <span class="telemetry telemetry--tr">
        <span class="material-symbols-outlined">photo_camera</span> DEV_SENSOR_01
    </span>
    <span class="telemetry telemetry--bl">ISO AUTO &bull; f/1.8</span>
    <span class="telemetry telemetry--br">LATENCY: 14ms</span>

    <div class="rules-card">
        <span class="rules-eyebrow">
            <span class="telemetry-dot"></span> Pemeriksaan Kamera &amp; Privasi
        </span>
        <h1>Sebelum mulai, baca ini</h1>
        <p class="rules-lead">
            Ikuti panduan berikut agar sistem deteksi fokus dapat bekerja optimal dan akurat selama sesi belajar.
        </p>

        <ol class="rules-list">
            <li class="rules-item">
                <span class="rules-num">01</span>
                <div>
                    <strong>Kamera harus tetap aktif sepanjang sesi berlangsung.</strong>
                    <p>Memastikan keberadaan pengguna dalam ruang monitor belajar.</p>
                </div>
                <span class="material-symbols-outlined rules-item-icon">videocam</span>
            </li>
            <li class="rules-item">
                <span class="rules-num">02</span>
                <div>
                    <strong>Wajah harus terlihat jelas sepenuhnya tanpa masker atau penutup wajah.</strong>
                    <p>Sensor biometrik membutuhkan visibilitas kontur wajah yang utuh.</p>
                </div>
                <span class="material-symbols-outlined rules-item-icon">sentiment_satisfied</span>
            </li>
            <li class="rules-item">
                <span class="rules-num">03</span>
                <div>
                    <strong>Terdeteksi tidak fokus atau wajah tertutup akan memicu peringatan visual.</strong>
                    <p>Notifikasi tenang akan muncul saat tatapan berpaling atau mata tertutup lama.</p>
                </div>
                <span class="material-symbols-outlined rules-item-icon">visibility</span>
            </li>
            <li class="rules-item">
                <span class="rules-num">04</span>
                <div>
                    <strong>Peringatan yang tidak direspons selama 5 menit akan mengakhiri sesi secara otomatis.</strong>
                    <p>Data durasi disimpan secara proporsional sesuai fokus aktual tercatat.</p>
                </div>
                <span class="material-symbols-outlined rules-item-icon">notifications_off</span>
            </li>
        </ol>

        <div class="rules-footer">
            <p class="rules-privacy">
                <span class="material-symbols-outlined">lock</span>
                Data video diproses di peramban lokal &amp; tidak direkam.
            </p>

            <div class="rules-cta-wrap">
                <p class="rules-cam-status" id="cam-status" role="status">Meminta izin kamera&hellip;</p>
                <div class="rules-cam-error" id="cam-error" hidden>
                    <p>
                        <strong>Kamera belum aktif.</strong> Izinkan akses kamera lewat ikon gembok di address bar,
                        lalu klik <em>Coba lagi</em>. Tanpa kamera, sesi deteksi fokus tidak bisa berjalan.
                    </p>
                    <button type="button" class="btn btn-ghost btn-sm" id="cam-retry">Coba lagi</button>
                </div>
                <form method="POST" action="{{ route('sesi.aturan.store') }}" id="rules-form">
                    @csrf
                    <button type="submit" class="btn btn-primary rules-cta" id="rules-cta" aria-disabled="true" disabled>
                        Mengerti, lanjut <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const video = document.querySelector('.rules-bg-video');
    const form = document.getElementById('rules-form');
    const cta = document.getElementById('rules-cta');
    const statusEl = document.getElementById('cam-status');
    const errorEl = document.getElementById('cam-error');
    const retryBtn = document.getElementById('cam-retry');
    let stream = null;

    function setGranted() {
        statusEl.textContent = 'Kamera aktif — kamu siap lanjut.';
        statusEl.classList.add('is-ok');
        errorEl.hidden = true;
        cta.setAttribute('aria-disabled', 'false');
        cta.disabled = false;
    }

    function setDenied() {
        statusEl.textContent = 'Kamera belum aktif.';
        statusEl.classList.remove('is-ok');
        errorEl.hidden = false;
        cta.setAttribute('aria-disabled', 'true');
        cta.disabled = true;
    }

    async function requestCamera() {
        statusEl.textContent = 'Meminta izin kamera…';
        errorEl.hidden = true;

        try {
            stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
            video.srcObject = stream;
            await video.play();
            setGranted();
        } catch (err) {
            setDenied();
        }
    }

    function stopCamera() {
        if (stream) {
            stream.getTracks().forEach((track) => track.stop());
            stream = null;
        }
    }

    form.addEventListener('submit', stopCamera);

    retryBtn.addEventListener('click', requestCamera);
    window.addEventListener('pagehide', stopCamera);

    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        setDenied();
    } else {
        requestCamera();
    }
})();
</script>
@endpush

@extends('layouts.flow')

@section('title', 'Arahan Hand Gesture')

@section('content')
<div class="flow-page gesture-page">
    <div class="glow glow-teal" style="top: -160px; left: -180px;"></div>
    <div class="glow glow-green" style="bottom: -140px; right: -160px;"></div>

    <div class="gesture-wrap">
        <span class="flow-eyebrow flow-eyebrow--upper">
            <span class="material-symbols-outlined">sensors</span> Kontrol Tanpa Sentuh
        </span>
        <h1>Kenalan dulu sama gesture-nya</h1>
        <p class="flow-lead">
            Kendalikan jalannya sesi belajar tanpa memecah konsentrasi dengan gestur tangan alami.
        </p>

        <div class="gesture-grid">
            <article class="gesture-card">
                <span class="gesture-icon"><span class="material-symbols-outlined">front_hand</span></span>
                <h2>Mulai</h2>
                <p>Mulai atau lanjutkan hitungan timer belajar.</p>
                <footer><span>Telapak Terbuka</span><span class="gesture-dot"></span></footer>
            </article>

            <article class="gesture-card">
                <span class="gesture-icon"><span class="material-symbols-outlined">pan_tool</span></span>
                <h2>Jeda</h2>
                <p>Jeda timer sementara saat Anda perlu rehat sejenak.</p>
                <footer><span>Genggaman</span><span class="gesture-dot"></span></footer>
            </article>

            <article class="gesture-card">
                <span class="gesture-icon"><span class="material-symbols-outlined">touch_app</span></span>
                <h2>Berhenti</h2>
                <p>Akhiri sesi belajar lebih awal jika telah tuntas.</p>
                <footer><span>Telunjuk Tegak</span><span class="gesture-dot"></span></footer>
            </article>

            <article class="gesture-card">
                <span class="gesture-icon"><span class="material-symbols-outlined">vaccines</span></span>
                <h2>Lompat istirahat</h2>
                <p>Lewati sesi fokus langsung ke waktu istirahat.</p>
                <footer><span>Dua Jari (V)</span><span class="gesture-dot"></span></footer>
            </article>

            <article class="gesture-card">
                <span class="gesture-icon"><span class="material-symbols-outlined">waving_hand</span></span>
                <h2>Tutup notifikasi</h2>
                <p>Hilangkan notifikasi distraksi yang muncul di layar.</p>
                <footer><span>Lambaian Samping</span><span class="gesture-dot"></span></footer>
            </article>
        </div>

        <div class="gesture-footer">
            <span class="sensor-pill" id="sensor-pill">
                <span class="telemetry-dot"></span> <span id="sensor-label">Memeriksa kamera&hellip;</span>
            </span>
            <a href="{{ route('sesi.timer') }}" class="btn btn-primary gesture-cta">
                Siap, lanjut atur timer <span class="material-symbols-outlined">arrow_forward</span>
            </a>
            <p class="gesture-note">
                Gesture bersifat opsional — semua fungsi juga tersedia sebagai tombol di halaman sesi.
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const label = document.getElementById('sensor-label');
    const pill = document.getElementById('sensor-pill');

    // Izin kamera sudah diberikan di halaman aturan — cek cepat lalu langsung lepas.
    async function checkSensor() {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            label.textContent = 'Kamera tidak tersedia';
            pill.classList.add('is-off');
            return;
        }

        try {
            const stream = await navigator.mediaDevices.getUserMedia({ video: true });
            stream.getTracks().forEach((track) => track.stop());
            label.textContent = 'Sensor kamera aktif';
        } catch (err) {
            label.textContent = 'Kamera tidak aktif';
            pill.classList.add('is-off');
        }
    }

    checkSensor();
})();
</script>
@endpush

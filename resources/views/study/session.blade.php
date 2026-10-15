@extends('layouts.flow')

@section('title', 'Sesi Belajar Aktif')

@push('head')
    <script>
        window.__TEBEL__ = {
            debugAllowed: @json(app()->isLocal()),
            aturanUrl: @json(route('sesi.aturan')),
            reviewUrl: @json(route('sesi.review')),
            settings: @json($settings),
        };
    </script>
    @vite('resources/js/study/session-main.js')
@endpush

@section('content')
<div class="flow-page session-page">
    <header class="session-header">
        <p class="session-mode" id="session-mode">SESI BELAJAR AKTIF</p>
        <div class="session-rep-pill">
            <div class="session-rep-text">
                <span>Repetisi <span id="rep-current">1</span> dari <span id="rep-total">{{ $settings['repetitions'] }}</span></span>
                <span class="session-rep-bar"><span id="rep-bar-fill"></span></span>
            </div>
            <span class="session-rep-icon"><span class="material-symbols-outlined">all_inclusive</span></span>
        </div>
    </header>

    <div class="session-panel">
        <video id="session-video" autoplay playsinline muted></video>
        <div class="session-panel-fallback" aria-hidden="true"></div>

        <p class="session-rec" aria-hidden="true">
            <span class="session-rec-dot"></span>
            REC <span id="rec-clock">00:00:00</span> | Scene 9 | Active study session | Light Mode
        </p>

        <span class="session-face-chip" id="face-chip">
            <span class="telemetry-dot"></span> <span id="face-chip-text">Wajah terdeteksi</span>
        </span>
    </div>

    <div class="session-timer-card">
        <svg class="session-ring" viewBox="0 0 100 100" aria-hidden="true">
            <circle class="session-ring-track" cx="50" cy="50" r="42"></circle>
            <circle class="session-ring-fill" id="ring-fill" cx="50" cy="50" r="42"></circle>
        </svg>
        <p class="session-time" id="session-time">--:--</p>
        <p class="session-timer-label" id="timer-label">Menyiapkan sesi&hellip;</p>
    </div>

    <div class="session-controls">
        <button type="button" class="btn btn-ghost btn-sm" id="btn-pause">
            <span class="material-symbols-outlined">pause</span> <span id="btn-pause-text">Jeda</span>
        </button>
        <button type="button" class="btn btn-ghost btn-sm" id="btn-skip-break" hidden>
            <span class="material-symbols-outlined">skip_next</span> Lompat ke istirahat
        </button>
        <button type="button" class="btn btn-ghost btn-sm" id="btn-mute" title="Matikan suara" aria-pressed="false">
            <span class="material-symbols-outlined">volume_up</span> Suara
        </button>
        <button type="button" class="btn btn-ghost btn-sm" id="btn-stop">
            <span class="material-symbols-outlined">stop</span> Berhenti
        </button>
    </div>

    <footer class="session-gesture-pill">
        <span class="session-gesture-label">HAND GESTURE :</span>
        <span id="gesture-chips" class="session-gesture-chips">
            <span class="session-gesture-chip" data-action="mulai">
                <span class="material-symbols-outlined">front_hand</span> Mulai
                <span class="session-gesture-progress"></span>
            </span>
            <span class="session-gesture-sep">&bull;</span>
            <span class="session-gesture-chip" data-action="jeda">
                <span class="material-symbols-outlined">pan_tool</span> Jeda
                <span class="session-gesture-progress"></span>
            </span>
            <span class="session-gesture-sep">&bull;</span>
            <span class="session-gesture-chip" data-action="lompat">
                <span class="material-symbols-outlined">vaccines</span> Lompat
                <span class="session-gesture-progress"></span>
            </span>
            <span class="session-gesture-sep">&bull;</span>
            <span class="session-gesture-chip" data-action="berhenti">
                <span class="material-symbols-outlined">touch_app</span> Berhenti
                <span class="session-gesture-progress"></span>
            </span>
            <span class="session-gesture-sep">&bull;</span>
            <span class="session-gesture-chip" data-action="tutup">
                <span class="material-symbols-outlined">waving_hand</span> Tutup peringatan
            </span>
        </span>
    </footer>
</div>
@endsection

@push('scripts')
<script>
// Kamera, deteksi, mesin timer, peringatan & suara semuanya dikelola
// modul resources/js/study/session-main.js (Fase 5-6) lewat helper Vite di head.
// Kalau kamera tiba-tiba tidak tersedia, modul itu sendiri yang mengalihkan
// ke halaman aturan.
</script>
@endpush

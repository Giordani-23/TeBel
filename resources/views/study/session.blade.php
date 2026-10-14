@extends('layouts.flow')

@section('title', 'Sesi Belajar Aktif')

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
        <button type="button" class="btn btn-ghost btn-sm" id="btn-stop">
            <span class="material-symbols-outlined">stop</span> Berhenti
        </button>
    </div>

    <footer class="session-gesture-pill">
        <span class="session-gesture-label">HAND GESTURE :</span>
        <span id="gesture-chips" class="session-gesture-chips">
            <span class="session-gesture-chip" data-mode="study">
                <span class="material-symbols-outlined">front_hand</span> Mulai
            </span>
            <span class="session-gesture-sep">&bull;</span>
            <span class="session-gesture-chip" data-mode="study">
                <span class="material-symbols-outlined">pan_tool</span> Jeda
            </span>
            <span class="session-gesture-sep">&bull;</span>
            <span class="session-gesture-chip">
                <span class="material-symbols-outlined">waving_hand</span> Tutup peringatan
            </span>
        </span>
    </footer>
</div>
@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    const settings = @json($settings);
    const STORAGE_KEY = 'tebel.session';

    const modeEl = document.getElementById('session-mode');
    const repCurrentEl = document.getElementById('rep-current');
    const repBarFill = document.getElementById('rep-bar-fill');
    const timeEl = document.getElementById('session-time');
    const labelEl = document.getElementById('timer-label');
    const ringFill = document.getElementById('ring-fill');
    const recClock = document.getElementById('rec-clock');
    const btnPause = document.getElementById('btn-pause');
    const btnPauseText = document.getElementById('btn-pause-text');
    const btnSkip = document.getElementById('btn-skip-break');
    const btnStop = document.getElementById('btn-stop');
    const video = document.getElementById('session-video');

    const RING_CIRCUMFERENCE = 2 * Math.PI * 42;
    ringFill.style.strokeDasharray = String(RING_CIRCUMFERENCE);

    let mode = 'study';                 // 'study' | 'break'
    let paused = false;
    let remaining = settings.study_minutes * 60;
    let total = remaining;
    let repetition = 1;
    const startedAt = new Date();
    let studySeconds = 0;
    let focusSeconds = 0;

    function pad(n) { return String(n).padStart(2, '0'); }

    function formatClock(seconds) {
        return pad(Math.floor(seconds / 60)) + ':' + pad(seconds % 60);
    }

    function updateRing() {
        const progress = total > 0 ? remaining / total : 0;
        ringFill.style.strokeDashoffset = String(RING_CIRCUMFERENCE * (1 - progress));
    }

    function updateRepBar() {
        repCurrentEl.textContent = String(repetition);
        const progress = repetition / settings.repetitions;
        repBarFill.style.width = Math.round(progress * 100) + '%';
    }

    function render() {
        timeEl.textContent = formatClock(remaining);
        recClock.textContent = '00:' + formatClock(studySeconds);
        updateRing();
        updateRepBar();
    }

    function setMode(next) {
        mode = next;
        paused = false;
        btnPauseText.textContent = 'Jeda';

        if (mode === 'study') {
            modeEl.textContent = 'SESI BELAJAR AKTIF';
            labelEl.textContent = 'Sedang belajar';
            total = settings.study_minutes * 60;
            remaining = total;
            btnSkip.hidden = true;
        } else {
            modeEl.textContent = 'SESI ISTIRAHAT AKTIF';
            labelEl.textContent = 'Waktu istirahat';
            total = settings.break_minutes * 60;
            remaining = total;
            btnSkip.hidden = false;
            btnSkip.querySelector('.material-symbols-outlined').textContent = 'play_arrow';
            btnSkip.childNodes[btnSkip.childNodes.length - 1].textContent = ' Lanjut belajar';
        }

        render();
    }

    function finishSession(endReason) {
        const endedAt = new Date();
        const payload = {
            planned_study_minutes: settings.study_minutes,
            planned_break_minutes: settings.break_minutes,
            planned_repetitions: settings.repetitions,
            completed_repetitions: repetition > settings.repetitions
                ? settings.repetitions
                : (endReason === 'completed' ? repetition : repetition - 1),
            study_seconds: studySeconds,
            focus_seconds: focusSeconds,
            drowsy_count: 0,
            face_covered_count: 0,
            face_lost_count: 0,
            end_reason: endReason,
            started_at: startedAt.toISOString(),
            ended_at: endedAt.toISOString(),
        };

        sessionStorage.setItem(STORAGE_KEY, JSON.stringify(payload));
        window.location.replace(@json(route('sesi.review')));
    }

    function onTick() {
        if (paused) return;

        if (mode === 'study') {
            studySeconds += 1;
            focusSeconds += 1; // Fase 4: dummy — deteksi nyata menyusul di Fase 5
        }

        remaining -= 1;
        render();

        if (remaining > 0) return;

        if (mode === 'study') {
            if (repetition >= settings.repetitions) {
                finishSession('completed');
            } else {
                setMode('break');
            }
        } else {
            repetition += 1;
            setMode('study');
        }
    }

    btnPause.addEventListener('click', function () {
        paused = !paused;
        btnPauseText.textContent = paused ? 'Lanjut' : 'Jeda';
        labelEl.textContent = paused
            ? (mode === 'study' ? 'Belajar dijeda' : 'Istirahat dijeda')
            : (mode === 'study' ? 'Sedang belajar' : 'Waktu istirahat');
    });

    btnSkip.addEventListener('click', function () {
        if (mode === 'break') {
            repetition += 1;
            if (repetition > settings.repetitions) {
                finishSession('completed');
            } else {
                setMode('study');
            }
        } else {
            setMode('break');
        }
    });

    btnStop.addEventListener('click', function () {
        if (window.confirm('Akhiri sesi sekarang dan simpan hasilnya?')) {
            finishSession('user_stopped');
        }
    });

    // Kamera: izin sudah diberikan di halaman aturan; kalau tiba-tiba tidak tersedia, kembali ke aturan.
    if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
        navigator.mediaDevices.getUserMedia({ video: { width: 1280, height: 720, facingMode: 'user' }, audio: false })
            .then(function (stream) { video.srcObject = stream; })
            .catch(function () {
                window.location.replace(@json(route('sesi.aturan')));
            });
    } else {
        window.location.replace(@json(route('sesi.aturan')));
    }

    window.addEventListener('pagehide', function () {
        if (video.srcObject) {
            video.srcObject.getTracks().forEach(function (track) { track.stop(); });
        }
    });

    setMode('study');
    setInterval(onTick, 1000);
})();
</script>
@endpush

/**
 * Wiring halaman sesi: mesin timer + peringatan + suara + DOM.
 * Dipanggil session-main.js SETELAH pipeline deteksi siap
 * (kalibrasi butuh wajah, jadi tidak boleh mulai sebelum kamera jalan).
 *
 * Sinyal masuk (dari session-main.js / deteksi):
 *   tebel:focus-state {focused}        tebel:face {present}
 *   tebel:condition   {kind, active}   tebel:gesture {action}
 *   tebel:gesture-progress {action, progress}   tebel:wave
 */
import { createTimerEngine } from './timerEngine.js';
import { createAlerts } from './alerts.js';
import { sound, unlockAudio, toggleMuted, isMuted } from './sound.js';

const STORAGE_KEY = 'tebel.session';
let started = false;

export function initSessionTimer(options = {}) {
    if (started) {
        return;
    }

    const boot = window.__TEBEL__ || {};
    const settings = boot.settings || {};
    const speed = options.speed || 1;

    if (!settings.study_minutes || !settings.repetitions) {
        return;
    }

    started = true;

    const modeEl = document.getElementById('session-mode');
    const repCurrentEl = document.getElementById('rep-current');
    const repBarFill = document.getElementById('rep-bar-fill');
    const timeEl = document.getElementById('session-time');
    const labelEl = document.getElementById('timer-label');
    const ringFill = document.getElementById('ring-fill');
    const recClock = document.getElementById('rec-clock');
    const btnPause = document.getElementById('btn-pause');
    const btnPauseText = document.getElementById('btn-pause-text');
    const btnPauseIcon = btnPause.querySelector('.material-symbols-outlined');
    const btnSkip = document.getElementById('btn-skip-break');
    const btnStop = document.getElementById('btn-stop');
    const btnMute = document.getElementById('btn-mute');

    const RING_CIRCUMFERENCE = 2 * Math.PI * 42;

    if (ringFill) {
        ringFill.style.strokeDasharray = String(RING_CIRCUMFERENCE);
    }

    const alerts = createAlerts({
        onContinue: function () {
            engine.action('continue');
        },
    });

    const engine = createTimerEngine(settings, {
        speed: speed,
        onEvent: handleEngineEvent,
    });

    // Kebijakan autoplay: buka kunci audio pada interaksi pertama.
    ['pointerdown', 'keydown'].forEach(function (name) {
        document.addEventListener(name, unlockAudio, { once: true });
    });

    function handleEngineEvent(event) {
        if (event.type === 'alert') {
            alerts.show(event.kind);

            if (typeof sound[event.kind] === 'function') {
                sound[event.kind]();
            }

            return;
        }

        if (event.type === 'cycle') {
            sound.cycleDone();
            return;
        }

        if (event.type === 'calibrated') {
            sound.calibrated();
            return;
        }

        if (event.type === 'finished') {
            sessionStorage.setItem(STORAGE_KEY, JSON.stringify(engine.getPayload()));
            window.location.replace(boot.reviewUrl || '/');
        }
    }

    function pad(n) {
        return String(n).padStart(2, '0');
    }

    function formatClock(seconds) {
        return pad(Math.floor(seconds / 60)) + ':' + pad(seconds % 60);
    }

    function render(view) {
        if (modeEl) {
            modeEl.textContent = view.mode === 'break'
                ? 'SESI ISTIRAHAT AKTIF'
                : 'SESI BELAJAR AKTIF';
        }

        if (timeEl) {
            timeEl.textContent = formatClock(view.remaining);
        }

        if (labelEl) {
            labelEl.textContent = view.label;
        }

        if (recClock) {
            recClock.textContent = '00:' + formatClock(view.studySeconds);
        }

        if (ringFill) {
            const progress = view.total > 0 ? view.remaining / view.total : 0;
            ringFill.style.strokeDashoffset = String(RING_CIRCUMFERENCE * (1 - progress));
        }

        if (repCurrentEl) {
            repCurrentEl.textContent = String(view.repetition);
        }

        if (repBarFill) {
            repBarFill.style.width = Math.round((view.repetition / view.repetitions) * 100) + '%';
        }

        if (btnPauseText) {
            btnPauseText.textContent = view.paused ? 'Lanjut' : 'Jeda';
        }

        if (btnPauseIcon) {
            btnPauseIcon.textContent = view.paused ? 'play_arrow' : 'pause';
        }

        if (btnSkip) {
            btnSkip.hidden = view.mode !== 'break';

            if (view.mode === 'break') {
                btnSkip.querySelector('.material-symbols-outlined').textContent = 'play_arrow';
                btnSkip.childNodes[btnSkip.childNodes.length - 1].textContent = ' Lanjut belajar';
            }
        }

        alerts.updateCountdown(view.alertCountdown);
    }

    // Tombol padanan.
    if (btnPause) {
        btnPause.addEventListener('click', function () {
            engine.action('togglePause');
        });
    }

    if (btnSkip) {
        btnSkip.addEventListener('click', function () {
            engine.action('skip');
        });
    }

    if (btnStop) {
        btnStop.addEventListener('click', function () {
            if (window.confirm('Akhiri sesi sekarang dan simpan hasilnya?')) {
                engine.action('stop');
            }
        });
    }

    function renderMute() {
        if (!btnMute) {
            return;
        }

        btnMute.querySelector('.material-symbols-outlined').textContent = isMuted()
            ? 'volume_off'
            : 'volume_up';
        btnMute.setAttribute('aria-pressed', isMuted() ? 'true' : 'false');
        btnMute.title = isMuted() ? 'Nyalakan suara' : 'Matikan suara';
    }

    if (btnMute) {
        btnMute.addEventListener('click', function () {
            unlockAudio();
            toggleMuted();
            renderMute();
        });

        renderMute();
    }

    // Sinyal dari mesin deteksi (session-main.js).
    document.addEventListener('tebel:focus-state', function (event) {
        engine.setConditions({ focused: !!(event.detail && event.detail.focused) });
    });

    document.addEventListener('tebel:face', function (event) {
        engine.setConditions({ facePresent: !!(event.detail && event.detail.present) });
    });

    document.addEventListener('tebel:condition', function (event) {
        const map = {
            drowsy: 'drowsy',
            look_away: 'lookAway',
            face_lost: 'faceLost',
            covered: 'covered',
        };
        const key = map[event.detail && event.detail.kind];

        if (key) {
            const patch = {};
            patch[key] = !!(event.detail && event.detail.active);
            engine.setConditions(patch);
        }
    });

    document.addEventListener('tebel:gesture', function (event) {
        const action = event.detail && event.detail.action;

        if (action === 'mulai') {
            if (engine.view().phase === 'waiting') {
                engine.action('continue');
            } else {
                engine.action('resume');
            }
        } else if (action === 'jeda') {
            engine.action('pause');
        } else if (action === 'lompat') {
            engine.action('skip');
        } else if (action === 'berhenti') {
            // Tahan 2 detik sudah jadi konfirmasi — tanpa dialog.
            engine.action('stop');
        }
    });

    document.addEventListener('tebel:gesture-progress', function (event) {
        const action = event.detail && event.detail.action;
        const progress = (event.detail && event.detail.progress) || 0;

        document.querySelectorAll('.session-gesture-chip[data-action]').forEach(function (chip) {
            const bar = chip.querySelector('.session-gesture-progress');
            const match = chip.getAttribute('data-action') === action && progress > 0;

            chip.classList.toggle('is-active', match);

            if (bar) {
                bar.style.width = match ? Math.round(progress * 100) + '%' : '0';
            }
        });
    });

    document.addEventListener('tebel:wave', function () {
        if (alerts.isVisible()) {
            alerts.hide();
        }
    });

    // Tick detik + render.
    render(engine.view());
    setInterval(function () {
        render(engine.tick(1));
    }, 1000);
}

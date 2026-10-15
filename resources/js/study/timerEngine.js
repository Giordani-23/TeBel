/**
 * Mesin state sesi belajar (brief §6.11) — logika murni, tanpa DOM.
 *
 * Fase (phase):
 *   calibration → study ⇄ break → waiting → (study berikutnya | finished)
 *   study bisa dipause manual (paused), pause otomatis (wajah hilang), atau
 *   ditahan + hitung mundur 5 menit (wajah tertutup).
 *
 * Sinyal deteksi masuk lewat setConditions(); aksi pengguna masuk lewat
 * action(); hasil keluar lewat getView() + event onEvent:
 *   {type:'alert', kind}          — tampilkan peringatan (kantuk/menoleh/tertutup/menunggu)
 *   {type:'calibrated'}           — kalibrasi selesai
 *   {type:'cycle'}                — satu blok belajar tuntas (saatnya istirahat)
 *   {type:'finished', endReason}  — sesi berakhir; UI menyimpan payload lalu pindah review
 *
 * speed (debug lokal saja): mempercepat SEMUA durasi /speed — termasuk
 * logika 5 menit — supaya satu sesi penuh bisa diuji dalam hitungan detik.
 */
export function createTimerEngine(settings, options = {}) {
    const speed = Math.max(1, options.speed || 1);
    const onEvent = options.onEvent || function () {};
    const autoStopSeconds = 300 / speed;      // logika 5 menit (tertutup & menunggu lanjut)
    const calibrationSeconds = 3 / speed;
    const waitingRemindSeconds = Math.max(2, 8 / speed);

    const studyTotal = settings.study_minutes * 60 / speed;
    const breakTotal = settings.break_minutes * 60 / speed;
    const totalRepetitions = settings.repetitions;

    let phase = 'calibration';
    let paused = false;          // jeda manual (tombol / gesture Jeda)
    let autoPaused = false;      // wajah hilang → pause otomatis
    let covered = false;         // wajah tertutup → pause + hitung mundur autoStop
    let coveredRemaining = 0;    // detik menuju berhenti otomatis
    let waitingRemaining = 0;    // detik menuju berhenti otomatis (menunggu lanjut)
    let waitingSinceEmit = 0;
    let calibRemaining = calibrationSeconds;
    let remaining = studyTotal;
    let total = studyTotal;
    let repetition = 1;
    let blocksCompleted = 0;
    let studySeconds = 0;
    let focusSeconds = 0;
    let drowsyCount = 0;
    let coveredCount = 0;
    let lostCount = 0;
    let endReason = null;

    const startedAt = new Date();

    // Baseline supaya kondisi yang sudah aktif sebelum masuk study tidak
    // langsung dihitung sebagai kejadian baru.
    let last = {
        focused: true,
        facePresent: true,
        drowsy: false,
        lookAway: false,
        faceLost: false,
        covered: false,
    };
    let current = { ...last };

    function emit(event) {
        onEvent(event);
    }

    function resetBaselines() {
        last = { ...current };
    }

    function enterStudy() {
        phase = 'study';
        paused = false;
        autoPaused = false;
        covered = false;
        coveredRemaining = 0;
        remaining = studyTotal;
        total = studyTotal;
        resetBaselines();
    }

    function enterBreak() {
        phase = 'break';
        paused = false;
        autoPaused = false;
        covered = false;
        coveredRemaining = 0;
        remaining = breakTotal;
        total = breakTotal;
        resetBaselines();
    }

    function enterWaiting() {
        phase = 'waiting';
        paused = false;
        autoPaused = false;
        covered = false;
        waitingRemaining = autoStopSeconds;
        waitingSinceEmit = 0;
        resetBaselines();
        emit({ type: 'alert', kind: 'waiting_continue' });
    }

    function finish(reason) {
        if (phase === 'finished') {
            return;
        }

        phase = 'finished';
        endReason = reason;
        emit({ type: 'finished', endReason: reason });
    }

    function studyRunning() {
        return phase === 'study' && !paused && !autoPaused && !covered;
    }

    /** Satu detik berlalu — dipanggil UI tiap detik. */
    function tick(dtSeconds = 1) {
        if (phase === 'finished') {
            return view();
        }

        if (phase === 'calibration') {
            const faceOk = speed > 1 || (current.facePresent && !current.covered);

            if (faceOk) {
                calibRemaining -= dtSeconds;

                if (calibRemaining <= 0) {
                    enterStudy();
                    emit({ type: 'calibrated' });
                }
            }

            return view();
        }

        if (phase === 'study') {
            if (covered) {
                coveredRemaining -= dtSeconds;

                if (coveredRemaining <= 0) {
                    finish('auto_face_covered');
                    return view();
                }
            } else if (studyRunning()) {
                studySeconds += dtSeconds;

                if (current.focused) {
                    focusSeconds += dtSeconds;
                }

                remaining -= dtSeconds;

                if (remaining <= 0) {
                    blocksCompleted += 1;
                    emit({ type: 'cycle' });

                    if (repetition >= totalRepetitions) {
                        finish('completed');
                    } else {
                        enterBreak();
                    }
                }
            }

            return view();
        }

        if (phase === 'break') {
            if (!paused) {
                remaining -= dtSeconds;

                if (remaining <= 0) {
                    enterWaiting();
                }
            }

            return view();
        }

        // phase === 'waiting'
        waitingRemaining -= dtSeconds;
        waitingSinceEmit += dtSeconds;

        if (waitingSinceEmit >= waitingRemindSeconds) {
            waitingSinceEmit = 0;
            emit({ type: 'alert', kind: 'waiting_continue' });
        }

        if (waitingRemaining <= 0) {
            finish('auto_no_response');
        }

        return view();
    }

    /**
     * Terima sinyal deteksi terbaru (dipanggil kapan pun berubah).
     * Naiknya kondisi (rising edge) = satu kejadian untuk dihitung / diaerti.
     * Mode speed>1 (uji cepat lokal): sinyal wajah diabaikan — kamera uji
     * sering tidak punya wajah nyata, dan yang diuji adalah alur timer.
     */
    function setConditions(next) {
        current = { ...current, ...next };

        if (speed > 1) {
            return;
        }

        // Analisis fokus hanya aktif saat belajar (brief §6.11).
        if (phase !== 'study') {
            last = { ...current };
            return;
        }

        if (current.drowsy && !last.drowsy) {
            drowsyCount += 1;
            emit({ type: 'alert', kind: 'drowsy' });
        }

        if (current.lookAway && !last.lookAway) {
            emit({ type: 'alert', kind: 'look_away' });
        }

        if (current.faceLost && !last.faceLost) {
            lostCount += 1;
            autoPaused = true;
        }

        if (!current.faceLost && last.faceLost) {
            autoPaused = false;
        }

        if (current.covered && !last.covered) {
            coveredCount += 1;
            covered = true;
            coveredRemaining = autoStopSeconds;
            emit({ type: 'alert', kind: 'face_covered' });
        }

        if (!current.covered && last.covered) {
            covered = false;
            coveredRemaining = 0;
        }

        last = { ...current };
    }

    /**
     * Aksi pengguna: tombol padanan ATAU gesture.
     * 'pause' | 'resume' | 'togglePause' | 'skip' | 'stop' | 'continue'
     */
    function action(name) {
        if (phase === 'finished') {
            return;
        }

        if (name === 'stop') {
            finish('user_stopped');
            return;
        }

        if (name === 'continue' && phase === 'waiting') {
            repetition += 1;
            enterStudy();
            return;
        }

        if (name === 'togglePause' || name === 'pause' || name === 'resume') {
            if (phase !== 'study' && phase !== 'break') {
                return;
            }

            if (name === 'pause') {
                paused = true;
            } else if (name === 'resume') {
                paused = false;
            } else {
                paused = !paused;
            }

            return;
        }

        if (name === 'skip') {
            if (phase === 'break') {
                // Lompat istirahat → langsung blok belajar berikutnya.
                repetition += 1;
                enterStudy();
                return;
            }

            if (phase === 'study') {
                blocksCompleted += 1;
                emit({ type: 'cycle' });

                if (repetition >= totalRepetitions) {
                    finish('completed');
                } else {
                    enterBreak();
                }
            }
        }
    }

    function label() {
        if (phase === 'calibration') {
            if (speed > 1) {
                return 'Kalibrasi (mode cepat)';
            }

            if (!current.facePresent) {
                return 'Arahkan wajah ke kamera…';
            }

            if (current.covered) {
                return 'Lepas penutup wajah…';
            }

            return 'Kalibrasi wajah — tahan sebentar';
        }

        if (phase === 'waiting') {
            return 'Menunggu lanjut belajar…';
        }

        if (phase === 'break') {
            return paused ? 'Istirahat dijeda' : 'Waktu istirahat';
        }

        if (phase === 'study') {
            if (covered) {
                return 'Wajah tertutup — timer ditahan';
            }

            if (autoPaused) {
                return 'Menunggu wajah kembali…';
            }

            return paused ? 'Belajar dijeda' : 'Sedang belajar';
        }

        return 'Sesi selesai';
    }

    function alertCountdown() {
        if (phase === 'study' && covered) {
            return Math.max(0, Math.ceil(coveredRemaining));
        }

        if (phase === 'waiting') {
            return Math.max(0, Math.ceil(waitingRemaining));
        }

        return null;
    }

    function view() {
        return {
            phase,
            mode: phase === 'break' ? 'break' : 'study',
            paused,
            autoPaused,
            covered,
            remaining: Math.max(0, Math.ceil(remaining)),
            total,
            repetition,
            repetitions: totalRepetitions,
            studySeconds,
            focusSeconds,
            blocksCompleted,
            drowsyCount,
            coveredCount,
            lostCount,
            calibRemaining: Math.max(0, Math.ceil(calibRemaining)),
            alertCountdown: alertCountdown(),
            label: label(),
            finished: phase === 'finished',
            endReason,
            speed,
        };
    }

    /** Payload untuk sessionStorage → halaman review (kontrak field review.blade). */
    function getPayload() {
        return {
            planned_study_minutes: settings.study_minutes,
            planned_break_minutes: settings.break_minutes,
            planned_repetitions: settings.repetitions,
            completed_repetitions: Math.min(blocksCompleted, totalRepetitions),
            study_seconds: studySeconds,
            focus_seconds: focusSeconds,
            drowsy_count: drowsyCount,
            face_covered_count: coveredCount,
            face_lost_count: lostCount,
            end_reason: endReason || 'user_stopped',
            started_at: startedAt.toISOString(),
            ended_at: new Date().toISOString(),
        };
    }

    return { tick, setConditions, action, getPayload, view };
}

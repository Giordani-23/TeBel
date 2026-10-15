/**
 * Entry halaman sesi (Fase 5): kamera + pipeline deteksi MediaPipe.
 * Hasil deteksi disebar sebagai event di document supaya mesin timer
 * (Fase 6) bisa menyimak tanpa bergantung pada struktur modul ini:
 *   tebel:engine          {status: 'loading'|'ready'|'error', message}
 *   tebel:face            {present}
 *   tebel:focus-state     {focused}
 *   tebel:condition       {kind: 'drowsy'|'look_away'|'face_lost'|'covered', active}
 *   tebel:gesture         {action: 'mulai'|'jeda'|'berhenti'|'lompat'}
 *   tebel:gesture-progress{action, progress}
 *   tebel:wave            {}
 *   tebel:metrics         {fps, eyeBlink, jawOpen, yawDeg, coverage, ...}
 */
import { detectionConfig } from './config.js';
import { openCamera, stopCamera } from './camera.js';
import { createVisionPipeline } from './vision.js';
import { createFaceMetrics } from './faceMetrics.js';
import { createFaceCoverage } from './faceCoverage.js';
import { createGestureActions } from './gestures.js';
import { createWaveDetector } from './waveDetector.js';
import { createDebugOverlay } from './debugOverlay.js';
import { initSessionTimer } from './session-timer.js';

const boot = window.__TEBEL__ || {};
const params = new URLSearchParams(window.location.search);
const debugOn = params.get('debug') === '1' && boot.debugAllowed === true;
// ?speed=N (hanya lokal): percepat SEMUA durasi sesi /N untuk uji cepat.
const rawSpeed = parseInt(params.get('speed'), 10);
const sessionSpeed = boot.debugAllowed && rawSpeed > 1 ? rawSpeed : 1;

function emit(name, detail) {
    document.dispatchEvent(new CustomEvent(name, { detail }));
}

(async function start() {
    const video = document.getElementById('session-video');
    const chip = document.getElementById('face-chip');
    const chipText = document.getElementById('face-chip-text');

    if (!video) {
        return;
    }

    setChip('Memuat sensor…', 'loading');
    emit('tebel:engine', { status: 'loading' });

    let stream = null;
    let pipeline = null;
    let rafId = 0;
    let running = true;

    const faceMetrics = createFaceMetrics(detectionConfig);
    const faceCoverage = createFaceCoverage(detectionConfig);
    const gestureActions = createGestureActions(detectionConfig);
    const waveDetector = createWaveDetector(detectionConfig);
    const overlay = createDebugOverlay(debugOn);

    let calibrated = false;
    let lastFaceAt = 0;
    let lastGestureAt = 0;
    let frames = 0;
    let fpsWindowStart = 0;
    let fps = 0;

    let last = {
        facePresent: false,
        eyeBlink: 0,
        jawOpen: 0,
        yawDeg: 0,
        coverage: 0,
        drowsy: false,
        lookAwayActive: false,
        covered: false,
        focused: false,
        gesture: null,
        gestureScore: 0,
    };

    try {
        stream = await openCamera(detectionConfig);
        video.srcObject = stream;
        await video.play();

        pipeline = await createVisionPipeline(detectionConfig);
        setChip('Wajah tidak terdeteksi', 'lost');
        emit('tebel:engine', { status: 'ready' });
        // Mesin timer (Fase 6) baru mulai SETELAH deteksi siap — kalibrasi butuh wajah.
        initSessionTimer({ speed: sessionSpeed });
    } catch (err) {
        setChip('Kamera bermasalah', 'lost');
        emit('tebel:engine', { status: 'error', message: err.message });

        if (boot.aturanUrl) {
            window.location.replace(boot.aturanUrl);
        }

        return;
    }

    function setChip(text, state) {
        if (!chipText) {
            return;
        }

        chipText.textContent = text;
        chip.classList.toggle('is-lost', state === 'lost');
        chip.classList.toggle('is-loading', state === 'loading');
    }

    function loop() {
        if (!running) {
            return;
        }

        rafId = requestAnimationFrame(loop);

        if (video.readyState < 2) {
            return;
        }

        const now = performance.now();
        countFps(now);

        if (now - lastFaceAt >= 1000 / detectionConfig.faceFps) {
            lastFaceAt = now;
            runFaceTick(now);
        }

        if (now - lastGestureAt >= 1000 / detectionConfig.gestureFps) {
            lastGestureAt = now;
            runGestureTick(now);
        }

        overlay.update({ fps, state: 'ready', ...last });
    }

    function runFaceTick(now) {
        const face = pipeline.detectFace(video, now);
        const found = face && face.faceLandmarks && face.faceLandmarks.length > 0;
        let metrics;

        if (found) {
            const landmarks = face.faceLandmarks[0];

            if (!calibrated) {
                faceCoverage.startCalibration(now);
                calibrated = true;
            }

            metrics = faceMetrics.update(
                face.faceBlendshapes,
                landmarks,
                face.facialTransformationMatrixes && face.facialTransformationMatrixes[0],
                now,
            );

            const coverage = faceCoverage.update(video, landmarks, now);
            metrics.covered = coverage.covered;
            metrics.coverage = coverage.score;
        } else {
            metrics = faceMetrics.updateMissing(now);
            metrics.covered = false;
            metrics.coverage = 0;
        }

        publishFace(metrics);
    }

    function runGestureTick(now) {
        const gesture = pipeline.detectGesture(video, now);
        let category = null;
        let score = 0;
        let landmarks = null;

        if (gesture && gesture.gestures && gesture.gestures.length && gesture.gestures[0].length) {
            const top = gesture.gestures[0][0];
            category = top.categoryName;
            score = top.score;
            landmarks = gesture.landmarks && gesture.landmarks[0];
        }

        last.gesture = category || null;
        last.gestureScore = score;

        if (category === 'Open_Palm' && landmarks && waveDetector.push(landmarks, now)) {
            emit('tebel:wave', {});
        }

        const outcome = gestureActions.update(category, score, now);
        emit('tebel:gesture-progress', { action: category, progress: outcome.progress });

        if (outcome.action) {
            emit('tebel:gesture', { action: outcome.action });
        }
    }

    function publishFace(metrics) {
        const faceChanged = metrics.facePresent !== last.facePresent;

        last = { ...last, ...metrics };

        if (faceChanged) {
            emit('tebel:face', { present: metrics.facePresent });
            setChip(
                metrics.facePresent ? 'Wajah terdeteksi' : 'Wajah tidak terdeteksi',
                metrics.facePresent ? 'ok' : 'lost',
            );
        }

        emitCondition('drowsy', metrics.drowsy);
        emitCondition('look_away', metrics.lookAwayActive);
        emitCondition('face_lost', metrics.faceLostActive);
        emitCondition('covered', metrics.covered);
        emit('tebel:focus-state', { focused: metrics.focused });
        emit('tebel:metrics', {
            fps,
            facePresent: metrics.facePresent,
            eyeBlink: metrics.eyeBlink,
            jawOpen: metrics.jawOpen,
            yawDeg: metrics.yawDeg,
            coverage: metrics.coverage,
            drowsy: metrics.drowsy,
            lookAway: metrics.lookAwayActive,
            covered: metrics.covered,
            faceLost: metrics.faceLostActive,
            focused: metrics.focused,
            gesture: last.gesture,
            gestureScore: last.gestureScore,
        });
    }

    const conditionState = { drowsy: false, look_away: false, face_lost: false, covered: false };

    function emitCondition(kind, active) {
        if (conditionState[kind] === active) {
            return;
        }

        conditionState[kind] = active;
        emit('tebel:condition', { kind, active });
    }

    function countFps(now) {
        frames += 1;

        if (fpsWindowStart === 0) {
            fpsWindowStart = now;
        }

        if (now - fpsWindowStart >= 1000) {
            fps = Math.round((frames * 1000) / (now - fpsWindowStart));
            frames = 0;
            fpsWindowStart = now;
        }
    }

    // Sembunyikan tab → jeda analisis (jangan dihitung wajah hilang).
    document.addEventListener('visibilitychange', function () {
        running = !document.hidden;

        if (running) {
            lastFaceAt = 0;
            lastGestureAt = 0;
            loop();
        } else {
            cancelAnimationFrame(rafId);
        }
    });

    window.addEventListener('pagehide', function () {
        running = false;
        cancelAnimationFrame(rafId);
        stopCamera(stream);

        if (pipeline) {
            pipeline.close();
        }
    });

    loop();
})();

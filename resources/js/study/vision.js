/**
 * Pipeline MediaPipe Tasks Vision: FaceLandmarker + GestureRecognizer.
 * WASM & model di-host lokal (hasil npm run setup:mediapipe).
 * Coba delegate GPU dulu; kalau gagal, jatuh ke CPU.
 */
import {
    FilesetResolver,
    FaceLandmarker,
    GestureRecognizer,
} from '@mediapipe/tasks-vision';
import { detectionConfig as cfg } from './config.js';

async function createWithFallback(create, fileset, options) {
    try {
        return await create(fileset, {
            ...options,
            baseOptions: { ...options.baseOptions, delegate: 'GPU' },
        });
    } catch {
        return await create(fileset, {
            ...options,
            baseOptions: { ...options.baseOptions, delegate: 'CPU' },
        });
    }
}

export async function createVisionPipeline(config = cfg) {
    const fileset = await FilesetResolver.forVisionTasks(config.wasmPath);

    const [faceLandmarker, gestureRecognizer] = await Promise.all([
        createWithFallback((f, o) => FaceLandmarker.createFromOptions(f, o), fileset, {
            baseOptions: { modelAssetPath: config.faceModel },
            runningMode: 'VIDEO',
            numFaces: 1,
            outputFaceBlendshapes: true,
            outputFacialTransformationMatrixes: true,
        }),
        createWithFallback((f, o) => GestureRecognizer.createFromOptions(f, o), fileset, {
            baseOptions: { modelAssetPath: config.gestureModel },
            runningMode: 'VIDEO',
            numHands: 1,
        }),
    ]);

    /** Deteksi wajah satu frame; timestampMs harus monoton naik. */
    function detectFace(video, timestampMs) {
        return faceLandmarker.detectForVideo(video, timestampMs);
    }

    /** Deteksi gesture satu frame; timestampMs harus monoton naik. */
    function detectGesture(video, timestampMs) {
        return gestureRecognizer.recognizeForVideo(video, timestampMs);
    }

    function close() {
        faceLandmarker.close();
        gestureRecognizer.close();
    }

    return { detectFace, detectGesture, close };
}

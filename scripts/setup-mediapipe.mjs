/**
 * Menyiapkan MediaPipe Tasks Vision untuk dipakai lokal:
 * 1. Menyalin file WASM dari node_modules ke public/mediapipe/wasm
 * 2. Mengunduh 2 model pre-trained ke public/models/
 *
 * Jalankan: npm run setup:mediapipe
 * Sengaja hosting lokal (bukan CDN) supaya demo tidak bergantung internet.
 */
import { cp, mkdir, writeFile } from 'node:fs/promises';
import { existsSync } from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.dirname(fileURLToPath(import.meta.url)) + '/..';
const wasmSrc = path.join(root, 'node_modules/@mediapipe/tasks-vision/wasm');
const wasmDest = path.join(root, 'public/mediapipe/wasm');
const modelsDir = path.join(root, 'public/models');

const MODELS = [
    {
        name: 'face_landmarker.task',
        url: 'https://storage.googleapis.com/mediapipe-models/face_landmarker/face_landmarker/float16/1/face_landmarker.task',
    },
    {
        name: 'gesture_recognizer.task',
        url: 'https://storage.googleapis.com/mediapipe-models/gesture_recognizer/gesture_recognizer/float16/1/gesture_recognizer.task',
    },
];

async function main() {
    if (!existsSync(wasmSrc)) {
        throw new Error(`Folder WASM tidak ditemukan di ${wasmSrc}. Jalankan "npm install" dulu.`);
    }

    await mkdir(path.dirname(wasmDest), { recursive: true });
    await cp(wasmSrc, wasmDest, { recursive: true });
    console.log(`WASM disalin ke ${wasmDest}`);

    await mkdir(modelsDir, { recursive: true });

    for (const model of MODELS) {
        const dest = path.join(modelsDir, model.name);

        if (existsSync(dest)) {
            console.log(`Sudah ada, dilewati: ${model.name}`);
            continue;
        }

        console.log(`Mengunduh ${model.name}…`);
        const response = await fetch(model.url);

        if (!response.ok) {
            throw new Error(`Gagal mengunduh ${model.name} (HTTP ${response.status}). ` +
                `Unduh manual dari ${model.url} lalu simpan sebagai ${dest}`);
        }

        await writeFile(dest, Buffer.from(await response.arrayBuffer()));
        console.log(`Tersimpan: ${dest}`);
    }

    console.log('Selesai. MediaPipe siap dipakai tanpa internet.');
}

main().catch((err) => {
    console.error(err.message);
    process.exit(1);
});

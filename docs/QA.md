# QA TeBel — Checklist & Hasil Verifikasi

Terakhir diperbarui: **15 Oktober 2026** (Fase 7).
Cara uji manual: `php artisan serve` + `npm run dev` (atau `npm run build`), login `test@example.com / password`.

## Checklist QA brief (Bagian 8 nomor 1–8)

| # | Skenario | Status | Bukti / catatan |
|---|---|---|---|
| 1 | **Izin kamera**: izinkan, tolak, tidak ada kamera | ✅ | Halaman aturan menampilkan preview webcam + status langsung; CTA nonaktif + kotak pesan saat ditolak (klik "Coba lagi" untuk izin ulang). Gerbang **server-side**: `/sesi/gesture`, `/sesi/timer`, `/sesi/mulai` menolak dibuka tanpa `session('study.camera_ok')` — dibuktikan `SessionFlowTest`. Tidak ada kamera → pesan "Peramban ini tidak mendukung…" + kembali ke aturan. |
| 2 | **Sesi pendek** (belajar 1 mnt, istirahat 1 mnt, 2 repetisi) sampai review & tersimpan | ✅ | E2E headless Chrome (kamera palsu, `?speed=20`): login → aturan → gesture → timer → sesi **completed** → review terisi → payload `end_reason: completed`, `completed_repetitions: 1`, `study_seconds: 15`. Batas bawah stepper: belajar 5 mnt / istirahat 1 mnt / repetisi 1 (config) — uji memakai 5/1/1. Submit review → muncul di Riwayat (test `StudySessionStoreTest` + `RiwayatTest`). |
| 3 | **Tutup mata ±2 dtk → alert kantuk. Menoleh ±3 dtk → alert menoleh** | ✅* | Unit test engine Node (37 assertions): rising-edge kantuk → event alert + `drowsy_count`, timer tetap jalan; menoleh → alert. Ambang nyata di `resources/js/study/config.js` (blink ≥0.55 selama 1.5 dtk; yaw ≥25° selama 3 dtk; EMA smoothing). *\*Perlu kalibrasi manual dengan wajah asli — lihat "Belum teruji otomatis".* |
| 4 | **Keluar frame → timer pause otomatis, kembali → lanjut** | ✅* | Unit test engine: `face_lost` → `autoPaused`, timer membeku, `face_lost_count` naik; lepas → jalan lagi. FaceLandmarker menandai wajah hilang setelah 2 dtk, kembali stabil 1 dtk. |\*| 5 | **Masker/kain → alert + hitung mundur 5 mnt; lepas → batal** | ✅* | Unit test engine: `covered` → alert + countdown 300 dtk + timer pause; lepas → timer lanjut; tertutup terus → `auto_face_covered`. Heuristik warna pipi vs mulut (kalibrasi 3 dtk, Δ>35 stabil 3 dtk) di `faceCoverage.js`. |\*| 6 | **Tiap gesture berfungsi (tahan 1 dtk); lambaian menutup alert hanya saat alert tampil** | ✅* | `gestures.js`: skor ≥0.6, stabil 1 dtk (Berhenti tahan 2 dtk), cooldown 2 dtk; progress bar chip bergerak. Wave: ≥3 perubahan arah/1.5 dtk/amplitudo 8%; handler menutup alert **hanya** bila `alerts.isVisible()`. Padanan tombol selalu ada. |\*| 7 | **Istirahat habis diabaikan → alert berulang → berhenti otomatis 5 mnt** (uji 15 dtk) | ✅ | E2E headless: sesi 2 repetisi `?speed=20` (5 mnt → 15 dtk) → alert "Waktunya lanjut belajar!" tampil + berulang → diabaikan → `auto_no_response` + teks alasan tampil di review. Screenshot: `docs/` QA dijalankan lokal. Unit test engine memvalidasi 300 dtk tanpa respons. |
| 8 | **Tutup tab/pindah halaman → lampu kamera mati** | ✅ | `session-main.js`: event `pagehide` → `stopCamera()` (semua track dihentikan) + `pipeline.close()` + batal RAF. `visibilitychange` → jeda analisis (pindah tab ≠ wajah hilang). |

\* Skenario dependen kamera/wajah nyata: logika sudah terkunci unit test + struktur siap; **sensitivitas dengan wajah asli perlu cek manual** (lihat bawah).

## QA tambahan Fase 7

| Aspek | Status | Catatan |
|---|---|---|
| Kata "Pomodoro" tidak ada di UI | ✅ | Test `SessionFlowTest::test_no_flow_page_mentions_the_forbidden_timer_name` |
| Tidak ada fitur "target" | ✅ | Tidak ditemukan di seluruh view |
| Istilah "mata pelajaran" (bukan "mata kuliah") | ✅ | Diperbaiki di Fase 7 (placeholder pencarian riwayat); dikunci test baru `RiwayatTest` |
| Burger menu ≤640px | ✅ | Fase 7: tombol kanan-atas → panel Home/About/Riwayat; tutup dengan X/Esc/klik luar; tanpa JS nav tetap tampil |
| Riwayat untuk guest | ✅ | Banner "Mode tamu aktif", pencarian nonaktif, daftar kosong |
| CTA "Mulai Sesi Belajar" untuk guest → login | ✅ | Fase 2/4 |
| Overflow horizontal di mobile | ✅ | Home & riwayat dites 390px: `scrollWidth == clientWidth` (glow riwayat di-clip) |
| Screenshot vs PNG desain | ✅ | Home/About/Riwayat/Auth (Fase 2–3) & 5 halaman alur sesi (Fase 4) dianalisis satu per satu; deviasi terdokumentasi di PROGRESS tiap fase |
| Aksesibilitas dasar | ✅ | `lang="id"`, aria-label tombol ikon (burger, stepper, avatar, suara), `role="alertdialog"` peringatan, `aria-pressed` mute, label input, reduced-motion untuk animasi peringatan |
| Performa sesi | ✅ | Deteksi wajah 12 FPS / gesture 9 FPS (bukan 60); loop dijeda saat tab tersembunyi; overlay debug hanya `?debug=1` + lokal |
| Test suite | ✅ | `php artisan test --compact` → **60/60 passed (249 asersi)** |
| Build | ✅ | `npm run build` sukses; `php artisan view:cache` sukses |

## Belum teruji otomatis (butuh manusia + kamera asli)

1. **Sensitivitas kantuk/menoleh/masker dengan wajah sungguhan** — di lingkungan headless kamera palsu tidak punya wajah. Cara mengecek: buka `/sesi/mulai?debug=1`, amati overlay (`eyeBlink`, `yaw`, `coverage Δ`), lalu tutup mata ±2 dtk / menoleh ±3 dtk / tutup mulut kain.
2. **Bunyi peringatan** — Web Audio tidak bisa diverifikasi di headless; kode oscillator sudah sesuai pola; cek manual (klik sekali dulu di halaman).
3. **Gesture tangan di depan webcam asli** — stabil/tidaknya terangkat & pencahayaan.

Kalau terasa kurang peka: setel ambang di `resources/js/study/config.js` (semua angka ada di komentar brief §6.12).

## Keterbatasan yang diketahui (jujur)

- **Deteksi masker = heuristik warna**, bukan model AI: pencahayaan berubah drastis atau kain sewarna kulit bisa membuat salah baca (false negative/positive). Kalibrasi awal ±3 dtk wajib dan wajah harus terlihat dulu.
- **Font ikon/teks dari Google Fonts** — butuh internet saat memuat halaman (MediaPipe WASM + model sudah lokal, aman offline untuk deteksi).
- **Mute suara tidak permanen** (reset saat reload halaman).
- **Firefox/Safari** umumnya jalan tapi tidak dioptimalkan; pengembangan di Chrome.
- Mode `?speed=` **mengabaikan sinyal wajah** (kamera uji sering tanpa wajah) — hanya untuk mempercepat alur, bukan untuk menguji deteksi.

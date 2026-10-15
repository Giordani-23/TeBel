# TeBel — Teman Belajar

Website belajar untuk siswa SMK yang mendeteksi **fokus, kantuk, dan wajah tertutup lewat webcam** (semuanya diproses lokal di peramban — tidak ada gambar/video yang dikirim ke server), lalu menjalankan **ritme belajar-istirahat** dengan gesture tangan sebagai kontrol.

Dibangun dengan **Laravel 13 + Blade + MySQL + Tailwind CSS 4 + MediaPipe Tasks Vision (WebAssembly)**.

## Persyaratan

| Komponen | Versi minimal |
|---|---|
| PHP | 8.4 |
| Composer | 2.x |
| Node.js | 20+ (dikembangkan di 22) |
| MySQL | 8.x (atau MariaDB 10.4+) |
| Peramban | Chrome/Edge terbaru (butuh WebGL & kamera) |

## Instalasi dari nol

```bash
# 1. Salin dependensi PHP & JS
composer install
npm install

# 2. Siapkan environment
cp .env.example .env
php artisan key:generate

# 3. Sesuaikan .env — minimal isi kredensial MySQL:
#    DB_DATABASE=tebel
#    DB_USERNAME=root
#    DB_PASSWORD=

# 4. Unduh aset MediaPipe SEKALI (WASM + 2 model, ± 30 MB → public/)
npm run setup:mediapipe

# 5. Buat tabel + akun demo (test@example.com / password)
php artisan migrate --seed

# 6. Jalankan
php artisan serve          # http://127.0.0.1:8000
npm run dev                # mode kembang (Vite watch)
# — atau —
npm run build              # aset produksi (wajib sebelum demo tanpa npm run dev)
```

Buka `http://127.0.0.1:8000`, masuk dengan **test@example.com / password** (atau daftar akun baru), lalu klik **Mulai Sesi Belajar**.

> Butuh kamera & izinnya; halaman aturan akan memandu. Suara peringatan mulai berbunyi setelah klik pertama di halaman (kebijakan autoplay peramban).

## Cara pakai sesi

1. **Aturan sesi** — izinkan kamera (wajib; tidak bisa dilewati).
2. **Arahan gesture** — 5 gesture: telapak = mulai, kepalan = jeda, telunjuk tegak (tahan 2 dtk) = berhenti, dua jari V = lompat istirahat, **lambaian tangan = tutup peringatan**. Selalu ada tombol padanan.
3. **Atur timer** — belajar 5–120 mnt, istirahat 1–30 mnt, repetisi 1–10 (default 25/5/4); repetisi terakhir tanpa istirahat.
4. **Sesi aktif** — kalibrasi ±3 detik, lalu hitung mundur berjalan. Sistem menahan timer saat wajah hilang, memperingati kantuk/menoleh (visual + suara), dan menghitung mundur 5 menit saat wajah tertutup (lepas penutup = batal).
5. **Review** — catat mata pelajaran + catatan → tersimpan ke **Riwayat Belajar** (skor fokus, filter, ekspor CSV).

## Mode uji (lokal saja)

| Parameter | Fungsi |
|---|---|
| `/sesi/mulai?debug=1` | Overlay metrik deteksi (FPS, blink, yaw, coverage, gesture) — hanya di `APP_LOCAL` |
| `/sesi/mulai?speed=10` | Percepat SEMUA durasi ÷ 10 (5 menit → 30 detik) — memudahkan demo & QA |

## Menjalankan test

```bash
php artisan test --compact     # 60 test feature (PHPUnit)
```

## Struktur singkat

```
app/Http/Controllers/    Public pages, riwayat, alur sesi, sesi & API
resources/views/         Blade: layouts, partials, home/about, auth, study, history
resources/js/study/      Mesin sesi: camera, vision (MediaPipe), timerEngine,
                         alerts (SVG lucu), sound (Web Audio), session-main (entry)
resources/css/app.css    Tailwind + token desain + gaya per-halaman (tanpa utilitas masif)
public/mediapipe/, public/models/   WASM + model lokal (hasil setup:mediapipe)
docs/                    PROGRESS, ARCHITECTURE, QA, PRESENTASI
```

## Keterbatasan (jujur)

- **Deteksi masker/penutup** memakai heuristik sederhana (pergeseran warna area mulut-hidung setelah kalibrasi), bukan model klasifikasi — bisa salah pada pencahayaan ekstrem atau kain berwarna mirip kulit.
- Ikon Material Sans & font dari Google Fonts — **butuh internet saat memuat halaman** (model MediaPipe & WASM sudah lokal, tidak butuh internet).
- Suara peringatan dibuat Web Audio (tanpa file); mute tidak permanen setelah reload.
- Dikembangkan & diuji di Chrome; Firefox/Safari umumnya jalan tapi belum dioptimalkan.

Dokumentasi lain: [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md) · [`docs/QA.md`](docs/QA.md) · [`docs/PRESENTASI.md`](docs/PRESENTASI.md) · [`docs/PROGRESS.md`](docs/PROGRESS.md)

## License

Proyek magang internal — tidak untuk distribusi.

# PROMPT UTAMA: IMPLEMENTASI WEB "TeBel (Teman Belajar)"

> Dokumen ini adalah brief lengkap untuk AI coding agent (opencode). Baca SELURUH dokumen sebelum menulis kode apa pun.
> Pemilik project: Kristo, siswa SMK jurusan RPL yang sedang magang. **Ini pertama kalinya ia memakai Laravel di project nyata.** Karena itu setiap tahap wajib dijelaskan dengan bahasa Indonesia yang runtut dan mudah dipahami pemula (lihat Bagian 1.4).

---

## 0. RINGKASAN 30 DETIK

TeBel adalah **website pendamping belajar** untuk siswa. Siswa daftar dan login, lalu memulai sesi belajar dengan timer (belajar → istirahat → berulang). Selama sesi, **kamera di browser** memantau fokus (mata, wajah tertutup, wajah hilang) dan membaca **gesture tangan** untuk mengontrol sesi. Peringatan tampil sebagai gambar lucu + suara. Setelah sesi, siswa mengisi review (mapel + materi) dan hasilnya tersimpan di database, lalu bisa dilihat di halaman **Riwayat Belajar**.

- **Backend + frontend:** Laravel (PHP) + Blade, database MySQL.
- **Deteksi kamera:** JavaScript di browser memakai MediaPipe Tasks Vision (model pre-trained, tanpa training). **Video tidak pernah dikirim ke server.**
- **Tampilan:** harus mengikuti desain Figma buatan Kristo (Bagian 5 dan 6).
- **Target:** selesai dalam 3 minggu oleh satu orang pemula, jadi **jangan menambah fitur di luar dokumen ini**.

---

## 1. ATURAN KERJA UNTUK AGENT

### 1.1 Bekerja per FASE, berhenti di tiap checkpoint
Pekerjaan dibagi menjadi fase (Bagian 11). Kerjakan **satu fase**, jalankan verifikasinya, tulis penjelasan (1.4), lalu **BERHENTI dan tunggu Kristo mengetik "lanjut"**. Jangan menggabungkan beberapa fase tanpa izin.

### 1.2 Sebelum menulis kode di tiap fase
1. Periksa kondisi project saat ini (`ls`, `git status`, `php artisan about`, isi `routes/web.php`, `resources/`). Kristo sudah sempat membuat project Laravel dan kerangka awal (layout, navbar, footer, `app.css`). **Gunakan dan rapikan yang sudah ada. Jangan membuat ulang dari nol dan jangan menimpa tanpa alasan.**
2. Kalau ada hal yang bertentangan atau tidak jelas, **tanya Kristo** sebelum mengerjakan. Jangan menebak untuk hal yang mahal diulang (skema database, struktur route). Untuk hal kecil (jarak, warna turunan), ambil keputusan terbaik lalu catat di penjelasan.
3. Buat daftar tugas (todo) untuk fase itu dan centang satu per satu.

### 1.3 Prinsip kode
- Ikuti konvensi Laravel: Controller tipis, validasi lewat **Form Request**, Eloquent model dengan `$fillable` / casts, nama route (`->name()`), migrasi untuk semua perubahan database, **tidak ada SQL mentah** kecuali terpaksa.
- **Autentikasi ditulis manual** (AuthController + Auth facade + Hash), **jangan memasang Breeze/Jetstream/Fortify/Livewire/Inertia**. Alasannya: desain sudah custom, Breeze membawa Tailwind, dan Kristo ingin backend custom sebagai nilai plus.
- **CSS:** **Tailwind CSS** untuk utility (layout, spacing, responsif) + **CSS variables sebagai design tokens** (Bagian 5) yang tetap didefinisikan di `:root` dan dipetakan ke tema Tailwind. **Dilarang memakai Bootstrap/library UI lain.** *(Diubah dari keputusan awal "tanpa Tailwind" — Kristo memilih Tailwind agar tampilan lebih cepat disesuaikan, lihat 1.6.)*
- **JavaScript:** vanilla JS (ES modules) lewat Vite. **Jangan memakai React/Vue/Alpine/jQuery.** Satu-satunya dependensi runtime frontend: `@mediapipe/tasks-vision`.
- Komentar kode dalam **bahasa Indonesia**, singkat dan menjelaskan *kenapa*, bukan *apa*. Nama variabel, fungsi, kelas, dan tabel dalam bahasa Inggris.
- Semua teks yang dilihat pengguna dalam **bahasa Indonesia**.
- Satu fase = satu atau beberapa commit git yang rapi. Format pesan: `feat(auth): tambah halaman login dan daftar`. Jangan melakukan `git push`.
- Jangan menyimpan secret di repo. Perbarui `.env.example` setiap menambah variabel `.env`.
- Jangan melakukan operasi destruktif (`migrate:fresh`, hapus folder, `git reset --hard`) tanpa izin eksplisit Kristo. Khusus `migrate:fresh --seed` boleh dijalankan di database lokal `tebel` **setelah** bertanya.

### 1.4 WAJIB: Penjelasan di akhir setiap fase
Di akhir tiap fase, tulis ke chat **dan** tambahkan ke file `docs/PROGRESS.md` (buat kalau belum ada) dengan format persis ini:

```
## Fase N: <nama fase>  (tanggal)

### Apa yang sudah dikerjakan
<ringkasan 3-6 kalimat dalam bahasa awam>

### File yang dibuat / diubah
| File | Fungsi |
|---|---|
| path/ke/file | satu kalimat: file ini untuk apa |

### Penjelasan per bagian (untuk pemula)
<Untuk setiap konsep penting: apa itu, kenapa dipakai di sini, bagaimana alurnya.
 Contoh konsep: route, controller, middleware, migration, Eloquent, Blade @extends/@include,
 Form Request, session, Vite, getUserMedia, MediaPipe, dll. Pakai analogi dan potongan kode kecil.>

### Alur data / alur kerja
<diagram teks sederhana, mis: Browser -> Route -> Controller -> Model -> DB -> View>

### Cara menjalankan dan mengetes
<perintah persis + hal yang harus terlihat di browser>

### Yang berbeda dari desain / keputusan yang saya ambil
<daftar transparan: apa yang tidak 100% sama dengan Figma dan alasannya, termasuk asumsi>

### Masalah yang belum selesai / risiko
<jujur. Kalau ada yang belum dites atau belum jalan, tulis di sini. Jangan klaim "selesai" kalau belum diverifikasi.>

### Pertanyaan untuk Kristo (kalau ada)
```

Aturan penjelasan: bahasa santai tapi jelas, tidak menggurui, tidak memakai istilah tanpa penjelasan, **tidak mengarang** hasil tes. Hanya laporkan yang benar-benar sudah dijalankan.

### 1.5 Verifikasi sebelum bilang "selesai"
Sebelum menutup fase: jalankan `php artisan route:list`, `php artisan test`, `npm run build` (tidak boleh error), buka halaman terkait dan cek tampilan terhadap PNG desain (kalau tersedia browser/screenshot tool). Laporkan hasil sebenarnya.

### 1.6 Keputusan Kristo (sudah dikonfirmasi Fase 0 — jangan ditanya lagi)

| # | Keputusan | Dampak ke dokumen |
|---|---|---|
| 1 | **Tailwind CSS dipakai** (menggantikan aturan asli "CSS biasa tanpa framework"), karena tampilan lebih cepat disesuaikan. Token warna/shadow/radius tetap di `:root`. | §1.3, §4 |
| 2 | **Mode istirahat menampilkan webcam pengguna**, bukan foto ilustrasi (PNG hanya contoh). | §6.8; foto istirahat tidak perlu diexport |
| 3 | Default timer **25 / 5 / 4** menit (belajar/istirahat/repetisi), **user bebas mengubah** di halaman Setting Timer. | §6.7 |
| 4 | Tombol **"Lupa password?" tidak dibuat** (belum dibutuhkan). | §6.3 |
| 5 | **Ekspor CSS Figma tidak dilakukan** — cukup PNG. Angka jarak/warna = perkiraan dari PNG + token. | §5.1 |
| 6 | **Foto "Webcam Stream HUD Preview" (Home) pakai placeholder** dulu; foto asli menyusul. | §6.1 |
| 7 | **Git commit per fase dibolehkan**; `git push` tetap dilarang. | §1.3 |
| 8 | Struktur `design/` dibiarkan **flat** (semua PNG rata di `design/`); reorganisasi folder ditunda. | §4.1 |
| 9 | **MySQL lokal dinyalakan manual oleh Kristo** sebelum fase yang butuh database. | §4 |
| 10 | MediaPipe belum pernah dipakai Kristo → penjelasan tiap konsep di Fase 5 wajib ekstra runtut. | §1.4 |

---

## 2. KONTEKS & TUJUAN PRODUK

**Nama aplikasi:** TeBel (Teman Belajar)
**Pengguna:** siswa (SMK/SMA) dan mahasiswa yang belajar mandiri.
**Masalah:** belajar mandiri mudah terdistraksi, mengantuk, atau lupa istirahat.
**Solusi:** timer belajar-istirahat + pemantau fokus lewat webcam + kontrol tanpa menyentuh keyboard (gesture) + riwayat belajar yang tersimpan.

**Tujuan (goals):**
1. Siswa bisa membuat akun, login, dan logout dengan aman.
2. Siswa bisa menjalankan sesi belajar penuh (aturan → panduan gesture → atur timer → sesi → review).
3. Sistem mendeteksi: wajah hilang, wajah tertutup (masker/penutup), mata tertutup lama (mengantuk), menguap, dan menoleh/berpaling, lalu memberi peringatan.
4. Sesi bisa dikontrol dengan 5 gesture tangan, dan **selalu** ada tombol alternatif.
5. Hasil sesi tersimpan per akun dan tampil di Riwayat Belajar dengan skor fokus, filter, dan pencarian.
6. Privasi: semua pemrosesan video terjadi di browser. Tidak ada gambar/video/audio yang dikirim atau disimpan.
7. Tampilan **sesuai desain Figma**: elegan, bersih, tenang, cocok untuk website belajar.

**Di luar cakupan (JANGAN dibuat):**
- Dashboard admin / manajemen user oleh admin.
- Fitur "target belajar", checklist target harian, rekomendasi belajar, kartu profil lengkap, tracking postur, widget timer terpisah.
- Metode belajar lain selain siklus belajar-istirahat yang ada di dokumen ini.
- Login sosial (Google dll), verifikasi email, reset password, upload foto profil, multi-bahasa, mode gelap, PWA.
- Menyimpan atau mengunggah frame/video kamera ke server dalam bentuk apa pun.
- Training model machine learning (MediaPipe memakai model pre-trained).

---

## 3. ATURAN KERAS UNTUK ISI / UI (JANGAN DILANGGAR)

1. **Kata "Pomodoro" tidak boleh muncul di UI sama sekali** (teks, title, meta, placeholder, alert). Di teks About desain tertulis "ritme Pomodoro adaptif": **ganti** dengan "ritme belajar-istirahat adaptif". Nama kelas/variabel di kode juga hindari kata ini.
2. **Tidak ada fitur "target"** di mana pun.
3. Istilah untuk siswa SMK: ganti "mata kuliah" menjadi **"mata pelajaran"** (mis. placeholder pencarian di Riwayat). Placeholder email "nama@kampus.ac.id" diganti **"nama@email.com"**.
4. Peringatan memakai **gambar ilustrasi lucu + suara**, bukan notifikasi teks biasa.
5. Menu **"Riwayat Belajar" tampil juga untuk guest** (sesuai desain; guest melihat tampilan kosong + tombol "Masuk untuk mulai").
6. Tombol **"Mulai Sesi Belajar"** di Home tampil untuk semua pengunjung. Kalau guest mengklik, diarahkan ke login dulu, dan setelah berhasil login langsung dilanjutkan ke alur sesi (gunakan mekanisme `intended` Laravel).
7. Desain desktop-first lebar 1280px. Tetap buat responsif yang wajar (Bagian 5.6).

---

## 4. TECH STACK & STRUKTUR PROJECT

| Lapisan | Pilihan |
|---|---|
| Framework | Laravel (versi stabil terbaru), PHP ≥ 8.2 |
| Database | MySQL (nama DB: `tebel`, user `root`, tanpa password di lokal) |
| Template | Blade |
| Bundler | Vite (bawaan Laravel) |
| CSS | Tailwind CSS + CSS variables (design tokens) |
| JS | Vanilla ES modules |
| Deteksi | `@mediapipe/tasks-vision` (Face Landmarker + Gesture Recognizer) |
| Font | Plus Jakarta Sans (400/500/600/700) + Material Symbols Outlined (Google Fonts) |
| Test | PHPUnit/Pest bawaan Laravel (feature test) |
| Locale/zona waktu | `APP_LOCALE=id`, `APP_TIMEZONE=Asia/Jakarta` |

### 4.1 Struktur folder target
```
app/
  Http/
    Controllers/ AuthController, StudySessionController, HistoryController, PageController
    Requests/    LoginRequest, RegisterRequest, TimerSettingsRequest, StoreStudySessionRequest
  Models/        User, StudySession
  Policies/      StudySessionPolicy
database/
  migrations/    ..._create_study_sessions_table
  factories/     StudySessionFactory
  seeders/       DemoSeeder (HANYA untuk environment local)
resources/
  css/           app.css (token + base), components/*.css, pages/*.css (diimport dari app.css)
  js/
    app.js
    study/ camera.js, vision.js, faceMetrics.js, faceCoverage.js, gestures.js,
           waveDetector.js, timerEngine.js, alerts.js, sound.js, sessionState.js, debugOverlay.js
  views/
    layouts/app.blade.php
    partials/ navbar, footer, auth-card, alert-modal, flash
    components/ (komponen Blade anonim: button, stepper, stat-card, session-card, focus-badge)
    home.blade.php, about.blade.php
    auth/ login.blade.php, register.blade.php
    history/ index.blade.php
    study/ rules, gesture-guide, timer-setup, session, review (.blade.php)
public/
  images/        logo.svg|png, hero.*, break.*, alerts/*.svg
  models/        face_landmarker.task, gesture_recognizer.task   (diunduh via script)
  mediapipe/wasm/ (disalin dari node_modules via script)
design/
  css/           file CSS ekspor Figma (baris pertama tiap file = nama frame)
  png/           PNG tiap frame (sumber kebenaran visual)
docs/            PROGRESS.md, ARCHITECTURE.md
scripts/         setup-mediapipe.mjs
```

### 4.2 Route dan hak akses

| URL | Nama route | Method | Akses | Controller / View |
|---|---|---|---|---|
| `/` | `home` | GET | publik | `home` |
| `/about` | `about` | GET | publik | `about` |
| `/riwayat` | `riwayat` | GET | publik (guest = tampilan kosong) | `history.index` |
| `/masuk` | `login` | GET | guest saja | `auth.login` |
| `/masuk` | `login.store` | POST | guest saja | `AuthController@login` (throttle) |
| `/daftar` | `register` | GET | guest saja | `auth.register` |
| `/daftar` | `register.store` | POST | guest saja | `AuthController@register` |
| `/keluar` | `logout` | POST | login | `AuthController@logout` |
| `/sesi/aturan` | `sesi.aturan` | GET | **login** | `study.rules` |
| `/sesi/gesture` | `sesi.gesture` | GET | **login** | `study.gesture-guide` |
| `/sesi/timer` | `sesi.timer` | GET | **login** | `study.timer-setup` |
| `/sesi/timer` | `sesi.timer.store` | POST | **login** | simpan pengaturan ke session lalu redirect ke `sesi.mulai` |
| `/sesi/mulai` | `sesi.mulai` | GET | **login** + wajib ada pengaturan timer | `study.session` |
| `/sesi/review` | `sesi.review` | GET | **login** | `study.review` |
| `/sesi` | `sesi.store` | POST | **login** | `StudySessionController@store` |
| `/riwayat/{studySession}` | `riwayat.show` | GET (JSON/partial) | **login** + milik sendiri | detail sesi untuk tombol "Lihat Rincian Sesi" |

- Middleware `auth` membungkus seluruh `/sesi/*`. Route bernama `login` **wajib ada** supaya redirect otomatis Laravel bekerja.
- Pengguna yang sudah login tidak boleh membuka `/masuk` dan `/daftar` (redirect ke `home`).
- Setelah login: `redirect()->intended(route('home'))`. Setelah register: otomatis login lalu ke `intended` atau `home`.
- Logout memakai POST + CSRF, invalidasi session, regenerate token.
- `/sesi/mulai` tanpa pengaturan timer di session → redirect ke `sesi.timer`.
- Pengguna hanya boleh melihat sesi miliknya (Policy). Akses sesi orang lain → 404/403.

---

## 5. DESIGN SYSTEM (diambil dari ekspor CSS Figma)

### 5.1 Sumber kebenaran desain
Folder `design/css/` berisi ekspor "Copy as CSS (all layers)" dari Figma, **satu file per frame** (baris pertama = nama frame). Folder `design/png/` berisi screenshot tiap frame. Urutan prioritas jika ada perbedaan:
1. **PNG** (tampilan akhir) →
2. **CSS Figma** (angka persis: ukuran, jarak, warna, radius, shadow) →
3. dokumen ini (teks & perilaku).

> **STATUS (Fase 0):** Ekspor CSS Figma **tidak dilakukan** (keputusan Kristo, lihat 1.6) — jadi **PNG = satu-satunya sumber kebenaran visual**. Semua file PNG tersimpan **rata di `design/`** (bukan `design/png/` — reorganisasi ditunda). Angka jarak/warna diambil dari PNG + token Bagian 5; jika ragu, catat sebagai asumsi.

Cara membaca CSS Figma: blok `/* Nama Layer */` diikuti properti. Komentar yang berisi kalimat utuh (mis. `/* Deteksi Fokus */`) adalah **isi teks** elemen itu. `position: absolute` + `left/top` = elemen dekoratif/overlay. Elemen `flex-direction` + `padding` + `gap` bisa langsung dipetakan ke flexbox. Jangan menyalin `position: absolute` ke semua elemen: bangun dengan flex/grid biasa agar fleksibel.

> **Jika `design/png/` kosong:** jangan menebak tata letak. Berhenti dan minta Kristo mengekspor PNG tiap frame (Figma → pilih frame → Ctrl+Shift+C → simpan sebagai `design/png/<nama-frame>.png`).

### 5.2 Peta frame Figma → halaman

| Frame Figma | Route | View |
|---|---|---|
| Home Page Guest, Home Page User | `/` | `home.blade.php` (satu file, `@guest` / `@auth`) |
| About Page Guest, About Page User | `/about` | `about.blade.php` |
| Login Page | `/masuk` | `auth/login` |
| Registration page | `/daftar` | `auth/register` |
| Riwayat Belajar Guest | `/riwayat` (guest) | `history/index` cabang `@guest` |
| Riwayat Belajar User (Fix) | `/riwayat` (user) | `history/index` cabang `@auth`. **Pakai versi "(Fix)"**, bukan versi lama "Riwayat Belajar User". |
| Requirement | `/sesi/aturan` | `study/rules` |
| Arahan Hand Gesture | `/sesi/gesture` | `study/gesture-guide` |
| Setting Timer | `/sesi/timer` | `study/timer-setup` |
| Sesi Belajar Aktif + Sesi Istirahat Aktif | `/sesi/mulai` | `study/session` (satu halaman, dua mode lewat JS) |
| Review Materi | `/sesi/review` | `study/review` |
| Header, Footer | semua | `partials/navbar`, `partials/footer` |

### 5.3 Design tokens (taruh di `:root` pada `resources/css/app.css`)

```css
:root {
  /* Permukaan */
  --bg: #F8F9FF;           /* background halaman */
  --surface-1: #EFF4FF;    /* footer, chip */
  --surface-2: #E5EEFF;    /* hover, track progress */
  --surface-3: #DCE9FF;    /* border halus */
  --surface-4: #D3E4FE;
  --surface-5: #EAF1FF;
  --white: #FFFFFF;
  --camera-bg: #213145;    /* panel kamera/video, kartu gelap */

  /* Teks */
  --ink: #0B1C30;          /* judul */
  --text: #3E4947;         /* teks isi */
  --muted: #6E7977;        /* teks redup */
  --placeholder: #A9B6B3;
  --line: #BDC9C6;         /* garis/pemisah/dot */
  --line-soft: #E5EBEA;

  /* Teal (brand) */
  --primary: #005C55;
  --primary-btn: #0F766E;  /* tombol utama */
  --primary-dark: #00504A;
  --on-primary: #A3FAEF;   /* teks di atas tombol teal */
  --teal-soft: #9CF2E8;

  /* Status */
  --success: #006C49;
  --success-2: #00714D;
  --success-soft: #6CF8BB;
  --success-soft-2: #6FFBBE;
  --info: #005683;
  --info-dark: #004B73;
  --info-soft: #CCE5FF;
  --warning: #D97706;      /* dipakai hemat (peringatan) */

  /* Bentuk */
  --radius-sm: 8px;  --radius-md: 12px;  --radius-xl: 24px;  --radius-pill: 9999px;
  --shadow-sm: 0 1px 2px rgba(0,0,0,.05);
  --shadow-md: 0 4px 6px -1px rgba(0,0,0,.1), 0 2px 4px -2px rgba(0,0,0,.1);
  --shadow-lg: 0 20px 25px -5px rgba(0,0,0,.1), 0 8px 10px -6px rgba(0,0,0,.1);

  --header-h: 64px;
  --container: 1200px;
}
```
Gunakan **hanya warna dari token di atas**. Warna baru hanya boleh ditambah jika benar-benar ada di CSS/PNG Figma, dan harus dicatat.

### 5.4 Tipografi
Font tunggal: **Plus Jakarta Sans**. Skala yang dipakai desain: 12 / 14 / 16 / 18 / 20 / 24 / 36 / 64 px, weight 400 / 500 / 600 (judul besar boleh 700 bila PNG menunjukkannya). Heading memakai `--ink`, teks isi `--text`, label kecil `--muted`. Line-height ikut CSS Figma (mis. 140% untuk judul kartu, 162% untuk paragraf deskripsi, 112% untuk H1 hero). Letter-spacing kecil (mis. `.14px` untuk 14px/500, `-.5px` untuk brand) ikut CSS.

### 5.5 Komponen inti (buat sebagai Blade component + class CSS yang konsisten)

- **Header** (`position: fixed`, tinggi 64px, background `rgba(248,249,255,.85)` + `backdrop-filter: blur(12px)`, shadow halus). Kiri: logo ikon 32×32 + teks "TeBel" (20px/600, letter-spacing -.5px). Tengah/kanan: nav **Home · About · Riwayat Belajar** (link aktif = background `--primary-btn`, teks `--on-primary`, radius 8). Kanan: *guest* = pill "Guest" (avatar huruf "G") + tombol **Masuk**; *user* = tombol "Mulai Belajar" + avatar inisial nama. Tambahkan dropdown kecil di avatar berisi nama dan tombol **Keluar** (tambahan fungsional yang tidak ada di Figma; catat di penjelasan).
- **Footer:** background `--surface-1`, padding 40px, kiri logo kecil 24px + "TeBel (Teman Belajar)", kanan teks hak cipta. Cek PNG untuk teks persisnya.
- **Tombol:** `.btn-primary` (bg `--primary-btn`, teks `--on-primary`), `.btn-dark` (bg `--primary`, teks putih), `.btn-white`; radius 8, 14px/500, shadow-sm, hover brightness. Ukuran `sm / md / lg`.
- **Kartu:** background putih, radius 12–24 sesuai CSS, shadow-md/lg, border `--surface-3` bila ada di CSS.
- **Dekorasi "ambient glow":** lingkaran blur (`filter: blur(32px)`, 384×384, warna `rgba(156,242,232,.2)` dan `rgba(111,251,190,.25)`) di pojok halaman Login/Register/Timer dsb. `pointer-events:none`, di belakang konten.
- **Chip/pill:** radius 9999, background `--surface-1`, ikon `--primary`, teks 14px `--ink`.
- **Stepper angka** (Setting Timer): tombol − dan + berbentuk bulat/kotak sesuai PNG, nilai di tengah, tombol disabled di batas min/maks.
- **Focus badge** (Riwayat): pill hijau (fokus tinggi), teal (baik), biru/netral (seimbang). Cocokkan warna dan label dengan PNG.
- **Ikon:** Material Symbols Outlined. Beberapa ikon di desain bergaya "lucide" (mis. `user-round`, shield, camera); boleh diganti padanan Material Symbols yang paling mirip.

### 5.6 Responsif dan aksesibilitas
- Basis desain 1280px. Di bawah ~1024px: grid 3 kolom → 1–2 kolom, padding container mengecil. Di bawah ~640px: nav jadi menu ringkas (burger sederhana tanpa library), kartu menumpuk. Halaman sesi dioptimalkan untuk laptop/desktop; di layar kecil cukup tidak rusak dan tampil peringatan "Gunakan laptop/komputer untuk pengalaman terbaik" bila lebar < 768px.
- Kontras teks memenuhi WCAG AA, `:focus-visible` jelas, elemen interaktif bisa dipakai dengan keyboard, `aria-label` untuk tombol ikon, `aria-live="polite"` untuk timer/status, `role="alertdialog"` untuk peringatan, hormati `prefers-reduced-motion`.

---

## 6. SPESIFIKASI TIAP HALAMAN

> Teks di bawah diambil dari komentar CSS Figma (dijamin asli) kecuali ditandai **[ASUMSI]**. Teks **[ASUMSI]** harus dicocokkan dengan PNG; jika PNG berbeda, **PNG menang**.

### 6.1 Home (`/`)
**Struktur** (urutan dari atas, **sesuai PNG**): Header → Hero **kartu tunggal bergradasi, teks rata tengah** (judul H1 "Belajar fokus, tanpa *drama distraksi.*" + subjudul + tombol **"Mulai Sesi Belajar"** dan **"Pelajari Cara Kerja"**) → bagian fitur (eyebrow "PILAR INTI TEBEL" + judul "Teknologi tenang untuk atensi penuh", 3 kartu) → baris dua kolom: **kartu "Webcam Stream HUD Preview"** (foto) di kiri + **kartu privasi "Privasi Terjaga Tanpa Video Cloud"** dan kartu "Istirahat Cerdas Berbasis Sains" di kanan → kartu CTA ("Siap mengubah ritme belajarmu hari ini?") → Footer.
- **Kartu fitur (3 buah, ikon + judul + deskripsi):**
  1. **Deteksi Fokus**: "Pantau atensi dan pola kedipan mata secara cerdas untuk mencegah kantuk dan distraksi saat belajar."
  2. **Gesture Tangan**: "Kendalikan timer, jeda, dan lanjutkan sesi hanya dengan lambaian atau kepalan tangan di depan kamera."
  3. **Riwayat Belajar**: "Evaluasi produktivitas harianmu lengkap dengan grafik skor fokus dan pencatatan materi otomatis."
- **Kartu privasi:** judul **"Privasi Terjaga Tanpa Video Cloud"**, isi "Semua kalkulasi visual diproses langsung di perambanmu. Tidak ada gambar atau rekaman yang diunggah ke server mana pun."
- **Hero:** judul H1 (36–64px), subjudul, tombol **"Mulai Sesi Belajar"**, gambar utama (overlay blur + badge/kartu). **Teks hero tidak ada di komentar CSS, ambil dari PNG.**
- **Guest vs User:** desain berbeda tipis (tombol hero, ada kartu **"Buka Sesi Belajar"** di versi User). Satu file Blade dengan `@guest` / `@auth`. Tombol "Mulai Sesi Belajar" → `route('sesi.aturan')` (middleware yang mengurus redirect login untuk guest).
- **Foto "Webcam Stream HUD Preview"** (`public/images/hud-preview.jpg`): **keputusan Kristo = pakai placeholder berlabel dulu** (lihat 1.6), foto asli menyusul. Hero tidak butuh gambar terpisah (PNG menunjukkan kartu teks bergradasi).

### 6.2 About (`/about`)
- Heading H1 dengan gaya "Tentang TeBel". Paragraf utama (teks asli di CSS terpotong; sisanya ambil dari PNG):
  > "TeBel (Teman Belajar) dirancang untuk membantu pelajar dan mahasiswa membangun konsistensi belajar mandiri yang mendalam. Dengan memanfaatkan teknologi pendeteksi fokus berbasis webcam dan ritme **belajar-istirahat adaptif** (*bukan 'Pomodoro'*) yang dapat dikendalikan melalui tombol maupun gestur tangan tanpa menyentuh keyboard, TeBel menjaga alur …" **[lanjutan kalimat dari PNG]**
- Ada elemen dekoratif "Gradient+Blur" dan kartu-kartu ber-ikon di bawah paragraf; ikuti PNG. Versi Guest dan User identik kecuali header. Satu file Blade.

### 6.3 Login (`/masuk`) dan Daftar (`/daftar`)
- Layout: background `--bg` + dua ambient glow; **kartu tengah** (lebar sekitar 400–448px) berisi: logo-tile + wordmark "TeBel" + titik hijau kecil, **tab Login | Daftar** (dua link antar-halaman; tab aktif harus sesuai halaman, **perbaiki bug Figma di mana tab aktif salah**), form, tombol utama dengan ikon panah, link alternatif ("Sudah punya akun? Masuk" / "Belum punya akun? Daftar").
- **Form Login:** `Alamat Email` (placeholder `nama@email.com`), `Password` (placeholder `••••••••`, tombol tampilkan/sembunyikan password), tombol "Masuk". Link "Lupa password?" **tidak** dibuat (di luar cakupan); kalau ada di PNG, jadikan teks non-aktif atau hapus dan catat.
- **Form Daftar:** `Nama` (ikon `user-round` di kiri input), `Alamat Email`, `Password` (+ toggle). Cek PNG apakah ada kolom konfirmasi password; **jika tidak ada di PNG, jangan tambah** (tetap beri validasi min. 8 karakter).
- **Indikator kepercayaan** di bawah kartu register (dua baris, dipisah divider): ikon shield + jaminan privasi, ikon camera + jaminan kamera. Teks persis ambil dari PNG.
- **Perilaku:** validasi server-side lewat Form Request, pesan error berbahasa Indonesia tampil di bawah field (style konsisten, warna `--warning`/merah lembut yang ada di palet), `old()` untuk mempertahankan input, `throttle:5,1` untuk POST login, `session()->regenerate()` setelah login, password di-hash (`Hash::make` / cast `hashed`), email unik dan dinormalisasi lowercase.
- Header halaman auth memakai header standar (Guest + tombol).

### 6.4 Riwayat Belajar (`/riwayat`)
**Versi Guest:** judul "Riwayat Belajar"; widget metrik ringkas menampilkan **"0"**, **"Belum ada riwayat"**, **"Mode tamu aktif"**; banner **"Profil Tamu"**: "Anda belum masuk ke akun. Data fokus dan riwayat belajar hanya tersedia setelah login." dengan **"Status Saat Ini: Belum Aktif"**; toolbar (search + filter) tampil tapi tidak aktif; **empty state**: ilustrasi, judul "Belum ada riwayat belajar", teks "Anda belum masuk ke akun. Setelah login, riwayat sesi belajar, skor fokus, dan analisis konsistensi akan muncul di halaman ini.", tombol **"Masuk untuk mulai"** (→ login).

**Versi User (ikuti frame "Riwayat Belajar User (Fix)"):**
1. **Header & ringkasan:** judul + widget metrik cepat (total sesi, total waktu belajar, rata-rata skor fokus; label persis dari PNG).
2. **Banner analitik:** teks "Pergerakan stabilitas perhatian visual pada 6 sesi terakhir." + **sparkline SVG** (digambar server-side atau JS dari 6 sesi terakhir, tanpa library chart) + angka rata-rata (mis. **88%**) + **kalimat insight** (contoh desain: "Kamu sering menoleh atau mengantuk saat belajar di malam hari. Coba atur jadwal belajar di waktu kamu lebih segar dan posisikan layar sejajar dengan mata untuk meminimalkan leher lelah."). **Insight dibuat rule-based dari data, bukan AI/API.** Contoh aturan: bila mayoritas sesi dengan `drowsy_count` tinggi dimulai ≥ 19:00 → pesan malam hari; bila `face_lost_count` tinggi → pesan posisi kamera; bila skor rata-rata ≥ 85 → pesan positif; bila data < 3 sesi → pesan "Belum cukup data, selesaikan beberapa sesi lagi". Taruh logika di class service terpisah (`app/Services/FocusInsight.php`) agar bisa dites.
3. **Toolbar filter:** input cari (placeholder **"Cari topik materi atau mata pelajaran..."**), dropdown kategori (mapel unik milik user), dropdown rentang (7 hari / 30 hari / semua). Filter bekerja lewat query string (`?q=&mapel=&rentang=`), server-side, dengan pagination 10 item per halaman. Nilai terpilih tetap tampil.
4. **Daftar sesi (kartu bertumpuk):** tiap kartu: badge tanggal kalender (mis. "1 Okt"), mapel (judul), deskripsi materi (potong 1–2 baris), durasi, **focus badge** (kategori di 5.5), tombol **"Lihat Rincian Sesi"**. Tombol itu membuka **modal** (tanpa halaman baru) berisi data lengkap sesi: tanggal & jam, mapel, materi, durasi rencana vs aktual, repetisi selesai, skor fokus, jumlah kantuk, jumlah wajah tertutup, alasan sesi berakhir. Modal diisi lewat `fetch` ke `riwayat.show` (JSON) atau di-render di halaman; pilih yang paling sederhana.
5. **Kartu filosofi / penyimpanan data:** teks "TeBel memproses komputasi visi pose & deteksi mata langsung di browser perangkat Anda menggunakan akselerasi WebAssembly. Tidak ada rekaman video, audio, maupun tangkapan layar yang diunggah ke cloud."
6. **Kartu aksi:** judul **"Mulai Sesi Fokus Baru"**, teks "Atur interval waktu dan posisikan pandangan Anda untuk ritme belajar yang jernih." + tombol ke `sesi.aturan`.
- **Empty state user** (belum ada sesi / hasil filter kosong): pesan sederhana bergaya sama + tombol mulai sesi.
- **Kategori focus badge [ASUMSI]:** skor ≥ 85 → "Fokus Tinggi" (hijau), 70–84 → "Fokus Baik" (teal), < 70 → "Fokus Seimbang" (biru/netral). Sesuaikan label dengan PNG.

### 6.5 Requirement / Aturan (`/sesi/aturan`)
- **Latar:** feed webcam **asli pengguna** yang di-blur (`<video>` + `filter: blur(...)` + overlay vignette). Di Figma ini hanya gambar simulasi. Ada overlay dekoratif tipis (grid/crosshair "telemetri") dengan opacity rendah.
- **Kartu modal kaca tengah** (putih semi-transparan + blur, radius 24, shadow-lg) berisi: pill kecil (eyebrow), judul **"Sebelum mulai, baca ini"**, deskripsi "Ikuti panduan berikut agar sistem deteksi fokus dapat bekerja optimal dan akurat selama sesi belajar.", dan **4 aturan** (ikon + judul tebal + keterangan):
  1. **"Kamera harus tetap aktif sepanjang sesi berlangsung."** / "Memastikan keberadaan pengguna dalam ruang monitor belajar."
  2. **"Wajah harus terlihat jelas sepenuhnya tanpa masker atau penutup wajah."** / "Sensor biometrik membutuhkan visibilitas kontur wajah yang utuh."
  3. **"Terdeteksi tidak fokus atau wajah tertutup akan memicu peringatan visual."** / "Notifikasi tenang akan muncul saat tatapan berpaling atau mata tertutup lama."
  4. **"Peringatan yang tidak direspons selama 5 menit akan mengakhiri sesi secara otomatis."** / "Data durasi disimpan secara proporsional sesuai fokus aktual tercatat."
- Di bawah: micro-badge privasi (mis. "Video diproses di perangkatmu") + **tombol CTA** utama (teks dari PNG; **[ASUMSI]** "Saya Mengerti, Lanjut").
- **Perilaku kamera di halaman ini:** minta izin kamera (`getUserMedia`) saat halaman dibuka. Status: *meminta izin* → *diizinkan* (video blur tampil, CTA aktif) → *ditolak/tidak ada kamera* (tampilkan pesan jelas berbahasa Indonesia + cara mengizinkan di browser + tombol "Coba lagi"; **CTA tetap nonaktif**). Hentikan stream saat meninggalkan halaman bila tidak lagi dibutuhkan (izin browser tetap tersimpan sehingga halaman berikutnya tidak bertanya lagi).

### 6.6 Arahan Hand Gesture (`/sesi/gesture`)
- Bar progres mikro di atas (menandakan langkah dalam alur, mis. 2 dari 3), header tengah (judul + narasi dari PNG), **grid 5 kartu gesture**:

| # | Label di kartu | Gesture fisik | Kelas MediaPipe | Fungsi |
|---|---|---|---|---|
| 1 | **Mulai** | telapak terbuka | `Open_Palm` | mulai/lanjut timer |
| 2 | **Jeda** | tangan mengepal | `Closed_Fist` | jeda sesi |
| 3 | **Berhenti** | telunjuk menunjuk ke atas | `Pointing_Up` | hentikan sesi |
| 4 | **Lompat istirahat** | tanda peace (dua jari) | `Victory` | langsung ke istirahat |
| 5 | **Tutup notifikasi** | melambaikan tangan | **deteksi kustom (6.12)** | tutup peringatan |

- **Indikator "Sensor kamera aktif"** (pill dengan titik hijau) hanya tampil bila kamera benar-benar aktif; tampilkan preview mini bila ada di PNG. Tombol CTA ke `/sesi/timer` (teks dari PNG; **[ASUMSI]** "Lanjut Atur Timer").
- Boleh ada mode "coba gesture" ringan: kartu menyala saat gesture itu terdeteksi (berguna untuk latihan). Hanya jika kamera sudah aktif; tidak boleh mengganggu desain.
- Catat di UI/halaman: **fitur gesture bersifat opsional**, semua fungsi punya tombol padanan di halaman sesi.

### 6.7 Setting Timer (`/sesi/timer`)
- Kartu putih tengah (lebar 512px, padding 40px, radius 12, shadow) + ambient glow di pojok. Heading H1 + 3 stepper:
  1. **Durasi belajar** (menit), min 5, maks 120, langkah 5, default **25** **[ASUMSI]**
  2. **Durasi istirahat** (menit), min 1, maks 30, langkah 1, default **5** **[ASUMSI]**
  3. **Jumlah repetisi**, min 1, maks 10, langkah 1, default **4** **[ASUMSI]**
- Setiap stepper punya tombol − dan + (`aria-label`: "Kurangi durasi belajar", "Tambah durasi belajar", dst. seperti nama layer Figma). Bisa diketik langsung (input number) selain tombol; nilai di-clamp ke batas.
- Tombol utama (teks dari PNG; **[ASUMSI]** "Mulai Sesi"). Submit `POST sesi.timer.store` → validasi (`TimerSettingsRequest`) → simpan ke `session('study.settings')` → redirect ke `sesi.mulai`.
- Tampilkan ringkasan total waktu (mis. "Total sekitar X menit") **hanya bila ada di PNG**.
- Default dan batas dapat disimpan di `config/tebel.php` agar mudah diubah.

### 6.8 Sesi Belajar Aktif dan Sesi Istirahat Aktif (`/sesi/mulai`)
Satu halaman, dua mode. Bangun mengikuti CSS: container 1152px (padding 24×32), isi 1088px.

**Header baris atas:** kiri label kecil **"SESI BELAJAR AKTIF"** (mode istirahat: **"SESI ISTIRAHAT AKTIF"**), kanan pill putih berisi penanda repetisi (mis. "Repetisi 2/4" + progress bar 96×6 px `--surface-2` dengan isi `--primary`) dan ikon bulat 28px.

**Area utama (panel 1088×612, radius 24, background `--camera-bg`):**
- *Mode belajar:* `<video>` kamera **tidak diblur** (cermin horizontal agar terasa seperti cermin), mengisi panel. Di atas video, **kartu timer** (putih 90%, radius 24, ± 255×167): cincin progres SVG 96px (`timer-progress`) + waktu sisa `MM:SS` (24px/600, `--ink`) + label status.
- *Mode istirahat:* **video webcam tetap tampil** di panel seperti mode belajar, dan timer menampilkan sisa istirahat (contoh desain **04:08**). **Analisis fokus dimatikan** selama istirahat (kamera tetap berjalan untuk membaca gesture). *(Deviasi dari PNG/Figma yang menampilkan foto ilustrasi istirahat — Kristo memutuskan pengguna tetap melihat kameranya; frame PNG hanya contoh, lihat 1.6. Foto ilustrasi istirahat jadi tidak diperlukan.)*

**Footer:** pill putih **"HAND GESTURE :"** diikuti chip-chip (`--surface-1`, radius pill, ikon `--primary`) berisi gesture yang relevan di mode itu. Mode belajar menampilkan gesture sesi (Jeda, Berhenti, Lompat istirahat, Tutup peringatan); mode istirahat menampilkan sedikitnya **"Tutup peringatan"** dan **"Mulai"** (lanjut belajar). Cocokkan dengan PNG.

**Tombol padanan (wajib, bukan hanya gesture):** Jeda/Lanjut, Lompat ke istirahat, Berhenti. Letakkan rapi di dekat footer/kartu timer tanpa merusak desain; gaya tombol sekunder kecil.

**Status deteksi (kecil, tidak mengganggu):** indikator "Wajah terdeteksi" / "Wajah tidak terdeteksi" bergaya chip. Opsional overlay debug lewat `?debug=1` (6.13).

### 6.9 Review Materi (`/sesi/review`)
- Kartu tengah putih (overlay + shadow). Judul **"Sesi selesai — ceritain yuk"**, subjudul **"Catat progres dan refleksikan pemahaman belajarmu sebelum beristirahat."**
- **Tiga kartu statistik hasil kamera:** **82%** "Waktu fokus", **2x** "Terindikasi kantuk", **0x** "Wajah tertutup" (angka di desain hanyalah contoh; isi dari data sesi sebenarnya).
- Field **"Mapel yang dipelajari"** (input teks, placeholder **"Misal: Matematika"**, wajib, maks. 100 karakter).
- Field deskripsi materi (textarea, placeholder **"Misal: Memahami implementasi LIFO pada Stack dan traversal Binary Tree..."**, opsional, maks. 2000 karakter). Label **[ASUMSI]** "Apa yang kamu pelajari?".
- Tombol utama (teks dari PNG; **[ASUMSI]** "Selesai"). Submit `POST sesi.store` lalu redirect ke **Home** (layar awal) dengan flash sukses (mis. "Sesi belajar tersimpan"). Memenuhi alur: "tombol selesai, kembali ke layar awal".
- Jika sesi berakhir otomatis (tidak merespons / wajah tertutup 5 menit), tampilkan catatan kecil alasan di kartu ini; data tetap bisa disimpan (durasi proporsional).
- Data metrik dibawa dari halaman sesi lewat `sessionStorage` (JS menulis, halaman review membaca lalu mengisi hidden input). Jika `sessionStorage` kosong (mis. orang membuka URL langsung), redirect ke `home` dengan pesan ramah.

### 6.10 Peringatan (popup) — TIDAK ADA DI FIGMA, rancang dengan gaya yang sama
Komponen modal tunggal `partials/alert-modal` yang dipakai ulang untuk semua jenis. Kartu putih, radius 24, shadow-lg, ilustrasi di atas, judul, teks singkat, tombol, dan (bila perlu) hitung mundur.

| Kode | Pemicu | Judul/teks **[ASUMSI]** | Tombol | Aksi |
|---|---|---|---|---|
| `drowsy` | mata tertutup lama / menguap berulang | "Ngantuk ya? Tarik napas dulu, regangkan badan sebentar." | "Tutup" | menutup alert, tidak menghentikan timer |
| `look_away` | menoleh/berpaling terlalu lama | "Fokus yuk, kembali ke layar." | "Tutup" | idem |
| `face_lost` | wajah tidak terdeteksi | "Wajahmu tidak terlihat. Timer dijeda otomatis." | – | otomatis hilang saat wajah kembali |
| `face_covered` | wajah tertutup masker/penutup | "Lepas penutup wajahmu ya. Sesi berhenti dalam 04:59 jika tetap tertutup." | "Sudah kulepas" | countdown 5 menit |
| `continue_study` | istirahat selesai | "Istirahat selesai! Siap lanjut belajar?" | "Lanjut Belajar" | lanjut ke fase belajar, countdown 5 menit bila tak dijawab |

Aturan umum: ilustrasi **SVG buatan sendiri** (maskot sederhana yang lucu dan orisinal; **bukan karakter berhak cipta**) di `public/images/alerts/*.svg`, mudah diganti Kristo. Suara dibuat dengan **Web Audio API** (nada lembut 2–3 not, volume rendah) supaya tidak butuh file audio; buka kunci audio saat klik pertama pengguna (kebijakan autoplay). Beri toggle mute kecil di halaman sesi. Hormati `prefers-reduced-motion` untuk animasi.

### 6.11 Alur lengkap sesi (state machine)
```
Home → [Mulai Sesi Belajar] → (guest: login) → /sesi/aturan (izin kamera)
     → /sesi/gesture → /sesi/timer → /sesi/mulai
         ├─ KALIBRASI (± 3 dtk, wajah harus terlihat & tidak tertutup)
         ├─ BELAJAR (hitung mundur) ⇄ JEDA (manual) / WAJAH_HILANG (otomatis)
         │     ├─ wajah tertutup → peringatan + hitung mundur 5 menit → (tetap tertutup) → BERHENTI_OTOMATIS
         │     └─ kantuk / menoleh → peringatan visual+suara (timer jalan terus)
         ├─ ISTIRAHAT (hitung mundur, analisis fokus nonaktif)
         ├─ MENUNGGU_LANJUT (alert "lanjut belajar" berulang) → 5 menit tanpa respons → BERHENTI_OTOMATIS
         └─ repetisi terakhir selesai (tanpa istirahat setelah repetisi terakhir) **[ASUMSI]** → SELESAI
     → /sesi/review → POST /sesi → Home
```
Definisi **satu repetisi** = satu blok belajar + satu blok istirahat, **kecuali repetisi terakhir yang berakhir setelah blok belajar** (langsung ke review). Pengguna yang menekan Berhenti / gesture Berhenti juga menuju review (`end_reason = user_stopped`), dengan dialog konfirmasi bila dilakukan lewat tombol, atau tahan gesture 2 detik.

### 6.12 Aturan deteksi dan perilaku (RINCI)

**Pustaka & model:** `@mediapipe/tasks-vision`. File WASM disalin dari `node_modules/@mediapipe/tasks-vision/wasm` ke `public/mediapipe/wasm` dan model diunduh ke `public/models/` lewat `npm run setup:mediapipe` (script `scripts/setup-mediapipe.mjs`):
- `https://storage.googleapis.com/mediapipe-models/face_landmarker/face_landmarker/float16/1/face_landmarker.task`
- `https://storage.googleapis.com/mediapipe-models/gesture_recognizer/gesture_recognizer/float16/1/gesture_recognizer.task`

Jika unduhan gagal karena jaringan, **berhenti dan beri tahu Kristo cara mengunduh manual** (jangan mengarang file model). Gunakan hosting lokal (bukan CDN) agar tidak bergantung internet saat demo. Coba `delegate: 'GPU'`, fallback ke `'CPU'` jika gagal.

**Inisialisasi:**
```js
const vision = await FilesetResolver.forVisionTasks('/mediapipe/wasm');
faceLandmarker = await FaceLandmarker.createFromOptions(vision, {
  baseOptions: { modelAssetPath: '/models/face_landmarker.task', delegate: 'GPU' },
  runningMode: 'VIDEO', numFaces: 1,
  outputFaceBlendshapes: true, outputFacialTransformationMatrixes: true,
});
gestureRecognizer = await GestureRecognizer.createFromOptions(vision, {
  baseOptions: { modelAssetPath: '/models/gesture_recognizer.task', delegate: 'GPU' },
  runningMode: 'VIDEO', numHands: 1,
});
```
Loop `requestAnimationFrame`; panggil `detectForVideo` / `recognizeForVideo` dengan timestamp yang **monoton naik**; **throttle** wajah ± 10–15 FPS dan gesture ± 8–10 FPS. Tampilkan state "Memuat sensor…" saat model dimuat, dan pesan error ramah jika gagal.

**Semua ambang batas dikumpulkan di satu objek konfigurasi** (`resources/js/study/config.js`) supaya mudah disetel Kristo, **dengan nilai awal** berikut (disetel lewat uji coba nyata):

| Kondisi | Aturan awal |
|---|---|
| **Wajah hilang** | tidak ada wajah ≥ **2 dtk** → timer **otomatis pause** + alert `face_lost`; wajah kembali ≥ 1 dtk → timer lanjut otomatis. Dicatat sebagai `face_lost_count`. |
| **Mengantuk (mata)** | rata-rata `eyeBlinkLeft`/`eyeBlinkRight` ≥ **0.55** terus-menerus ≥ **1,5 dtk** → 1 kejadian kantuk + alert `drowsy`. |
| **Menguap** | `jawOpen` ≥ **0.6** ≥ **1,5 dtk** → dihitung kejadian kantuk. |
| **Menoleh/berpaling** | yaw dari `facialTransformationMatrixes` (atau rasio posisi hidung terhadap pipi) melewati **± 25°** ≥ **3 dtk** → alert `look_away`. |
| **Cooldown alert** | tiap jenis alert tidak diulang < **20 dtk** setelah ditutup, agar tidak mengganggu. |
| **Smoothing** | semua metrik dirata-ratakan (moving average / EMA) dan butuh durasi minimum di atas agar tidak "berkedip". |

**Waktu fokus:** selama blok belajar, waktu dihitung "fokus" bila wajah terdeteksi, tidak tertutup, tidak kantuk, dan tidak berpaling. `focus_percent = round(focus_seconds / study_seconds × 100)`. Waktu saat pause manual tidak dihitung ke `study_seconds`.

**Wajah tertutup (masker/topeng):** MediaPipe **tidak punya** deteksi masker bawaan, ini **heuristik buatan sendiri**, bukan model terlatih. Implementasi di `faceCoverage.js`:
1. Saat KALIBRASI (± 3 dtk di awal sesi, wajah terbuka), ambil sampel warna rata-rata dari **canvas kecil tersembunyi** pada beberapa patch landmark: **pipi kiri/kanan** (referensi kulit) dan **area bawah hidung–dagu** (area yang biasanya tertutup masker). Simpan nilai dasar jarak warna/kecerahan antara patch tersebut.
2. Selama sesi, hitung ulang jarak yang sama. Bila selisih melewati batas **dan** stabil ≥ **3 dtk** (tidak sekadar bayangan/senyum), tandai `face_covered`.
3. Sinyal tambahan: confidence landmark rendah/jitter tinggi di area mulut-hidung.
4. Saat `face_covered`: timer **pause**, alert `face_covered` dengan **hitung mundur 5 menit**; bila terbuka kembali → batalkan hitung mundur dan lanjut; bila 5 menit tetap tertutup → **sesi berhenti total** (`end_reason = auto_face_covered`), langsung ke review.
5. **Wajib** sediakan overlay `?debug=1` (6.13) agar Kristo bisa melihat nilai metrik dan menyetel ambang. Dokumentasikan keterbatasan: pencahayaan buruk, kacamata, jenggot, kulit gelap, dan warna masker mirip kulit bisa memengaruhi hasil. Jangan mengklaim akurasi tertentu. Taruh logika sebagai fungsi murni agar mudah diganti dengan model klasifikasi kecil nanti jika diperlukan.
6. Tangan di depan wajah (`face_covered` karena tangan) boleh dianggap kasus sama; tidak perlu dibedakan.

**Gesture:** hanya **satu tangan**. Aksi baru berlaku bila gesture yang sama terdeteksi **stabil ≥ 1 dtk** (tampilkan cincin progres kecil di chip gesture sebagai umpan balik), dan ada **cooldown 2 dtk** antar aksi. Skor kepercayaan minimal ± 0.6.
- `Open_Palm` (diam) = **Mulai/Lanjut** → hanya valid saat timer idle/dijeda manual atau saat alert `continue_study`.
- `Closed_Fist` = **Jeda** (toggle jeda manual) pada mode belajar.
- `Pointing_Up` = **Berhenti** → tahan **2 dtk** → akhiri sesi (`user_stopped`) menuju review.
- `Victory` = **Lompat istirahat** → langsung ke blok istirahat (hanya di mode belajar, dan bukan repetisi terakhir; di repetisi terakhir artinya menyelesaikan sesi).
- **Lambaian** (tutup notifikasi) = deteksi kustom `waveDetector.js`: telapak terbuka (`Open_Palm`) **bergerak horizontal** (landmark pergelangan/telapak berbalik arah ≥ **3 kali** dalam **1,5 dtk**, amplitudo ≥ ± **8%** lebar frame). **Hanya aktif saat alert tampil**, dan hanya menutup alert jenis `drowsy` / `look_away` / `face_lost` (tidak menutup `face_covered` dan `continue_study`, yang butuh tindakan nyata). Karena `Open_Palm` diam = Mulai, pemisahan konteks ini mencegah bentrok.
- Semua gesture punya **tombol padanan**. Gesture hanyalah kenyamanan tambahan.

**Alert `continue_study` (setelah istirahat habis):** timer berhenti di 00:00, alert tampil dan suara diulang tiap ± 30 dtk. Dua tahap: tombol "Lanjut Belajar" atau gesture Mulai → lanjut. Jika tidak ada respons, tampilkan **estimasi hitung mundur 5 menit**; jika habis → `end_reason = auto_no_response` → review.

**Siklus hidup kamera:** buka `getUserMedia({ video: { width: 1280, height: 720, facingMode: 'user' }, audio: false })`. **`audio: false` selalu.** Hentikan semua track (`track.stop()`) saat sesi selesai, pindah halaman (`pagehide`), atau error. Tangani `NotAllowedError`, `NotFoundError`, `NotReadableError` dengan pesan berbeda. Saat tab disembunyikan (`visibilitychange`), jeda analisis (jangan hitung sebagai wajah hilang) dan lanjutkan saat kembali.

**Privasi:** tidak ada `canvas.toDataURL`/`toBlob`/`MediaRecorder` yang dikirim keluar, tidak ada `fetch` yang membawa data gambar. Canvas sampel warna kecil (mis. 64×64) hanya hidup di memori. Server hanya menerima **angka ringkasan**.

### 6.13 Mode debug (`?debug=1`, hanya environment `local`)
Overlay kecil di sudut halaman sesi: FPS, status wajah, nilai `eyeBlink` rata-rata, `jawOpen`, yaw, skor "wajah tertutup", gesture terdeteksi + skor, state mesin, sisa hitung mundur. Tujuannya membantu menyetel ambang tanpa mengubah kode. Tidak muncul di production (`app()->isLocal()` atau flag config).

---

## 7. DATABASE

### 7.1 Tabel `users` (bawaan Laravel)
Pakai kolom bawaan `name`, `email` (unique), `password`. Hapus kolom/tabel yang tidak dipakai bila aman (mis. biarkan `password_reset_tokens` dan `sessions` bawaan agar tidak merusak framework). Tidak perlu `email_verified_at` untuk logika, boleh dibiarkan nullable.

### 7.2 Tabel `study_sessions`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint PK | |
| `user_id` | FK → users, cascade delete, index | |
| `subject` | string(100) | mapel (wajib) |
| `notes` | text nullable | deskripsi materi |
| `planned_study_minutes` | unsignedSmallInteger | dari Setting Timer |
| `planned_break_minutes` | unsignedSmallInteger | |
| `planned_repetitions` | unsignedTinyInteger | |
| `completed_repetitions` | unsignedTinyInteger | repetisi yang tuntas |
| `study_seconds` | unsignedInteger | total detik belajar aktual |
| `focus_seconds` | unsignedInteger | detik fokus (≤ `study_seconds`) |
| `focus_percent` | unsignedTinyInteger | 0–100, dihitung ulang server dari dua kolom di atas |
| `drowsy_count` | unsignedSmallInteger default 0 | |
| `face_covered_count` | unsignedSmallInteger default 0 | |
| `face_lost_count` | unsignedSmallInteger default 0 | |
| `end_reason` | string(30) | `completed`, `user_stopped`, `auto_no_response`, `auto_face_covered` |
| `started_at` | timestamp | |
| `ended_at` | timestamp | |
| `created_at`, `updated_at` | timestamps | |

Index gabungan `(user_id, started_at)`. Model `StudySession`: `$fillable`, `casts` untuk tanggal & integer, relasi `user()`, scope `forUser`, `search($q)`, `inRange($range)`, accessor untuk `focus_category` dan durasi terformat. `User` punya relasi `studySessions()`.

### 7.3 Aturan simpan (`StoreStudySessionRequest`)
- Validasi rentang: `study_seconds` 0–(planned × repetisi × 60 + toleransi), `focus_seconds ≤ study_seconds`, counts ≥ 0 dan ≤ batas wajar, `end_reason` dalam daftar, `subject` wajib string 1–100, `notes` maks. 2000, `completed_repetitions ≤ planned_repetitions`.
- **Hitung ulang `focus_percent` di server** (jangan percaya nilai dari klien). `user_id` selalu dari `auth()->id()`, **jangan** dari input.
- Tolak (422) data yang tidak masuk akal. Sadari bahwa klien bisa dimanipulasi, ini aplikasi belajar sehingga validasi akal sehat sudah cukup.

### 7.4 Seeder dan factory
`DemoSeeder` (hanya berjalan di `local`): buat user demo (`demo@tebel.test` / password `password`) + **6 sesi** untuk meniru frame Riwayat (tanggal 1 Okt, 30 Sep, 29 Sep, 27 Sep, 25 Sep, 22 Sep) dengan variasi mapel, skor fokus (contoh 92, 88, 76, 84, 65, 90) dan jam mulai yang berbeda (termasuk beberapa malam hari agar insight terpicu). Sertakan `StudySessionFactory`.

---

## 8. KEAMANAN & KUALITAS
- CSRF di semua form POST dan `fetch` (`X-CSRF-TOKEN` dari meta tag).
- Validasi dan sanitasi lewat Form Request; output Blade `{{ }}` (ter-escape). **Jangan** memakai `{!! !!}` untuk data pengguna.
- Mass assignment aman (`$fillable`), otorisasi lewat Policy untuk sesi milik sendiri.
- Rate limit login, regenerate session saat login, invalidate saat logout.
- Pesan error login **generik** ("Email atau password salah"), jangan bocorkan apakah email terdaftar.
- Tidak ada `dd()`/`dump()`/`console.log` sisa. `APP_DEBUG=false` di `.env.example` produksi, dan catat di README.
- Query riwayat memakai pagination dan `withQueryString()`; hindari N+1.

---

## 9. PENGUJIAN

**Otomatis (PHPUnit/Pest, `php artisan test`) minimal mencakup:**
- Halaman publik (`/`, `/about`, `/riwayat`, `/masuk`, `/daftar`) mengembalikan 200.
- Guest membuka `/sesi/*` diarahkan ke login, dan setelah login kembali ke tujuan semula (`intended`).
- Register sukses (user tersimpan, password ter-hash, auto-login), validasi gagal (email dobel, password pendek).
- Login benar/salah, throttle, logout.
- User login tidak bisa membuka `/masuk` dan `/daftar`.
- `sesi.timer.store` memvalidasi batas, dan `sesi.mulai` tanpa pengaturan ter-redirect.
- `sesi.store` menyimpan data milik user yang login, mengabaikan `user_id` dari input, menolak `focus_seconds > study_seconds`, menghitung ulang `focus_percent`.
- Riwayat: hanya menampilkan sesi milik sendiri, filter `q`/`mapel`/`rentang` berfungsi, pagination.
- Policy: akses `riwayat.show` milik orang lain ditolak.
- `FocusInsight` menghasilkan pesan yang benar untuk beberapa skenario data.

**Manual (checklist di `docs/QA.md`, dijalankan di Chrome/Edge terbaru):**
1. Izin kamera: izinkan, tolak, tidak ada kamera.
2. Sesi pendek (belajar 1 mnt, istirahat 1 mnt, 2 repetisi) berjalan sampai review dan tersimpan.
3. Tutup mata ±2 dtk → alert kantuk. Menoleh ±3 dtk → alert menoleh.
4. Keluar dari frame → timer pause otomatis, kembali → lanjut.
5. Pakai masker/tutup mulut dengan kain → alert + hitung mundur; lepas → batal.
6. Tiap gesture berfungsi (tahan 1 dtk), lambaian menutup alert hanya saat alert tampil.
7. Istirahat habis lalu diabaikan → alert berulang → berhenti otomatis setelah 5 menit (uji dengan config waktu dipercepat lewat env, mis. `TEBEL_NO_RESPONSE_SECONDS=20`).
8. Tutup tab/pindah halaman → lampu kamera mati (stream dihentikan).
9. Tampilan dibandingkan dengan PNG tiap halaman pada lebar 1280px, dan cek responsif 1024 / 768 / 390px.

> Ambang waktu (5 menit, 1,5 dtk, dll.) harus bisa dioverride lewat `config/tebel.php` + `.env` agar pengujian tidak menunggu lama. **Nilai default produksi tetap sesuai aturan produk (5 menit).**

---

## 10. HAL YANG PERLU DIPASTIKAN KRISTO (tanya jika belum ada)
1. `design/css/` dan `design/png/` sudah terisi? (PNG wajib untuk teks yang tidak ada di CSS: hero Home, paragraf About, label Setting Timer, teks tombol-tombol, judul Arahan Gesture, teks footer.)
2. Aset: `logo` (SVG/PNG ikon 32×32), `hero` Home, gambar istirahat ("image 1").
3. Konfirmasi default timer (25/5/4) dan aturan "tanpa istirahat setelah repetisi terakhir".
4. Apakah tombol "Lupa password?" memang tidak dibutuhkan.

---

## 11. RENCANA FASE (kerjakan berurutan, berhenti di tiap checkpoint)

### FASE 0: Audit & rencana (tanpa menulis fitur)
Periksa project yang ada; baca seluruh `design/`; buat `docs/ARCHITECTURE.md` berisi: struktur final, tabel route, skema DB, alur sesi, daftar aset/PNG yang masih kurang, serta daftar asumsi. Ajukan pertanyaan Bagian 10 yang belum terjawab.
**Selesai bila:** Kristo menyetujui rencana.

### FASE 1: Fondasi & Autentikasi
- Rapikan `.env` (DB `tebel`, `APP_NAME`, locale/timezone), `config/tebel.php`, migrasi dasar.
- Design tokens + base CSS + komponen (button, kartu, chip) + layout + header + footer (guest & user, dropdown Keluar).
- Halaman Login dan Daftar sesuai desain + `AuthController`, Form Request, middleware, throttle, intended redirect.
- Test auth. Layout Home/About sementara boleh masih sederhana.
**Selesai bila:** bisa daftar → login → logout; header berubah sesuai status; semua test lulus; tampilan login/daftar cocok PNG.

### FASE 2: Halaman publik (Home & About)
- Home (guest/user) dan About sesuai PNG, termasuk ganti kata "Pomodoro".
- Tombol Mulai Sesi Belajar → alur login + intended.
**Selesai bila:** Home & About tampak sesuai PNG di 1280px dan responsif; guest klik Mulai → login → langsung ke `/sesi/aturan`.

### FASE 3: Database & Riwayat Belajar
- Migrasi/model/factory/seeder/policy `StudySession`, `StudySessionController@store` + Form Request.
- Halaman Riwayat (guest & user): metrik, banner + sparkline + `FocusInsight`, filter, pagination, modal rincian, kartu filosofi, kartu aksi.
**Selesai bila:** dengan `DemoSeeder` halaman Riwayat meniru frame "(Fix)"; filter jalan; test lulus.

### FASE 4: Halaman alur sesi (UI statis + perpindahan halaman)
- `study/rules`, `gesture-guide`, `timer-setup` (+ POST ke session), `review`, dan kerangka `session` (UI belajar & istirahat) **tanpa** deteksi, timer dummy.
- Izin kamera di `rules` (preview blur), simpan/ambil pengaturan timer.
**Selesai bila:** bisa menelusuri alur lengkap sampai review dan menyimpan ke DB dengan data dummy; tampilan cocok PNG.

### FASE 5: Mesin kamera & deteksi
- `scripts/setup-mediapipe.mjs`, `camera.js`, `vision.js`, `faceMetrics.js`, `faceCoverage.js`, `gestures.js`, `waveDetector.js`, `debugOverlay.js`, `config.js`.
- Kalibrasi, wajah hilang, kantuk, menguap, menoleh, wajah tertutup, gesture 5 jenis.
**Selesai bila:** overlay debug menunjukkan metrik realistis dan tiap kondisi terpicu dengan uji manual; kamera berhenti saat keluar.

### FASE 6: Timer engine, peringatan, dan penyimpanan hasil
- `timerEngine.js` (state machine 6.11), `alerts.js` + `sound.js` + modal + ilustrasi SVG, logika 5 menit, hitung metrik, `sessionStorage` → review → `POST /sesi`.
**Selesai bila:** satu sesi penuh (versi dipercepat) berjalan dari awal sampai tersimpan dan tampil di Riwayat; semua skenario di checklist QA nomor 1–8 lulus.

### FASE 7: Polish, QA, dokumentasi
- Cocokkan visual halaman demi halaman terhadap PNG; responsif; aksesibilitas; performa (tidak ada jank di sesi).
- `README.md` (cara install, `.env`, `composer install`, `npm install`, `npm run setup:mediapipe`, `php artisan migrate --seed`, `php artisan serve`, `npm run dev` / `npm run build`), `docs/QA.md`, ringkasan fitur dan keterbatasan (khususnya deteksi masker), bahan presentasi singkat ke pembimbing.
**Selesai bila:** checklist QA tuntas, `php artisan test` hijau, `npm run build` sukses, README dapat diikuti orang lain dari nol.

---

## 12. FORMAT RESPON AGENT
- Mulai tiap fase dengan 2–3 kalimat: apa yang akan dikerjakan.
- Selama bekerja, ringkas saja; jangan membanjiri chat dengan isi file.
- Akhiri dengan blok penjelasan 1.4 dan **berhenti**: "Fase N selesai. Ketik **lanjut** untuk Fase N+1, atau beri tahu bagian yang ingin diubah."
- Jangan pernah menulis "selesai/berhasil" tanpa bukti hasil perintah verifikasi.

**MULAI SEKARANG dari FASE 0.**

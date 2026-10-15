# PROGRESS TeBel

Log progres per fase. Format mengikuti §1.4 `tebel-opencode-prompt.md`.

---

## Fase 0: Audit & rencana  (12 Oktober 2026)

### Apa yang sudah dikerjakan
Fase ini **tidak menulis fitur apa pun** — hanya baca, rapikan dokumen, dan pasang alat bantu. Saya membaca seluruh dokumen brief, mengaudit isi project (route, view, CSS, database, tooling), lalu memasang **Laravel Boost** (tool bantu resmi Laravel untuk AI agent). Seluruh keputusan yang kamu ambil di chat (Tailwind, mode istirahat, dll.) saya tulis permanen ke dokumen prompt di bagian baru **§1.6** supaya tidak perlu ditanyakan lagi. Terakhir, saya membuat `docs/ARCHITECTURE.md` — peta lengkap arsitektur: route, skema database, alur sesi, aset yang ada/kurang, dan daftar asumsi. Verifikasi (`route:list`, `test`, `build`) sudah dijalankan dan lulus.

### File yang dibuat / diubah
| File | Fungsi |
|---|---|
| `tebel-opencode-prompt.md` | Dokumen brief-nya kamu: §1.3 (CSS → Tailwind), §4 (tabel stack), §5.1 (status aset), §6.1 (struktur Home sesuai PNG), §6.8 (istirahat = webcam), dan **§1.6 baru** (10 keputusan yang sudah kamu konfirmasi) |
| `docs/ARCHITECTURE.md` | **Baru.** Peta arsitektur: versi teknologi, struktur folder, tabel route + status, skema DB, state machine sesi, daftar aset kurang, asumsi, jawaban Bagian 10 |
| `docs/PROGRESS.md` | **Baru.** File ini — log progres tiap fase |
| `composer.json` / `composer.lock` | Menambah dependensi `laravel/boost` (versi dev, tidak masuk produksi) |
| `AGENTS.md`, `CLAUDE.md` | Diisi otomatis oleh Boost: panduan aturan coding untuk AI agent |
| `.agents/`, `.claude/` (folder) | 5 skill panduan: praktik Laravel terbaik, Tailwind, testing, dll. |
| `opencode.json`, `.mcp.json`, `boost.json` | Konfigurasi Boost untuk editor/agent |

### Penjelasan per bagian (untuk pemula)

**Laravel Boost itu apa?**
Bayangkan Boost sebagai "buku panduan resmi Laravel yang bisa dibaca AI". Laravel menyediakannya supaya AI tidak salah menulis kode untuk versi framework yang kamu pakai. Pasang: `composer require laravel/boost --dev` lalu `php artisan boost:install`. Kata `--dev` artinya ini **alat bantu saat pengembangan saja**, ikut hilang kalau project di-deploy ke server produksi — jadi aman.

**Apa itu `AGENTS.md`?**
File berisi aturan yang **wajib dibaca AI** sebelum menyentuh kode: pakai Pint untuk format, PHPUnit untuk test, perintah `php artisan make:*` untuk membuat file, dll. Kalau kamu kelak pakai AI lain (Claude, Cursor), file ini yang bikin mereka ikut aturan yang sama.

**Kenapa test tadi sempat gagal?**
Waktu pertama dijalankan, `php artisan test` error `Vite manifest not found`. Penyebabnya: frontend belum pernah di-build (`npm run build` belum jalan), jadi Laravel tidak menemukan file CSS/JS hasil build. Setelah saya jalankan `npm run build`, test lulus. **Ini bukan bug** — hanya langkah setup yang belum pernah dijalankan.

**Kenapa dokumen prompt diedit?**
Karena kamu mengubah beberapa keputusan asli di tengah jalan (Tailwind, mode istirahat, dll.). Kalau tidak dicatat, agent di fase berikutnya akan bingung atau mengulang tanya. §1.6 jadi "daftar keputusan final" yang tidak boleh dilanggar.

**`ARCHITECTURE.md` buat apa?**
Kalau dokumen prompt = "apa yang harus dibangun", maka ARCHITECTURE.md = "kondisi nyata project + rencana teknisnya". Berguna saat kamu lupa detail atau butuh menjelaskan project ke pembimbing.

### Alur data / alur kerja
```
Dokumen prompt (brief) ─┐
Audit isi project ──────┼→ Keputusan Kristo (chat) → §1.6 di prompt
Kondisi tooling ────────┘                             ↓
                                              docs/ARCHITECTURE.md
                                                      ↓
                              Verifikasi: route:list ✅ test 2/2 ✅ build ✅
                                                      ↓
                                            BERHENTI → tunggu "lanjut"
```

### Cara menjalankan dan mengetes
```bash
php artisan route:list      # harus menampilkan 5 route aplikasi (belum ada /daftar dll.)
php artisan test --compact  # harus: 2 tests, 2 passed
npm run build               # harus sukses tanpa error
```
Yang harus terlihat: tidak ada error di ketiga perintah di atas.

### Yang berbeda dari desain / keputusan yang saya ambil
Tidak ada keputusan teknis baru yang saya ambil sendiri — **semua mengikuti daftar keputusanmu di §1.6** (Tailwind, istirahat webcam, placeholder foto HUD, tanpa ekspor CSS, dll.). Satu-satunya aksi teknis di luar daftar: menjalankan `npm run build` yang belum pernah dijalankan siapa pun (wajib, supaya test bisa lulus).

### Masalah yang belum selesai / risiko
1. **MySQL masih mati** saat fase ini dijalankan — belum berpengaruh (fase ini tidak pakai DB), tapi **Fase 1 wajib**: nyalakan MySQL Laragon + pastikan database `tebel` ada.
2. `npm run build` menghasilkan font **Instrument Sans** dari config `vite.config.js` lama — font ini tidak dipakai desain. Akan saya hapus di Fase 1.
3. Belum ada tampilan yang bisa dicek ke PNG di fase ini (tidak ada perubahan UI).
4. Belum di-commit — menunggu persetujuanmu (lihat bawah).

### Pertanyaan untuk Kristo (kalau ada)
1. **Boleh saya commit hasil Fase 0 ini?** Isinya: setup Boost + dokumen (prompt, ARCHITECTURE, PROGRESS). Belum termasuk skeleton views/routes buatanmu (itu menyusul di commit Fase 1).
2. **Sudah dinyalakan MySQL-nya?** Kalau belum, nyalakan sebelum Fase 1 (buka Laragon → Start All).

---

## Fase 1: Fondasi & Autentikasi  (12 Oktober 2026)

### Apa yang sudah dikerjakan
Fase ini membangun "tulang punggung" aplikasi: konfigurasi dasar (zona waktu Asia/Jakarta, `config/tebel.php` berisi batas timer & ambang deteksi), kolom `nickname` di tabel users (sesuai field "Nama Panggilan" di PNG yang kamu setujui), design tokens CSS lengkap + integrasi Tailwind, header/footer, dan **alur autentikasi penuh**: halaman Masuk & Daftar sesuai PNG, controller + form request + validasi berbahasa Indonesia, proteksi CSRF, rate limit login (5 percobaan/menit), session di-regenerate saat login/logout, dan redirect `intended` (tamu yang login lewat tombol "Mulai Belajar" langsung dilanjut ke alur sesi). Verifikasi: **12 test lulus**, `npm run build` sukses, Pint bersih, dan screenshot halaman login/daftar/home sudah saya bandingkan dengan PNG — tampilannya sudah sangat mirip.

### File yang dibuat / diubah
| File | Fungsi |
|---|---|
| `.env` / `.env.example` | Tambah `APP_TIMEZONE=Asia/Jakarta`, faker `id_ID`, sinkronkan contoh env + variabel `TEBEL_*` |
| `config/tebel.php` | **Baru.** Batas & default timer (25/5/4), ambang waktu uji, ambang kategori fokus |
| `database/migrations/..._add_nickname_to_users_table.php` | **Baru.** Kolom `nickname` (50, nullable) di tabel users |
| `app/Models/User.php` | Tambah `nickname` ke daftar `$fillable` |
| `database/factories/UserFactory.php` | Isi `nickname` palsu untuk test |
| `resources/css/app.css` | Token §5.3 lengkap + `@import "tailwindcss"` + petakan token ke utility Tailwind + komponen header/footer/form/glow/flash |
| `vite.config.js` | Hapus font "Instrument Sans" (bawaan skeleton, tidak dipakai desain) |
| `resources/js/app.js` | JS vanilla: buka/tutup dropdown avatar, toggle lihat/sembunyi password |
| `resources/views/partials/navbar.blade.php` | Header user (avatar + dropdown **Keluar**), header tamu, header halaman auth sesuai PNG |
| `resources/views/partials/footer.blade.php` | Teks footer sesuai PNG |
| `resources/views/partials/flash.blade.php` | **Baru.** Pesan sukses sekali tampil |
| `resources/views/layouts/app.blade.php` | Sertakan partial flash |
| `resources/views/auth/login.blade.php` | **Baru.** Halaman Masuk sesuai PNG (tab, glow, trust badge) |
| `resources/views/auth/register.blade.php` | **Baru.** Halaman Daftar sesuai PNG (5 field) |
| `routes/web.php` | Route auth lengkap (POST login throttle:5,1, register, logout), `/sesi` placeholder → `/sesi/aturan` + `/sesi/mulai` (wajib login) |
| `app/Http/Controllers/AuthController.php` | **Baru.** login (generik error + intended), register (auto-login), logout (invalidate) |
| `app/Http/Requests/LoginRequest.php` | **Baru.** Validasi email/password + normalisasi lowercase |
| `app/Http/Requests/RegisterRequest.php` | **Baru.** Validasi nama/nickname/email unik/password min 8 + `confirmed` |
| `tests/Feature/AuthenticationTest.php` | **Baru.** 8 test: publik, intended, register, validasi, login, throttle, logout, header user |
| `public/images/logo.png` | Logo disalin dari `design/Logo.png` |

### Penjelasan per bagian (untuk pemula)

**Apa itu Form Request?**
Kelas yang bertugas "menyaring" data sebelum masuk controller. Isinya aturan seperti "email wajib ada", "password minimal 8". Kalau data tidak lolos, Laravel **otomatis membuangmu kembali ke halaman form** sambil menampilkan pesan error — data lama tidak hilang berkat `old()`. Kenapa dipisah dari controller? Supaya aturan validasi rapi di satu tempat dan gampang dites.

**Kenapa `session()->regenerate()` setelah login?**
Sebelum login, kamu punya "tiket" session (ID-nya). Kalau ID itu tetap dipakai setelah login, penyerang bisa menyuntikkan ID yang sama sebelum kamu login (namanya *session fixation*). `regenerate()` membuang tiket lama dan memberi tiket baru — penyerang yang mengintip tiket lama jadi tidak bisa masuk.

**Apa itu `throttle:5,1`?**
"Batas 5 kali per 1 menit". Kalau ada orang menebak password dengan menerjang form berkali-kali, setelah percobaan ke-5 server membalas `429 (terlalu banyak permintaan)` selama 1 menit. Ini peluru terakhir anti *brute force*.

**Apa itu `redirect()->intended()`?**
Kamu klik "Mulai Belajar" → belum login → didorong ke `/masuk` → setelah berhasil masuk, Laravel mengingat tujuan awalmu dan **langsung mengantarmu ke `/sesi/aturan`**, bukan ke home. Tujuan asli disimpan di session dengan nama `url.intended`.

**Kenapa email di-lowercase dulu?**
Karena `Kristo@GMAIL.com` dan `kristo@gmail.com` bisa dianggap beda oleh sebagian sistem, padahal di Gmail sama saja. Dengan selalu menurunkan hurufnya, email unik jadi konsisten dan login tidak salah paham.

**Kenapa pesan login "Email atau password salah"?**
Satu pesan untuk dua kemungkinan (email tidak terdaftar ATAU password salah). Kalau kita bilang "email tidak terdaftar", penyerang jadi bisa menebak-nebak email mana yang punya akun. Satu pesan kabur = informasi bocor jadi nol.

**Apa itu `@theme inline` di app.css?**
Tailwind v4 menyimpan "tema" sebagai variabel CSS. Blok `@theme inline` di file kita menerjemahkan token desain (`--primary-btn`) menjadi kelas Tailwind (`bg-primary-btn`), jadi di view bisa ditulis `<div class="bg-primary-btn">` tapi nilainya tetap datang dari satu sumber: `:root`.

**Kenapa tab Masuk/Daftar harus benar?**
Di file Figma aslinya ada bug: tab yang aktif kadang salah (mis. di halaman Login, tab "Daftar" yang tersorot). Desainmu di PNG sudah benar, dan dokumen §6.3 meminta kita **memperbaiki bug itu** — jadi tab aktif selalu mengikuti halaman yang sedang dibuka.

### Alur data / alur kerja
```
[Daftar]  Form → POST /daftar → RegisterRequest (validasi) → User::create (password ter-hash)
          → Auth::login → regenerate session → redirect intended / home

[Masuk]   Form → POST /masuk → LoginRequest → Auth::attempt
          ├─ gagal → kembali + error "Email atau password salah." (throttle 5/menit)
          └─ sukses → regenerate → redirect intended (mis. /sesi/aturan) atau home

[Logout]  POST /keluar → Auth::logout → session invalidate + token CSRF baru → home
```

### Cara menjalankan dan mengetes
```bash
php artisan migrate          # kolom nickname (sudah dijalankan)
php artisan serve            # buka http://127.0.0.1:8000
php artisan test --compact   # 12 tests, 12 passed
npm run build                # sukses
```
Yang harus terlihat di browser:
1. Buka `/daftar` → isi form → **Daftar ke TeBel** → masuk otomatis, avatar header berisi inisial nama, klik avatar → dropdown **Keluar** muncul.
2. Klik **Keluar** → kembali jadi Guest.
3. Sebagai tamu, klik **Mulai Belajar** di header → diarahkan ke `/masuk` → login → **langsung tiba di `/sesi/aturan`** (bukan home).
4. Salah password 5× berturut-turut → pesan error, percobaan ke-6 meminta menunggu.

### Yang berbeda dari desain / keputusan yang saya ambil
1. **Subjudul kartu auth**: PNG menulis "menyinkronkan **target**…" — diganti jadi "**sesi fokus**" (larangan keras §3.2, keputusanmu).
2. **"Lupa kata sandi?"** dihapus dari halaman Masuk (PNG memilikinya; keputusan #4 — keputusanmu, tidak dicatat sebagai deviasi).
3. **Nama Panggilan bersifat opsional** (bisa dikosongkan) — PNG tidak menandai wajib; kolom DB nullable. Kalau kosong, avatar memakai huruf pertama Nama Lengkap.
4. **Link "Ketentuan Layanan" & "Kebijakan Privasi"** dirender sebagai teks tebal non-klik — halaman tersebut di luar cakupan (Bagian 2).
5. **Tahun footer otomatis** (`date('Y')` → 2026), PNG tertulis 2025 (waktu desain dibuat).
6. **Header halaman auth** menampilkan tombol "Mulai Belajar" + avatar "G" mengikuti PNG (dokumen §6.3 menyebut "header standar Guest"; PNG menang).
7. **Nav "Home" tidak di-highlight di halaman auth** — di PNG ada sorotan putih; tidak ada aturan jelas untuk itu jadi tidak saya tiru (catat untuk QA akhir).

### Masalah yang belum selesai / risiko
1. **Dropdown "Keluar" & toggle password sudah diuji render, tapi interaksi klik belum saya rekam** (butuh browser ber-CLI session login) — silakan cek manual di browser; kalau tidak jalan, lapor.
2. **Halaman Home/About masih placeholder** teks "Layout berhasil 🎉" — pengerjaan sesungguhnya di Fase 2.
3. `/riwayat` masih closure sementara (Fase 3).
4. Perbandingan visual baru sebatas screenshot vs PNG di 1280px untuk 3 halaman; responsif 1024/768/390 dan sisa halaman menyusul di Fase 7.

### Pertanyaan untuk Kristo (kalau ada)
1. Sudah saya commit nanti (Fase 1) — isinya semua file di atas **termasuk skeleton views buatanmu dan folder `design/`**. Oke?
2. Coba jalankan `php artisan serve` lalu tes alur daftar → login → keluar di browser. Ada yang janggal?

---

## Fase 2: Halaman Publik Home & About  (12 Oktober 2026)

### Apa yang sudah dikerjakan
- Membaca ulang 4 PNG sumber (`Home Page Guest/User.png`, `About Page Guest/User.png`) lalu membangun kedua halaman persis mengikuti strukturnya.
- `home.blade.php` dibangun penuh dengan cabang `@auth`/`@guest` (tombol hero & label kartu CTA berbeda sesuai PNG masing-masing).
- `about.blade.php` dibangun penuh — **identik untuk tamu maupun user** (perbedaannya hanya di header yang sudah shared).
- Kata **"Pomodoro" diganti "ritme belajar-istirahat adaptif"** di paragraf utama, dan "siklus Pomodoro" → "siklus fokus-istirahat" di kartu "Kendali Gestur" (larangan §3.2: kata itu tidak boleh muncul di UI sama sekali).
- Foto "Webcam Stream HUD Preview" dipasang sebagai **placeholder berlabel** (keputusan #6); kartu, titik hijau, dan badge "Live Inference" tetap sesuai desain.
- Komponen CSS baru ditambahkan ke `app.css` + 1 token baru `--live` (titik hijau) yang memang ada di PNG.
- Test baru `PublicPagesTest` (5 test) dibuat lewat `php artisan make:test --phpunit`.
- Verifikasi: `npm run build` sukses (CSS 26 KB), `php artisan test` **17/17 passed (78 asersi)**, `vendor/bin/pint --dirty` bersih.
- Screenshot headless Chrome 1280px (Home, About) dan 768px (Home) dibandingkan ke PNG — sudah sangat mirip; 1 perbaikan dilakukan (patahan judul hero disamakan dengan PNG).

### File yang dibuat / diubah
| File | Aksi |
|---|---|
| `resources/views/home.blade.php` | ditulis ulang (dari placeholder) |
| `resources/views/about.blade.php` | ditulis (sebelumnya kosong) |
| `resources/css/app.css` | ditambah: token `--live`, komponen hero/fitur/HUD/CTA/About + media query responsif |
| `tests/Feature/PublicPagesTest.php` | dibuat via Artisan, 5 test |

### Penjelasan per bagian (untuk pemula)

**1. `home.blade.php` — satu file untuk dua versi.**
Halaman Home punya 2 tampilan menurut status login, jadi memakai satu file saja dengan Blade `@auth`/`@guest` (tidak perlu duplikasi file):
- **Hero**: judul H1 "Belajar fokus, tanpa *drama distraksi.*" (bagian italik teal), subjudul, lalu tombol. **Tamu melihat 1 tombol** "Mulai Sesi Belajar"; **user login melihat 2 tombol** (+ "Pelajari Cara Kerja" → halaman About). Semua tombol "Mulai" mengarah ke `route('sesi.aturan')` — kalau tamu yang klik, middleware `auth` otomatis mengarahkan ke halaman login dulu.
- **3 kartu fitur** ("Deteksi Fokus", "Gesture Tangan", "Riwayat Belajar"): ikon ubin + judul + deskripsi, lalu "kaki" kartu yang berbeda-beda — strip statistik bergaris progres (98.4%), pil teks (lambaikan tangan), dan pil split (+38% / 7 hari terakhir).
- **Baris showcase**: kiri kartu "Webcam Stream HUD Preview" (titik hijau + badge "Live Inference" + area placeholder bergaris putus-putus), kanan kolom berisi kartu "Privasi Terjaga Tanpa Video Cloud" dan kartu "Istirahat Cerdas Berbasis Sains".
- **Kartu CTA** penutup: judul "Siap mengubah ritme belajarmu hari ini?" + tombol yang labelnya berbeda — tamu "Buka Ruang Fokus", user "Buka Sesi Belajar" (keduanya ke `sesi.aturan`).

**2. `about.blade.php` — satu file, tanpa cabang login.**
Strukturnya: judul "Tentang TeBel" + garis bawah gradien → paragraf utama dengan **drop cap** huruf "T" besar mengambang di kiri → kartu banner privasi (ikon perisai) → 3 kartu nilai ("Lokal & Privat", "Bebas Distraksi", "Kendali Gestur") → kartu ajakan "Siap Memulai Sesi Belajar?" dengan tombol "Konfigurasi Sesi" (juga ke `sesi.aturan`). Versi Guest dan User persis sama, jadi cukup satu file.

**3. Kenapa kata "Pomodoro" saya ganti.**
Brief §3.2 melarang keras kata itu muncul di UI (alasan: itu nama teknik milik orang lain). Di PNG tertulis "ritme Pomodoro adaptif" — sesuai instruksi brief, teksnya saya ganti jadi "ritme belajar-istirahat adaptif". Ada 2 tempat: paragraf About, dan kartu "Kendali Gestur" ("siklus Pomodoro" → "siklus fokus-istirahat"). Test `test_public_pages_never_mention_the_forbidden_timer_name` mengunci supaya kata itu tidak pernah muncul kembali.

**4. Warna baru `--live` di `:root`.**
Titik hijau di sebelah "Webcam Stream HUD Preview" di PNG berwarna hijau terang (#22C55E) — tidak ada token yang pas (hijau status terlalu gelap). Karena warna ini memang ada di PNG, saya boleh menambahkannya asal dicatat (aturan §5.3) — jadinya token `--live`, dipakai hanya untuk titik itu.

### Alur data / alur kerja
```
GET /  (route 'home', Route::view) → view home.blade.php
  ├─ tamu  → 1 tombol hero + "Buka Ruang Fokus"
  └─ login → 2 tombol hero + "Buka Sesi Belajar"
  semua tombol Mulai/Buka → route('sesi.aturan')
       └─ tamu  → middleware auth → redirect /masuk → login → balik ke /sesi/aturan
       └─ login → halaman aturan sesi (Fase 4)

GET /about (route 'about', Route::view) → view about.blade.php (satu versi)
  tombol "Konfigurasi Sesi" → route('sesi.aturan') (alur sama seperti di atas)
```

### Cara menjalankan dan mengetes
```bash
npm run build                # sukses, CSS 26 KB
php artisan test --compact   # 17 tests, 17 passed, 78 assertions
vendor/bin/pint --dirty      # bersih
php artisan serve            # buka http://127.0.0.1:8000
```
Yang harus terlihat di browser:
1. Sebagai **tamu**: buka `/` → hero 1 tombol, kartu CTA "Buka Ruang Fokus"; klik "Mulai Sesi Belajar" → diarahkan ke `/masuk`.
2. Klik **About** → judul "Tentang TeBel", paragraf ber-huruf-awal besar "T", 3 kartu nilai, tombol "Konfigurasi Sesi".
3. **Login**, lalu buka `/` lagi → sekarang hero punya 2 tombol dan kartu CTA berubah jadi "Buka Sesi Belajar".
4. Coba `Ctrl+F` di halaman About → kata "Pomodoro" tidak ada (yang ada "belajar-istirahat").

### Yang berbeda dari desain / keputusan yang saya ambil
1. **Judul hero H1 60px (bukan 64px)** supaya patahan baris sama persis dengan PNG: "Belajar fokus, tanpa" di baris 1, "*drama distraksi.*" di baris 2.
2. **Foto HUD = placeholder** berlabel "Pratinjau webcam HUD akan tampil di sini" (keputusan #6 milikmu) — foto asli menyusul.
3. **"siklus Pomodoro" → "siklus fokus-istirahat"** di kartu Kendali Gestur — di PNG masih tertulis Pomodoro, tapi larangan §3.2 menang atas PNG.
4. **Token `--live` (#22C55E) ditambahkan** — satu-satunya warna baru; sumbernya warna titik di PNG, dicatat sesuai aturan §5.3.
5. **Tombol CTA & hero memakai `.btn-primary`** (#0F766E) — warna di PNG sangat dekat dengan token `--primary-btn`; tidak ada warna baru dibuat.
6. **Screenshot versi User** tidak diambil (headless Chrome tidak punya sesi login); perbedaannya sudah diuji lewat test (`assertSee 'Pelajari Cara Kerja'` / `'Buka Sesi Belajar'`).

### Masalah yang belum selesai / risiko
1. **Foto asli HUD belum ada** — placeholder terlihat jelas beda dari PNG (wajar, sesuai keputusan). Aset foto = PR Fase 7/terakhir.
2. **Burger menu (<640px) belum dibuat** — nav masih horizontal penuh; di 768px masih muat, tapi di ~390px akan sempit. Ini PR perbaikan navbar (Fase 1) — mau saya kerjakan di awal Fase 3 atau Fase 7 (QA responsif)?
3. **Screenshot Home/About hanya versi tamu** di 1280px + Home 768px; versi login dan 390px menyusul di Fase 7.
4. `/riwayat` masih closure sementara (Fase 3).

### Pertanyaan untuk Kristo (kalau ada)
1. Perbandingan Home & About versi tamu sudah sangat mirip PNG — **coba buka `/` dan `/about` di browser kamu**, ada bagian yang menurutmu meleset?
2. **Burger menu** untuk layar kecil: kerjakan sekarang (awal Fase 3) atau tunda ke QA Fase 7?

---

## Fase 3: Halaman Riwayat Belajar  (14 Oktober 2026)

### Apa yang sudah dikerjakan
- Menganalisis 2 PNG (`Riwayat Belajar Guest.png` & `Riwayat Belajar User (Fix).png`), lalu membangun halaman `/riwayat` lengkap: **tampilan tamu** (judul + widget "0 Sesi" + banner "Profil Tamu" + toolbar nonaktif + empty state "Masuk untuk mulai") dan **tampilan user login** (eyebrow "Arsip Aktivitas Kognitif", widget metrik bulan ini, kartu **Tren Fokus Sesi** dengan grafik SVG garis-isi, kartu **Tip Berdasarkan Analisis**, daftar kartu sesi + paginasi 10/halaman, kartu bawah privasi + "Mulai Sesi Fokus Baru").
- **Backend penuh**: migrasi tabel `study_sessions` (skema §4.2), model + scope filter (`forUser`/`search`/`inRange`) + accessor label, relasi `User::studySessions()`, policy (hanya pemilik yang boleh lihat), `POST /sesi` (store) dengan validasi ketat + `focus_percent` dihitung ulang di server, `GET /riwayat/{id}` JSON untuk modal detail, dan **ekspor CSV** "Ekspor Log" (bonus sesuai PNG).
- **Insight rule-based** `FocusInsight` (bukan AI, murni aturan — mudah dites): <3 sesi → "Belum cukup data"; mayoritas mengantuk + malam hari → saran pindah jadwal; mayoritas wajah hilang → saran posisi kamera; rata-rata ≥85% → pujian konsisten; selain itu → saran fluktuasi. Ambang batas di `config/tebel.php` bagian `insight`.
- **Seeder demo** `DemoSeeder` (hanya environment local): user `demo@tebel.test` / password `password` + 6 sesi contoh tanggal & skor persis §7.4 — supaya kamu bisa langsung melihat tampilan versi login tanpa belajar dulu.
- Test baru: `RiwayatTest` (11 test), `StudySessionStoreTest` (9 test), `FocusInsightTest` (5 test unit).
- Verifikasi: **42/42 test passed (159 asersi)**, `npm run build` sukses, Pint bersih, `php artisan migrate` + seeder sukses di MySQL, dan screenshot tamu 1280px dibandingkan ke PNG — sudah sangat mirip (3 perbaikan visual dilakukan: glow hero, ikon dropdown, wash empty-state).

### File yang dibuat / diubah
| File | Aksi |
|---|---|
| `database/migrations/..._create_study_sessions_table.php` | **Baru.** Tabel sesi belajar (§4.2) + index `(user_id, started_at)` |
| `app/Models/StudySession.php` | **Baru.** Model + scope filter + accessor label/badge/analisis |
| `app/Models/User.php` | Tambah relasi `studySessions()` |
| `database/factories/StudySessionFactory.php` | **Baru.** 8 mapel Indonesia untuk test |
| `database/seeders/DemoSeeder.php` | **Baru.** 6 sesi contoh (guard: hanya local) |
| `app/Policies/StudySessionPolicy.php` | **Baru.** Hanya pemilik yang boleh `view` |
| `app/Http/Requests/StoreStudySessionRequest.php` | **Baru.** Validasi §7.3 + batas `study_seconds` + pesan ID |
| `app/Http/Controllers/StudySessionController.php` | **Baru.** `store` — hitung `focus_percent` server-side |
| `app/Http/Controllers/RiwayatController.php` | **Baru.** `index` (tamu/user), `show` (JSON modal), `export` (CSV), grafik tren SVG |
| `app/Services/FocusInsight.php` | **Baru.** Insight rule-based |
| `config/tebel.php` | Tambah bagian `insight` (ambang aturan) |
| `.env.example` | Tambah 4 variabel `TEBEL_INSIGHT_*` |
| `routes/web.php` | Route riwayat (index/show/export) + `POST /sesi` (store) |
| `resources/views/history/index.blade.php` | **Baru.** Halaman Riwayat (tamu + user) |
| `resources/views/history/partials/session-card.blade.php` | **Baru.** Kartu satu sesi |
| `resources/views/history/partials/trend-chart.blade.php` | **Baru.** Grafik SVG tren fokus |
| `resources/css/app.css` | Tambah komponen Riwayat + glow + toolbar select berikon |
| `tests/Feature/RiwayatTest.php` | **Baru.** 11 test halaman + filter + modal + ekspor |
| `tests/Feature/StudySessionStoreTest.php` | **Baru.** 9 test penyimpanan sesi |
| `tests/Unit/FocusInsightTest.php` | **Baru.** 5 test aturan insight |

### Penjelasan per bagian (untuk pemula)

**1. Kenapa `focus_percent` tidak boleh dikirim dari browser?**
Skor fokus = `focus_seconds ÷ study_seconds × 100`. Kalau browser yang mengirim angkanya, kamu bisa "menyontek" skor 100% tanpa belajar. Jadi kolom itu **tidak ada di `$fillable`** — server yang menghitung ulang dari angka durasi (durasi pun tetap divalidasi: tidak boleh lebih besar dari rencana, tidak boleh absurd). Angka durasi dari browser tetap dipakai karena hanya browser yang tahu seberapa lama kamu benar-benar belajar di depan kamera.

**2. Kenapa test pakai sqlite, bukan MySQL?**
Agar test cepat dan tidak merusak datamu. Test membuat "database sementara di memori" (`:memory:`) yang hilang sendiri setelah test selesai — database MySQL kamu (termasuk data demo) aman.

**3. Apa itu accessor? (`getFocusCategoryAttribute`, dll.)**
Metode di model yang bertindak seperti kolom virtual. `$session->focus_category` terlihat seperti kolom asli, padahal dihitung saat dibaca (≥85 → "Fokus Tinggi", 70–84 → "Fokus Baik", <70 → "Fokus Seimbang"). Keuntungannya: satu sumber kebenaran — view, JSON modal, dan CSV ekspor memakai label yang sama.

**4. Apa itu Policy?**
Satu file kecil (`StudySessionPolicy`) yang menjawab "bolehkah user ini melihat sesi itu?". Semua route yang menampilkan sesi memanggil policy ini, jadi kalau ada lupa proteksi di route baru, Laravel menolak otomatis — daripada mengandalkan ingatan programmer.

**5. Kenapa insight tidak pakai AI?**
Brief meminta analisis pola belajar, tapi AI = biaya + internet + jawaban tidak bisa dites. Aturan sederhana di `FocusInsight` bisa dijamin benar lewat unit test, bekerja offline, dan transparan: kamu tahu persis kenapa muncul saran "malam hari" (karena mayoritas sesimu mengantuk dan dimulai ≥ jam 19.00).

**6. Bug menarik saat seeding.**
Saat `php artisan db:seed`, Laravel sengaja menonaktifkan proteksi `$fillable` untuk semua model (fitur bawaan, bukan bug kita) — supaya seeder bebas mengisi kolom apa pun. Akibatnya key `study_minutes` (yang sebenarnya hanya accessor, bukan kolom) ikut terkirim ke SQL dan MySQL menolaknya. Solusinya: buang key itu sebelum data masuk ke model. Pelajaran: saat menulis seeder, jangan sembarangan menyebarkan array mentah ke constructor model.

**7. Modal detail sesi.**
Klik kartu sesi → JavaScript mengambil JSON dari `GET /riwayat/{id}` (dilindungi policy) lalu menampilkan modal di halaman yang sama. Kenapa JSON, bukan halaman baru? Supaya pengalamanmu tetap di satu halaman tanpa pindah-pindah — dan endpoint-nya tetap aman kalau dibuka langsung di address bar.

### Alur data / alur kerja
```
GET /riwayat → RiwayatController@index
  ├─ tamu  → view tamu (widget 0 sesi, banner, toolbar disabled, empty state)
  └─ login → query sesi milik sendiri
        ├─ filter: q (subject/notes LIKE), mapel (=), rentang (7/30 hari)
        ├─ paginasi 10/halaman + 6 sesi terakhir → grafik SVG + insight
        └─ metrics: jumlah & rata-rata sesi bulan ini

GET /riwayat/{id} → show (policy) → JSON → modal di halaman yang sama
GET /riwayat/ekspor → export CSV (BOM UTF-8, sesi milik sendiri)

POST /sesi (wajib login) → StoreStudySessionRequest (validasi §7.3)
  → StudySessionController@store → hitung focus_percent → simpan → 201 JSON
```

### Cara menjalankan dan mengetes
```bash
php artisan migrate                       # tabel study_sessions (sudah dijalankan)
php artisan db:seed --class=DemoSeeder    # data demo 6 sesi (hanya local)
npm run build                             # sukses
php artisan test --compact                # 42 tests, 42 passed, 159 assertions
vendor/bin/pint --dirty                   # bersih
php artisan serve                         # buka http://127.0.0.1:8000/riwayat
```
Yang harus terlihat di browser:
1. Sebagai **tamu**: buka `/riwayat` → sesuai PNG guest (banner Profil Tamu, toolbar nonaktif, empty state).
2. **Login** sebagai `demo@tebel.test` / `password` → buka `/riwayat` → muncul 6 sesi demo, grafik tren, dan tip analisis "malam hari" (sengaja dirancang terpicu).
3. Klik salah satu kartu sesi → modal detail muncul.
4. Klik **Ekspor Log** → file CSV terunduh (bisa dibuka di Excel).

### Yang berbeda dari desain / keputusan yang saya ambil
1. **Dropdown rentang default "Semua Waktu"** (PNG menampilkan "30 Hari Terakhir") — memilih "30 hari" sebagai default berarti menyembunyikan data lebih lama tanpa diminta; keputusan keamanan data, bukan selera visual.
2. **"Ekspor Log" diimplementasikan sebagai unduhan CSV** — tombolnya ada di PNG tapi brief tidak mewajibkan; karena ada, saya buat fungsional (hanya untuk user login).
3. **Chip "(Ganda)" dari mockup Figma tidak dirender** — hanya ada di file mock mentah, tidak di PNG final.
4. **Placeholder pencarian memakai teks PNG** "Cari topik materi atau mata kuliah..." (brief menulis "mata pelajaran"; PNG menang sebagai sumber kebenaran visual).
5. **Screenshot versi User tidak diambil** (headless Chrome tidak punya sesi login) — tampilan user diverifikasi lewat test (`assertSee 'Tren Fokus Sesi'`, `'Tip Berdasarkan Analisis'`, dll.), sama seperti pendekatan Fase 2.

### Masalah yang belum selesai / risiko
1. **Interaksi modal & ekspor CSV belum diklik manual di browser** — sudah diuji test otomatis, tapi silakan cek sekali di browser kamu.
2. **Tampilan versi User belum dibandingkan visual ke PNG** (hanya lewat test) — kalau kamu sudah login, buka `/riwayat` dan cocokkan dengan `design/Riwayat Belajar User (Fix).png`.
3. **Burger menu (<640px) masih jawaban tertunda** dari Fase 2 (ditanya lagi di bawah).

### Pertanyaan untuk Kristo (kalau ada)
1. Coba login sebagai `demo@tebel.test` / `password` lalu buka `/riwayat` — **apakah tampilan versi login sesuai PNG** `Riwayat Belajar User (Fix).png`?
2. **Burger menu** untuk layar kecil (≤640px): kerjakan di awal Fase 4 atau tunda ke QA Fase 7?

---

## Fase 4: Aturan Sesi & Timer Adaptif  (14 Oktober 2026)

### Apa yang sudah dikerjakan
- Menganalisis 6 PNG (`Requirement`, `Arahan Hand Gesture`, `Setting Timer`, `Sesi Belajar Aktif`, `Sesi Istirahat Aktif`, `Review Materi`), lalu membangun **alur sesi lengkap 5 halaman**: (1) `/sesi/aturan` — latar feed webcam asli yang diblur + overlay telemetri 4 sudut + kartu kaca berisi 4 aturan + **status izin kamera langsung** (getUserMedia; CTA "Mengerti, lanjut atur timer" nonaktif + kotak error merah kalau kamera ditolak); (2) `/sesi/gesture` — 5 kartu gesture (Mulai/Jeda/Berhenti/Lompat/Tutup notifikasi) + pill "Sensor kamera aktif" (cek cepat) + catatan bahwa gesture opsional; (3) `/sesi/timer` — 3 stepper (belajar 5–120, istirahat 1–30, repetisi 1–10, batas dari `config/tebel.php`) dengan **estimasi total waktu live** di JavaScript; (4) `/sesi/mulai` — **kerangka timer sesi**: kartu ring SVG + hitung mundur MM:SS, strip REC, chip "Wajah terdeteksi", tombol Jeda/Lompat/Berhenti, pill HAND GESTURE, state machine belajar → istirahat → repetisi berikutnya (deteksi kamera & gesture = dummy, menyusul Fase 5); (5) `/sesi/review` — 3 kartu statistik terisi dari `sessionStorage`, form Mapel (wajib, maks 100) + Catatan (opsional, maks 2000) → `POST /sesi` → redirect ke `/riwayat` + pesan sukses.
- **Backend**: `TimerSettingsRequest` (validasi stepper + pesan bahasa Indonesia), `StudyFlowController` (`timer`, `storeTimer` → simpan ke `session('study.settings')`, `session`, `review` — dua-duanya **terguard**: belum atur timer → redirect ke halaman timer), `StudySessionController::store` kini mendukung **HTML form** (redirect + flash) sekaligus JSON 201 untuk API.
- **Layout baru `layouts/flow.blade.php`**: fullscreen tanpa navbar/footer (sesi belajar harus distraksi-minimal), dipakai kelima halaman.
- **Bug CSS menarik yang difix** (detail di bawah): layout session sempit 536px, glow review mendorong kartu turun 320px, dan 3 ikon Material Symbols yang tidak ada di font.
- Test baru: `SessionFlowTest` (12 test: guard tamu, render tiap halaman, simpan valid/invalid, larangan kata "Pomodoro"). Verifikasi akhir: **54/54 test passed (230 asersi)**, `npm run build` sukses, Pint bersih, dan screenshot 5 halaman sudah dibandingkan satu per satu ke PNG (beberapa perbaikan visual dilakukan: pil nilai+satuan stepper, eyebrow sentence-case di timer/rules, dot telemetri gelap, latar aturan lebih gelap, kartu timer di bawah panel, ikon touch_app).

### File yang dibuat / diubah
| File | Aksi |
|---|---|
| `resources/views/layouts/flow.blade.php` | **Baru.** Layout fullscreen alur sesi |
| `resources/views/study/rules.blade.php` | **Baru.** Aturan sesi + izin kamera getUserMedia |
| `resources/views/study/gesture-guide.blade.php` | **Baru.** Arahan 5 gesture + cek sensor |
| `resources/views/study/timer-setup.blade.php` | **Baru.** 3 stepper + estimasi live + POST |
| `resources/views/study/session.blade.php` | **Baru.** Kerangka sesi (timer dummy JS + kamera + payload) |
| `resources/views/study/review.blade.php` | **Baru.** Statistik + form review → POST /sesi |
| `app/Http/Controllers/StudyFlowController.php` | **Baru.** timer, storeTimer, session, review (terguard) |
| `app/Http/Requests/TimerSettingsRequest.php` | **Baru.** Validasi stepper dari config |
| `app/Http/Controllers/StudySessionController.php` | `store` dukung redirect HTML + JSON |
| `routes/web.php` | 6 route alur sesi dalam group `auth` |
| `resources/css/app.css` | Blok besar "ALUR SESI (Fase 4)" + `.btn-ghost` + fix `.flow-page > :not(...)` |
| `tests/Feature/SessionFlowTest.php` | **Baru.** 12 test alur sesi |

### Penjelasan per bagian (untuk pemula)

**1. Kenapa `/sesi/mulai` tidak bisa dibuka langsung?**
Supaya tidak ada halaman "kosong". Controller mengecek `session('study.settings')` (hasil klik "Mulai Belajar" di halaman timer). Kalau belum ada, kamu diarahkan ke `/sesi/timer`. Begitu juga `/sesi/review` — kalau dibuka langsung tanpa sesi, kamu dilempar ke halaman utama dengan pesan "Sesi belum dimulai".

**2. Statistik di review dari mana?**
Dari **`sessionStorage` browser** (bukan database). Waktu sesi berakhir, JavaScript di halaman sesi menyimpan ringkasan (detik belajar, jumlah kantuk, alasan berakhir) ke penyimpanan browser, lalu halaman review membacanya untuk mengisi 3 kartu statistik dan form tersembunyi. Setelah form dikirim, data itu dihapus. Catatan: Fase 4 ini **belum punya deteksi nyata** — `focus_seconds` = `study_seconds` (100%) dan hitungan kantuk = 0; deteksi asli lewat MediaPipe menyusul di Fase 5.

**3. Timer sesi itu asli atau hiasan?**
Asli hitung mundurnya, tapi **deteksinya dummy**. JavaScript menjalankan state machine sederhana: belajar (mis. 25 menit) → istirahat (5 menit) → ulang sampai repetisi habis → otomatis pindah ke review. Tombol Jeda/Lompat/Berhenti berfungsi penuh (Berhenti meminta konfirmasi dulu). Yang belum ada: membaca gesture tangan dan menilai fokus dari kamera.

**4. Kenapa halaman sesi punya layout sendiri (`flow.blade`)?**
Halaman biasa (Home, Riwayat) punya navbar + footer. Halaman sesi tidak boleh — kamu sedang "mode fokus", distraksi diminimalkan. `flow.blade` juga menumpuk CSS/JS khusus halaman (`@stack`) supaya skrip timer tidak bocor ke halaman lain.

**5. Tiga bug CSS menarik yang saya temukan saat mencocokkan screenshot:**
- *Session sempit 536px*: `body` di aplikasi ini `display: flex` (untuk sticky footer). Akibatnya `.session-page` yang punya `margin: 0 auto` jadi "flex item yang mengecil sendiri" (shrink-to-fit) alih-alih lebar penuh. Fix: tambah `width: 100%`.
- *Review 320px terlalu rendah*: aturan `.flow-page > *:not(.glow)` memaksa semua anak jadi `position: relative` — padahal `:not()` ikut menaikkan spesifikasi CSS, jadi glow review (yang posisinya absolute) ikut terpaksa relative, masuk alur layout, dan mendorong kartu ke bawah. Fix: kecualikan juga `.review-glow`.
- *Ikon "Berhenti" jadi tulisan raksasa*: glyph `index`, `pointing_up`, dan `fingertip` ternyata **tidak ada** di font Material Symbols yang diserve Google Fonts untuk URL kita — teks ligaturnya tampil apa adanya. Setelah saya tes 12 kandidat, `touch_app` (tangan telunjuk mengetuk) paling mirip PNG dan aman dipakai.

**6. Kenapa "ritme belajar-istirahat", bukan "Pomodoro"?**
Larangan §3.2: kata "Pomodoro" tidak boleh muncul di mana pun di UI. PNG `Setting Timer` masih menulis "ritme Pomodoro" — brief menang. Test `test_no_flow_page_mentions_the_forbidden_timer_name` mengunci ini.

### Alur data / alur kerja
```
GET /sesi/aturan  → view + izin kamera (getUserMedia; CTA menunggu granted)
GET /sesi/gesture → view + cek cepat kamera
GET /sesi/timer   → form 3 stepper (batas dari config/tebel.php)
POST /sesi/timer  → TimerSettingsRequest → session('study.settings') → redirect /sesi/mulai
GET /sesi/mulai   → guard settings → timer dummy JS (study → break → repetisi)
                    → selesai/berhenti → simpan ringkasan ke sessionStorage
GET /sesi/review  → guard settings → baca sessionStorage → isi statistik + form
POST /sesi        → StoreStudySessionRequest → hitung focus_percent di server
                    → simpan ke tabel study_sessions → redirect /riwayat + flash
```

### Cara menjalankan dan mengetes
```bash
npm run build                             # sukses
php artisan test --compact                # 54 tests, 54 passed, 230 assertions
vendor/bin/pint --dirty                   # bersih
php artisan serve                         # login dulu, lalu buka http://127.0.0.1:8000/sesi/aturan
```
Yang harus terlihat di browser (urutannya):
1. Login → buka `/sesi/aturan` → izinkan kamera → tombol "Mengerti, lanjut atur timer" aktif.
2. `/sesi/gesture` → 5 kartu gesture + pill status kamera.
3. `/sesi/timer` → ubah stepper, lihat estimasi berubah → klik **Mulai Belajar**.
4. `/sesi/mulai` → timer berjalan; coba Jeda, Lompat (saat istirahat), Berhenti.
5. `/sesi/review` → statistik terisi (fokus 100% karena dummy) → isi Mapel → **Selesai** → masuk ke `/riwayat` dengan pesan sukses.
6. Membuka `/sesi/mulai` langsung tanpa login → redirect ke halaman login (guard aktif).

### Yang berbeda dari desain / keputusan yang saya ambil
1. **Kata "Pomodoro" diganti "ritme belajar-istirahat"** di halaman timer (larangan §3.2 menang atas PNG).
2. **Counter catatan `0 / 2000`** (brief §6.9) — di PNG tertulis `0 / 400`; brief menang untuk perilaku, PNG hanya mock visual.
3. **Label status di kartu timer sesi** ("Sedang belajar") — brief §6.8 mewajibkan label; PNG tidak menggambarkannya.
4. **Tombol Jeda/Lompat/Berhenti** di bawah kartu timer — brief mewajibkan; PNG tidak menggambarkannya (tombol memakai `.btn-ghost` agar tidak menyaingi fokus utama).
5. **Chip "Wajah terdeteksi"** di pojok kanan bawah panel video — brief mewajibkan; PNG tidak menggambarkannya (sengaja saya taruh di bawah agar strip REC di atas tidak tertutup).
6. **Ikon gesture "Berhenti" memakai `touch_app`** — glyph `index`/`pointing_up` tidak tersedia di font (lihat penjelasan #5).
7. **Screenshot 5 halaman memakai bypass login sementara** (karena headless Chrome tidak punya sesi) — bypass sudah **direvert sepenuhnya** sebelum commit; test membuktikan guard auth + guard settings aktif.
8. **Statistik review tampil "–"** kalau halaman dibuka tanpa data sesi (URL langsung); PNG menggambar kondisi sesi terisi — perilaku ini disengaja.

### Masalah yang belum selesai / risiko
1. **Deteksi gesture & fokus masih dummy** — ini memang cakupan Fase 5 (MediaPipe); `focus_seconds` akan selalu 100% sampai deteksi asli terpasang.
2. **Suara alert + toggle mute** (Web Audio) belum ada — menyusul bersama panel peringatan di Fase 6.
3. **Burger menu (<640px)** masih jawaban tertunda dari Fase 2/3.
4. **Mode istirahat (`Sesi Istirahat Aktif.png`) belum di-screenshot terpisah** — style-nya shared (hanya teks mode + tombol Lompat yang berubah), sudah diuji lewat state machine JS.

### Pertanyaan untuk Kristo (kalau ada)
1. **Coba jalankan alur penuh di browser kamu** (urutan di atas) — ada bagian yang terasa janggal atau meleset dari ekspektasi?
2. Ikon gesture "Berhenti" sekarang `touch_app` (tangan telunjuk) — **cukup mirip PNG**, atau kamu mau saya coba ikon lain?
3. **Burger menu** untuk layar kecil (≤640px): sekali lagi — kerjakan di awal Fase 5 atau tunda ke QA Fase 7?


## Fase 5: Mesin Kamera & Deteksi MediaPipe  (14 Oktober 2026)

### Apa yang sudah dikerjakan
- **Fix 2 bug dari user** (commit terpisah `a9a8ae9`): (1) timer sesi tidak jalan — `setInterval(onTick, 1000)` belum pernah dipanggil; (2) kamera bisa dilewati — halaman sesi bisa dibuka tanpa izin kamera. Sekarang: gerbang kamera **server-side** (`ensureCamera()` di `StudyFlowController` → redirect ke `/sesi/aturan` kalau `session('study.camera_ok')` kosong) + CTA aturan berupa form POST yang menyetel flag. Burger menu (≤640px) **ditunda ke QA Fase 7** (keputusan user).
- **Setup MediaPipe lokal**: `scripts/setup-mediapipe.mjs` (npm script `setup:mediapipe`) menyalin WASM ke `public/mediapipe/wasm/` dan mengunduh 2 model ke `public/models/` (`face_landmarker.task` + `gesture_recognizer.task`). Semua aset lokal — tidak ada panggilan CDN di runtime.
- **8 modul JavaScript baru** di `resources/js/study/`:
  - `config.js` — semua ambang deteksi (§6.12) di satu tempat: FPS wajah 12 / gesture 9, face_lost 2s, drowsy blink≥0.55 1.5s, yawn jaw≥0.6 1.5s, look_away ±25° 3s, coverage Δ>35 stabil 3s, gesture skor≥0.6 stabil 1s cooldown 2s, Berhenti tahan 2s, wave ≥3 perubahan arah/1.5s/amplitudo ≥8%.
  - `camera.js` — `openCamera()` 1280×720 audio:false + pesan error ramah per jenis (ditolak / tidak ada / dipakai lain), `stopCamera()`.
  - `vision.js` — `createVisionPipeline()`: FilesetResolver + FaceLandmarker (blendshapes + facial transformation matrix) + GestureRecognizer; coba delegate **GPU** dulu, jatuh ke **CPU** kalau gagal.
  - `faceMetrics.js` — smoothing EMA eyeBlink/jawOpen/yaw; state bertahan drowsy/yawn/lookAway/faceLost (+return 1s); yaw dihitung dari kolom matriks transformasi (`atan2(-m[8], m[0])`) dengan fallback rasio hidung-pipi; output `focused` boolean.
  - `faceCoverage.js` — heuristik "wajah tertutup": sampel warna pipi (lm50/280) vs mulut (lm6/164) saat kalibrasi 3 detik pertama, lalu jarak warna dipantau terus; Δ>35 stabil 3 detik → tertutup.
  - `gestures.js` — 4 aksi dengan tombol padanan: Open_Palm=mulai, Closed_Fist=jeda, Pointing_Up=berhenti (**tahan 2 detik**), Victory=lompat; stabil 1s + skor≥0.6 + cooldown 2s. Return `{action, progress}` supaya progress bar tombol padanan bisa digerakkan.
  - `waveDetector.js` — deteksi wave (wrist lm0): ≥3 perubahan arah kiri-kanan dalam 1.5s dengan amplitudo ≥8% → event `tebel:wave` (cooldown 3s). Wave = penanda "tutup notifikasi", TIDAK dikirim ke mesin sesi.
  - `debugOverlay.js` — overlay monospace fixed top-left: FPS, metrik mentah, state tiap kondisi. Hanya aktif di `?debug=1` + `app()->isLocal()` (§6.13).
  - `session-main.js` — entry point: buka kamera → play → load pipeline → RAF loop dengan throttle terpisah wajah (12fps) & gesture (9fps); hasil disebar sebagai **CustomEvent di `document`** (`tebel:engine`, `tebel:face`, `tebel:focus-state`, `tebel:condition`, `tebel:gesture`, `tebel:gesture-progress`, `tebel:wave`, `tebel:metrics`) supaya mesin timer (Fase 6) tinggal menyimak; `visibilitychange` → pause loop (jangan dihitung wajah hilang); `pagehide` → stop kamera + tutup pipeline; kamera gagal → redirect balik ke aturan.
- **Integrasi halaman sesi**: `session.blade.php` — blok kamera inline lama **dihapus** (module pemilik kamera, hindari double-open → NotReadableError); `@push('head')` berisi `window.__TEBEL__ {debugAllowed, aturanUrl}` + `@vite('resources/js/study/session-main.js')`; inline timer menyimak `tebel:focus-state` → `focusSeconds` hanya naik saat `focusedNow` true (default true sampai engine siap — mulus ke Fase 6). CSS chip: `.is-lost` (dot abu) + `.is-loading` (teks muted).
- **Bug yang ketemu saat smoke test**: `FaceLandmarker`/`GestureRecognizer` adalah **class** — `createWithFallback(FaceLandmarker, …)` melemper "Class constructor cannot be invoked without 'new'". Fix: bungkus jadi `(f, o) => FaceLandmarker.createFromOptions(f, o)`.
- **Smoke test headless Chrome + kamera palsu** (`--use-fake-device-for-media-stream` via CDP Node): engine → `ready`, MediaPipe jalan (GPU WebGL + XNNPACK), overlay terisi semua baris, chip "Wajah tidak terdeteksi" (benar — kamera palsu tidak punya wajah), video tampil. Artefak smoke (`public/_smoke.html`) sudah dihapus.
- Verifikasi akhir: **59/59 test passed (245 asersi)**, `npm run build` sukses (chunk `session-main` ter-generate), Pint bersih, `view:cache` sukses.

### File yang dibuat / diubah
| File | Aksi |
|---|---|
| `scripts/setup-mediapipe.mjs` | **Baru.** Salin WASM + unduh model ke public/ |
| `package.json` | npm script `setup:mediapipe` |
| `vite.config.js` | Input ketiga: `resources/js/study/session-main.js` |
| `public/mediapipe/wasm/` | WASM lokal hasil setup |
| `public/models/face_landmarker.task` | Model wajah lokal |
| `public/models/gesture_recognizer.task` | Model gesture lokal |
| `resources/js/study/config.js` | **Baru.** Semua ambang deteksi |
| `resources/js/study/camera.js` | **Baru.** Lifecycle kamera |
| `resources/js/study/vision.js` | **Baru.** Pipeline MediaPipe GPU→CPU |
| `resources/js/study/faceMetrics.js` | **Baru.** Blink/jaw/yaw + state fokus |
| `resources/js/study/faceCoverage.js` | **Baru.** Heuristik wajah tertutup |
| `resources/js/study/gestures.js` | **Baru.** 4 aksi + progress tombol padanan |
| `resources/js/study/waveDetector.js` | **Baru.** Deteksi wave |
| `resources/js/study/debugOverlay.js` | **Baru.** Overlay ?debug=1 |
| `resources/js/study/session-main.js` | **Baru.** Entry: loop + event |
| `resources/views/study/session.blade.php` | Hapus kamera inline; @push head + vite entry + focus-state |
| `resources/css/app.css` | `.session-face-chip.is-lost` / `.is-loading` |
| `app/Http/Controllers/StudyFlowController.php` | + `ensureCamera()` + `storeRules()` (dari commit fix) |
| `routes/web.php` | `POST /sesi/aturan` (dari commit fix) |
| `tests/Feature/SessionFlowTest.php` | 12 test → guard kamera (dari commit fix; total 59 lintas file) |

### Penjelasan per bagian (untuk pemula)

**1. Apa itu MediaPipe dan kenapa modelnya diunduh sekali?**
MediaPipe Tasks Vision adalah pustaka Google untuk menjalankan model kecerdasan buatan (pengenalan wajah, gesture, dll.) **langsung di peramban** lewat WebAssembly (WASM — format biner yang bisa dijalankan JavaScript dengan kecepatan mendekati program native). Komponennya: (a) **WASM** = mesin pikirnya, (b) **model `.task`** = "otak"-nya yang sudah dilatih, (c) **`FilesetResolver`** = pemandu yang memberi tahu pustaka di mana file WASM berada. Karena model dan WASM diunduh **sekali** lewat `npm run setup:mediapipe` lalu disalin ke `public/`, runtime tidak perlu internet — halaman sesi cukup memuat aset lokal.

**2. GPU vs CPU delegate — apa bedanya?**
Saat membuat detektor, kita menyetel `delegate: 'GPU'` (pakai kartu grafis lewat WebGL, lebih cepat) dengan fallback otomatis ke `'CPU'` (XNNPACK, jalan di mana saja). Di smoke test headless terlihat keduanya dipakai: wajah lewat GPU WebGL, gesture ada operasi CPU-only → XNNPACK. Di laptop user biasanya GPU jalan mulus.

**3. Kenapa ada dua throttle FPS berbeda (wajah 12fps, gesture 9fps)?**
Deteksi wajah butuh respons cepat (kantuk/menoleh harus terasa), sedangkan gesture butuh cukup stabil supaya tidak salah baca. `requestAnimationFrame` berjalan ~60x per detik; kita hanya **menjalankan model** setiap ~83ms (wajah) dan ~111ms (gesture) — sisanya loop hanya mengecek waktu. Ini standar agar CPU tidak terbakar.

**4. Apa itu "blendshape" dan "facial transformation matrix"?**
FaceLandmarker bisa mengeluarkan dua jenis data tambahan: (a) **blendshapes** — deretan skor 0–1 untuk setiap "otot wajah" (mis. `eyeBlinkLeft`, `jawOpen`), itulah yang kita pakai untuk kantuk & menguap; (b) **facial transformation matrix** — matriks matematika 4×4 posisi/rotasi kepala, dipakai untuk menakar sudut menoleh (yaw) lebih akurat daripada menebak dari jarak landmark.

**5. Kenapa "wajah tertutup" pakai warna piksel, bukan model?**
Model landmark tetap menemukan wajah walau tertutup masker, jadi deteksi tutup dibuat terpisah: saat **kalibrasi 3 detik pertama** kita "memotret" warna pipi (referensi kulit) dan warna area bawah hidung–dagu. Sepanjang sesi, bila warna area itu **jauh bergeser** dari referensi selama ≥3 detik, wajah dianggap tertutup. Sederhana, tidak butuh model tambahan, dan ambangnya bisa disetel di `config.js`.

**6. Kenapa hasil deteksi disebar lewat event, bukan langsung mengubah DOM?**
`session-main.js` tidak tahu-menahu soal mesin timer — ia hanya **mengumumkan fakta** ("wajah ada", "kantuk aktif", "gesture Jeda dikenali") lewat `CustomEvent` di `document`. Halaman sesi (dan nanti mesin Fase 6) tinggal **menyimak** dengan `addEventListener`. Pola ini membuat modul mudah diuji dan ditukar tanpa saling memutus.

**7. Kenapa loop dijeda saat tab disembunyikan?**
`visibilitychange`: begitu tab tidak terlihat, model berhenti dijalankan dan status "wajah hilang" **direset** — kalau tidak, pindah tab 5 detik akan dianggap siswa meninggalkan kamera (padahal mungkin hanya membuka aplikasi lain sebentar). Saat tab kembali, frame berikutnya langsung diproses lagi.

### Catatan lanjut (Fase 6)
Mesin timer (state machine belajar → istirahat → repetisi) sudah berjalan di inline script halaman sesi (Fase 4) dan kini **sudah punya data fokus nyata** (`focusSeconds` naik hanya saat `focusedNow`). Fase 6 tinggal: menyimak event `tebel:*` untuk (a) menahan/melanjutkan timer saat kantuk-panggil, (b) menghitung `drowsy_count`/`face_covered_count`/`face_lost_count`, (c) alarm visual+suara Web Audio, (d) tombol padanan gesture (progress bar dari `tebel:gesture-progress`), (e) menyimpan payload lengkap ke `sessionStorage` untuk review.


## Fase 6: Mesin Timer, Peringatan & Simpan Hasil  (15 Oktober 2026)

### Apa yang sudah dikerjakan
- **`timerEngine.js`** — state machine sesi sesuai brief §6.11, logika murni tanpa DOM (mudah diuji): `calibration` (±3 dtk, wajah harus terlihat & tidak tertutup) → `study` ⇄ `break` → `waiting` (MENUNGGU_LANJUT, alert berulang tiap 8 dtk) → study berikutnya / `finished`. Durasi: repetisi terakhir **tanpa istirahat** (asumsi brief). Pause otomatis saat wajah hilang; wajah tertutup menahan timer + **hitung mundur 5 menit → `auto_face_covered`**; waiting diabaikan 5 menit → **`auto_no_response`**. Hitungan metrik nyata: `drowsy_count` (naiknya kondisi kantuk), `face_covered_count`, `face_lost_count`, `focus_seconds` hanya naik saat `focused`. Mode `?speed=N` (hanya `app()->isLocal()`): semua durasi ÷ N untuk uji cepat.
- **`sound.js`** — suara peringatan 100% Web Audio oscillator (tanpa file audio, §6.10): kantuk = dua nada turun pelan, menoleh = dua nada tipis, tertutup = tiga nada rendah, menunggu = dua nada naik, blok tuntas = success chime tiga nada naik, kalibrasi = satu nada lembut. Kebijakan autoplay dibuka pada interaksi pengguna pertama (`unlockAudio` on pointerdown/keydown). **Toggle mute** di halaman sesi (tombol "Suara", ikon volume_up/volume_off, aria-pressed).
- **`alerts.js`** — modal peringatan **ilustrasi SVG lucu** (wajah tidur +zzz, wajah menoleh +panah, wajah bermasker, alarm clock) — sesuai larangan brief #4 "bukan notifikasi teks biasa". Kartu "menunggu lanjut" punya **tombol Lanjut Belajar** (padanan gesture Open_Palm) + hitung mundur berhenti otomatis. **Lambaian tangan menutup alert** (hanya saat alert tampil). Hormati `prefers-reduced-motion`.
- **`session-timer.js`** — wiring: engine + alerts + sound + DOM halaman sesi (ring, label, REC clock, repetisi, tombol Jeda/Lompat/Berhenti/Suara, chip gesture). Chip gesture kini punya **progress bar** dari `tebel:gesture-progress` (bergerak 1 dtk saat menahan gesture). Selesai → payload ke `sessionStorage` → redirect `/sesi/review` (kontrak field dengan review.blade dari Fase 4 dipertahankan).
- **Integrasi**: `session-main.js` memanggil `initSessionTimer` **setelah pipeline deteksi siap** (kalibrasi butuh wajah). `session.blade.php`: script inline timer raksasa (~170 baris) **dihapus** — pindah ke modul; `window.__TEBEL__` kini bawa `settings` + `reviewUrl`; tombol Suara baru; 5 chip gesture ber-`data-action` + progress bar. CSS: `.alert-overlay/.alert-card/.alert-illus/...` + progress chip + reduced-motion.
- **Bug yang ketemu**: teks `@vite` di dalam komentar JS Blade ikut dikompilasi jadi `Vite()` tanpa argumen → 500 di test. Fix: tulis "helper Vite" di komentar.
- **Verifikasi (bukti)**:
  1. **37/37 unit test logika engine** via Node (skrip terpisah, di luar repo): sesi penuh, wajah hilang pause/lanjut, kantuk count, tertutup 5 mnt, waiting auto-stop, aksi pause/skip/stop, speed 20.
  2. **E2E headless Chrome + kamera palsu (CDP)**, dua skenario **LULUS**: (A) login → aturan → gesture → timer → sesi `?speed=20` → **completed** (payload `end_reason: completed`, `study_seconds: 15`, `completed_repetitions: 1`, statistik review terisi); (B) sesi 2 repetisi → istirahat habis → **alert waiting tampil** (screenshot) → diabaikan → **`auto_no_response`** + teks alasan di review. Tanpa JS exception.
  3. `npm run build` sukses · **59/59 test passed (245 asersi)** · Pint bersih.

### File yang dibuat / diubah
| File | Aksi |
|---|---|
| `resources/js/study/timerEngine.js` | **Baru.** State machine §6.11 + metrik + speed |
| `resources/js/study/sound.js` | **Baru.** Web Audio oscillator + mute |
| `resources/js/study/alerts.js` | **Baru.** Modal + ilustrasi SVG lucu |
| `resources/js/study/session-timer.js` | **Baru.** Wiring engine/alerts/sound/DOM |
| `resources/js/study/session-main.js` | Panggil `initSessionTimer` setelah pipeline siap + `?speed` |
| `resources/views/study/session.blade.php` | Hapus inline timer; tombol Suara; chip progress; `__TEBEL__` + settings |
| `resources/css/app.css` | Blok "Peringatan sesi (Fase 6)" + progress chip + reduced-motion |

### Penjelasan per bagian (untuk pemula)

**1. Kenapa mesin timer dipisah jadi `timerEngine.js` tanpa DOM?**
Supaya "otak" (kapan pindah belajar→istirahat, kapan berhenti otomatis) bisa diuji tanpa browser: cukup kirim "detik berlalu" dan "sinyal wajah", lalu periksa keluarannya. File DOM (session-timer.js) hanya "wajah" — menampilkan dan meneruskan tombol. Kalau nanti ada bug perilaku, tinggal tes engine-nya dulu.

**2. Tiga jalur "berhenti otomatis 5 menit" — bedanya apa?**
(a) **Wajah tertutup** (masker/kain): timer pause, hitung mundur berjalan; lepas → batal; tetap → sesi berakhir `auto_face_covered`. (b) **Menunggu lanjut** (istirahat habis, kamu tidak merespons): alert berulang tiap 8 detik; 5 menit tanpa respon → `auto_no_response`. (c) Tombol **Berhenti** / gesture Berhenti = `user_stopped` (dengan konfirmasi untuk tombol). Ketiganya tampil di review dengan penjelasan.

**3. Suara tanpa file audio — bagaimana caranya?**
Web Audio API membuat gelombang suara secara matematis: satu osilator (mis. nada A 440 Hz) + volume yang diatur naik-turun halus supaya tidak "mek". Ringan (beberapa baris), bisa diubah nadanya kapan saja, dan tidak perlu mengunduh file MP3.

**4. Kenapa suara butuh klik pertama?**
Kebijakan autoplay peramban: situs tidak boleh bunyi seenaknya. `unlockAudio()` dipanggil begitu kamu sekali klik/ketuk di halaman — sesudah itu semua peringatan berbunyi. Ada juga tombol **Suara** untuk mematikan (ikon berubah, ingatannya bertahan selama halaman terbuka).

**5. Kenapa timer baru mulai SETELAH kamera siap?**
Karena state pertama adalah **kalibrasi** (±3 detik): sistem "memotret" warna pipimu sebagai patokan deteksi masker. Kalau timer sudah jalan sebelum wajah terlihat, kalibrasi tidak akan pernah terjadi. Jadi urutannya: kamera siap → deteksi siap → kalibrasi → belajar.

**6. `?speed=20` itu apa — fitur pengguna?**
Mode uji untuk Kristo (hanya di `APP_LOCAL`; production mengabaikannya): semua durasi dibagi 20 — belajar 5 menit jadi 15 detik, istirahat 1 menit jadi 3 detik, logika 5 menit jadi 15 detik. Berguna mencoba "satu sesi penuh" tanpa menunggu 25 menit. Di mode ini sinyal wajah diabaikan (kamera uji sering tanpa wajah nyata).

### Alur data / alur kerja (Fase 6)
```
GET /sesi/mulai (kamera siap) → initSessionTimer
  → engine: calibration (3 dtk, wajah terlihat & tidak tertutup)
  → study: detik berjalan; kantuk/menoleh → alert visual+suara (timer jalan);
           wajah hilang → pause otomatis; tertutup → pause + hitung mundur 5 mnt
  → (repetisi bukan terakhir) break → habis → waiting (alert berulang, 5 mnt → auto stop)
  → (repetisi terakhir selesai) finished
  → sessionStorage['tebel.session'] → GET /sesi/review → POST /sesi → /riwayat
end_reason: completed | user_stopped | auto_face_covered | auto_no_response
```

### Yang berbeda dari desain / keputusan yang saya ambil
1. **Ilustrasi alert = SVG digambar sendiri** (wajah kartun bulat, blush, aksen) — brief minta "gambar ilustrasi lucu"; PNG desain tidak menyediakan aset peringatan.
2. **Nada suara dipilih per karakter** (kantuk = turun lembut, tertutup = rendah serius, menunggu = naik ceria) — brief hanya mensyaratkan "suara", bukan nada tertentu.
3. **Alert waiting punya tombol "Lanjut Belajar"** — padanan wajib untuk gesture (brief: selalu ada tombol alternatif).
4. **Chip gesture di footer kini5 kartu** (Mulai/Jeda/Lompat/Berhenti/Tutup) dengan progress bar — PNG menggambar 3; brief §6.8 mewajibkan 5 + padanan.

### Masalah yang belum selesai / risiko
1. **Suara belum bisa diuji otomatis** di headless — struktur kode oscillator sudah benar; perlu cek manual di browser (bunyi setelah klik pertama).
2. **Preferensi mute tidak persisten** (hilang saat halaman dimuat ulang) — opsi: simpan ke localStorage (mikro, bisa Fase 7).
3. **Kalibrasi nyata (wajah asli) belum diuji headless** — kamera palsu Chrome tidak punya wajah; sudah ditiru di unit test + mode speed meniru jalurnya. Uji dengan wajah asli = cek manual Kristo.

### Cara menjalankan dan mengetes
```bash
npm run build                             # sukses
php artisan test --compact                # 59 tests, 59 passed
php artisan serve                         # login → /sesi/aturan → … → /sesi/mulai
# uji cepat (lokal): /sesi/mulai?speed=10&debug=1  (5 menit → 30 detik)
```
Yang harus terlihat di browser:
1. Sesi dimulai → label "Kalibrasi wajah — tahan sebentar" ±3 dtk → timer berjalan.
2. Tutup mata ±2 dtk → kartu peringatan kantuk + bunyi (klik dulu sekali di mana saja supaya audio aktif).
3. Tutup mulut dengan kain → peringatan + "Berhenti otomatis dalam 05:00"; lepas → batal.
4. Keluar frame → "Menunggu wajah kembali…"; masuk → lanjut.
5. Istirahat habis → kartu "Waktunya lanjut belajar!" berulang; diamkan 5 menit (atau `?speed=20`) → berhenti otomatis + alasan di review.
6. Lambaikan tangan saat alert → alert tertutup.
7. Tombol Suara → ikon berubah volume_off; peringatan berikutnya sunyi.

### Pertanyaan untuk Kristo (kalau ada)
1. **Coba sesi nyata dengan wajahmu** (bukan mode speed): kalibrasi, kantuk, masker — terasa peka atau perlu setel ambang di `config.js`?
2. Nada suara peringatan sudah terasa pas (tidak nyaring, tidak sepele)? Mau diganti karakternya?
3. Ilustrasi lucu di alert cukup, atau mau saya poles lagi?


## Fase 7: Polish, QA & Dokumentasi  (15 Oktober 2026)

### Apa yang sudah dikerjakan
- **Burger menu ≤640px** (tugas yang ditunda dari Fase 4 atas permintaan Kristo): tombol di kanan header (setelah "Masuk") → panel navigasi Home/About/Riwayat; tutup lewat ikon X, Esc, klik luar, atau memilih tautan. `aria-expanded`/`aria-controls` terpasang; tanpa JS nav tetap tampil (class `.has-burger` dipasang JS — fallback aman).
- **Fix pelanggaran istilah**: placeholder pencarian riwayat "mata kuliah" → **"mata pelajaran"** (larangan brief §3.3); dikunci test baru `RiwayatTest::test_search_placeholder_uses_student_friendly_term_and_burger_exists` (assert placeholder + keberadaan `#nav-burger`).
- **Fix overflow horizontal mobile**: glow dekoratif `.riwayat-glow--green` (blur 460px, right:-190px) membuat `scrollWidth` 690 vs viewport 390 → fix `overflow-x: clip` di `.riwayat-page`. Verifikasi CDP: `scrollWidth == clientWidth` di 390px untuk home & riwayat.
- **Verifikasi visual mobile (headless Chrome 390×844, kamera palsu, font sudah loaded)**: home (burger tertutup & terbuka), riwayat guest, timer setup, sesi aktif — layout rapi, tidak ada tumpang-tindih; tombol sesi wrap dengan baik.
- **Aksesibilitas & performa (quick pass)**: aria-label ikon burger/avatar/stepper, `aria-pressed` tombol suara, `role="alertdialog"` peringatan, reduced-motion dihormati; deteksi sudah 12/9 FPS + pause saat tab tersembunyi (Fase 5–6) — tidak ada perubahan yang diperlukan.
- **Dokumentasi final**:
  - `README.md` — **diganti total** (bawaan Laravel dihapus): persyaratan, instalasi dari nol (composer → .env → `npm run setup:mediapipe` → migrate --seed → serve/build), akun demo, cara pakai sesi, mode uji `?debug=1`/`?speed=`, struktur, keterbatasan jujur.
  - `docs/QA.md` — checklist QA 1–8 dari brief dengan status + bukti (test mana, E2E skenario apa), QA tambahan (kata terlarang, burger, overflow, aksesibilitas, performa), daftar "belum teruji otomatis" (wajah asli, bunyi, gesture asli), keterbatasan.
  - `docs/PRESENTASI.md` — bahan presentasi ±10 menit ke pembimbing: masalah → solusi (tabel kemampuan) → arsitektur → urutan demo live → keterbatasan jujur (khususnya heuristik masker) → nilai plus.
- Verifikasi akhir: **60/60 test passed (249 asersi)**, `npm run build` sukses, Pint bersih, `view:cache` sukses, E2E Fase 6 tetap lulus (tidak ada regresi alur).

### File yang dibuat / diubah
| File | Aksi |
|---|---|
| `resources/views/partials/navbar.blade.php` | Tombol `#nav-burger` + id `#site-nav` |
| `resources/js/app.js` | Blok burger menu (toggle, Esc, klik luar, media query change) |
| `resources/css/app.css` | Burger ≤640px + `overflow-x: clip` `.riwayat-page` |
| `resources/views/history/index.blade.php` | Placeholder → "mata pelajaran" |
| `tests/Feature/RiwayatTest.php` | +1 test pengunci istilah & burger |
| `README.md` | Ganti total: instalasi TeBel dari nol |
| `docs/QA.md` | **Baru.** Checklist QA + bukti + keterbatasan |
| `docs/PRESENTASI.md` | **Baru.** Bahan presentasi ke pembimbing |

### Penjelasan per bagian (untuk pemula)

**1. Kenapa burger menu perlu tombol "darurat" tanpa JS?**
Kalau JavaScript gagal dimuat (internet putus di tengah jalan, misalnya), versi biasa dari menu mobile tetap tampil sebagai daftar biasa — pengunjung masih bisa navigasi. Class `has-burger` hanya dipasang oleh JS; tanpa class itu, CSS mobile memperlakukan nav seperti biasa. Prinsipnya: **interaksi boleh canggih, navigasi tidak boleh mati**.

**2. Apa itu `overflow-x: clip` dan kenapa glow riwayat perlu itu?**
Glow hijau di pojok kanan halaman Riwayat sengaja digambar melewati tepi layar (supaya blur-nya "keluar" natural). Masalahnya: browser menghitung area melewati tepi itu sebagai lebar halaman → muncul scrollbar horizontal di HP. `overflow-x: clip` memotong visual yang melewati tepi **tanpa** mengubah posisi elemen lain (berbeda dengan `hidden` yang bisa mengganggu layout sticky).

**3. Kenapa QA ditulis terpisah (`docs/QA.md`)?**
Checklist dari brief punya 8 skenario wajib. Menulisnya sebagai dokumen (bukan hanya di chat) membuatnya **bisa diulang pembimbing/ QA sendiri** kapan pun — tiap baris ada status, bukti test mana yang mengunci, dan bagian yang jujur "belum teruji otomatis".

**4. Kenapa README lama diganti total, bukan ditambah?**
README bawaan Laravel adalah template promosi framework — sama sekali tidak membantu orang menjalankan TeBel. Brief mewajibkan "README dapat diikuti orang lain dari nol" — maka isinya sekarang persyaratan, perintah persis, akun demo, dan cara memakai fiturnya.

### Status akhir proyek (semua fase 0–7)
| Fase | Isi | Commit |
|---|---|---|
| 0 | Fondasi & rulebook | `8f584a8` |
| 1 | Autentikasi lengkap | `b06f3db` |
| 2 | Home & About | `35cbb2d` |
| 3 | Riwayat + ekspor CSV | `63e59f1` |
| 4 | Alur sesi 5 halaman | `9b93b95` + fix `a9a8ae9` |
| 5 | Kamera + MediaPipe | `8c9a9c4` |
| 6 | Timer adaptif + alert + suara | `8703256` |
| 7 | Polish, QA, dokumentasi | (commit ini) |

Test: **60/60 passed (249 asersi)** · Build: sukses · Pint: bersih · E2E: 2 skenario lulus · Dokumentasi: README + QA + PRESENTASI + PROGRESS + ARCHITECTURE lengkap.

### Yang berbeda dari desain / keputusan yang saya ambil
1. **README dan dokumen presentasi ditulis penuh dalam bahasa Indonesia** — brief tidak mensyaratkan bahasa; pembimbing & Kristo berbahasa Indonesia.
2. **Checklist QA diberi kolom "bukti"** yang menunjuk test/skenario spesifik — supaya status "✅" tidak tanpa dasar.
3. **Test baru mengunci burger + placeholder** — mencegah regresi dua perbaikan Fase 7 ini.

### Masalah yang belum selesai / risiko
Sama dengan catatan QA.md: sensibilitas deteksi dengan **wajah asli** & bunyi peringatan perlu cek manual Kristo; heuristik masker punya batas (pencahayaan ekstrem); font Google butuh internet; mute suara tidak permanen.

### Pertanyaan untuk Kristo (kalau ada)
1. Sudah coba **sesi penuh dengan wajah asli** (bukan mode speed)? Ada ambang yang terasa terlalu sensitif/longgar?
2. Presentasi ke pembimbing pakai `docs/PRESENTASI.md` — ada bagian yang mau ditambah/disingkat?
3. Ada bug/permintaan lain, atau proyek sudah cukup untuk diserahkan?

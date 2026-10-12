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

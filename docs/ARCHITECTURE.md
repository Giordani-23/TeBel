# Arsitektur TeBel (Teman Belajar)

> Dokumen hasil **Fase 0** (audit & rencana). Sumber: `tebel-opencode-prompt.md` + audit langsung kondisi project per 12 Oktober 2026.
> Baca bersama `tebel-opencode-prompt.md` — kalau ada bentrok, dokumen prompt menang, kecuali untuk keputusan Kristo di §1.6.

---

## 1. Tech stack & versi terpasang

| Lapisan | Pilihan | Versi terpasang |
|---|---|---|
| Bahasa | PHP | 8.4.0 |
| Framework | Laravel | 13.34.0 |
| Database | MySQL (Laragon) | 8.4.3 — DB `tebel`, user `root`, tanpa password |
| Template | Blade | bawaan Laravel |
| Bundler | Vite + laravel-vite-plugin | Vite 8, plugin 3.1 |
| CSS | **Tailwind CSS 4** + CSS variables (token di `:root`) | ^4.0.0 |
| JS | Vanilla ES modules | — |
| Deteksi | `@mediapipe/tasks-vision` | belum dipasang (Fase 5) |
| Font | Plus Jakarta Sans + Material Symbols Outlined (Google Fonts) | via `<link>` di layout |
| Test | PHPUnit | 12.5.38 |
| Code style | Laravel Pint | 1.32.1 |
| AI agent | Laravel Boost | 2.10.3 (Fase 0) |
| Locale/zona waktu | `APP_LOCALE=id`, `APP_TIMEZONE=Asia/Jakarta` | zona waktu **belum diisi** (Fase 1) |

---

## 2. Struktur folder target vs kondisi saat ini

```
app/
  Http/
    Controllers/     ❌ belum ada (AuthController, StudySessionController, HistoryController, PageController)
    Requests/        ❌ belum ada (LoginRequest, RegisterRequest, TimerSettingsRequest, StoreStudySessionRequest)
  Models/            ⚠️ User ✅ / StudySession ❌
  Policies/          ❌ belum ada (StudySessionPolicy)
  Services/          ❌ belum ada (FocusInsight — Fase 3)
config/tebel.php     ❌ belum ada (Fase 1)
database/
  migrations/        ⚠️ bawaan saja; study_sessions ❌ (Fase 3)
  factories/         ⚠️ UserFactory saja; StudySessionFactory ❌
  seeders/           ⚠️ DatabaseSeeder saja; DemoSeeder ❌
resources/
  css/app.css        ⚠️ ADA (token sebagian 119 baris) — perlu dilengkapi + integrasi Tailwind
  js/app.js          ⚠️ ADA (belum ada isi study/)
  js/study/          ❌ semua modul deteksi (Fase 5–6)
  views/             ✅ 15 file skeleton (layout, partials, auth, history, study)
public/images/       ❌ belum ada (logo, hud-placeholder, alerts/)
public/models/       ❌ belum ada (unduhan MediaPipe — Fase 5)
public/mediapipe/    ❌ belum ada (wasm disalin dari node_modules — Fase 5)
design/              ✅ 16 PNG + Logo.png (rata di design/, tanpa subfolder, tanpa ekspor CSS)
docs/                ✅ berisi file ini (+ PROGRESS.md)
scripts/             ❌ belum ada (setup-mediapipe.mjs — Fase 5)
```

---

## 3. Tabel route (rencana §4.2 + status)

| URL | Nama route | Method | Akses | Status |
|---|---|---|---|---|
| `/` | `home` | GET | publik | ⚠️ `Route::view` ada, view skeleton |
| `/about` | `about` | GET | publik | ⚠️ `Route::view` ada, view skeleton |
| `/riwayat` | `riwayat` | GET | publik (guest = kosong) | ❌ masih closure placeholder |
| `/masuk` | `login` | GET | guest saja | ❌ masih closure placeholder |
| `/masuk` | `login.store` | POST | guest saja (throttle) | ❌ belum |
| `/daftar` | `register` | GET | guest saja | ❌ belum |
| `/daftar` | `register.store` | POST | guest saja | ❌ belum |
| `/keluar` | `logout` | POST | login | ❌ belum |
| `/sesi/aturan` | `sesi.aturan` | GET | login | ❌ belum (view skeleton ada) |
| `/sesi/gesture` | `sesi.gesture` | GET | login | ❌ belum (view skeleton ada) |
| `/sesi/timer` | `sesi.timer` | GET | login | ❌ belum (view skeleton ada) |
| `/sesi/timer` | `sesi.timer.store` | POST | login | ❌ belum |
| `/sesi/mulai` | `sesi.mulai` | GET | login + wajib ada pengaturan timer | ❌ belum — **hati-hati: route placeholder `/sesi` yang ada sekarang bentrok** |
| `/sesi/review` | `sesi.review` | GET | login | ❌ belum (view skeleton ada) |
| `/sesi` | `sesi.store` | POST | login | ❌ belum |
| `/riwayat/{studySession}` | `riwayat.show` | GET | login + milik sendiri (Policy) | ❌ belum |

**Aturan route:** semua `/sesi/*` dibungkus middleware `auth`; route bernama `login` wajib ada agar redirect otomatis jalan; user login tidak boleh buka `/masuk` & `/daftar`; setelah login `redirect()->intended(route('home'))`.

---

## 4. Skema database

### 4.1 `users` (bawaan Laravel — tidak diubah)
Kolom yang dipakai: `name`, `email` (unique), `password` (hashed cast). Kolom lain dibiarkan agar framework tidak rusak.

### 4.2 `study_sessions` (dibuat Fase 3)

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint PK | |
| `user_id` | FK → users, cascade delete, index | selalu dari `auth()->id()` |
| `subject` | string(100) | mapel, wajib |
| `notes` | text nullable | deskripsi materi, maks 2000 |
| `planned_study_minutes` | unsignedSmallInteger | dari Setting Timer |
| `planned_break_minutes` | unsignedSmallInteger | |
| `planned_repetitions` | unsignedTinyInteger | |
| `completed_repetitions` | unsignedTinyInteger | ≤ planned |
| `study_seconds` | unsignedInteger | detik belajar aktual |
| `focus_seconds` | unsignedInteger | ≤ `study_seconds` |
| `focus_percent` | unsignedTinyInteger | **dihitung ulang di server** |
| `drowsy_count` | unsignedSmallInteger default 0 | |
| `face_covered_count` | unsignedSmallInteger default 0 | |
| `face_lost_count` | unsignedSmallInteger default 0 | |
| `end_reason` | string(30) | `completed` / `user_stopped` / `auto_no_response` / `auto_face_covered` |
| `started_at`, `ended_at` | timestamp | |
| `created_at`, `updated_at` | timestamps | |

Index gabungan `(user_id, started_at)`. Relasi: `StudySession belongsTo User`, `User hasMany StudySession`. Otorisasi via `StudySessionPolicy`.

---

## 5. Alur sesi (state machine — §6.11)

```
Home → [Mulai Sesi Belajar] → (guest: login dulu, lalu intended) → /sesi/aturan (izin kamera)
     → /sesi/gesture → /sesi/timer → /sesi/mulai
         ├─ KALIBRASI (± 3 dtk, wajah terlihat & terbuka)
         ├─ BELAJAR (hitung mundur) ⇄ JEDA (manual) / WAJAH_HILANG (otomatis)
         │     ├─ wajah tertutup → alert + hitung mundur 5 mnt → tetap tertutup → BERHENTI_OTOMATIS
         │     └─ kantuk / menoleh → alert visual + suara (timer jalan terus)
         ├─ ISTIRAHAT (hitung mundur; ANALISIS FOKUS MATI; webcam tetap tampil)
         ├─ MENUNGGU_LANJUT (alert "lanjut belajar") → 5 mnt tanpa respons → BERHENTI_OTOMATIS
         └─ repetisi terakhir selesai (tanpa istirahat sesudahnya) → SELESAI
     → /sesi/review → POST /sesi → Home
```

Definisi repetisi = satu blok belajar + satu blok istirahat, **kecuali repetisi terakhir** (berakhir tepat setelah blok belajar).

---

## 6. Status aset visual

### ✅ Tersedia (16 file di `design/`)
`Home Page Guest`, `Home Page User`, `About Page Guest`, `About Page User`, `Login Page`, `Registration page`, `Riwayat Belajar Guest`, `Riwayat Belajar User (Fix)`, `Requirement`, `Arahan Hand Gesture`, `Setting Timer`, `Sesi Belajar Aktif`, `Sesi Istirahat Aktif`, `Review Materi`, `Footer`, `Logo`.

### ❌ Belum ada / kebutuhan aset

| Aset | Status | Rencana |
|---|---|---|
| Foto "Webcam HUD Preview" (Home) | belum ada | **placeholder berlabel** (keputusan #6), foto asli menyusul |
| Ilustrasi alert SVG (5 jenis) | belum ada | **dibuat sendiri** oleh agent (maskot orisinal, `public/images/alerts/`) |
| Frame PNG `Header` | tidak ada | opsional — §5.5 sudah menjelaskan header detail |
| Ekspor CSS Figma (`design/css/`) | tidak dikerjakan | keputusan #5 — cukup PNG |
| Foto ilustrasi istirahat | tidak diperlukan | keputusan #2 — webcam tetap tampil |
| `hero.jpg` terpisah | tidak diperlukan | hero = kartu teks bergradasi (bukan gambar) |

---

## 7. Keputusan & asumsi

**Keputusan Kristo:** 10 butir sudah tercatat di `tebel-opencode-prompt.md` **§1.6** (Tailwind, istirahat webcam, timer 25/5/4, tanpa lupa-password, tanpa ekspor CSS, placeholder foto HUD, commit dibolehkan, design/ flat, MySQL manual, MediaPipe dibimbing dari nol).

**Asumsi yang masih berlaku sampai bertentangan dengan PNG:**
1. Teks bertanda **[ASUMSI]** di dokumen prompt (label tombol, teks alert, default stepper) dicocokkan dengan PNG saat fase terkait dikerjakan — **PNG menang**.
2. Kategori focus badge: ≥ 85 "Fokus Tinggi" (hijau), 70–84 "Fokus Baik" (teal), < 70 "Fokus Seimbang" (biru).
3. Angka jarak/warna diambil dari PNG + token §5.3 (tanpa ekspor CSS) → bisa ada selisih halus, dicatat saat verifikasi visual.
4. "Tanpa istirahat setelah repetisi terakhir" diterapkan, kecuali PNG menunjukkan lain.

---

## 8. Kondisi project awal (hasil audit)

**✅ Sudah ada & dipakai ulang:** `.env` (mysql/`tebel`/`APP_LOCALE=id`/APP_KEY), skeleton 15 view, `app.css` berisi token sebagian, Google Fonts di layout, 1 commit git (`initial laravel setup`).

**⚠️ Perlu dibereskan di Fase 1:**
- `vite.config.js` masih memuat font **"Instrument Sans"** (bunny) — bentrok dengan Plus Jakarta Sans → hapus.
- Token `app.css` belum lengkap vs §5.3 (kurang `--camera-bg`, `--radius-pill`, `--header-h`, `--line`, `--warning`, dll).
- `APP_TIMEZONE=Asia/Jakarta` belum ada; `.env.example` masih default (sqlite/en).
- Route `/sesi` placeholder bentrok dengan rencana `/sesi/*` → ganti jadi `/sesi/mulai`.
- Test masih bawaan (`ExampleTest`).

**🔴 Belum siap (diluar kendali agent):** MySQL service mati — Kristo menyalakan manual (keputusan #9).

**📌 Tailwind:** sudah terpasang sejak awal di `package.json` + `vite.config.js` (bawaan skeleton) → kini **sesuai** keputusan #1, tinggal dipakai + token dipetakan.

---

## 9. Pertanyaan Bagian 10 — semua sudah terjawab

| # | Pertanyaan | Jawaban Kristo |
|---|---|---|
| 1 | `design/css/` & `design/png/` terisi? | PNG ✅ (16 file, rata di `design/`); ekspor CSS **tidak jadi** |
| 2 | Aset logo/hero/istirahat? | Logo ✅; hero terpisah tidak perlu; foto istirahat tidak perlu (istirahat = webcam) |
| 3 | Default timer 25/5/4 + tanpa istirahat repetisi terakhir? | ✅ default segitu, **user boleh ubah sesuka hati** |
| 4 | Tombol "Lupa password?"? | ❌ tidak dibuat untuk saat ini |

---

## 10. Rencana fase

| Fase | Isi | Status |
|---|---|---|
| **0** | Audit, edit dokumen (Tailwind + deviasi), pasang Boost, dokumen ini | 🔄 berjalan |
| **1** | `.env`/`config/tebel.php`, token CSS, layout/header/footer, Login+Daftar, test auth | ⬜ |
| **2** | Home & About sesuai PNG (placeholder foto HUD) | ⬜ |
| **3** | Migrasi `study_sessions`, model, seeder, Policy, halaman Riwayat + FocusInsight | ⬜ |
| **4** | UI statis alur sesi (rules/gesture/timer/session/review) + izin kamera | ⬜ |
| **5** | Mesin kamera & deteksi MediaPipe (butuh internet untuk unduh model) | ⬜ |
| **6** | Timer engine, alerts + suara, penyimpanan hasil | ⬜ |
| **7** | Polish visual, QA, README + docs/QA.md | ⬜ |

Setiap fase **berhenti di checkpoint** — lanjut hanya setelah Kristo mengetik "lanjut".

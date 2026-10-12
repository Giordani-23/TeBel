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

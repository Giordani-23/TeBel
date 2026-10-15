# Bahan Presentasi Singkat — TeBel (untuk Pembimbing Magang)

**Judul:** TeBel — Teman Belajar: Website deteksi fokus belajar via webcam (Laravel + MediaPipe, privasi lokal).
**Durasi presentasi:** ±10 menit. **Penyaji:** Kristo — SMK, magang RPL.

---

## 1. Masalah (1 menit)

Siswa belajar daring sering: (a) terdistraksi tanpa sadar, (b) memaksakan diri saat sudah mengantuk, (c) tidak punya ritme istirahat teratur. Alat "pomodoro" biasa hanya timer — **tidak tahu apakah penggunanya benar-benar fokus**.

## 2. Solusi (2 menit)

TeBel adalah website yang lewat **webcam** membaca kondisi wajah secara **lokal di browser** (MediaPipe WebAssembly — tidak ada gambar/video yang dikirim ke mana pun), lalu:

| Kemampuan | Cara kerja (sederhana) |
|---|---|
| Deteksi **kantuk** | Skor "mata terpejam" dari 478 titik wajah; terpejam ≥1.5 dtk → peringatan visual + suara |
| Deteksi **menoleh** | Rotasi kepala dari matriks 4×4; ≥25° selama 3 dtk → peringatan |
| Deteksi **wajah keluar frame** | Timer **pause otomatis** — tidak curang, tidak juga menghukum |
| Deteksi **wajah tertutup** (masker/kain) | Kalibrasi warna pipi 3 dtk awal; pergeseran warna area mulut stabil 3 dtk → timer ditahan + hitung mundur 5 menit |
| **Gesture tangan** sebagai remote | Telapak=mulai, kepalan=jeda, telunjuk=berhenti, V=lompat, lambaian=**tutup peringatan** — selalu ada tombol padanan |
| **Ritme belajar-istirahat** | Belajar → istirahat → ulang; repetisi terakhir tanpa istirahat; sesi berakhir → review refleksi → Riwayat dengan skor fokus |

Kata kunci privasi yang saya sampaikan: **"komputasi visi berjalan di perangkat kamu; yang tersimpan di server hanya angka durasi & hitungan, bukan gambar."**

## 3. Arsitektur teknis (2 menit, boleh dilewati)

- **Backend:** Laravel 13 (PHP 8.4) + MySQL — autentikasi, penyimpanan riwayat, ekspor CSV.
- **Frontend:** Blade + Tailwind 4 + JavaScript vanilla (tanpa framework SPA).
- **Deteksi:** `@mediapipe/tasks-vision` — FaceLandmarker (blendshape + matriks transformasi) & GestureRecognizer; WASM + model di-host **lokal** (`public/`) supaya demo tanpa internet untuk deteksi.
- **Suara:** Web Audio API oscillator — tanpa file MP3.
- **Mesin sesi:** state machine murni JS (kalibrasi → belajar ⇄ istirahat → menunggu lanjut → review) — dipisah dari DOM supaya mudah diuji (37 pengujian unit).
- **Kualitas:** 60 test PHPUnit, E2E headless Chrome 2 skenario, Pint (code style), build Vite.

## 4. Demo live (3–4 menit, urutan aman)

1. Home → **Mulai Sesi Belajar** → login (akun demo) → **Aturan** → izinkan kamera (tekan izin di bilah alamat).
2. **Arahan gesture** → **Atur timer**: kecilkan ke 5 mnt / 1 mnt / 2 repetisi (atau buka `/sesi/mulai?speed=10&debug=1` untuk demo 5 menit jadi 30 detik + overlay metrik).
3. Tunjukkan: **kalibrasi 3 dtk** → timer jalan → tutup mata sebentar (peringatan kantuk + bunyi) → tutup mulut dengan masker/kain (timer berhenti + hitung mundur; lepas → jalan lagi) → tinggalkan frame (pause) → kembali (lanjut).
4. Istirahat habis → kartu **"Waktunya lanjut belajar!"** muncul; **lambaikan tangan** untuk menutup.
5. Selesai sesi → **Review** isi mata pelajaran + catatan → **Riwayat Belajar** (skor fokus, filter, ekspor CSV).

## 5. Keterbatasan (jujur — tanyakan, ini nilai plus) (1 menit)

1. **Masker bukan deteksi AI klasifikasi** — memakai heuristik sederhana (pergeseran warna area mulut setelah kalibrasi). Bisa salah pada pencahayaan ekstrem/kain sewarna kulit. Solusi lanjutan: model klasifikasi masker khusus.
2. **Butuh izin & kondisi wajah masuk akal** — cahaya cukup, wajah tidak tertutup rambut/penutup mata.
3. **Suara & ikon** memuat dari Google Fonts (butuh internet); deteksi & model 100% lokal.
4. Belum ada mode multi-pengguna/kelas — single user per akun.

## 6. Nilai lebih yang bisa ditekankan

- **Privasi di depan:** pemrosesan visi 100% di browser — relevan dengan isu privasi data siswa.
- **Tombol padanan selalu ada** untuk setiap gesture — aksesibilitas & kegagalan sensor.
- **Diuji serius:** unit test mesin state, E2E headless, test Laravel — bukan sekadar demo.
- **Kode rapi & terdokumentasi:** `docs/PROGRESS.md` berisi jurnal tiap fase + penjelasan konsep untuk pemula.

## 7. Slide (opsional, 4 kolom)

1. **Masalah** → distraksi & tidak ada ritme belajar.
2. **TeBel** → webcam + AI lokal → peringatan adaptif + riwayat fokus.
3. **Privasi** → "yang keluar dari laptopmu hanya angka."
4. **Keterbatasan & rencana** → heuristik masker → model klasifikasi; multikelas → guru dashboard.

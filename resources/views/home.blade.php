@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="container">
    {{-- Kartu hero bergradasi, teks rata tengah (PNG: Home Page Guest / User) --}}
    <section class="hero-home">
        <h1 class="hero-title">Belajar fokus, tanpa <em>drama distraksi.</em></h1>
        <p class="hero-sub">
            TeBel mendeteksi fokus belajarmu via webcam secara cerdas dan mengatur
            ritme istirahat otomatis langsung di browsermu — tanpa distraksi, tanpa kompromi privasi.
        </p>
        <div class="hero-actions">
            <a href="{{ route('sesi.aturan') }}" class="btn btn-primary">
                Mulai Sesi Belajar
                <span class="material-symbols-outlined">arrow_forward</span>
            </a>
            @auth
                {{-- PNG versi User punya tombol kedua; tamu hanya melihat satu tombol --}}
                <a href="{{ route('about') }}" class="btn btn-white">
                    <span class="material-symbols-outlined">info</span>
                    Pelajari Cara Kerja
                </a>
            @endauth
        </div>
    </section>

    {{-- Tiga pilar inti --}}
    <section class="home-section">
        <p class="eyebrow">Pilar Inti TeBel</p>
        <h2 class="section-title">Teknologi tenang untuk atensi penuh</h2>

        <div class="feature-grid">
            <article class="feature-card">
                <div class="icon-tile"><span class="material-symbols-outlined">videocam</span></div>
                <h3>Deteksi Fokus</h3>
                <p>Pantau atensi dan pola kedipan mata secara cerdas untuk mencegah kantuk dan distraksi saat belajar.</p>
                <div class="feature-stat">
                    <div class="feature-stat-row">
                        <span>Akurasi Tatapan <span class="feature-note">Ilustrasi</span></span>
                        <strong>98.4%</strong>
                    </div>
                    <div class="progress-track"><div class="progress-fill" style="width: 98.4%;"></div></div>
                </div>
            </article>

            <article class="feature-card">
                <div class="icon-tile"><span class="material-symbols-outlined">front_hand</span></div>
                <h3>Gesture Tangan</h3>
                <p>Kendalikan timer, jeda, dan lanjutkan sesi hanya dengan lambaian atau kepalan tangan di depan kamera.</p>
                <div class="feature-pill">
                    <span class="material-symbols-outlined">front_hand</span>
                    Lambaikan tangan untuk jeda timer instan
                </div>
            </article>

            <article class="feature-card">
                <div class="icon-tile"><span class="material-symbols-outlined">monitoring</span></div>
                <h3>Riwayat Belajar</h3>
                <p>Evaluasi produktivitas harianmu lengkap dengan grafik skor fokus dan pencatatan materi otomatis.</p>
                <div class="feature-pill feature-pill-split">
                    <span class="feature-pill-main">
                        <span class="material-symbols-outlined">trending_up</span>
                        +38% Durasi Fokus
                    </span>
                    <span class="feature-pill-side">Ilustrasi &bull; 7 hari terakhir</span>
                </div>
            </article>
        </div>
    </section>

    {{-- Showcase: kartu HUD (placeholder) + kartu privasi & sains --}}
    <section class="showcase-grid">
        <article class="hud-card">
            <div class="hud-head">
                <span class="hud-title"><span class="live-dot"></span>Webcam Stream HUD Preview</span>
                <span class="live-badge">Live Inference</span>
            </div>
            {{-- Keputusan Kristo #6: foto asli menyusul, sementara placeholder berlabel --}}
            <div class="hud-media">
                <span class="material-symbols-outlined">videocam</span>
                <p>Pratinjau webcam HUD akan tampil di sini. Foto placeholder — aset foto asli menyusul.</p>
            </div>
        </article>

        <div class="showcase-side">
            <article class="priv-card">
                <p class="eyebrow">Studi Tenang</p>
                <h3>Privasi Terjaga Tanpa Video Cloud</h3>
                <p>Semua kalkulasi visual diproses langsung di perambanmu. Tidak ada gambar atau rekaman yang diunggah ke server mana pun.</p>
            </article>

            <article class="science-card">
                <div class="icon-tile"><span class="material-symbols-outlined">psychology</span></div>
                <div>
                    <h4>Istirahat Cerdas Berbasis Sains</h4>
                    <p>Saat deteksi mata menunjukkan indikasi kelelahan mikro, TeBel menyarankan peregangan singkat 2 menit.</p>
                </div>
            </article>
        </div>
    </section>

    {{-- Kartu ajakan penutup; label tombol berbeda antara tamu dan pengguna login --}}
    <section>
        <div class="cta-card">
            <h2>Siap mengubah ritme belajarmu hari ini?</h2>
            <p>Mulai sesi fokus pertamamu hanya dalam hitungan detik. Cukup izinkan kamera dan biarkan TeBel mengawal produktivitasmu.</p>
            <a href="{{ route('sesi.aturan') }}" class="btn btn-primary btn-lg">
                @auth Buka Sesi Belajar @else Buka Ruang Fokus @endauth
                <span class="material-symbols-outlined">play_circle</span>
            </a>
        </div>
    </section>
</div>
@endsection

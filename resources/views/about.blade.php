@extends('layouts.app')

@section('title', 'Tentang')

@section('content')
<div class="container">
    <div class="about-hero">
        <h1 class="about-title">Tentang <span>TeBel</span></h1>
        <div class="about-underline"></div>
    </div>

    {{-- Paragraf utama dengan huruf awal besar (drop cap) --}}
    <p class="about-lead">
        <span class="drop-cap">T</span>eBel (Teman Belajar) dirancang untuk membantu pelajar dan mahasiswa membangun
        konsistensi belajar mandiri yang mendalam. Dengan memanfaatkan teknologi pendeteksi fokus berbasis webcam
        dan ritme belajar-istirahat adaptif yang dapat dikendalikan melalui tombol maupun gestur tangan tanpa
        menyentuh keyboard, TeBel menjaga alur berpikirmu tetap utuh.
    </p>

    <article class="privacy-banner">
        <div class="icon-tile icon-tile-lg"><span class="material-symbols-outlined">verified_user</span></div>
        <div>
            <h3>Jaminan Privasi &amp; Pemrosesan Lokal</h3>
            <p>
                Privasi Anda adalah prioritas utama. Seluruh pemrosesan citra kamera, pelacakan ekspresi wajah,
                dan pengenalan gestur tangan diproses 100% secara lokal langsung di browser pengguna
                (on-device processing). Data video tidak pernah direkam, disimpan, atau dikirimkan ke server mana pun.
            </p>
        </div>
    </article>

    <div class="value-grid">
        <article class="value-card">
            <div class="icon-tile"><span class="material-symbols-outlined">lock</span></div>
            <h3>Lokal &amp; Privat</h3>
            <p>Zero upload data. Semua analisis komputasi visual tereksekusi di perangkat Anda.</p>
        </article>

        <article class="value-card">
            <div class="icon-tile"><span class="material-symbols-outlined">eco</span></div>
            <h3>Bebas Distraksi</h3>
            <p>Lingkungan belajar tenang dan minimalis yang meredam overstimulasi digital.</p>
        </article>

        <article class="value-card">
            <div class="icon-tile"><span class="material-symbols-outlined">front_hand</span></div>
            <h3>Kendali Gestur</h3>
            <p>Jeda, mulai, atau atur siklus fokus-istirahat tanpa merusak postur membaca.</p>
        </article>
    </div>

    <div class="about-cta">
        <div>
            <h3>Siap Memulai Sesi Belajar?</h3>
            <p>Bangun rutinitas fokus yang sehat, terarah, dan terlindungi mulai detik ini.</p>
        </div>
        <a href="{{ route('sesi.aturan') }}" class="btn btn-primary">
            Konfigurasi Sesi
            <span class="material-symbols-outlined">arrow_forward</span>
        </a>
    </div>
</div>
@endsection

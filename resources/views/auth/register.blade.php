@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<div class="auth-page">
    {{-- Glow dekoratif (Bagian 5.5) — di belakang konten, tidak bisa diklik --}}
    <div class="glow glow-teal" style="top: -140px; left: -160px;"></div>
    <div class="glow glow-green" style="bottom: -120px; right: -140px;"></div>

    <div class="auth-wrap">
        <div class="auth-card">
            <div class="auth-logo-tile">
                <img src="{{ asset('images/logo.png') }}" alt="">
            </div>
            <p class="wordmark">TeBel</p>

            {{-- Tab Masuk | Daftar: tab aktif mengikuti halaman yang sedang dibuka --}}
            <div class="auth-tabs">
                <a href="{{ route('login') }}" class="auth-tab">Masuk</a>
                <a href="{{ route('register') }}" class="auth-tab is-active" aria-current="page">Daftar</a>
            </div>

            <p class="auth-subtext">Buat akun untuk menyimpan sesi fokus dan riwayat belajarmu.</p>

            <form method="POST" action="{{ route('register.store') }}" novalidate>
                @csrf

                <div class="field">
                    <label class="field-label" for="name">Nama Lengkap</label>
                    <div class="input-wrap">
                        <span class="material-symbols-outlined input-icon">person</span>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                               placeholder="Nama lengkapmu" autocomplete="name" maxlength="100"
                               class="input has-icon @error('name') is-invalid @enderror" required autofocus>
                    </div>
                    @error('name') <p class="field-error" role="alert">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label class="field-label" for="nickname">Nama Panggilan</label>
                    <div class="input-wrap">
                        <span class="material-symbols-outlined input-icon">person</span>
                        <input type="text" id="nickname" name="nickname" value="{{ old('nickname') }}"
                               placeholder="Nama panggilanmu" autocomplete="nickname" maxlength="50"
                               class="input has-icon @error('nickname') is-invalid @enderror">
                    </div>
                    @error('nickname') <p class="field-error" role="alert">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label class="field-label" for="email">Alamat Email</label>
                    <div class="input-wrap">
                        <span class="material-symbols-outlined input-icon">mail</span>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               placeholder="nama@email.com" autocomplete="email" maxlength="255"
                               class="input has-icon @error('email') is-invalid @enderror" required>
                    </div>
                    @error('email') <p class="field-error" role="alert">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label class="field-label" for="password">Kata Sandi</label>
                    <div class="input-wrap">
                        <span class="material-symbols-outlined input-icon">lock</span>
                        <input type="password" id="password" name="password"
                               placeholder="Minimal 8 karakter" autocomplete="new-password"
                               class="input has-icon has-toggle @error('password') is-invalid @enderror" required>
                        <button type="button" class="pw-toggle" data-pw-toggle
                                aria-label="Tampilkan kata sandi">
                            <span class="material-symbols-outlined">visibility</span>
                        </button>
                    </div>
                    @error('password') <p class="field-error" role="alert">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label class="field-label" for="password_confirmation">Konfirmasi Kata Sandi</label>
                    <div class="input-wrap">
                        <span class="material-symbols-outlined input-icon">lock</span>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               placeholder="Ulangi kata sandi" autocomplete="new-password"
                               class="input has-icon has-toggle" required>
                        <button type="button" class="pw-toggle" data-pw-toggle
                                aria-label="Tampilkan kata sandi">
                            <span class="material-symbols-outlined">visibility</span>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-dark btn-block" style="margin-top: 24px; padding: 14px 18px;">
                    Daftar ke TeBel
                    <span class="material-symbols-outlined">arrow_forward</span>
                </button>
            </form>

            <p class="auth-alt">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </div>

        <div class="trust-badges">
            <span><span class="material-symbols-outlined">encrypted</span> Enkripsi Privasi TLS</span>
            <span class="trust-dot">&bull;</span>
            <span><span class="material-symbols-outlined">videocam_off</span> Kamera Tanpa Rekaman</span>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Riwayat Belajar')

@section('content')
<div class="container riwayat-page">
    {{-- Glow latar lembut di area kepala halaman (sesuai mockup PNG) --}}
    <div class="riwayat-glow riwayat-glow--teal" aria-hidden="true"></div>
    <div class="riwayat-glow riwayat-glow--green" aria-hidden="true"></div>


    {{-- Judul halaman + kartu metrik ringkas (beda teks tamu vs user) --}}
    <div class="page-head">
        <div class="page-head-text">
            @auth
                <span class="eyebrow-pill">
                    <span class="material-symbols-outlined">database</span>
                    Arsip Aktivitas Kognitif
                </span>
                <h1>Riwayat Belajar</h1>
                <p>Catatan performa dan konsistensi sesi belajarmu.</p>
            @else
                <h1>Riwayat Belajar</h1>
                <p>
                    Daftar sesi belajar mandiri dan rekaman performa fokus yang tercatat secara lokal.<br>
                    Analisis stabilitas atensi berbasis sensor kamera tanpa pengiriman data ke server.
                </p>
            @endauth
        </div>

        <div class="metric-widget">
            <div class="icon-tile"><span class="material-symbols-outlined">donut_small</span></div>
            <div class="metric-text">
                <p class="metric-value">
                    @auth {{ $metrics['total_this_month'] }} @else 0 @endauth
                    <span>Sesi</span>
                </p>
                <p class="metric-sub">
                    @auth Tercatat Bulan Ini @else Belum ada riwayat @endauth
                </p>
            </div>
            @auth
                <span class="metric-pill metric-pill--green">
                    +{{ $metrics['average_this_month'] ?? 0 }}% rata-rata
                </span>
            @else
                <span class="metric-pill metric-pill--blue">Mode tamu aktif</span>
            @endauth
        </div>
    </div>

    @guest
        {{-- Banner status tamu --}}
        <div class="guest-banner">
            <span class="avatar avatar-lg">G</span>
            <div class="banner-text">
                <h3>Profil Tamu</h3>
                <p>Anda belum masuk ke akun. Data fokus dan riwayat belajar hanya tersedia setelah login.</p>
            </div>
            <div class="banner-status">
                <span>Status Saat Ini</span>
                <strong>Belum Aktif</strong>
            </div>
            <div class="banner-bars" aria-hidden="true">
                <span></span><span></span><span></span><span></span><span></span>
            </div>
        </div>
    @endguest

    {{-- Toolbar pencarian & filter (tampil juga untuk tamu, dalam keadaan nonaktif) --}}
    <form class="toolbar" method="GET" action="{{ route('riwayat') }}">
        <div class="toolbar-search">
            <span class="material-symbols-outlined">search</span>
            <input type="search" name="q" value="{{ $filters['q'] }}"
                   placeholder="Cari topik materi atau mata pelajaran..."
                   aria-label="Cari topik materi atau mata pelajaran" @guest disabled @endguest>
        </div>

        <div class="toolbar-actions">
            <div class="toolbar-select">
                <span class="material-symbols-outlined">tune</span>
                <select name="mapel" aria-label="Filter mata pelajaran" onchange="this.form.submit()" @guest disabled @endguest>
                    <option value="">Semua Subjek</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject }}" @selected($filters['mapel'] === $subject)>{{ $subject }}</option>
                    @endforeach
                </select>
            </div>

            <div class="toolbar-select">
                <span class="material-symbols-outlined">calendar_today</span>
                <select name="rentang" aria-label="Filter rentang waktu" onchange="this.form.submit()" @guest disabled @endguest>
                    <option value="" @selected($filters['rentang'] === '')>Semua Waktu</option>
                    <option value="7" @selected($filters['rentang'] === '7')">7 Hari Terakhir</option>
                    <option value="30" @selected($filters['rentang'] === '30')">30 Hari Terakhir</option>
                </select>
            </div>

            @auth
                <a href="{{ route('riwayat.export') }}" class="toolbar-btn">
                    <span class="material-symbols-outlined">download</span>
                    Ekspor Log
                </a>
            @else
                <span class="toolbar-btn" aria-disabled="true">
                    <span class="material-symbols-outlined">download</span>
                    Ekspor Log
                </span>
            @endauth
        </div>
    </form>

    @guest
        {{-- Empty state versi tamu --}}
        <div class="empty-card">
            <div class="empty-circle" aria-hidden="true"></div>
            <h2>Belum ada riwayat belajar</h2>
            <p>
                Anda belum masuk ke akun. Setelah login, riwayat sesi belajar, skor fokus,<br>
                dan analisis konsistensi akan muncul di halaman ini.
            </p>
            <a href="{{ route('login') }}" class="btn btn-primary">Masuk untuk mulai</a>
        </div>
    @else
        {{-- Grafik tren 6 sesi terakhir --}}
        <div class="trend-card">
            <div class="trend-head">
                <div>
                    <h2>
                        <span class="material-symbols-outlined">trending_up</span>
                        Tren Fokus Sesi
                    </h2>
                    <p>Pergerakan stabilitas perhatian visual pada {{ $trend->count() }} sesi terakhir.</p>
                </div>
                @if ($trend->isNotEmpty())
                    <span class="metric-pill metric-pill--green">
                        {{ (int) round($trend->avg('focus_percent')) }}% Rata-rata
                    </span>
                @endif
            </div>

            @include('history.partials.trend-chart', ['points' => $trendChart])
        </div>

        {{-- Kartu insight rule-based --}}
        <div class="tip-card">
            <div class="tip-icon"><span class="material-symbols-outlined">lightbulb</span></div>
            <div class="tip-body">
                <span class="tip-pill">
                    <span class="material-symbols-outlined">auto_awesome</span>
                    Tip Berdasarkan Analisis
                </span>
                <p>{{ $insight }}</p>
            </div>
        </div>

        {{-- Daftar sesi --}}
        @if ($sessions->total() > 0)
            <div class="session-list">
                @foreach ($sessions as $session)
                    @include('history.partials.session-card', ['session' => $session])
                @endforeach
            </div>

            <div class="riwayat-pagination">
                {{ $sessions->links() }}
            </div>
        @else
            <div class="empty-card">
                <div class="empty-circle" aria-hidden="true"></div>
                <h2>Tidak ada sesi yang cocok</h2>
                <p>Ubah kata kunci atau filter pencarianmu, atau mulai sesi belajar baru<br>agar riwayatmu terisi.</p>
                <div class="empty-actions">
                    <a href="{{ route('riwayat') }}" class="btn btn-white">Reset Filter</a>
                    <a href="{{ route('sesi.aturan') }}" class="btn btn-primary">Mulai Sesi Belajar</a>
                </div>
            </div>
        @endif
    @endauth

    {{-- Kartu bawah: filosofi penyimpanan + ajakan sesi baru --}}
    <div class="riwayat-bottom">
        <div class="privacy-card">
            <h3>
                <span class="material-symbols-outlined">lock</span>
                Privasi Total &amp; Penyimpanan Mandiri
            </h3>
            <p>
                TeBel memproses komputasi visi pose &amp; deteksi mata langsung di browser perangkat Anda
                menggunakan akselerasi WebAssembly. Tidak ada rekaman video, audio, maupun tangkapan
                layar yang diunggah ke cloud.
            </p>
            <div class="privacy-meta">
                <span><i class="live-dot" aria-hidden="true"></i> IndexedDB: Aktif (2.4 MB)</span>
                <span class="privacy-sep">&bull;</span>
                <span><span class="material-symbols-outlined">password</span> Enkripsi Client-Side</span>
            </div>
        </div>

        <div class="action-card">
            <p class="action-eyebrow">Siap Belajar?</p>
            <h3>Mulai Sesi Fokus Baru</h3>
            <p>Atur interval waktu dan posisikan pandangan Anda untuk ritme belajar yang jernih.</p>
            <a href="{{ route('sesi.aturan') }}" class="btn btn-light btn-block">
                Konfigurasi Sesi
                <span class="material-symbols-outlined">play_arrow</span>
            </a>
        </div>
    </div>

    {{-- Modal rincian sesi (diisi lewat fetch JSON ke riwayat.show) --}}
    @auth
        <div class="modal" id="session-modal" hidden>
            <div class="modal-backdrop" data-modal-close></div>
            <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="modal-title">
                <div class="modal-head">
                    <h3 id="modal-title">Rincian Sesi</h3>
                    <button type="button" class="modal-close" data-modal-close aria-label="Tutup rincian">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p class="modal-subject" data-field="subject">—</p>
                    <p class="modal-notes" data-field="notes">—</p>
                    <dl class="modal-grid">
                        <div><dt>Tanggal &amp; Jam</dt><dd data-field="started_at_label">—</dd></div>
                        <div><dt>Waktu Hari</dt><dd data-field="time_of_day">—</dd></div>
                        <div><dt>Durasi Rencana</dt><dd data-field="planned_study">—</dd></div>
                        <div><dt>Durasi Aktual</dt><dd data-field="duration_formatted">—</dd></div>
                        <div><dt>Repetisi Selesai</dt><dd data-field="repetitions">—</dd></div>
                        <div><dt>Skor Fokus</dt><dd data-field="focus_score">—</dd></div>
                        <div><dt>Jumlah Kantuk</dt><dd data-field="drowsy_count">—</dd></div>
                        <div><dt>Wajah Tertutup</dt><dd data-field="face_covered_count">—</dd></div>
                        <div><dt>Wajah Hilang</dt><dd data-field="face_lost_count">—</dd></div>
                        <div><dt>Penyebab Dominan</dt><dd data-field="dominant_cause">—</dd></div>
                    </dl>
                    <div class="modal-reason">
                        <span class="material-symbols-outlined">flag</span>
                        <div>
                            <dt>Alasan sesi berakhir</dt>
                            <dd data-field="end_reason_label">—</dd>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endauth
</div>
@endsection

@push('scripts')
    @auth
        <script>
            (function () {
                const modal = document.getElementById('session-modal');
                if (!modal) return;

                const body = modal.querySelector('.modal-body');
                const openButtons = document.querySelectorAll('[data-session-id]');
                const token = document.querySelector('meta[name="csrf-token"]').content;

                function fill(data) {
                    const map = {
                        subject: data.subject,
                        notes: data.notes || 'Tidak ada catatan materi.',
                        started_at_label: data.started_at_label,
                        time_of_day: data.time_of_day,
                        planned_study: data.planned_study_minutes + ' menit (istirahat ' + data.planned_break_minutes + ' menit)',
                        duration_formatted: data.duration_formatted,
                        repetitions: data.completed_repetitions + ' dari ' + data.planned_repetitions,
                        focus_score: data.focus_percent + '% — ' + data.focus_category,
                        drowsy_count: data.drowsy_count + ' kali',
                        face_covered_count: data.face_covered_count + ' kali',
                        face_lost_count: data.face_lost_count + ' kali',
                        dominant_cause: data.dominant_cause,
                        end_reason_label: data.end_reason_label,
                    };

                    Object.keys(map).forEach(function (key) {
                        const el = body.querySelector('[data-field="' + key + '"]');
                        if (el) el.textContent = map[key];
                    });
                }

                function open(sessionId) {
                    fetch('{{ route('riwayat.show', '__ID__') }}'.replace('__ID__', sessionId), {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': token },
                    })
                        .then(function (response) {
                            if (!response.ok) throw new Error('Gagal memuat rincian sesi.');
                            return response.json();
                        })
                        .then(function (data) {
                            fill(data);
                            modal.hidden = false;
                            document.body.style.overflow = 'hidden';
                            modal.querySelector('.modal-close').focus();
                        })
                        .catch(function (error) {
                            alert(error.message);
                        });
                }

                function close() {
                    modal.hidden = true;
                    document.body.style.overflow = '';
                }

                openButtons.forEach(function (button) {
                    button.addEventListener('click', function () {
                        open(button.getAttribute('data-session-id'));
                    });
                });

                modal.querySelectorAll('[data-modal-close]').forEach(function (el) {
                    el.addEventListener('click', close);
                });

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape' && !modal.hidden) close();
                });
            })();
        </script>
    @endauth
@endpush

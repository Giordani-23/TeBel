{{-- Kartu satu sesi pada daftar Riwayat (PNG: Riwayat Belajar User (Fix)) --}}
<article class="session-card">
    <div class="date-badge">
        <strong>{{ $session->calendar_day }}</strong>
        <span>{{ $session->calendar_month }}</span>
    </div>

    <div class="session-main">
        <div class="session-title-row">
            <h3>{{ $session->subject }}</h3>
            <span class="chip">
                <span class="material-symbols-outlined">schedule</span>
                {{ $session->study_minutes }} min
            </span>
        </div>
        <div class="session-meta">
            <span>
                <span class="material-symbols-outlined">visibility</span>
                {{ $session->meta_indicator }}
            </span>
            <span class="meta-sep">&bull;</span>
            <span>
                <span class="material-symbols-outlined">wb_twilight</span>
                {{ $session->time_of_day }}
            </span>
        </div>
    </div>

    <div class="session-score">
        <span class="score-label">Skor Fokus</span>
        <div class="score-row">
            <strong>{{ $session->focus_percent }}%</strong>
            <span class="focus-badge focus-badge--{{ $session->focus_category_tone }}">
                <i aria-hidden="true"></i>
                {{ $session->focus_percent }}% {{ $session->focus_category }}
            </span>
        </div>
        <span class="cause-pill">
            <span class="material-symbols-outlined">{{ $session->dominant_cause_icon }}</span>
            Penyebab dominan: {{ $session->dominant_cause }}
        </span>
    </div>

    <button type="button" class="session-open" data-session-id="{{ $session->id }}"
            aria-label="Lihat rincian sesi {{ $session->subject }}">
        <span class="material-symbols-outlined">arrow_forward</span>
    </button>
</article>

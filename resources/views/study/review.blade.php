@extends('layouts.flow')

@section('title', 'Review Materi')

@section('content')
<div class="flow-page review-page">
    <div class="review-glow review-glow--top" aria-hidden="true"></div>
    <div class="glow glow-green" style="bottom: 40px; right: -160px;"></div>

    <div class="review-card">
        <span class="flow-eyebrow flow-eyebrow--upper">
            <span class="material-symbols-outlined">task_alt</span> Sesi Selesai
        </span>
        <h1>Sesi selesai — ceritain yuk</h1>
        <p class="flow-lead review-lead">
            Catat progres dan refleksikan pemahaman belajarmu sebelum beristirahat.
        </p>

        <p class="review-alasan" id="review-alasan" hidden></p>

        <div class="review-stats">
            <div class="review-stat">
                <span class="material-symbols-outlined">scan</span>
                <span class="review-stat-dot review-stat-dot--green"></span>
                <strong id="stat-focus">–</strong>
                <span>Waktu fokus</span>
            </div>
            <div class="review-stat">
                <span class="material-symbols-outlined">visibility_off</span>
                <span class="review-stat-dot review-stat-dot--blue"></span>
                <strong id="stat-drowsy">–</strong>
                <span>Terindikasi kantuk</span>
            </div>
            <div class="review-stat">
                <span class="material-symbols-outlined">shield</span>
                <span class="review-stat-dot review-stat-dot--green"></span>
                <strong id="stat-covered">–</strong>
                <span>Wajah tertutup</span>
            </div>
        </div>

        <form method="POST" action="{{ route('sesi.store') }}" id="review-form">
            @csrf

            <input type="hidden" name="planned_study_minutes" value="{{ $settings['study_minutes'] }}">
            <input type="hidden" name="planned_break_minutes" value="{{ $settings['break_minutes'] }}">
            <input type="hidden" name="planned_repetitions" value="{{ $settings['repetitions'] }}">
            <input type="hidden" name="completed_repetitions" id="in-completed" value="0">
            <input type="hidden" name="study_seconds" id="in-study" value="0">
            <input type="hidden" name="focus_seconds" id="in-focus" value="0">
            <input type="hidden" name="drowsy_count" id="in-drowsy" value="0">
            <input type="hidden" name="face_covered_count" id="in-covered" value="0">
            <input type="hidden" name="face_lost_count" id="in-lost" value="0">
            <input type="hidden" name="end_reason" id="in-end-reason" value="completed">
            <input type="hidden" name="started_at" id="in-started" value="">
            <input type="hidden" name="ended_at" id="in-ended" value="">

            <label class="review-label" for="subject">Mapel yang dipelajari</label>
            <input class="review-input" type="text" id="subject" name="subject"
                   placeholder="Misal: Matematika" maxlength="100" required
                   value="{{ old('subject') }}">
            @error('subject')
                <p class="review-field-error" role="alert">{{ $message }}</p>
            @enderror

            <div class="review-label-row">
                <label class="review-label" for="notes">Apa yang kamu pelajari?</label>
                <span class="review-counter"><span id="notes-count">0</span> / 2000</span>
            </div>
            <textarea class="review-input review-textarea" id="notes" name="notes" maxlength="2000"
                      placeholder="Misal: Memahami implementasi LIFO pada Stack dan traversal Binary Tree...">{{ old('notes') }}</textarea>
            @error('notes')
                <p class="review-field-error" role="alert">{{ $message }}</p>
            @enderror

            <button type="submit" class="btn btn-primary review-submit">
                Selesai <span class="material-symbols-outlined">arrow_forward</span>
            </button>
        </form>
    </div>

    <p class="review-privacy">
        <span class="material-symbols-outlined">lock</span>
        Privasi terjaga — analisis kamera diproses secara lokal pada perangkat Anda
    </p>
</div>
@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    const STORAGE_KEY = 'tebel.session';
    const raw = sessionStorage.getItem(STORAGE_KEY);

    if (!raw) {
        // Data sesi tidak ada (mis. URL dibuka langsung) — kembali ke layar awal.
        window.location.replace(@json(route('home')));
        return;
    }

    const data = JSON.parse(raw);
    const notes = document.getElementById('notes');
    const counter = document.getElementById('notes-count');

    const focusPercent = data.study_seconds > 0
        ? Math.round(data.focus_seconds / data.study_seconds * 100)
        : 0;

    document.getElementById('stat-focus').textContent = focusPercent + '%';
    document.getElementById('stat-drowsy').textContent = data.drowsy_count + '×';
    document.getElementById('stat-covered').textContent = data.face_covered_count + '×';

    if (data.end_reason !== 'completed' && data.end_reason !== 'user_stopped') {
        const alasan = document.getElementById('review-alasan');
        alasan.hidden = false;
        alasan.textContent = data.end_reason === 'auto_face_covered'
            ? 'Sesi berhenti otomatis karena wajah tertutup terus-menerus selama 5 menit.'
            : 'Sesi berhenti otomatis karena peringatan tidak direspons selama 5 menit.';
    }

    document.getElementById('in-completed').value = data.completed_repetitions;
    document.getElementById('in-study').value = data.study_seconds;
    document.getElementById('in-focus').value = data.focus_seconds;
    document.getElementById('in-drowsy').value = data.drowsy_count;
    document.getElementById('in-covered').value = data.face_covered_count;
    document.getElementById('in-lost').value = data.face_lost_count;
    document.getElementById('in-end-reason').value = data.end_reason;
    document.getElementById('in-started').value = data.started_at;
    document.getElementById('in-ended').value = data.ended_at;

    notes.addEventListener('input', function () {
        counter.textContent = String(notes.value.length);
    });

    document.getElementById('review-form').addEventListener('submit', function () {
        // Sekali dikirim, data sesi tidak boleh terpakai dua kali.
        sessionStorage.removeItem(STORAGE_KEY);
    });
})();
</script>
@endpush

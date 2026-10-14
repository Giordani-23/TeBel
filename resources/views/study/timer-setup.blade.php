@extends('layouts.flow')

@section('title', 'Atur Timer Sesi')

@section('content')
<div class="flow-page timer-page">
    <div class="glow glow-teal" style="top: -140px; left: -160px;"></div>
    <div class="glow glow-green" style="bottom: -120px; right: -140px;"></div>

    <div class="timer-card">
        <span class="flow-eyebrow">
            <span class="telemetry-dot telemetry-dot--dark"></span> Konfigurasi Ritme
        </span>
        <h1>Atur sesi belajarmu</h1>
        <p class="flow-lead">
            Sesuaikan ritme belajar-istirahat yang ideal dengan kapasitas konsentrasi Anda saat ini.
        </p>

        <form method="POST" action="{{ route('sesi.timer.store') }}" id="timer-form">
            @csrf

            <div class="stepper-box">
                <div class="stepper-row">
                    <span class="stepper-icon"><span class="material-symbols-outlined">timer</span></span>
                    <div class="stepper-text">
                        <strong>Durasi belajar</strong>
                        <span>Fokus mendalam</span>
                    </div>
                    <div class="stepper" data-min="{{ $bounds['study']['min'] }}" data-max="{{ $bounds['study']['max'] }}" data-step="{{ $bounds['study']['step'] }}">
                        <button type="button" class="stepper-btn" data-dir="-1" aria-label="Kurangi durasi belajar">&minus;</button>
                        <span class="stepper-value">
                            <input type="number" name="study_minutes" value="{{ $defaults['study_minutes'] }}"
                                   min="{{ $bounds['study']['min'] }}" max="{{ $bounds['study']['max'] }}" step="{{ $bounds['study']['step'] }}"
                                   inputmode="numeric" aria-label="Durasi belajar (menit)">
                            <span class="stepper-unit">mnt</span>
                        </span>
                        <button type="button" class="stepper-btn" data-dir="1" aria-label="Tambah durasi belajar">+</button>
                    </div>
                </div>

                <div class="stepper-row">
                    <span class="stepper-icon"><span class="material-symbols-outlined">free_cancellation</span></span>
                    <div class="stepper-text">
                        <strong>Durasi istirahat</strong>
                        <span>Jeda relaksasi</span>
                    </div>
                    <div class="stepper" data-min="{{ $bounds['break']['min'] }}" data-max="{{ $bounds['break']['max'] }}" data-step="{{ $bounds['break']['step'] }}">
                        <button type="button" class="stepper-btn" data-dir="-1" aria-label="Kurangi durasi istirahat">&minus;</button>
                        <span class="stepper-value">
                            <input type="number" name="break_minutes" value="{{ $defaults['break_minutes'] }}"
                                   min="{{ $bounds['break']['min'] }}" max="{{ $bounds['break']['max'] }}" step="{{ $bounds['break']['step'] }}"
                                   inputmode="numeric" aria-label="Durasi istirahat (menit)">
                            <span class="stepper-unit">mnt</span>
                        </span>
                        <button type="button" class="stepper-btn" data-dir="1" aria-label="Tambah durasi istirahat">+</button>
                    </div>
                </div>

                <div class="stepper-row">
                    <span class="stepper-icon"><span class="material-symbols-outlined">repeat</span></span>
                    <div class="stepper-text">
                        <strong>Jumlah repetisi</strong>
                        <span>Siklus beruntun</span>
                    </div>
                    <div class="stepper" data-min="{{ $bounds['repetitions']['min'] }}" data-max="{{ $bounds['repetitions']['max'] }}" data-step="{{ $bounds['repetitions']['step'] }}">
                        <button type="button" class="stepper-btn" data-dir="-1" aria-label="Kurangi jumlah repetisi">&minus;</button>
                        <span class="stepper-value">
                            <input type="number" name="repetitions" value="{{ $defaults['repetitions'] }}"
                                   min="{{ $bounds['repetitions']['min'] }}" max="{{ $bounds['repetitions']['max'] }}" step="{{ $bounds['repetitions']['step'] }}"
                                   inputmode="numeric" aria-label="Jumlah repetisi">
                            <span class="stepper-unit">&times;</span>
                        </span>
                        <button type="button" class="stepper-btn" data-dir="1" aria-label="Tambah jumlah repetisi">+</button>
                    </div>
                </div>
            </div>

            @if ($errors->any())
                <p class="timer-error" role="alert">{{ $errors->first() }}</p>
            @endif

            <p class="timer-estimate" id="timer-estimate">
                <span class="material-symbols-outlined">schedule</span>
                <span id="timer-estimate-text">Estimasi total waktu: {{ $estimate }} (termasuk istirahat)</span>
            </p>

            <button type="submit" class="btn btn-primary timer-submit">
                <span class="material-symbols-outlined">play_arrow</span> Mulai Belajar
            </button>
        </form>
    </div>

    <p class="timer-footnote">
        <span class="material-symbols-outlined">lock</span> Mode Bebas Distraksi Aktif
    </p>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const form = document.getElementById('timer-form');
    const estimateEl = document.getElementById('timer-estimate-text');

    function clamp(value, min, max) {
        return Math.min(max, Math.max(min, value));
    }

    function formatTotal(totalMinutes) {
        const hours = Math.floor(totalMinutes / 60);
        const minutes = totalMinutes % 60;

        if (hours > 0 && minutes > 0) return hours + ' jam ' + minutes + ' menit';
        if (hours > 0) return hours + ' jam';
        return minutes + ' menit';
    }

    function updateEstimate() {
        const study = parseInt(form.study_minutes.value, 10) || 0;
        const rest = parseInt(form.break_minutes.value, 10) || 0;
        const reps = parseInt(form.repetitions.value, 10) || 0;
        const total = study * reps + rest * reps;
        estimateEl.textContent = 'Estimasi total waktu: ' + formatTotal(total) + ' (termasuk istirahat)';
    }

    form.querySelectorAll('.stepper').forEach(function (stepper) {
        const input = stepper.querySelector('input');
        const min = parseInt(stepper.dataset.min, 10);
        const max = parseInt(stepper.dataset.max, 10);
        const step = parseInt(stepper.dataset.step, 10);

        stepper.querySelectorAll('.stepper-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const dir = parseInt(btn.dataset.dir, 10);
                const current = parseInt(input.value, 10) || min;
                input.value = clamp(current + dir * step, min, max);
                updateEstimate();
            });
        });

        input.addEventListener('change', function () {
            const value = parseInt(input.value, 10);
            input.value = isNaN(value) ? min : clamp(value, min, max);
            updateEstimate();
        });
    });

    updateEstimate();
})();
</script>
@endpush

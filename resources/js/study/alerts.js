/**
 * Peringatan sesi: modal kartu dengan ilustrasi SVG lucu + suara
 * (brief larangan #4: bukan notifikasi teks biasa).
 *
 * Ketutupan lewat lambaian tangan (waveDetector → tebel:wave) atau
 * tombol di kartu. Kartu "menunggu lanjut" punya tombol Lanjut Belajar
 * sebagai padanan gesture Open_Palm (tombol alternatif wajib, §6.8).
 */

const ILLUS = {
    drowsy: `
<svg viewBox="0 0 120 120" aria-hidden="true">
  <circle cx="60" cy="62" r="38" fill="#FFE8C8"/>
  <path d="M28 58 q10 -8 20 0" stroke="#1D2939" stroke-width="3.5" fill="none" stroke-linecap="round"/>
  <path d="M72 58 q10 -8 20 0" stroke="#1D2939" stroke-width="3.5" fill="none" stroke-linecap="round"/>
  <circle cx="38" cy="72" r="6" fill="#FFC9B9" opacity=".8"/>
  <circle cx="82" cy="72" r="6" fill="#FFC9B9" opacity=".8"/>
  <path d="M52 80 q8 6 16 0" stroke="#1D2939" stroke-width="3" fill="none" stroke-linecap="round"/>
  <text x="86" y="34" font-size="16" font-family="monospace" fill="#0F766E" font-weight="700">z</text>
  <text x="98" y="22" font-size="12" font-family="monospace" fill="#0F766E" font-weight="700">z</text>
</svg>`,
    look_away: `
<svg viewBox="0 0 120 120" aria-hidden="true">
  <circle cx="60" cy="62" r="38" fill="#FFE8C8"/>
  <circle cx="46" cy="56" r="4.5" fill="#1D2939"/>
  <circle cx="78" cy="56" r="4.5" fill="#1D2939"/>
  <circle cx="36" cy="72" r="6" fill="#FFC9B9" opacity=".8"/>
  <circle cx="84" cy="72" r="6" fill="#FFC9B9" opacity=".8"/>
  <ellipse cx="62" cy="82" rx="7" ry="5" fill="#1D2939"/>
  <path d="M96 40 q12 -6 12 -18" stroke="#0F766E" stroke-width="3" fill="none" stroke-linecap="round"/>
  <path d="M104 18 l4 6 6 -4" stroke="#0F766E" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
</svg>`,
    face_covered: `
<svg viewBox="0 0 120 120" aria-hidden="true">
  <circle cx="60" cy="62" r="38" fill="#FFE8C8"/>
  <circle cx="46" cy="52" r="4.5" fill="#1D2939"/>
  <circle cx="74" cy="52" r="4.5" fill="#1D2939"/>
  <path d="M28 68 q32 -10 64 0 v14 q-32 12 -64 0 z" fill="#9CF2E8" stroke="#0F766E" stroke-width="2.5"/>
  <path d="M40 74 h40" stroke="#0F766E" stroke-width="2" stroke-linecap="round" opacity=".5"/>
</svg>`,
    waiting_continue: `
<svg viewBox="0 0 120 120" aria-hidden="true">
  <path d="M28 30 l10 10 M92 30 l-10 10" stroke="#1D2939" stroke-width="3.5" fill="none" stroke-linecap="round"/>
  <circle cx="60" cy="64" r="34" fill="#FFF3D6" stroke="#1D2939" stroke-width="3"/>
  <circle cx="50" cy="60" r="3.8" fill="#1D2939"/>
  <circle cx="70" cy="60" r="3.8" fill="#1D2939"/>
  <circle cx="40" cy="72" r="5" fill="#FFC9B9" opacity=".8"/>
  <circle cx="80" cy="72" r="5" fill="#FFC9B9" opacity=".8"/>
  <path d="M52 74 q8 8 16 0" stroke="#1D2939" stroke-width="3" fill="none" stroke-linecap="round"/>
  <path d="M60 64 v-12" stroke="#D97706" stroke-width="3" stroke-linecap="round"/>
  <path d="M60 64 h8" stroke="#D97706" stroke-width="3" stroke-linecap="round"/>
  <path d="M46 96 h28 M60 96 v8 M50 104 h20" stroke="#1D2939" stroke-width="3" fill="none" stroke-linecap="round"/>
</svg>`,
};

const COPY = {
    drowsy: {
        title: 'Eits, jangan mengantuk!',
        text: 'Mata terpejam terlalu lama. Regangkan badan sebentar lalu lanjutkan fokusmu.',
    },
    look_away: {
        title: 'Fokus ke depan, ya!',
        text: 'Kamu menoleh cukup lama. Arahkan layar dan wajahmu kembali ke materi.',
    },
    face_covered: {
        title: 'Wajahmu tertutup nih',
        text: 'Timer dijeda sampai wajahmu terlihat kembali. Sesi berhenti otomatis kalau tetap tertutup.',
    },
    waiting_continue: {
        title: 'Waktunya lanjut belajar!',
        text: 'Istirahat sudah selesai. Lambaikan tangan atau tekan tombol di bawah untuk mulai lagi.',
    },
};

export function createAlerts(options = {}) {
    const onContinue = options.onContinue || function () {};
    let overlay = null;
    let currentKind = null;

    function ensure() {
        if (overlay) {
            return overlay;
        }

        overlay = document.createElement('div');
        overlay.id = 'session-alert';
        overlay.className = 'alert-overlay';
        overlay.hidden = true;
        document.body.appendChild(overlay);

        return overlay;
    }

    /** Tampilkan (atau ganti) peringatan. */
    function show(kind) {
        const copy = COPY[kind];

        if (!copy) {
            return;
        }

        const el = ensure();
        currentKind = kind;

        el.innerHTML = [
            '<div class="alert-card' + (kind === 'waiting_continue' ? ' alert-card--waiting' : '') + '" role="alertdialog" aria-live="assertive" aria-label="' + copy.title + '">',
            '<div class="alert-illus">' + ILLUS[kind] + '</div>',
            '<h2 class="alert-title">' + copy.title + '</h2>',
            '<p class="alert-text">' + copy.text + '</p>',
            '<p class="alert-countdown" id="alert-countdown" hidden></p>',
            kind === 'waiting_continue'
                ? '<button type="button" class="btn btn-primary alert-cta" id="alert-continue"><span class="material-symbols-outlined">play_arrow</span> Lanjut Belajar</button>'
                : '',
            '<p class="alert-hint">Lambaikan tangan untuk menutup</p>',
            '</div>',
        ].join('');

        el.hidden = false;

        const cta = document.getElementById('alert-continue');

        if (cta) {
            cta.addEventListener('click', function () {
                hide();
                onContinue();
            });
        }
    }

    function hide() {
        currentKind = null;

        if (overlay) {
            overlay.hidden = true;
            overlay.innerHTML = '';
        }
    }

    function isVisible() {
        return currentKind !== null;
    }

    /** Perbarui teks hitung mundur (wajah tertutup / menunggu lanjut). */
    function updateCountdown(seconds) {
        const el = document.getElementById('alert-countdown');

        if (!el) {
            return;
        }

        if (seconds === null || seconds === undefined) {
            el.hidden = true;
            return;
        }

        const mm = String(Math.floor(seconds / 60)).padStart(2, '0');
        const ss = String(seconds % 60).padStart(2, '0');

        el.hidden = false;
        el.textContent = 'Berhenti otomatis dalam ' + mm + ':' + ss;
    }

    return { show, hide, isVisible, updateCountdown };
}

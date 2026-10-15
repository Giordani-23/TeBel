// JS global TeBel — vanilla tanpa library (Bagian 1.3 dokumen brief).

// ===== Dropdown avatar (buka/tutup) =====
document.querySelectorAll('[data-dropdown-toggle]').forEach((btn) => {
    const menu = btn.parentElement.querySelector('[data-dropdown]');

    const close = () => {
        menu.classList.remove('is-open');
        btn.setAttribute('aria-expanded', 'false');
    };

    btn.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = menu.classList.toggle('is-open');
        btn.setAttribute('aria-expanded', String(isOpen));
    });

    // Klik di luar dropdown atau tekan Escape → tutup
    document.addEventListener('click', (e) => {
        if (!menu.contains(e.target)) close();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') close();
    });
});

// ===== Burger menu (≤640px) =====
(function () {
    const burger = document.getElementById('nav-burger');
    const nav = document.getElementById('site-nav');

    if (!burger || !nav) {
        return;
    }

    const mq = window.matchMedia('(max-width: 640px)');

    function applyMode() {
        // Di layar lebar tombol disembunyikan & nav selalu tampil.
        burger.hidden = !mq.matches;
        document.documentElement.classList.toggle('has-burger', mq.matches);

        if (!mq.matches) {
            nav.classList.remove('is-open');
            burger.setAttribute('aria-expanded', 'false');
            burger.querySelector('.material-symbols-outlined').textContent = 'menu';
        }
    }

    function close() {
        nav.classList.remove('is-open');
        burger.setAttribute('aria-expanded', 'false');
        burger.querySelector('.material-symbols-outlined').textContent = 'menu';
    }

    burger.addEventListener('click', () => {
        const open = nav.classList.toggle('is-open');
        burger.setAttribute('aria-expanded', String(open));
        burger.querySelector('.material-symbols-outlined').textContent = open ? 'close' : 'menu';
    });

    nav.addEventListener('click', (e) => {
        if (e.target.closest('a')) close();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') close();
    });

    document.addEventListener('click', (e) => {
        if (!nav.contains(e.target) && !burger.contains(e.target)) close();
    });

    mq.addEventListener('change', applyMode);
    applyMode();
})();

// ===== Toggle tampilkan/sembunyikan password =====
document.querySelectorAll('[data-pw-toggle]').forEach((btn) => {
    const input = btn.closest('.input-wrap').querySelector('input');
    const icon = btn.querySelector('.material-symbols-outlined');

    btn.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        icon.textContent = show ? 'visibility_off' : 'visibility';
        btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
});

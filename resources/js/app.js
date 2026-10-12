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

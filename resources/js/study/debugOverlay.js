/**
 * Overlay debug (?debug=1 + environment local — brief §6.13).
 * Menampilkan FPS, metrik mentah, dan state mesin supaya ambang
 * bisa disetel tanpa mengubah kode. Tidak muncul di production.
 */
export function createDebugOverlay(enabled) {
    if (!enabled) {
        return { update() {} };
    }

    const el = document.createElement('div');
    el.id = 'tebel-debug';
    el.style.cssText = [
        'position:fixed', 'top:10px', 'left:10px', 'z-index:9999',
        'background:rgba(10,15,20,.85)', 'color:#9ae6b4',
        'font:11px/1.5 ui-monospace,monospace', 'padding:10px 12px',
        'border-radius:8px', 'pointer-events:none', 'min-width:210px',
        'white-space:pre',
    ].join(';');
    document.body.appendChild(el);

    function update(m) {
        el.textContent = [
            'FPS           ' + (m.fps ?? 0),
            'wajah         ' + (m.facePresent ? 'ADA' : 'HILANG'),
            'eyeBlink      ' + fmt(m.eyeBlink),
            'jawOpen       ' + fmt(m.jawOpen),
            'yaw           ' + fmt(m.yawDeg) + '°',
            'coverage Δ    ' + fmt(m.coverage),
            'kantuk        ' + flag(m.drowsy),
            'menoleh       ' + flag(m.lookAway),
            'tertutup      ' + flag(m.covered),
            'gesture       ' + (m.gesture || '-') + ' (' + fmt(m.gestureScore) + ')',
            'fokus         ' + flag(m.focused),
            'state         ' + (m.state || '-'),
        ].join('\n');
    }

    return { update };
}

function fmt(value) {
    return typeof value === 'number' ? value.toFixed(3) : '-';
}

function flag(value) {
    return value ? 'YA' : 'tidak';
}

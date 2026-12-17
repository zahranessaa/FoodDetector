// JavaScript chat untuk dashboard-premium.php
(function () {
    'use strict';
    var isi = document.getElementById('isi-chat'), form = document.getElementById('form-chat-dokter');
    if (!isi || !form) return;
    var teks = document.getElementById('teks-chat'), tombol = document.getElementById('kirim-chat-dokter');
    var statusEl = document.getElementById('status-chat');
    var csrf = form.dataset.csrf;
    var terakhir = 0, tampil = {}, tglTerakhir = '', dariTerakhir = '';

    function el(tag, cls, txt) { var e = document.createElement(tag); if (cls) e.className = cls; if (txt !== undefined) e.textContent = txt; return e; }

    function ubahStatus() {
        if (!dariTerakhir) statusEl.textContent = '';
        else statusEl.textContent = dariTerakhir === 'dokter' ? 'Dokter sudah membalas' : 'Menunggu balasan dokter';
    }

    function gelembung(p) {
        if (tampil[p.id]) return;
        tampil[p.id] = true;
        if (p.id > terakhir) terakhir = p.id;
        dariTerakhir = p.dari;
        if (p.tgl !== tglTerakhir) { tglTerakhir = p.tgl; isi.appendChild(el('div', 'wa-hari', p.hari)); }
        var d = el('div', 'pesan ' + (p.dari === 'user' ? 'pesan-user' : 'pesan-dokter'));
        d.appendChild(el('span', '', p.isi));
        d.appendChild(el('small', 'pesan-waktu', p.jam));
        isi.appendChild(d);
    }

    function tampilkan(daftar, paksaGulir) {
        var dekat = isi.scrollHeight - isi.scrollTop - isi.clientHeight < 80;
        daftar.forEach(gelembung);
        ubahStatus();
        if (paksaGulir || dekat) isi.scrollTop = isi.scrollHeight;
    }

    function toast(t) {
        var c = el('div', 'wa-toast', t); isi.appendChild(c); isi.scrollTop = isi.scrollHeight;
        setTimeout(function () { if (c.parentNode) c.parentNode.removeChild(c); }, 4000);
    }

    function ambil() {
        if (document.hidden) return;
        var awal = terakhir === 0;
        fetch('dashboard-premium.php?chat=ambil&setelah=' + terakhir)
            .then(function (r) { return r.json(); })
            .then(function (j) {
                if (!j.pesan) return;
                tampilkan(j.pesan, awal);
                if (awal) isi.classList.remove('memuat');
            })
            .catch(function () { });
    }

    function kirimPesan() {
        var t = teks.value.trim();
        if (!t) return;
        tombol.disabled = true;
        var badan = new URLSearchParams();
        badan.set('chat', 'kirim'); badan.set('csrf', csrf); badan.set('isi', t);
        fetch('dashboard-premium.php', { method: 'POST', body: badan })
            .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
            .then(function (h) {
                if (!h.ok) throw new Error(h.j.error || 'Pesan gagal dikirim.');
                teks.value = ''; teks.style.height = '';
                tampilkan([h.j.pesan], true);
            })
            .catch(function (err) { toast(err.message === 'Failed to fetch' ? 'Tidak bisa terhubung ke server.' : err.message); })
            .then(function () { tombol.disabled = !teks.value.trim(); teks.focus(); });
    }

    teks.addEventListener('input', function () {
        tombol.disabled = !teks.value.trim();
        teks.style.height = 'auto'; teks.style.height = Math.min(teks.scrollHeight + 2, 120) + 'px';
    });
    teks.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey && !e.isComposing) { e.preventDefault(); kirimPesan(); }
    });
    form.addEventListener('submit', function (e) { e.preventDefault(); kirimPesan(); });

    ambil();
    setInterval(ambil, 3000);
    document.addEventListener('visibilitychange', function () { if (!document.hidden) ambil(); });
})();

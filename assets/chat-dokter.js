// JavaScript chat untuk dokter.php
(function () {
    'use strict';
    var wa = document.getElementById('wa');
    if (!wa) return;
    var $ = function (s) { return document.getElementById(s); };
    var daftar = $('wa-daftar'), cari = $('wa-cari'), panel = $('wa-panel'), kosong = $('wa-kosong');
    var isi = $('isi-chat'), form = $('form-chat-dokter'), teks = $('teks-chat'), tombol = $('kirim-chat-dokter');
    var namaEl = $('wa-nama-aktif'), avatarEl = $('wa-avatar-aktif'), statusEl = $('wa-status-aktif');
    var csrf = wa.dataset.csrf;

    var pasien = 0, terakhir = 0, tampil = {}, tglTerakhir = '', dariTerakhir = '', selesai = false, htmlKontak = null;

    function el(tag, cls, txt) { var e = document.createElement(tag); if (cls) e.className = cls; if (txt !== undefined) e.textContent = txt; return e; }
    function inisial(n) { return (n || '?').trim().charAt(0).toUpperCase(); }

    function ubahStatus() {
        if (selesai) statusEl.textContent = 'Percakapan sudah selesai';
        else if (!dariTerakhir) statusEl.textContent = 'Belum ada pesan';
        else statusEl.textContent = dariTerakhir === 'dokter' ? 'Sudah kamu balas' : 'Menunggu balasanmu';
    }

    function atur(sudahSelesai) {
        selesai = !!sudahSelesai;
        teks.disabled = selesai;
        teks.placeholder = selesai ? 'Percakapan ini sudah selesai' : 'Tulis balasan...';
        tombol.disabled = selesai || !teks.value.trim();
        ubahStatus();
    }

    function gelembung(p) {
        if (tampil[p.id]) return;
        tampil[p.id] = true;
        if (p.id > terakhir) terakhir = p.id;
        dariTerakhir = p.dari;
        if (p.tgl !== tglTerakhir) { tglTerakhir = p.tgl; isi.appendChild(el('div', 'wa-hari', p.hari)); }
        var d = el('div', 'pesan ' + (p.dari === 'dokter' ? 'pesan-user' : 'pesan-dokter'));
        d.appendChild(el('span', '', p.isi));
        d.appendChild(el('small', 'pesan-waktu', p.jam));
        isi.appendChild(d);
    }

    function tampilkan(daftarPesan, paksiGulir) {
        var dekat = isi.scrollHeight - isi.scrollTop - isi.clientHeight < 80;
        daftarPesan.forEach(gelembung);
        if (paksiGulir || dekat) isi.scrollTop = isi.scrollHeight;
    }

    function toast(t) {
        var c = el('div', 'wa-toast', t); isi.appendChild(c); isi.scrollTop = isi.scrollHeight;
        setTimeout(function () { if (c.parentNode) c.parentNode.removeChild(c); }, 4000);
    }

    function ambil() {
        if (!pasien || document.hidden) return;
        var untuk = pasien, awal = terakhir === 0;
        fetch('dokter.php?aksi=pesan&pasien=' + untuk + '&setelah=' + terakhir)
            .then(function (r) { return r.json(); })
            .then(function (j) {
                if (untuk !== pasien || !j.pesan) return;
                tampilkan(j.pesan, awal);
                if (awal) isi.classList.remove('memuat');
                atur(j.selesai);
            })
            .catch(function () { });
    }

    function tandaiAktif() {
        Array.prototype.forEach.call(daftar.querySelectorAll('.wa-item'), function (a) {
            var on = +a.dataset.id === pasien;
            a.classList.toggle('aktif', on);
            if (on) { var b = a.querySelector('.wa-badge'); if (b) b.remove(); }
        });
    }

    function buka(id, nama) {
        pasien = id; terakhir = 0; tampil = {}; tglTerakhir = ''; dariTerakhir = ''; selesai = false;
        isi.innerHTML = ''; isi.classList.add('memuat');
        namaEl.textContent = nama; avatarEl.textContent = inisial(nama);
        panel.hidden = false; kosong.hidden = true; wa.classList.add('ada-chat');
        teks.value = ''; teks.style.height = ''; atur(false);
        tandaiAktif(); htmlKontak = null;
        ambil();
        if (window.matchMedia('(min-width: 768px)').matches) teks.focus();
    }

    function tutup() {
        pasien = 0; panel.hidden = true; kosong.hidden = false; wa.classList.remove('ada-chat'); tandaiAktif();
    }

    function kirimPesan() {
        var t = teks.value.trim();
        if (!t || !pasien || selesai) return;
        tombol.disabled = true;
        var untuk = pasien;
        var badan = new URLSearchParams();
        badan.set('aksi', 'kirim'); badan.set('pasien', untuk); badan.set('csrf', csrf); badan.set('isi', t);
        fetch('dokter.php', { method: 'POST', body: badan })
            .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
            .then(function (h) {
                if (!h.ok) { if (h.j && /selesai/i.test(h.j.error || '')) atur(true); throw new Error(h.j.error || 'Pesan gagal dikirim.'); }
                if (untuk !== pasien) return;
                teks.value = ''; teks.style.height = '';
                tampilkan([h.j.pesan], true);
                ubahStatus();
                muatKontak();
            })
            .catch(function (err) { toast(err.message === 'Failed to fetch' ? 'Tidak bisa terhubung ke server.' : err.message); })
            .then(function () { tombol.disabled = selesai || !teks.value.trim(); teks.focus(); });
    }

    function saring() {
        var q = cari.value.trim().toLowerCase();
        Array.prototype.forEach.call(daftar.querySelectorAll('.wa-item'), function (a) {
            a.hidden = q !== '' && a.dataset.cari.indexOf(q) === -1;
        });
    }

    function muatKontak() {
        if (document.hidden) return;
        fetch('dokter.php?aksi=kontak&pasien=' + pasien)
            .then(function (r) { return r.json(); })
            .then(function (j) {
                if (typeof j.html !== 'string' || j.html === htmlKontak) return;
                htmlKontak = j.html; daftar.innerHTML = j.html; saring();
            })
            .catch(function () { });
    }

    daftar.addEventListener('click', function (e) {
        var a = e.target.closest('.wa-item');
        if (!a || e.metaKey || e.ctrlKey || e.shiftKey || e.button === 1) return;
        e.preventDefault();
        buka(+a.dataset.id, a.dataset.nama);
        history.pushState({ p: +a.dataset.id, n: a.dataset.nama }, '', 'dokter.php?pasien=' + a.dataset.id);
    });
    $('wa-kembali').addEventListener('click', function (e) {
        e.preventDefault(); tutup(); history.pushState({}, '', 'dokter.php');
    });
    window.addEventListener('popstate', function (e) {
        if (e.state && e.state.p) buka(e.state.p, e.state.n); else tutup();
    });

    cari.addEventListener('input', saring);
    teks.addEventListener('input', function () {
        tombol.disabled = selesai || !teks.value.trim();
        teks.style.height = 'auto'; teks.style.height = Math.min(teks.scrollHeight + 2, 120) + 'px';
    });
    teks.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey && !e.isComposing) { e.preventDefault(); kirimPesan(); }
    });
    form.addEventListener('submit', function (e) { e.preventDefault(); kirimPesan(); });

    if (+wa.dataset.pasien) {
        history.replaceState({ p: +wa.dataset.pasien, n: wa.dataset.nama }, '');
        buka(+wa.dataset.pasien, wa.dataset.nama);
    }
    setInterval(ambil, 3000);
    setInterval(muatKontak, 5000);
    document.addEventListener('visibilitychange', function () { if (!document.hidden) { ambil(); muatKontak(); } });
})();

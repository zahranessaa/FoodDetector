(function () {
    'use strict';

    var form = document.querySelector('form[data-midtrans]');
    if (!form) return;

    var tombol = form.querySelector('button[type="submit"]');
    var pesan  = document.getElementById('pesan-bayar');
    var labelAwal = tombol ? tombol.innerHTML : '';

    function tampil(teks, jenis) {
        if (!pesan) { alert(teks); return; }
        pesan.className = 'alert alert-' + (jenis || 'info') + ' mt-3 mb-0';
        pesan.textContent = teks;
        pesan.hidden = false;
    }

    function lepas() {
        if (tombol) { tombol.disabled = false; tombol.innerHTML = labelAwal; }
    }

    function konfirmasi(orderId) {
        tampil('Memeriksa pembayaranmu...', 'info');
        fetch('konfirmasi-bayar.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ order_id: orderId })
        })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (d.status === 'berhasil') {
                    tampil('Pembayaran berhasil! Mengalihkan ke dashboard premium...', 'success');
                    setTimeout(function () { window.location.href = 'dashboard-premium.php'; }, 1200);
                } else if (d.status === 'pending') {
                    tampil('Pembayaran belum selesai. Premium aktif otomatis setelah pembayaranmu terkonfirmasi.', 'warning');
                    lepas();
                } else {
                    tampil(d.pesan || 'Pembayaran gagal atau dibatalkan.', 'danger');
                    lepas();
                }
            })
            .catch(function () {
                tampil('Gagal menghubungi server. Muat ulang halaman, lalu cek dashboard.', 'danger');
                lepas();
            });
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (!tombol || tombol.disabled) return;
        tombol.disabled = true;
        tombol.textContent = 'Menyiapkan pembayaran...';
        if (pesan) pesan.hidden = true;

        var paket = form.querySelector('input[name="paket"]').value;

        fetch('buat-transaksi.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ paket: paket })
        })
            .then(function (r) {
                if (r.status === 401) { window.location.href = 'login.php'; return null; }
                return r.json().then(function (d) { return { ok: r.ok, d: d }; });
            })
            .then(function (res) {
                if (!res) return;
                if (!res.ok) {
                    tampil(res.d.error || 'Gagal membuat transaksi.', 'danger');
                    lepas();
                    return;
                }
                if (typeof window.snap === 'undefined') {
                    tampil('snap.js belum termuat. Cek client key dan koneksi internet.', 'danger');
                    lepas();
                    return;
                }
                window.snap.pay(res.d.token, {
                    onSuccess: function () { konfirmasi(res.d.order_id); },
                    onPending: function () { konfirmasi(res.d.order_id); },
                    onError:   function () { tampil('Pembayaran gagal. Coba lagi.', 'danger'); lepas(); },
                    onClose:   function () { lepas(); }
                });
            })
            .catch(function () {
                tampil('Gagal menghubungi server.', 'danger');
                lepas();
            });
    });
})();
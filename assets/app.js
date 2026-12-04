(function () {
    'use strict';

    var kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var $ = function (s, r) { return (r || document).querySelector(s); };
    var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

    /*1. SCROLL (bar progres, navbar pintar, parallax, pita berjalan) */
    var navbar = $('#navbar');
    var bar = $('#bar-scroll');
    var parallax = $$('[data-parallax]');
    var pita = $('.pita-isi');
    var yTerakhir = window.scrollY, menunggu = false;

    function saatScroll() {
        var y = window.scrollY;
        var tinggi = document.documentElement.scrollHeight - window.innerHeight;

        if (bar) bar.style.transform = 'scaleX(' + (tinggi > 0 ? y / tinggi : 0) + ')';

        if (navbar) {
            navbar.classList.toggle('mengecil', y > 40);
            var menuTerbuka = $('#menu.show');
            // sembunyi saat turun, muncul lagi saat naik
            navbar.classList.toggle('sembunyi', y > yTerakhir && y > 220 && !menuTerbuka);
        }
        if (!kurangiGerak) {
            parallax.forEach(function (el) {
                el.style.setProperty('--py', (y * parseFloat(el.dataset.parallax)).toFixed(1) + 'px');
            });
            if (pita) pita.style.setProperty('--geser', (-y * 0.6).toFixed(1) + 'px');
        }
        yTerakhir = y;
        menunggu = false;
    }
    window.addEventListener('scroll', function () {
        if (!menunggu) { menunggu = true; requestAnimationFrame(saatScroll); }
    }, { passive: true });
    saatScroll();

    /*2. REVEAL (elemen [data-reveal] muncul/hilang saat di-scroll)*/
    var reveal = $$('[data-reveal]');
    if ('IntersectionObserver' in window && reveal.length) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) {
                    e.target.classList.add('tampil');
                    if (e.target.hasAttribute('data-reveal-sekali')) io.unobserve(e.target);
                } else {
                    e.target.classList.remove('tampil');
                }
            });
        }, { threshold: 0.18, rootMargin: '0px 0px -6% 0px' });
        reveal.forEach(function (el) { io.observe(el); });
    } else {
        reveal.forEach(function (el) { el.classList.add('tampil'); });
    }

    /*3. HERO (judul muncul huruf per huruf)*/
    $$('[data-pecah]').forEach(function (el) {
        var teks = el.textContent.trim();
        var label = teks;
        el.setAttribute('aria-label', label);
        el.textContent = '';
        var i = 0;
        teks.split(' ').forEach(function (kata, k, arr) {
            var wrap = document.createElement('span');
            wrap.style.display = 'inline-block';
            wrap.setAttribute('aria-hidden', 'true');
            kata.split('').forEach(function (h) {
                var s = document.createElement('span');
                s.className = 'huruf'; s.textContent = h; s.style.setProperty('--i', i++);
                wrap.appendChild(s);
            });
            el.appendChild(wrap);
            if (k < arr.length - 1) el.appendChild(document.createTextNode(' '));
        });
    });

    /*4. CEK FORM → STRUK (hasil hanya muncul setelah tombol diklik (struk)) */
    /* Perkiraan batas aman (jam) per jenis: [ruangan terbuka, ruangan tertutup, suhu dingin].
       INI CONTOH. Ganti dengan aturan/data asli proyekmu (atau panggil PHP/DB via fetch). */
    var BATAS_JAM = {
        karbohidrat: [12, 24, 96], daging_merah: [4, 8, 72], unggas: [4, 8, 72],
        seafood: [3, 6, 48], telur: [48, 168, 504], susu: [3, 6, 120],
        sayur: [12, 48, 120], buah: [24, 72, 168], kedelai: [24, 36, 72],
        kuah: [6, 10, 48], kaleng_kemasan: [48, 72, 120], roti: [48, 96, 168],
        camilan: [336, 720, 720], bumbu: [336, 720, 2160], frozen_food: [2, 3, 720],
        minuman: [8, 24, 72]
    };
    var NAMA_JENIS = {
        karbohidrat: 'Karbohidrat', daging_merah: 'Daging merah', unggas: 'Unggas', seafood: 'Ikan & seafood',
        telur: 'Telur', susu: 'Susu & olahan', sayur: 'Sayuran', buah: 'Buah', kedelai: 'Olahan kedelai',
        kuah: 'Berkuah', kaleng_kemasan: 'Kaleng & kemasan', roti: 'Roti & kue', camilan: 'Camilan',
        bumbu: 'Saus & bumbu', frozen_food: 'Frozen food', minuman: 'Minuman'
    };
    var NAMA_TEMPAT = { terbuka: 'Ruangan terbuka', tertutup: 'Ruangan tertutup', kulkas: 'Suhu dingin' };
    var INDEKS_TEMPAT = { terbuka: 0, tertutup: 1, kulkas: 2 };
    var STATUS = {
        layak: { teks: 'Masih layak', kelas: 's-layak' },
        hati: { teks: 'Hati-hati', kelas: 's-hati' },
        tidak: { teks: 'Tidak layak', kelas: 's-tidak' }
    };

    function esc(s) {
        return String(s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function hitung(data) {
        var parts = data.tglBeli.split('-');
        var beli = new Date(+parts[0], +parts[1] - 1, +parts[2]);
        var now = new Date(); now = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        var hari = Math.max(0, Math.round((now - beli) / 864e5));
        // dibeli hari ini dianggap ±6 jam, karena form hanya menyimpan tanggal
        var umurJam = hari === 0 ? 6 : hari * 24;
        var batas = (BATAS_JAM[data.jenis] || [12, 24, 72])[INDEKS_TEMPAT[data.tempat]];
        var rasio = umurJam / batas;
        var s = rasio < 0.5 ? 'layak' : (rasio < 1 ? 'hati' : 'tidak');
        return { hari: hari, status: s, tanggal: beli };
    }

    function penjelasan(data, h) {
        var nama = data.nama, tempat = NAMA_TEMPAT[data.tempat].toLowerCase();
        var umur = h.hari === 0 ? 'dibeli hari ini' : 'dibeli ' + h.hari + ' hari lalu';
        if (h.status === 'layak') return nama + ' yang disimpan di ' + tempat + ' dan ' + umur + ' masih dalam batas aman. Tetap cium dan lihat sebelum dimakan.';
        if (h.status === 'hati') return nama + ' yang disimpan di ' + tempat + ' dan ' + umur + ' sudah dekat batas daya tahan umum. Periksa dengan teliti; jika berbau asam, berlendir, atau berjamur, jangan dimakan.';
        return nama + ' yang disimpan di ' + tempat + ' dan ' + umur + ' sudah melewati batas aman. Sebaiknya dibuang, jangan dicoba dimakan.';
    }

    function langkah(h) {
        if (h.status === 'layak') return ['Simpan kembali di wadah tertutup.', 'Habiskan dalam waktu dekat.', 'Panaskan sampai benar-benar panas jika makanan berkuah atau bernasi.'];
        if (h.status === 'hati') return ['Cium dan lihat. Jika berbau asam, berlendir, atau berbuih, buang.', 'Jika tidak ada tanda itu, panaskan sampai mendidih sampai bagian tengah.', 'Habiskan hari ini dan jangan disimpan atau dipanaskan ulang lagi.'];
        return ['Buang makanan beserta wadah yang basah atau berlendir.', 'Cuci wadah dengan sabun dan air panas.', 'Jika sudah terlanjur dimakan dan muncul mual, muntah, atau diare, minum cukup air dan hubungi tenaga kesehatan bila berlanjut.'];
    }

    function buatStruk(data, premium) {
        var h = hitung(data);
        var st = STATUS[h.status];
        var tgl = h.tanggal.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
        var umur = h.hari === 0 ? 'Hari ini' : h.hari + ' hari';
        var i = 0;
        function baris(k, v) {
            return '<div class="baris ketik" style="--i:' + (i++) + '"><span>' + k + '</span><i class="titik"></i><span class="nilai">' + v + '</span></div>';
        }
        var html = '' +
            '<article class="struk" data-status="' + h.status + '">' +
            '<span class="cap ' + st.kelas + '">' + st.teks.replace(' ', '<br>') + '</span>' +
            '<h3 class="struk-judul ketik" style="--i:0">Terima kasih sudah cek dulu!</h3>' +
            '<hr class="garis-putus">' +
            baris('1x ' + esc(data.nama), 'dicek') +
            baris('Jenis', esc(NAMA_JENIS[data.jenis] || data.jenis)) +
            baris('Dibeli', esc(tgl)) +
            baris('Umur', esc(umur)) +
            baris('Disimpan', esc(NAMA_TEMPAT[data.tempat])) +
            '<hr class="garis-putus">' +
            '<div class="baris total ketik" style="--i:' + (i++) + '"><span>Status</span><i class="titik"></i><strong class="nilai ' + st.kelas + '">' + st.teks + '</strong></div>' +
            '<hr class="garis-putus">' +
            '<p class="struk-catatan ketik" style="--i:' + (i++) + '">' + esc(penjelasan(data, h)) + '</p>';

        if (premium) {
            html += '<p class="struk-langkah-judul ketik" style="--i:' + (i++) + '">Langkah yang bisa dilakukan</p><ol class="struk-langkah ketik" style="--i:' + (i++) + '">' +
                langkah(h).map(function (l) { return '<li>' + esc(l) + '</li>'; }).join('') + '</ol>';
        } else {
            html += '<p class="struk-premium-teaser ketik" style="--i:' + (i++) + '">Mau langkah penanganan? <a href="langganan.php">Lihat paket premium</a></p>';
        }
        html += '<div class="barcode" aria-hidden="true"></div>' +
            '<p class="struk-logo">FoodDetector</p>' +
            '<div class="struk-tutup"><button type="button" class="btn btn-sm" data-struk-tutup><i class="bi bi-scissors"></i> Sobek &amp; cek makanan lain</button></div>' +
            '</article>';
        return html;
    }

    $$('form[data-cek]').forEach(function (form) {
        var wrap = $(form.getAttribute('data-target'));
        if (!wrap) return;
        var jendela = $('.struk-jendela', wrap);
        var premium = form.hasAttribute('data-premium');
        var tombol = $('button[type="submit"]', form);
        var labelTombol = tombol ? tombol.innerHTML : '';
        var sibuk = false;

        function tutup(selesai) {
            if (jendela.hidden) { if (selesai) selesai(); return; }
            wrap.classList.remove('tampil');
            wrap.classList.add('menutup');
            setTimeout(function () {
                wrap.classList.remove('menutup');
                jendela.hidden = true; jendela.innerHTML = '';
                if (selesai) selesai();
            }, kurangiGerak ? 0 : 650);
        }

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (sibuk) return;
            if (!form.checkValidity()) {
                form.classList.remove('goyang'); void form.offsetWidth; form.classList.add('goyang');
                form.reportValidity();
                return;
            }
            var fd = new FormData(form);
            var data = {
                nama: (fd.get('nama') || '').toString().trim(),
                jenis: fd.get('jenis'), tglBeli: fd.get('tglBeli'), tempat: fd.get('tempat')
            };
            sibuk = true;
            if (tombol) { tombol.disabled = true; tombol.innerHTML = '<i class="bi bi-printer"></i> Mencetak struk...'; }

            tutup(function () {
                wrap.classList.add('mencetak');
                // di layar kecil, bawa printer ke tampilan
                if (window.matchMedia('(max-width: 991.98px)').matches) {
                    wrap.scrollIntoView({ behavior: kurangiGerak ? 'auto' : 'smooth', block: 'start' });
                }
                setTimeout(function () {
                    jendela.innerHTML = buatStruk(data, premium);
                    jendela.hidden = false;
                    void wrap.offsetWidth;            // paksa reflow supaya animasi mulai dari awal
                    wrap.classList.add('tampil');
                    wrap.classList.remove('mencetak');
                    if (tombol) { tombol.disabled = false; tombol.innerHTML = labelTombol; }
                    sibuk = false;
                    var cetak = $('[data-struk-tutup]', jendela);
                    if (cetak) cetak.addEventListener('click', function () {
                        tutup(function () {
                            form.scrollIntoView({ behavior: kurangiGerak ? 'auto' : 'smooth', block: 'center' });
                            var n = $('input[name="nama"]', form); if (n) { n.value = ''; n.focus({ preventScroll: true }); }
                        });
                    });
                }, kurangiGerak ? 0 : 1100);
            });
        });
    });

    /*5a. CHAT FAQ (dashboard premium)*/
    var formChat = $('#form-chat');
    if (formChat) {
        var JAWABAN = {
            'cek-tes': 'Lihat, cium, dan raba. Tanda basi: bau asam atau menyengat, lendir, berbuih, berubah warna, atau tumbuh jamur. Kalau ragu, jangan dimakan.',
            'durasi': 'Umumnya maksimal 2 jam untuk makanan matang di suhu ruang, dan 1 jam kalau cuaca sangat panas. Santan dan olahan susu lebih cepat rusak.',
            'asam': 'Sebaiknya tidak. Bau asam tanda bakteri sudah berkembang, dan memanaskan tidak selalu menghilangkan racun yang sudah terbentuk.',
            'simpan': 'Dinginkan cepat, simpan di wadah tertutup, beri tanggal, dan panaskan ulang sampai benar-benar panas. Panaskan ulang hanya sekali.',
            'akurat': 'Tidak 100%. Hasil adalah perkiraan berdasarkan jenis, tanggal beli, dan tempat simpan. Penilaian akhir tetap dengan mata dan hidungmu.'
        };
        var pilih = $('#pilih-pertanyaan'), kirim = $('#kirim-chat'), isi = $('#isi-chat');
        pilih.addEventListener('change', function () { kirim.disabled = !pilih.value; });
        formChat.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!pilih.value) return;
            var kunci = pilih.value, tanya = pilih.options[pilih.selectedIndex].text;
            pilih.selectedIndex = 0; kirim.disabled = true;
            var u = document.createElement('div'); u.className = 'pesan pesan-user'; u.textContent = tanya; isi.appendChild(u);
            var t = document.createElement('div'); t.className = 'pesan pesan-dokter mengetik'; t.innerHTML = '<i></i><i></i><i></i>'; isi.appendChild(t);
            isi.scrollTop = isi.scrollHeight;
            setTimeout(function () {
                t.className = 'pesan pesan-dokter'; t.textContent = JAWABAN[kunci] || 'Maaf, belum ada jawaban.';
                isi.scrollTop = isi.scrollHeight;
            }, kurangiGerak ? 0 : 1100);
        });
    }

    /*5b. KAMUS MAKANAN: cari + filter */
    var daftar = $('#daftar');
    if (daftar) {
        var cari = $('#cari'), filter = $('#filter'), kosong = $('#kosong');
        var jenisAktif = '';
        function terapkan() {
            var q = (cari.value || '').toLowerCase().trim(), ada = 0;
            $$('.item', daftar).forEach(function (it) {
                var cocok = (!jenisAktif || it.dataset.jenis === jenisAktif) && it.dataset.nama.indexOf(q) !== -1;
                if (cocok) {
                    ada++;
                    if (it.classList.contains('d-none')) {
                        it.classList.remove('d-none'); void it.offsetWidth;
                    }
                    it.classList.remove('menyingkir');
                } else if (!it.classList.contains('d-none')) {
                    it.classList.add('menyingkir');
                    setTimeout(function () { if (it.classList.contains('menyingkir')) it.classList.add('d-none'); }, kurangiGerak ? 0 : 300);
                }
            });
            kosong.classList.toggle('d-none', ada > 0);
        }
        cari.addEventListener('input', terapkan);
        filter.addEventListener('click', function (e) {
            var b = e.target.closest('button[data-jenis]'); if (!b) return;
            $$('button', filter).forEach(function (x) { x.classList.remove('btn-primary'); x.classList.add('btn-outline-dark'); });
            b.classList.add('btn-primary'); b.classList.remove('btn-outline-dark');
            jenisAktif = b.dataset.jenis; terapkan();
        });
    }
})();

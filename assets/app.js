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

    /* Batas waktu (shelf life) sekarang dihitung di server dari tabel shelf_lives (cek-proses.php). */

    var NAMA_JENIS = {
        karbohidrat: 'Karbohidrat', daging_merah: 'Daging merah', 
        unggas: 'Unggas', seafood: 'Ikan & seafood',
        telur: 'Telur', susu: 'Susu & olahan', 
        sayur: 'Sayuran', buah: 'Buah', 
        kedelai: 'Olahan kedelai', kuah: 'Berkuah', 
        kaleng_kemasan: 'Kaleng & kemasan', roti: 'Roti & kue', 
        bumbu: 'Bumbu', saus: 'Saus', camilan: 'Camilan', 
        frozen_food: 'Frozen food', minuman: 'Minuman'
    };
    var NAMA_TEMPAT = { ruang: 'Suhu ruang', kulkas: 'Kulkas', freezer: 'Freezer' };

    var STATUS = {
        layak: { teks: 'Masih layak', kelas: 's-layak' },
        hati: { teks: 'Hati-hati', kelas: 's-hati' },
        tidak: { teks: 'Tidak layak', kelas: 's-tidak' }
    };

    /* ---- LANGKAH PREMIUM (dari dokumen Output berbayar) ----
       {nama} nanti diganti dengan nama makanan yang diinput user. */
    var P74 = 'Panaskan {nama} dalam suhu 74° selama beberapa menit dan cek secara berkala.';
    var TUNGGU = 'Tunggu {nama} hingga hangat lalu makanan siap dimakan.';
    var DIAM5 = 'Diamkan {nama} pada suhu ruang selama 5 menit agar suhu naik secara perlahan.';
    var DIAM10 = 'Diamkan {nama} pada suhu ruang selama 10 menit agar suhu naik secara perlahan.';
    var KULKAS_PELAN = 'Pindahkan {nama} ke kulkas untuk menaikkan suhu makanan secara perlahan.';
    var KULKAS_LAMA = 'Pindahkan {nama} ke kulkas selama 8 sampai 12 jam untuk menaikkan suhu makanan secara perlahan.';
    var JANGAN_RUANG = 'Jangan biarkan {nama} di suhu ruang setelah dari freezer, karena dapat menimbulkan bakteri.';
    var TAHAN_PANAS = 'Pindahkan makanan kaleng atau kemasan ke tempat yang tahan panas supaya bisa dihangatkan.';

    var LANGKAH_LAYAK = {
        karbohidrat: {
            ruang: [P74],
            kulkas: ['Panaskan {nama} dalam suhu 74° dengan menambahkan percikan air sedikit di atas permukaan agar tidak terlalu kering, selama beberapa menit dan cek secara berkala.'],
            freezer: ['Taruh {nama} di suhu ruang supaya cair terlebih dahulu.', 'Panaskan {nama} dalam suhu 74° dengan percikan air sedikit di atas permukaan agar tidak terlalu kering, selama beberapa menit dan cek secara berkala.']
        },
        unggas: {
            ruang: ['Panaskan {nama} dalam suhu 150° selama beberapa menit dan cek secara berkala.', TUNGGU],
            kulkas: ['Keluarkan {nama} dari kulkas dan diamkan di suhu ruang selama 10 menit hingga tidak terlalu dingin.', 'Panaskan {nama} dalam suhu 150° selama beberapa menit dan cek secara berkala.', TUNGGU],
            freezer: ['Rendam {nama} dengan air dingin selama 10 menit agar lebih cepat mencair. Pastikan disimpan dalam plastik kedap air/udara.', 'Diamkan di suhu ruang selama 5 menit hingga siap dihangatkan.', 'Panaskan {nama} dalam suhu 150° selama beberapa menit dan cek secara berkala.', TUNGGU]
        },
        telur: {
            ruang: [P74, TUNGGU],
            kulkas: ['Diamkan {nama} pada suhu ruang selama 5 menit hingga tidak terlalu dingin.', P74, TUNGGU],
            freezer: [KULKAS_PELAN + ' ' + JANGAN_RUANG, 'Diamkan {nama} pada suhu ruang selama 5 menit hingga tidak terlalu dingin.', P74, TUNGGU]
        },
        sayur: {
            ruang: [P74, TUNGGU],
            kulkas: [DIAM5, P74, TUNGGU],
            freezer: [KULKAS_PELAN + ' ' + JANGAN_RUANG, P74, TUNGGU]
        },
        kedelai: {
            ruang: [P74, TUNGGU],
            kulkas: [DIAM5, P74, TUNGGU],
            freezer: [KULKAS_LAMA + ' ' + JANGAN_RUANG, P74, TUNGGU]
        },
        kaleng_kemasan: {
            ruang: [TAHAN_PANAS, P74, TUNGGU],
            kulkas: [TAHAN_PANAS, P74, TUNGGU],
            freezer: [KULKAS_LAMA + ' ' + JANGAN_RUANG, TAHAN_PANAS, P74, TUNGGU]
        },
        frozen_food: {
            ruang: [P74, TUNGGU],
            kulkas: [DIAM5, P74, TUNGGU],
            freezer: [KULKAS_PELAN, P74, TUNGGU]
        },
        daging_merah: {
            ruang: [P74, TUNGGU],
            kulkas: [DIAM5, P74, TUNGGU],
            freezer: [KULKAS_LAMA, P74, TUNGGU]
        },
        seafood: {
            ruang: [P74, TUNGGU],
            kulkas: [DIAM10, P74, TUNGGU],
            freezer: [KULKAS_PELAN, P74, TUNGGU]
        }
        // susu, buah, bumbu, kuah, roti, saus, minuman: belum ada di dokumen,
        // otomatis memakai langkah umum (langkahUmum). Tambahkan nanti dengan format yang sama.
    };

    function esc(s) {
        return String(s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function formatUmur(jam) {
        if (jam < 1) return 'kurang dari 1 jam';
        if (jam < 48) return Math.floor(jam) + ' jam';
        if (jam < 24 * 60) return Math.floor(jam / 24) + ' hari';
        return Math.floor(jam / 720) + ' bulan';
    }

    function hitung(data) {
        // hasil sudah dihitung server (data.server) dari tabel shelf_lives
        return { umurJam: data.server.jam_berlalu, status: data.server.hasil, tanggal: new Date(data.waktuBeli), tidakDisarankan: false };
    }

    function tampilError(form, pesan) {
        var el = $('.alert-server', form);
        if (!el) {
            el = document.createElement('div');
            el.className = 'alert alert-danger alert-server';
            el.setAttribute('role', 'alert');
            form.insertBefore(el, form.firstChild);
        }
        el.textContent = pesan;
    }
    function bersihError(form) { var el = $('.alert-server', form); if (el) el.remove(); }

    function penjelasan(data, h) {
        var nama = data.nama, tempat = NAMA_TEMPAT[data.tempat].toLowerCase();
        var umur = h.umurJam < 1 ? 'baru saja disimpan' : 'sudah disimpan ' + formatUmur(h.umurJam);
        if (h.tidakDisarankan) return nama + ' kurang disarankan disimpan di ' + tempat + '. Periksa kondisinya dengan teliti sebelum dikonsumsi.';
        if (h.status === 'layak') return nama + ' yang disimpan di ' + tempat + ' (' + umur + ') masih dapat dikonsumsi dan masih dapat disimpan jika belum ingin dikonsumsi.';
        if (h.status === 'hati') return nama + ' yang disimpan di ' + tempat + ' (' + umur + ') sudah memasuki waktu makanan mulai berubah. Periksa kondisi makanan dengan teliti, jika ada perubahan yang tidak enak disarankan untuk tidak dipanaskan dan tidak dikonsumsi.';
        return nama + ' yang disimpan di ' + tempat + ' (' + umur + ') sudah tidak layak dimakan karena sudah melewati batas waktu tahan makanan. Sebaiknya segera dibuang agar bau tidak menyebar dan membuat makanan lain ikut basi.';
    }

    // langkah cadangan untuk jenis yang belum ada di dokumen
    function langkahUmum(h) {
        if (h.status === 'layak') return ['Simpan kembali di wadah tertutup.', 'Habiskan dalam waktu dekat.', 'Panaskan sampai benar-benar panas jika makanan berkuah atau bernasi.'];
        if (h.status === 'hati') return ['Cium dan lihat. Jika berbau asam, berlendir, atau berbuih, buang.', 'Jika tidak ada tanda itu, panaskan sampai mendidih sampai bagian tengah.', 'Habiskan hari ini dan jangan disimpan atau dipanaskan ulang lagi.'];
        return ['Buang makanan beserta wadah yang basah atau berlendir.', 'Cuci wadah dengan sabun dan air panas.', 'Jika sudah terlanjur dimakan dan muncul mual, muntah, atau diare, minum cukup air dan hubungi tenaga kesehatan bila berlanjut.'];
    }

    function langkah(h, data) {
        var g = LANGKAH_LAYAK[data.jenis];
        if (!g) return langkahUmum(h);   // jenis yang belum ada di dokumen

        var daftar;
        if (h.tidakDisarankan) {
            daftar = ['{nama} kurang disarankan disimpan di ' + NAMA_TEMPAT[data.tempat].toLowerCase() + '. Pindahkan ke tempat simpan yang lebih sesuai (suhu ruang atau kulkas) dan habiskan secepatnya.'];
        } else if (h.status === 'tidak') {
            daftar = [
                'Bungkus {nama} yang sudah tidak layak dimakan dengan plastik atau kertas.',
                'Buang dengan rapi agar mempermudah penyortiran sampah.'
            ];
        } else if (h.status === 'hati') {
            daftar = [
                'Periksa makanan. Jika berbau asam, berlendir, berair, atau timbul jamur, bungkus dan buang.',
                'Jika tidak ada tanda berubah, lanjutkan langkah berikut:'
            ].concat(g[data.tempat] || []);
        } else {
            daftar = g[data.tempat] || [];
        }
        return daftar.map(function (l) { return l.replace(/\{nama\}/g, data.nama); });
    }

    function buatStruk(data, premium) {
        var h = hitung(data);
        var st = STATUS[h.status];
        var tgl = h.tanggal.toLocaleString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
        var umur = formatUmur(h.umurJam);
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
            baris('Mulai disimpan', esc(tgl)) +
            baris('Umur', esc(umur)) +
            baris('Disimpan', esc(NAMA_TEMPAT[data.tempat])) +
            '<hr class="garis-putus">' +
            '<div class="baris total ketik" style="--i:' + (i++) + '"><span>Status</span><i class="titik"></i><strong class="nilai ' + st.kelas + '">' + st.teks + '</strong></div>' +
            '<hr class="garis-putus">' +
            '<p class="struk-catatan ketik" style="--i:' + (i++) + '">' + esc(penjelasan(data, h)) + '</p>';

        if (premium) {
            html += '<p class="struk-langkah-judul ketik" style="--i:' + (i++) + '">Langkah yang bisa dilakukan</p><ol class="struk-langkah ketik" style="--i:' + (i++) + '">' +
                langkah(h, data).map(function (l) { return '<li>' + esc(l) + '</li>'; }).join('') + '</ol>';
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
                jenis: fd.get('jenis'), waktuBeli: fd.get('waktuBeli'), tempat: fd.get('tempat')
            };
            sibuk = true;
            if (tombol) { tombol.disabled = true; tombol.innerHTML = '<i class="bi bi-printer"></i> Mencetak struk...'; }

            bersihError(form);
            function cetakStruk() {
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
            }

            fetch('cek-proses.php', { method: 'POST', body: new FormData(form) })
                .then(function (r) { return r.json().then(function (j) { if (!r.ok || j.error) throw new Error(j.error || 'Gagal memeriksa makanan.'); return j; }); })
                .then(function (j) { data.server = j; cetakStruk(); })
                .catch(function (err) {
                    tampilError(form, err.message === 'Failed to fetch' ? 'Tidak bisa terhubung ke server.' : err.message);
                    if (tombol) { tombol.disabled = false; tombol.innerHTML = labelTombol; }
                    sibuk = false;
                });
        });
    });

    /*4b. PEMBAYARAN -> RESI (simpan ke database lewat payment-proses.php)*/
    $$('form[data-bayar]').forEach(function (form) {
        var wrap = $(form.getAttribute('data-target'));
        if (!wrap) return;
        var jendela = $('.struk-jendela', wrap);
        var tombol = $('button[type="submit"]', form);
        var labelTombol = tombol ? tombol.innerHTML : '';
        var sibuk = false;

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (sibuk) return;
            if (!form.checkValidity()) {
                form.classList.remove('goyang'); void form.offsetWidth; form.classList.add('goyang');
                form.reportValidity();
                return;
            }
            sibuk = true; bersihError(form);
            if (tombol) { tombol.disabled = true; tombol.innerHTML = '<i class="bi bi-printer"></i> Memproses...'; }
            var metodeEl = $('input[name="metode"]:checked', form);
            var metodeNama = metodeEl ? metodeEl.getAttribute('data-nama') : '';

            fetch('payment-proses.php', { method: 'POST', body: new FormData(form) })
                .then(function (r) { return r.json().then(function (j) { if (!r.ok || j.error) throw new Error(j.error || 'Pembayaran gagal.'); return j; }); })
                .then(function (j) {
                    wrap.classList.add('mencetak');
                    setTimeout(function () {
                        var i = 0;
                        function baris(k, v) {
                            return '<div class="baris ketik" style="--i:' + (i++) + '"><span>' + k + '</span><i class="titik"></i><span class="nilai">' + v + '</span></div>';
                        }
                        jendela.innerHTML = '<article class="struk" data-status="layak">' +
                            '<span class="cap s-layak">Lunas</span>' +
                            '<h3 class="struk-judul ketik" style="--i:0">Pembayaran berhasil!</h3>' +
                            '<hr class="garis-putus">' +
                            baris('No. resi', esc(j.no_resi)) +
                            baris('Paket', esc(j.paket)) +
                            baris('Metode', esc(metodeNama)) +
                            baris('Aktif sampai', esc(j.berakhir)) +
                            '<hr class="garis-putus">' +
                            '<div class="baris total ketik" style="--i:' + (i++) + '"><span>Total</span><i class="titik"></i><strong class="nilai">' + esc(j.jumlah) + '</strong></div>' +
                            '<hr class="garis-putus">' +
                            '<div class="barcode" aria-hidden="true"></div>' +
                            '<p class="struk-logo">FoodDetector</p>' +
                            '<div class="struk-tutup"><a class="btn btn-sm" href="dashboard.php"><i class="bi bi-arrow-right-circle"></i> Buka dashboard premium</a></div>' +
                            '</article>';
                        jendela.hidden = false;
                        void wrap.offsetWidth;
                        wrap.classList.add('tampil');
                        wrap.classList.remove('mencetak');
                        if (tombol) { tombol.innerHTML = 'Pembayaran selesai'; }   // tetap nonaktif supaya tidak bayar dobel
                    }, kurangiGerak ? 0 : 1100);
                })
                .catch(function (err) {
                    tampilError(form, err.message === 'Failed to fetch' ? 'Tidak bisa terhubung ke server.' : err.message);
                    if (tombol) { tombol.disabled = false; tombol.innerHTML = labelTombol; }
                    sibuk = false;
                });
        });
    });

    /*5a. CHAT FAQ (dashboard premium)*/
    var formChat = $('#form-chat');
    if (formChat) {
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
            var janji = fetch('chat-faq.php?id=' + encodeURIComponent(kunci))
                .then(function (r) { return r.json(); })
                .then(function (j) { return j.jawaban || j.error || 'Maaf, belum ada jawaban.'; })
                .catch(function () { return 'Maaf, tidak bisa terhubung ke server.'; });
            setTimeout(function () {
                janji.then(function (teks) {
                    t.className = 'pesan pesan-dokter'; t.textContent = teks;
                    isi.scrollTop = isi.scrollHeight;
                });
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
<?php
$judul = 'Dashboard';
$aktif = '';
include 'includes/header.php';

$hariIni = date('Y-m-d');
?>

<main class="container py-5">
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4" data-reveal="pop">
    <div>
      <h1 class="mb-2">Halo, Nessa</h1>
      <span class="badge badge-premium">Paket Premium</span>
    </div>
  </div>

  <div class="strip-premium p-3 mb-5 d-flex align-items-center gap-2" data-reveal="naik">
    <i class="bi bi-patch-check-fill fs-5" style="color: var(--cmb-green)"></i>
    <span class="fw-semibold">Paket Premium aktif sampai [TANGGAL]</span>
  </div>

  <div class="row g-4 g-lg-5 mb-5 justify-content-center">
    <div class="col-lg-7">
      <form id="form-cek-premium" class="cmb-card p-4" data-cek data-premium data-target="#struk-premium" data-reveal="miring" style="--rot-awal:-4deg">
        <h2 class="h5 mb-3">Cek spesifik</h2>
        <?php $pfx = 'p-'; include 'includes/opsi-makanan.php'; ?>
        <button type="submit" class="btn btn-primary w-100 btn-lg">Cek Sekarang</button>
      </form>
    </div>

    <div class="col-lg-5" data-reveal="kanan" style="--d:2">
      <div class="sticky-lg-hasil">
        <section id="struk-premium" class="struk-wrap" aria-label="Hasil spesifik" aria-live="polite" tabindex="-1">
          <div class="printer">
            <div class="printer-atas"><span>Printer struk premium</span><span class="lampu" aria-hidden="true"></span></div>
            <p class="printer-hint">Hasil spesifik beserta langkah penanganan akan keluar di sini setelah kamu menekan Cek Sekarang.</p>
            <span class="celah" aria-hidden="true"></span>
          </div>
          <div class="struk-jendela" hidden></div>
        </section>
      </div>
    </div>
  </div>

<div class="row g-4">
  <div class="col-lg-6" data-reveal="kiri">
    <div class="cmb-card-sm p-4 h-100">
      <h2 class="h5 mb-2">Riwayat cek</h2>
              <ul class="daftar-riwayat">
                      <li>
              <span><strong>Rendang</strong> <span class="chip-outline">Berkuah/santan</span></span>
              <span class="d-flex align-items-center gap-3"><span class="pill-status status-hati"><i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i> Hati-hati</span><span class="small text-muted-cmb">26 Nov 2026</span></span>
            </li>
                      <li>
              <span><strong>Opor ayam</strong> <span class="chip-outline">Berkuah/santan</span></span>
              <span class="d-flex align-items-center gap-3"><span class="pill-status status-tidak"><i class="bi bi-x-circle-fill" aria-hidden="true"></i> Tidak layak</span><span class="small text-muted-cmb">26 Nov 2026</span></span>
            </li>
                      <li>
              <span><strong>Soto ayam</strong> <span class="chip-outline">Lauk biasa</span></span>
              <span class="d-flex align-items-center gap-3"><span class="pill-status status-hati"><i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i> Hati-hati</span><span class="small text-muted-cmb">26 Nov 2026</span></span>
            </li>
                      <li>
              <span><strong>Keripik singkong</strong> <span class="chip-outline">Snack</span></span>
              <span class="d-flex align-items-center gap-3"><span class="pill-status status-layak"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Masih layak</span><span class="small text-muted-cmb">26 Nov 2026</span></span>
            </li>
                      <li>
              <span><strong>Sayur asem</strong> <span class="chip-outline">Sayur-mayur</span></span>
              <span class="d-flex align-items-center gap-3"><span class="pill-status status-layak"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Masih layak</span><span class="small text-muted-cmb">26 Nov 2026</span></span>
            </li>
                  </ul>
          </div>
  </div>

  <div class="col-lg-6" data-reveal="kanan" style="--d:1">
    <section id="chat" aria-label="Dokter pribadi">
      <h2 class="h5 mb-3"><i class="bi bi-chat-dots"></i> FAQ Chatbox</h2>
      <div class="chat-ponsel">

    
      <header class="chat-header">
        <span class="avatar-dokter" aria-hidden="true"><i class="bi bi-person-fill"></i></span>
        <div class="flex-grow-1">
          <p class="mb-0 fw-bold">Dokter pribadi</p>
        </div>
      </header>

      <div id="isi-chat" class="chat-isi" aria-live="polite">
        <div class="pesan pesan-dokter">
          Halo! Silahkan pilih pertanyaan di bawah ini, nanti saya jawab di sini.
        </div>
      </div>

        <div class="chat-input-kunci">
        <form id="form-chat" class="chat-input-pilih">
        <label for="pilih-pertanyaan" class="visually-hidden">Pilih pertanyaan untuk dokter</label>
        <select id="pilih-pertanyaan" class="form-select" required>
            <option value="" selected disabled>Pilih pertanyaan...</option>
            <option value="cek-tes">bagaimana cara mengetahui makanan sudah basi?</option>
            <option value="durasi">berapa lama makanan boleh di suhu ruang?</option>
            <option value="asam">apakah makanan berbau sedikit asam boleh dimakan jika dipanaskan?</option>
            <option value="simpan">bagaimana menyimpan makanan sisa dengan baik?</option>
            <option value="akurat">apakah hasil food detector 100% akurat?</option>
            </select>
        <button type="submit" id="kirim-chat" class="tombol-kirim" aria-label="Kirim pertanyaan" disabled>
            <i class="bi bi-send-fill"></i>
        </button>
        </form>
    </div>
      </div>
      <p class="footer-note text-center mt-3 mb-0">Untuk keluhan berat (muntah terus, demam tinggi, sesak, dehidrasi), segera ke fasilitas kesehatan terdekat.</p>
    </section>
  </div>
</div>
</main>

<?php include 'includes/footer.php'; ?>

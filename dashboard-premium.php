<?php
require 'includes/db.php';
wajib_login();
$sampai = premium_sampai($pdo, user_id());
if (!$sampai) { header('Location: dashboard-gratis.php'); exit; }

$riwayat = ambil_riwayat($pdo, user_id(), 5);
$faqList = $pdo->query("SELECT faq_id, pertanyaan FROM faq ORDER BY faq_id")->fetchAll();

$judul = 'Dashboard';
$aktif = '';
include 'includes/header.php';

$hariIni = date('Y-m-d');
?>

<main class="container py-5">
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4" data-reveal="pop">
    <div>
      <h1 class="mb-2">Halo, <?= e($_SESSION['nama'] ?? '') ?></h1>
      <span class="badge badge-premium">Paket Premium</span>
    </div>
  </div>

  <div class="strip-premium p-3 mb-5 d-flex align-items-center gap-2" data-reveal="naik">
    <i class="bi bi-patch-check-fill fs-5" style="color: var(--cmb-green)"></i>
    <span class="fw-semibold">Paket Premium aktif sampai <?= e(tgl_indo($sampai)) ?></span>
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
<?php if ($riwayat): ?>
        <ul class="daftar-riwayat">
          <?php foreach ($riwayat as $r) echo baris_riwayat($r); ?>
        </ul>
      <?php else: ?>
        <p class="text-muted-cmb">Belum ada riwayat cek.</p>
      <?php endif; ?>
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
            <?php foreach ($faqList as $f): ?>
            <option value="<?= (int)$f['faq_id'] ?>"><?= e($f['pertanyaan']) ?></option>
            <?php endforeach; ?>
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

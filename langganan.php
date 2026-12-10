<?php
require 'includes/db.php';
$plans = $pdo->query("SELECT plan_id, nama_paket, harga FROM subscription_plans ORDER BY plan_id")->fetchAll();
$tujuan = ['1' => 'bulan', '2' => 'tahun'];
$per    = ['1' => 'bulan', '2' => 'tahun'];
$judul = 'Berlangganan';
$aktif = 'langganan';
include 'includes/header.php';
?>

<main class="container py-5">
  <div class="judul-kotak" data-reveal="pop">
    <h1>Pilih paket yang pas</h1>
    <p class="fs-5 mb-0 mx-auto" style="max-width: 540px">Mulai gratis. Naik ke premium kalau kamu butuh penjelasan yang lebih spesifik dan konsultasi dokter pribadi.</p>
  </div>

  <div class="row g-4 justify-content-center mx-auto" style="max-width: 880px">
    <div class="col-lg-4" data-reveal="miring" style="--rot-awal:-6deg">
      <section class="cmb-card p-4 h-100 d-flex flex-column">
        <h2 class="h4">Gratis</h2>
        <p class="display-6 fw-bold mb-4">Rp0</p>
        <a href="cekform.php" class="btn btn-outline-dark btn-lg mt-auto">Pakai gratis</a>
      </section>
    </div>

    <?php foreach ($plans as $i => $p):
      $kode = $tujuan[$p['plan_id']] ?? 'bulan';
      $href = user_id() ? 'payment.php?paket=' . $kode : 'register.php'; ?>
    <div class="col-lg-4" data-reveal="miring" style="--d:<?= ($i + 1) * 2 ?>; --rot-awal:<?= $i % 2 ? '-4' : '4' ?>deg">
      <section class="cmb-card plan-premium p-4 h-100 d-flex flex-column">
        <span class="plan-badge">Paling lengkap</span>
        <h2 class="h4">Premium</h2>
        <p class="display-6 fw-bold mb-4"><?= e(rupiah($p['harga'])) ?><span class="fs-6 fw-semibold text-muted-cmb"> / <?= e($per[$p['plan_id']] ?? '') ?></span></p>
        <a href="<?= $href ?>" class="btn btn-primary btn-lg mt-auto"><?= user_id() ? 'Pilih paket ini' : 'Daftar untuk berlangganan' ?></a>
      </section>
    </div>
    <?php endforeach; ?>
  </div>

  <p class="text-center footer-note mt-4">Setelah mendaftar dan berlangganan, kamu masuk ke dashboard untuk memakai fitur premium.</p>
</main>

<?php include 'includes/footer.php'; ?>

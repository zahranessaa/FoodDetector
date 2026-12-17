<?php
require 'includes/db.php';
wajib_login();
if (premium_sampai($pdo, user_id())) { header('Location: dashboard-premium.php'); exit; }

$riwayat = ambil_riwayat($pdo, user_id(), 4);
$judul = 'Dashboard';
$aktif = '';
include 'includes/header.php';
?>

<main class="container py-5">
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-5" data-reveal="pop">
    <div>
      <h1 class="mb-2">Halo, <?= e($_SESSION['nama'] ?? '') ?></h1>
      <span class="badge badge-gratis">Paket Gratis</span>
    </div>
    <a class="btn btn-outline-dark btn-sm" href="logout.php">Keluar</a>
  </div>

  <div class="kartu-hijau p-4 mb-5" data-reveal="kiri">
    <p class="mb-1 fw-bold opacity-75">Paket kamu</p>
    <p class="h3 mb-2">Gratis</p>
    <p class="mb-3 opacity-90">Naik ke premium untuk foto makanan, langkah penanganan, dan dokter AI pribadi.</p>
    <a href="langganan.php" class="btn btn-light">Upgrade</a>
  </div>

  <div class="cmb-card-sm p-4 mb-5" data-reveal="naik">
    <h2 class="h5 mb-2">Riwayat cek terakhir</h2>
    <?php if ($riwayat): ?>
      <ul class="daftar-riwayat">
        <?php foreach ($riwayat as $r) echo baris_riwayat($r); ?>
      </ul>
    <?php else: ?>
      <p class="text-muted-cmb">Belum ada riwayat. <a href="cekform.php" class="fw-bold">Cek makanan pertamamu</a>.</p>
    <?php endif; ?>
    <a href="ensiklopedia.php" class="fw-bold text-decoration-none">Lihat semua di Ensiklopedia <i class="bi bi-arrow-right"></i></a>
  </div>

  <h2 class="h3 mb-4 text-center judul-kuning" data-reveal="pop">Fitur premium</h2>
  <div class="row g-4 mb-5 justify-content-center">
    <div class="col-md-6" data-reveal="miring" style="--rot-awal:-6deg">
      <div class="fitur-terkunci p-4 h-100 text-center">
        <i class="bi bi-list-check fs-2"></i>
        <p class="fw-bold mt-2 mb-1">Langkah yang bisa dilakukan</p>
        <span class="small text-muted-cmb"><i class="bi bi-lock-fill"></i> Khusus premium</span>
      </div>
    </div>
    <div class="col-md-6" data-reveal="miring" style="--d:2; --rot-awal:6deg">
      <div class="fitur-terkunci p-4 h-100 text-center">
        <i class="bi bi-chat-dots fs-2"></i>
        <p class="fw-bold mt-2 mb-1">Chatbox</p>
        <span class="small text-muted-cmb"><i class="bi bi-lock-fill"></i> Khusus premium</span>
      </div>
    </div>
  </div>

  <div class="upsell p-4 d-flex flex-wrap align-items-center justify-content-between gap-3" data-reveal="naik">
    <h3 class="h5 mb-0">Buka semua fitur premium</h3>
    <a href="langganan.php" class="btn btn-dark">Lihat paket</a>
  </div>
</main>

<?php include 'includes/footer.php'; ?>

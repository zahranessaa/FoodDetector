<?php
require 'includes/db.php';
wajib_login();

// File kunci Midtrans tidak ada di GitHub (sengaja, supaya kunci tidak bocor).
$cfg = __DIR__ . '/includes/midtrans-config.php';
if (!is_file($cfg)) {
    exit('File includes/midtrans-config.php belum ada. Minta filenya dari temanmu (lewat WhatsApp, bukan GitHub).');
}
require_once $cfg;

$planMap = ['bulan' => 1, 'tahun' => 2];
$kodePaket = $_GET['paket'] ?? '';
if (!isset($planMap[$kodePaket])) {
    header('Location: langganan.php');
    exit;
}
$st = $pdo->prepare("SELECT * FROM subscription_plans WHERE plan_id = ?");
$st->execute([$planMap[$kodePaket]]);
$plan = $st->fetch();
if (!$plan) { header('Location: langganan.php'); exit; }
$paket = [
  'nama'  => 'Premium ' . $plan['nama_paket'],
  'harga' => rupiah($plan['harga']),
  'per'   => $kodePaket,
];

$u = $pdo->prepare("SELECT nama, email FROM users WHERE user_id = ?");
$u->execute([user_id()]);
$akun = $u->fetch();

$judul = 'Payment';
$aktif = 'langganan';
include 'includes/header.php';
?>

<main class="container py-5">

  <div class="judul-kotak" data-reveal="pop">
    <h1>Payment</h1>
    <p class="fs-5 mb-0">
      Periksa paket pilihanmu, lalu tekan Bayar Sekarang untuk memilih metode pembayaran.
    </p>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-7 col-xl-6">

      
      <form id="form-bayar" class="cmb-card p-4" data-midtrans data-reveal="miring" style="--rot-awal:-4deg">

        <div class="paket-dipilih mb-4">
          <input type="hidden" name="paket" value="<?= e($kodePaket) ?>">
          <span class="form-label d-block mb-1">Paket yang kamu pilih</span>
          <div class="d-flex justify-content-between align-items-center gap-3">
            <strong class="fs-5"><?= e($paket['nama']) ?></strong>
            <span class="fw-bold"><?= e($paket['harga']) ?> / <?= e($paket['per']) ?></span>
          </div>
          <a href="langganan.php" class="small fw-bold">Ganti paket</a>
        </div>

        <div class="mb-4">
          <span class="form-label d-block mb-1">Atas nama</span>
          <div class="fw-semibold"><?= e($akun['nama'] ?? '') ?></div>
          <div class="small text-muted-cmb"><?= e($akun['email'] ?? '') ?></div>
        </div>

        <p class="small text-muted-cmb mb-4">
          Metode pembayaran (transfer bank, e-wallet, QRIS, atau kartu) dipilih di jendela yang muncul setelah kamu menekan tombol di bawah.
        </p>

        <button type="submit" id="btn-bayar" class="btn btn-primary btn-lg w-100">Bayar Sekarang</button>
        <div id="pesan-bayar" role="status" aria-live="polite" hidden></div>
      </form>

      <p class="text-center footer-note mt-4">Mode uji (Sandbox Midtrans): tidak ada uang asli yang diproses.</p>

    </div>
  </div>
</main>


<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?= e(MIDTRANS_CLIENT_KEY) ?>"></script>
<script src="assets/bayar.js"></script>

<?php include 'includes/footer.php'; ?>
<?php
require 'includes/db.php';
wajib_login();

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
  'bulan' => $kodePaket === 'tahun' ? 12 : 1,
];

$u = $pdo->prepare("SELECT nama, email FROM users WHERE user_id = ?");
$u->execute([user_id()]);
$akun = $u->fetch();

$judul = 'Payment';
$aktif = 'langganan';
include 'includes/header.php';

$metodeList = [
  'transfer' => ['Transfer bank',   'bi-bank'],
  'ewallet'  => ['E-wallet',        'bi-wallet2'],
  'qris'     => ['QRIS',            'bi-qr-code'],
  'kartu'    => ['Kartu kredit/debit', 'bi-credit-card'],
];
?>

<main class="container py-5">

  <div class="judul-kotak" data-reveal="pop">
    <h1>Payment</h1>
    <p class="fs-5 mb-0">
      Periksa paket pilihanmu, isi data, dan pilih metode pembayaran. Resinya keluar dari printer.
    </p>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-7 col-xl-6">

      <!-- FORM PEMBAYARAN -->
      <form id="form-bayar" class="cmb-card p-4" data-bayar data-target="#struk-bayar" data-reveal="miring" style="--rot-awal:-4deg">

        <!-- Paket sudah dipilih di halaman Berlangganan, jadi hanya ditampilkan (tidak bisa diubah di sini) -->
        <div class="paket-dipilih mb-4">
          <input type="hidden" name="paket" value="<?= htmlspecialchars($kodePaket) ?>"
                 data-nama="<?= htmlspecialchars($paket['nama']) ?>" data-harga="<?= htmlspecialchars($paket['harga']) ?>"
                 data-bulan="<?= $paket['bulan'] ?>">
          <span class="form-label d-block mb-1">Paket yang kamu pilih</span>
          <div class="d-flex justify-content-between align-items-center gap-3">
            <strong class="fs-5"><?= htmlspecialchars($paket['nama']) ?></strong>
            <span class="fw-bold"><?= htmlspecialchars($paket['harga']) ?> / <?= $paket['per'] ?></span>
          </div>
          <a href="langganan.php" class="small fw-bold">Ganti paket</a>
        </div>

        <div class="mb-4">
          <label for="nama" class="form-label">Nama lengkap</label>
          <input id="nama" name="nama" type="text" class="form-control" maxlength="100" placeholder="nama sesuai akun" autocomplete="name" value="<?= e($akun['nama'] ?? '') ?>" required>
        </div>

        <div class="mb-4">
          <label for="email" class="form-label">Email</label>
          <input id="email" name="email" type="email" class="form-control" maxlength="120" placeholder="nama@email.com" autocomplete="email" value="<?= e($akun['email'] ?? '') ?>" required>
        </div>

        <fieldset class="mb-4 opsi opsi-bayar">
          <legend class="form-label">Metode pembayaran</legend>
          <div class="row g-2">
            <?php $n = 0; foreach ($metodeList as $kode => [$label, $ikon]): $n++; ?>
              <div class="col-sm-6">
                <input type="radio" class="btn-check" name="metode" id="b<?= $n ?>" value="<?= $kode ?>"
                       data-nama="<?= htmlspecialchars($label) ?>" <?= $n === 1 ? 'checked' : '' ?>>
                <label class="btn" for="b<?= $n ?>"><i class="bi <?= $ikon ?>"></i> <?= htmlspecialchars($label) ?></label>
              </div>
            <?php endforeach; ?>
          </div>
        </fieldset>

        <button type="submit" id="btn-bayar" class="btn btn-primary btn-lg w-100">Bayar Sekarang</button>
      </form>

      <!-- PRINTER + RESI (muncul tepat di bawah form setelah tombol diklik) -->
      <div class="hasil-bawah mt-5" data-reveal="naik" style="--d:1">
        <section id="struk-bayar" class="struk-wrap" aria-label="Resi pembayaran" aria-live="polite">
          <div class="printer">
            <div class="printer-atas"><span>Printer resi</span><span class="lampu" aria-hidden="true"></span></div>
            <p class="printer-hint">Resi pembayaran akan keluar di sini setelah kamu menekan Bayar Sekarang.</p>
            <span class="celah" aria-hidden="true"></span>
          </div>
          <div class="struk-jendela" hidden></div>
        </section>

        <p class="text-center footer-note mt-4">Ini simulasi pembayaran. Belum ada uang yang diproses dan belum terhubung ke payment gateway sungguhan.</p>
      </div>

    </div>
  </div>
</main>

<?php include 'includes/footer.php'; ?>

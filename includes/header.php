<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$namaUser = $_SESSION['nama'] ?? null;
$aktif    = $aktif ?? '';
$adalahDokter = ($_SESSION['role'] ?? '') === 'dokter';

function navAktif(string $nama, string $aktif): string
{
    return $nama === $aktif ? ' active' : '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($judul) ?> | Food Detector (PBP UAS Project TI 2025 D)</title>
  <script>document.documentElement.classList.add('js');</script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Chango&family=Rubik:wght@400;500;600;700;800&family=Share+Tech+Mono&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="assets/style.css?v=<?= filemtime(__DIR__ . '/../assets/style.css') ?>" rel="stylesheet">
</head>
<body>

<div class="bar-scroll" aria-hidden="true"><span id="bar-scroll"></span></div>

<nav class="navbar navbar-expand-md sticky-top" id="navbar">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      SafeBite
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
            aria-controls="menu" aria-expanded="false" aria-label="Buka menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">

      <?php if (!$adalahDokter): ?>
      <ul class="navbar-nav mx-md-auto">
        <li class="nav-item"><a class="nav-link<?= navAktif('cek', $aktif) ?>" href="cekform.php">Check Now</a></li>
        <li class="nav-item"><a class="nav-link<?= navAktif('ensiklopedia', $aktif) ?>" href="ensiklopedia.php">Food Dictionary</a></li>
        <li class="nav-item"><a class="nav-link<?= navAktif('langganan', $aktif) ?>" href="langganan.php">Berlangganan</a></li>
      </ul>
      <?php endif; ?>

      <div class="d-flex flex-wrap gap-2 mt-3 mt-md-0<?= $adalahDokter ? ' ms-md-auto' : '' ?>">
        <?php if ($namaUser): ?>
          <?php if (!$adalahDokter): ?>
            <a class="btn btn-primary" href="dashboard.php">Dashboard</a>
          <?php endif; ?>
          <a class="btn btn-primary" href="logout.php">Keluar</a>
        <?php else: ?>
          <a class="btn btn-primary" href="login.php">Masuk</a>
          <a class="btn btn-primary" href="register.php">Daftar</a>
        <?php endif; ?>
      </div>

    </div>
  </div>
</nav>
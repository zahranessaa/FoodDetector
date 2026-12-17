<?php $footerDokter = ($_SESSION['role'] ?? '') === 'dokter'; ?>
<footer class="footer-air">
  <svg class="ombak" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
    <path d="M0,60 C180,0 360,120 540,60 C720,0 900,120 1080,60 C1260,0 1350,40 1440,70 L1440,0 L0,0 Z"></path>
  </svg>
  <div class="container text-center footer-isi">
    <p class="footer-merek mb-2">SafeBite</p>
    <p class="<?= $footerDokter ? 'mb-4' : 'mb-3' ?>">Cek dulu sebelum makan sisa semalam.</p>

    <?php if (!$footerDokter): ?>
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
      <a href="cekform.php" class="btn btn-primary btn-sm">Check Now</a>
      <a href="ensiklopedia.php" class="btn btn-outline-dark btn-sm">Food Dictionary</a>
      <a href="langganan.php" class="btn btn-outline-dark btn-sm">Berlangganan</a>
    </div>
    <?php endif; ?>

    <p class="footer-note mb-0">PBP UAS Project TI 2025 D</p>
  </div>
</footer>

<script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/app.js"></script>
</body>
</html>
<?php
$judul = 'Beranda';
$aktif = '';
include 'includes/header.php';
?>

<!--SLICE 1 (gambar dalam frame) -->
<section class="slice-awal">
  <div class="container">
    <figure class="frame-slice" data-reveal="pop">
      <img src="Slice 1.png">
    </figure>
  </div>
</section>

<!-- HERO: "Masih layak dimakan?"-->
<header class="hero-kanvas">

  <h1 class="judul-raksasa" data-pecah>Masihkah layak untuk dimakan?</h1>
  <div class="hero-ruang" aria-hidden="true"></div>
  <p class="hero-sub">Isi nama, jenis, tanggal beli, dan tempat simpan. Kamu langsung tahu makanannya masih aman atau harus dibuang.</p>
  <a href="cekform.php" class="btn btn-primary btn-lg px-5">Cek sekarang</a>
</header>

<!--PITA BERJALAN (bergeser mengikuti scroll) -->
<div class="pita" aria-hidden="true">
  <div class="pita-isi">
    <span>lihat dulu</span><span>cek dulu</span><span>baru makan</span>
    <span>lihat dulu</span><span>cek dulu</span><span>baru makan</span>
  </div>
</div>

<!--CARA KERJA-->
<section class="bagian">
  <div class="container">
    <h2 class="bagian-judul" data-reveal="pop">Cara kerjanya</h2>
    <div class="row g-5">
      <div class="col-md-4">
        <div class="cmb-card langkah" data-reveal="miring" style="--d:0; --rot-awal:-10deg">
          <span class="nomor-langkah">1</span>
          <h3 class="h5">Isi data makanan</h3>
          <p class="text-muted-cmb mb-0">Nama makanan, jenis, tanggal beli, dan tempat penyimpanan.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="cmb-card langkah" data-reveal="miring" style="--d:2; --rot-awal:6deg">
          <span class="nomor-langkah">2</span>
          <h3 class="h5">Baca struknya</h3>
          <p class="text-muted-cmb mb-0">Hasil berupa penjelasan apakah makanan masih bisa dimakan atau tidak.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="cmb-card langkah" data-reveal="miring" style="--d:4; --rot-awal:-6deg">
          <span class="nomor-langkah">3</span>
          <h3 class="h5">Naik ke premium</h3>
          <p class="text-muted-cmb mb-0">Kirim form, dapat langkah yang bisa dilakukan, dan konsultasi dokter pribadi.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- AJAKAN PREMIUM -->
<section class="bagian bagian-premium">
  <div class="container">
    <div class="cmb-card text-center">
      <div class="promo-isi mx-auto" data-reveal="pop">
        <h2 class="h3 mb-3">Butuh penjelasan yang lebih spesifik?</h2>
        <p class="text-muted-cmb mb-4">Daftar dan berlangganan untuk mendapat langkah penanganan, dan berkonsultasi dengan dokter pribadi dari dashboard.</p>
        <a href="langganan.php" class="btn btn-dark btn-lg px-4">Berlangganan</a>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

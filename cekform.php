<?php
$judul = 'Check Now';
$aktif = 'cek';
include 'includes/header.php';

$hariIni = date('Y-m-d');
?>

<main class="container py-5">

  <div class="judul-kotak" data-reveal="pop">
    <h1>Check Now</h1>
    <p class="fs-5 mb-0">
      Isi data di bawah, lalu tekan Cek Sekarang. Struknya keluar dari printer.
    </p>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-7 col-xl-6">

      <!-- FORM (di tengah) -->
      <form id="form-cek" class="cmb-card p-4" data-cek data-target="#struk-cek" data-reveal="miring" style="--rot-awal:-4deg">
        <?php include 'includes/opsi-makanan.php'; ?>
        <button type="submit" id="btn-cek" class="btn btn-primary btn-lg w-100">Cek Sekarang</button>
      </form>

      <!-- PRINTER + STRUK (hasil muncul tepat di bawah form setelah tombol diklik) -->
      <div class="hasil-bawah mt-5" data-reveal="naik" style="--d:1">
        <section id="struk-cek" class="struk-wrap" aria-label="Hasil pengecekan" aria-live="polite">
          <div class="printer">
            <div class="printer-atas"><span>Hasil akan keluar di sini setelah kamu menekan Cek Sekarang.</span><span class="lampu" aria-hidden="true"></span></div>
            <span class="celah" aria-hidden="true"></span>
          </div>
          <div class="struk-jendela" hidden></div>
        </section>

        <aside class="upsell p-4 mt-4">
          <h3 class="h5">Mau penjelasan yang lebih spesifik?</h3>
          <p class="mb-3">Kirim foto makanan, dapatkan langkah yang bisa dilakukan, dan konsultasi dengan dokter pribadi.</p>
          <a href="langganan.php" class="btn btn-dark">Lihat paket premium</a>
        </aside>
      </div>

    </div>
  </div>
</main>

<?php include 'includes/footer.php'; ?>

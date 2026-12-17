<?php
require 'includes/db.php';
wajib_login();

$st = $pdo->prepare("SELECT role FROM users WHERE user_id = ?");
$st->execute([user_id()]);
if ($st->fetchColumn() !== 'dokter') { header('Location: index.php'); exit; }

require 'includes/chat-dokter.php';

/* ============================================================
   TAMPILAN HALAMAN
   ============================================================ */
$pasienId   = (int)($_GET['pasien'] ?? 0);
$pasienNama = wa_boleh($pdo, $pasienId) ? wa_nama($pdo, $pasienId) : '';
if ($pasienNama === '') $pasienId = 0;
$kontak = wa_kontak($pdo);

$judul = 'Dokter';
$aktif = '';
include 'includes/header.php';
?>

<main class="container py-5">
  <div class="alert alert-warning">Silakan jawab apa yang ditanyakan dari para pelanggan terhormat.</div>

  <div id="wa" class="wa<?= $pasienId ? ' ada-chat' : '' ?>" data-csrf="<?= e($_SESSION['csrf']) ?>" data-pasien="<?= $pasienId ?>" data-nama="<?= e($pasienNama) ?>">

    <!-- KIRI: kontak pelanggan -->
    <aside class="wa-kontak" aria-label="Kontak pelanggan">
      <div class="wa-kontak-atas">
        <h2 class="h5"><i class="bi bi-people-fill"></i> Pelanggan premium</h2>
        <label for="wa-cari" class="visually-hidden">Cari pelanggan</label>
        <input id="wa-cari" type="search" class="form-control form-control-sm" placeholder="Cari pelanggan..." autocomplete="off">
      </div>
      <div id="wa-daftar" class="wa-daftar"><?= wa_html_kontak($kontak, $pasienId) ?></div>
    </aside>

    <!-- KANAN: isi chat dengan satu pelanggan -->
    <section class="wa-chat" aria-label="Isi chat">
      <div id="wa-kosong" class="wa-kosong"<?= $pasienId ? ' hidden' : '' ?>>
        <i class="bi bi-chat-dots" aria-hidden="true"></i>
        <p class="fw-bold mb-0">Pilih pelanggan di sebelah kiri</p>
        <p class="mb-0">Percakapan akan tampil di sini.</p>
      </div>

      <div id="wa-panel" class="wa-panel"<?= $pasienId ? '' : ' hidden' ?>>
        <header class="chat-header">
          <a href="dokter.php" id="wa-kembali" class="wa-kembali" aria-label="Kembali ke daftar pelanggan"><i class="bi bi-arrow-left"></i></a>
          <span id="wa-avatar-aktif" class="wa-avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($pasienNama, 0, 1))) ?></span>
          <div class="flex-grow-1" style="min-width:0">
            <p id="wa-nama-aktif" class="mb-0 fw-bold text-truncate"><?= e($pasienNama) ?></p>
            <small id="wa-status-aktif" class="opacity-75"></small>
          </div>
        </header>

        <div id="isi-chat" class="chat-isi memuat" aria-live="polite"></div>

        <div class="chat-input-kunci">
          <form id="form-chat-dokter" class="chat-input-pilih" autocomplete="off">
            <label for="teks-chat" class="visually-hidden">Tulis balasan untuk pelanggan</label>
            <textarea id="teks-chat" class="form-control wa-ketik" rows="1" maxlength="1000" placeholder="Tulis balasan..." required></textarea>
            <button type="submit" id="kirim-chat-dokter" class="tombol-kirim" aria-label="Kirim balasan" disabled>
              <i class="bi bi-send-fill"></i>
            </button>
          </form>
        </div>
      </div>
    </section>
  </div>
</main>

<script src="assets/chat-dokter.js?v=<?= filemtime(__DIR__ . '/assets/chat-dokter.js') ?>"></script>

<?php include 'includes/footer.php'; ?>
<?php
require 'includes/db.php';
wajib_login();

// Hanya akun dokter yang boleh masuk
$st = $pdo->prepare("SELECT role FROM users WHERE user_id = ?");
$st->execute([user_id()]);
if ($st->fetchColumn() !== 'dokter') { header('Location: index.php'); exit; }

if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
$id = (int)($_GET['id'] ?? 0);

// Simpan jawaban
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) exit('Permintaan tidak valid.');
    $isi = trim($_POST['isi'] ?? '');
    $cek = $pdo->prepare("SELECT 1 FROM chat_sessions WHERE session_id = ? AND status <> 'selesai'");
    $cek->execute([$id]);
    if ($isi !== '' && $cek->fetchColumn()) {
        $pdo->prepare("INSERT INTO chat_messages (session_id, peran, isi) VALUES (?, 'dokter', ?)")
            ->execute([$id, $isi]);
        $pdo->prepare("UPDATE chat_sessions SET status = 'dijawab' WHERE session_id = ?")
            ->execute([$id]);
    }
    header("Location: dokter.php?id=$id");
    exit;
}

$daftar = $pdo->query("SELECT s.session_id, s.judul, s.status, u.nama
                       FROM chat_sessions s JOIN users u ON u.user_id = s.user_id
                       ORDER BY s.status = 'menunggu' DESC, s.created_at DESC")->fetchAll();

$st = $pdo->prepare("SELECT peran, isi, created_at FROM chat_messages WHERE session_id = ? ORDER BY message_id");
$st->execute([$id]);
$pesan = $st->fetchAll();

$judul = 'Dokter';
$aktif = '';
include 'includes/header.php';
?>

<main class="container py-5">
  <div class="alert alert-warning">Simulasi proyek kuliah. Penjawab bukan dokter sungguhan.</div>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="cmb-card p-3">
        <h2 class="h5">Pertanyaan masuk</h2>
        <?php if (!$daftar): ?><p class="mb-0">Belum ada pertanyaan.</p><?php endif; ?>
        <?php foreach ($daftar as $s): ?>
          <a class="d-block py-2 border-bottom" href="dokter.php?id=<?= (int)$s['session_id'] ?>">
            <strong><?= e($s['judul']) ?></strong><br>
            <small><?= e($s['nama']) ?> · <?= e($s['status']) ?></small>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="col-md-8">
      <div class="cmb-card p-4">
        <?php if (!$pesan): ?>
          <p class="mb-0">Pilih pertanyaan di sebelah kiri.</p>
        <?php else: ?>
          <?php foreach ($pesan as $p): ?>
            <p><strong><?= $p['peran'] === 'dokter' ? 'Dokter' : 'User' ?>:</strong><br>
               <?= nl2br(e($p['isi'])) ?></p>
          <?php endforeach; ?>
          <form method="post" action="dokter.php?id=<?= $id ?>">
            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
            <textarea name="isi" class="form-control mb-3" rows="4" placeholder="Tulis jawaban" required></textarea>
            <button class="btn btn-primary">Kirim jawaban</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</main>

<?php include 'includes/footer.php'; ?>
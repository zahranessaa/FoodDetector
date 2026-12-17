<?php
require 'includes/db.php';

if (user_id()) {
    if (($_SESSION['role'] ?? '') === 'dokter') { header('Location: dokter.php'); exit; }
    header('Location: ' . (premium_sampai($pdo, user_id()) ? 'dashboard-premium.php' : 'dashboard-gratis.php'));
    exit;
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass  = $_POST['password'] ?? '';
    $st = $pdo->prepare("SELECT user_id, nama, password_hash, role FROM users WHERE email = ?");
    $st->execute([$email]);
    $u = $st->fetch();
    if ($u && password_verify($pass, $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$u['user_id'];
        $_SESSION['nama']    = $u['nama'];
        $_SESSION['role']    = $u['role'];

        if ($u['role'] === 'dokter') { header('Location: dokter.php'); exit; }

        header('Location: ' . (premium_sampai($pdo, (int)$u['user_id']) ? 'dashboard-premium.php' : 'dashboard-gratis.php'));
        exit;
    }
    $error = 'Email atau kata sandi salah.';
}

$judul = 'Masuk';
$aktif = '';
include 'includes/header.php';
?>

<main class="container py-5" style="max-width: 480px">
  <div class="judul-kotak" data-reveal="pop">
    <h1>Masuk</h1>
    <p class="mb-0">Masuk untuk memakai dashboard premium.</p>
  </div>

  <form method="post" action="login.php" class="cmb-card p-4" novalidate data-reveal="miring">
    <?php if ($error): ?>
      <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="mb-3">
      <label for="email" class="form-label">Email</label>
      <input id="email" name="email" type="email" class="form-control" placeholder="nama@email.com" autocomplete="email" value="<?= e($_POST['email'] ?? '') ?>" required>
    </div>
    <div class="mb-4">
      <label for="password" class="form-label">Kata sandi</label>
      <input id="password" name="password" type="password" class="form-control" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
    </div>
    <button type="submit" class="btn btn-primary btn-lg w-100">Masuk</button>
  </form>

  <p class="text-center mt-3">Belum punya akun? <a href="register.php" class="fw-bold">Daftar</a></p>
</main>

<?php include 'includes/footer.php'; ?>
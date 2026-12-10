<?php
require 'includes/db.php';
if (user_id()) { header('Location: dashboard-gratis.php'); exit; }

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim($_POST['nama'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass  = $_POST['password'] ?? '';

    if ($nama === '' || mb_strlen($nama) > 100)           $error = 'Nama wajib diisi (maksimal 100 karakter).';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))   $error = 'Format email tidak valid.';
    elseif (strlen($pass) < 8)                            $error = 'Kata sandi minimal 8 karakter.';
    else {
        $cek = $pdo->prepare("SELECT 1 FROM users WHERE email = ?");
        $cek->execute([$email]);
        if ($cek->fetch()) {
            $error = 'Email sudah terdaftar. Silakan masuk.';
        } else {
            $pdo->prepare("INSERT INTO users (nama, email, password_hash) VALUES (?, ?, ?)")
                ->execute([$nama, $email, password_hash($pass, PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$pdo->lastInsertId();
            $_SESSION['nama']    = $nama;
            header('Location: dashboard-gratis.php');
            exit;
        }
    }
}

$judul = 'Daftar';
$aktif = '';
include 'includes/header.php';
?>

<main class="container py-5" style="max-width: 480px">
  <div class="judul-kotak" data-reveal="pop">
    <h1>Buat akun</h1>
    <p class="mb-0">Akun diperlukan untuk memakai dashboard premium.</p>
  </div>

  <form method="post" action="register.php" class="cmb-card p-4" novalidate data-reveal="miring">
    <?php if ($error): ?>
      <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="mb-3">
      <label for="nama" class="form-label">Nama</label>
      <input id="nama" name="nama" type="text" class="form-control" placeholder="Nama lengkap" autocomplete="name" maxlength="100" value="<?= e($_POST['nama'] ?? '') ?>" required>
    </div>
    <div class="mb-3">
      <label for="email" class="form-label">Email</label>
      <input id="email" name="email" type="email" class="form-control" placeholder="nama@email.com" autocomplete="email" value="<?= e($_POST['email'] ?? '') ?>" required>
    </div>
    <div class="mb-4">
      <label for="password" class="form-label">Kata sandi</label>
      <input id="password" name="password" type="password" class="form-control" placeholder="Minimal 8 karakter" autocomplete="new-password" minlength="8" required>
    </div>
    <button type="submit" class="btn btn-dark btn-lg w-100">Buat akun</button>
  </form>

  <p class="text-center mt-3">Sudah punya akun? <a href="login.php" class="fw-bold">Masuk</a></p>
</main>

<?php include 'includes/footer.php'; ?>

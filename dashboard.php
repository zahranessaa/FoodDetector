<?php
// Dipanggil dari tombol "Dashboard" di header: arahkan sesuai paket.
require 'includes/db.php';
wajib_login();
header('Location: ' . (premium_sampai($pdo, user_id()) ? 'dashboard-premium.php' : 'dashboard-gratis.php'));
exit;

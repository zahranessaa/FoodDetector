
<?php

 
require 'includes/db.php';
require 'includes/midtrans-config.php';
 
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_out(['error' => 'Gunakan metode POST.'], 405);
 
$uid = user_id();
if (!$uid) json_out(['error' => 'Silakan login dulu.'], 401);
 

$planMap = ['bulan' => 1, 'tahun' => 2];
$d       = json_decode(file_get_contents('php://input'), true);
$paket   = is_array($d) ? ($d['paket'] ?? '') : '';
if (!isset($planMap[$paket])) json_out(['error' => 'Paket tidak valid.'], 422);
 
// harga diambil dari DATABASE, bukan dari browser (supaya tidak bisa diakali)
$st = $pdo->prepare('SELECT plan_id, nama_paket, durasi_hari, harga FROM subscription_plans WHERE plan_id = ?');
$st->execute([$planMap[$paket]]);
$plan = $st->fetch();
if (!$plan) json_out(['error' => 'Paket tidak ditemukan.'], 404);
 
$st = $pdo->prepare('SELECT nama, email FROM users WHERE user_id = ?');
$st->execute([$uid]);
$user = $st->fetch();
if (!$user) json_out(['error' => 'Akun tidak ditemukan.'], 401);
 
$harga  = (int) round((float) $plan['harga']);   // Midtrans butuh rupiah bulat
$hariIni = date('Y-m-d');
 
try {
    $pdo->beginTransaction();
 
    $ins = $pdo->prepare("INSERT INTO subscriptions (user_id, plan_id, tanggal_mulai, tanggal_berakhir, status) VALUES (?, ?, ?, ?, 'menunggu')");
    $ins->execute([$uid, $plan['plan_id'], $hariIni, $hariIni]);
    $subId = (int) $pdo->lastInsertId();
 

    $orderId = 'FD-' . $subId . '-' . time();
    $pay = $pdo->prepare("INSERT INTO payments (subscription_id, order_id, jumlah, metode, status, tanggal_bayar) VALUES (?, ?, ?, 'midtrans', 'pending', NOW())");
    $pay->execute([$subId, $orderId, $plan['harga']]);
 
    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    json_out(['error' => 'Gagal menyimpan pesanan. Pastikan kolom order_id sudah ditambahkan di tabel payments.'], 500);
}
 

$params = [
    'transaction_details' => [
        'order_id'     => $orderId,
        'gross_amount' => $harga,
    ],
    'item_details' => [[
        'id'       => 'PLAN-' . $plan['plan_id'],
        'price'    => $harga,
        'quantity' => 1,
        'name'     => mb_substr('Premium ' . $plan['nama_paket'], 0, 50),
    ]],
    'customer_details' => [
        'first_name' => $user['nama'],
        'email'      => $user['email'],
    ],
];
 
try {
    $token = \Midtrans\Snap::getSnapToken($params);
    json_out(['token' => $token, 'order_id' => $orderId]);
} catch (Exception $e) {
    $pdo->prepare("UPDATE payments SET status = 'gagal' WHERE order_id = ?")->execute([$orderId]);
    $pdo->prepare("UPDATE subscriptions SET status = 'batal' WHERE subscription_id = ?")->execute([$subId]);
    json_out(['error' => 'Gagal membuat transaksi. Cek server key dan izin kunci di dashboard Midtrans.'], 500);
}
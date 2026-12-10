<?php
// Simulasi pembayaran: simpan subscription + payment. POST: paket (bulan|tahun), metode
require 'includes/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_out(['error' => 'Gunakan metode POST.'], 405);
if (!user_id()) json_out(['error' => 'Silakan login dulu.'], 401);

$planMap = ['bulan' => 1, 'tahun' => 2];
$metodeOk = ['transfer', 'ewallet', 'qris', 'kartu'];
$paket  = $_POST['paket'] ?? '';
$metode = $_POST['metode'] ?? '';
if (!isset($planMap[$paket]) || !in_array($metode, $metodeOk, true)) json_out(['error' => 'Data tidak valid.'], 422);

$st = $pdo->prepare("SELECT * FROM subscription_plans WHERE plan_id = ?");
$st->execute([$planMap[$paket]]);
$plan = $st->fetch();
if (!$plan) json_out(['error' => 'Paket tidak ditemukan.'], 404);

$uid = user_id();
$pdo->beginTransaction();
try {
    // Kalau masih premium, perpanjang dari tanggal berakhir sebelumnya.
    $mulai = premium_sampai($pdo, $uid) ?: date('Y-m-d');
    $akhir = date('Y-m-d', strtotime("$mulai +{$plan['durasi_hari']} days"));

    $pdo->prepare("INSERT INTO subscriptions (user_id, plan_id, tanggal_mulai, tanggal_berakhir, status) VALUES (?, ?, ?, ?, 'aktif')")
        ->execute([$uid, $plan['plan_id'], date('Y-m-d'), $akhir]);
    $subId = (int)$pdo->lastInsertId();

    $pdo->prepare("INSERT INTO payments (subscription_id, jumlah, metode, status, tanggal_bayar) VALUES (?, ?, ?, 'berhasil', NOW())")
        ->execute([$subId, $plan['harga'], $metode]);
    $payId = (int)$pdo->lastInsertId();
    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();
    json_out(['error' => 'Pembayaran gagal disimpan.'], 500);
}

json_out(['ok' => true, 'no_resi' => 'FD-' . str_pad((string)$payId, 6, '0', STR_PAD_LEFT),
          'paket' => $plan['nama_paket'], 'jumlah' => rupiah($plan['harga']), 'berakhir' => tgl_indo($akhir)]);

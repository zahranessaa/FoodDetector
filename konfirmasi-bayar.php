
<?php

 
require 'includes/db.php';
require 'includes/midtrans-helper.php';
 
$uid = user_id();
if (!$uid) {
    json_out(['ok' => false, 'status' => 'error', 'pesan' => 'Silakan login dulu'], 401);
}
 
$d       = json_decode(file_get_contents('php://input'), true);
$orderId = trim($d['order_id'] ?? '');
if ($orderId === '' || strlen($orderId) > 60) {
    json_out(['ok' => false, 'status' => 'error', 'pesan' => 'Order tidak valid'], 400);
}
 
$st = $pdo->prepare(
    'SELECT s.user_id FROM payments p
       JOIN subscriptions s ON s.subscription_id = p.subscription_id
      WHERE p.order_id = ?'
);
$st->execute([$orderId]);
$row = $st->fetch();
 
if (!$row || (int) $row['user_id'] !== (int) $uid) {
    json_out(['ok' => false, 'status' => 'error', 'pesan' => 'Order bukan milikmu'], 403);
}
 
json_out(prosesPembayaran($pdo, $orderId));
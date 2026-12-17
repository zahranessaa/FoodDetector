<?php

require 'includes/db.php';
require 'includes/midtrans-helper.php';

$d       = json_decode(file_get_contents('php://input'), true);
$orderId = is_array($d) ? trim($d['order_id'] ?? '') : '';

if ($orderId !== '' && strlen($orderId) <= 60) {
    prosesPembayaran($pdo, $orderId);
}

http_response_code(200);
echo 'OK';
<?php
// GET ?id=<faq_id> -> {"jawaban": "..."} (khusus premium)
require 'includes/db.php';
if (!premium_sampai($pdo, user_id())) json_out(['error' => 'Khusus premium.'], 403);

$st = $pdo->prepare("SELECT pertanyaan, jawaban FROM faq WHERE faq_id = ?");
$st->execute([(int)($_GET['id'] ?? 0)]);
$r = $st->fetch();
if (!$r) json_out(['error' => 'Pertanyaan tidak ditemukan.'], 404);
json_out($r);

<?php
// Koneksi database + fungsi bantu. Sertakan di baris paling atas setiap halaman: require 'includes/db.php';
date_default_timezone_set('Asia/Jakarta');
if (session_status() === PHP_SESSION_NONE) session_start();

$DB_HOST = '127.0.0.1';
$DB_PORT = '3306';
$DB_NAME = 'food_detector';
$DB_USER = 'root';   // default XAMPP/Laragon
$DB_PASS = '';       // default XAMPP/Laragon kosong

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;port=$DB_PORT;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER, $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET time_zone = '+07:00'",
        ]
    );
} catch (PDOException $e) {
    error_log($e->getMessage());  
    http_response_code(500);
    exit('Koneksi database gagal. Pastikan MySQL menyala dan database "food_detector" sudah di-import.');
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function user_id() { return $_SESSION['user_id'] ?? null; }

function wajib_login() {
    if (!user_id()) { header('Location: login.php'); exit; }
}

// Mengembalikan tanggal berakhir (Y-m-d) jika premium aktif, atau null.
function premium_sampai(PDO $pdo, ?int $uid): ?string {
    if (!$uid) return null;
    $st = $pdo->prepare("SELECT tanggal_berakhir FROM subscriptions
                         WHERE user_id = ? AND status = 'aktif' AND tanggal_berakhir >= CURDATE()
                         ORDER BY tanggal_berakhir DESC LIMIT 1");
    $st->execute([$uid]);
    $r = $st->fetch();
    return $r ? $r['tanggal_berakhir'] : null;
}

function json_out(array $data, int $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function tgl_indo(string $tgl): string {
    $bln = ['', 'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    $t = strtotime($tgl);
    return date('j', $t) . ' ' . $bln[(int)date('n', $t)] . ' ' . date('Y', $t);
}

// Satu baris riwayat, markup sama persis dengan yang lama.
function baris_riwayat(array $r): string {
    $map = [
        'layak' => ['status-layak', 'bi-check-circle-fill',        'Masih layak'],
        'hati'  => ['status-hati',  'bi-exclamation-triangle-fill', 'Hati-hati'],
        'tidak' => ['status-tidak', 'bi-x-circle-fill',            'Tidak layak'],
    ];
    [$kls, $ikon, $label] = $map[$r['hasil']] ?? $map['hati'];
    $nama = $r['nama_makanan'] ?: $r['nama_jenis'];
    return '<li><span><strong>' . e($nama) . '</strong> <span class="chip-outline">' . e($r['nama_jenis']) . '</span></span>'
         . '<span class="d-flex align-items-center gap-3"><span class="pill-status ' . $kls . '"><i class="bi ' . $ikon . '" aria-hidden="true"></i> ' . $label . '</span>'
         . '<span class="small text-muted-cmb">' . tgl_indo($r['tanggal_cek']) . '</span></span></li>';
}

function ambil_riwayat(PDO $pdo, int $uid, int $limit): array {
    $st = $pdo->prepare("SELECT c.nama_makanan, t.nama_jenis, c.hasil, c.tanggal_cek
                         FROM check_history c JOIN food_types t ON t.food_type_id = c.food_type_id
                         WHERE c.user_id = ? ORDER BY c.tanggal_cek DESC, c.check_id DESC LIMIT $limit");
    $st->execute([$uid]);
    return $st->fetchAll();
}

function rupiah($n): string { return 'Rp' . number_format((float)$n, 0, ',', '.'); }

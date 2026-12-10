<?php
// Endpoint pengecekan (dipanggil app.js lewat fetch). Mengembalikan JSON.
// POST: nama, jenis (slug), tempat (ruang|kulkas|freezer), waktuBeli (datetime-local)
require 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_out(['error' => 'Gunakan metode POST.'], 405);

// Slug di form -> id di tabel database
$petaJenis = ['karbohidrat'=>1,'daging_merah'=>2,'unggas'=>3,'seafood'=>4,'telur'=>5,'susu'=>6,'sayur'=>7,'buah'=>8,
              'kedelai'=>9,'kuah'=>10,'kaleng_kemasan'=>11,'roti'=>12,'camilan'=>13,'bumbu'=>14,'saus'=>14,
              'frozen_food'=>15,'minuman'=>16];
$petaTempat = ['ruang'=>1,'terbuka'=>1,'tertutup'=>1,'kulkas'=>2,'freezer'=>3];

$tipe = $petaJenis[$_POST['jenis'] ?? ''] ?? 0;
$simp = $petaTempat[$_POST['tempat'] ?? ''] ?? 0;
$nama = mb_substr(trim($_POST['nama'] ?? ''), 0, 100);
$raw  = trim($_POST['waktuBeli'] ?? '');

if (!$tipe || !$simp)  json_out(['error' => 'Jenis makanan dan tempat simpan wajib dipilih.'], 422);
if ($nama === '')      json_out(['error' => 'Nama makanan wajib diisi.'], 422);

try { $waktu = new DateTime($raw, new DateTimeZone('Asia/Jakarta')); }
catch (Exception $e) { json_out(['error' => 'Waktu tidak valid.'], 422); }
if ($waktu->getTimestamp() > time() + 60) json_out(['error' => 'Waktu tidak boleh di masa depan.'], 422);

// Form hanya untuk makanan matang: utamakan "Matang" (2), lalu "Tidak berlaku" (3), terakhir "Mentah" (1).
$q = $pdo->prepare("SELECT batas_jam, condition_id FROM shelf_lives
                    WHERE food_type_id = ? AND storage_id = ?
                    ORDER BY FIELD(condition_id, 2, 3, 1) LIMIT 1");
$q->execute([$tipe, $simp]);
$row = $q->fetch();
if (!$row) json_out(['error' => 'Data daya tahan untuk kombinasi ini belum ada di database.'], 404);

$batas = (int)$row['batas_jam'];
$jam   = max(0, (time() - $waktu->getTimestamp()) / 3600);
$rasio = $jam / $batas;
// Ambang sama dengan yang dulu di app.js: < 50% layak, < 100% hati-hati, selebihnya tidak layak.
$hasil = $rasio < 0.5 ? 'layak' : ($rasio < 1 ? 'hati' : 'tidak');

$uid = user_id();
try {
    $pdo->prepare("INSERT INTO check_history (user_id, nama_makanan, food_type_id, storage_id, condition_id, tanggal_pembelian, hasil)
                   VALUES (?, ?, ?, ?, ?, ?, ?)")
        ->execute([$uid, $nama, $tipe, $simp, (int)$row['condition_id'], $waktu->format('Y-m-d'), $hasil]);
} catch (PDOException $e) {
    json_out(['error' => 'Gagal menyimpan riwayat ke database.'], 500);
}

json_out([
    'hasil'       => $hasil,
    'jam_berlalu' => round($jam, 2),
    'batas_jam'   => $batas,
    'premium'     => (bool)premium_sampai($pdo, $uid),
]);

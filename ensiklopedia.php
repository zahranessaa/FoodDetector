<?php
require 'includes/db.php';
$judul = 'Food Dictionary';
$aktif = 'ensiklopedia';
include 'includes/header.php';

// Ambil daya tahan terpendek (paling aman) per jenis makanan & tempat simpan
$rows = $pdo->query("SELECT t.food_type_id, t.nama_jenis, s.storage_id, MIN(s.batas_jam) AS jam
                     FROM food_types t
                     LEFT JOIN shelf_lives s ON s.food_type_id = t.food_type_id
                     GROUP BY t.food_type_id, t.nama_jenis, s.storage_id
                     ORDER BY t.food_type_id")->fetchAll();

$items = [];
foreach ($rows as $r) {
    $id = $r['food_type_id'];
    $items[$id] ??= ['nama' => $r['nama_jenis'], 'jam' => []];
    if ($r['storage_id']) $items[$id]['jam'][$r['storage_id']] = (int)$r['jam'];
}

function fmt_jam(?int $j): string {
    if ($j === null) return '-';
    if ($j < 24)     return $j . ' jam';
    $h = (int)round($j / 24);
    if ($h < 60)     return $h . ' hari';
    return (int)round($h / 30) . ' bulan';
}

$tips = [
    1 => 'Dinginkan cepat, simpan tertutup, panaskan sampai benar-benar panas.',
    2 => 'Jangan biarkan di suhu ruang lebih dari 2 jam.',
    3 => 'Masak sampai matang sempurna dan simpan di wadah tertutup.',
    4 => 'Seafood sangat cepat rusak, simpan dingin segera.',
    5 => 'Simpan di kulkas agar lebih awet.',
    6 => 'Buang jika berbau asam atau menggumpal.',
    7 => 'Jangan dicampur sendok bekas makan agar tidak cepat rusak.',
    8 => 'Buah potong simpan di wadah tertutup di kulkas.',
    9 => 'Buang jika berlendir, berbau asam, atau berjamur.',
    10 => 'Kuah dan santan cepat basi. Panaskan ulang sampai mendidih.',
];
$tipsUmum = 'Perhatikan bau, warna, dan tekstur sebelum dikonsumsi.';
?>

<main class="container py-5">
  <div class="judul-kotak" data-reveal="pop">
    <h1>Food Dictionary</h1>
    <p class="fs-5 mb-0">Perkiraan daya tahan berbagai makanan sesuai tempat penyimpanannya.</p>
  </div>

  <div class="mb-3" style="max-width: 560px">
    <label for="cari" class="visually-hidden">Cari makanan</label>
    <div class="position-relative">
      <i class="bi bi-search position-absolute" style="left: 16px; top: 14px; color: var(--cmb-muted)"></i>
      <input id="cari" type="search" class="form-control ps-5" placeholder="Cari jenis makanan, misalnya telur atau sayuran">
    </div>
  </div>

  <div class="d-flex flex-wrap gap-2 mb-4" id="filter" role="group" aria-label="Filter jenis makanan">
    <button type="button" class="btn btn-sm rounded-pill px-3 btn-primary" data-jenis="">Semua</button>
    <?php foreach ($items as $it): ?>
      <button type="button" class="btn btn-sm rounded-pill px-3 btn-outline-dark" data-jenis="<?= e($it['nama']) ?>"><?= e($it['nama']) ?></button>
    <?php endforeach; ?>
  </div>

  <div class="alert alert-info d-flex gap-2 align-items-center" role="note">
    <i class="bi bi-info-circle-fill"></i>
    Angka di bawah adalah batas paling aman untuk jenis makanan tersebut (mentah/matang mengikuti yang tersingkat).
  </div>

  <div class="row g-4" id="daftar">
    <?php $n = 0; foreach ($items as $id => $it): ?>
      <div class="col-md-6 col-lg-4 item" data-reveal="miring" style="--d:<?= $n++ % 3 ?>" data-nama="<?= e(strtolower($it['nama'])) ?>" data-jenis="<?= e($it['nama']) ?>">
        <article class="cmb-card-sm p-4 h-100 d-flex flex-column gap-3">
          <div>
            <h2 class="h5 mb-0"><?= e($it['nama']) ?></h2>
          </div>
          <dl class="mb-0">
            <div class="d-flex justify-content-between"><dt class="fw-normal text-muted-cmb">Suhu ruang</dt><dd class="fw-bold mb-1"><?= e(fmt_jam($it['jam'][1] ?? null)) ?></dd></div>
            <div class="d-flex justify-content-between"><dt class="fw-normal text-muted-cmb">Kulkas</dt><dd class="fw-bold mb-1"><?= e(fmt_jam($it['jam'][2] ?? null)) ?></dd></div>
            <div class="d-flex justify-content-between"><dt class="fw-normal text-muted-cmb">Freezer</dt><dd class="fw-bold mb-0"><?= e(fmt_jam($it['jam'][3] ?? null)) ?></dd></div>
          </dl>
          <p class="small text-muted-cmb border-top pt-3 mb-0"><?= e($tips[$id] ?? $tipsUmum) ?></p>
        </article>
      </div>
    <?php endforeach; ?>
  </div>
  <p id="kosong" class="text-muted-cmb d-none mt-3">Tidak ada makanan yang cocok.</p>
</main>

<?php include 'includes/footer.php'; ?>

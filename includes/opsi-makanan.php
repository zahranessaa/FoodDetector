<?php
/* Pilihan jenis makanan + tempat penyimpanan, dipakai di cekform.php dan dashboard-premium.php.
   $pfx = awalan id supaya tidak bentrok kalau dipakai dua kali di satu halaman. */
$pfx = $pfx ?? '';
$jenisList = [
  'karbohidrat'    => 'Karbohidrat',
  'daging_merah'   => 'Daging Merah',
  'unggas'         => 'Unggas',
  'seafood'        => 'Ikan & Seafood',
  'telur'          => 'Telur',
  'susu'           => 'Susu & olahannya',
  'sayur'          => 'Sayuran',
  'buah'           => 'Buah',
  'kedelai'        => 'Tahu, Tempe, dan olahan kedelai',
  'kuah'           => 'Berkuah',
  'kaleng_kemasan' => 'Makanan Kaleng & Kemasan',
  'roti'           => 'Roti & Kue',
  'bumbu'          => 'Bumbu',
  'saus'           => 'Saus',
  'frozen_food'    => 'Frozen Food',
  'minuman'        => 'Minuman',
];
$tempatList = [
  'ruang'   => ['Suhu ruang',   'bi-house-door'],
  'kulkas'  => ['Kulkas', 'bi-thermometer-snow'],
  'freezer' => ['Freezer',           'bi-snow2'],
];
?>
<div class="mb-4">
  <label for="<?= $pfx ?>nama" class="form-label">Nama makanan</label>
  <input id="<?= $pfx ?>nama" name="nama" type="text" class="form-control" maxlength="100" placeholder="contoh: opor ayam" required>
</div>

<fieldset class="mb-4 opsi opsi-jenis">
  <legend class="form-label">Jenis makanan</legend>
  <div class="row g-2">
    <?php $n = 0; foreach ($jenisList as $val => $label): $n++; ?>
      <div class="col-sm-6">
        <input type="radio" class="btn-check" name="jenis" id="<?= $pfx ?>j<?= $n ?>" value="<?= $val ?>" <?= $n === 1 ? 'checked' : '' ?>>
        <label class="btn" for="<?= $pfx ?>j<?= $n ?>"><?= htmlspecialchars($label) ?></label>
      </div>
    <?php endforeach; ?>
  </div>
</fieldset>

<div class="mb-4">
  <label for="<?= $pfx ?>waktuBeli" class="form-label">Waktu dimasak / mulai disimpan</label>
  <input id="<?= $pfx ?>waktuBeli" name="waktuBeli" type="datetime-local" class="form-control" required>
  <div class="form-text">Isi sejak kapan makanan ini matang atau disimpan di tempat tersebut.</div>
</div>

<fieldset class="mb-4 opsi opsi-tempat">
  <legend class="form-label">Tempat penyimpanan</legend>
  <div class="row g-2">
    <?php $n = 0; foreach ($tempatList as $val => [$label, $ikon]): $n++; ?>
      <div class="col-sm-4">
        <input type="radio" class="btn-check" name="tempat" id="<?= $pfx ?>t<?= $n ?>" value="<?= $val ?>" <?= $n === 1 ? 'checked' : '' ?>>
        <label class="btn" for="<?= $pfx ?>t<?= $n ?>"><i class="bi <?= $ikon ?>"></i> <?= $label ?></label>
      </div>
    <?php endforeach; ?>
  </div>
</fieldset>

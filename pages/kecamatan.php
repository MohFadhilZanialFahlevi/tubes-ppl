<?php
// Halaman Kecamatan (placeholder).
$judulHalaman = 'Kecamatan';
$halamanAktif = 'provinsi';
$cssHalaman   = 'kecamatan';
$jsHalaman    = 'kecamatan';
?>
<section class="container placeholder">
  <p class="eyebrow">Kecamatan</p>
  <h1 data-split-title>Halaman <em>Kecamatan</em> Jelajah Wilayah</h1>
  <p class="placeholder__info">Placeholder: akan dikerjakan pada Tahap 4</p>

  <?php if (isset($_GET['kabupaten']) && is_string($_GET['kabupaten'])): ?>
    <p>Parameter kabupaten: <span class="kode"><?= e($_GET['kabupaten']) ?></span></p>
  <?php endif; ?>

  <div class="grid-3">
    <article class="kartu" data-card><h3>Kartu Contoh 1</h3><p>Uji animasi masuk dan efek hover Motion.</p></article>
    <article class="kartu" data-card><h3>Kartu Contoh 2</h3><p>Kartu dalam satu grup muncul bertahap.</p></article>
    <article class="kartu" data-card><h3>Kartu Contoh 3</h3><p>Ganti dengan konten halaman yang sebenarnya.</p></article>
  </div>
</section>

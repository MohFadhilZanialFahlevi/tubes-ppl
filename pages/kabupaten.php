<?php
// Halaman Kabupaten (placeholder).
$judulHalaman = 'Kabupaten';
$halamanAktif = 'provinsi';
$cssHalaman   = 'kabupaten';
$jsHalaman    = 'kabupaten';
?>
<section class="container placeholder">
  <p class="eyebrow">Kabupaten</p>
  <h1 data-split-title>Halaman <em>Kabupaten</em> Jelajah Wilayah</h1>
  <p class="placeholder__info">Placeholder: akan dikerjakan pada Tahap 3</p>

  <?php if (isset($_GET['provinsi']) && is_string($_GET['provinsi'])): ?>
    <p>Parameter provinsi: <span class="kode"><?= e($_GET['provinsi']) ?></span></p>
  <?php endif; ?>

  <div class="grid-3">
    <article class="kartu" data-card><h3>Kartu Contoh 1</h3><p>Uji animasi masuk dan efek hover Motion.</p></article>
    <article class="kartu" data-card><h3>Kartu Contoh 2</h3><p>Kartu dalam satu grup muncul bertahap.</p></article>
    <article class="kartu" data-card><h3>Kartu Contoh 3</h3><p>Ganti dengan konten halaman yang sebenarnya.</p></article>
  </div>
</section>

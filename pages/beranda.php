<?php
// Halaman Beranda (placeholder).
$judulHalaman = 'Beranda';
$halamanAktif = 'beranda';
$cssHalaman   = 'beranda';
$jsHalaman    = 'beranda';
?>
<section class="container placeholder">
  <p class="eyebrow">Beranda</p>
  <h1 data-split-title>Halaman <em>Beranda</em> Jelajah Wilayah</h1>
  <p class="placeholder__info">Placeholder: akan dikerjakan pada Tahap 1</p>

  <?php
  // Uji koneksi API: tampilkan jumlah provinsi.
  try {
      $daftarProvinsi = Wilayah::provinsi();
      echo '<p class="badge badge--mint">Koneksi API berhasil: ' . e((string) count($daftarProvinsi)) . ' provinsi dimuat.</p>';
  } catch (ApiException $ex) {
      state_error($ex->getMessage());
  }
  ?>

  <div class="grid-3">
    <article class="kartu" data-card><h3>Kartu Contoh 1</h3><p>Uji animasi masuk dan efek hover Motion.</p></article>
    <article class="kartu" data-card><h3>Kartu Contoh 2</h3><p>Kartu dalam satu grup muncul bertahap.</p></article>
    <article class="kartu" data-card><h3>Kartu Contoh 3</h3><p>Ganti dengan konten halaman yang sebenarnya.</p></article>
  </div>
</section>

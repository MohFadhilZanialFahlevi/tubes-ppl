<?php
// Halaman 404: alamat tidak dikenali.
$judulHalaman = 'Halaman Tidak Ditemukan';
$halamanAktif = '';
?>
<section class="container">
  <?php state_kosong(
      'Halaman Tidak Ditemukan',
      'Alamat yang kamu tuju tidak tersedia atau sudah dipindahkan.',
      'Kembali ke Beranda',
      url_halaman('beranda')
  ); ?>
</section>

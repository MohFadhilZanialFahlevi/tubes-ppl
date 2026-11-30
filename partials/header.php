<?php
// Header: pembuka HTML, <head>, dan navbar sticky.
// Variabel dari halaman: $judulHalaman, $halamanAktif, $cssHalaman.
$judulTab = ($judulHalaman ?? '') !== '' && $judulHalaman !== NAMA_SITUS
    ? $judulHalaman . ' · ' . NAMA_SITUS
    : NAMA_SITUS . ' · Atlas Digital Nusantara';

// Menu utama navbar.
$menuUtama = [
    'beranda'  => ['Beranda', url_halaman('beranda')],
    'provinsi' => ['Provinsi', url_halaman('provinsi')],
];

// CSS halaman dimuat hanya bila namanya valid dan filenya ada.
$cssPath = '';
if (!empty($cssHalaman) && preg_match('/^[a-z0-9_-]+$/', $cssHalaman)
    && is_file(__DIR__ . '/../assets/css/' . $cssHalaman . '.css')) {
    $cssPath = 'assets/css/' . $cssHalaman . '.css';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judulTab) ?></title>
  <script>document.documentElement.classList.add('js');</script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&family=Newsreader:ital,opsz,wght@0,6..72,500;0,6..72,700;1,6..72,500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('assets/css/base.css')) ?>">
  <?php if ($cssPath !== ''): ?>
    <link rel="stylesheet" href="<?= e(asset($cssPath)) ?>">
  <?php endif; ?>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.css">
</head>
<body>
<header class="navbar">
  <div class="navbar__inner">
    <a class="navbar__brand" href="<?= e(url_halaman('beranda')) ?>">
      <span class="navbar__logo" aria-hidden="true">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
      </span>
      <span class="navbar__teks">
        <span class="navbar__nama">Jelajah Wilayah</span>
        <span class="navbar__sub">Atlas Digital Nusantara</span>
      </span>
    </a>

    <nav class="navbar__menu" aria-label="Menu utama">
      <?php foreach ($menuUtama as $kunci => [$label, $href]): ?>
        <a href="<?= e($href) ?>"
           class="navbar__link<?= $halamanAktif === $kunci ? ' is-aktif' : '' ?>"
           <?= $halamanAktif === $kunci ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>

    <div class="navbar__aksi">
      <a class="btn btn--hijau navbar__cta" href="<?= e(url_halaman('provinsi')) ?>">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5z"/></svg>
        <span>Mulai Jelajah</span>
      </a>
      <span class="navbar__avatar" aria-hidden="true">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
      </span>
    </div>
  </div>
</header>
<main>

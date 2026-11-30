<?php
// Router sederhana: ?page=beranda|provinsi|kabupaten|kecamatan
declare(strict_types=1);

require __DIR__ . '/config/config.php';
require __DIR__ . '/src/ApiClient.php';
require __DIR__ . '/src/helpers.php';

$halamanValid = ['beranda', 'provinsi', 'kabupaten', 'kecamatan'];
$page = $_GET['page'] ?? 'beranda';

// Nilai di luar daftar -> 404.
if (!is_string($page) || !in_array($page, $halamanValid, true)) {
    http_response_code(404);
    $page = '404';
}

// Variabel yang boleh diatur oleh file halaman.
$judulHalaman = NAMA_SITUS;
$halamanAktif = '';
$cssHalaman   = null;
$jsHalaman    = null;

// Jalankan halaman dalam output buffering supaya bisa mengatur variabel
// (atau header()/exit untuk unduh file) sebelum header dicetak.
ob_start();
try {
    require __DIR__ . '/pages/' . $page . '.php';
} catch (ApiException $ex) {
    ob_clean();
    echo '<div class="container">';
    state_error($ex->getMessage());
    echo '</div>';
}
$isiHalaman = ob_get_clean();

require __DIR__ . '/partials/header.php';
echo $isiHalaman;
require __DIR__ . '/partials/footer.php';

<?php
$judulHalaman   = 'Kabupaten & Kota';
$halamanAktif   = 'provinsi';
$cssHalaman     = 'kabupaten';
$jsHalaman      = 'kabupaten';

$id = isset($_GET['provinsi']) ? trim($_GET['provinsi']) : '';

// Validasi parameter: harus 2 digit angka
if (!preg_match('/^\d{2}$/', $id)) {
    header('Location: ?page=provinsi');
    exit;
}

try {
    $provinsi = Wilayah::detailProvinsi($id);
    if (!$provinsi) {
        // Jika id tidak ditemukan di API
        echo '<main class="container py-5">';
        echo state_kosong('Provinsi tidak ditemukan', 'Data wilayah untuk provinsi ini tidak terdaftar.', '?page=provinsi', 'Kembali ke Daftar Provinsi');
        echo '</main>';
        exit;
    }

    $daftar = Wilayah::kabupatenKota($id);
    $totalKabKota = count($daftar);

    $idsKabKota = array_column($daftar, 'id');
    $endpointKecamatan = array_map(fn($itemCode) => "districts/{$itemCode}.json", $idsKabKota);
    $hasilKecamatan = Wilayah::ambilBanyak($endpointKecamatan);

    $mapKecamatan = [];
    foreach ($idsKabKota as $index => $itemCode) {
        $dataKec = $hasilKecamatan[$index] ?? null;
        if (is_array($dataKec)) {
            $mapKecamatan[$itemCode] = count($dataKec);
        } else {
            $mapKecamatan[$itemCode] = null;
        }
    }

    $jumlahKab = 0;
    $jumlahKota = 0;
    foreach ($daftar as $item) {
        $namaUpper = strtoupper($item['name'] ?? '');
        if (str_starts_with($namaUpper, 'KOTA')) {
            $jumlahKota++;
        } else {
            $jumlahKab++;
        }
    }

    $persenKab = $totalKabKota > 0 ? round(($jumlahKab / $totalKabKota) * 100) : 0;

    // Fitur unduh JSON
    if (isset($_GET['unduh']) && $_GET['unduh'] === 'json') {
        $outputJson = [];
        foreach ($daftar as $item) {
            $itemCode = $item['id'];
            $namaAsli = $item['name'];
            $namaFormat = judul_wilayah($namaAsli);
            $kodeFormat = format_kode($itemCode);
            $namaUpper = strtoupper($namaAsli);
            $isKota = str_starts_with($namaUpper, 'KOTA');
            $jenisLabel = $isKota ? (str_starts_with($namaUpper, 'KOTA ADM.') ? 'KOTA ADM.' : 'KOTA MADYA') : 'KABUPATEN';
            $jmlKec = $mapKecamatan[$itemCode] ?? '—';

            $outputJson[] = [
                'kode' => $kodeFormat,
                'nama' => $namaFormat,
                'jenis' => $jenisLabel,
                'jumlah_kecamatan' => $jmlKec
            ];
        }

        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename=kabupaten-kota-' . $id . '.json');
        echo json_encode($outputJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

} catch (ApiException $e) {
    echo '<main class="container py-5">';
    echo state_error($e->getMessage(), '?page=kabupaten&provinsi=' . $id, 'Coba Muat Ulang');
    echo '</main>';
    exit;
}
?>

<main class="container py-4">
    <!-- 1. Breadcrumb -->
    <nav class="breadcrumb mb-4" aria-label="breadcrumb">
        <a href="?page=beranda"><i class="fas fa-globe"></i> Indonesia</a>
        <span class="separator">/</span>
        <a href="?page=provinsi"><?= e(judul_wilayah($provinsi['name'])) ?></a>
        <span class="separator">/</span>
        <span class="pill">Kabupaten & Kota</span>
    </nav>

    <!-- 2. Header Dua Kolom -->
    <div class="row align-items-center mb-5 header-section">
        <div class="col-lg-8 mb-4 mb-lg-0">
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="badge badge-primary-dark">PROVINSI <?= e(strtoupper($provinsi['name'])) ?> • KODE KEMENDAGRI: <?= e($id) ?></span>
                <small class="text-muted">Data langsung dari API Wilayah Indonesia</small>
            </div>
            <h1 class="display-title mb-3" data-split-title>Kabupaten & Kota di <?= e(judul_wilayah($provinsi['name'])) ?></h1>
            <p class="lead text-secondary mb-0">
                Total <?= e($totalKabKota) ?> Daerah Tingkat II yang terdiri dari <?= e($jumlahKab) ?> Kabupaten dan <?= e($jumlahKota) ?> Kota. Akses struktur hierarki kode geospasial, jumlah kecamatan, serta sub-divisi kelurahan/desa.
            </p>
        </div>
        <div class="col-lg-4">
            <div class="kartu total-wilayah-card p-4 text-center" data-card>
                <span class="eyebrow mb-1">TOTAL WILAYAH II</span>
                <div class="display-number my-2"><?= e($totalKabKota) ?></div>
                <div class="text-muted small mb-3">Entitas</div>
                <div class="d-flex justify-content-center align-items-center gap-3 mb-4">
                    <span class="dot-label"><span class="dot green"></span> <?= e($jumlahKab) ?> Kab</span>
                    <span class="dot-label"><span class="dot rust"></span> <?= e($jumlahKota) ?> Kota</span>
                </div>
                <!-- Cincin Donut Persentase (conic-gradient CSS) -->
                <div class="donut-chart-container mx-auto" style="--percentage: <?= e($persenKab) ?>%;">
                    <div class="donut-inner">
                        <span class="donut-percentage"><?= e($persenKab) ?>%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Bilah Kontrol Putih -->
    <div class="kartu control-bar p-3 mb-4" data-card>
        <div class="row g-3 align-items-center justify-content-between">
            <div class="col-md-6">
                <div class="search-wrapper position-relative">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="searchInput" class="form-control ps-5" placeholder="Cari nama kabupaten/kota, kode wilayah (contoh: 32.73)..." aria-label="Cari wilayah">
                </div>
            </div>
            <div class="col-md-6">
                <div class="segment-controls d-flex justify-content-md-end gap-2 flex-wrap" role="group">
                    <button type="button" class="btn btn-segment active" data-filter="semua">Semua Daerah (<?= e($totalKabKota) ?>)</button>
                    <button type="button" class="btn btn-segment" data-filter="kabupaten">Khusus Kabupaten (<?= e($jumlahKab) ?>)</button>
                    <button type="button" class="btn btn-segment" data-filter="kota">Khusus Kota (<?= e($jumlahKota) ?>)</button>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. Grid Kartu 3 Kolom -->
    <div class="row g-4 mb-5" id="kabupatenGrid">
        <?php if ($totalKabKota === 0): ?>
            <div class="col-12">
                <?= state_kosong('Daerah tidak ditemukan', 'Tidak ada data wilayah yang tersedia pada provinsi ini.') ?>
            </div>
        <?php else: ?>
            <?php foreach ($daftar as $item): 
                $itemCode = $item['id'];
                $namaAsli = $item['name'];
                $namaFormat = judul_wilayah($namaAsli);
                $kodeFormat = format_kode($itemCode);
                $namaUpper = strtoupper($namaAsli);
                
                $isKota = str_starts_with($namaUpper, 'KOTA');
                $isKotaAdm = str_starts_with($namaUpper, 'KOTA ADM.');
                
                if ($isKota) {
                    $jenisKey = 'kota';
                    $badgeClass = 'badge-peach';
                    $badgeText = $isKotaAdm ? 'KOTA ADM.' : 'KOTA MADYA';
                    $badgeIcon = 'fas fa-city';
                    $jenisInfoText = 'Kota';
                } else {
                    $jenisKey = 'kabupaten';
                    $badgeClass = 'badge-mint';
                    $badgeText = 'KABUPATEN';
                    $badgeIcon = 'fas fa-mountain';
                    $jenisInfoText = 'Kabupaten';
                }

                $jmlKec = $mapKecamatan[$itemCode] ?? '—';
            ?>
                <div class="col-md-6 col-lg-4 wilayah-item" data-card data-kode="<?= e($itemCode) ?>" data-nama="<?= e(strtolower($namaAsli)) ?>" data-jenis="<?= e($jenisKey) ?>">
                    <div class="kartu card-wilayah h-100 p-4 d-flex flex-column justify-content-between position-relative" onclick="window.location.href='?page=kecamatan&kabupaten=<?= e($itemCode) ?>'" style="cursor: pointer;">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge <?= e($badgeClass) ?>">
                                    <i class="<?= e($badgeIcon) ?> me-1"></i> <?= e($badgeText) ?>
                                </span>
                                <span class="code-mono"><?= e($kodeFormat) ?></span>
                            </div>
                            <h3 class="card-title-serif mb-3"><?= e($namaFormat) ?></h3>
                        </div>
                        <div>
                            <div class="info-grid-box p-2 mb-3 rounded d-grid gap-2">
                                <div class="info-cell">
                                    <span class="info-label text-uppercase">Kecamatan</span>
                                    <span class="info-value"><?= e($jmlKec) ?></span>
                                </div>
                                <div class="info-cell">
                                    <span class="info-label text-uppercase">Jenis</span>
                                    <span class="info-value"><?= e($jenisInfoText) ?></span>
                                </div>
                            </div>
                            <div class="card-link-action text-end">
                                <a href="?page=kecamatan&kabupaten=<?= e($itemCode) ?>" class="text-decoration-none fw-semibold">Jelajahi Kecamatan ›</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- State Kosong Dinamis Pencarian (Hidden by default) -->
    <div id="searchEmptyState" class="d-none my-5">
        <?= state_kosong('Daerah tidak ditemukan', 'Kata kunci atau filter yang Anda cari tidak cocok dengan data wilayah.', 'javascript:void(0);', 'Reset Filter', 'id="resetFilterBtn"') ?>
    </div>

    <!-- 5. Panel Info Dasar Hukum -->
    <div class="kartu panel-hukum p-4 mb-4" data-card>
        <div class="row align-items-center">
            <div class="col-lg-9 mb-3 mb-lg-0">
                <div class="d-flex align-items-start gap-3">
                    <div class="shield-icon-wrapper mt-1">
                        <i class="fas fa-shield-alt fa-2x text-success"></i>
                    </div>
                    <div>
                        <h4 class="mb-2 fw-bold">Dasar Hukum Pembagian Wilayah Administratif</h4>
                        <p class="text-secondary mb-0">
                            Sesuai Kepmendagri No 100.1.1–6117 Tahun 2022 tentang Pemberian dan Pemutakhiran Kode, Data Wilayah Administratif Pemerintahan.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 text-lg-end">
                <a href="?page=kabupaten&provinsi=<?= e($id) ?>&unduh=json" class="btn btn-light border px-4 py-2 w-100 w-lg-auto">
                    <i class="fas fa-download me-2"></i> Unduh Data JSON
                </a>
            </div>
        </div>
    </div>
</main>

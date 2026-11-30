<?php
$judulHalaman = 'Beranda';
$halamanAktif = 'beranda';
$cssHalaman = 'beranda';
$jsHalaman = 'beranda';

if (($_GET['unduh'] ?? null) === 'provinsi') {
    try {
        $provinsiCsv = Wilayah::provinsi();
    } catch (ApiException $ex) {
        http_response_code(503);
        header('Content-Type: text/plain; charset=UTF-8');
        echo $ex->getMessage();
        exit;
    }

    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="provinsi.csv"');
    echo "\xEF\xBB\xBF";
    $keluaranCsv = fopen('php://output', 'wb');
    fputcsv($keluaranCsv, ['kode', 'nama']);
    foreach ($provinsiCsv as $provinsi) {
        fputcsv($keluaranCsv, [
            (string) ($provinsi['id'] ?? ''),
            (string) ($provinsi['name'] ?? ''),
        ]);
    }
    fclose($keluaranCsv);
    exit;
}

$daftarProvinsi = [];
$jumlahProvinsi = '—';
$galatApi = null;
$jumlahKabupaten = [];

try {
    $daftarProvinsi = Wilayah::provinsi();
    $jumlahProvinsi = (string) count($daftarProvinsi);

    $sorotan = [
        ['id' => '31', 'label' => 'Daerah Khusus', 'deskripsi' => 'Pusat perekonomian nasional dengan 1 kabupaten administratif Kepulauan Seribu dan 5 kota administrasi.'],
        ['id' => '32', 'label' => 'Populasi Terbesar', 'deskripsi' => 'Provinsi dengan populasi mendekati 50 juta jiwa, mencakup kawasan metropolitan Bandung Raya dan sekitarnya.'],
        ['id' => '51', 'label' => 'Kepulauan Sunda Kecil', 'deskripsi' => 'Terkenal dengan struktur desa adat yang berdampingan harmonis dengan sistem kelurahan dinas.'],
        ['id' => '13', 'label' => 'Sistem Nagari', 'deskripsi' => 'Karakteristik unik dengan penerapan kesatuan masyarakat hukum adat berbasis Nagari sebagai unit pemerintahan terendah.'],
        ['id' => '73', 'label' => 'Pintu Gerbang Timur', 'deskripsi' => 'Hub maritim dan logistik kawasan timur Indonesia, meliputi lanskap karst purba hingga dataran tinggi.'],
        ['id' => '95', 'label' => 'DOB Baru', 'deskripsi' => 'Satu-satunya provinsi tanpa garis pantai (landlocked) di Indonesia, beribu kota di Wamena.'],
    ];

    $provinsiPilihan = [];
    foreach ($daftarProvinsi as $provinsi) {
        $id = str_pad((string) ($provinsi['id'] ?? ''), 2, '0', STR_PAD_LEFT);
        foreach ($sorotan as $pilihan) {
            if ($id === $pilihan['id']) {
                $provinsiPilihan[$id] = $provinsi;
            }
        }
    }

    $pathKabupaten = [];
    foreach ($sorotan as $pilihan) {
        if (isset($provinsiPilihan[$pilihan['id']])) {
            $pathKabupaten[] = '/regencies/' . $pilihan['id'] . '.json';
        }
    }
    if ($pathKabupaten !== []) {
        $responsKabupaten = Wilayah::ambilBanyak($pathKabupaten);
        foreach ($sorotan as $pilihan) {
            $path = '/regencies/' . $pilihan['id'] . '.json';
            if (isset($responsKabupaten[$path]) && is_array($responsKabupaten[$path])) {
                $jumlahKabupaten[$pilihan['id']] = count($responsKabupaten[$path]);
            }
        }
    }
} catch (ApiException $ex) {
    $jumlahProvinsi = '—';
    $galatApi = $ex->getMessage();
}

$statistikStatis = [
    [
        'level' => 2,
        'angka' => '514',
        'judul' => 'Kabupaten & Kota',
        'deskripsi' => 'Terdiri dari 416 Kabupaten dan 98 Kota madya otonom di seluruh kepulauan Indonesia.',
        'catatan' => '416 Kab • 98 Kota',
        'ikon' => '<path d="M4 20h16M6 20V8l6-4 6 4v12M9 10h.01M15 10h.01M9 14h.01M15 14h.01M11 20v-3h2v3"/>',
    ],
    [
        'level' => 3,
        'angka' => '7.288',
        'judul' => 'Kecamatan / Distrik',
        'deskripsi' => 'Wilayah kerja camat sebagai koordinator perangkat daerah dan pembina desa/kelurahan.',
        'catatan' => 'Standar Permendagri',
        'ikon' => '<path d="M4 20h16M6 20V9l6-5 6 5v11M9 12h6M9 16h6"/>',
    ],
    [
        'level' => 4,
        'angka' => '83.971',
        'judul' => 'Kelurahan & Desa',
        'deskripsi' => 'Unit administratif basis komunitas, mencakup 75.265 desa dan 8.706 kelurahan.',
        'catatan' => 'Granularitas Tertinggi',
        'ikon' => '<path d="m3 11 9-7 9 7M5 10v10h14V10M9 20v-6h6v6M4 20h16"/>',
    ],
];

$statistik = [
    [
        'level' => 1,
        'angka' => $jumlahProvinsi,
        'judul' => 'Provinsi',
        'deskripsi' => 'Tingkat satu pemerintahan daerah otonom termasuk Daerah Otonom Baru di Papua.',
        'catatan' => 'Kode BPS: 11 - 96',
        'ikon' => '<path d="M4 20h16M6 20V9l6-5 6 5v11M9 12h.01M15 12h.01M9 16h.01M15 16h.01"/>',
    ],
    ...$statistikStatis,
];
?>

<div class="info-strip">
  <div class="container info-strip__inner">
    <p><span class="info-strip__titik" aria-hidden="true"></span>Katalog Geospasial <span>•</span> Data API Wilayah Indonesia</p>
    <p><span>Standar ISO 19115</span><span class="info-strip__pemisah">/</span>Sistem Referensi Geospasial Tunggal</p>
  </div>
</div>

<section class="beranda-hero">
  <div class="container beranda-hero__grid">
    <div class="beranda-hero__konten">
      <p class="badge badge--peach beranda-hero__badge">Inisiatif Terbuka Kartografi Republik</p>
      <h1 data-split-title>Menelusuri Nusantara dari Sabang hingga Merauke dalam Satu Atlas Digital</h1>
      <p class="beranda-hero__deskripsi">Eksplorasi data administratif wilayah Indonesia secara berjenjang dari <?= e($jumlahProvinsi) ?> Provinsi hingga 83.971 Kelurahan &amp; Desa dengan standar kode resmi Kemendagri &amp; BPS.</p>
      <div class="beranda-hero__aksi">
        <a class="btn btn--hijau" href="<?= e(url_halaman('provinsi')) ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5z"/></svg>
          Mulai Jelajahi Wilayah
        </a>
        <a class="btn btn--putih" href="https://github.com/emsifa/api-wilayah-indonesia" target="_blank" rel="noopener noreferrer">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M14 3h7v7M10 14 21 3M19 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h6"/></svg>
          Dokumentasi API
        </a>
      </div>
      <ul class="beranda-hero__fitur" aria-label="Keunggulan layanan">
        <li><span aria-hidden="true">✓</span>Akses Tanpa Kunci API</li>
        <li><span aria-hidden="true">✓</span>Format JSON &amp; REST</li>
        <li><span aria-hidden="true">✓</span>Pembaruan Berkala</li>
      </ul>
    </div>
    <div class="beranda-hero__visual" aria-label="Ringkasan data Republik Indonesia">
      <div class="beranda-peta">
        <span class="beranda-peta__label">Peta Administratif Indonesia</span>
        <span class="beranda-peta__daratan beranda-peta__daratan--utama" aria-hidden="true"></span>
        <span class="beranda-peta__daratan beranda-peta__daratan--timur" aria-hidden="true"></span>
        <span class="beranda-peta__daratan beranda-peta__daratan--selatan" aria-hidden="true"></span>
        <span class="beranda-peta__nama">Republik Indonesia</span>
        <span class="badge beranda-peta__live"><span></span> LIVE</span>
      </div>
      <div class="beranda-hero__data">
        <div><span>Hierarki Teratas</span><strong><?= e($jumlahProvinsi) ?> Provinsi</strong></div>
        <div><span>Titik Koordinat Utama</span><strong class="kode">0.7893° S, 113.9213° E</strong></div>
        <div class="beranda-hero__kodifikasi"><span>Format Kodifikasi</span><strong class="kode">XX.XX.XXX.XXX</strong></div>
      </div>
    </div>
  </div>
</section>

<section class="container statistik" aria-label="Ringkasan hierarki wilayah">
  <div class="statistik__grid">
    <?php foreach ($statistik as $item): ?>
      <article class="kartu statistik__kartu" data-card>
        <div class="statistik__atas">
          <span class="statistik__ikon statistik__ikon--<?= e((string) $item['level']) ?>" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?= $item['ikon'] ?></svg>
          </span>
          <span class="badge badge--abu">Level <?= e((string) $item['level']) ?></span>
        </div>
        <strong class="statistik__angka"><?= e($item['angka']) ?></strong>
        <h3><?= e($item['judul']) ?></h3>
        <p><?= e($item['deskripsi']) ?></p>
        <div class="statistik__bawah"><span class="kode"><?= e($item['catatan']) ?></span><span aria-hidden="true">→</span></div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="beranda-hierarki">
  <div class="container">
    <div class="bagian-judul beranda-hierarki__judul">
      <div>
        <p class="eyebrow">Arsitektur Hierarki Geospasial</p>
        <h2 data-split-title>Alur Penelusuran Berjenjang</h2>
      </div>
      <p>Setiap jenjang memiliki keterikatan relasional berkode unik yang mempermudah agregasi data sensus, logistik, dan batas spasial.</p>
    </div>
    <div class="langkah__grid">
      <?php
      $langkah = [
          ['nomor' => '1', 'tingkat' => 'Tingkat I', 'judul' => 'Pilih Provinsi', 'deskripsi' => 'Pintu gerbang administrasi seluruh provinsi. Menampilkan ringkasan regional, ibu kota provinsi, dan sebaran kabupaten.', 'kode' => '32'],
          ['nomor' => '2', 'tingkat' => 'Tingkat II', 'judul' => 'Pilih Kabupaten / Kota', 'deskripsi' => 'Klasifikasi kota otonom atau kabupaten agraris beserta jumlah kecamatan di dalamnya.', 'kode' => '32.04'],
          ['nomor' => '3', 'tingkat' => 'Tingkat III', 'judul' => 'Jelajahi Kecamatan', 'deskripsi' => 'Satuan kewilayahan tingkat tiga yang membawahi desa dan kelurahan.', 'kode' => '32.04.050'],
          ['nomor' => '4', 'tingkat' => 'Tingkat IV', 'judul' => 'Temukan Kelurahan / Desa', 'deskripsi' => 'Ujung hierarki dengan kode wilayah siap salin untuk keperluan riset dan aplikasi.', 'kode' => '32.04.050.001'],
      ];
      foreach ($langkah as $index => $item):
      ?>
        <article class="langkah kartu" data-card>
          <span class="langkah__nomor langkah__nomor--<?= e((string) ($index + 1)) ?>"><?= e($item['nomor']) ?></span>
          <span class="langkah__tingkat"><?= e($item['tingkat']) ?></span>
          <h3><?= e($item['judul']) ?></h3>
          <p><?= e($item['deskripsi']) ?></p>
          <div class="langkah__kode">Kode Format: <strong class="kode"><?= e($item['kode']) ?></strong></div>
          <span class="langkah__watermark" aria-hidden="true">0<?= e($item['nomor']) ?></span>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="beranda-sorotan">
  <div class="container">
    <div class="bagian-judul beranda-sorotan__judul">
      <div>
        <p class="eyebrow">Kurasi Pilihan</p>
        <h2 data-split-title>Sorotan 6 Wilayah Utama</h2>
      </div>
      <a class="beranda-sorotan__semua" href="<?= e(url_halaman('provinsi')) ?>">Lihat Semua <?= e($jumlahProvinsi) ?> Provinsi <span aria-hidden="true">→</span></a>
    </div>
    <?php if ($galatApi !== null): ?>
      <?php state_error($galatApi); ?>
    <?php else: ?>
      <div class="sorotan__grid">
        <?php foreach ($sorotan as $index => $pilihan):
            $id = $pilihan['id'];
            if (!isset($provinsiPilihan[$id])) {
                continue;
            }
            $namaProvinsi = judul_wilayah((string) ($provinsiPilihan[$id]['name'] ?? ''));
            if ($namaProvinsi === '') {
                continue;
            }
            $jumlahWilayah = $jumlahKabupaten[$id] ?? '—';
        ?>
          <article class="kartu sorotan" data-card>
            <div class="sorotan__visual sorotan__visual--<?= e((string) ($index + 1)) ?>">
              <span class="badge sorotan__kode">Kode: <?= e($id) ?></span>
              <div><span><?= e($pilihan['label']) ?></span><h3><?= e($namaProvinsi) ?></h3></div>
            </div>
            <div class="sorotan__isi">
              <div class="sorotan__info">
                <div><span>Administratif</span><strong><?= e((string) $jumlahWilayah) ?> Kab/Kota</strong></div>
                <div><span>Kode Wilayah</span><strong class="kode"><?= e($id) ?></strong></div>
              </div>
              <p><?= e($pilihan['deskripsi']) ?></p>
              <a href="<?= e(url_halaman('kabupaten', ['provinsi' => $id])) ?>">Buka Hierarki Wilayah <span aria-hidden="true">→</span></a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="simulator">
  <div class="container">
    <div class="simulator__intro">
      <p class="eyebrow">Ketahanan Sistem Data</p>
      <h2 data-split-title>Simulator Status Permintaan Data</h2>
      <p>Periksa perilaku antarmuka saat berkomunikasi dengan endpoint data melalui simulator status respons interaktif di bawah.</p>
    </div>
    <div class="kartu simulator__panel" data-card>
      <div class="simulator__tabs" role="tablist" aria-label="Pilih status simulasi">
        <button class="simulator__tab is-aktif" id="tab-loading" type="button" role="tab" aria-selected="true" aria-controls="simulator-loading" data-simulator-tab="loading">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M6 2h12M6 22h12M8 2v5l4 5-4 5v5M16 2v5l-4 5 4 5v5"/></svg>
          Loading Skeleton
        </button>
        <button class="simulator__tab" id="tab-empty" type="button" role="tab" aria-selected="false" aria-controls="simulator-empty" data-simulator-tab="empty">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 4h16l-6 7v7l-4 2v-9zM3 3l18 18"/></svg>
          Data Kosong (Empty)
        </button>
      </div>
      <div class="simulator__isi" id="simulator-loading" role="tabpanel" aria-labelledby="tab-loading" data-simulator-panel="loading">
        <div class="simulator__skeleton">
          <div class="simulator__skeleton-atas"><span class="skeleton"></span><span class="skeleton"></span></div>
          <span class="skeleton simulator__skeleton-baris"></span>
          <div class="simulator__skeleton-kartu"><span class="skeleton"></span><span class="skeleton"></span><span class="skeleton"></span></div>
          <span class="skeleton simulator__skeleton-bawah"></span>
        </div>
      </div>
      <div class="simulator__isi" id="simulator-empty" role="tabpanel" aria-labelledby="tab-empty" data-simulator-panel="empty" hidden>
        <?php state_kosong('Belum Ada Data', 'Belum ada data untuk ditampilkan. Coba pilih wilayah atau periksa kembali permintaan Anda.'); ?>
      </div>
      <div class="simulator__footer">
        <span class="kode">Endpoint: /provinces.json</span>
        <span><i aria-hidden="true"></i>Simulator Siap Pakai</span>
      </div>
    </div>
  </div>
</section>

<section class="container ajakan-wrap">
  <div class="ajakan">
    <svg class="ajakan__kontur" viewBox="0 0 900 320" fill="none" aria-hidden="true">
      <path d="M-30 92C125 33 205 138 342 91s191-59 329-14 186 14 259-8M-30 128c149-62 235 47 371 1s192-59 330-14 186 14 259-8M-30 164c149-62 235 47 371 1s192-59 330-14 186 14 259-8"/>
      <ellipse cx="732" cy="125" rx="112" ry="76"/><ellipse cx="732" cy="125" rx="73" ry="47"/><ellipse cx="732" cy="125" rx="17" ry="11"/>
    </svg>
    <div class="ajakan__konten">
      <p class="badge badge--mint"><span aria-hidden="true">✦</span> Eksplorasi Tak Terbatas</p>
      <h2 data-split-title>Mulai Penelusuran dari <?= e($jumlahProvinsi) ?> Provinsi Nusantara</h2>
      <p>Dapatkan akses penuh ke simpul kodifikasi wilayah, unduh rekapitulasi data, dan terapkan pada proyek riset atau sistem aplikasi Anda secara instan.</p>
      <div class="ajakan__aksi">
        <a class="btn btn--karat" href="<?= e(url_halaman('provinsi')) ?>">Mulai dari Tingkat Provinsi <span aria-hidden="true">→</span></a>
        <a class="btn ajakan__unduh" href="<?= e(url_halaman('beranda', ['unduh' => 'provinsi'])) ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v4h14v-4"/></svg>
          Unduh Rekapitulasi CSV
        </a>
      </div>
    </div>
  </div>
</section>

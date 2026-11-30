<?php
// Halaman Provinsi (Tahap 3): daftar provinsi + pencarian, filter gugus, dan urutan.
$judulHalaman = 'Provinsi';
$halamanAktif = 'provinsi';
$cssHalaman   = 'provinsi';
$jsHalaman    = 'provinsi';

// ---- Data statis ----

// Gugus kepulauan -> kode provinsi.
$gugusKode = [
    'Sumatera'             => ['11', '12', '13', '14', '15', '16', '17', '18', '19', '21'],
    'Jawa'                 => ['31', '32', '33', '34', '35', '36'],
    'Kalimantan'           => ['61', '62', '63', '64', '65'],
    'Sulawesi'             => ['71', '72', '73', '74', '75', '76'],
    'Bali & Nusa Tenggara' => ['51', '52', '53'],
    'Maluku & Papua'       => ['81', '82', '91', '92', '93', '94', '95', '96'],
];

// Deskripsi singkat per id provinsi.
$deskripsiProvinsi = [
    '11' => 'Daerah Istimewa di ujung barat Sumatra dengan otonomi khusus syariat dan kekayaan maritim Selat Malaka.',
    '12' => 'Pusat ekonomi barat kepulauan dengan bentang Danau Toba serta perkebunan dataran tinggi.',
    '13' => 'Bentang alam Bukit Barisan, kebudayaan luhur Minangkabau, dan garis pesisir Samudra Hindia.',
    '14' => 'Pusat peradaban Melayu dengan kekayaan energi bumi dan perkebunan kelapa sawit terluas.',
    '31' => 'Daerah Khusus Ibukota, episentrum ekonomi finansial nasional dengan struktur administratif terpadu.',
    '32' => 'Provinsi dengan populasi terpadat di Indonesia, membentang dari industri manufaktur hingga Tatar Pasundan.',
    '33' => 'Jantung sejarah peradaban Jawa berpusat pada lumbung pangan agraris dan warisan cagar budaya.',
    '34' => 'Daerah Istimewa berbentuk kesultanan konstitusional, episentrum pendidikan dan seni nusantara.',
    '35' => 'Pintu gerbang maritim timur Indonesia dengan integrasi agroindustri dan klaster maritim Surabaya.',
    '51' => 'Pulau dewata berkarakter agraris Subak dan pariwisata kelas dunia dengan adat istiadat kokoh.',
    '64' => 'Wilayah lokus Ibu Kota Nusantara (IKN), kaya akan cadangan mineral, hutan tropis, dan pesisir Mahakam.',
    '73' => 'Hub maritim kawasan timur nusantara dengan ketahanan pangan terpadu Bugis-Makassar dan Toraja.',
    '81' => 'Gugusan kepulauan rempah bersejarah dunia dengan lumbung ikan nasional Laut Banda.',
    '91' => 'Gerbang kedaulatan timur Indonesia di Teluk Yos Sudarso dengan keanekaragaman hayati dan kebudayaan asli.',
];

// Peta kode provinsi -> nama gugus.
$petaGugus = [];
foreach ($gugusKode as $namaGugus => $daftarKode) {
    foreach ($daftarKode as $kode) {
        $petaGugus[$kode] = $namaGugus;
    }
}

// "Bali & Nusa Tenggara" -> "bali-nusa-tenggara" (dipakai di atribut data-gugus).
function slug_gugus(string $nama): string
{
    return trim(strtolower(preg_replace('/[^a-z0-9]+/i', '-', $nama)), '-');
}

// state_error() bawaan, dengan label tombol "Coba Muat Ulang".
function state_error_muat_ulang(string $pesan): void
{
    ob_start();
    state_error($pesan);
    echo str_replace('>Coba Lagi<', '>Coba Muat Ulang<', ob_get_clean());
}

// ---- Data dari API ----
$provinsi     = [];   // daftar provinsi siap tampil
$totalKabKota = 0;    // total kab/kota (dihitung dari respons)
$galat        = null; // pesan error bila API gagal

try {
    $daftar = Wilayah::provinsi();
    usort($daftar, fn($a, $b) => strcmp((string) ($a['id'] ?? ''), (string) ($b['id'] ?? '')));

    // Ambil kab/kota semua provinsi sekaligus (paralel, ter-cache).
    $paths = [];
    foreach ($daftar as $p) {
        $paths[] = '/regencies/' . ($p['id'] ?? '') . '.json';
    }
    $hasilKab = Wilayah::ambilBanyak($paths);

    foreach ($daftar as $p) {
        $id   = (string) ($p['id'] ?? '');
        $nama = (string) ($p['name'] ?? '');
        if ($id === '' || $nama === '') {
            continue;
        }
        $gugus = $petaGugus[$id] ?? 'Lainnya';

        // Hitung Kab dan Kota dari daftar kab/kota provinsi ini.
        $kab = null;
        $kota = null;
        $reg = $hasilKab['/regencies/' . $id . '.json'] ?? null;
        if (is_array($reg)) {
            $kab = 0;
            $kota = 0;
            foreach ($reg as $r) {
                if (jenis_wilayah((string) ($r['name'] ?? '')) === 'kota') {
                    $kota++;
                } else {
                    $kab++;
                }
            }
            $totalKabKota += count($reg);
        }

        $provinsi[] = [
            'id'        => $id,
            'judul'     => judul_wilayah($nama),
            'gugus'     => $gugus,
            'slug'      => slug_gugus($gugus),
            'deskripsi' => $deskripsiProvinsi[$id] ?? 'Provinsi di gugus ' . $gugus . '. Telusuri kabupaten dan kotanya.',
            'kab'       => $kab,
            'kota'      => $kota,
            'labelKota' => $id === '31' ? 'Kota Adm' : 'Kota',
        ];
    }
} catch (ApiException $ex) {
    $galat = $ex->getMessage();
}

$ok = $galat === null;
$jumlahProvinsi = count($provinsi);

// Jumlah provinsi per gugus (hanya gugus yang benar-benar ada).
$hitungGugus = [];
foreach ($provinsi as $p) {
    $hitungGugus[$p['gugus']] = ($hitungGugus[$p['gugus']] ?? 0) + 1;
}
$chipGugus = [];
foreach (array_keys($gugusKode) as $namaGugus) {
    if (!empty($hitungGugus[$namaGugus])) {
        $chipGugus[$namaGugus] = $hitungGugus[$namaGugus];
    }
}
$jumlahGugus = count($chipGugus);

$ikonCari = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>';
?>
<section class="container prov">

  <!-- 1. Breadcrumb -->
  <ol class="breadcrumb" aria-label="Breadcrumb">
    <li>
      <a class="prov__crumb" href="<?= e(url_halaman('beranda')) ?>">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.7 3.8 5.7 3.8 9s-1.3 6.3-3.8 9c-2.5-2.7-3.8-5.7-3.8-9S9.5 5.7 12 3z"/></svg>
        Indonesia
      </a>
    </li>
    <li><span class="badge badge--mint">Tingkat 1<?= $ok ? ' • ' . e((string) $jumlahProvinsi) . ' Provinsi' : '' ?></span></li>
  </ol>

  <!-- 2. Judul + ringkasan -->
  <header class="prov__hero">
    <div class="prov__hero-teks">
      <p class="eyebrow eyebrow--titik">Hierarki Pemerintahan Otonom</p>
      <h1 data-split-title><?= $ok ? 'Daftar ' . e((string) $jumlahProvinsi) . ' Provinsi Indonesia' : 'Daftar Provinsi Indonesia' ?></h1>
      <p class="prov__lead">Pilih provinsi untuk menelusuri kabupaten dan kota di bawah yurisdiksi administratif, lengkapi kode wilayah standar Kemendagri &amp; BPS.</p>
    </div>
    <?php if ($ok): ?>
      <div class="ringkas">
        <div class="ringkas__sel">
          <span class="ringkas__label">Cakupan</span>
          <strong class="ringkas__nilai"><?= e((string) $jumlahGugus) ?></strong>
          <span class="ringkas__ket">Gugus Kepulauan</span>
        </div>
        <div class="ringkas__sel">
          <span class="ringkas__label">Total Sub-wilayah</span>
          <strong class="ringkas__nilai"><?= e(number_format($totalKabKota, 0, ',', '.')) ?></strong>
          <span class="ringkas__ket">Kab / Kota</span>
        </div>
      </div>
    <?php endif; ?>
  </header>

  <?php if (!$ok): ?>
    <?php state_error_muat_ulang($galat); ?>
  <?php else: ?>

  <!-- 3. Pencarian -->
  <div class="cari">
    <span class="cari__ikon"><?= $ikonCari ?></span>
    <input type="search" id="cari-provinsi" class="cari__input" autocomplete="off"
           placeholder="Cari nama provinsi atau masukkan kode wilayah (misal: 32)..."
           aria-label="Cari provinsi berdasarkan nama atau kode wilayah">
    <kbd class="cari__kbd">Ctrl + K</kbd>
  </div>

  <!-- 4. Chip filter gugus -->
  <div class="chips" id="chip-gugus" role="group" aria-label="Filter gugus kepulauan">
    <button type="button" class="chip is-aktif" data-gugus="semua" aria-pressed="true">Semua (<?= e((string) $jumlahProvinsi) ?>)</button>
    <?php foreach ($chipGugus as $namaGugus => $jumlah): ?>
      <button type="button" class="chip" data-gugus="<?= e(slug_gugus($namaGugus)) ?>" aria-pressed="false"><?= e($namaGugus) ?> (<?= e((string) $jumlah) ?>)</button>
    <?php endforeach; ?>
  </div>

  <!-- 5. Baris info + urutan -->
  <div class="info">
    <p class="info__jumlah" aria-live="polite">Menampilkan: <strong id="jumlah-tampil"><?= e((string) $jumlahProvinsi) ?></strong> Provinsi</p>
    <label class="info__urut">
      <span>Urutkan:</span>
      <select id="urut-provinsi" class="info__select">
        <option value="kode">Kode Administrasi</option>
        <option value="nama">Nama A-Z</option>
      </select>
    </label>
  </div>

  <!-- 6. Grid kartu provinsi -->
  <div class="prov-grid" id="grid-provinsi">
    <?php foreach ($provinsi as $p): ?>
      <article class="kartu prov-card" data-card
               data-kode="<?= e($p['id']) ?>"
               data-nama="<?= e(mb_strtolower($p['judul'], 'UTF-8')) ?>"
               data-gugus="<?= e($p['slug']) ?>">
        <div class="prov-card__badan">
          <div class="prov-card__atas">
            <span class="prov-card__kode">
              <span class="badge badge--abu kode">KODE <?= e($p['id']) ?></span>
              <?php if ($p['id'] === '64'): ?><span class="badge badge--ikn">IKN</span><?php endif; ?>
            </span>
            <span class="prov-card__gugus"><?= e($p['gugus']) ?></span>
          </div>
          <h3 class="prov-card__nama"><?= e($p['judul']) ?></h3>
          <p class="prov-card__desk"><?= e($p['deskripsi']) ?></p>
        </div>
        <div class="prov-card__bar">
          <span class="prov-card__jumlah">
            <?php if ($p['kab'] !== null): ?>
              <?= e((string) $p['kab']) ?> Kab • <?= e((string) $p['kota']) ?> <?= e($p['labelKota']) ?>
            <?php else: ?>
              Jumlah belum termuat
            <?php endif; ?>
          </span>
          <a class="prov-card__jelajah" href="<?= e(url_halaman('kabupaten', ['provinsi' => $p['id']])) ?>" aria-label="Jelajah <?= e($p['judul']) ?>">Jelajah <span aria-hidden="true">→</span></a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>

  <!-- State kosong (ditampilkan JS bila hasil 0) -->
  <div class="state" id="kosong-provinsi" hidden>
    <div class="state__ikon" aria-hidden="true"><?= $ikonCari ?></div>
    <h3 class="state__judul" id="kosong-judul">Wilayah tidak ditemukan</h3>
    <p class="state__pesan">Pastikan ejaan nama provinsi benar atau gunakan kode 2-digit resmi kementerian dalam negeri.</p>
    <button type="button" class="btn btn--hijau" id="reset-filter">Reset Filter &amp; Pencarian</button>
  </div>

  <?php endif; ?>

  <!-- 7. Panel standardisasi geospasial -->
  <section class="panel" data-card>
    <div class="panel__teks">
      <p class="eyebrow">Standardisasi Geospasial</p>
      <h2 data-split-title>Kode Wilayah Kemendagri &amp; BPS</h2>
      <p>Sistem desimal bertingkat memastikan interoperabilitas data statistik dan kependudukan: dua digit awal merepresentasikan provinsi, diikuti kode kabupaten/kota, kecamatan, hingga desa.</p>
    </div>
    <div class="panel__kode" aria-label="Struktur kode wilayah">
      <span class="kode-chip kode-chip--hijau">32 PROVINSI</span>
      <span class="kode-titik" aria-hidden="true">•</span>
      <span class="kode-chip">04 KAB/KOTA</span>
      <span class="kode-titik" aria-hidden="true">•</span>
      <span class="kode-chip">010 KECAMATAN</span>
      <span class="kode-titik" aria-hidden="true">•</span>
      <span class="kode-chip">001 KEL/DESA</span>
    </div>
  </section>

  <!-- 8. Komponen State Showcase -->
  <hr class="prov__garis">
  <section class="showcase">
    <span class="badge badge--peach">PREVIEW SPESIFIKASI</span>
    <h3 class="showcase__judul">Komponen State Showcase</h3>
    <p class="showcase__desk">Rujukan visual untuk penanganan siklus sistem: fase pemuatan dinamis (Skeleton Shimmer), kondisi ketiadaan hasil pencarian (Empty Search), serta kegagalan respons endpoint (Error State).</p>

    <div class="showcase__blok">
      <div class="showcase__kepala">
        <h4>State Loading Skeleton</h4>
        <span class="showcase__ket">Efek Shimmer Hangat • 3 Kartu Pola</span>
      </div>
      <div class="prov-grid">
        <?php for ($i = 0; $i < 3; $i++): ?>
          <div class="kartu skel-kartu" aria-hidden="true">
            <div class="skeleton skel--chip"></div>
            <div class="skeleton skel--judul"></div>
            <div class="skeleton skel--baris"></div>
            <div class="skeleton skel--baris skel--pendek"></div>
          </div>
        <?php endfor; ?>
      </div>
    </div>

    <div class="showcase__blok">
      <div class="showcase__kepala"><h4>State Empty Search</h4></div>
      <div class="state state--lebar">
        <div class="state__ikon" aria-hidden="true"><?= $ikonCari ?></div>
        <h3 class="state__judul">Wilayah tidak ditemukan untuk pencarian ‘Atlantis’</h3>
        <p class="state__pesan">Pastikan ejaan nama provinsi benar atau gunakan kode 2-digit resmi kementerian dalam negeri.</p>
        <button type="button" class="btn btn--hijau">Reset Filter &amp; Pencarian</button>
      </div>
    </div>

    <div class="showcase__blok">
      <div class="showcase__kepala"><h4>State Error</h4></div>
      <div class="state--lebar-wrap">
        <?php state_error_muat_ulang('Gagal terhubung ke endpoint API Wilayah Indonesia. Periksa koneksi internet, lalu coba muat ulang.'); ?>
      </div>
    </div>
  </section>

</section>
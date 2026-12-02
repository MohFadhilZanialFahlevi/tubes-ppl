<?php
// Halaman Kecamatan (Tahap 5): daftar kecamatan & daftar kelurahan/desa (ujung hierarki).
$judulHalaman = 'Kecamatan';
$halamanAktif = 'provinsi';
$cssHalaman   = 'kecamatan';
$jsHalaman    = 'kecamatan';

// Validasi parameter kabupaten (wajib 4 digit angka).
$idKab = preg_replace('/\D/', '', (string) ($_GET['kabupaten'] ?? ''));
if (strlen($idKab) !== 4) {
    header('Location: ' . url_halaman('provinsi'));
    exit;
}

$idKecParam = preg_replace('/\D/', '', (string) ($_GET['kecamatan'] ?? ''));
$tabAktif   = ($_GET['tab'] ?? '') === 'kelurahan' ? 'kelurahan' : 'kecamatan';

// state_error() bawaan, dengan label tombol "Coba Muat Ulang".
function state_error_muat_ulang(string $pesan): void
{
    ob_start();
    state_error($pesan);
    echo str_replace('>Coba Lagi<', '>Coba Muat Ulang<', ob_get_clean());
}

// ---- Data dari API ----
$galat          = null;
$tidakDitemukan = false;

$kab            = [];
$prov           = [];
$daftarKec      = [];
$kecTerpilih    = null;
$daftarKel      = [];
$totalKelurahan = '—';

try {
    $kab       = Wilayah::detailKabupaten($idKab);
    $daftarKec = Wilayah::kecamatan($idKab);

    if (empty($kab['id']) || empty($daftarKec)) {
        $tidakDitemukan = true;
    } else {
        $idProv = (string) ($kab['province_id'] ?? substr($idKab, 0, 2));
        $prov   = Wilayah::detailProvinsi($idProv);

        // Urutkan kecamatan berdasarkan ID
        usort($daftarKec, fn($a, $b) => strcmp((string) ($a['id'] ?? ''), (string) ($b['id'] ?? '')));

        // Tentukan kecamatan terpilih (dari &kecamatan= jika valid & milik kabupaten ini, selain itu urutan pertama)
        foreach ($daftarKec as $item) {
            if (($item['id'] ?? '') === $idKecParam) {
                $kecTerpilih = $item;
                break;
            }
        }
        if ($kecTerpilih === null) {
            $kecTerpilih = $daftarKec[0];
        }

        $idKecTerpilih = (string) $kecTerpilih['id'];
        $daftarKel     = Wilayah::kelurahan($idKecTerpilih);
        usort($daftarKel, fn($a, $b) => strcmp((string) ($a['id'] ?? ''), (string) ($b['id'] ?? '')));

        // Hitung total kelurahan/desa seluruh kabupaten/kota secara paralel (ter-cache)
        $paths = [];
        foreach ($daftarKec as $item) {
            $paths[] = '/villages/' . ($item['id'] ?? '') . '.json';
        }
        $hasilBanyak = Wilayah::ambilBanyak($paths);

        $jumlahSemua = 0;
        $semuaSukses = true;
        foreach ($hasilBanyak as $isi) {
            if (is_array($isi)) {
                $jumlahSemua += count($isi);
            } else {
                $semuaSukses = false;
            }
        }
        if ($semuaSukses) {
            $totalKelurahan = number_format($jumlahSemua, 0, ',', '.');
        }
    }
} catch (ApiException $ex) {
    $galat = $ex->getMessage();
}
?>
<section class="container kec">
  <?php if ($galat !== null): ?>
    <?php state_error_muat_ulang($galat); ?>

  <?php elseif ($tidakDitemukan): ?>
    <?php state_kosong(
        'Kabupaten atau Kota Tidak Ditemukan',
        'Data wilayah untuk kode yang diminta tidak tersedia di API Wilayah Indonesia.',
        'Kembali ke Daftar Provinsi',
        url_halaman('provinsi')
    ); ?>

  <?php else: ?>
    <?php
    $namaProv      = judul_wilayah((string) ($prov['name'] ?? 'Provinsi'));
    $namaKab       = judul_wilayah((string) ($kab['name'] ?? 'Kabupaten/Kota'));
    $namaKecAktif  = judul_wilayah((string) ($kecTerpilih['name'] ?? ''));
    $kodeKabFormat = format_kode($idKab);
    $kodeKecFormat = format_kode((string) $kecTerpilih['id']);
    $kelAwal       = !empty($daftarKel) ? judul_wilayah((string) ($daftarKel[0]['name'] ?? '')) : 'Belum ada data';
    $waktuSinkron  = date('d M Y H:i');
    ?>

    <!-- 1. Breadcrumb -->
    <ol class="breadcrumb" aria-label="Breadcrumb">
      <li>
        <a class="kec__crumb" href="<?= e(url_halaman('beranda')) ?>">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.7 3.8 5.7 3.8 9s-1.3 6.3-3.8 9c-2.5-2.7-3.8-5.7-3.8-9S9.5 5.7 12 3z"/></svg>
          Indonesia
        </a>
      </li>
      <li><a href="<?= e(url_halaman('kabupaten', ['provinsi' => $idProv])) ?>"><?= e($namaProv) ?></a></li>
      <li><a href="<?= e(url_halaman('kecamatan', ['kabupaten' => $idKab])) ?>"><?= e($namaKab) ?></a></li>
      <li>Kecamatan <?= e($namaKecAktif) ?></li>
      <li><span class="badge badge--peach" id="breadcrumb-kelurahan"><?= e($kelAwal) ?></span></li>
    </ol>

    <!-- 2. Kartu Hero -->
    <header class="kec__hero" data-card>
      <div class="kec__hero-teks">
        <div class="kec__hero-meta">
          <p class="eyebrow">Katalog Kartografis Wilayah Administrasi</p>
          <span class="badge badge--abu kode">Kode Standar Kemendagri: <?= e($kodeKabFormat) ?></span>
        </div>
        <h1 data-split-title>Eksplorasi Tingkat 3 &amp; 4 Wilayah <?= e($namaKab) ?></h1>
        <p class="kec__lead">Menavigasi pembagian administratif terperinci dari entitas Kecamatan hingga unit pemukiman terbawah (Kelurahan/Desa) dengan rujukan kodefikasi geospasial terpadu.</p>
      </div>

      <div class="cakupan-box">
        <div class="cakupan-box__ikon" aria-hidden="true">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
        </div>
        <div>
          <span class="cakupan-box__label">Cakupan Wilayah</span>
          <strong class="cakupan-box__nilai"><?= e((string) count($daftarKec)) ?> Kecamatan • <?= e($totalKelurahan) ?> Kelurahan/Desa</strong>
        </div>
      </div>
    </header>

    <!-- 3. Tab Segmen & Legenda -->
    <div class="tab-bar">
      <div class="tab-segmen" role="tablist" aria-label="Pilihan tampilan tingkat wilayah">
        <button type="button" role="tab"
                class="tab-segmen__btn <?= $tabAktif === 'kecamatan' ? 'is-aktif' : '' ?>"
                data-tab-target="panel-kecamatan"
                aria-selected="<?= $tabAktif === 'kecamatan' ? 'true' : 'false' ?>">
          Tampilan Kecamatan (Tingkat 3)
        </button>
        <button type="button" role="tab"
                class="tab-segmen__btn <?= $tabAktif === 'kelurahan' ? 'is-aktif' : '' ?>"
                data-tab-target="panel-kelurahan"
                aria-selected="<?= $tabAktif === 'kelurahan' ? 'true' : 'false' ?>">
          Tampilan Kelurahan/Desa (Tingkat 4 – Ujung Hierarki)
        </button>
      </div>

      <div class="tab-legenda">
        <span class="tab-legenda__item"><i class="dot dot--hijau"></i> Aktif Terpilih</span>
        <span class="tab-legenda__item"><i class="dot dot--karat"></i> Titik Fokus: <?= e($namaKecAktif) ?></span>
      </div>
    </div>

    <!-- 4 & 5A. Panel Tab Kelurahan/Desa -->
    <section id="panel-kelurahan" class="tab-panel" <?= $tabAktif === 'kelurahan' ? '' : 'hidden' ?> role="tabpanel">
      <!-- Kotak Peach Ujung Hierarki -->
      <div class="info-ujung" data-card>
        <div class="info-ujung__ikon" aria-hidden="true">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/></svg>
        </div>
        <div>
          <h3 class="info-ujung__judul">Ujung Hierarki Administratif</h3>
          <p class="info-ujung__teks">Tidak ada turunan wilayah legal formal lebih lanjut di bawah unit Desa/Kelurahan dalam tata kelola administrasi Republik Indonesia. Rukun Warga (RW) dan Rukun Tetangga (RT) merupakan lembaga kemasyarakatan lokal non-pemerintah.</p>
        </div>
      </div>

      <!-- Kartu Putih Daftar Kelurahan/Desa -->
      <div class="kartu kel-panel">
        <div class="kel-panel__kepala">
          <div>
            <p class="eyebrow">Wilayah Tingkat IV • Kecamatan <?= e(mb_strtoupper($namaKecAktif, 'UTF-8')) ?></p>
            <h2 data-split-title>Daftar Kelurahan di <?= e($namaKecAktif) ?> (<?= e($kodeKecFormat) ?>)</h2>
          </div>
          <div class="kel-panel__total">
            <span>Jumlah Kelurahan/Desa:</span>
            <strong><?= e((string) count($daftarKel)) ?></strong>
          </div>
        </div>

        <?php if (empty($daftarKel)): ?>
          <?php state_kosong('Belum Ada Data Kelurahan/Desa', 'Endpoint tidak mengembalikan daftar kelurahan atau desa untuk kecamatan ini.'); ?>
        <?php else: ?>
          <ul class="kel-list" id="daftar-kelurahan">
            <?php foreach ($daftarKel as $i => $kel): ?>
              <?php
              $nomor     = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT);
              $namaKel   = judul_wilayah((string) ($kel['name'] ?? ''));
              $kodeKel   = format_kode((string) ($kel['id'] ?? ''));
              $isPertama = ($i === 0);
              ?>
              <li class="kel-item <?= $isPertama ? 'is-aktif' : '' ?>"
                  data-card
                  data-nama-kel="<?= e($namaKel) ?>">
                <div class="kel-item__kiri">
                  <span class="kel-item__nomor"><?= e($nomor) ?></span>
                  <div class="kel-item__identitas">
                    <strong class="kel-item__nama"><?= e($namaKel) ?></strong>
                    <div class="kel-item__badges">
                      <span class="badge badge--mint">Kelurahan/Desa</span>
                      <span class="badge badge--abu">Ujung Hierarki</span>
                    </div>
                  </div>
                </div>

                <div class="kel-item__kanan">
                  <span class="kel-item__kode kode"><?= e($kodeKel) ?></span>
                  <button type="button" class="btn btn--putih btn-salin" data-kode="<?= e($kodeKel) ?>" aria-label="Salin kode <?= e($kodeKel) ?>">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                    <span class="btn-salin__teks">Salin Kode</span>
                  </button>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </section>

    <!-- 5B. Panel Tab Kecamatan (Grid 3 Kolom) -->
    <section id="panel-kecamatan" class="tab-panel" <?= $tabAktif === 'kecamatan' ? '' : 'hidden' ?> role="tabpanel">
      <div class="kec-grid">
        <?php foreach ($daftarKec as $kec): ?>
          <?php
          $idKecItem   = (string) ($kec['id'] ?? '');
          $namaKecItem = judul_wilayah((string) ($kec['name'] ?? ''));
          $kodeKecItem = format_kode($idKecItem);
          $isFokus     = ($idKecItem === (string) $kecTerpilih['id']);
          $urlDetail   = url_halaman('kecamatan', [
              'kabupaten' => $idKab,
              'kecamatan' => $idKecItem,
              'tab'       => 'kelurahan',
          ]);
          ?>
          <article class="kartu kec-card <?= $isFokus ? 'is-fokus' : '' ?>" data-card>
            <div class="kec-card__atas">
              <span class="badge badge--abu kode"><?= e($kodeKecItem) ?></span>
              <?php if ($isFokus): ?>
                <span class="badge badge--mint">Titik Fokus</span>
              <?php endif; ?>
            </div>
            <h3 class="kec-card__nama"><?= e($namaKecItem) ?></h3>
            <div class="kec-card__bawah">
              <a class="kec-card__link" href="<?= e($urlDetail) ?>">Lihat Kelurahan/Desa <span aria-hidden="true">→</span></a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- 6. Dua Kartu Sejajar Bawah -->
    <section class="kec-bawah">
      <!-- Kartu Kiri: Kartogram Placeholder -->
      <article class="kartu peta-card" data-card>
        <div class="peta-card__kepala">
          <span class="peta-card__ikon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/><line x1="8" y1="2" x2="8" y2="18"/><line x1="16" y1="6" x2="16" y2="22"/></svg>
          </span>
          <div>
            <h3>Kartogram Wilayah Geografis <?= e($namaKecAktif) ?></h3>
            <p class="peta-card__sub">Peta referensi topografi batas fisik wilayah (placeholder, API tidak menyediakan data geometri).</p>
          </div>
        </div>

        <div class="peta-kanvas" aria-hidden="true">
          <svg class="peta-kanvas__svg" viewBox="0 0 600 220" preserveAspectRatio="none">
            <defs>
              <pattern id="pola-peta" width="32" height="32" patternUnits="userSpaceOnUse">
                <path d="M 32 0 L 0 0 0 32" fill="none" stroke="#0F4A2B" stroke-opacity="0.08" stroke-width="1"/>
              </pattern>
            </defs>
            <rect width="600" height="220" fill="url(#pola-peta)" />
            <path d="M-20,160 C110,120 190,195 320,145 C440,100 510,165 620,120" fill="none" stroke="#0F4A2B" stroke-opacity="0.22" stroke-width="2"/>
            <path d="M-20,115 C130,75 220,150 360,95 C470,55 530,115 620,75" fill="none" stroke="#B03A0B" stroke-opacity="0.2" stroke-width="1.8" stroke-dasharray="6 5"/>
            <circle cx="300" cy="110" r="46" fill="none" stroke="#0F4A2B" stroke-opacity="0.16" stroke-width="1.5"/>
            <circle cx="300" cy="110" r="18" fill="#0F4A2B" fill-opacity="0.14"/>
            <circle cx="300" cy="110" r="5" fill="#B03A0B"/>
          </svg>
          <div class="peta-kanvas__badge">
            <i class="dot dot--hijau"></i>
            <span>Kecamatan <?= e($namaKecAktif) ?> • Terhubung ke Simpul Geospasial Nasional</span>
          </div>
        </div>
      </article>

      <!-- Kartu Kanan: Validasi Metadata Kemendagri -->
      <article class="kartu meta-card" data-card>
        <div>
          <div class="meta-card__ikon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
          </div>
          <h3>Validasi Metadata Kemendagri</h3>
          <p class="meta-card__teks">Kode wilayah administrasi mengacu pada data API Wilayah Indonesia dan dapat dicek silang dengan publikasi resmi Kemendagri.</p>
        </div>

        <div class="meta-card__kotak kode">
          <div><span>Kode Wilayah:</span> <strong><?= e($kodeKecFormat) ?></strong></div>
          <div><span>Terakhir Sinkron:</span> <strong><?= e($waktuSinkron) ?></strong></div>
        </div>
      </article>
    </section>
  <?php endif; ?>
</section>
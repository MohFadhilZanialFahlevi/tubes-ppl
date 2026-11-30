<?php
// Fungsi bantu umum.

// Escape HTML (wajib untuk semua output).
function e(?string $teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Bangun URL internal, mis. url_halaman('kabupaten', ['provinsi' => '32']).
function url_halaman(string $page, array $params = []): string
{
    return 'index.php?' . http_build_query(['page' => $page] + $params);
}

// URL aset + versi dari waktu ubah file (agar cache browser ikut segar).
function asset(string $path): string
{
    $file = dirname(__DIR__) . '/' . $path;
    $versi = is_file($file) ? filemtime($file) : 0;
    return $path . '?v=' . $versi;
}

// "DKI JAKARTA" -> "DKI Jakarta" (singkatan tetap kapital).
function judul_wilayah(string $nama): string
{
    $judul = mb_convert_case(mb_strtolower($nama, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
    return preg_replace_callback('/\b(dki|di|ikn)\b/iu', fn($m) => mb_strtoupper($m[1], 'UTF-8'), $judul);
}

// Hapus awalan jenis wilayah: "KABUPATEN SIMEULUE" -> "SIMEULUE".
function tanpa_awalan_wilayah(string $nama): string
{
    return preg_replace('/^(KAB\. ADM\.|KOTA ADM\.|KABUPATEN|KOTA)\s+/i', '', trim($nama));
}

// "kota" bila diawali KOTA, selain itu "kabupaten".
function jenis_wilayah(string $nama): string
{
    return stripos(trim($nama), 'KOTA') === 0 ? 'kota' : 'kabupaten';
}

// Kelompokkan kode 2.2.3.3, mis. "3273010001" -> "32.73.010.001".
function format_kode(string $kode): string
{
    $kode = preg_replace('/\D/', '', $kode);
    $bagian = [];
    foreach ([2, 2, 3, 3] as $panjang) {
        if ($kode === '') {
            break;
        }
        $bagian[] = substr($kode, 0, $panjang);
        $kode = substr($kode, $panjang);
    }
    return implode('.', $bagian);
}

// Komponen status kosong (ikon, judul, pesan, tombol opsional).
function state_kosong(string $judul, string $pesan, string $labelTombol = '', string $href = ''): void
{
    ?>
    <div class="state">
      <div class="state__ikon" aria-hidden="true">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
      </div>
      <h3 class="state__judul"><?= e($judul) ?></h3>
      <p class="state__pesan"><?= e($pesan) ?></p>
      <?php if ($labelTombol !== '' && $href !== ''): ?>
        <a class="btn btn--hijau" href="<?= e($href) ?>"><?= e($labelTombol) ?></a>
      <?php endif; ?>
    </div>
    <?php
}

// Komponen status error (dengan tombol coba lagi).
function state_error(string $pesan): void
{
    ?>
    <div class="state state--error" role="alert">
      <div class="state__ikon" aria-hidden="true">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5v.01"/></svg>
      </div>
      <h3 class="state__judul">Terjadi Kendala</h3>
      <p class="state__pesan"><?= e($pesan) ?></p>
      <a class="btn btn--karat" href="<?= e($_SERVER['REQUEST_URI'] ?? 'index.php') ?>">Coba Lagi</a>
    </div>
    <?php
}

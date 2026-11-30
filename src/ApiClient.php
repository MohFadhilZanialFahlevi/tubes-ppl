<?php
// Klien API Wilayah Indonesia (dengan cache file JSON).

// Dilempar bila data gagal diambil dan tidak ada cache lama.
class ApiException extends RuntimeException
{
}

class Wilayah
{
    // ---- Daftar wilayah ----
    public static function provinsi(): array
    {
        return self::ambil('/provinces.json');
    }

    public static function kabupatenKota(string $idProv): array
    {
        return self::ambil('/regencies/' . self::angka($idProv) . '.json');
    }

    public static function kecamatan(string $idKab): array
    {
        return self::ambil('/districts/' . self::angka($idKab) . '.json');
    }

    public static function kelurahan(string $idKec): array
    {
        return self::ambil('/villages/' . self::angka($idKec) . '.json');
    }

    // ---- Detail satu wilayah ----
    public static function detailProvinsi(string $id): array
    {
        return self::ambil('/province/' . self::angka($id) . '.json');
    }

    public static function detailKabupaten(string $id): array
    {
        return self::ambil('/regency/' . self::angka($id) . '.json');
    }

    public static function detailKecamatan(string $id): array
    {
        return self::ambil('/district/' . self::angka($id) . '.json');
    }

    // ---- Ambil satu path (cache dulu, lalu API) ----
    public static function ambil(string $path): array
    {
        $cache = self::bacaCache($path, false);
        if ($cache !== null) {
            return $cache;
        }

        self::pastikanCurl();
        $ch  = self::buatCurl($path);
        $isi = curl_exec($ch);
        $kode = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);

        $data = is_string($isi) ? self::olahRespons($isi, $kode) : null;
        if ($data !== null) {
            self::tulisCache($path, $isi);
            return $data;
        }

        // API gagal: pakai cache lama bila ada.
        $lama = self::bacaCache($path, true);
        if ($lama !== null) {
            return $lama;
        }
        throw new ApiException('Data wilayah belum dapat dimuat. Periksa koneksi internet, lalu coba lagi.');
    }

    // ---- Ambil banyak path sekaligus (paralel) ----
    // Mengembalikan [path => data atau null].
    public static function ambilBanyak(array $paths): array
    {
        $hasil = [];
        $antre = [];

        foreach (array_unique($paths) as $path) {
            $cache = self::bacaCache($path, false);
            if ($cache !== null) {
                $hasil[$path] = $cache;
            } else {
                $antre[] = $path;
            }
        }
        if (!$antre) {
            return $hasil;
        }

        self::pastikanCurl();
        $mh = curl_multi_init();
        $handle = [];
        foreach ($antre as $path) {
            $handle[$path] = self::buatCurl($path);
            curl_multi_add_handle($mh, $handle[$path]);
        }

        // Jalankan semua request sampai selesai.
        do {
            $status = curl_multi_exec($mh, $aktif);
            if ($aktif) {
                curl_multi_select($mh, 1.0);
            }
        } while ($aktif && $status === CURLM_OK);

        foreach ($handle as $path => $ch) {
            $isi  = curl_multi_getcontent($ch);
            $kode = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
            curl_multi_remove_handle($mh, $ch);

            $data = is_string($isi) ? self::olahRespons($isi, $kode) : null;
            if ($data !== null) {
                self::tulisCache($path, $isi);
            } else {
                $data = self::bacaCache($path, true); // cache lama, atau null
            }
            $hasil[$path] = $data;
        }
        curl_multi_close($mh);

        return $hasil;
    }

    // ---- Fungsi bantu internal ----

    // Hanya sisakan angka agar ID aman dipakai di URL.
    private static function angka(string $id): string
    {
        return preg_replace('/\D/', '', $id);
    }

    private static function pastikanCurl(): void
    {
        if (!function_exists('curl_init')) {
            throw new ApiException('Ekstensi PHP cURL belum aktif di server ini.');
        }
    }

    private static function buatCurl(string $path): CurlHandle
    {
        $ch = curl_init(API_BASE . $path);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_CONNECTTIMEOUT => HTTP_TIMEOUT,
            CURLOPT_TIMEOUT        => HTTP_TIMEOUT,
            CURLOPT_ENCODING       => '',
            CURLOPT_USERAGENT      => 'JelajahWilayah/1.0',
        ]);
        return $ch;
    }

    // Respons valid bila HTTP 200 dan berupa JSON array/objek.
    private static function olahRespons(string $isi, int $kode): ?array
    {
        if ($kode !== 200) {
            return null;
        }
        $data = json_decode($isi, true);
        return is_array($data) ? $data : null;
    }

    private static function fileCache(string $path): string
    {
        return CACHE_DIR . '/' . md5($path) . '.json';
    }

    // $abaikanTtl = true -> boleh pakai cache yang sudah kedaluwarsa.
    private static function bacaCache(string $path, bool $abaikanTtl): ?array
    {
        $file = self::fileCache($path);
        if (!is_file($file)) {
            return null;
        }
        if (!$abaikanTtl && (time() - filemtime($file)) > CACHE_TTL) {
            return null;
        }
        $data = json_decode((string) file_get_contents($file), true);
        return is_array($data) ? $data : null;
    }

    private static function tulisCache(string $path, string $json): void
    {
        if (!is_dir(CACHE_DIR)) {
            @mkdir(CACHE_DIR, 0775, true);
        }
        @file_put_contents(self::fileCache($path), $json, LOCK_EX);
    }
}

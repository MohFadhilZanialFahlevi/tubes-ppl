# Jelajah Wilayah

**Atlas Digital Nusantara**: aplikasi Rest Client sederhana berbasis PHP murni yang menelusuri hierarki wilayah Indonesia (provinsi, kabupaten/kota, kecamatan, kelurahan/desa) dari API publik [Wilayah Indonesia](https://emsifa.github.io/api-wilayah-indonesia/).

> Tahap ini baru fondasi: isi halaman masih placeholder.

## Cara Menjalankan

Syarat: PHP 8.1+ dengan ekstensi cURL aktif.

```bash
php -S localhost:8000
```

Buka <http://localhost:8000>. Folder `storage/cache/` harus bisa ditulis (untuk cache respons API).

## Kontrak URL

```
?page=beranda
?page=provinsi
?page=kabupaten&provinsi={id 2 digit}
?page=kecamatan&kabupaten={id 4 digit}   (opsional: &kecamatan={id 7 digit}&tab=kelurahan)
```

## Teknologi

- PHP 8.1+ (tanpa framework, tanpa Composer, tanpa database)
- cURL (`curl_multi` untuk request paralel) + cache file JSON
- HTML, CSS, JavaScript (ES module)
- GSAP + ScrollTrigger, Lenis, Motion (via CDN jsDelivr)
- Google Fonts: Newsreader, Manrope, JetBrains Mono

## Anggota

<!-- Diisi kemudian -->

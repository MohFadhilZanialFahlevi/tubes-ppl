# Jelajah Wilayah

Atlas digital sederhana untuk menelusuri hierarki wilayah administratif Indonesia: **Provinsi → Kabupaten/Kota → Kecamatan → Kelurahan/Desa**. Aplikasi ini adalah Rest Client berbahasa PHP yang mengambil data langsung dari API publik Wilayah Indonesia, tanpa API key dan tanpa login.

Proyek dikerjakan oleh tim 4 orang sebagai Assignment Lanjutan mata kuliah Git Workflow & GitHub Projects, dengan alur kerja GitHub Flow (feature branch, Pull Request, code review, lalu merge).

## Daftar Isi

- [Fitur](#fitur)
- [Halaman dan URL](#halaman-dan-url)
- [Teknologi](#teknologi)
- [Menjalankan Proyek](#menjalankan-proyek)
- [Struktur Folder](#struktur-folder)
- [Sumber Data dan API](#sumber-data-dan-api)
- [Animasi dan Interaksi](#animasi-dan-interaksi)
- [Alur Kerja Git](#alur-kerja-git)
- [Tim dan Pembagian Tugas](#tim-dan-pembagian-tugas)
- [Pemecahan Masalah](#pemecahan-masalah)
- [Kredit](#kredit)

## Fitur

- **Beranda**: hero pengantar, empat kartu statistik tingkat wilayah, alur penelusuran berjenjang, sorotan 6 wilayah utama, simulator status permintaan data (skeleton dan data kosong), serta unduh rekapitulasi provinsi dalam format CSV.
- **Provinsi**: daftar seluruh provinsi dari API dengan pencarian nama atau kode (pintasan `Ctrl+K`), filter gugus kepulauan, pilihan urutan, jumlah kabupaten dan kota per provinsi, serta tampilan status loading, hasil kosong, dan error.
- **Kabupaten/Kota**: daftar kabupaten dan kota pada satu provinsi, ringkasan total dengan indikator persentase, pencarian nama atau kode, tab Semua/Kabupaten/Kota, jumlah kecamatan per daerah, dan unduh data JSON.
- **Kecamatan**: tab Kecamatan dan Kelurahan/Desa, daftar kelurahan/desa sebagai ujung hierarki administratif, tombol salin kode wilayah, kartu peta placeholder, dan kartu metadata.
- **Cache dan paralel**: respons API disimpan sebagai file JSON selama 24 jam, dan banyak endpoint diambil sekaligus lewat `curl_multi` agar halaman cepat dimuat.

## Halaman dan URL

Semua halaman dilayani oleh `index.php` dengan parameter `?page=`.

| Halaman | URL | Keterangan |
| --- | --- | --- |
| Beranda | `?page=beranda` | Halaman utama (default). Unduh CSV: `?page=beranda&unduh=provinsi` |
| Provinsi | `?page=provinsi` | Daftar seluruh provinsi |
| Kabupaten/Kota | `?page=kabupaten&provinsi={id 2 digit}` | Contoh: `?page=kabupaten&provinsi=32`. Unduh JSON: tambahkan `&unduh=json` |
| Kecamatan | `?page=kecamatan&kabupaten={id 4 digit}` | Opsional: `&kecamatan={id 7 digit}&tab=kelurahan`. Contoh: `?page=kecamatan&kabupaten=3273` |

Nilai `page` yang tidak dikenal menampilkan halaman 404.

## Teknologi

- PHP 8.1+ tanpa framework, Composer, atau database
- API Publik Wilayah Indonesia
- HTML, CSS, JavaScript ES module
- GSAP, ScrollTrigger, Lenis, dan Motion dari CDN

## Menjalankan Proyek

### Prasyarat

- PHP 8.1 atau lebih baru dengan ekstensi **cURL** aktif
- Git
- Koneksi internet (untuk memanggil API dan memuat library animasi dari CDN)

Cek PHP dan ekstensi cURL:

```bash
php -v
php -m
```

Pada hasil `php -m` harus ada `curl`. Jika belum ada, buka `php.ini`, hapus tanda `;` di depan `extension=curl`, lalu jalankan ulang terminal.

### Langkah

1. Clone repository:

   ```bash
   git clone https://github.com/MohFadhilZanialFahlevi/tubes-ppl.git
   cd <nama-repository>
   ```

2. Jalankan server bawaan PHP dari folder proyek:

   ```bash
   php -S localhost:8000
   ```

3. Buka `http://localhost:8000` di browser.

Folder `storage/cache/` dibuat otomatis berisi cache API. Isinya diabaikan oleh Git (lihat `.gitignore`).

## Sumber Data dan API

Data diambil dari API Publik Wilayah Indonesia dengan base URL:

```
https://emsifa.github.io/api-wilayah-indonesia/api
```

| Endpoint | Isi |
| --- | --- |
| `/provinces.json` | Daftar provinsi |
| `/regencies/{idProvinsi}.json` | Kabupaten/kota pada satu provinsi |
| `/districts/{idKabupaten}.json` | Kecamatan pada satu kabupaten/kota |
| `/villages/{idKecamatan}.json` | Kelurahan/desa pada satu kecamatan |
| `/province/{id}.json`, `/regency/{id}.json`, `/district/{id}.json`, `/village/{id}.json` | Detail satu wilayah |

### Format kode wilayah

ID dari API mengikuti kode wilayah BPS. Di tampilan, kode dikelompokkan menjadi 2.2.3.3.

| Tingkat | Panjang ID | Contoh bentuk | Tampilan |
| --- | --- | --- | --- |
| Provinsi | 2 digit | `32` | `32` |
| Kabupaten/Kota | 4 digit | `3273` | `32.73` |
| Kecamatan | 7 digit | `3273010` | `32.73.010` |
| Kelurahan/Desa | 10 digit | `3273010001` | `32.73.010.001` |

### Catatan dan batasan data

- Semua nama dari API berhuruf kapital dan diubah menjadi Title Case di tampilan.
- Jumlah provinsi, kabupaten/kota, kecamatan, dan kelurahan/desa yang ditampilkan dihitung dari respons API, sehingga angkanya mengikuti data yang tersedia pada API.
- API tidak menyediakan kode pos, luas, populasi, koordinat, pusat pemerintahan, maupun geometri peta. Bagian tersebut tidak ditampilkan atau diganti placeholder.
- Statistik Level 2 sampai 4 di Beranda bersifat statis karena API tidak memiliki endpoint ringkasan.
- Muat pertama pada halaman Provinsi, Kabupaten/Kota, dan Kecamatan lebih lama karena banyak endpoint dipanggil sekaligus. Muat berikutnya cepat berkat cache 24 jam.
- Jika API tidak dapat dijangkau dan tidak ada cache, halaman menampilkan pesan error dengan tombol muat ulang.

## Animasi dan Interaksi

Seluruh halaman memakai empat fitur animasi yang dipasang sekali di `assets/js/app.js`:

- **GSAP + ScrollTrigger**: menggerakkan judul saat halaman di-scroll.
- **Judul muncul per kata**: elemen dengan atribut `data-split-title` dipecah menjadi kata, lalu muncul satu per satu ketika masuk layar.
- **Motion**: elemen dengan atribut `data-card` mendapat animasi masuk saat terlihat dan efek hover.
- **Lenis**: smooth scroll yang disinkronkan dengan GSAP dan ScrollTrigger.

Animasi dimatikan otomatis untuk pengguna yang mengaktifkan `prefers-reduced-motion`. Setelah konten berubah lewat filter atau pencarian, halaman memanggil `window.segarkanAnimasi()` agar elemen baru ikut teranimasi.

## Alur Kerja Git

Tim memakai **GitHub Flow**:

1. Mulai dari `main` terbaru: `git checkout main` lalu `git pull origin main`.
2. Buat feature branch untuk satu tugas: `git checkout -b feature/nama-fitur`.
3. Commit secara bertahap dengan pesan berformat `jenis(halaman): ringkasan`, misalnya `feat(beranda): tambah hero dan kartu statistik`.
4. Push branch dan buka Pull Request lewat **Compare & pull request**, dengan `Closes #N` pada deskripsi agar issue tertutup otomatis.
5. Review, Approve, lalu **Squash and merge** ke `main`.

Branch `main` dilindungi: perubahan hanya masuk lewat Pull Request yang sudah di-Approve. Tugas dilacak dengan GitHub Issues dan papan Kanban GitHub Projects (To Do, In Progress, Done).

## Pemecahan Masalah

| Masalah | Solusi |
| --- | --- |
| `php` tidak dikenali | Tambahkan folder PHP ke PATH, lalu tutup dan buka lagi terminal |
| `Call to undefined function curl_init` | Aktifkan `extension=curl` di `php.ini`, lalu jalankan ulang server |
| Error sertifikat SSL saat memanggil API (umum di Windows) | Unduh `cacert.pem`, isi `curl.cainfo` dan `openssl.cafile` di `php.ini` dengan path file itu, lalu jalankan ulang server |
| Port 8000 sedang dipakai | Jalankan `php -S localhost:8080` dan buka port tersebut |
| Data tampak lama atau aneh | Kosongkan isi `storage/cache/` (biarkan `.gitkeep`), lalu muat ulang halaman |
| Animasi atau scroll halus tidak jalan | Pastikan koneksi internet aktif (library dimuat dari CDN) dan periksa Console browser (`F12`) |

## Kredit

- Data wilayah: [API Wilayah Indonesia oleh Emsifa](https://github.com/emsifa/api-wilayah-indonesia). Hak atas data mengikuti ketentuan penyedia API.
- Library animasi: [GSAP](https://gsap.com/) dan ScrollTrigger, [Lenis](https://lenis.darkroom.engineering/), serta [Motion](https://motion.dev/).

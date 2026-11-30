<?php
// Konfigurasi aplikasi Jelajah Wilayah.

const API_BASE     = 'https://emsifa.github.io/api-wilayah-indonesia/api'; // alamat dasar API publik
const CACHE_DIR    = __DIR__ . '/../storage/cache'; // folder penyimpanan cache JSON
const CACHE_TTL    = 86400; // masa berlaku cache (detik) = 24 jam
const HTTP_TIMEOUT = 10;    // batas waktu request ke API (detik)
const NAMA_SITUS   = 'Jelajah Wilayah';

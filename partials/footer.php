</main>
<footer class="footer">
  <div class="container">
    <div class="footer__grid">
      <div>
        <h4 class="footer__brand">Jelajah Wilayah</h4>
        <p class="footer__desk">Platform digital atlas penelusuran hierarki administrasi dan geospasial Nusantara, dari cakupan nasional hingga unit lingkungan desa.</p>
        <span class="badge badge--mint">Versi Geospasial 2025.1</span>
      </div>
      <div>
        <h4 class="footer__judul">Tingkat Wilayah</h4>
        <ul class="footer__daftar">
          <li>38 Provinsi</li>
          <li>514 Kabupaten &amp; Kota</li>
          <li>7.277 Kecamatan</li>
          <li>83.971 Kelurahan &amp; Desa</li>
        </ul>
      </div>
      <div>
        <h4 class="footer__judul">Sumber Resmi Data</h4>
        <ul class="footer__daftar">
          <li>Kementerian Dalam Negeri RI (Kemendagri)</li>
          <li>Badan Pusat Statistik (BPS Republik Indonesia)</li>
          <li>Badan Informasi Geospasial (BIG)</li>
          <li>Data Terbuka Kode Administrasi Wilayah</li>
          <li class="footer__api">API: emsifa.github.io/api-wilayah-indonesia</li>
        </ul>
      </div>
      <div>
        <h4 class="footer__judul">Tautan &amp; Pengembang</h4>
        <ul class="footer__daftar">
          <li><a href="https://github.com/emsifa/api-wilayah-indonesia" target="_blank" rel="noopener">Dokumentasi API Publik</a></li>
          <li><a href="https://www.iso.org/standard/26020.html" target="_blank" rel="noopener">Standar Metadata ISO 19115</a></li>
          <li><a href="https://opendatacommons.org/licenses/odbl/" target="_blank" rel="noopener">Lisensi Data Terbuka (ODbL)</a></li>
        </ul>
      </div>
    </div>
    <div class="footer__bawah">
      <p>Hak Cipta © 2025 Inisiatif Atlas Digital Nusantara. Dikelola untuk kepentingan riset, perencanaan, dan publik.</p>
      <p>Desain Kartografis Editorial • Lisensi Data Terbuka</p>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.min.js"></script>
<script type="module" src="<?= e(asset('assets/js/app.js')) ?>"></script>
<?php
// JS halaman dimuat hanya bila namanya valid dan filenya ada.
if (!empty($jsHalaman) && preg_match('/^[a-z0-9_-]+$/', $jsHalaman)
    && is_file(__DIR__ . '/../assets/js/' . $jsHalaman . '.js')): ?>
<script type="module" src="<?= e(asset('assets/js/' . $jsHalaman . '.js')) ?>"></script>
<?php endif; ?>
</body>
</html>

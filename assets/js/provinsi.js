// provinsi.js: pencarian, filter gugus, dan urutan di halaman Provinsi (tanpa reload).
(() => {
  const grid = document.getElementById('grid-provinsi');
  if (!grid) return; // API gagal: grid tidak dirender, tidak ada yang perlu diatur

  const kartu = Array.from(grid.querySelectorAll('.prov-card'));
  const input = document.getElementById('cari-provinsi');
  const chipWadah = document.getElementById('chip-gugus');
  const urutSelect = document.getElementById('urut-provinsi');
  const jumlahEl = document.getElementById('jumlah-tampil');
  const kosong = document.getElementById('kosong-provinsi');
  const judulKosong = document.getElementById('kosong-judul');
  const tombolReset = document.getElementById('reset-filter');

  let gugusAktif = 'semua';

  // Terapkan pencarian + filter gugus sekaligus, lalu perbarui tampilan.
  function terapkan() {
    const mentah = input.value.trim();
    const kata = mentah.toLowerCase();
    let tampil = 0;

    kartu.forEach((k) => {
      const cocokGugus = gugusAktif === 'semua' || k.dataset.gugus === gugusAktif;
      const cocokCari = kata === '' || k.dataset.nama.includes(kata) || k.dataset.kode.startsWith(kata);
      const terlihat = cocokGugus && cocokCari;
      k.hidden = !terlihat;
      if (terlihat) tampil++;
    });

    jumlahEl.textContent = tampil;
    grid.hidden = tampil === 0;
    kosong.hidden = tampil !== 0;
    if (tampil === 0) {
      judulKosong.textContent = mentah
        ? `Wilayah tidak ditemukan untuk pencarian ‘${mentah}’`
        : 'Wilayah tidak ditemukan untuk filter ini';
    }

    if (window.segarkanAnimasi) window.segarkanAnimasi();
  }

  // Susun ulang kartu sesuai pilihan urutan.
  function urutkan() {
    const urut = urutSelect.value;
    const hasil = [...kartu].sort(urut === 'nama'
      ? (a, b) => a.dataset.nama.localeCompare(b.dataset.nama, 'id')
      : (a, b) => a.dataset.kode.localeCompare(b.dataset.kode, undefined, { numeric: true }));
    hasil.forEach((k) => grid.appendChild(k));
  }

  // Tandai chip gugus yang aktif.
  function pilihGugus(slug) {
    gugusAktif = slug;
    chipWadah.querySelectorAll('.chip').forEach((c) => {
      const aktif = c.dataset.gugus === slug;
      c.classList.toggle('is-aktif', aktif);
      c.setAttribute('aria-pressed', aktif ? 'true' : 'false');
    });
  }

  input.addEventListener('input', terapkan);

  chipWadah.addEventListener('click', (ev) => {
    const chip = ev.target.closest('.chip');
    if (!chip) return;
    pilihGugus(chip.dataset.gugus);
    terapkan();
  });

  urutSelect.addEventListener('change', () => {
    urutkan();
    terapkan();
  });

  // Reset: kosongkan pencarian dan pilih "Semua".
  tombolReset.addEventListener('click', () => {
    input.value = '';
    pilihGugus('semua');
    terapkan();
    input.focus();
  });

  // Pintasan Ctrl+K / Cmd+K fokus ke kolom pencarian.
  document.addEventListener('keydown', (ev) => {
    if ((ev.ctrlKey || ev.metaKey) && ev.key.toLowerCase() === 'k') {
      ev.preventDefault();
      input.focus();
      input.select();
    }
  });
})();
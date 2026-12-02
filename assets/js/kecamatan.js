// kecamatan.js: interaksi tab, salin kode wilayah, dan baris kelurahan/desa aktif.

document.addEventListener('DOMContentLoaded', () => {
  // 1. Pergantian Tab (Kecamatan <-> Kelurahan/Desa) tanpa reload
  const tombolTab = document.querySelectorAll('.tab-segmen__btn');
  const panelTab  = document.querySelectorAll('.tab-panel');

  tombolTab.forEach((btn) => {
    btn.addEventListener('click', () => {
      const targetId = btn.getAttribute('data-tab-target');

      tombolTab.forEach((t) => {
        const aktif = t === btn;
        t.classList.toggle('is-aktif', aktif);
        t.setAttribute('aria-selected', aktif ? 'true' : 'false');
      });

      panelTab.forEach((panel) => {
        panel.hidden = (panel.id !== targetId);
      });

      if (typeof window.segarkanAnimasi === 'function') {
        window.segarkanAnimasi();
      }
    });
  });

  // 2. Salin kode ke clipboard (dengan cadangan execCommand)
  async function salinTeks(teks) {
    if (navigator.clipboard && window.isSecureContext) {
      await navigator.clipboard.writeText(teks);
      return;
    }
    const area = document.createElement('textarea');
    area.value = teks;
    area.style.position = 'fixed';
    area.style.opacity = '0';
    document.body.appendChild(area);
    area.select();
    document.execCommand('copy');
    document.body.removeChild(area);
  }

  document.querySelectorAll('.btn-salin').forEach((btn) => {
    btn.addEventListener('click', async (e) => {
      e.stopPropagation();
      const kode  = btn.getAttribute('data-kode') || '';
      const label = btn.querySelector('.btn-salin__teks');
      if (!kode || !label) return;

      try {
        await salinTeks(kode);
        label.textContent = 'Tersalin';
        btn.classList.add('btn--hijau');
        btn.classList.remove('btn--putih');

        setTimeout(() => {
          label.textContent = 'Salin Kode';
          btn.classList.remove('btn--hijau');
          btn.classList.add('btn--putih');
        }, 1500);
      } catch (err) {
        console.error('Gagal menyalin kode:', err);
      }
    });
  });

  // 3. Klik baris kelurahan/desa -> ganti baris aktif dan perbarui pil breadcrumb
  const daftarBaris   = document.querySelectorAll('.kel-item');
  const pilBreadcrumb = document.getElementById('breadcrumb-kelurahan');

  daftarBaris.forEach((baris) => {
    baris.addEventListener('click', () => {
      daftarBaris.forEach((b) => b.classList.remove('is-aktif'));
      baris.classList.add('is-aktif');

      const namaKel = baris.getAttribute('data-nama-kel');
      if (pilBreadcrumb && namaKel) {
        pilBreadcrumb.textContent = namaKel;
      }
    });
  });
});
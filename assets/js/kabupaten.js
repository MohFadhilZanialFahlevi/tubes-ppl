document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const segmentButtons = document.querySelectorAll('.btn-segment');
    const wilayahItems = document.querySelectorAll('.wilayah-item');
    const searchEmptyState = document.getElementById('searchEmptyState');
    const resetFilterBtn = document.getElementById('resetFilterBtn');

    let currentFilter = 'semua';
    let currentQuery = '';

    function filterWilayah() {
        let visibleCount = 0;
        const cleanQuery = currentQuery.replace(/\./g, '').toLowerCase();

        wilayahItems.forEach(item => {
            const kode = item.getAttribute('data-kode') || '';
            const nama = item.getAttribute('data-nama') || '';
            const jenis = item.getAttribute('data-jenis') || '';

            const cleanKode = kode.replace(/\./g, '').toLowerCase();

            // Filter Jenis (Segmen)
            const matchJenis = (currentFilter === 'semua') || (jenis === currentFilter);

            // Filter Pencarian (Nama atau Kode, abaikan titik)
            const matchQuery = cleanQuery === '' || 
                               nama.includes(cleanQuery) || 
                               cleanKode.includes(cleanQuery) ||
                               kode.toLowerCase().includes(cleanQuery);

            if (matchJenis && matchQuery) {
                item.style.display = '';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });

        // Tampilkan atau sembunyikan state kosong pencarian
        if (visibleCount === 0) {
            if (searchEmptyState) searchEmptyState.classList.remove('d-none');
        } else {
            if (searchEmptyState) searchEmptyState.classList.add('d-none');
        }

        // Segarkan animasi jika fungsi tersedia dari app.js
        if (typeof window.segarkanAnimasi === 'function') {
            window.segarkanAnimasi();
        }
    }

    // Event listener pencarian langsung
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            currentQuery = e.target.value.trim();
            filterWilayah();
        });
    }

    // Event listener tombol segmen
    segmentButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            segmentButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentFilter = this.getAttribute('data-filter');
            filterWilayah();
        });
    });

    // Event listener tombol reset pada state kosong
    if (resetFilterBtn) {
        resetFilterBtn.addEventListener('click', function() {
            if (searchInput) searchInput.value = '';
            currentQuery = '';
            currentFilter = 'semua';
            segmentButtons.forEach(b => {
                if (b.getAttribute('data-filter') === 'semua') {
                    b.classList.add('active');
                } else {
                    b.classList.remove('active');
                }
            });
            filterWilayah();
        });
    }
});
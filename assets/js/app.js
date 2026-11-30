// app.js: Lenis smooth scroll + judul per kata (GSAP) + animasi kartu (Motion).
import { animate, inView, hover } from "https://cdn.jsdelivr.net/npm/motion@12/+esm";

const gsap = window.gsap;
const ScrollTrigger = window.ScrollTrigger;
const Lenis = window.Lenis;

// Pengguna meminta gerak dikurangi -> tanpa Lenis dan tanpa animasi.
const kurangiGerak = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
const animasiSiap = !kurangiGerak && gsap && ScrollTrigger;

if (gsap && ScrollTrigger) gsap.registerPlugin(ScrollTrigger);

// ---- 1. Lenis smooth scroll, disinkronkan dengan GSAP ----
let lenis = null;
if (animasiSiap && Lenis) {
  lenis = new Lenis();
  lenis.on('scroll', ScrollTrigger.update);
  gsap.ticker.add((t) => lenis.raf(t * 1000));
  gsap.ticker.lagSmoothing(0);
}

// Klik tautan #anchor -> gulir halus lewat Lenis.
document.addEventListener('click', (ev) => {
  if (!lenis) return;
  const a = ev.target.closest('a[href^="#"]');
  if (!a || a.getAttribute('href').length < 2) return;
  let target = null;
  try { target = document.querySelector(a.getAttribute('href')); } catch (_) { /* selector tidak valid */ }
  if (!target) return;
  ev.preventDefault();
  lenis.scrollTo(target, { offset: -80 }); // 80px = tinggi navbar sticky
});

// ---- 2. Judul muncul per kata saat di-scroll ----
// Pecah teks jadi kata, tag inline (mis. <em>) tetap dipertahankan.
function pecahTeks(node) {
  Array.from(node.childNodes).forEach((anak) => {
    if (anak.nodeType === Node.TEXT_NODE) {
      const frag = document.createDocumentFragment();
      anak.textContent.split(/(\s+)/).forEach((bagian) => {
        if (bagian === '') return;
        if (/^\s+$/.test(bagian)) {
          frag.appendChild(document.createTextNode(' '));
          return;
        }
        const luar = document.createElement('span');
        luar.className = 'kata';
        const isi = document.createElement('span');
        isi.className = 'kata__isi';
        isi.textContent = bagian;
        luar.appendChild(isi);
        frag.appendChild(luar);
      });
      anak.replaceWith(frag);
    } else if (anak.nodeType === Node.ELEMENT_NODE) {
      pecahTeks(anak);
    }
  });
}

function inisialisasiJudul() {
  if (!animasiSiap) return;
  document.querySelectorAll('[data-split-title]:not([data-split-siap])').forEach((el) => {
    el.setAttribute('data-split-siap', '');
    el.setAttribute('aria-label', el.textContent.trim()); // teks utuh untuk pembaca layar
    pecahTeks(el);
    gsap.from(el.querySelectorAll('.kata__isi'), {
      yPercent: 110,
      opacity: 0,
      duration: 0.8,
      ease: 'power3.out',
      stagger: 0.06,
      scrollTrigger: { trigger: el, start: 'top 85%', once: true },
    });
  });
}

// ---- 3. Animasi kartu dengan Motion ----
function inisialisasiKartu() {
  const baru = Array.from(document.querySelectorAll('[data-card]:not([data-card-siap])'));
  baru.forEach((k) => k.setAttribute('data-card-siap', ''));

  // Tanpa animasi: langsung tampil.
  if (kurangiGerak) {
    baru.forEach((k) => { k.style.opacity = 1; });
    return;
  }

  // Kelompokkan per induk agar delay bertahap 0.08 detik per kartu dalam satu grup.
  const grup = new Map();
  baru.forEach((k) => {
    const daftar = grup.get(k.parentElement) || [];
    daftar.push(k);
    grup.set(k.parentElement, daftar);
  });

  grup.forEach((daftar) => {
    daftar.forEach((kartu, i) => {
      // Animasi masuk saat terlihat di layar.
      inView(kartu, () => {
        animate(kartu, { opacity: [0, 1], y: [32, 0] }, { duration: 0.6, delay: i * 0.08, ease: 'easeOut' });
      }, { amount: 0.2 });

      // Efek hover: naik 6px, kembali saat pointer keluar.
      hover(kartu, () => {
        animate(kartu, { y: -6 }, { duration: 0.25 });
        return () => animate(kartu, { y: 0 }, { duration: 0.25 });
      });
    });
  });
}

// Panggil setelah filter/pencarian mengubah isi halaman.
window.segarkanAnimasi = function () {
  inisialisasiJudul();
  inisialisasiKartu();
  if (ScrollTrigger) ScrollTrigger.refresh();
};

// Bila GSAP/Motion gagal dimuat, pastikan konten tetap tampil.
if (!gsap) {
  document.querySelectorAll('[data-card]').forEach((k) => { k.style.opacity = 1; });
}

window.segarkanAnimasi();

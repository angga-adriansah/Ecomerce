# Restyle UI E-Commerce (Soft-UI Minimalist)

Tanggal: 2026-12-06
Status: menunggu persetujuan

## Intent

Tugas kampus Praktikum 9 (Laravel CRUD: Products & Categories). Tampilan tiga view
yang ada diganti ke bahasa visual dari `F:\skills\minimalist-skill` (Soft-UI Modern,
Royal Indigo + Coral), ditambah hover 3D, dan dibersihkan dari pola "AI slop".
Hasil harus tetap memuat data asli dari database, bukan data karangan.

## Design Read

Aplikasi admin e-commerce untuk praktikum, gaya Soft-UI Modern, dial
**ENERGY 2 / RHYTHM 2 / MOTION 2**.

## Goals

- Terapkan design tokens Skill 01 (warna, radius, tinted shadow, easing) ke seluruh view.
- Sidebar diganti vertical icon nav rail (Skill 03), hanya 2 tujuan yang benar-benar ada.
- Daftar produk & kategori menjadi kartu (Skill 05c) dengan 3D perspective tilt (Skill 11).
- Kartu ringkasan memakai gradient/stat cards (Skill 05b) dengan angka asli dari DB.
- Status pill kategori (Skill 09), toast sukses, dan modal konfirmasi hapus (Skill 09b).
- Search pill (Skill 04) yang benar-benar memfilter kartu di sisi klien.
- Responsif sampai mobile, bisa dioperasikan keyboard, kontras WCAG AA.

## Non-goals

- Tidak membuat view create/edit/show (di luar pilihan pengguna).
- Tautan yang belum punya tujuan (Tambah/Edit) tetap tampil tetapi menampilkan
  toast jujur "tersedia di Praktikum 10", bukan link mati yang error.
- Tidak menambah statistik/testimoni karangan.
- Tidak memakai build Vite; CDN Tailwind + font + JS inline.

## Approaches yang dipertimbangkan

1. **CDN tokens + kartu (dipilih).** Nol langkah build, langsung jalan dengan
   `php artisan serve`.
2. Bundel Vite + Tailwind v4. Lebih rapi, tetapi butuh `npm install` dan build.
3. Hanya re-skin tabel. Kurang memanfaatkan komponen kartu yang disediakan skill.

## Keputusan pengguna

- Scope: 3 view yang ada saja.
- Bentuk daftar: kartu + 3D hover.
- Pemuatan style: CDN tanpa build.

## Rencana build

1. `resources/views/layouts/app.blade.php`
   - Backdrop `#CFD6E6`, canvas `#F7F8FC`, container radius 32px.
   - Rail navigasi ungu vertikal + tooltip + sliding active squircle.
   - Header atas (glass, 1 elemen saja), search pill, avatar.
   - Toast flash sukses, modal konfirmasi hapus.
   - Font, tokens, keyframes, dan JS (Lucide, 3D tilt, filter, modal).
2. `resources/views/products/index.blade.php`
   - 3 stat card dari data asli (jumlah produk, jumlah kategori, total nilai inventori).
   - Grid product card dengan tilt 3D, status pill kategori, aksi Edit/Hapus.
   - Empty state yang menjelaskan dan memberi satu aksi.
3. `resources/views/categories/index.blade.php`
   - Stat card (jumlah kategori, total produk terhubung).
   - Grid category card + aksi Edit/Hapus, empty state.
4. Verifikasi: render app, cek console, uji keyboard, mobile, dan kontras.

## Yang diserahkan ke builder

Detail visual persis (spacing, urutan section), pemilihan ikon yang relevan,
dan teks label. Semua dengan alasan satu baris (R-31).
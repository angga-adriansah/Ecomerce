# Restyle UI E-Commerce Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Ganti tampilan tiga view Laravel e-commerce ke bahasa visual minimalist-skill (Soft-UI, Royal Indigo + Coral) dengan kartu dan hover 3D, memakai data asli.

**Architecture:** Tiga file Blade yang sudah ada di-rewrite. Layout menjadi app shell Soft-UI dengan rail ikon + header glass + toast + modal. Dua halaman index memakai stat card dan grid kartu. Semua CSS/motion berada di layout (tokens + keyframes + JS inline), dimuat via CDN tanpa build. Feature test memverifikasi route merender markup baru dan empty state.

**Tech Stack:** Laravel 12, Blade, Tailwind CDN, Lucide CDN, vanilla JS, PHPUnit.

**Spec:** `docs/superpowers/specs/2026-12-06-ecommerce-ui-restyle-design.md`

## Global Constraints

- Tanpa build Vite. Style via CDN + CSS inline di layout.
- Angka/statistik hanya dari database asli, tidak dikarang (R-17, R-38).
- Kontras teks WCAG AA, kontrol bisa keyboard, target sentuh >= 44px (R-25, R-32, R-03).
- Tidak ada link/ tombol mati: Tambah/Edit memunculkan toast "tersedia di Praktikum 10"; Hapus berfungsi dengan modal.
- `prefers-reduced-motion: reduce` mematikan animasi non-esensial.
- Palet: core Royal Indigo `#6654C7` + Coral `#FA6488`, netral `#F7F8FC` / `#FFFFFF` / ink `#1E2032`.

## Review Focus

- Fakta data: total nilai inventori dihitung dari `sum(price)`; pastikan tidak crash saat produk kosong (sum = 0).
- Relasi: produk tanpa kategori (`category` null) tidak boleh membuat kartu error; tampilkan "Tanpa kategori".
- Nama/deskripsi sangat panjang: kartu tidak boleh overflow horizontal; pakai truncate/`break-words`.
- Mobile: rail berubah jadi bottom nav dan tidak menutupi konten terakhir (scroll-padding).
- Aksesibilitas: input filter punya label tersembunyi; tombol ikon punya `aria-label`; modal bisa ditutup dengan Escape.

---

### Task 1: Feature test kontrak markup

**Files:**
- Create: `tests/Feature/UiRestyleTest.php`

**Interfaces:**
- Produces: marker `data-nav-rail`, `data-filter-input`, `data-product-card`, `data-category-card`, teks kosong `Belum ada produk`.

- [ ] **Step 1: Tulis test**

```php
<?php
namespace Tests\Feature;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UiRestyleTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_index_renders_restyled_shell_and_cards(): void
    {
        $category = Category::create(['name' => 'Elektronik']);
        Product::create(['name' => 'Mouse Nirkabel', 'description' => 'Sensor 16000 DPI', 'price' => 150000, 'category_id' => $category->id]);

        $response = $this->get('/products');

        $response->assertOk();
        $response->assertSee('data-nav-rail', false);
        $response->assertSee('data-filter-input', false);
        $response->assertSee('data-product-card', false);
        $response->assertSee('Mouse Nirkabel');
    }

    public function test_products_index_shows_honest_empty_state(): void
    {
        $response = $this->get('/products');
        $response->assertOk();
        $response->assertSee('Belum ada produk');
    }

    public function test_categories_index_renders_restyled_cards(): void
    {
        $category = Category::create(['name' => 'Aksesoris']);
        Product::create(['name' => 'Tali Jam', 'price' => 50000, 'category_id' => $category->id]);

        $response = $this->get('/categories');
        $response->assertOk();
        $response->assertSee('data-nav-rail', false);
        $response->assertSee('data-category-card', false);
        $response->assertSee('Aksesoris');
    }
}
```

- [ ] **Step 2: Jalankan, pastikan gagal**
Run: `php artisan test tests/Feature/UiRestyleTest.php`
Expected: FAIL (markup baru belum ada).

- [ ] **Step 3: Commit test**
```bash
git add tests/Feature/UiRestyleTest.php
git commit -m "test: pin restyled UI markup contract"
```

### Task 2: App shell + tokens + motion

**Files:**
- Modify: `resources/views/layouts/app.blade.php` (ganti total)

- [ ] **Step 1: Tulis ulang layout** dengan: `<aside data-nav-rail>` rail ikon (2 tujuan nyata: products, categories) + tooltip + active squircle; header glass dengan search pill ber-`data-filter-input`; slot header via `@yield`; flash sukses jadi toast; modal konfirmasi hapus (`<dialog>`), skrip Lucide + 3D tilt (`data-tilt`) + filter kartu + modal + toast.
- [ ] **Step 2: Token CSS** (`:root`) sesuai Skill 01: warna, radius, tinted shadow, `--ease-smooth/spring/snappy`, durasi. Sertakan `@media (prefers-reduced-motion: reduce)`.
- [ ] **Step 3: Commit**
```bash
git add resources/views/layouts/app.blade.php
git commit -m "feat: soft-ui app shell with nav rail and motion"
```

### Task 3: Products index

**Files:**
- Modify: `resources/views/products/index.blade.php`

- [ ] **Step 1: Stat card** (3): Jumlah Produk (`$products->count()`), Kategori (`$totalCategories`), Total Nilai Inventori (`$products->sum('price')` diformat rupiah).
- [ ] **Step 2: Grid kartu produk** `data-product-card` + `data-tilt`, gambar/ikon, nama, deskripsi (truncate), harga, status pill kategori, tombol Edit (toast) + Hapus (modal).
- [ ] **Step 3: Empty state** `data-empty` dengan teks "Belum ada produk" + satu aksi jelas.
- [ ] **Step 4: Commit**
```bash
git add resources/views/products/index.blade.php
git commit -m "feat: product card grid with 3d tilt"
```

### Task 4: Categories index

**Files:**
- Modify: `resources/views/categories/index.blade.php`

- [ ] **Step 1: Stat card** (2): Jumlah Kategori, Total Produk Terhubung (`$categories->sum('products_count')`).
- [ ] **Step 2: Grid kartu kategori** `data-category-card` + `data-tilt`, nama, jumlah produk, aksi Edit (toast) + Hapus (modal).
- [ ] **Step 3: Empty state** "Belum ada kategori".
- [ ] **Step 4: Commit**
```bash
git add resources/views/categories/index.blade.php
git commit -m "feat: category card grid with 3d tilt"
```

### Task 5: Verifikasi

- [ ] **Step 1: Test hijau** Run: `php artisan test tests/Feature/UiRestyleTest.php` Expected: PASS.
- [ ] **Step 2: Render** Buka `/products` dan `/categories`, cek console bersih, cek hover tilt, filter, toast, modal, keyboard, dan mobile.
- [ ] **Step 3: Contrast** Hitung pasangan teks penting dengan `contrast-check.py` (target AA).
- [ ] **Step 4: Delivery Gate** Laporkan PASS/FAIL per blok anti-slop.

## Self-Review

- Spec coverage: tokens (T2), rail (T2), search filter (T2), stat/gradient cards (T3/T4), product/category cards + 3D tilt (T3/T4), pills/toast/modal (T2/T3/T4), empty state (T3/T4), verifikasi (T5). Lengkap.
- Type/nama konsisten: marker `data-nav-rail`, `data-filter-input`, `data-product-card`, `data-category-card` dipakai sama di test dan view.
- Review Focus: tiap baris punya penanganan di Task 3/4 (null kategori, truncate) dan Task 5 (mobile, keyboard, kontras).
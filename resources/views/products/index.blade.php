@extends('layouts.app')

@section('title', 'Daftar Produk')
@section('page_title', 'Katalog Produk')
@section('page_subtitle', 'Semua produk beserta harga dan kategorinya')
@section('search_placeholder', 'Cari produk...')

@section('content')
    <section class="stat-grid" aria-label="Ringkasan katalog">
        <article class="stat-card stat-card--primary">
            <div class="stat-head">
                <span class="stat-label">Total Produk</span>
                <span class="stat-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 7l9-4 9 4-9 4-9-4z"/><path d="M3 7v10l9 4 9-4V7"/><path d="M12 11v10"/>
                    </svg>
                </span>
            </div>
            <div>
                <div class="stat-value">{{ $products->count() }}</div>
                <div class="stat-caption">Item terdaftar di katalog</div>
            </div>
        </article>

        <article class="stat-card">
            <div class="stat-head">
                <span class="stat-label">Nilai Inventori</span>
                <span class="stat-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <ellipse cx="12" cy="7" rx="7" ry="3"/><path d="M5 7v5c0 1.7 3.1 3 7 3s7-1.3 7-3V7"/>
                        <path d="M5 12v5c0 1.7 3.1 3 7 3s7-1.3 7-3v-5"/>
                    </svg>
                </span>
            </div>
            <div>
                <div class="stat-value">Rp {{ number_format($products->sum('price'), 0, ',', '.') }}</div>
                <div class="stat-caption">Jumlah harga seluruh produk</div>
            </div>
        </article>

        <article class="stat-card">
            <div class="stat-head">
                <span class="stat-label">Kategori Tersedia</span>
                <span class="stat-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3l9 5-9 5-9-5 9-5z"/><path d="M3 13l9 5 9-5"/>
                    </svg>
                </span>
            </div>
            <div>
                <div class="stat-value">{{ $totalCategories }}</div>
                <div class="stat-caption">Kelompok produk aktif</div>
            </div>
        </article>
    </section>

    <section aria-labelledby="catalogHeading">
        <div class="section-head">
            <h2 class="section-title" id="catalogHeading">
                Daftar Produk
                <span class="section-count">{{ $products->count() }}</span>
            </h2>
            {{-- TODO: aktifkan tombol ini saat form create sudah tersedia --}}
            <button type="button" class="btn btn-primary" disabled aria-disabled="true" title="Belum tersedia">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Tambah Produk
            </button>
        </div>

        @if ($products->isEmpty())
            <div class="empty" style="margin-top: 16px;">
                <span class="empty-icon" aria-hidden="true">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 5h16l1 6H3l1-6z"/><path d="M3 11v7h18v-7"/><path d="M3 13h5l1 2h6l1-2h5"/>
                    </svg>
                </span>
                <p class="empty-title">Belum ada produk</p>
                <p class="empty-copy">Katalog masih kosong. Data produk akan muncul di sini setelah ditambahkan.</p>
            </div>
        @else
            <div class="card-grid" style="margin-top: 16px;">
                @foreach ($products as $product)
                    <div class="tilt-stage">
                        <article class="card"
                                 data-tilt
                                 data-product-card
                                 data-filter-item
                                 data-search-text="{{ mb_strtolower($product->name.' '.($product->description ?? '').' '.($product->category->name ?? 'tanpa kategori')) }}">
                            <div class="card-media" aria-hidden="true">
                                <span>{{ mb_strtoupper(mb_substr($product->name, 0, 1)) }}</span>
                            </div>

                            <div>
                                <div class="card-kicker">
                                    <span class="pill">{{ $product->category->name ?? 'Tanpa kategori' }}</span>
                                </div>
                                <h3 class="card-title">{{ $product->name }}</h3>
                                <p class="card-copy">{{ $product->description ?: 'Tanpa deskripsi.' }}</p>
                            </div>

                            <div class="card-footer">
                                <div class="price">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                    <small>Harga</small>
                                </div>
                                <div class="card-actions">
                                    {{-- TODO: aktifkan tombol ini saat form edit sudah tersedia --}}
                                    <button type="button" class="btn btn-soft btn-sm"
                                            disabled aria-disabled="true" title="Belum tersedia"
                                            aria-label="Edit {{ $product->name }}">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 20h4l10-10a2.8 2.8 0 0 0-4-4L4 16v4z"/>
                                        </svg>
                                        Edit
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm"
                                            data-delete-url="{{ route('products.destroy', $product->id) }}"
                                            data-delete-name="{{ $product->name }}"
                                            aria-label="Hapus {{ $product->name }}">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 6h18"/><path d="M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2"/>
                                            <path d="M6 6l1 14h10l1-14"/>
                                        </svg>
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <p class="no-results" data-no-results hidden>Tidak ada produk yang cocok dengan pencarian.</p>
        @endif
    </section>
@endsection
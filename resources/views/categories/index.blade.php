@extends('layouts.app')

@section('title', 'Daftar Kategori')
@section('page_title', 'Manajemen Kategori')
@section('page_subtitle', 'Kelompokkan produk agar katalog tetap rapi')
@section('search_placeholder', 'Cari kategori...')

@section('content')
    <section class="stat-grid stat-grid--two" aria-label="Ringkasan kategori">
        <article class="stat-card stat-card--primary">
            <div class="stat-head">
                <span class="stat-label">Total Kategori</span>
                <span class="stat-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3l9 5-9 5-9-5 9-5z"/><path d="M3 13l9 5 9-5"/>
                    </svg>
                </span>
            </div>
            <div>
                <div class="stat-value">{{ $categories->count() }}</div>
                <div class="stat-caption">Kategori aktif di database</div>
            </div>
        </article>

        <article class="stat-card">
            <div class="stat-head">
                <span class="stat-label">Total Produk Terhubung</span>
                <span class="stat-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 5h16l1 6H3l1-6z"/><path d="M3 11v7h18v-7"/><path d="M3 13h5l1 2h6l1-2h5"/>
                    </svg>
                </span>
            </div>
            <div>
                <div class="stat-value">{{ $categories->sum('products_count') }}</div>
                <div class="stat-caption">Produk yang sudah punya kategori</div>
            </div>
        </article>
    </section>

    <section aria-labelledby="categoryHeading">
        <div class="section-head">
            <h2 class="section-title" id="categoryHeading">
                Daftar Kategori
                <span class="section-count">{{ $categories->count() }}</span>
            </h2>
            {{-- TODO: aktifkan tombol ini saat form create sudah tersedia --}}
            <button type="button" class="btn btn-primary" disabled aria-disabled="true" title="Belum tersedia">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Tambah Kategori
            </button>
        </div>

        @if ($categories->isEmpty())
            <div class="empty" style="margin-top: 16px;">
                <span class="empty-icon" aria-hidden="true">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 7a2 2 0 0 1 2-2h4l2 3h8a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z"/>
                    </svg>
                </span>
                <p class="empty-title">Belum ada kategori</p>
                <p class="empty-copy">Belum ada kategori untuk ditampilkan.</p>
            </div>
        @else
            <div class="card-grid" style="margin-top: 16px;">
                @foreach ($categories as $category)
                    <div class="tilt-stage">
                        <article class="card"
                                 data-tilt
                                 data-category-card
                                 data-filter-item
                                 data-search-text="{{ mb_strtolower($category->name) }}">
                            <div class="card-media {{ $loop->even ? 'card-media--coral' : '' }}" aria-hidden="true">
                                <span>{{ mb_strtoupper(mb_substr($category->name, 0, 1)) }}</span>
                            </div>

                            <div>
                                <div class="card-kicker">
                                    <span class="pill">{{ $category->products_count }} Produk</span>
                                </div>
                                <h3 class="card-title">{{ $category->name }}</h3>
                                <p class="card-copy">
                                    {{ $category->products_count > 0
                                        ? 'Berisi ' . $category->products_count . ' produk terdaftar.'
                                        : 'Belum ada produk di kategori ini.' }}
                                </p>
                            </div>

                            <div class="card-footer card-footer--end">
                                <div class="card-actions">
                                    {{-- TODO: aktifkan tombol ini saat form edit sudah tersedia --}}
                                    <button type="button" class="btn btn-soft btn-sm"
                                            disabled aria-disabled="true" title="Belum tersedia"
                                            aria-label="Edit {{ $category->name }}">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 20h4l10-10a2.8 2.8 0 0 0-4-4L4 16v4z"/>
                                        </svg>
                                        Edit
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm"
                                            data-delete-url="{{ route('categories.destroy', $category->id) }}"
                                            data-delete-name="{{ $category->name }}"
                                            aria-label="Hapus {{ $category->name }}">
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

            <p class="no-results" data-no-results hidden>Tidak ada kategori yang cocok dengan pencarian.</p>
        @endif
    </section>
@endsection
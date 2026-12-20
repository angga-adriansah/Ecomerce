@extends('layouts.admin')

@section('content')
    <div class="row g-4">
        <!-- Tile Utama Detail Kategori -->
        <div class="col-lg-8">
            <div class="bento-card bento-hero h-100 p-4 p-md-5 d-flex flex-column justify-content-between">
                <div>
                    <span class="badge-surya mb-3 d-inline-block">Detail Kategori</span>
                    <h1 class="display-6 fw-bold mb-2">{{ $category->name }}</h1>
                    <p class="opacity-75 mb-0">
                        <i class="bi bi-calendar3 me-1"></i> Dibuat pada: {{ $category->created_at->format('d M Y H:i') }}
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-muh-gold">
                        <i class="bi bi-pencil-square me-1"></i> Edit Kategori
                    </a>
                    <a href="{{ route('categories.index') }}" class="btn btn-light fw-semibold" style="border-radius: 12px; color: #004624;">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Tile Jumlah Produk Terkait -->
        <div class="col-lg-4">
            <div class="bento-card h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="bento-icon bento-icon-green mb-3">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>
                    <p class="text-muted small mb-1">Produk dalam Kategori Ini</p>
                    <h2 class="fw-bold mb-0" style="color: var(--muh-green);">
                        {{ $category->products()->count() }} Produk
                    </h2>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn-muh-soft mt-4">
                    Lihat Katalog Produk <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
@endsection
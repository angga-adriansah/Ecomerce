@extends('layouts.admin')

@section('content')
    <div class="row g-4">
        <!-- Tile 1: Header & Deskripsi Produk -->
        <div class="col-lg-8">
            <div class="bento-card h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <span class="badge-muh">
                            <i class="bi bi-tag-fill me-1"></i> {{ $product->category->name ?? 'Tanpa Kategori' }}
                        </span>
                        <span class="text-muted small">ID Produk: #{{ $product->id }}</span>
                    </div>

                    <h1 class="h2 fw-bold mb-3">{{ $product->name }}</h1>
                    <hr class="border-secondary-subtle">
                    <p class="text-muted small text-uppercase fw-bold mb-2">Deskripsi Produk</p>
                    <p class="mb-0" style="line-height: 1.7;">
                        {{ $product->description ?? 'Tidak ada deskripsi.' }}
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top border-secondary-subtle">
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-muh-gold">
                        <i class="bi bi-pencil-square me-1"></i> Edit Produk
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-bento-light">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>

        <!-- Tile 2 & 3: Harga (Hijau Muhammadiyah Hero) + Info Timestamp -->
        <div class="col-lg-4">
            <div class="row g-4">
                <div class="col-12">
                    <div class="bento-card bento-hero p-4">
                        <span class="badge-surya mb-2 d-inline-block">Harga Jual</span>
                        <h2 class="fw-bold mb-0">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </h2>
                    </div>
                </div>

                <div class="col-12">
                    <div class="bento-card bento-tint-green">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="bento-icon bg-white" style="color: var(--muh-green);">
                                <i class="bi bi-clock-history"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0" style="color: var(--muh-green-dark);">Riwayat Data</h6>
                                <small style="color: var(--muh-green-dark);">Informasi pencatatan</small>
                            </div>
                        </div>
                        <div class="small" style="color: var(--muh-green-dark);">
                            <div class="d-flex justify-content-between mb-1">
                                <span>Ditambahkan:</span>
                                <strong>{{ $product->created_at->format('d M Y') }}</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Diperbarui:</span>
                                <strong>{{ $product->updated_at->format('d M Y') }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
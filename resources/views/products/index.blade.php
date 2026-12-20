@extends('layouts.admin')

@section('content')
    <!-- Bento Header Tile -->
    <div class="bento-card mb-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="bento-icon bento-icon-green">
                <i class="bi bi-box-seam-fill"></i>
            </div>
            <div>
                <h1 class="h4 fw-bold mb-1">Daftar Produk</h1>
                <p class="text-muted small mb-0">Kelola seluruh item produk dan harga jual ({{ $products->count() }} produk)</p>
            </div>
        </div>
        <a href="{{ route('products.create') }}" class="btn btn-muh">
            <i class="bi bi-plus-lg me-1"></i> Tambah Produk
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-muh alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Bento Table Card -->
    <div class="bento-card">
        <div class="table-responsive">
            <table class="table bento-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Nama Produk</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Kategori</th>
                        <th class="text-end" style="width: 230px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td class="fw-semibold text-muted">{{ $loop->iteration }}</td>
                            <td>
                                <a href="{{ route('products.show', $product->id) }}" class="fw-bold text-decoration-none" style="color: var(--bento-text);">
                                    {{ $product->name }}
                                </a>
                            </td>
                            <td class="text-muted small" style="max-width: 260px;">
                                {{ \Illuminate\Support\Str::limit($product->description ?? '-', 65) }}
                            </td>
                            <td>
                                <span class="fw-bold" style="color: var(--muh-green);">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </span>
                            </td>
                            <td>
                                <span class="badge-muh">
                                    {{ $product->category->name ?? '-' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('products.show', $product->id) }}" class="btn btn-muh-soft btn-sm" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-muh-gold btn-sm">
                                        <i class="bi bi-pencil-square me-1"></i> Edit
                                    </a>
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" style="border-radius: 10px;">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-box2 fs-2 d-block mb-2"></i>
                                Data produk tidak tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
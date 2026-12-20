@extends('layouts.admin')

@section('content')
    <!-- Bento Header Tile -->
    <div class="bento-card mb-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="bento-icon bento-icon-green">
                <i class="bi bi-tags-fill"></i>
            </div>
            <div>
                <h1 class="h4 fw-bold mb-1">Daftar Kategori</h1>
                <p class="text-muted small mb-0">Kelola pengelompokan produk toko Anda ({{ $categories->count() }} kategori)</p>
            </div>
        </div>
        <a href="{{ route('categories.create') }}" class="btn btn-muh">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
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
                        <th style="width: 70px;">#</th>
                        <th>Nama Kategori</th>
                        <th class="text-end" style="width: 230px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td class="fw-semibold text-muted">{{ $loop->iteration }}</td>
                            <td>
                                <span class="fw-semibold">{{ $category->name }}</span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('categories.show', $category->id) }}" class="btn btn-muh-soft btn-sm" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-muh-gold btn-sm">
                                        <i class="bi bi-pencil-square me-1"></i> Edit
                                    </a>
                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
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
                            <td colspan="3" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Data kategori tidak tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
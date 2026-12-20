@extends('layouts.admin')

@section('content')
    <div class="row g-4">
        <!-- Form Utama -->
        <div class="col-lg-8">
            <div class="bento-card h-100">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="bento-icon bento-icon-green">
                        <i class="bi bi-folder-plus"></i>
                    </div>
                    <div>
                        <h1 class="h4 fw-bold mb-0">Tambah Kategori Baru</h1>
                        <p class="text-muted small mb-0">Masukkan nama kategori untuk mengelompokkan produk</p>
                    </div>
                </div>

                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="name" class="form-label">Nama Kategori</label>
                        <input type="text" id="name" name="name"
                               placeholder="Contoh: Busana Muslim, Buku & Literatur, Elektronik"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}">

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-muh">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Kategori
                        </button>
                        <a href="{{ route('categories.index') }}" class="btn btn-bento-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Bento Info Tile -->
        <div class="col-lg-4">
            <div class="bento-card bento-tint-green h-100 d-flex flex-column justify-content-between">
                <div>
                    <span class="badge-muh bg-white mb-3 d-inline-block">Panduan</span>
                    <h5 class="fw-bold" style="color: var(--muh-green-dark);">Penamaan Kategori</h5>
                    <p class="small mb-0" style="color: var(--muh-green-dark);">
                        Gunakan nama kategori yang singkat, jelas, dan mudah dipahami pembeli agar pencarian produk lebih terstruktur.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-top border-success-subtle">
                    <a href="{{ route('categories.index') }}" class="small fw-semibold text-decoration-none" style="color: var(--muh-green);">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar kategori
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
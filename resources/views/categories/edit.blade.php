@extends('layouts.admin')

@section('content')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="bento-card h-100">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="bento-icon bento-icon-gold">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <div>
                        <h1 class="h4 fw-bold mb-0">Edit Kategori</h1>
                        <p class="text-muted small mb-0">Perbarui informasi kategori <strong>{{ $category->name }}</strong></p>
                    </div>
                </div>

                <form action="{{ route('categories.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="name" class="form-label">Nama Kategori</label>
                        <input type="text" id="name" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $category->name) }}">

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-muh">
                            <i class="bi bi-check2-circle me-1"></i> Update Kategori
                        </button>
                        <a href="{{ route('categories.index') }}" class="btn btn-bento-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="bento-card h-100 d-flex flex-column justify-content-between">
                <div>
                    <span class="badge-muh mb-3 d-inline-block">Info Data</span>
                    <p class="text-muted small mb-1">ID Kategori</p>
                    <p class="fw-bold mb-3">#{{ $category->id }}</p>
                    <p class="text-muted small mb-1">Terakhir Diperbarui</p>
                    <p class="fw-semibold small mb-0">{{ $category->updated_at->format('d M Y, H:i') }}</p>
                </div>
                <a href="{{ route('categories.index') }}" class="btn btn-muh-soft btn-sm mt-4">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
@endsection
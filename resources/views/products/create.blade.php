@extends('layouts.admin')

@section('content')
    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <div class="row g-4">
            <!-- Bento Tile Kiri: Informasi Utama Produk -->
            <div class="col-lg-8">
                <div class="bento-card h-100">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="bento-icon bento-icon-green">
                            <i class="bi bi-bag-plus-fill"></i>
                        </div>
                        <div>
                            <h1 class="h4 fw-bold mb-0">Tambah Produk Baru</h1>
                            <p class="text-muted small mb-0">Lengkapi detail informasi produk untuk ditampilkan di katalog</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Produk</label>
                        <input type="text" id="name" name="name"
                               placeholder="Masukkan nama produk"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-0">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea id="description" name="description" rows="5"
                                  placeholder="Tuliskan spesifikasi, bahan, atau keunggulan produk..."
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Bento Tile Kanan: Harga, Kategori & Tombol Simpan -->
            <div class="col-lg-4">
                <div class="bento-card h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h6 class="fw-bold text-uppercase small mb-3" style="color: var(--muh-green); letter-spacing: 0.05em;">
                            Harga & Klasifikasi
                        </h6>

                        <div class="mb-3">
                            <label for="price" class="form-label">Harga (Rp)</label>
                            <input type="number" step="0.01" id="price" name="price"
                                   placeholder="0"
                                   class="form-control @error('price') is-invalid @enderror"
                                   value="{{ old('price') }}">
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="category_id" class="form-label">Kategori Produk</label>
                            <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-muh">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Produk
                        </button>
                        <a href="{{ route('products.index') }}" class="btn btn-bento-light">Batal</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
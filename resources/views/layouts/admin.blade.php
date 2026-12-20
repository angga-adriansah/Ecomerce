<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — E-Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>
    <!-- Floating Bento Navbar -->
    <div class="container pt-3 pb-4">
        <nav class="navbar navbar-expand-lg bento-navbar">
            <div class="container-fluid px-1">
                <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark m-0" href="{{ route('dashboard') }}">
                    <span class="brand-badge">
                        <i class="bi bi-grid-1x2-fill"></i>
                    </span>
                    <div>
                        <span class="d-block lh-1" style="font-size: 1.05rem;">MancheterUnitedStore Admin</span>
                        <small class="text-muted fw-normal" style="font-size: 0.72rem;">Dashboard</small>
                    </div>
                </a>

                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse mt-3 mt-lg-0" id="navbarNav">
                    <ul class="navbar-nav mx-auto gap-1">
                        <li class="nav-item">
                            <a class="nav-link bento-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="bi bi-house-door me-1"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link bento-nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                                <i class="bi bi-tags me-1"></i> Kategori
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link bento-nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                                <i class="bi bi-box-seam me-1"></i> Produk
                            </a>
                        </li>
                    </ul>

                    <div class="d-flex flex-wrap align-items-center gap-2 mt-2 mt-lg-0">
                        <a href="{{ route('products.create') }}" class="btn btn-muh btn-sm d-flex align-items-center gap-1">
                            <i class="bi bi-plus-lg"></i> Produk Baru
                        </a>

                        <!-- Tombol Logout -->
                        @auth
                            <span class="badge-muh d-flex align-items-center gap-1 py-2 px-3">
                                <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                            </span>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1" style="border-radius: 10px;">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
    </div>

    <!-- Area Konten Utama -->
    <div class="container pb-5">
        @hasSection('content')
            @yield('content')
        @else
            @php
                $totalCategories = \App\Models\Category::count();
                $totalProducts = \App\Models\Product::count();
            @endphp

            <!-- Bento Grid Home Dashboard (Asli Praktikum 10) -->
            <div class="row g-4">
                <!-- Tile 1: Hero Sambutan (Besar) -->
                <div class="col-lg-8">
                    <div class="bento-card bento-hero h-100 d-flex flex-column justify-content-between p-4 p-md-5">
                        <div>
                            <span class="badge-surya mb-3 d-inline-block">
                                <i class="bi bi-sun-fill me-1"></i> Panel Manajemen E-Commerce
                            </span>
                            <h1 class="fw-bold display-6 mb-2">
                                Selamat Datang{{ Auth::check() ? ', ' . Auth::user()->name : ' di Dashboard' }}
                            </h1>
                            <p class="mb-4 opacity-75" style="max-width: 520px;">
                                Kelola katalog produk, atur pengelompokan kategori, dan pantau ketersediaan inventaris toko dalam satu tampilan ringkas.
                            </p>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('products.index') }}" class="btn btn-muh-gold">
                                <i class="bi bi-box-seam me-1"></i> Kelola Produk
                            </a>
                            <a href="{{ route('categories.index') }}" class="btn btn-light fw-semibold" style="border-radius: 12px; color: #004624;">
                                <i class="bi bi-tags me-1"></i> Kelola Kategori
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Tile 2: Ringkasan Aktivitas / Pintasan Cepat -->
                <div class="col-lg-4">
                    <div class="bento-card h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="fw-bold text-uppercase small" style="color: var(--muh-green); letter-spacing: 0.05em;">Aksi Cepat</span>
                                <span class="bento-icon bento-icon-gold" style="width: 38px; height: 38px; font-size: 1.1rem;">
                                    <i class="bi bi-lightning-charge-fill"></i>
                                </span>
                            </div>
                            <h5 class="fw-bold mb-1">Tambah Data Baru</h5>
                            <p class="text-muted small mb-4">Buat kategori atau input item produk baru secara langsung.</p>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="{{ route('categories.create') }}" class="btn btn-muh-soft text-start d-flex align-items-center justify-content-between">
                                <span><i class="bi bi-folder-plus me-2"></i> Tambah Kategori</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                            <a href="{{ route('products.create') }}" class="btn btn-muh text-start d-flex align-items-center justify-content-between">
                                <span><i class="bi bi-plus-circle me-2"></i> Tambah Produk</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Tile 3: Statistik Kategori -->
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('categories.index') }}" class="text-decoration-none text-reset">
                        <div class="bento-card bento-card-hover h-100">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="bento-icon bento-icon-green">
                                    <i class="bi bi-tags-fill"></i>
                                </div>
                                <span class="badge-muh">Master Data</span>
                            </div>
                            <p class="text-muted small mb-1">Total Kategori</p>
                            <div class="d-flex align-items-baseline justify-content-between">
                                <h2 class="fw-bold mb-0" style="color: var(--muh-green);">{{ $totalCategories }}</h2>
                                <span class="small fw-semibold" style="color: var(--muh-green);">Lihat semua <i class="bi bi-chevron-right"></i></span>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Tile 4: Statistik Produk -->
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('products.index') }}" class="text-decoration-none text-reset">
                        <div class="bento-card bento-card-hover h-100">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="bento-icon bento-icon-green">
                                    <i class="bi bi-box-seam-fill"></i>
                                </div>
                                <span class="badge-muh">Katalog</span>
                            </div>
                            <p class="text-muted small mb-1">Total Produk</p>
                            <div class="d-flex align-items-baseline justify-content-between">
                                <h2 class="fw-bold mb-0" style="color: var(--muh-green);">{{ $totalProducts }}</h2>
                                <span class="small fw-semibold" style="color: var(--muh-green);">Lihat semua <i class="bi bi-chevron-right"></i></span>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Tile 5: Info Status Sistem -->
                <div class="col-lg-4">
                    <div class="bento-card bento-tint-green h-100 d-flex flex-column justify-content-between">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="fw-bold" style="color: var(--muh-green-dark);">Status Sistem</span>
                            <span class="badge bg-success rounded-pill px-3">Aktif</span>
                        </div>
                        <p class="small mb-0" style="color: var(--muh-green-dark);">
                            Seluruh modul CRUD Kategori & Produk siap digunakan. Pastikan setiap produk terhubung dengan kategori yang sesuai.
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
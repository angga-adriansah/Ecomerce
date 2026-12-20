<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MancheterUnitedStore — E-Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>
    <!-- Floating Bento Navbar -->
    <div class="container pt-3 pb-4">
        <nav class="navbar navbar-expand-lg bento-navbar">
            <div class="container-fluid px-1">
                <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark m-0" href="{{ url('/') }}">
                    <span class="brand-badge">
                        <i class="bi bi-grid-1x2-fill"></i>
                    </span>
                    <div>
                        <span class="d-block lh-1" style="font-size: 1.05rem;">ManchesterUnitedStore</span>
                        <small class="text-muted fw-normal" style="font-size: 0.72rem;">E-Commerce System</small>
                    </div>
                </a>

                <div class="ms-auto d-flex align-items-center gap-2">
                    @if (Route::has('login'))
                        @auth
                            <span class="badge-muh d-none d-md-inline-flex align-items-center gap-1 py-2 px-3">
                                <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                            </span>
                            <a href="{{ route('dashboard') }}" class="btn btn-muh btn-sm d-flex align-items-center gap-1">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-muh-soft btn-sm">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Log in
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-muh btn-sm">
                                    <i class="bi bi-person-plus me-1"></i> Register
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </nav>
    </div>

    <!-- Bento Grid Landing -->
    <div class="container pb-5">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="bento-card bento-hero h-100 d-flex flex-column justify-content-between p-4 p-md-5">
                    <div>
                        <span class="badge-surya mb-3 d-inline-block">
                            <i class="bi bi-sun-fill me-1"></i> Laravel Breeze • Praktikum 11
                        </span>
                        <h1 class="fw-bold display-6 mb-2">Selamat Datang di ManchesterUnitedStore</h1>
                        <p class="mb-4 opacity-75" style="max-width: 520px;">
                            Silakan Log in atau Register untuk masuk ke Panel Manajemen E-Commerce dan mengelola data kategori serta produk secara aman.
                        </p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-muh-gold">
                                <i class="bi bi-speedometer2 me-1"></i> Buka Dashboard
                            </a>
                            <a href="{{ route('categories.index') }}" class="btn btn-light fw-semibold" style="border-radius: 12px; color: #004624;">
                                <i class="bi bi-tags me-1"></i> Kelola Kategori
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-muh-gold">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Log in Sekarang
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-light fw-semibold" style="border-radius: 12px; color: #004624;">
                                    <i class="bi bi-person-plus me-1"></i> Register Akun
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>

            <div class="col-lg-4 d-flex flex-column gap-4">
                <div class="bento-card flex-fill">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="bento-icon bento-icon-green">
                            <i class="bi bi-shield-lock-fill"></i>
                        </div>
                        <span class="badge-muh">Keamanan</span>
                    </div>
                    <h5 class="fw-bold mb-1">Proteksi Middleware Auth</h5>
                    <p class="text-muted small mb-0">
                        Seluruh rute CRUD Kategori dan Produk dilindungi agar hanya dapat diakses oleh pengguna yang sudah login.
                    </p>
                </div>

                <div class="bento-card bento-tint-green flex-fill">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-bold" style="color: var(--muh-green-dark);">Rate Limiting Aktif</span>
                        <span class="bento-icon bento-icon-gold" style="width: 36px; height: 36px; font-size: 1rem;">
                            <i class="bi bi-speedometer"></i>
                        </span>
                    </div>
                    <p class="small mb-0" style="color: var(--muh-green-dark);">
                        Percobaan login yang gagal melebihi 5 kali berturut-turut akan diblokir sementara untuk mencegah serangan Brute Force.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

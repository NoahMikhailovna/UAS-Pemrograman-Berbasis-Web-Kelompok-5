{{--
    Layout utama aplikasi (publik)
    Menyediakan navbar, footer, dan area konten.
    Gunakan komentar Blade untuk dokumentasi yang tidak tampil ke pengguna.
--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Sistem Informasi Destinasi Wisata Daerah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- ============================================ -->
    <!-- BAGIAN STYLE & WARNA                        -->
    <!-- ============================================ -->
    <style>
        /* ========== WARNA UTAMA (EDIT DI SINI) ========== */
        :root {
            --primary: #1a73e8;      /* Warna biru utama - navbar, button */
            --secondary: #ea4335;    /* Warna merah sekunder - accent */
            --success: #d33427;      /* Warna hijau - success state daftar*/
            --warning: #fbbc04;      /* Warna kuning - warning state */
            --danger: #d33427;       /* Warna merah gelap - danger state */
            --light: #f8f9fa;        /* Warna putih/terang - background */
            --dark: #202124;         /* Warna hitam/gelap - text, footer */
        }

        /* ========== BODY & BACKGROUND ========== */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
        }

        /* ========== NAVBAR STYLING ========== */
        .navbar {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }

        /* ========== CARD STYLING ========== */
        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.15);
        }

        /* ========== HERO SECTION (BANNER DEPAN) ========== */
        .hero-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
        }

        .hero-section h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .badge-category {
            background: var(--warning);
            color: var(--dark);
            font-weight: 600;
        }

        .rating {
            color: var(--warning);
        }

        .footer {
            background: var(--dark);
            color: white;
            padding: 40px 0;
            margin-top: 60px;
        }

        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background-color: #1557b0;
            border-color: #1557b0;
        }
        /* ========== NAVBAR STYLING ========== */
        .btn-success {
            background-color: var(--success);
            border-color: var(--success);
        }

        .btn-success:hover {
            background-color: #c73520;
            border-color: #c73520;
        }

        .bg-success {
            background-color: var(--success) !important;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 30px;
            color: var(--dark);
        }

        .gallery-img {
            object-fit: cover;
            height: 250px;
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 20px;
        }
    </style>
    @yield('additional_css')
</head>
<body>
    <!-- ============================================ -->
    <!-- BAGIAN NAVBAR (MENU ATAS)                   -->
    <!-- ============================================ -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fas fa-map-location-dot"></i> Wisata Daerah
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Beranda</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navDropdown" role="button" data-bs-toggle="dropdown">
                            Eksplorasi
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navDropdown">
                            <li><a class="dropdown-item" href="/destinations">Destinasi Wisata</a></li>
                            <li><a class="dropdown-item" href="/accommodations">Penginapan</a></li>
                            <li><a class="dropdown-item" href="/culinary">Kuliner Khas</a></li>
                            <li><a class="dropdown-item" href="/packages">Paket Wisata</a></li>
                            <li><a class="dropdown-item" href="/events">Event Budaya</a></li>
                            <li><a class="dropdown-item" href="/souvenirs">Oleh-oleh</a></li>
                            <li><a class="dropdown-item" href="/gallery">Galeri Foto</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Hubungi Kami</a>
                    </li>
                    @if(Auth::check())
                        @if(Auth::user()->role === 'admin' || Auth::user()->role === 'staff')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="fas fa-user-shield"></i> Admin</a>
                            </li>
                        @endif
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li><span class="dropdown-item-text">Role: <strong>{{ ucfirst(Auth::user()->role) }}</strong></span></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('public.logout') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="loginDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="loginDropdown">
                                <li><a class="dropdown-item" href="{{ route('public.login') }}">Login Public/Guest</a></li>
                                <li><a class="dropdown-item" href="{{ route('public.register') }}">Daftar Akun Baru</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('admin.login') }}">Login Admin</a></li>
                            </ul>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Content -->
    @yield('content')

    <!-- Footer -->
    <footer class="footer" id="contact">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5>Sistem Informasi Destinasi Wisata</h5>
                    <p>Platform terpadu untuk menemukan destinasi wisata, kuliner, dan layanan pariwisata di daerah.</p>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5>Menu Utama</h5>
                    <ul class="list-unstyled">
                        <li><a href="/destinations" class="text-decoration-none text-white">Destinasi Wisata</a></li>
                        <li><a href="/accommodations" class="text-decoration-none text-white">Penginapan</a></li>
                        <li><a href="/culinary" class="text-decoration-none text-white">Kuliner</a></li>
                        <li><a href="/packages" class="text-decoration-none text-white">Paket Wisata</a></li>
                        <li><a href="/events" class="text-decoration-none text-white">Event Budaya</a></li>
                        <li><a href="/souvenirs" class="text-decoration-none text-white">Oleh-oleh</a></li>
                        <li><a href="/gallery" class="text-decoration-none text-white">Galeri Foto</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5>Informasi Kontak</h5>
                    <p>
                        <i class="fas fa-phone"></i> 0895341392061<br>
                        <i class="fas fa-envelope"></i> info@wisata-daerah.id<br>
                        <i class="fas fa-map-marker-alt"></i> Bandung, Indonesia
                    </p>
                </div>
            </div>
            <hr class="bg-white">
            <div class="row">
                <div class="col-12 text-center">
                    <p class="mb-0">&copy; 2025 Sistem Informasi Destinasi Wisata Daerah. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('additional_js')
</body>
</html>

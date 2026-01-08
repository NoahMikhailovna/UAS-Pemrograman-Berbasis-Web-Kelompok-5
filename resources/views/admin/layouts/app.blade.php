{{--
    Layout admin (admin/layouts/app)
    Fungsi: Layout utama untuk area admin — sidebar, navbar, dan konten.
--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - Tourism Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #1a73e8;
            --secondary: #ea4335;
            --success: #34a853;
            --warning: #fbbc04;
            --danger: #ea4335;
            --dark: #202124;
            --light: #f8f9fa;
        }

        body {
            background-color: var(--light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: var(--dark);
            color: white;
            padding: 20px 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .sidebar .logo {
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
            font-size: 18px;
        }

        .sidebar .nav-link {
            color: #a9a9a9;
            padding: 12px 20px;
            border-left: 3px solid transparent;
            transition: all 0.3s;
            text-decoration: none;
            display: block;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background-color: rgba(255,255,255,0.1);
            border-left-color: var(--primary);
        }

        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
        }

        .main-content {
            margin-left: 0;
            flex: 1;
        }

        .main-content.with-sidebar {
            margin-left: 250px;
        }

        .navbar {
            background-color: white;
            border-bottom: 1px solid #e0e0e0;
            padding: 15px 20px;
            margin-bottom: 30px;
        }

        .container-fluid {
            padding: 0 30px;
        }

        .content {
            padding: 20px 0;
        }

        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .card-header {
            background-color: var(--primary);
            color: white;
            border-radius: 8px 8px 0 0 !important;
            padding: 15px 20px;
            font-weight: 600;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background-color: #f5f5f5;
            border-bottom: 2px solid #e0e0e0;
            color: var(--dark);
            font-weight: 600;
        }

        .table tbody tr:hover {
            background-color: #f9f9f9;
        }

        .btn {
            border-radius: 4px;
            font-weight: 500;
            padding: 8px 16px;
            transition: all 0.3s;
        }

        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background-color: #1560d0;
            border-color: #1560d0;
        }

        .btn-success {
            background-color: var(--success);
            border-color: var(--success);
        }

        .btn-danger {
            background-color: var(--danger);
            border-color: var(--danger);
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 13px;
        }

        .form-control,
        .form-select {
            border-radius: 4px;
            border: 1px solid #ddd;
            padding: 10px 12px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(26, 115, 232, 0.25);
        }

        .badge {
            padding: 6px 12px;
            border-radius: 12px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            text-align: center;
            margin-bottom: 20px;
        }

        .stat-card .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: var(--primary);
        }

        .stat-card .stat-label {
            color: #666;
            font-size: 14px;
            margin-top: 5px;
        }

        .alert {
            border-radius: 4px;
            border: none;
        }

        .alert-success {
            background-color: #e8f5e9;
            color: #2e7d32;
        }

        .alert-danger {
            background-color: #ffebee;
            color: #c62828;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination .page-link {
            color: var(--primary);
            border-color: #ddd;
        }

        .pagination .page-link:hover {
            color: white;
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .pagination .page-link.active {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .role-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .role-badge.admin {
            background-color: #f3e5f5;
            color: #6a1b9a;
            border: 1px solid #b39ddb;
        }

        .role-badge.staff {
            background-color: #e3f2fd;
            color: #1565c0;
            border: 1px solid #90caf9;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .main-content {
                margin-left: 200px;
            }

            .container-fluid {
                padding: 0 15px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        @auth
        <nav class="sidebar">
            <div class="logo">
                <i class="fas fa-cog"></i> Admin Panel
            </div>
            <a href="{{ route('admin.dashboard') }}" class="nav-link @if(Route::currentRouteName() == 'admin.dashboard') active @endif">
                <i class="fas fa-dashboard"></i> Dashboard
            </a>
            <div style="padding: 15px 20px; font-size: 12px; color: #666; text-transform: uppercase;">Kelola Konten</div>
            <a href="{{ route('admin.destinations.index') }}" class="nav-link @if(str_contains(Route::currentRouteName(), 'destinations')) active @endif">
                <i class="fas fa-map-marker-alt"></i> Destinasi
            </a>
            <a href="{{ route('admin.accommodations.index') }}" class="nav-link @if(str_contains(Route::currentRouteName(), 'accommodations')) active @endif">
                <i class="fas fa-hotel"></i> Akomodasi
            </a>
            <a href="{{ route('admin.culinary.index') }}" class="nav-link @if(str_contains(Route::currentRouteName(), 'culinary')) active @endif">
                <i class="fas fa-utensils"></i> Kuliner
            </a>
            <a href="{{ route('admin.packages.index') }}" class="nav-link @if(str_contains(Route::currentRouteName(), 'packages')) active @endif">
                <i class="fas fa-box"></i> Paket Wisata
            </a>
            <a href="{{ route('admin.events.index') }}" class="nav-link @if(str_contains(Route::currentRouteName(), 'events')) active @endif">
                <i class="fas fa-calendar"></i> Acara Budaya
            </a>
            <a href="{{ route('admin.souvenirs.index') }}" class="nav-link @if(str_contains(Route::currentRouteName(), 'souvenirs')) active @endif">
                <i class="fas fa-gift"></i> Oleh-oleh
            </a>
            <a href="{{ route('admin.gallery.index') }}" class="nav-link @if(str_contains(Route::currentRouteName(), 'gallery')) active @endif">
                <i class="fas fa-images"></i> Galeri Foto
            </a>
        </nav>
        @endauth

        <!-- Main Content -->
        <div class="main-content @auth with-sidebar @endauth">
            <!-- Navbar -->
            <nav class="navbar">
                <div class="container-fluid">
                        <div class="d-flex justify-content-between align-items-center w-100">
                        <div class="d-flex align-items-center gap-3">
                            <h5 style="margin: 0;">@yield('page_title', 'Dashboard')</h5>
                            @auth
                                <span class="role-badge {{ auth()->user()->role }}">
                                    <i class="fas fa-{{ auth()->user()->isAdmin() ? 'crown' : 'user-tie' }}"></i>
                                    {{ strtoupper(auth()->user()->role) }}
                                </span>
                            @endauth
                        </div>
                        <div>
                            <a href="/" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali ke Website
                            </a>
                            @auth
                                <form action="{{ route('admin.logout') }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger ms-2">Logout</button>
                                </form>
                            @endauth
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Content -->
            <div class="container-fluid content">
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong><i class="fas fa-exclamation-circle"></i> Terjadi Kesalahan!</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Confirm delete
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>

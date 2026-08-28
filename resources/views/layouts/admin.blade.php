<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - Sport Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            background: url('{{ asset("storage/backgrounds/background1.jpeg") }}') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .admin-wrapper {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border-radius: 25px;
            padding: 30px;
            margin: 30px auto;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            max-width: 1200px;
            border-top: 5px solid #2e7d32;
        }

        .btn-sidebar {
            border-radius: 10px;
            padding: 10px 20px;
            transition: all 0.3s ease;
            color: #333;
            text-decoration: none;
            display: block;
            margin-bottom: 5px;
        }

        .btn-sidebar:hover {
            background: #e8f5e9;
            color: #2e7d32;
            transform: translateX(5px);
        }

        .btn-sidebar.active {
            background: #2e7d32;
            color: white;
        }

        .btn-sidebar.active i {
            color: white;
        }

        .btn-sidebar i {
            width: 20px;
            color: #6c757d;
        }

        .btn-sidebar.active i {
            color: white;
        }

        .alert {
            border-radius: 12px;
            border: none;
        }

        .alert-success {
            background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
            color: #1b5e20;
        }

        .alert-danger {
            background: linear-gradient(135deg, #fce4ec, #f8bbd0);
            color: #b71c1c;
        }

        @media (max-width: 768px) {
            .admin-wrapper { padding: 15px; margin: 15px; }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-futbol me-2"></i>Sport Center
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('admin.home') }}">
                            <i class="fas fa-dashboard me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt me-1"></i> Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="admin-wrapper">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-lg-3 mb-4">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body">
                            <h5 class="card-title fw-bold mb-3">
                                <i class="fas fa-user-shield text-success me-2"></i>Admin Panel
                            </h5>
                            <hr>
                            
                            <a href="{{ route('admin.home') }}" class="btn-sidebar {{ request()->routeIs('admin.home') ? 'active' : '' }}">
                                <i class="fas fa-dashboard me-2"></i>Dashboard
                            </a>
                            
                            <a href="{{ route('field.index') }}" class="btn-sidebar {{ request()->routeIs('field.*') ? 'active' : '' }}">
                                <i class="fas fa-futbol me-2"></i>Kelola Lapangan
                            </a>
                            
                            <a href="{{ route('fieldtype.index') }}" class="btn-sidebar {{ request()->routeIs('fieldtype.*') ? 'active' : '' }}">
                                <i class="fas fa-list me-2"></i>Kelola Tipe Lapangan
                            </a>
                            
                            <a href="{{ route('fieldfacility.index') }}" class="btn-sidebar {{ request()->routeIs('fieldfacility.*') ? 'active' : '' }}">
                                <i class="fas fa-tools me-2"></i>Kelola Fasilitas Lapangan
                            </a>
                            
                            <a href="{{ route('venuefacility.index') }}" class="btn-sidebar {{ request()->routeIs('venuefacility.*') ? 'active' : '' }}">
                                <i class="fas fa-building me-2"></i>Kelola Fasilitas Venue
                            </a>
                            
                            <a href="{{ route('admin.logs') }}" class="btn-sidebar {{ request()->routeIs('admin.logs') ? 'active' : '' }}">
                                <i class="fas fa-history me-2"></i>Log Aktivitas
                            </a>
                            
                            <a href="{{ route('admin.transactions') }}" class="btn-sidebar {{ request()->routeIs('admin.transactions*') ? 'active' : '' }}">
                                <i class="fas fa-receipt me-2"></i>Manajemen Transaksi
                            </a>
                            
                            <!-- ========================================== -->
                            <!-- MENU DATA PELANGGAN -->
                            <!-- ========================================== -->
                            <a href="{{ route('admin.customers.index') }}" class="btn-sidebar {{ request()->routeIs('admin.customers*') ? 'active' : '' }}">
                                <i class="fas fa-users me-2"></i>Data Pelanggan
                            </a>
                            
                            <a href="{{ route('admin.reports.index') }}" class="btn-sidebar {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
                                <i class="fas fa-file-pdf me-2"></i>Laporan
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <div class="col-lg-9">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
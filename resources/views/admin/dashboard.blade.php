<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Sport Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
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

/* ========================================
   STATISTIC CARDS - POLOS HIJAU
======================================== */
.stat-card {
    border-radius: 15px;
    padding: 20px 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    text-align: center;
    height: 100%;
    background: #c8e6c9 !important;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.stat-card .number {
    font-size: 2rem;
    font-weight: 700;
    color: #171414;
}

.stat-card .label {
    color: #0f110f;
    font-size: 0.9rem;
    font-weight: 500;
    margin-top: 2px;
}

        /* ========================================
           SIDEBAR
        ======================================== */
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

        /* ========================================
           CHART CONTAINER
        ======================================== */
        .chart-container {
            position: relative;
            height: 250px;
        }

        /* ========================================
           RESPONSIVE
        ======================================== */
        @media (max-width: 768px) {
            .admin-wrapper { padding: 15px; margin: 15px; }
            .stat-card .number { font-size: 1.5rem; }
            .chart-container { height: 200px; }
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
                            <a href="{{ route('admin.home') }}" class="btn-sidebar active">
                                <i class="fas fa-dashboard me-2"></i>Dashboard
                            </a>
                            <a href="{{ route('field.index') }}" class="btn-sidebar">
                                <i class="fas fa-futbol me-2"></i>Kelola Lapangan
                            </a>
                            <a href="{{ route('fieldtype.index') }}" class="btn-sidebar">
                                <i class="fas fa-list me-2"></i>Kelola Tipe Lapangan
                            </a>
                            <a href="{{ route('fieldfacility.index') }}" class="btn-sidebar">
                                <i class="fas fa-tools me-2"></i>Kelola Fasilitas Lapangan
                            </a>
                            <a href="{{ route('venuefacility.index') }}" class="btn-sidebar">
                                <i class="fas fa-building me-2"></i>Kelola Fasilitas Venue
                            </a>
                            <a href="{{ route('admin.transactions') }}" class="btn-sidebar">
                                <i class="fas fa-receipt me-2"></i>Manajemen Transaksi
                            </a>
                            <a href="{{ route('admin.logs') }}" class="btn-sidebar">
                                <i class="fas fa-history me-2"></i>Log Aktivitas
                            </a>
                            <a href="{{ route('admin.reports.index') }}" class="btn-sidebar">
                                <i class="fas fa-file-pdf me-2"></i>Laporan
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="col-lg-9">
                    <h4 class="mb-4">
                        <i class="fas fa-dashboard text-success me-2"></i>Dashboard Admin
                    </h4>

                    <!-- ======================================== -->
                    <!-- STATISTICS CARDS - SEMUA HIJAU -->
                    <!-- ======================================== -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-3 col-6">
                            <div class="stat-card">
                                <div class="number">{{ $totalBookings ?? 0 }}</div>
                                <div class="label">Total Booking</div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="stat-card">
                                <div class="number">{{ $pendingPayments ?? 0 }}</div>
                                <div class="label">Pending</div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="stat-card">
                                <div class="number">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</div>
                                <div class="label">Total Pendapatan</div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="stat-card">
                                <div class="number">{{ $availableFields ?? 0 }}</div>
                                <div class="label">Lapangan Tersedia</div>
                            </div>
                        </div>
                    </div>

                    <!-- ======================================== -->
                    <!-- CHARTS -->
                    <!-- ======================================== -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-8">
                            <div class="card border-0 shadow-sm rounded-4">
                                <div class="card-header bg-success text-white">
                                    <h6 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Pendapatan Bulanan</h6>
                                </div>
                                <div class="card-body">
                                    <div class="chart-container">
                                        <canvas id="revenueChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-primary text-white">
            <h6 class="mb-0"><i class="fas fa-list me-2"></i>Status Booking</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-borderless mb-0">
                    <thead>
                        <tr class="border-bottom">
                            <th>Status</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">%</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $statusLabels = [
                                'pending' => 'Menunggu',
                                'verified' => 'Diverifikasi',
                                'process' => 'Diproses',
                                'done' => 'Selesai',
                                'failed' => 'Gagal',
                                'rejected' => 'Ditolak'
                            ];
                            $statusColors = [
                                'pending' => '#ffc107',
                                'verified' => '#0dcaf0',
                                'process' => '#0d6efd',
                                'done' => '#198754',
                                'failed' => '#dc3545',
                                'rejected' => '#dc3545'
                            ];
                            $total = $totalBookings ?? 1;
                        @endphp

                        @foreach($statusLabels as $key => $label)
                            @php
                                $count = $statusData[array_search($key, array_keys($statusLabels))] ?? 0;
                                $percentage = $total > 0 ? round(($count / $total) * 100) : 0;
                                $color = $statusColors[$key] ?? '#6c757d';
                            @endphp
                            <tr>
                                <td>
                                    <span class="status-dot" style="background: {{ $color }};"></span>
                                    {{ $label }}
                                </td>
                                <td class="text-center fw-bold">{{ $count }}</td>
                                <td class="text-end">
                                    <div class="d-flex align-items-center justify-content-end gap-1">
                                        <div class="progress" style="width: 50px; height: 5px;">
                                            <div class="progress-bar" style="width: {{ $percentage }}%; background: {{ $color }};"></div>
                                        </div>
                                        <span class="small fw-bold">{{ $percentage }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

                    <!-- ======================================== -->
                    <!-- QUICK ACTIONS & INFO -->
                    <!-- ======================================== -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm rounded-4">
                                <div class="card-body">
                                    <h6 class="fw-bold"><i class="fas fa-bolt text-success me-2"></i>Aksi Cepat</h6>
                                    <hr>
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('field.create') }}" class="btn btn-success">
                                            <i class="fas fa-plus me-2"></i>Tambah Lapangan
                                        </a>
                                        <a href="{{ route('fieldtype.create') }}" class="btn btn-outline-success">
                                            <i class="fas fa-plus me-2"></i>Tambah Tipe Lapangan
                                        </a>
                                        <a href="{{ route('admin.transactions') }}" class="btn btn-outline-primary">
                                            <i class="fas fa-receipt me-2"></i>Lihat Transaksi
                                        </a>
                                        <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-danger">
                                            <i class="fas fa-file-pdf me-2"></i>Laporan PDF
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm rounded-4">
                                <div class="card-body">
                                    <h6 class="fw-bold"><i class="fas fa-info-circle text-success me-2"></i>Informasi</h6>
                                    <hr>
                                    <ul class="list-unstyled small">
                                        <li class="mb-2">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            Total Tipe Lapangan: <strong>{{ $totalFieldTypes ?? 0 }}</strong>
                                        </li>
                                        <li class="mb-2">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            Total Fasilitas: <strong>{{ $totalFacilities ?? 0 }}</strong>
                                        </li>
                                        <li class="mb-2">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            Total User: <strong>{{ $totalUsers ?? 0 }}</strong>
                                        </li>
                                        <li class="mb-2">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            Booking Selesai: <strong>{{ $completedBookings ?? 0 }}</strong>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Revenue Chart
        const ctx1 = document.getElementById('revenueChart').getContext('2d');
        new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartLabels ?? []) !!},
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: {!! json_encode($chartData ?? []) !!},
                    backgroundColor: 'rgba(46, 125, 50, 0.7)',
                    borderColor: '#2e7d32',
                    borderWidth: 2,
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });

        // Status Chart
        const ctx2 = document.getElementById('statusChart').getContext('2d');
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($statusLabels ?? []) !!},
                datasets: [{
                    data: {!! json_encode($statusData ?? []) !!},
                    backgroundColor: {!! json_encode($statusColors ?? ['#ffc107', '#0dcaf0', '#0d6efd', '#198754', '#dc3545', '#dc3545']) !!},
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: { size: 10 }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
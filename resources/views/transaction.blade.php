<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Saya - Sport Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            background: url('{{ asset("storage/backgrounds/background1.jpeg") }}') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .transactions-wrapper {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border-radius: 25px;
            padding: 30px;
            margin: 30px auto;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            max-width: 1200px;
        }

        .status-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.8rem;
        }

        .status-pending { background: #ffc107; color: #000; }
        .status-verified { background: #0dcaf0; color: #000; }
        .status-process { background: #0d6efd; color: #fff; }
        .status-done { background: #198754; color: #fff; }
        .status-failed { background: #dc3545; color: #fff; }
        .status-rejected { background: #dc3545; color: #fff; }

        .table-custom {
            border-radius: 15px;
            overflow: hidden;
        }

        .table-custom thead {
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            color: white;
        }

        .table-custom tbody tr:hover {
            background: rgba(13, 110, 253, 0.05);
        }

        .btn-action {
            border-radius: 50px;
            padding: 5px 15px;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }

        .btn-action:hover {
            transform: translateY(-2px);
        }

        .empty-state {
            padding: 60px 20px;
        }

        .empty-state i {
            font-size: 4rem;
            color: #dee2e6;
        }

        .qr-preview {
            max-width: 150px;
            height: auto;
            border-radius: 10px;
            border: 2px solid #e9ecef;
        }

        .modal-content-custom {
            border-radius: 20px;
            border: none;
        }

        .modal-header-custom {
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            color: white;
            border-radius: 20px 20px 0 0;
        }

        .modal-header-custom .btn-close {
            filter: brightness(0) invert(1);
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
                        <a class="nav-link active" href="{{ route('customer.transactions') }}">
                            <i class="fas fa-calendar-check me-1"></i> Booking Saya
                        </a>
                    </li>
                    @if(Auth::user()->role == 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.home') }}">
                                <i class="fas fa-dashboard"></i> Dashboard
                            </a>
                        </li>
                    @endif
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
        <div class="transactions-wrapper">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">
                    <i class="fas fa-calendar-check text-primary me-2"></i>Booking Saya
                </h2>
                <a href="{{ route('home') }}#fields" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i>Booking Baru
                </a>
            </div>

            <!-- Alert Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Tabel Booking -->
            <div class="table-responsive">
                <table class="table table-custom table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Lapangan</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Durasi</th>
                            <th>Total</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $transaction)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $transaction->field->field_name ?? '-' }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $transaction->field->fieldType->field_type_name ?? '-' }}</small>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($transaction->booking_date)->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge bg-secondary">{{ $transaction->start_time }}</span>
                                    <span class="text-muted">→</span>
                                    <span class="badge bg-secondary">{{ $transaction->end_time }}</span>
                                </td>
                                <td>{{ $transaction->duration_hours }} jam</td>
                                <td>
                                    <strong>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</strong>
                                </td>
                                <td>
                                    @if($transaction->payment)
                                        @if($transaction->payment->payment_method == 'qris')
                                            <span class="badge bg-info text-white">
                                                <i class="fas fa-qrcode me-1"></i>QRIS
                                            </span>
                                        @else
                                            <span class="badge bg-warning text-dark">
                                                <i class="fas fa-money-bill-wave me-1"></i>Cash
                                            </span>
                                        @endif
                                    @else
                                        <span class="badge bg-secondary">-</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $statusLabels = [
                                            'pending' => 'Menunggu',
                                            'verified' => 'Diverifikasi',
                                            'process' => 'Diproses',
                                            'done' => 'Selesai',
                                            'failed' => 'Gagal',
                                            'rejected' => 'Ditolak'
                                        ];
                                    @endphp
                                    <span class="status-badge status-{{ $transaction->status }}">
                                        {{ $statusLabels[$transaction->status] ?? ucfirst($transaction->status) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if($transaction->status == 'pending')
                                        <a href="{{ route('customer.cancel.transaction', $transaction->id) }}" 
                                           class="btn btn-danger btn-action mb-1 w-100"
                                           onclick="return confirm('Yakin ingin membatalkan booking ini?')">
                                            <i class="fas fa-times me-1"></i>Batalkan
                                        </a>

                                        @if($transaction->payment && $transaction->payment->payment_method == 'qris')
                                            <button type="button" class="btn btn-success btn-action w-100" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#uploadModal{{ $transaction->id }}">
                                                <i class="fas fa-upload me-1"></i>Upload Bukti
                                            </button>
                                        @endif
                                    @endif

                                    @if($transaction->status == 'done')
                                        <span class="text-success small">
                                            <i class="fas fa-check-circle me-1"></i>Selesai
                                        </span>
                                    @endif

                                    @if($transaction->status == 'rejected' || $transaction->status == 'failed')
                                        <span class="text-danger small">
                                            <i class="fas fa-times-circle me-1"></i>Dibatalkan
                                        </span>
                                    @endif
                                </td>
                            </tr>

                            <!-- Modal Upload Bukti QRIS -->
                            @if($transaction->status == 'pending' && $transaction->payment && $transaction->payment->payment_method == 'qris')
                            <div class="modal fade" id="uploadModal{{ $transaction->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content modal-content-custom">
                                        <div class="modal-header modal-header-custom">
                                            <h5 class="modal-title">
                                                <i class="fas fa-qrcode me-2"></i>Upload Bukti Pembayaran
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('customer.pay.transaction', $transaction->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="modal-body p-4">
                                                <div class="text-center mb-4">
                                                    <div class="bg-light p-3 rounded-3 d-inline-block">
                                                        <img src="{{ asset('storage/qris/qrcode.jpeg') }}" 
                                                             alt="QRIS" 
                                                             class="qr-preview"
                                                             onerror="this.src='https://via.placeholder.com/150x150/0d6efd/ffffff?text=QRIS'">
                                                    </div>
                                                    <h6 class="mt-3">Scan QRIS untuk Pembayaran</h6>
                                                    <p class="text-muted small">Gunakan aplikasi e-wallet atau mobile banking</p>
                                                    <div class="alert alert-warning small d-inline-block">
                                                        <strong>Total:</strong> 
                                                        Rp {{ number_format($transaction->total_price, 0, ',', '.') }}
                                                    </div>
                                                    <div class="mt-2">
                                                        <p class="small mb-0">Transfer ke:</p>
                                                        <strong>Sport Center</strong>
                                                        <br>
                                                        <span class="text-muted small">No. Rekening: 1234-5678-9012 (BCA)</span>
                                                    </div>
                                                </div>

                                                <hr>

                                                <div class="mb-3">
                                                    <label for="bukti" class="form-label fw-bold">
                                                        <i class="fas fa-image me-1"></i>Upload Screenshot Bukti Transfer
                                                    </label>
                                                    <input type="file" name="bukti" id="bukti" 
                                                           class="form-control" accept="image/*" required>
                                                    <small class="text-muted">Format: JPG, PNG (max 2MB)</small>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                    <i class="fas fa-times me-1"></i>Tutup
                                                </button>
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-upload me-1"></i>Upload Bukti
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endif
                        @empty
                            <tr>
                                <td colspan="9">
                                    <div class="empty-state text-center">
                                        <i class="fas fa-calendar-times mb-3"></i>
                                        <h5 class="text-muted">Belum ada booking</h5>
                                        <p class="text-muted small">Anda belum melakukan booking lapangan</p>
                                        <a href="{{ route('home') }}#fields" class="btn btn-primary mt-2">
                                            <i class="fas fa-search me-2"></i>Cari Lapangan
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
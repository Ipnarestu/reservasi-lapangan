<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Saya - Sport Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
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
            border-top: 5px solid #2e7d32;
        }

        .status-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.8rem;
            display: inline-block;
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
            background: rgba(46, 125, 50, 0.05);
        }

        .btn-action {
            border-radius: 50px;
            padding: 5px 15px;
            font-size: 0.8rem;
            transition: all 0.3s ease;
            width: 100%;
            margin-bottom: 4px;
        }

        .btn-cancel {
            background: #dc3545;
            border: none;
            color: white;
        }

        .btn-cancel:hover {
            background: #b71c1c;
            color: white;
        }

        .btn-upload {
            background: #2e7d32;
            border: none;
            color: white;
        }

        .btn-upload:hover {
            background: #1b5e20;
            color: white;
        }

        .empty-state {
            padding: 60px 20px;
        }

        .empty-state i {
            font-size: 4rem;
            color: #dee2e6;
        }

        /* Upload Form Style */
        .upload-form-container {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            margin-top: 15px;
            border: 2px solid #2e7d32;
        }

        .upload-form-container .form-control {
            border-radius: 10px;
            padding: 12px;
            border: 2px solid #c8e6c9;
        }

        .upload-form-container .form-control:focus {
            border-color: #2e7d32;
            box-shadow: 0 0 0 0.25rem rgba(46, 125, 50, 0.2);
        }

        .preview-image {
            max-width: 200px;
            max-height: 200px;
            border-radius: 10px;
            border: 3px solid #2e7d32;
            object-fit: cover;
        }

        @media (max-width: 768px) {
            .transactions-wrapper {
                padding: 15px;
                margin: 15px;
            }
            .table-responsive {
                font-size: 0.85rem;
            }
            .btn-action {
                font-size: 0.7rem;
                padding: 3px 10px;
            }
            .preview-image {
                max-width: 150px;
                max-height: 150px;
            }
        }
    </style>
</head>
<body>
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
                    @if(Auth::check() && Auth::user()->role == 'admin')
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
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
                <h2 class="mb-0">
                    <i class="fas fa-calendar-check text-success me-2"></i>Booking Saya
                </h2>
                <a href="{{ route('home') }}#fields" class="btn btn-success btn-sm">
                    <i class="fas fa-plus me-1"></i>Booking Baru
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>{{ session('success') }}</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>{{ session('error') }}</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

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
                            <th class="text-center" style="min-width: 120px;">Aksi</th>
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
                                            <span class="badge bg-info text-white">QRIS</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Cash</span>
                                        @endif
                                    @else
                                        <span class="badge bg-secondary">-</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $statusLabels = ['pending' => 'Menunggu', 'verified' => 'Diverifikasi', 'process' => 'Diproses', 'done' => 'Selesai', 'failed' => 'Gagal', 'rejected' => 'Ditolak'];
                                    @endphp
                                    <span class="status-badge status-{{ $transaction->status }}">
                                        {{ $statusLabels[$transaction->status] ?? ucfirst($transaction->status) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if($transaction->status == 'pending')
                                        <a href="{{ route('customer.cancel.transaction', $transaction->id) }}" 
                                           class="btn btn-danger btn-action btn-cancel mb-1 w-100">
                                            <i class="fas fa-times me-1"></i>Batalkan
                                        </a>

                                        <!-- Tombol Upload Bukti untuk QRIS -->
@if($transaction->payment && $transaction->payment->payment_method == 'qris')
    <a href="{{ route('customer.upload.form', $transaction->id) }}" 
       class="btn btn-success btn-action btn-upload w-100">
        <i class="fas fa-upload me-1"></i>Upload Bukti
    </a>
@endif
                                    @endif

                                    @if($transaction->status == 'done' || $transaction->status == 'success')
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
                        @empty
                            <tr>
                                <td colspan="9">
                                    <div class="empty-state text-center">
                                        <i class="fas fa-calendar-times mb-3"></i>
                                        <h5 class="text-muted">Belum ada booking</h5>
                                        <p class="text-muted small">Anda belum melakukan booking lapangan</p>
                                        <a href="{{ route('home') }}#fields" class="btn btn-success mt-2">
                                            <i class="fas fa-search me-2"></i>Cari Lapangan
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($transactions->count() > 0)
                <div class="mt-3 text-muted small">
                    <i class="fas fa-info-circle me-1"></i>
                    Total Booking: <strong>{{ $transactions->count() }}</strong>
                </div>
            @endif
        </div>
    </div>

    <footer class="bg-dark text-white py-4 mt-4">
        <div class="container text-center">
            <p class="text-muted small mb-0">
                &copy; {{ date('Y') }} Sport Center. All rights reserved.
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    confirmButtonColor: '#2e7d32',
                    confirmButtonText: 'OK'
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: '{{ session('error') }}',
                    confirmButtonColor: '#dc3545',
                    confirmButtonText: 'OK'
                });
            @endif
        });

        document.querySelectorAll('.btn-cancel').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const url = this.href;
                
                Swal.fire({
                    title: 'Yakin ingin membatalkan?',
                    text: 'Booking yang dibatalkan tidak dapat dikembalikan!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Batalkan!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = url;
                    }
                });
            });
        });
    </script>
</body>
</html>
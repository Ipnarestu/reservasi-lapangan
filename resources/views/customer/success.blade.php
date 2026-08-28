<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Berhasil - Sport Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- SweetAlert CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body {
            background: url('{{ asset("storage/backgrounds/background1.jpeg") }}') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .success-wrapper {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border-radius: 25px;
            padding: 50px;
            margin: 50px auto;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            max-width: 600px;
            text-align: center;
            border-top: 5px solid #2e7d32;
        }

        .success-icon {
            font-size: 5rem;
            color: #198754;
            animation: popIn 0.6s ease;
        }

        @keyframes popIn {
            0% { transform: scale(0); opacity: 0; }
            80% { transform: scale(1.2); }
            100% { transform: scale(1); opacity: 1; }
        }

        .booking-details {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            text-align: left;
            margin: 20px 0;
        }

        .booking-details .row {
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
        }

        .booking-details .row:last-child {
            border-bottom: none;
        }

        .btn-custom {
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        /* Alert styling */
        .alert {
            border-radius: 12px;
            border: none;
        }

        .alert-info {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            color: #0d47a1;
        }

        .alert-warning {
            background: linear-gradient(135deg, #fff3e0, #ffe0b2);
            color: #e65100;
        }

        .alert-success {
            background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
            color: #1b5e20;
        }

        .alert-danger {
            background: linear-gradient(135deg, #fce4ec, #f8bbd0);
            color: #b71c1c;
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
                        <a class="nav-link" href="{{ route('customer.transactions') }}">
                            <i class="fas fa-calendar-check me-1"></i> Booking Saya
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
        <div class="success-wrapper">
            <!-- ============================================ -->
            <!-- NOTIFIKASI ALERT -->
            <!-- ============================================ -->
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

            <!-- Icon Sukses -->
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            
            <h2 class="mt-3">Booking Berhasil! 🎉</h2>
            <p class="text-muted">Booking lapangan Anda telah berhasil diproses.</p>

            <!-- Detail Booking -->
            <div class="booking-details">
                <div class="row">
                    <div class="col-6 fw-bold">Lapangan</div>
                    <div class="col-6 text-end">{{ $transaction->field->field_name ?? '-' }}</div>
                </div>
                <div class="row">
                    <div class="col-6 fw-bold">Tipe Lapangan</div>
                    <div class="col-6 text-end">{{ $transaction->field->fieldType->field_type_name ?? '-' }}</div>
                </div>
                <div class="row">
                    <div class="col-6 fw-bold">Tanggal</div>
                    <div class="col-6 text-end">{{ \Carbon\Carbon::parse($transaction->booking_date)->format('d/m/Y') }}</div>
                </div>
                <div class="row">
                    <div class="col-6 fw-bold">Jam</div>
                    <div class="col-6 text-end">{{ $transaction->start_time }} - {{ $transaction->end_time }}</div>
                </div>
                <div class="row">
                    <div class="col-6 fw-bold">Durasi</div>
                    <div class="col-6 text-end">{{ $transaction->duration_hours }} jam</div>
                </div>
                <div class="row">
                    <div class="col-6 fw-bold">Total Bayar</div>
                    <div class="col-6 text-end fw-bold text-success">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</div>
                </div>
                <div class="row">
                    <div class="col-6 fw-bold">Metode Pembayaran</div>
                    <div class="col-6 text-end">
                        @if($transaction->payment && $transaction->payment->payment_method == 'qris')
                            <span class="badge bg-info text-white">QRIS</span>
                        @else
                            <span class="badge bg-warning text-dark">Cash</span>
                        @endif
                    </div>
                </div>
                <div class="row">
                    <div class="col-6 fw-bold">Status</div>
                    <div class="col-6 text-end">
                        <span class="badge bg-success">Berhasil</span>
                    </div>
                </div>
            </div>

            <!-- Pesan Tambahan -->
            @if($transaction->payment && $transaction->payment->payment_method == 'qris')
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Silakan upload bukti pembayaran Anda di halaman <strong>Booking Saya</strong>.
                </div>
            @else
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle me-2"></i>
                    Silakan melakukan pembayaran tunai saat check-in di tempat.
                </div>
            @endif

            <!-- Tombol Aksi -->
            <div class="d-flex gap-3 justify-content-center flex-wrap mt-3">
                <a href="{{ route('customer.transactions') }}" class="btn btn-primary btn-custom">
                    <i class="fas fa-list me-2"></i>Lihat Booking Saya
                </a>
                <a href="{{ route('home') }}#fields" class="btn btn-outline-primary btn-custom">
                    <i class="fas fa-search me-2"></i>Booking Lagi
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // =============================================
        // NOTIFIKASI SWEETALERT SAAT HALAMAN DIMUAT
        // =============================================
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: '🎉 Booking Berhasil!',
                    text: '{{ session('success') }}',
                    confirmButtonColor: '#2e7d32',
                    confirmButtonText: 'Lihat Booking Saya',
                    showCancelButton: true,
                    cancelButtonText: 'Booking Lagi',
                    cancelButtonColor: '#6c757d',
                    timer: 5000,
                    timerProgressBar: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "{{ route('customer.transactions') }}";
                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                        window.location.href = "{{ route('home') }}#fields";
                    }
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
    </script>
</body>
</html>
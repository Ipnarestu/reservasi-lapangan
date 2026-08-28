<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Lapangan - Sport Center</title>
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

        .detail-wrapper {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border-radius: 25px;
            padding: 40px;
            margin: 30px auto;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            max-width: 1000px;
            border-top: 5px solid #2e7d32;
        }

        .field-image {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 15px;
        }

        .field-info {
            padding: 20px 0;
        }

        .field-info h2 {
            font-weight: 700;
            color: #1a1a2e;
        }

        .field-info .price {
            font-size: 2rem;
            font-weight: 700;
            color: #2e7d32;
        }

        .field-info .price small {
            font-size: 1rem;
            font-weight: 400;
            color: #6c757d;
        }

        .booking-form {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            margin-top: 20px;
        }

        .booking-form label {
            font-weight: 600;
            color: #1a1a2e;
        }

        .booking-form .form-control,
        .booking-form .form-select {
            border-radius: 10px;
            padding: 12px 15px;
            border: 2px solid #c8e6c9;
            transition: all 0.3s ease;
        }

        .booking-form .form-control:focus,
        .booking-form .form-select:focus {
            border-color: #2e7d32;
            box-shadow: 0 0 0 0.25rem rgba(46, 125, 50, 0.2);
        }

        .btn-book {
            border-radius: 50px;
            padding: 14px 40px;
            font-weight: 600;
            font-size: 1.1rem;
            width: 100%;
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #2e7d32, #388e3c);
            border: none;
            color: white;
        }

        .btn-book:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(46, 125, 50, 0.35);
            background: linear-gradient(135deg, #1b5e20, #2e7d32);
        }

        .btn-book:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        .btn-back {
            border-radius: 50px;
            padding: 10px 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            transform: translateX(-5px);
        }

        .facilities-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 15px 0;
        }

        .facilities-list .badge {
            font-size: 0.9rem;
            padding: 8px 16px;
            border-radius: 20px;
        }

        .available-badge {
            font-size: 1.1rem;
            padding: 8px 20px;
            border-radius: 30px;
        }

        .payment-method-card {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 15px 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 10px;
        }

        .payment-method-card:hover {
            border-color: #2e7d32;
            background: #e8f5e9;
        }

        .payment-method-card.active {
            border-color: #2e7d32;
            background: #e8f5e9;
        }

        .payment-method-card input[type="radio"] {
            margin-right: 10px;
            transform: scale(1.2);
            accent-color: #2e7d32;
        }

        .qr-code-container {
            text-align: center;
            padding: 20px;
            background: white;
            border-radius: 15px;
            margin-top: 15px;
            border: 2px dashed #2e7d32;
        }

        .qr-code-container img {
            max-width: 200px;
            height: auto;
        }

        /* Alert Styling */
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

        .alert-info {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            color: #0d47a1;
        }

        .alert-warning {
            background: linear-gradient(135deg, #fff3e0, #ffe0b2);
            color: #e65100;
        }

        /* NOTIFIKASI LAPANGAN PENUH - TANPA ALERT */
        .field-full-notification {
            background: linear-gradient(135deg, #fff3cd, #ffeaa7);
            border: 2px solid #ffc107;
            border-radius: 15px;
            padding: 25px 30px;
            text-align: center;
            margin: 20px 0;
        }

        .field-full-notification i {
            font-size: 3rem;
            color: #ffc107;
            display: block;
            margin-bottom: 10px;
        }

        .field-full-notification h5 {
            color: #856404;
            font-weight: 700;
        }

        .field-full-notification p {
            color: #856404;
            margin-bottom: 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .detail-wrapper {
                padding: 20px;
                margin: 15px;
            }
            .field-image {
                height: 200px;
            }
            .field-info .price {
                font-size: 1.5rem;
            }
            .field-full-notification {
                padding: 15px 20px;
            }
            .field-full-notification i {
                font-size: 2rem;
            }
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
                        <a class="nav-link" href="{{ route('home') }}#fields">Lapangan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#facilities">Fasilitas</a>
                    </li>
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Register</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('customer.transactions') }}">
                                <i class="fas fa-calendar-check"></i> Booking Saya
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
                                Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="detail-wrapper">
            <!-- Tombol Kembali -->
            <a href="{{ route('home') }}#fields" class="btn btn-outline-secondary btn-back mb-3">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Lapangan
            </a>

            <!-- ============================================ -->
            <!-- NOTIFIKASI ALERT (SUCCESS / ERROR) -->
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

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Terjadi kesalahan:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- ============================================ -->
            <!-- CEK KETERSEDIAAN LAPANGAN -->
            <!-- ============================================ -->
            @php
                $availableFields = $fieldType->fields->where('status', 'a');
                $availableCount = $availableFields->count();
            @endphp

            <div class="row">
                <!-- Kolom Kiri: Gambar & Info -->
                <div class="col-lg-6">
                    <img src="{{ asset('storage/field_types/' . $fieldType->foto) }}" 
                         class="field-image" 
                         alt="{{ $fieldType->field_type_name }}"
                         onerror="this.src='https://via.placeholder.com/800x400/2e7d32/ffffff?text={{ urlencode($fieldType->field_type_name) }}'">
                    
                    <div class="field-info">
                        <h2>{{ $fieldType->field_type_name }}</h2>
                        <div class="facilities-list">
                            @php
                                $facilities = explode(', ', $fieldType->facilities);
                            @endphp
                            @foreach($facilities as $facility)
                                <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>{{ $facility }}</span>
                            @endforeach
                        </div>
                        <p class="text-muted">{{ $fieldType->information }}</p>
                        <div class="d-flex align-items-center gap-3 flex-wrap">
                            <span class="price">Rp {{ number_format($fieldType->price, 0, ',', '.') }} <small>/ jam</small></span>
                            <span class="badge bg-success available-badge">
                                <i class="fas fa-check-circle me-1"></i>
                                {{ $availableCount }} lapangan tersedia
                            </span>
                        </div>
                        <p class="mt-2">
                            <i class="fas fa-ruler-combined me-1 text-success"></i>
                            <strong>Ukuran:</strong> {{ $fieldType->field_size ?? 'Ukuran standar' }}
                        </p>
                    </div>
                </div>

                <!-- Kolom Kanan: Form Booking -->
                <div class="col-lg-6">
                    <div class="booking-form">
                        <h4 class="mb-3"><i class="fas fa-calendar-plus me-2 text-success"></i>Booking Lapangan</h4>
                        <hr>

                        @if($availableCount > 0)
                            <!-- ============================================ -->
                            <!-- FORM BOOKING - TAMPILKAN JIKA LAPANGAN TERSEDIA -->
                            <!-- ============================================ -->
                            <form action="{{ route('customer.book.now') }}" method="POST" id="bookingForm">
                                @csrf
                                <input type="hidden" name="field_type_id" value="{{ $fieldType->id }}">

                                <div class="mb-3">
                                    <label for="booking_date" class="form-label">
                                        <i class="fas fa-calendar-day me-1"></i>Tanggal Booking
                                    </label>
                                    <input type="date" name="booking_date" id="booking_date" 
                                           class="form-control @error('booking_date') is-invalid @enderror"
                                           min="{{ date('Y-m-d') }}" required>
                                    @error('booking_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="start_time" class="form-label">
                                        <i class="fas fa-clock me-1"></i>Jam Mulai
                                    </label>
                                    <input type="time" name="start_time" id="start_time" 
                                           class="form-control @error('start_time') is-invalid @enderror"
                                           min="08:00" max="22:00" required>
                                    <small class="text-muted">Jam operasional: 08:00 - 22:00</small>
                                    @error('start_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="duration_hours" class="form-label">
                                        <i class="fas fa-hourglass-half me-1"></i>Durasi (Jam)
                                    </label>
                                    <select name="duration_hours" id="duration_hours" 
                                            class="form-select @error('duration_hours') is-invalid @enderror" required>
                                        <option value="">Pilih Durasi</option>
                                        <option value="1">1 Jam - Rp {{ number_format($fieldType->price, 0, ',', '.') }}</option>
                                        <option value="2">2 Jam - Rp {{ number_format($fieldType->price * 2, 0, ',', '.') }}</option>
                                        <option value="3">3 Jam - Rp {{ number_format($fieldType->price * 3, 0, ',', '.') }}</option>
                                        <option value="4">4 Jam - Rp {{ number_format($fieldType->price * 4, 0, ',', '.') }}</option>
                                    </select>
                                    @error('duration_hours')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="field_select" class="form-label">
                                        <i class="fas fa-futbol me-1"></i>Pilih Lapangan
                                    </label>
                                    <select name="field_id" id="field_select" 
                                            class="form-select @error('field_id') is-invalid @enderror" required>
                                        <option value="">Pilih Lapangan</option>
                                        @foreach($availableFields as $field)
                                            <option value="{{ $field->id }}">{{ $field->field_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('field_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Metode Pembayaran -->
                                <div class="mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-credit-card me-1"></i>Metode Pembayaran
                                    </label>
                                    
                                    <div class="payment-method-card" onclick="selectPayment('qris')">
                                        <input type="radio" name="payment_method" id="payment_qris" value="qris" required>
                                        <label for="payment_qris" class="fw-bold">
                                            <i class="fas fa-qrcode text-success me-2"></i>QRIS
                                        </label>
                                        <span class="badge bg-info text-white ms-2">Instant</span>
                                        <p class="text-muted small mb-0 mt-1 ms-4">Scan QR Code menggunakan aplikasi e-wallet atau mobile banking</p>
                                    </div>

                                    <div class="payment-method-card" onclick="selectPayment('cash')">
                                        <input type="radio" name="payment_method" id="payment_cash" value="cash">
                                        <label for="payment_cash" class="fw-bold">
                                            <i class="fas fa-money-bill-wave text-success me-2"></i>Cash (Tunai)
                                        </label>
                                        <span class="badge bg-warning text-dark ms-2">Manual</span>
                                        <p class="text-muted small mb-0 mt-1 ms-4">Bayar langsung di tempat saat check-in</p>
                                    </div>
                                    @error('payment_method')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- QR Code Container (muncul jika pilih QRIS) -->
                                <div id="qr_container" style="display: none;">
                                    <div class="qr-code-container">
                                        <h6 class="mb-2"><i class="fas fa-qrcode text-success me-2"></i>Scan QRIS untuk Pembayaran</h6>
                                        <img src="{{ asset('storage/qris/qrcode.jpeg') }}" alt="QRIS Code" 
                                             style="max-width: 200px; height: auto;"
                                             onerror="this.src='https://via.placeholder.com/200x200/2e7d32/ffffff?text=QRIS'">
                                        <p class="text-muted small mt-2">Gunakan aplikasi e-wallet atau mobile banking untuk scan</p>
                                        <div class="alert alert-warning small">
                                            <i class="fas fa-info-circle me-1"></i>
                                            <strong>Total:</strong> <span id="qr_total">Rp 0</span>
                                            <br>
                                            Transfer ke: <strong>Sport Center</strong>
                                            <br>
                                            No. Rekening: <strong>1234-5678-9012</strong> (BCA)
                                        </div>
                                    </div>
                                </div>

                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Total yang harus dibayar:</strong> 
                                    <span id="total_price_display">Rp 0</span>
                                </div>

                                <button type="submit" class="btn btn-book" id="btnBooking">
                                    <span id="btnText"><i class="fas fa-check-circle me-2"></i>Booking Sekarang</span>
                                    <span id="btnSpinner" style="display: none;">
                                        <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                                        Memproses...
                                    </span>
                                </button>
                            </form>
                        @else
                            <!-- ============================================ -->
                            <!-- NOTIFIKASI LAPANGAN PENUH - TANPA ALERT -->
                            <!-- ============================================ -->
                            <div class="field-full-notification">
                                <i class="fas fa-futbol"></i>
                                <h5>❌ Maaf, lapangan sedang penuh!</h5>
                                <p>
                                    Semua lapangan untuk tipe ini sedang dibooking.
                                    <br>
                                    Silakan coba lagi nanti atau pilih tanggal/jam lain.
                                </p>
                            </div>

                            <!-- Tombol Kembali ke Halaman Utama -->
                            <div class="text-center mt-3">
                                <a href="{{ route('home') }}#fields" class="btn btn-outline-success">
                                    <i class="fas fa-arrow-left me-1"></i>Kembali ke Pilih Lapangan
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-4">
        <div class="container text-center">
            <p class="text-muted small mb-0">
                &copy; {{ date('Y') }} Sport Center. All rights reserved.
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // =============================================
        // AUTO-CALCULATE TOTAL PRICE
        // =============================================
        const price = {{ $fieldType->price }};
        
        document.getElementById('duration_hours').addEventListener('change', function() {
            const hours = parseInt(this.value) || 0;
            const total = price * hours;
            document.getElementById('total_price_display').textContent = 
                'Rp ' + new Intl.NumberFormat('id-ID').format(total);
            document.getElementById('qr_total').textContent = 
                'Rp ' + new Intl.NumberFormat('id-ID').format(total);
        });

        // =============================================
        // PILIH METODE PEMBAYARAN
        // =============================================
        function selectPayment(method) {
            document.getElementById('payment_qris').checked = false;
            document.getElementById('payment_cash').checked = false;
            
            document.querySelectorAll('.payment-method-card').forEach(card => {
                card.classList.remove('active');
            });

            if (method === 'qris') {
                document.getElementById('payment_qris').checked = true;
                document.getElementById('payment_qris').closest('.payment-method-card').classList.add('active');
                document.getElementById('qr_container').style.display = 'block';
            } else if (method === 'cash') {
                document.getElementById('payment_cash').checked = true;
                document.getElementById('payment_cash').closest('.payment-method-card').classList.add('active');
                document.getElementById('qr_container').style.display = 'none';
            }
        }

        document.querySelectorAll('.payment-method-card').forEach(card => {
            card.addEventListener('click', function() {
                const radio = this.querySelector('input[type="radio"]');
                if (radio) {
                    radio.checked = true;
                    const event = new Event('change');
                    radio.dispatchEvent(event);
                }
            });
        });

        document.getElementById('payment_qris').addEventListener('change', function() {
            if (this.checked) {
                document.getElementById('qr_container').style.display = 'block';
                document.querySelectorAll('.payment-method-card').forEach(card => card.classList.remove('active'));
                this.closest('.payment-method-card').classList.add('active');
            }
        });

        document.getElementById('payment_cash').addEventListener('change', function() {
            if (this.checked) {
                document.getElementById('qr_container').style.display = 'none';
                document.querySelectorAll('.payment-method-card').forEach(card => card.classList.remove('active'));
                this.closest('.payment-method-card').classList.add('active');
            }
        });

        // =============================================
        // LOADING SPINNER SAAT SUBMIT
        // =============================================
        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('btnBooking');
            const text = document.getElementById('btnText');
            const spinner = document.getElementById('btnSpinner');
            
            btn.disabled = true;
            text.style.display = 'none';
            spinner.style.display = 'inline';
        });

        // =============================================
        // NOTIFIKASI SWEETALERT
        // =============================================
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

            @if($errors->any())
                let errorMessages = '';
                @foreach($errors->all() as $error)
                    errorMessages += '<li>{{ $error }}</li>';
                @endforeach
                Swal.fire({
                    icon: 'warning',
                    title: 'Perhatikan!',
                    html: '<ul style="text-align:left;">' + errorMessages + '</ul>',
                    confirmButtonColor: '#ffc107',
                    confirmButtonText: 'OK'
                });
            @endif
        });
    </script>
</body>
</html>
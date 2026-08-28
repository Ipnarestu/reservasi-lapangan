<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sport Center - Booking Lapangan</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* ========================================
           GLOBAL BACKGROUND
        ======================================== */
        body {
            background: url('{{ asset("storage/backgrounds/background1.jpeg") }}') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
        }

        /* ========================================
           HERO + FIELDS - SATU BACKGROUND
        ======================================== */
        .hero-fields-wrapper {
            background: url('{{ asset("storage/backgrounds/background2.jpeg") }}') no-repeat center center;
            background-size: cover;
            background-attachment: fixed;
            position: relative;
            border-radius: 0;
            overflow: hidden;
        }

        /* Overlay gelap pada seluruh section */
        .hero-fields-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.5) 0%, rgba(0, 0, 0, 0.3) 100%);
            z-index: 0;
        }

        .hero-fields-wrapper .container {
            position: relative;
            z-index: 1;
        }

        /* ========================================
           HERO SECTION
        ======================================== */
        .hero {
            padding: 100px 0 30px 0;
            text-align: center;
            color: white;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            text-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }

        .hero .lead {
            font-size: 1.25rem;
            opacity: 0.95;
            text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .hero .btn-light {
            border-radius: 50px;
            padding: 12px 35px;
            font-weight: 600;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        }

        .hero .btn-light:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.3);
        }

        .hero .btn-outline-light {
            border-radius: 50px;
            padding: 12px 35px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .hero .btn-outline-light:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(255,255,255,0.2);
        }

        /* ========================================
           SECTION LAPANGAN - TRANSPARAN
        ======================================== */
        #fields {
            background: rgba(255, 255, 255, 0.0);
            padding: 0px 0 60px 0;
            margin: 0;
            border-radius: 0;
            box-shadow: none;
            position: relative;
            z-index: 2;
        }

        /* Judul section menjadi putih */
        #fields .section-title {
            color: #ffffff;
        }

        #fields .section-title::after {
            background: linear-gradient(90deg, #ffffff, #ffd700);
        }

        /* Card tetap putih transparan */
        #fields .card {
            background: rgba(255, 255, 255, 0.70);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
        }

        #fields .card .card-title {
            color: #1a1a2e;
        }

        #fields .card .text-muted {
            color: #555 !important;
        }

        /* ========================================
           SECTION FASILITAS
        ======================================== */
        #facilities {
            background: url('{{ asset("storage/backgrounds/facilities-bg.jpg") }}') no-repeat center center;
            background-size: cover;
            background-attachment: fixed;
            position: relative;
            padding: 60px 0;
            margin: 30px 0 0 0;
            border-radius: 25px 25px 0 0;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        #facilities::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.55);
            border-radius: 25px 25px 0 0;
            z-index: 0;
        }

        #facilities .container {
            position: relative;
            z-index: 1;
        }

        #facilities .section-title {
            color: #ffffff;
        }

        #facilities .section-title::after {
            background: linear-gradient(90deg, #ffffff, #ffd700);
        }

        #facilities .card {
            background: rgba(255, 255, 255, 0.70);
            backdrop-filter: blur(10px);
        }

        /* ========================================
           CARD STYLING
        ======================================== */
        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            background: rgba(255, 255, 255, 0.70);
            backdrop-filter: blur(10px);
            height: 100%;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.15);
        }

        .card-img-top {
            transition: transform 0.5s ease;
        }

        .card:hover .card-img-top {
            transform: scale(1.05);
        }

        .card .btn-primary {
            border-radius: 50px;
            padding: 8px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .card .btn-primary:hover {
            transform: scale(1.02);
            box-shadow: 0 5px 20px rgba(13, 110, 253, 0.3);
        }

        /* ========================================
           SECTION TITLE
        ======================================== */
        .section-title {
            position: relative;
            display: inline-block;
            font-weight: 700;
            margin-bottom: 40px;
            font-size: 2.5rem;
            color: #1a1a2e;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 2px;
        }

        /* ========================================
           FOOTER
        ======================================== */
        footer {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%) !important;
            margin-top: 30px !important;
            border-radius: 30px 30px 0 0;
            padding: 50px 0 30px !important;
        }

        footer h5 {
            color: #fff;
            font-weight: 600;
        }

        footer .text-muted {
            color: rgba(255,255,255,0.7) !important;
        }

        /* ========================================
           BUTTON SOCIAL
        ======================================== */
        .btn-social {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            text-decoration: none;
            padding: 0;
            border-width: 2px;
        }

        .btn-social:hover {
            transform: translateY(-5px) scale(1.1);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            text-decoration: none;
        }

        .btn-social i {
            font-size: 18px;
            transition: all 0.3s ease;
        }

        .btn-social:hover i {
            transform: scale(1.2);
        }

        .btn-outline-primary:hover {
            background-color: #1877f2;
            border-color: #1877f2;
            color: white;
        }

        .btn-outline-danger:hover {
            background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
            border-color: #dc2743;
            color: white;
        }

        .btn-outline-success:hover {
            background-color: #25D366;
            border-color: #25D366;
            color: white;
        }

        .btn-outline-info:hover {
            background-color: #1DA1F2;
            border-color: #1DA1F2;
            color: white;
        }

        .btn-outline-light:hover {
            background-color: #000000;
            border-color: #000000;
            color: white;
        }

        /* ========================================
           ANIMASI CARD
        ======================================== */
        .card {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.6s ease forwards;
        }

        .card:nth-child(1) { animation-delay: 0.1s; }
        .card:nth-child(2) { animation-delay: 0.2s; }
        .card:nth-child(3) { animation-delay: 0.3s; }
        .card:nth-child(4) { animation-delay: 0.4s; }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ========================================
           BADGE STYLING
        ======================================== */
        .badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: 500;
        }

        .badge.bg-success {
            background: linear-gradient(135deg, #11998e, #38ef7d) !important;
        }

        .badge.bg-primary {
            background: linear-gradient(135deg, #667eea, #764ba2) !important;
        }

        /* ========================================
           RESPONSIVE
        ======================================== */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }
            
            .hero {
                padding: 60px 0 20px 0;
            }
            
            .btn-social {
                width: 40px;
                height: 40px;
            }
            
            .btn-social i {
                font-size: 16px;
            }
            
            .card {
                margin-bottom: 20px;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
            
            #fields {
                padding: 0px 0 40px 0;
            }

            #facilities {
                margin: 15px 0 0 0;
                padding: 30px 0;
                border-radius: 15px 15px 0 0;
            }

            footer {
                border-radius: 15px 15px 0 0;
                padding: 30px 0 20px !important;
            }
        }

        @media (max-width: 576px) {
            .hero h1 {
                font-size: 1.8rem;
            }
            
            .hero .lead {
                font-size: 1rem;
            }

            .hero .btn-light,
            .hero .btn-outline-light {
                padding: 10px 25px;
                font-size: 0.9rem;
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
                        <a class="nav-link" href="#fields">Lapangan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#facilities">Fasilitas</a>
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
                                <i class="fas fa-calendar-check me-1"></i> Booking Saya
                            </a>
                        </li>
                        @if(Auth::user()->role == 'admin')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.home') }}">
                                    <i class="fas fa-dashboard me-1"></i> Dashboard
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
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- ============================================ -->
    <!-- HERO + FIELDS - SATU BACKGROUND -->
    <!-- ============================================ -->
    <div class="hero-fields-wrapper">
        <div class="container">
            <!-- Hero Section -->
            <section class="hero text-white text-center">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <h1 class="display-3 fw-bold mb-4">Booking Lapangan Olahraga</h1>
                        <p class="lead mb-4">Booking lapangan futsal, badminton, basket, dan lainnya dengan mudah</p>
                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                            @guest
                                <a href="{{ route('register') }}" class="btn btn-light btn-lg">
                                    <i class="fas fa-user-plus me-2"></i>Mulai Booking
                                </a>
                                <a href="#fields" class="btn btn-outline-light btn-lg">
                                    <i class="fas fa-search me-2"></i>Lihat Lapangan
                                </a>
                            @else
                                <a href="#fields" class="btn btn-light btn-lg">
                                    <i class="fas fa-search me-2"></i>Lihat Lapangan
                                </a>
                                <a href="#facilities" class="btn btn-outline-light btn-lg">
                                    <i class="fas fa-info-circle me-2"></i>Fasilitas
                                </a>
                            @endguest
                        </div>
                    </div>
                </div>
            </section>

            <!-- Field Types -->
            <section id="fields" class="py-5">
                <h2 class="text-center section-title">Pilih Lapangan</h2>
                <div class="row">
                    @forelse($fieldTypes as $fieldType)
                        <div class="col-md-3 mb-4">
                            <div class="card h-100 shadow-sm">
                                <img src="{{ asset('storage/field_types/' . $fieldType->foto) }}" 
                                     class="card-img-top" 
                                     alt="{{ $fieldType->field_type_name }}"
                                     style="height: 200px; width: 100%; object-fit: cover;"
                                     onerror="this.src='https://via.placeholder.com/500x300/0d6efd/ffffff?text={{ urlencode($fieldType->field_type_name) }}'">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $fieldType->field_type_name }}</h5>
                                    <p class="card-text">
                                        <i class="fas fa-ruler-combined me-1"></i> {{ $fieldType->field_size ?? 'Ukuran standar' }}
                                    </p>
                                    <p class="card-text">
                                        <span class="badge bg-success">Rp {{ number_format($fieldType->price, 0, ',', '.') }}/jam</span>
                                    </p>
                                    <p class="card-text small">
                                        <i class="fas fa-check-circle text-success"></i> 
                                        {{ $fieldType->fields->where('status', 'a')->count() }} lapangan tersedia
                                    </p>
                                    <a href="{{ route('detail.field', $fieldType->id) }}" 
                                       class="btn btn-primary btn-sm w-100">
                                        <i class="fas fa-calendar-plus me-1"></i> Booking
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center">
                            <p class="text-white">Belum ada lapangan tersedia</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>

    <!-- Facilities -->
    <section id="facilities" class="py-5">
        <div class="container">
            <h2 class="text-center section-title">Fasilitas Kami</h2>
            <div class="row">
                @forelse($venueFacilities as $facility)
                    <div class="col-md-3 mb-4">
                        <div class="card h-100 shadow-sm">
                            @if($facility->image && file_exists(public_path('storage/venue_facilities/' . $facility->image)))
                                <img src="{{ asset('storage/venue_facilities/' . $facility->image) }}" 
                                     class="card-img-top" 
                                     alt="{{ $facility->facility_name }}"
                                     style="height: 200px; width: 100%; object-fit: cover;"
                                     onerror="this.src='https://via.placeholder.com/500x300/28a745/ffffff?text={{ urlencode($facility->facility_name) }}'">
                            @else
                                <div class="card-img-top d-flex align-items-center justify-content-center" 
                                     style="height: 200px; background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);">
                                    <i class="fas {{ $facility->icon ?? 'fa-building' }} fa-4x text-dark"></i>
                                </div>
                            @endif
                            <div class="card-body text-center">
                                <h5 class="card-title">
                                    <i class="fas {{ $facility->icon ?? 'fa-check-circle' }} text-primary me-2"></i>
                                    {{ $facility->facility_name }}
                                </h5>
                                <p class="card-text text-muted small">{{ $facility->detail }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">Belum ada fasilitas</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-white py-5">
        <div class="container">
            <div class="row">
                <!-- About / Company Info -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="text-uppercase mb-3 fw-bold">Sport Center</h5>
                    <p class="text-muted small">
                        Tempat booking lapangan olahraga terbaik di kota Anda. 
                        Nikmati pengalaman bermain yang nyaman dengan fasilitas lengkap 
                        dan harga yang terjangkau.
                    </p>
                    <div class="mt-3">
                        <span class="badge bg-primary">⭐ 4.8/5</span>
                        <span class="badge bg-success ms-2">500+ Booking</span>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="text-uppercase mb-3 fw-bold">Kontak Kami</h5>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fas fa-map-marker-alt text-primary me-2" style="width: 20px;"></i>
                            <span class="text-muted">Jl. Olahraga No. 123, Kota Sport</span>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-phone text-primary me-2" style="width: 20px;"></i>
                            <span class="text-muted">+62 812 3456 7890</span>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-envelope text-primary me-2" style="width: 20px;"></i>
                            <span class="text-muted">info@sportcenter.com</span>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-clock text-primary me-2" style="width: 20px;"></i>
                            <span class="text-muted">Buka: 08:00 - 22:00 WIB</span>
                        </li>
                    </ul>
                </div>

                <!-- Social Media -->
                <div class="col-lg-4 col-md-12 mb-4">
                    <h5 class="text-uppercase mb-3 fw-bold">Ikuti Kami</h5>
                    <p class="text-muted small">Dapatkan informasi terbaru dan promo menarik</p>
                    <div class="d-flex gap-2 flex-wrap mb-3">
                        <a href="#" class="btn btn-outline-primary btn-social" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="btn btn-outline-danger btn-social" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="btn btn-outline-danger btn-social" title="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="#" class="btn btn-outline-success btn-social" title="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="#" class="btn btn-outline-info btn-social" title="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="btn btn-outline-light btn-social" title="TikTok">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    </div>
                    <div class="mt-2">
                        <p class="text-muted small mb-1">
                            <i class="fas fa-envelope me-1"></i> info@sportcenter.com
                        </p>
                        <p class="text-muted small">
                            <i class="fas fa-phone me-1"></i> +62 812 3456 7890
                        </p>
                    </div>
                </div>
            </div>

            <hr class="border-secondary">

            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="text-muted small mb-0">
                        &copy; {{ date('Y') }} Sport Center. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="text-muted small mb-0">
                        Made with <i class="fas fa-heart text-danger"></i> by Sport Center Team
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
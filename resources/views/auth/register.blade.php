<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Sport Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
 <style>
    /* ========================================
       BACKGROUND
    ======================================== */
    body {
        background: url('{{ asset("storage/backgrounds/background1.jpeg") }}') no-repeat center center fixed;
        background-size: cover;
        min-height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        margin: 0;
        padding: 20px;
    }

    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.35);
        z-index: 0;
    }

    /* ========================================
       FORM REGISTER - WARNA HIJAU SOFT
    ======================================== */
    .register-wrapper {
        position: relative;
        z-index: 1;
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(10px);
        border-radius: 25px;
        padding: 40px;
        max-width: 450px;
        width: 100%;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        border-top: 5px solid #2e7d32;
    }

    .register-wrapper h2 {
        font-weight: 700;
        color: #1a1a2e;
        text-align: center;
        margin-bottom: 5px;
    }

    .register-wrapper .subtitle {
        text-align: center;
        color: #6c757d;
        font-size: 0.9rem;
        margin-bottom: 25px;
    }

    .register-wrapper .form-control {
        border-radius: 10px;
        padding: 12px 15px;
        border: 2px solid #c8e6c9;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.9);
    }

    .register-wrapper .form-control:focus {
        border-color: #2e7d32;
        box-shadow: 0 0 0 0.25rem rgba(46, 125, 50, 0.2);
    }

    .register-wrapper .form-label {
        font-weight: 600;
        color: #1a1a2e;
        font-size: 0.9rem;
    }

    .register-wrapper .btn-register {
        border-radius: 50px;
        padding: 12px;
        font-weight: 600;
        font-size: 1rem;
        width: 100%;
        transition: all 0.3s ease;
        background: linear-gradient(135deg, #2e7d32, #388e3c);
        border: none;
        color: white;
    }

    .register-wrapper .btn-register:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(46, 125, 50, 0.35);
        background: linear-gradient(135deg, #1b5e20, #2e7d32);
    }

    .register-wrapper .login-link {
        text-align: center;
        margin-top: 15px;
    }

    .register-wrapper .login-link a {
        color: #2e7d32;
        text-decoration: none;
        font-weight: 600;
    }

    .register-wrapper .login-link a:hover {
        text-decoration: underline;
        color: #1b5e20;
    }

    .register-wrapper .terms {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 15px 0;
    }

    .register-wrapper .terms input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: #2e7d32;
    }

    .register-wrapper .terms label {
        font-size: 0.9rem;
        color: #495057;
    }

    .register-wrapper .alert {
        border-radius: 10px;
    }

    .register-wrapper .input-icon {
        position: relative;
    }

    .register-wrapper .input-icon i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #2e7d32;
    }

    .register-wrapper .input-icon .form-control {
        padding-left: 45px;
    }

    .register-wrapper .brand-icon {
        text-align: center;
        font-size: 2.5rem;
        color: #2e7d32;
        margin-bottom: 10px;
    }
</style>
</head>
<body>
    <div class="register-wrapper">
        <!-- Brand Icon -->
        <div class="brand-icon">
            <i class="fas fa-futbol"></i>
        </div>

        <!-- Title -->
        <h2>Sport Center</h2>
        <p class="subtitle">Daftar akun baru untuk mulai booking lapangan</p>

        <!-- Form Register -->
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="mb-3">
                <label for="name" class="form-label">
                    <i class="fas fa-user me-1"></i>Nama Lengkap
                </label>
                <div class="input-icon">
                    <i class="fas fa-user"></i>
                    <input id="name" type="text" 
                           class="form-control @error('name') is-invalid @enderror" 
                           name="name" value="{{ old('name') }}" 
                           placeholder="Masukkan nama lengkap" required>
                </div>
                @error('name')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope me-1"></i>Email
                </label>
                <div class="input-icon">
                    <i class="fas fa-envelope"></i>
                    <input id="email" type="email" 
                           class="form-control @error('email') is-invalid @enderror" 
                           name="email" value="{{ old('email') }}" 
                           placeholder="Masukkan email aktif" required>
                </div>
                @error('email')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Phone -->
            <div class="mb-3">
                <label for="phone" class="form-label">
                    <i class="fas fa-phone me-1"></i>Nomor Telepon
                </label>
                <div class="input-icon">
                    <i class="fas fa-phone"></i>
                    <input id="phone" type="text" 
                           class="form-control @error('phone') is-invalid @enderror" 
                           name="phone" value="{{ old('phone') }}" 
                           placeholder="Masukkan nomor telepon" required>
                </div>
                @error('phone')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">
                    <i class="fas fa-lock me-1"></i>Password
                </label>
                <div class="input-icon">
                    <i class="fas fa-lock"></i>
                    <input id="password" type="password" 
                           class="form-control @error('password') is-invalid @enderror" 
                           name="password" placeholder="Minimal 8 karakter" required>
                </div>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="mb-3">
                <label for="password-confirm" class="form-label">
                    <i class="fas fa-check-circle me-1"></i>Konfirmasi Password
                </label>
                <div class="input-icon">
                    <i class="fas fa-check-circle"></i>
                    <input id="password-confirm" type="password" 
                           class="form-control" 
                           name="password_confirmation" 
                           placeholder="Ulangi password" required>
                </div>
            </div>

            <!-- Terms -->
            <div class="terms">
                <input type="checkbox" id="terms" name="terms" required>
                <label for="terms">
                    Saya setuju dengan <a href="#" class="text-primary">Syarat & Ketentuan</a> yang berlaku
                </label>
            </div>

            <!-- Submit -->
            <button type="submit" class="btn btn-primary btn-register">
                <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
            </button>
        </form>

        <!-- Login Link -->
        <div class="login-link">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
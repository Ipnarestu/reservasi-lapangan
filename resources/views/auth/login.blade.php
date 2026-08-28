<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sport Center</title>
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
       FORM LOGIN - WARNA HIJAU SOFT
    ======================================== */
    .login-wrapper {
        position: relative;
        z-index: 1;
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(10px);
        border-radius: 25px;
        padding: 40px;
        max-width: 420px;
        width: 100%;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        border-top: 5px solid #2e7d32; /* Hijau tua soft */
    }

    .login-wrapper h2 {
        font-weight: 700;
        color: #1a1a2e;
        text-align: center;
        margin-bottom: 5px;
    }

    .login-wrapper .subtitle {
        text-align: center;
        color: #6c757d;
        font-size: 0.9rem;
        margin-bottom: 25px;
    }

    .login-wrapper .form-control {
        border-radius: 10px;
        padding: 12px 15px;
        border: 2px solid #c8e6c9; /* Hijau soft border */
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.9);
    }

    .login-wrapper .form-control:focus {
        border-color: #2e7d32;
        box-shadow: 0 0 0 0.25rem rgba(46, 125, 50, 0.2);
    }

    .login-wrapper .form-label {
        font-weight: 600;
        color: #1a1a2e;
        font-size: 0.9rem;
    }

    .login-wrapper .btn-login {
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

    .login-wrapper .btn-login:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(46, 125, 50, 0.35);
        background: linear-gradient(135deg, #1b5e20, #2e7d32);
    }

    .login-wrapper .register-link {
        text-align: center;
        margin-top: 15px;
    }

    .login-wrapper .register-link a {
        color: #2e7d32;
        text-decoration: none;
        font-weight: 600;
    }

    .login-wrapper .register-link a:hover {
        text-decoration: underline;
        color: #1b5e20;
    }

    .login-wrapper .input-icon {
        position: relative;
    }

    .login-wrapper .input-icon i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #2e7d32;
    }

    .login-wrapper .input-icon .form-control {
        padding-left: 45px;
    }

    .login-wrapper .brand-icon {
        text-align: center;
        font-size: 2.5rem;
        color: #2e7d32;
        margin-bottom: 10px;
    }

    .login-wrapper .remember-forgot {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 15px 0;
    }

    .login-wrapper .remember-forgot .form-check {
        margin: 0;
    }

    .login-wrapper .remember-forgot .form-check-input {
        width: 18px;
        height: 18px;
        accent-color: #2e7d32;
        cursor: pointer;
    }

    .login-wrapper .remember-forgot .form-check-label {
        font-size: 0.9rem;
        color: #495057;
        cursor: pointer;
    }

    .login-wrapper .remember-forgot a {
        color: #2e7d32;
        text-decoration: none;
        font-size: 0.9rem;
    }

    .login-wrapper .remember-forgot a:hover {
        text-decoration: underline;
        color: #1b5e20;
    }

    .login-wrapper .alert {
        border-radius: 10px;
    }
</style>
</head>
<body>
    <div class="login-wrapper">
        <!-- Brand Icon -->
        <div class="brand-icon">
            <i class="fas fa-futbol"></i>
        </div>

        <!-- Title -->
        <h2>Sport Center</h2>
        <p class="subtitle">Masuk untuk mulai booking lapangan</p>

        <!-- Form Login -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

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
                           placeholder="Masukkan email" required autofocus>
                </div>
                @error('email')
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
                           name="password" placeholder="Masukkan password" required>
                </div>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="remember-forgot">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" 
                           {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">
                        Ingat saya
                    </label>
                </div>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">
                        Lupa password?
                    </a>
                @endif
            </div>

            <!-- Submit -->
            <button type="submit" class="btn btn-primary btn-login">
                <i class="fas fa-sign-in-alt me-2"></i>Masuk
            </button>
        </form>

        <!-- Register Link -->
        <div class="register-link">
            Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
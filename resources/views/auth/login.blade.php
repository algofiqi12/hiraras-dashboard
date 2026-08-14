<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Hirara's Coffee POS</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Custom Neo-Espresso Theme -->
    <link rel="stylesheet" href="{{ asset('css/neo-espresso.css') }}">
    <style>
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .login-box {
            width: 100%;
            max-width: 440px;
            padding: 2.5rem;
            border-radius: 24px;
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <div class="glass-card login-box position-relative">
            <!-- Brand Icon -->
            <div class="text-center mb-4">
                <div class="bg-warning bg-gradient text-dark rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-lg" style="width: 64px; height: 64px;">
                    <i class="fa-solid fa-mug-hot fa-2x"></i>
                </div>
                <h3 class="fw-bold text-amber-glow m-0">Hirara's Coffee</h3>
                <p class="text-dim fs-6 mt-1">Sistem Kasir & Manajemen Coffee Shop</p>
            </div>

            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div class="mb-3">
                    <label for="email" class="form-label text-main fw-semibold">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-glass text-amber-glow"><i class="fa-solid fa-envelope"></i></span>
                        <input type="email" id="email" name="email" class="form-control form-control-glass @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus placeholder="algofiqi12@gmail.com">
                    </div>
                    @error('email')
                        <div class="text-danger fs-7 mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label for="password" class="form-label text-main fw-semibold">Kata Sandi (Password)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-glass text-amber-glow"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" id="password" name="password" class="form-control form-control-glass @error('password') is-invalid @enderror" required placeholder="••••••••">
                    </div>
                    @error('password')
                        <div class="text-danger fs-7 mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input bg-dark border-secondary" id="remember_me" name="remember">
                        <label class="form-check-label text-muted fs-7" for="remember_me">Ingat saya</label>
                    </div>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-amber-glow text-decoration-none fs-7 fw-semibold">Lupa password?</a>
                    @endif
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-amber w-100 py-2.5 fs-6 fw-bold">
                    <i class="fa-solid fa-right-to-bracket me-2"></i> Masuk Ke POS
                </button>
            </form>

            <div class="mt-4 pt-3 border-top border-secondary border-opacity-25 text-center">
                <small class="text-dim fs-7">Hirara's Coffee POS &copy; 2026</small>
            </div>
        </div>
    </div>

</body>
</html>

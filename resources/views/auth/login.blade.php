<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Materlearn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #fff5f7 0%, #fce4ec 50%, #e3f2fd 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            border: 1px solid #f8bbd0;
            border-radius: 20px;
            box-shadow: 0 12px 32px rgba(216, 27, 96, 0.08);
            background: #ffffff;
        }
        .brand-title {
            color: #d81b60;
            font-weight: 800;
        }
        .btn-pink {
            background-color: #ec407a;
            border-color: #ec407a;
            color: #ffffff;
            border-radius: 12px;
        }
        .btn-pink:hover {
            background-color: #d81b60;
            border-color: #d81b60;
            color: #ffffff;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card login-card p-4">
                <div class="text-center mb-4">
                    <h4 class="brand-title mb-1"><i class="bi bi-journal-bookmark-fill me-1"></i> Materlearn</h4>
                    <p class="text-muted small mb-0">Repositori Materi Pembelajaran Digital</p>
                </div>

                @if (session('success'))
                    <div class="alert alert-success py-2 small rounded-3">{{ session('success') }}</div>
                @endif

                <form action="{{ route('login.process') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Username</label>
                        <input type="text" name="username" value="{{ old('username') }}" placeholder="Masukkan username" autocomplete="off" class="form-control rounded-3 @error('username') is-invalid @enderror" required autofocus>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Password</label>
                        <input type="password" name="password" placeholder="Masukkan password" autocomplete="new-password" class="form-control rounded-3" required>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small" for="remember">Ingat sesi saya</label>
                    </div>

                    <button type="submit" class="btn btn-pink w-100 py-2 fw-semibold">Login</button>
                </form>

                <div class="text-center mt-3 small">
                    Belum memiliki akun? <a href="{{ route('register') }}" class="text-decoration-none fw-semibold" style="color: #d81b60;">Daftar di sini</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
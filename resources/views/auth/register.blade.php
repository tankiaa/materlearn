<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Materlearn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #fff5f7 0%, #fce4ec 50%, #e3f2fd 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .auth-card {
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
        <div class="col-md-6 col-lg-5">
            <div class="card auth-card p-4">
                <div class="text-center mb-3">
                    <h4 class="brand-title mb-1"><i class="bi bi-journal-bookmark-fill me-1"></i> Register Materlearn</h4>
                    <p class="text-muted small mb-0">Buat Akun Pengguna Baru</p>
                </div>

                @if (session('success'))
                    <div class="alert alert-success py-2 small rounded-3">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger py-2 small rounded-3">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register.process') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control rounded-3" placeholder="Contoh: Tania Saskia, S.Pd." required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Username</label>
                        <input type="text" name="username" value="{{ old('username') }}" class="form-control rounded-3" placeholder="Contoh: taniasaskia" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control rounded-3" placeholder="nama@email.com" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control rounded-3" placeholder="Minimal 8 karakter" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control rounded-3" placeholder="Ulangi password" required>
                    </div>

                    <button type="submit" class="btn btn-pink w-100 py-2 fw-semibold">Daftar</button>
                </form>

                <div class="text-center mt-3 small">
                    Sudah memiliki akun? <a href="{{ route('login') }}" class="text-decoration-none fw-semibold" style="color: #d81b60;">Login di sini</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
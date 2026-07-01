<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - AdVanta</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, #8fb6ff, transparent 34%),
                radial-gradient(circle at bottom right, #b18cff, transparent 30%),
                linear-gradient(135deg, #153bd8, #315df6 48%, #7b2ff7);
            overflow-x: hidden;
        }

        .login-shell {
            min-height: 100vh;
        }

        .login-card {
            width: 440px;
            border: 0;
            border-radius: 28px;
            overflow: hidden;
        }

        .brand-orb {
            width: 70px;
            height: 70px;
            border-radius: 24px;
            display: grid;
            place-items: center;
            background: linear-gradient(145deg, #153bd8, #7b2ff7);
            color: white;
            font-weight: 800;
            margin: 0 auto 14px;
            box-shadow: 0 14px 34px rgba(49,93,246,.28);
        }

        .info-panel {
            color: white;
        }

        .info-pill {
            display: inline-flex;
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.22);
            backdrop-filter: blur(12px);
        }

        .form-control, .btn, .input-group-text {
            border-radius: 16px;
        }
    </style>
</head>
<body>

<div class="container login-shell d-flex align-items-center justify-content-center py-5">
    <div class="row align-items-center justify-content-center g-5 w-100">
        <div class="col-lg-6 d-none d-lg-block info-panel">
            <div class="info-pill mb-3">🔐 Area Admin</div>
            <h1 class="display-5 fw-bold mb-3">Kelola Campaign Iklan dengan Aman</h1>
            <p class="lead mb-4">Halaman hanya dapat diakses dan dikelola oleh admin.</p>
            <div class="row g-3">
                <div class="col-sm-6"><div class="p-3 rounded-4 bg-white bg-opacity-10">✓ CRUD Lengkap</div></div>
                <div class="col-sm-6"><div class="p-3 rounded-4 bg-white bg-opacity-10">✓ Validasi Input</div></div>
                <div class="col-sm-6"><div class="p-3 rounded-4 bg-white bg-opacity-10">✓ Upload Gambar</div></div>
                <div class="col-sm-6"><div class="p-3 rounded-4 bg-white bg-opacity-10">✓ Export PDF</div></div>
            </div>
        </div>

        <div class="col-lg-5 d-flex justify-content-center">
            <div class="card login-card shadow-lg">
                <div class="card-body p-4 p-md-5">
                    <div class="brand-orb">AD</div>
                    <h3 class="text-center fw-bold mb-1">Login Admin</h3>
                    <p class="text-center text-muted mb-4">CRUD Data Campaign Iklan</p>

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('login.process') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Username</label>
                            <input type="text" name="username" class="form-control form-control-lg" value="{{ old('username') }}" placeholder="Masukkan username" autofocus>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <input type="password" id="passwordInput" name="password" class="form-control form-control-lg" placeholder="Masukkan password">
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">Lihat</button>
                            </div>
                        </div>

                        <button class="btn btn-primary btn-lg w-100">Login</button>
                    </form>

                    <div class="text-center mt-4">
                        <a href="{{ route('home') }}" class="text-decoration-none">Kembali ke halaman publik</a>
                    </div>

                        
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword() {
        const input = document.getElementById('passwordInput');
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Campaign Iklan')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <style>
        :root {
            --brand: #315df6;
            --brand-2: #7b2ff7;
            --ink: #111827;
            --muted: #6b7280;
            --paper: #f4f7fb;
        }

        body {
            background:
                radial-gradient(circle at 0 0, rgba(49, 93, 246, .10), transparent 32%),
                var(--paper);
            color: var(--ink);
        }

        .navbar {
            background: linear-gradient(135deg, #153bd8, #315df6 48%, #7b2ff7) !important;
        }

        .navbar-brand span {
            letter-spacing: .4px;
        }

        .dashboard-hero {
            background: linear-gradient(135deg, #153bd8, #315df6 48%, #7b2ff7);
            color: white;
            border-radius: 28px;
            position: relative;
            overflow: hidden;
        }

        .dashboard-hero::after {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            right: -90px;
            top: -120px;
            border-radius: 999px;
            background: rgba(255,255,255,.14);
        }

        .card, .btn, .form-control, .form-select, .alert {
            border-radius: 16px;
        }

        .stat-box {
            border: 0;
            box-shadow: 0 12px 32px rgba(17,24,39,.06);
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            color: var(--brand);
            background: #eef3ff;
            font-weight: 800;
        }

        .table img {
            object-fit: cover;
        }

        .table thead th {
            white-space: nowrap;
        }

        .action-btns {
            min-width: 130px;
        }

        .preview-box {
            min-height: 170px;
            border: 2px dashed #cbd5e1;
            background: #f8fafc;
            border-radius: 20px;
            display: grid;
            place-items: center;
            overflow: hidden;
        }

        .preview-box img {
            width: 100%;
            height: 100%;
            min-height: 170px;
            object-fit: cover;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="{{ route('admin.campaigns.index') }}">
            <span>Admin UAS Web</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarAdmin">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}" target="_blank">Halaman Publik</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('admin.campaigns.index') }}">Data Campaign</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-3">
                <span class="text-white small d-none d-md-inline">
                    Login sebagai: <strong>{{ session('admin_username') }}</strong>
                </span>

                <form action="{{ route('logout') }}" method="POST" class="mb-0">
                    @csrf
                    <button class="btn btn-light btn-sm px-3">Logout</button>
                </form>
            </div>
        </div>
    </div>
</nav>

<main class="container-fluid px-4 py-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function () {
        const table = $('#dataTable');
        if (table.length) {
            table.DataTable({
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    paginate: {
                        previous: 'Sebelumnya',
                        next: 'Berikutnya'
                    },
                    zeroRecords: 'Data tidak ditemukan',
                    emptyTable: 'Belum ada data campaign'
                }
            });
        }
    });

    function previewImage(input, targetId) {
        const target = document.getElementById(targetId);
        if (!target || !input.files || !input.files[0]) return;

        const reader = new FileReader();
        reader.onload = function(e) {
            target.innerHTML = `<img src="${e.target.result}" alt="Preview Gambar">`;
        };
        reader.readAsDataURL(input.files[0]);
    }
</script>

@stack('scripts')
</body>
</html>

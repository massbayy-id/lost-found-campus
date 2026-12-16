
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lost & Found Campus')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #17243a;
        }

        .navbar {
            background: white;
            padding: 17px 0;
            box-shadow: 0 2px 15px rgba(0,0,0,.04);
        }

        .brand {
            color: #153b70;
            font-size: 21px;
            font-weight: 800;
            text-decoration: none;
        }

        .nav-link {
            color: #536176;
            font-weight: 600;
        }

        .nav-link:hover {
            color: #2563eb;
        }

        .btn-main {
            background: #1d4ed8;
            color: white;
            border-radius: 9px;
            padding: 11px 20px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }

        .btn-main:hover {
            background: #1e40af;
            color: white;
        }

        .hero {
            background: linear-gradient(120deg, #102c53, #2459a2);
            color: white;
            padding: 85px 0;
        }

        .hero h1 {
            font-size: clamp(32px, 5vw, 48px);
            font-weight: 800;
            line-height: 1.2;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,.04);
            height: 100%;
        }

        .item-card {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #e9edf4;
            height: 100%;
            transition: .2s;
        }

        .item-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0,0,0,.08);
        }

        .item-image {
            height: 190px;
            width: 100%;
            object-fit: cover;
            background: #e9eef6;
        }

        footer {
            background: #102c53;
            color: #dce6f5;
            padding: 35px 0;
            margin-top: 70px;
        }

        .section-title {
            font-weight: 800;
            color: #17243a;
        }
    </style>

    @stack('styles')
</head>

<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a href="{{ route('home') }}" class="brand">
            LOST & FOUND
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('reports.index') }}">
                        Barang Ditemukan
                    </a>
                </li>
                <li class="nav-item">
                     <a class="nav-link" href="{{ route('reports.create', 'hilang') }}">
                        Lapor Kehilangan
                     </a>
                </li>

                <li class="nav-item">
                     <a class="nav-link" href="{{ route('reports.create', 'ditemukan') }}">
                      Lapor Penemuan
                     </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#panduan">Panduan</a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('petugas.login') }}" class="btn-main">Login Petugas</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main>
    {{-- Notifikasi berhasil --}}
    @if (session('success'))
        <div class="container mt-4">
            <div class="alert alert-success alert-dismissible fade show shadow-sm"
                 role="alert">
                <strong>Berhasil!</strong>
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close">
                </button>
            </div>
        </div>
    @endif

    {{-- Notifikasi error --}}
    @if (session('error'))
        <div class="container mt-4">
            <div class="alert alert-danger alert-dismissible fade show shadow-sm"
                 role="alert">
                <strong>Gagal!</strong>
                {{ session('error') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close">
                </button>
            </div>
        </div>
    @endif

    @yield('content')
</main>

<footer>
    <div class="container text-center">
        <h5 class="fw-bold">LOST & FOUND CAMPUS</h5>
        <p class="mb-1">Sistem Informasi Barang Hilang dan Ditemukan</p>
        <small>UIN Raden Fatah Palembang &copy; {{ date('Y') }}</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>

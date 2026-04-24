<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Matahari - @yield('title', 'Beranda')</title>

    {{-- Bootstrap 5 CSS dari CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* Warna tema toko matahari */
        :root {
            --warna-utama: #f59e0b;
            --warna-gelap: #1e293b;
        }
        .navbar-brand { font-weight: bold; color: var(--warna-utama) !important; }
        .btn-matahari { background-color: var(--warna-utama); color: white; border: none; }
        .btn-matahari:hover { background-color: #d97706; color: white; }
    </style>
</head>
<body class="bg-light">

    {{-- Navigasi Publik --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                ☀️ Toko Matahari ☀️
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link text-white" href="{{ route('home') }}">Home</a>
                <a class="nav-link text-white" href="{{ route('produk.index') }}">Produk</a>
                {{-- Jika sudah login, tampilkan link ke admin --}}
                @auth
                    <a class="nav-link text-warning" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-gear"></i> Admin
                    </a>
                @else
                    <a class="nav-link text-white" href="{{ route('login') }}">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Konten Utama --}}
    <main class="container my-4">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p class="mb-0">© {{ date('Y') }} Toko Matahari. All rights reserved.</p>
    </footer>

    {{-- Bootstrap 5 JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Toko Matahari - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; }
        .sidebar {
            min-height: 100vh;
            background-color: #1e293b;
            padding-top: 1rem;
        }
        .sidebar .nav-link {
            color: #94a3b8;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            margin: 2px 8px;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #f59e0b;
            color: white;
        }
        .sidebar .brand {
            color: #f59e0b;
            font-size: 1.3rem;
            font-weight: bold;
            padding: 0.5rem 1.5rem;
            display: block;
            margin-bottom: 1rem;
        }
        .main-content { padding: 2rem; }
        .card { border: none; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">

        <div class="col-md-2 sidebar p-0">
            <span class="brand">☀️ Toko Matahari ☀️</span>
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                   href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a class="nav-link {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}"
                   href="{{ route('admin.produk.index') }}">
                    <i class="bi bi-box-seam"></i> Produk
                </a>
                <a class="nav-link {{ request()->routeIs('admin.supplier.*') ? 'active' : '' }}"
                   href="{{ route('admin.supplier.index') }}">
                    <i class="bi bi-truck"></i> Supplier
                </a>
                <a class="nav-link {{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}"
                   href="{{ route('admin.transaksi.index') }}">
                    <i class="bi bi-receipt"></i> Transaksi
                </a>
                <hr class="text-secondary">
                
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-link btn btn-link text-danger">
                        <i class="bi bi-box-arrow-left"></i> Logout
                    </button>
                </form>
            </nav>
        </div>

        {{-- Konten Admin --}}
        <div class="col-md-10 main-content">
            {{-- Header halaman --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0">@yield('title')</h4>
                <span class="text-muted">
                    <i class="bi bi-person-circle"></i>
                    {{ auth()->user()->name }}
                </span>
            </div>

            {{-- Alert sukses --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Konten halaman --}}
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
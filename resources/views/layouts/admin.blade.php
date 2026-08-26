<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar { min-height: 100vh; background: #5c3a21; }
        .sidebar a { color: #f1e6da; }
        .sidebar a.active, .sidebar a:hover { background: #7c4a2d; color: #fff; }
        .navbar-top { background: #fff; box-shadow: 0 1px 4px rgba(0,0,0,.08); }
    </style>
</head>
<body>
<div class="d-flex">
    <div class="sidebar p-3" style="width: 230px;">
        <h5 class="text-white mb-4"><i class="fa-solid fa-gauge"></i> Admin Panel</h5>
        <a href="{{ route('produk.index') }}" class="d-block p-2 rounded mb-1 {{ request()->routeIs('produk.*') ? 'active' : '' }}">
            <i class="fa-solid fa-boxes-stacked"></i> Data Produk Kerajinan
        </a>
        <a href="{{ route('beranda') }}" class="d-block p-2 rounded mb-1">
            <i class="fa-solid fa-house"></i> Lihat Halaman Publik
        </a>
    </div>

    <div class="flex-grow-1">
        <nav class="navbar navbar-top px-4 py-3">
            <span class="fw-semibold">@yield('title')</span>
            <form action="{{ route('logout') }}" method="POST" class="ms-auto">
                @csrf
                <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-right-from-bracket"></i> Logout ({{ auth()->user()->name }})</button>
            </form>
        </nav>

        <div class="p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
@yield('scripts')
</body>
</html>

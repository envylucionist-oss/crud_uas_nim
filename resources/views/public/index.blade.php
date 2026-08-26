<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk Kerajinan Tangan - Galeri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --primary: #e94560; --dark: #1a1a2e; --secondary: #0f3460; }
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; }

        /* Navbar */
        .navbar { background: var(--dark) !important; padding: 1rem 0; }
        .navbar-brand { color: var(--primary) !important; font-weight: 700; font-size: 1.3rem; }
        .nav-link { color: rgba(255,255,255,0.8) !important; }
        .nav-link:hover { color: var(--primary) !important; }

        /* Hero */
        .hero {
            background: linear-gradient(135deg, var(--dark) 0%, var(--secondary) 100%);
            padding: 5rem 0 4rem;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: -50%; right: -20%;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(233,69,96,0.15) 0%, transparent 70%);
            border-radius: 50%;
        }
        .hero h1 { color: white; font-weight: 800; font-size: 2.5rem; }
        .hero p { color: rgba(255,255,255,0.75); font-size: 1.1rem; }
        .hero .badge-info {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
        }

        /* Stats bar */
        .stats-bar {
            background: white;
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
            padding: 1.5rem 0;
        }
        .stat-item { text-align: center; }
        .stat-item .number { font-size: 1.8rem; font-weight: 700; color: var(--primary); }
        .stat-item .label { color: #6c757d; font-size: 0.85rem; }

        /* Product Cards */
        .product-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.07);
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
        }
        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 35px rgba(0,0,0,0.12);
        }
        .product-img-wrapper {
            position: relative;
            overflow: hidden;
            height: 220px;
            background: linear-gradient(135deg, #f1f3f5, #e9ecef);
        }
        .product-img-wrapper img {
            width: 100%; height: 100%; object-fit: cover;
            transition: transform 0.4s;
        }
        .product-card:hover .product-img-wrapper img { transform: scale(1.05); }
        .product-no-image {
            display: flex; align-items: center; justify-content: center;
            height: 100%;
            color: #adb5bd; flex-direction: column; gap: 0.5rem;
        }
        .product-no-image i { font-size: 3rem; }
        .badge-bahan {
            position: absolute; top: 12px; left: 12px;
            background: var(--dark); color: white;
            padding: 4px 12px; border-radius: 20px; font-size: 0.75rem;
        }
        .product-body { padding: 1.25rem; }
        .product-name { font-weight: 700; font-size: 1.05rem; color: var(--dark); margin-bottom: 0.5rem; }
        .product-meta { color: #6c757d; font-size: 0.85rem; margin-bottom: 0.25rem; }
        .product-price {
            font-size: 1.25rem; font-weight: 700;
            color: var(--primary); margin-top: 0.75rem;
        }

        /* Empty state */
        .empty-state { text-align: center; padding: 4rem 0; color: #adb5bd; }
        .empty-state i { font-size: 4rem; margin-bottom: 1rem; }

        /* Footer */
        footer {
            background: var(--dark); color: rgba(255,255,255,0.6);
            padding: 2rem 0; margin-top: 4rem; text-align: center;
        }
        footer .brand { color: var(--primary); font-weight: 700; font-size: 1.1rem; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="bi bi-tools me-2"></i>Kerajinan Tangan
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('home') }}">
                        <i class="bi bi-house me-1"></i>Beranda
                    </a>
                </li>
                @auth
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('produk.index') }}">
                            <i class="bi bi-grid me-1"></i>Panel Admin
                        </a>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login Admin
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="hero">
    <div class="container text-center">
        <div class="mb-3">
            <span class="badge-info"><i class="bi bi-geo-alt me-1"></i>Universitas Pamulang</span>
        </div>
        <h1>🎨 Galeri Produk Kerajinan Tangan</h1>
        <p class="mb-4">Temukan produk kerajinan tangan berkualitas tinggi karya pengrajin lokal Indonesia</p>
        <a href="#produk" class="btn btn-danger btn-lg px-4">
            <i class="bi bi-eye me-2"></i>Lihat Produk
        </a>
    </div>
</section>

<!-- Stats -->
<section class="stats-bar">
    <div class="container">
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="number">{{ $produk->count() }}</div>
                    <div class="label">Total Produk</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="number">{{ $produk->unique('pengrajin')->count() }}</div>
                    <div class="label">Pengrajin</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="number">{{ $produk->unique('bahan')->count() }}</div>
                    <div class="label">Jenis Bahan</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="number">Rp {{ number_format($produk->avg('harga'), 0, ',', '.') }}</div>
                    <div class="label">Rata-rata Harga</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Products -->
<section class="py-5" id="produk">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1" style="color: #1a1a2e;">Daftar Produk</h3>
                <p class="text-muted mb-0">Semua produk kerajinan tangan yang tersedia</p>
            </div>
            <span class="badge bg-danger rounded-pill fs-6">{{ $produk->count() }} item</span>
        </div>

        @if($produk->isEmpty())
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <h5>Belum ada produk</h5>
                <p class="text-muted">Produk kerajinan tangan akan tampil di sini.</p>
            </div>
        @else
            <div class="row g-4">
                @foreach($produk as $item)
                    <div class="col-sm-6 col-lg-4 col-xl-3">
                        <div class="product-card card">
                            <div class="product-img-wrapper">
                                @if($item->gambar)
                                    <img src="{{ Storage::url($item->gambar) }}" alt="{{ $item->nama_produk }}">
                                @else
                                    <div class="product-no-image">
                                        <i class="bi bi-image"></i>
                                        <span class="small">Tidak ada gambar</span>
                                    </div>
                                @endif
                                <span class="badge-bahan">{{ $item->bahan }}</span>
                            </div>
                            <div class="product-body">
                                <div class="product-name">{{ $item->nama_produk }}</div>
                                <div class="product-meta">
                                    <i class="bi bi-person me-1 text-danger"></i>{{ $item->pengrajin }}
                                </div>
                                <div class="product-price">
                                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="brand mb-2"><i class="bi bi-tools me-2"></i>Kerajinan Tangan</div>
        <p class="mb-1 small">Sistem Manajemen Produk Kerajinan Tangan</p>
        <p class="small">UAS Rekayasa Web | Program Studi Sistem Informasi | Universitas Pamulang</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

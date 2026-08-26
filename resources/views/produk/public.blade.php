@extends('layouts.app')

@section('title', 'Katalog Produk Kerajinan Tangan')

@section('content')
    <div class="hero text-center">
        <div class="container">
            <h1 class="display-5 fw-bold">Produk Kerajinan Tangan Pilihan</h1>
            <p class="lead">Karya asli para pengrajin lokal, dibuat dengan bahan berkualitas dan sentuhan tangan penuh cinta.</p>
        </div>
    </div>

    <div class="container py-5">
        @if($produks->isEmpty())
            <div class="text-center text-muted py-5">
                <i class="fa-solid fa-box-open fa-3x mb-3"></i>
                <p>Belum ada produk yang ditampilkan.</p>
            </div>
        @else
            <div class="row g-4">
                @foreach($produks as $produk)
                    <div class="col-md-4 col-sm-6">
                        <div class="card card-produk h-100">
                            @if($produk->gambar)
                                <img src="{{ asset('storage/' . $produk->gambar) }}" class="card-img-top" alt="{{ $produk->nama_produk }}">
                            @else
                                <img src="https://placehold.co/400x300?text=Kerajinan+Tangan" class="card-img-top" alt="placeholder">
                            @endif
                            <div class="card-body">
                                <h5 class="card-title">{{ $produk->nama_produk }}</h5>
                                <p class="card-text mb-1"><i class="fa-solid fa-leaf text-success"></i> Bahan: {{ $produk->bahan }}</p>
                                <p class="card-text mb-1"><i class="fa-solid fa-user text-secondary"></i> Pengrajin: {{ $produk->pengrajin }}</p>
                                <span class="badge harga-tag mt-2">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection

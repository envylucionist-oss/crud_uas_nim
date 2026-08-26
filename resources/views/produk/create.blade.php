@extends('layouts.app')

@section('title', 'Tambah Produk')
@section('page-title', 'Tambah Produk Baru')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('produk.index') }}">Data Produk</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-plus-circle me-2 text-danger"></i>Form Tambah Produk Kerajinan Tangan
                </h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Preview Gambar -->
                    <div class="mb-4 text-center">
                        <div id="imgPreviewBox"
                             class="rounded-3 d-flex align-items-center justify-content-center mx-auto"
                             style="width:160px;height:160px;background:#f1f3f5;border:2px dashed #dee2e6;overflow:hidden;">
                            <div id="imgPlaceholder" class="text-muted">
                                <i class="bi bi-image fs-1 d-block"></i>
                                <small>Preview Gambar</small>
                            </div>
                            <img id="imgPreview" src="" class="img-fluid d-none" style="object-fit:cover;width:100%;height:100%;">
                        </div>
                    </div>

                    <div class="row g-3">
                        <!-- Nama Produk -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Nama Produk <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="nama_produk"
                                   class="form-control @error('nama_produk') is-invalid @enderror"
                                   placeholder="Contoh: Tas Anyaman Bambu"
                                   value="{{ old('nama_produk') }}">
                            @error('nama_produk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Bahan -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Bahan <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="bahan"
                                   class="form-control @error('bahan') is-invalid @enderror"
                                   placeholder="Contoh: Bambu, Rotan, Kayu Jati"
                                   value="{{ old('bahan') }}">
                            @error('bahan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Harga -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Harga (Rp) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number"
                                       name="harga"
                                       class="form-control @error('harga') is-invalid @enderror"
                                       placeholder="0"
                                       min="0"
                                       step="500"
                                       value="{{ old('harga') }}">
                                @error('harga')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Pengrajin -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Pengrajin <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="pengrajin"
                                   class="form-control @error('pengrajin') is-invalid @enderror"
                                   placeholder="Nama pengrajin"
                                   value="{{ old('pengrajin') }}">
                            @error('pengrajin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Gambar -->
                        <div class="col-12">
                            <label class="form-label fw-semibold">
                                Gambar Produk <span class="text-muted small">(Opsional, maks. 2MB)</span>
                            </label>
                            <input type="file"
                                   name="gambar"
                                   id="gambarInput"
                                   class="form-control @error('gambar') is-invalid @enderror"
                                   accept="image/jpg,image/jpeg,image/png,image/webp">
                            <div class="form-text">Format: JPG, JPEG, PNG, WEBP. Ukuran maksimal 2MB.</div>
                            @error('gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('produk.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Simpan Produk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('gambarInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(ev) {
            document.getElementById('imgPreview').src = ev.target.result;
            document.getElementById('imgPreview').classList.remove('d-none');
            document.getElementById('imgPlaceholder').classList.add('d-none');
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endpush

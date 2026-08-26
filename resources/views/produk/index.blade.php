@extends('layouts.app')

@section('title', 'Data Produk')
@section('page-title', 'Data Produk Kerajinan Tangan')

@section('breadcrumb')
    <li class="breadcrumb-item active">Data Produk</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 fw-bold"><i class="bi bi-box-seam me-2 text-danger"></i>Data Produk Kerajinan Tangan</h5>
                <small class="text-muted">NIM Akhir 7 — Kelola seluruh data produk kerajinan tangan</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('produk.pdf') }}" class="btn btn-danger btn-sm">
                    <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
                </a>
                <a href="{{ route('produk.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Produk
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <!-- Summary Cards -->
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-lg-3">
                <div class="rounded-3 p-3 h-100" style="background:linear-gradient(135deg,#e94560,#c73652);color:white;">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="fs-3 fw-bold">{{ $produk->count() }}</div>
                            <div class="small opacity-75">Total Produk</div>
                        </div>
                        <i class="bi bi-box-seam fs-1 opacity-25"></i>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="rounded-3 p-3 h-100" style="background:linear-gradient(135deg,#0f3460,#16213e);color:white;">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="fs-3 fw-bold">{{ $produk->unique('pengrajin')->count() }}</div>
                            <div class="small opacity-75">Pengrajin</div>
                        </div>
                        <i class="bi bi-people fs-1 opacity-25"></i>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="rounded-3 p-3 h-100" style="background:linear-gradient(135deg,#198754,#157347);color:white;">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="fs-5 fw-bold">Rp {{ number_format($produk->max('harga'), 0, ',', '.') }}</div>
                            <div class="small opacity-75">Harga Tertinggi</div>
                        </div>
                        <i class="bi bi-graph-up-arrow fs-1 opacity-25"></i>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="rounded-3 p-3 h-100" style="background:linear-gradient(135deg,#fd7e14,#e86a00);color:white;">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="fs-5 fw-bold">Rp {{ number_format($produk->min('harga'), 0, ',', '.') }}</div>
                            <div class="small opacity-75">Harga Terendah</div>
                        </div>
                        <i class="bi bi-graph-down-arrow fs-1 opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- DataTable -->
        <div class="table-responsive">
            <table id="produkTable" class="table table-hover align-middle w-100">
                <thead class="table-dark">
                    <tr>
                        <th width="60">ID</th>
                        <th width="80">Gambar</th>
                        <th>Nama Produk</th>
                        <th>Bahan</th>
                        <th>Harga</th>
                        <th>Pengrajin</th>
                        <th width="130" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($produk as $item)
                    <tr>
                        <td><span class="badge bg-secondary">{{ $item->id_produk }}</span></td>
                        <td>
                            @if($item->gambar)
                                <img src="{{ Storage::url($item->gambar) }}"
                                     alt="{{ $item->nama_produk }}"
                                     class="rounded"
                                     style="width:56px;height:56px;object-fit:cover;cursor:pointer;"
                                     data-bs-toggle="modal"
                                     data-bs-target="#imgModal"
                                     data-img="{{ Storage::url($item->gambar) }}"
                                     data-name="{{ $item->nama_produk }}">
                            @else
                                <div class="d-flex align-items-center justify-content-center bg-light rounded"
                                     style="width:56px;height:56px;color:#ccc;">
                                    <i class="bi bi-image"></i>
                                </div>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $item->nama_produk }}</td>
                        <td>
                            <span class="badge rounded-pill"
                                  style="background:#1a1a2e;color:white;font-weight:400;font-size:0.8rem;">
                                {{ $item->bahan }}
                            </span>
                        </td>
                        <td class="fw-bold text-danger">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>
                            <i class="bi bi-person-circle me-1 text-muted"></i>{{ $item->pengrajin }}
                        </td>
                        <td class="text-center">
                            <a href="{{ route('produk.edit', $item->id_produk) }}"
                               class="btn btn-warning btn-sm"
                               title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('produk.destroy', $item->id_produk) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Image Preview Modal -->
<div class="modal fade" id="imgModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-3 overflow-hidden">
            <div class="modal-header bg-dark text-white">
                <h6 class="modal-title" id="imgModalLabel"></h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0 text-center bg-light">
                <img id="imgModalSrc" src="" class="img-fluid" style="max-height:70vh;">
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#produkTable').DataTable({
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/id.json'
        },
        pageLength: 10,
        order: [[0, 'desc']],
        columnDefs: [
            { orderable: false, targets: [1, 6] }
        ]
    });

    // Image modal
    document.getElementById('imgModal').addEventListener('show.bs.modal', function(e) {
        const btn = e.relatedTarget;
        document.getElementById('imgModalSrc').src = btn.dataset.img;
        document.getElementById('imgModalLabel').textContent = btn.dataset.name;
    });
});
</script>
@endpush

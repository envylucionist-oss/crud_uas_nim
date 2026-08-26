<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Produk Kerajinan Tangan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 11px; color: #333; }

        .header {
            background: linear-gradient(135deg, #1a1a2e, #0f3460);
            color: white;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
        }
        .header .institusi { font-size: 14px; font-weight: bold; margin-bottom: 4px; }
        .header .judul { font-size: 18px; font-weight: bold; color: #e94560; margin: 8px 0 4px; }
        .header .sub { font-size: 11px; opacity: 0.8; }

        .info-bar {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 10px 15px;
            margin-bottom: 16px;
            display: table;
            width: 100%;
        }
        .info-item { display: table-cell; font-size: 10px; }
        .info-item strong { display: block; color: #e94560; font-size: 11px; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        thead tr {
            background: #1a1a2e;
            color: white;
        }
        thead th {
            padding: 10px 8px;
            text-align: left;
            font-size: 10.5px;
            font-weight: bold;
        }
        tbody tr:nth-child(even) { background: #f8f9fa; }
        tbody tr:nth-child(odd) { background: #ffffff; }
        tbody td {
            padding: 8px;
            border-bottom: 1px solid #e9ecef;
            font-size: 10.5px;
            vertical-align: middle;
        }
        .id-cell {
            text-align: center;
            font-weight: bold;
            color: #0f3460;
        }
        .harga-cell { font-weight: bold; color: #e94560; }
        .no-img { color: #adb5bd; font-style: italic; }

        .summary-box {
            background: #f1f3f5;
            border-left: 4px solid #e94560;
            padding: 12px 16px;
            margin-bottom: 12px;
            border-radius: 0 6px 6px 0;
        }
        .summary-box .title { font-size: 12px; font-weight: bold; color: #1a1a2e; margin-bottom: 6px; }
        .summary-grid { display: table; width: 100%; }
        .summary-item { display: table-cell; font-size: 10px; }
        .summary-item .val { font-size: 13px; font-weight: bold; color: #e94560; }
        .summary-item .lbl { color: #666; }

        .footer {
            text-align: center;
            font-size: 9px;
            color: #adb5bd;
            border-top: 1px solid #dee2e6;
            padding-top: 10px;
            margin-top: 10px;
        }
        .page-info { text-align: right; font-size: 9px; color: #adb5bd; margin-bottom: 4px; }
    </style>
</head>
<body>

<!-- Header -->
<div class="header">
    <div class="institusi">UNIVERSITAS PAMULANG — FAKULTAS ILMU KOMPUTER</div>
    <div class="institusi">Program Studi Sistem Informasi S-1</div>
    <div class="judul">LAPORAN DATA PRODUK KERAJINAN TANGAN</div>
    <div class="sub">UAS Rekayasa Web | NIM Akhir: 7 | Tahun Akademik 2025/2026</div>
</div>

<!-- Info Bar -->
<div class="info-bar">
    <div class="info-item">
        <strong>Tanggal Cetak</strong>
        {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}
    </div>
    <div class="info-item">
        <strong>Waktu</strong>
        {{ \Carbon\Carbon::now()->format('H:i') }} WIB
    </div>
    <div class="info-item">
        <strong>Total Produk</strong>
        {{ $produk->count() }} item
    </div>
    <div class="info-item">
        <strong>Dicetak oleh</strong>
        Administrator
    </div>
</div>

<!-- Summary -->
<div class="summary-box">
    <div class="title">📊 Ringkasan Data</div>
    <div class="summary-grid">
        <div class="summary-item">
            <div class="val">{{ $produk->count() }}</div>
            <div class="lbl">Total Produk</div>
        </div>
        <div class="summary-item">
            <div class="val">{{ $produk->unique('pengrajin')->count() }}</div>
            <div class="lbl">Pengrajin</div>
        </div>
        <div class="summary-item">
            <div class="val">Rp {{ number_format($produk->sum('harga'), 0, ',', '.') }}</div>
            <div class="lbl">Total Nilai</div>
        </div>
        <div class="summary-item">
            <div class="val">Rp {{ number_format($produk->avg('harga'), 0, ',', '.') }}</div>
            <div class="lbl">Rata-rata Harga</div>
        </div>
        <div class="summary-item">
            <div class="val">Rp {{ number_format($produk->max('harga'), 0, ',', '.') }}</div>
            <div class="lbl">Harga Tertinggi</div>
        </div>
    </div>
</div>

<!-- Table -->
<table>
    <thead>
        <tr>
            <th width="40">ID</th>
            <th>Nama Produk</th>
            <th>Bahan</th>
            <th width="120">Harga</th>
            <th>Pengrajin</th>
            <th width="80">Gambar</th>
        </tr>
    </thead>
    <tbody>
        @forelse($produk as $no => $item)
        <tr>
            <td class="id-cell">{{ $item->id_produk }}</td>
            <td><strong>{{ $item->nama_produk }}</strong></td>
            <td>{{ $item->bahan }}</td>
            <td class="harga-cell">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
            <td>{{ $item->pengrajin }}</td>
            <td class="{{ $item->gambar ? '' : 'no-img' }}">
                {{ $item->gambar ? 'Ada gambar' : 'Tidak ada' }}
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" style="text-align:center; padding:20px; color:#adb5bd;">
                Tidak ada data produk.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

<!-- Footer -->
<div class="footer">
    Laporan ini dicetak secara otomatis oleh Sistem Manajemen Produk Kerajinan Tangan &mdash;
    UAS Rekayasa Web &mdash; Universitas Pamulang &mdash; {{ \Carbon\Carbon::now()->year }}
</div>

</body>
</html>

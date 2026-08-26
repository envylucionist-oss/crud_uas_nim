<?php

namespace App\Http\Controllers;

use App\Models\ProdukKerajinan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    /**
     * Halaman depan (PUBLIK) - tanpa login.
     * Menampilkan data produk kerajinan tangan secara informatif & menarik.
     */
    public function beranda()
    {
        $produks = ProdukKerajinan::latest()->get();

        return view('produk.public', compact('produks'));
    }

    /**
     * BACKEND - hanya boleh diakses setelah login.
     * index(): daftar data (pakai DataTables)
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = ProdukKerajinan::latest()->get();

            return datatables()->of($data)
                ->addIndexColumn()
                ->editColumn('gambar', function ($row) {
                    if ($row->gambar) {
                        return '<img src="' . asset('storage/' . $row->gambar) . '" width="60" class="rounded">';
                    }
                    return '-';
                })
                ->editColumn('harga', function ($row) {
                    return 'Rp ' . number_format($row->harga, 0, ',', '.');
                })
                ->addColumn('action', function ($row) {
                    $editUrl = route('produk.edit', $row->id_produk);
                    $deleteUrl = route('produk.destroy', $row->id_produk);
                    return '
                        <a href="' . $editUrl . '" class="btn btn-sm btn-warning">Edit</a>
                        <form action="' . $deleteUrl . '" method="POST" class="d-inline" onsubmit="return confirm(\'Yakin hapus data ini?\')">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    ';
                })
                ->rawColumns(['gambar', 'action'])
                ->make(true);
        }

        return view('produk.index');
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'bahan'       => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'pengrajin'   => 'required|string|max:255',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'bahan.required'       => 'Bahan wajib diisi.',
            'harga.required'       => 'Harga wajib diisi.',
            'harga.numeric'        => 'Harga harus berupa angka.',
            'pengrajin.required'   => 'Nama pengrajin wajib diisi.',
            'gambar.image'         => 'File harus berupa gambar.',
            'gambar.max'           => 'Ukuran gambar maksimal 2MB.',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        ProdukKerajinan::create($validated);

        return redirect()->route('produk.index')
            ->with('success', 'Data produk kerajinan berhasil ditambahkan.');
    }

    public function edit(ProdukKerajinan $produk)
    {
        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, ProdukKerajinan $produk)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'bahan'       => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'pengrajin'   => 'required|string|max:255',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'bahan.required'       => 'Bahan wajib diisi.',
            'harga.required'       => 'Harga wajib diisi.',
            'harga.numeric'        => 'Harga harus berupa angka.',
            'pengrajin.required'   => 'Nama pengrajin wajib diisi.',
        ]);

        if ($request->hasFile('gambar')) {
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $produk->update($validated);

        return redirect()->route('produk.index')
            ->with('success', 'Data produk kerajinan berhasil diperbarui.');
    }

    public function destroy(ProdukKerajinan $produk)
    {
        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }
        $produk->delete();

        return redirect()->route('produk.index')
            ->with('success', 'Data produk kerajinan berhasil dihapus.');
    }

    /**
     * Export laporan data ke PDF
     */
    public function exportPdf()
    {
        $produks = ProdukKerajinan::latest()->get();
        $pdf = Pdf::loadView('produk.pdf', compact('produks'))->setPaper('a4', 'landscape');

        return $pdf->download('laporan-produk-kerajinan-tangan.pdf');
    }
}

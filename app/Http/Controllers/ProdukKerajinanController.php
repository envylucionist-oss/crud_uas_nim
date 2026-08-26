<?php

namespace App\Http\Controllers;

use App\Models\ProdukKerajinan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class ProdukKerajinanController extends Controller
{
    /**
     * Tampilkan daftar semua produk (admin)
     */
    public function index()
    {
        $produk = ProdukKerajinan::latest()->get();
        return view('produk.index', compact('produk'));
    }

    /**
     * Form tambah produk
     */
    public function create()
    {
        return view('produk.create');
    }

    /**
     * Simpan produk baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'bahan'       => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'pengrajin'   => 'required|string|max:255',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'bahan.required'       => 'Bahan wajib diisi.',
            'harga.required'       => 'Harga wajib diisi.',
            'harga.numeric'        => 'Harga harus berupa angka.',
            'harga.min'            => 'Harga tidak boleh negatif.',
            'pengrajin.required'   => 'Nama pengrajin wajib diisi.',
            'gambar.image'         => 'File harus berupa gambar.',
            'gambar.mimes'         => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max'           => 'Ukuran gambar maksimal 2MB.',
        ]);

        $data = $request->only(['nama_produk', 'bahan', 'harga', 'pengrajin']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        ProdukKerajinan::create($data);

        return redirect()->route('produk.index')
            ->with('success', 'Produk kerajinan berhasil ditambahkan!');
    }

    /**
     * Form edit produk
     */
    public function edit($id)
    {
        $produk = ProdukKerajinan::findOrFail($id);
        return view('produk.edit', compact('produk'));
    }

    /**
     * Update produk
     */
    public function update(Request $request, $id)
    {
        $produk = ProdukKerajinan::findOrFail($id);

        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'bahan'       => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'pengrajin'   => 'required|string|max:255',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'bahan.required'       => 'Bahan wajib diisi.',
            'harga.required'       => 'Harga wajib diisi.',
            'harga.numeric'        => 'Harga harus berupa angka.',
            'harga.min'            => 'Harga tidak boleh negatif.',
            'pengrajin.required'   => 'Nama pengrajin wajib diisi.',
            'gambar.image'         => 'File harus berupa gambar.',
            'gambar.mimes'         => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max'           => 'Ukuran gambar maksimal 2MB.',
        ]);

        $data = $request->only(['nama_produk', 'bahan', 'harga', 'pengrajin']);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $produk->update($data);

        return redirect()->route('produk.index')
            ->with('success', 'Produk kerajinan berhasil diperbarui!');
    }

    /**
     * Hapus produk
     */
    public function destroy($id)
    {
        $produk = ProdukKerajinan::findOrFail($id);

        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return redirect()->route('produk.index')
            ->with('success', 'Produk kerajinan berhasil dihapus!');
    }

    /**
     * Export PDF laporan produk
     */
    public function exportPdf()
    {
        $produk = ProdukKerajinan::latest()->get();
        $pdf = Pdf::loadView('produk.pdf', compact('produk'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-produk-kerajinan-tangan.pdf');
    }
}

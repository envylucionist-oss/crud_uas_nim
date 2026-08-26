<?php

namespace App\Http\Controllers;

use App\Models\ProdukKerajinan;

class PublicController extends Controller
{
    public function index()
    {
        $produk = ProdukKerajinan::latest()->get();
        return view('public.index', compact('produk'));
    }
}

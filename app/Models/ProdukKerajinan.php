<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdukKerajinan extends Model
{
    protected $table = 'produk_kerajinans';
    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'gambar',
        'nama_produk',
        'bahan',
        'harga',
        'pengrajin',
    ];
}

<?php

namespace Database\Seeders;

use App\Models\ProdukKerajinan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name'     => 'Administrator',
                'username' => 'admin',
                'password' => Hash::make('admin123'),
            ]
        );

        // Sample data produk kerajinan tangan
        $produkData = [
            [
                'gambar'      => null,
                'nama_produk' => 'Tas Anyaman Bambu',
                'bahan'       => 'Bambu',
                'harga'       => 85000,
                'pengrajin'   => 'Siti Rahayu',
            ],
            [
                'gambar'      => null,
                'nama_produk' => 'Gelang Manik-manik',
                'bahan'       => 'Manik-manik Kaca',
                'harga'       => 25000,
                'pengrajin'   => 'Dewi Susanti',
            ],
            [
                'gambar'      => null,
                'nama_produk' => 'Ukiran Kayu Jati',
                'bahan'       => 'Kayu Jati',
                'harga'       => 350000,
                'pengrajin'   => 'Budi Santoso',
            ],
            [
                'gambar'      => null,
                'nama_produk' => 'Batik Tulis Motif Parang',
                'bahan'       => 'Kain Mori & Malam',
                'harga'       => 450000,
                'pengrajin'   => 'Retno Wulandari',
            ],
            [
                'gambar'      => null,
                'nama_produk' => 'Gerabah Lukis',
                'bahan'       => 'Tanah Liat',
                'harga'       => 120000,
                'pengrajin'   => 'Ahmad Fauzi',
            ],
            [
                'gambar'      => null,
                'nama_produk' => 'Dompet Kulit Sapi',
                'bahan'       => 'Kulit Sapi',
                'harga'       => 175000,
                'pengrajin'   => 'Hendra Wijaya',
            ],
        ];

        foreach ($produkData as $data) {
            ProdukKerajinan::create($data);
        }
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel: produk_kerajinans
     * Kolom wajib (sesuai soal NIM akhir 7 - Data Produk Kerajinan Tangan):
     * ID Produk, Gambar, Nama Produk, Bahan, Harga, Pengrajin
     */
    public function up(): void
    {
        Schema::create('produk_kerajinans', function (Blueprint $table) {
            $table->id('id_produk');           // ID Produk (primary key)
            $table->string('gambar')->nullable(); // path file gambar
            $table->string('nama_produk');
            $table->string('bahan');
            $table->decimal('harga', 12, 2);
            $table->string('pengrajin');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk_kerajinans');
    }
};

# CRUD UAS - Data Produk Kerajinan Tangan (Laravel 12)

Project ini adalah aplikasi Laravel untuk latihan CRUD sesuai soal UAS Rekayasa Web,
kategori **Data Produk Kerajinan Tangan** (kolom: ID Produk, Gambar, Nama Produk, Bahan, Harga, Pengrajin).

Berisi:
- Halaman depan (publik, tanpa login) — katalog produk, Bootstrap 5, responsif.
- Halaman admin (setelah login) — CRUD lengkap + DataTables (server-side).
- Login manual pakai tabel `users` (kolom `username` & `password`) — TANPA Breeze/Jetstream/Filament.
- Validasi input di Controller.
- Export laporan ke PDF (barryvdh/laravel-dompdf).

## PENTING — Kenapa file ini bukan project Laravel siap-jalan?

Folder ini **hanya berisi file custom** (migration, model, controller, route, view).
File inti skeleton Laravel (`artisan`, `bootstrap/app.php`, `public/index.php`, folder `vendor/`, dst)
harus digenerate oleh Composer di komputer kamu sendiri — karena Composer butuh koneksi ke
Packagist.org untuk mengunduh Laravel Framework, dan itu tidak bisa dilakukan dari tempat file ini dibuat.

Jadi ikuti langkah di bawah ini persis.

## Langkah Instalasi

### 1. Buat project Laravel baru (skeleton kosong)
```bash
composer create-project laravel/laravel crud_uas_nim "^12.0"
cd crud_uas_nim
```

### 2. Timpa/salin file dari paket ini ke project barumu
Salin file-file berikut (folder & namanya sudah sama persis, tinggal copy-paste/replace):

```
app/Models/User.php                              -> app/Models/User.php   (replace)
app/Models/ProdukKerajinan.php                   -> app/Models/ProdukKerajinan.php   (baru)
app/Http/Controllers/AuthController.php          -> app/Http/Controllers/AuthController.php   (baru)
app/Http/Controllers/ProdukController.php        -> app/Http/Controllers/ProdukController.php (baru)
database/migrations/2024_01_01_000000_create_users_table.php   -> replace migration users bawaan Laravel
database/migrations/2024_01_01_000001_create_produk_kerajinans_table.php -> (baru)
database/seeders/DatabaseSeeder.php              -> replace
routes/web.php                                   -> replace
resources/views/layouts/app.blade.php            -> (baru)
resources/views/layouts/admin.blade.php          -> (baru)
resources/views/produk/*.blade.php               -> (baru, buat folder produk)
resources/views/auth/login.blade.php             -> (baru, buat folder auth)
```

> Catatan: hapus migration bawaan `xxxx_create_password_reset_tokens_table.php`,
> `xxxx_create_failed_jobs_table.php`, `xxxx_create_sessions_table.php` kalau tidak dipakai —
> atau biarkan saja, tidak masalah, tidak mengganggu.

### 3. Install package tambahan (PDF & DataTables)
```bash
composer require barryvdh/laravel-dompdf
composer require yajra/laravel-datatables-oracle
```

### 4. Setup .env
Salin `.env.example` dari paket ini (atau edit `.env` yang sudah ada dari `composer create-project`):
```
DB_CONNECTION=mysql
DB_DATABASE=db_uas_nim
DB_USERNAME=root
DB_PASSWORD=
FILESYSTEM_DISK=public
```
Buat database `db_uas_nim` di MySQL (lewat phpMyAdmin/HeidiSQL/CLI).

### 5. Migrasi & seeding
```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```
Seeder akan membuat user admin default:
- **Username:** `admin`
- **Password:** `admin123`

### 6. Jalankan
```bash
php artisan serve
```
- Halaman publik: http://127.0.0.1:8000/
- Login admin: http://127.0.0.1:8000/login
- Dashboard CRUD: http://127.0.0.1:8000/produk (otomatis redirect ke sini setelah login)
- Export PDF: tombol "Export PDF" di halaman dashboard

## Rencana pengembangan (chatbot)

Untuk menambah fitur chatbot nanti, opsi paling sederhana:
- Buat widget chat di `layouts/app.blade.php` (floating button pojok kanan bawah).
- Buat route `POST /chat` -> Controller baru `ChatbotController` yang memanggil API LLM (mis. Anthropic/OpenAI) dan mengembalikan JSON balasan, lalu render di JS dengan fetch().
- Kalau chatbot perlu menjawab berdasar data produk (RAG sederhana), controller bisa query tabel `produk_kerajinans` dulu lalu sisipkan ke prompt sebagai konteks.

Kalau kamu sudah sampai tahap itu, kabari saya — saya bantu bikin `ChatbotController` dan integrasinya.

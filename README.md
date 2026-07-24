# E-Commerce REST API - Backend Intern Business Case

## Overview
Repositori ini berisi source code untuk penyelesaian tes teknis Backend Intern. Aplikasi ini adalah RESTful API sederhana untuk sistem e-commerce yang dibangun menggunakan Laravel 12 dan Laravel Sanctum, mencakup modul autentikasi, manajemen produk, dan pemrosesan pesanan.

## Technical Architecture & Design Decisions
Untuk memastikan skalabilitas, kemudahan pemeliharaan (maintainability), dan integritas data, beberapa pola desain dan praktik terbaik telah diterapkan dalam pengembangan API ini:

1. **Service Pattern (OrderService)**
   Logika bisnis yang kompleks untuk pemrosesan pesanan (seperti pengecekan status produk dan kalkulasi subtotal) dipisahkan dari Controller. Hal ini menerapkan prinsip *Single Responsibility Principle (SRP)* sehingga Controller tetap ramping (*Skinny Controller*) dan berfokus pada penerimaan HTTP request.

2. **Database Transactions**
   Diimplementasikan pada modul Order (`DB::beginTransaction()`). Transaksi ini menjamin sifat *Atomic* pada database. Jika ada satu produk yang gagal diproses (misal: status inactive), sistem akan melakukan *rollback* secara menyeluruh untuk mencegah masuknya data pesanan secara parsial (menghindari *orphan data*).

3. **Historical Data Integrity (Snapshot Price)**
   Harga produk saat dibeli disimpan secara permanen di dalam tabel `order_items`. Pendekatan ini menjamin bahwa jika ada pembaruan harga master di tabel `products` di masa depan, total riwayat transaksi lama tidak akan terpengaruh atau berubah.

4. **API Resources (DTO)**
   Digunakan secara ketat sebagai *Presentation Layer* untuk memastikan struktur response JSON (seperti format `data`) selalu konsisten di seluruh endpoint, terlepas dari perubahan struktur database di masa mendatang.

5. **Form Requests & Custom Validation Response**
   Validasi input ditangani melalui *Form Request* terpisah, dengan *override* pada fungsi penanganan error (exception) agar balasan HTTP 422 selalu mengembalikan format standar `{"message": "Validation failed", "errors": {...}}` sesuai spesifikasi requirement.

## System Requirements
- PHP >= 8.2
- Composer 2.x
- Relational Database (MySQL, PostgreSQL, atau SQLite)

## Installation & Setup
1. Clone repositori ini:
      git clone https://github.com/ramasatri12/Test-Eccomerce.git
   cd e-commerce-api
2. Install seluruh dependensi Composer:
composer install

3. Konfigurasi Environment:
cp .env.example .env

Buka file `.env` dan sesuaikan pengaturan kredensial database Anda (contoh: `DB_DATABASE=ecommerce_api`).
4. Generate Application Key:
php artisan key:generate

5. Jalankan Migrasi dan Database Seeder:
php artisan migrate --seed



*(Catatan: Seeder akan otomatis membuat akun Admin, akun User reguler, dan beberapa data produk dummy).*
6. Jalankan local server:
php artisan serve

Aplikasi akan berjalan di `http://localhost:8000`.

## Automated Testing

Proyek ini dilengkapi dengan Feature Tests untuk memastikan stabilitas sistem (khususnya pada endpoint pemrosesan order). Untuk menjalankan test, gunakan perintah berikut:

php artisan test
## API Documentation

Dokumentasi lengkap API berupa Postman Collection telah disertakan di dalam *root* direktori proyek ini dengan nama file `postman_collection.json`. Anda dapat melakukan *import* file tersebut ke aplikasi Postman untuk menguji seluruh endpoint beserta *payload* contohnya.

**Default Credentials (dari Seeder):**

* **Admin**: Email: `admin@mail.com` | Password: `password`
* **User**: Email: `user@mail.com` | Password: `password`
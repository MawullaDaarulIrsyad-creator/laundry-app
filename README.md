# Laundry App

Aplikasi web manajemen pesanan laundry berbasis Laravel, dibuat sebagai Tugas Pengganti UTS.

## Deskripsi

Aplikasi ini membantu usaha laundry mencatat pelanggan, jenis layanan, dan pesanan secara
terstruktur, menggantikan pencatatan manual di buku. Total harga setiap pesanan dihitung
otomatis dari berat cucian dan harga layanan yang dipilih.

## Fitur Utama

- Login, register, dan logout (autentikasi Laravel UI)
- Halaman data hanya bisa diakses setelah login
- CRUD Kategori, Layanan, Pelanggan, dan Pesanan
- Relasi antartabel dengan Eloquent ORM
- Validasi input pada semua form (wajib diisi, unik, numerik, dan sebagainya)
- Perlindungan CSRF pada semua form
- Data yang masih dipakai tidak bisa dihapus (misalnya pelanggan yang punya pesanan)
- Seeder data contoh dan akun demo

## Teknologi

- Laravel [versi, cek dengan `php artisan --version`] dan PHP [versi, cek dengan `php -v`]
- MySQL
- Blade Template
- Bootstrap 5 (via Laravel UI dan Vite)

## Cara Menjalankan

Prasyarat: PHP 8.2 atau lebih baru, Composer, Node.js, dan MySQL.

1. Clone repository:
   `git clone https://github.com/MawullaDaarulIrsyad-creator/laundry-app.git`
2. Masuk ke folder: `cd laundry-app`
3. Install dependensi: `composer install` lalu `npm install`
4. Salin file environment: `copy .env.example .env`
5. Generate key: `php artisan key:generate`
6. Buat database kosong bernama `db_laundry` di MySQL, lalu isi `.env`:
   `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`,
   `DB_DATABASE=db_laundry`, `DB_USERNAME=root`, `DB_PASSWORD=`
7. Jalankan migrasi dan seeder: `php artisan migrate --seed`
8. Build aset: `npm run build`
9. Jalankan aplikasi: `php artisan serve`, lalu buka http://127.0.0.1:8000

Akun demo:
- Email: `admin@laundry.test`
- Password: `password`

## Struktur Database

- `kategoris` (id, nama)
- `layanans` (id, kategori_id, nama, harga_per_kg)
- `pelanggans` (id, nama, no_hp, alamat)
- `pesanans` (id, pelanggan_id, layanan_id, berat, total_harga, status, tanggal_masuk)

Relasi: Kategori punya banyak Layanan, Layanan dan Pelanggan masing-masing punya
banyak Pesanan.

## Anggota Kelompok

| Nama | NIM | Kelas |
|------|-----|-------|
| Mawulla Daarul Irsyad | 10124124 | IF4 |
| Rayhan Syahrul BM | 10124130 |  IF4 |
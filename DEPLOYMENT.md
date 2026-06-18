# UMKMart - Panduan Deployment

## Persyaratan Sistem

- XAMPP (atau Apache + PHP + MySQL)
- PHP 8.0 atau lebih baru
- MySQL 5.7 atau lebih baru
- Browser web modern (Chrome, Firefox, Edge)

## Langkah Deployment

### 1. Persiapan Folder

Copy seluruh folder `umkmart` ke direktori `htdocs` XAMPP.

```
C:\xampp\htdocs\umkmart\
```

### 2. Start Server

Buka XAMPP Control Panel dan start:

- **Apache** — Klik tombol Start
- **MySQL** — Klik tombol Start

### 3. Import Database

1. Buka browser dan akses: `http://localhost/phpmyadmin/`
2. Klik menu **Import** di bagian atas
3. Klik **Choose File** dan pilih file `database.sql` dari folder `umkmart/`
4. Scroll ke bawah dan klik **Go**
5. Tunggu sampai muncul notifikasi "Import has been successfully finished"

### 4. Verifikasi Konfigurasi

Buka file `umkmart/app/config.php` dan pastikan isinya sesuai dengan environment Anda:

```php
define('DB_HOST', 'localhost');  // Host database (default localhost)
define('DB_USER', 'root');       // Username MySQL (default root)
define('DB_PASS', '');           // Password MySQL (default kosong)
define('DB_NAME', 'umkmart_db'); // Nama database (sesuai file .sql)
```

Jika Anda mengubah port MySQL, tambahkan port pada `DB_HOST`:

```php
define('DB_HOST', 'localhost:3307');
```

### 5. Buka Aplikasi

Akses aplikasi melalui browser:

```
http://localhost/umkmart/
```

### 6. Login Sebagai Admin

Gunakan akun admin default:

| Field    | Nilai              |
|----------|--------------------|
| Email    | admin@umkmart.test |
| Password | admin123           |

## Troubleshooting

### Halaman putih (blank page)
- Pastikan Apache dan MySQL sudah start
- Cek error PHP di `xampp/apache/logs/error.log`
- Pastikan semua file PHP tidak corrupt

### Database error "Koneksi database gagal"
- Pastikan MySQL sudah start
- Cek kredensial di `app/config.php`
- Pastikan database `umkmart_db` sudah diimport

### File upload tidak bekerja
- Pastikan folder `uploads/produk/` dan `uploads/bukti_pembayaran/` ada
- Cek permission folder (harus writable)
- Maksimal ukuran file: 2 MB

### Asset tidak muncul (CSS/JS/gambar)
- Pastikan `BASE_URL` di `app/config.php` sesuai: `http://localhost/umkmart/`
- Jika menggunakan port selain 80, tambahkan port: `http://localhost:8080/umkmart/`

### Link rusak di halaman admin/pelanggan
Semua link menggunakan `BASE_URL`, jadi pastikan sudah benar di `app/config.php`.

## Struktur URL

| Halaman            | URL                                    |
|--------------------|----------------------------------------|
| Beranda            | `/umkmart/`                            |
| Produk             | `/umkmart/produk.php`                  |
| Login              | `/umkmart/login.php`                   |
| Register           | `/umkmart/register.php`                |
| Admin Dashboard    | `/umkmart/admin/dashboard.php`         |
| Pelanggan Dashboard| `/umkmart/pelanggan/dashboard.php`     |

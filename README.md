# UMKMart

**Rancang Bangun Website E-Commerce Produk UMKM**

UMKMart adalah aplikasi web e-commerce sederhana yang dirancang untuk membantu produk UMKM (Usaha Mikro, Kecil, dan Menengah) lokal agar lebih mudah ditemukan dan dibeli oleh masyarakat. Dibangun menggunakan HTML, CSS, JavaScript, PHP, dan MySQL.

## Teknologi

| Layer    | Teknologi                               |
|----------|-----------------------------------------|
| Frontend | HTML5, CSS3, Vanilla JavaScript          |
| Backend  | PHP (tanpa framework)                   |
| Database | MySQL (XAMPP / phpMyAdmin)              |
| Server   | Apache (XAMPP)                          |

## Fitur Utama

### Publik
- Landing page dengan hero, kategori, produk terbaru, dan produk promo
- Katalog produk dengan pencarian, filter kategori, dan urutan harga
- Detail produk dengan informasi lengkap
- Halaman 404 dan unauthorized

### Autentikasi
- Login dan registrasi pelanggan
- Role-based access (admin dan pelanggan)
- Session dan CSRF protection

### Admin
- Dashboard dengan statistik (produk, kategori, pelanggan, pesanan, pendapatan)
- CRUD kategori (dengan proteksi hapus jika masih digunakan)
- CRUD produk (dengan upload foto, soft-delete jika sudah dipesan)
- Manajemen pelanggan
- Manajemen pesanan dengan validasi transisi status
- Verifikasi pembayaran (setuju / tolak)
- Laporan penjualan (filter tanggal & status, cetak, export CSV)

### Pelanggan
- Dashboard dengan ringkasan pesanan
- Keranjang belanja (tambah, update jumlah, hapus)
- Checkout dengan Transfer Bank atau COD (dengan database transaction)
- Riwayat pesanan dan detail pesanan
- Upload bukti pembayaran (untuk Transfer Bank)
- Cetak invoice (browser print)
- Edit profil

### Keamanan
- Password di-hash dengan `password_hash()`
- Prepared statements untuk semua query
- Escape output dengan `htmlspecialchars()`
- CSRF token pada semua form berbahaya
- Validasi file upload (tipe, ukuran, rename)
- Validasi kepemilikan pesanan

## Struktur Folder

```
umkmart/
├── index.php              # Landing page
├── produk.php             # Katalog produk
├── detail_produk.php      # Detail produk
├── login.php              # Login
├── register.php           # Registrasi
├── logout.php             # Logout
├── 404.php                # Halaman tidak ditemukan
├── unauthorized.php       # Akses ditolak
├── database.sql           # SQL schema + seed data
├── README.md              # Dokumentasi ini
├── DEPLOYMENT.md          # Panduan deployment
├── app/                   # Logika PHP reusable
│   ├── config.php         # Konstanta global
│   ├── db.php             # Koneksi database
│   ├── helpers.php        # Fungsi bantuan
│   ├── auth.php           # Autentikasi
│   ├── upload.php         # Upload file
│   ├── product_functions.php
│   ├── category_functions.php
│   ├── cart_functions.php
│   ├── order_functions.php
│   ├── payment_functions.php
│   └── report_functions.php
├── templates/             # Template HTML reusable
│   ├── header.php
│   ├── navbar.php
│   ├── footer.php
│   ├── sidebar_admin.php
│   ├── sidebar_pelanggan.php
│   ├── flash.php
│   ├── product_card.php
│   ├── breadcrumb.php
│   └── pagination.php
├── admin/                 # Halaman admin
│   ├── dashboard.php
│   ├── kategori.php
│   ├── produk.php
│   ├── tambah_produk.php
│   ├── edit_produk.php
│   ├── pelanggan.php
│   ├── pesanan.php
│   ├── detail_pesanan.php
│   ├── pembayaran.php
│   └── laporan.php
├── pelanggan/             # Halaman pelanggan
│   ├── dashboard.php
│   ├── keranjang.php
│   ├── checkout.php
│   ├── riwayat_pesanan.php
│   ├── detail_pesanan.php
│   ├── upload_bukti.php
│   ├── invoice.php
│   └── profil.php
├── actions/               # Pemrosesan POST
│   ├── login_action.php
│   ├── register_action.php
│   ├── kategori_action.php
│   ├── produk_action.php
│   ├── keranjang_action.php
│   ├── checkout_action.php
│   ├── upload_bukti_action.php
│   ├── pembayaran_action.php
│   ├── pesanan_action.php
│   ├── profil_action.php
│   └── export_laporan_csv.php
├── assets/
│   ├── css/style.css
│   ├── js/script.js
│   └── img/produk/
└── uploads/
    ├── produk/
    └── bukti_pembayaran/
```

## Instalasi

1. Copy folder `umkmart` ke `xampp/htdocs/`
2. Start Apache dan MySQL dari XAMPP
3. Buka phpMyAdmin
4. Import `database.sql`
5. Cek kredensial database di `app/config.php`
6. Buka `http://localhost/umkmart/`

## Akun Default

| Role       | Email              | Password  |
|------------|--------------------|-----------|
| Admin      | admin@umkmart.test | admin123  |

## Skenario Demo

1. Buka halaman utama dan jelajahi produk
2. Daftar sebagai pelanggan baru
3. Login dan tambahkan produk ke keranjang
4. Lakukan checkout (pilih Transfer Bank)
5. Upload bukti pembayaran
6. Login sebagai admin untuk verifikasi pembayaran
7. Admin update status pesanan (Diproses → Dikirim → Selesai)
8. Cetak invoice dan laporan penjualan

## Keterbatasan

- Belum ada fitur wishlist
- Belum ada ulasan produk
- Belum ada grafik dashboard
- Belum ada integrasi payment gateway
- Belum ada fitur ongkos kirim otomatis
- Belum ada multi-seller
- PDF menggunakan browser print (bukan library PDF)

## Pengembangan Selanjutnya

- Wishlist dan ulasan produk
- Grafik dashboard interaktif
- Integrasi payment gateway (Midtrans, dll)
- Kalkulasi ongkos kirim otomatis (API RajaOngkir)
- Multi-seller / marketplace
- Notifikasi email

-- UMKMart Database
CREATE DATABASE IF NOT EXISTS umkmart_db;
USE umkmart_db;

-- Users table
CREATE TABLE users (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  no_hp VARCHAR(20),
  alamat TEXT,
  role ENUM('admin','pelanggan') NOT NULL DEFAULT 'pelanggan',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories table
CREATE TABLE kategori (
  id_kategori INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL,
  deskripsi TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE produk (
  id_produk INT AUTO_INCREMENT PRIMARY KEY,
  id_kategori INT NOT NULL,
  nama_produk VARCHAR(150) NOT NULL,
  harga DECIMAL(12,2) NOT NULL DEFAULT 0,
  stok INT NOT NULL DEFAULT 0,
  berat INT DEFAULT 0,
  deskripsi TEXT,
  foto VARCHAR(255),
  label_promo ENUM('ya','tidak') DEFAULT 'tidak',
  status ENUM('aktif','nonaktif') DEFAULT 'aktif',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
);

-- Cart table
CREATE TABLE keranjang (
  id_keranjang INT AUTO_INCREMENT PRIMARY KEY,
  id_user INT NOT NULL,
  id_produk INT NOT NULL,
  jumlah INT NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_user) REFERENCES users(id_user),
  FOREIGN KEY (id_produk) REFERENCES produk(id_produk),
  UNIQUE KEY unique_cart (id_user, id_produk)
);

-- Orders table
CREATE TABLE pesanan (
  id_pesanan INT AUTO_INCREMENT PRIMARY KEY,
  invoice VARCHAR(50) NOT NULL UNIQUE,
  id_user INT NOT NULL,
  nama_penerima VARCHAR(100) NOT NULL,
  no_hp VARCHAR(20) NOT NULL,
  alamat_pengiriman TEXT NOT NULL,
  total DECIMAL(12,2) NOT NULL DEFAULT 0,
  metode_pembayaran ENUM('Transfer Bank','COD') NOT NULL,
  status VARCHAR(50) NOT NULL DEFAULT 'Menunggu Pembayaran',
  catatan TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_user) REFERENCES users(id_user)
);

-- Order details table
CREATE TABLE detail_pesanan (
  id_detail INT AUTO_INCREMENT PRIMARY KEY,
  id_pesanan INT NOT NULL,
  id_produk INT NOT NULL,
  harga DECIMAL(12,2) NOT NULL,
  jumlah INT NOT NULL,
  subtotal DECIMAL(12,2) NOT NULL,
  FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan),
  FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
);

-- Payments table
CREATE TABLE pembayaran (
  id_pembayaran INT AUTO_INCREMENT PRIMARY KEY,
  id_pesanan INT NOT NULL UNIQUE,
  nama_pengirim VARCHAR(100) NOT NULL,
  tanggal_transfer DATE NOT NULL,
  bukti_bayar VARCHAR(255) NOT NULL,
  status_verifikasi ENUM('pending','valid','tidak_valid') DEFAULT 'pending',
  catatan_admin TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan)
);

-- =============================================
-- SEED DATA
-- =============================================

-- Admin account (password: admin123)
INSERT INTO users (nama, email, password, role) VALUES
('Admin UMKMart', 'admin@umkmart.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Categories
INSERT INTO kategori (nama_kategori, deskripsi) VALUES
('Makanan', 'Produk makanan ringan dan berat'),
('Minuman', 'Minuman segar dan tradisional'),
('Fashion', 'Pakaian dan aksesoris fashion'),
('Kerajinan', 'Kerajinan tangan lokal'),
('Aksesoris', 'Aksesoris dan perhiasan'),
('Produk Digital', 'Produk digital dan template');

-- Sample products
INSERT INTO produk (id_kategori, nama_produk, harga, stok, berat, deskripsi, foto, label_promo, status) VALUES
(1, 'Keripik Pisang Original', 15000, 50, 250, 'Keripik pisang original renyah dari pisang pilihan, tanpa pengawet.', 'sample-makanan.jpg', 'tidak', 'aktif'),
(1, 'Keripik Pisang Cokelat', 18000, 30, 250, 'Keripik pisang lapis cokelat, cocok untuk cemilan.', NULL, 'ya', 'aktif'),
(2, 'Kopi Robusta Lokal', 35000, 40, 200, 'Kopi robusta asli petani lokal, rasa kuat dan nikmat.', 'sample-minuman.jpg', 'tidak', 'aktif'),
(2, 'Kopi Arabika Premium', 55000, 20, 200, 'Kopi arabika premium dengan aroma khas.', NULL, 'ya', 'aktif'),
(3, 'Tas Rajut Handmade', 85000, 15, 500, 'Tas rajut handmade, unik dan berkualitas.', 'sample-kerajinan.jpg', 'tidak', 'aktif'),
(3, 'Kaos Lokal Premium', 65000, 25, 300, 'Kaos katun premium produksi lokal, nyaman dipakai.', 'sample-fashion.jpg', 'tidak', 'aktif'),
(4, 'Gelang Manik-Manik', 25000, 60, 50, 'Gelang manik-manik cantik buatan pengrajin lokal.', 'sample-aksesoris.jpg', 'tidak', 'aktif'),
(5, 'Bros Batik', 20000, 45, 30, 'Bros batik cantik untuk melengkapi penampilan.', NULL, 'ya', 'aktif'),
(6, 'Template Undangan Digital', 15000, 100, 0, 'Template undangan digital siap edit format PNG/PDF.', 'sample-digital.jpg', 'tidak', 'aktif'),
(6, 'Desain Logo UMKM', 50000, 100, 0, 'Jasa desain logo khusus UMKM dengan revisi 2x.', NULL, 'tidak', 'aktif');

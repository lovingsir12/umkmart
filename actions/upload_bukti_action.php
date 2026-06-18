<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';
require_once '../app/order_functions.php';
require_once '../app/payment_functions.php';
require_once '../app/upload.php';

require_pelanggan();

if (!is_post()) {
    redirect(BASE_URL . 'pelanggan/riwayat_pesanan.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? '')) {
    set_flash('error', 'Token tidak valid.');
    redirect(BASE_URL . 'pelanggan/riwayat_pesanan.php');
}

$id_pesanan = (int)($_POST['id_pesanan'] ?? 0);
$id_user = current_user_id();
$nama_pengirim = trim($_POST['nama_pengirim'] ?? '');
$tanggal_transfer = $_POST['tanggal_transfer'] ?? '';

// Validate ownership
$order = get_order_by_id($id_pesanan);
if (!$order || (int)$order['id_user'] !== $id_user) {
    set_flash('error', 'Pesanan tidak ditemukan.');
    redirect(BASE_URL . 'pelanggan/riwayat_pesanan.php');
}

// Only for Transfer Bank
if ($order['metode_pembayaran'] !== 'Transfer Bank') {
    set_flash('error', 'Pembayaran COD tidak memerlukan upload bukti.');
    redirect(BASE_URL . 'pelanggan/riwayat_pesanan.php');
}

// Check status
if (!in_array($order['status'], ['Menunggu Pembayaran', 'Menunggu Verifikasi'])) {
    set_flash('error', 'Pesanan tidak dalam status yang memerlukan upload bukti.');
    redirect(BASE_URL . 'pelanggan/detail_pesanan.php?id=' . $id_pesanan);
}

// Check if payment already exists and is pending/valid
$existing = get_payment_by_order($id_pesanan);
if ($existing && in_array($existing['status_verifikasi'], ['pending', 'valid'])) {
    set_flash('error', 'Bukti pembayaran sudah diupload dan sedang diproses.');
    redirect(BASE_URL . 'pelanggan/detail_pesanan.php?id=' . $id_pesanan);
}

if ($nama_pengirim === '' || $tanggal_transfer === '') {
    set_flash('error', 'Nama pengirim dan tanggal transfer wajib diisi.');
    redirect(BASE_URL . 'pelanggan/upload_bukti.php?id=' . $id_pesanan);
}

if (!isset($_FILES['bukti_bayar']) || $_FILES['bukti_bayar']['error'] !== UPLOAD_ERR_OK) {
    set_flash('error', 'Bukti pembayaran wajib diupload.');
    redirect(BASE_URL . 'pelanggan/upload_bukti.php?id=' . $id_pesanan);
}

$bukti = upload_payment_proof($_FILES['bukti_bayar']);
if (!$bukti) {
    set_flash('error', 'Gagal mengupload bukti. Pastikan format JPG/PNG/PDF dan maksimal 2 MB.');
    redirect(BASE_URL . 'pelanggan/upload_bukti.php?id=' . $id_pesanan);
}

// If there's a rejected payment, update it; otherwise insert
if ($existing) {
    query_affect("UPDATE pembayaran SET nama_pengirim=?, tanggal_transfer=?, bukti_bayar=?, status_verifikasi='pending' WHERE id_pesanan=?", 'sssi', [$nama_pengirim, $tanggal_transfer, $bukti, $id_pesanan]);
} else {
    add_payment($id_pesanan, $nama_pengirim, $tanggal_transfer, $bukti);
}

update_order_status($id_pesanan, 'Menunggu Verifikasi');
set_flash('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi admin.');
redirect(BASE_URL . 'pelanggan/detail_pesanan.php?id=' . $id_pesanan);

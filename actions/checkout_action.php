<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';
require_once '../app/cart_functions.php';
require_once '../app/order_functions.php';
require_once '../app/product_functions.php';

require_pelanggan();

if (!is_post()) {
    redirect(BASE_URL . 'pelanggan/keranjang.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? '')) {
    set_flash('error', 'Token tidak valid.');
    redirect(BASE_URL . 'pelanggan/checkout.php');
}

$id_user = current_user_id();
$nama_penerima = trim($_POST['nama_penerima'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$alamat = trim($_POST['alamat_pengiriman'] ?? '');
$metode = $_POST['metode_pembayaran'] ?? '';
$catatan = trim($_POST['catatan'] ?? '');

// Validate
if ($nama_penerima === '' || $no_hp === '' || $alamat === '') {
    set_flash('error', 'Nama penerima, nomor HP, dan alamat wajib diisi.');
    redirect(BASE_URL . 'pelanggan/checkout.php');
}

if (!in_array($metode, ['Transfer Bank', 'COD'])) {
    set_flash('error', 'Metode pembayaran tidak valid.');
    redirect(BASE_URL . 'pelanggan/checkout.php');
}

// Get cart
$cart_items = get_cart_items($id_user);
if (empty($cart_items)) {
    set_flash('error', 'Keranjang belanja masih kosong.');
    redirect(BASE_URL . 'pelanggan/keranjang.php');
}

// Begin transaction
$db = get_db();
$db->begin_transaction();

try {
    $invoice = generate_invoice();
    $total = 0;

    // Calculate total and check stock
    foreach ($cart_items as $item) {
        if ($item['status'] !== 'aktif') {
            throw new Exception('Produk ' . e($item['nama_produk']) . ' tidak tersedia.');
        }
        if ($item['jumlah'] > $item['stok']) {
            throw new Exception('Stok ' . e($item['nama_produk']) . ' tidak mencukupi. Tersedia: ' . $item['stok']);
        }
        $total += $item['harga'] * $item['jumlah'];
    }

    // Create order
    $id_pesanan = create_order($id_user, $invoice, $nama_penerima, $no_hp, $alamat, $total, $metode, $catatan);

    // Create order details and reduce stock
    foreach ($cart_items as $item) {
        $subtotal = $item['harga'] * $item['jumlah'];
        add_order_detail($id_pesanan, $item['id_produk'], $item['harga'], $item['jumlah'], $subtotal);

        // Reduce stock
        $new_stok = $item['stok'] - $item['jumlah'];
        query_affect("UPDATE produk SET stok=? WHERE id_produk=?", 'ii', [$new_stok, $item['id_produk']]);
    }

    // Clear cart
    clear_cart($id_user);

    $db->commit();

    set_flash('success', 'Pesanan berhasil dibuat. Invoice: ' . $invoice);
    redirect(BASE_URL . 'pelanggan/detail_pesanan.php?id=' . $id_pesanan);

} catch (Exception $e) {
    $db->rollback();
    set_flash('error', $e->getMessage());
    redirect(BASE_URL . 'pelanggan/checkout.php');
}

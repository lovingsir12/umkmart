<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';
require_once '../app/cart_functions.php';
require_once '../app/product_functions.php';

require_pelanggan();

if (!is_post()) {
    redirect(BASE_URL . 'produk.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? '')) {
    set_flash('error', 'Token tidak valid.');
    redirect(BASE_URL . 'produk.php');
}

$action = $_POST['action'] ?? '';
$id_user = current_user_id();

switch ($action) {
    case 'add':
        $id_produk = (int)($_POST['id_produk'] ?? 0);
        $jumlah = max(1, (int)($_POST['jumlah'] ?? 1));

        $product = get_product_by_id($id_produk);
        if (!$product || $product['status'] !== 'aktif') {
            set_flash('error', 'Produk tidak ditemukan atau tidak aktif.');
            redirect(BASE_URL . 'produk.php');
        }

        if ($jumlah > $product['stok']) {
            set_flash('error', 'Stok produk tidak mencukupi.');
            redirect(BASE_URL . 'detail_produk.php?id=' . $id_produk);
        }

        add_to_cart($id_user, $id_produk, $jumlah);
        set_flash('success', 'Produk berhasil ditambahkan ke keranjang.');
        redirect(BASE_URL . 'pelanggan/keranjang.php');
        break;

    case 'update':
        $id_keranjang = (int)($_POST['id_keranjang'] ?? 0);
        $jumlah = max(1, (int)($_POST['jumlah'] ?? 1));
        update_cart_quantity($id_keranjang, $jumlah, $id_user);
        set_flash('success', 'Jumlah berhasil diperbarui.');
        redirect(BASE_URL . 'pelanggan/keranjang.php');
        break;

    case 'delete':
        $id_keranjang = (int)($_POST['id_keranjang'] ?? 0);
        remove_from_cart($id_keranjang, $id_user);
        set_flash('success', 'Produk dihapus dari keranjang.');
        redirect(BASE_URL . 'pelanggan/keranjang.php');
        break;

    default:
        redirect(BASE_URL . 'pelanggan/keranjang.php');
}

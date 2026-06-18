<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';
require_once '../app/order_functions.php';

require_admin();

if (!is_post()) {
    redirect(BASE_URL . 'admin/pesanan.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? '')) {
    set_flash('error', 'Token tidak valid.');
    redirect(BASE_URL . 'admin/pesanan.php');
}

$id_pesanan = (int)($_POST['id_pesanan'] ?? 0);
$status_baru = $_POST['status'] ?? '';

$order = get_order_by_id($id_pesanan);
if (!$order) {
    set_flash('error', 'Pesanan tidak ditemukan.');
    redirect(BASE_URL . 'admin/pesanan.php');
}

$valid = get_valid_status_transitions($order['status']);
if (!in_array($status_baru, $valid)) {
    set_flash('error', 'Transisi status tidak valid.');
    redirect(BASE_URL . 'admin/detail_pesanan.php?id=' . $id_pesanan);
}

update_order_status($id_pesanan, $status_baru);
set_flash('success', 'Status pesanan berhasil diperbarui menjadi ' . $status_baru . '.');
redirect(BASE_URL . 'admin/detail_pesanan.php?id=' . $id_pesanan);

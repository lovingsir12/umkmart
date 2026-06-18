<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';
require_once '../app/payment_functions.php';
require_once '../app/order_functions.php';

require_admin();

if (!is_post()) {
    redirect(BASE_URL . 'admin/pembayaran.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? '')) {
    set_flash('error', 'Token tidak valid.');
    redirect(BASE_URL . 'admin/pembayaran.php');
}

$action = $_POST['action'] ?? '';
$id_pesanan = (int)($_POST['id_pesanan'] ?? 0);

$payment = get_payment_by_order($id_pesanan);
if (!$payment) {
    set_flash('error', 'Data pembayaran tidak ditemukan.');
    redirect(BASE_URL . 'admin/pembayaran.php');
}

if ($payment['status_verifikasi'] !== 'pending') {
    set_flash('error', 'Pembayaran sudah diverifikasi sebelumnya.');
    redirect(BASE_URL . 'admin/pembayaran.php');
}

switch ($action) {
    case 'approve':
        verify_payment($id_pesanan, 'valid');
        update_order_status($id_pesanan, 'Diproses');
        set_flash('success', 'Pembayaran divalidasi. Pesanan diproses.');
        break;

    case 'reject':
        verify_payment($id_pesanan, 'tidak_valid');
        update_order_status($id_pesanan, 'Menunggu Pembayaran');
        set_flash('success', 'Pembayaran ditolak. Status kembali ke Menunggu Pembayaran.');
        break;

    default:
        set_flash('error', 'Aksi tidak valid.');
}

redirect(BASE_URL . 'admin/pembayaran.php');

<?php
// UMKMart - Download Invoice as HTML file
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';
require_once '../app/order_functions.php';
require_once '../app/product_functions.php';

require_pelanggan();

$id_user = current_user_id();
$id_pesanan = (int)($_GET['id'] ?? 0);

$order = query("SELECT * FROM pesanan WHERE id_pesanan=? AND id_user=?", 'ii', [$id_pesanan, $id_user])->fetch_assoc();

if (!$order) {
    set_flash('error', 'Pesanan tidak ditemukan.');
    redirect(BASE_URL . 'pelanggan/riwayat_pesanan.php');
}

$details = get_order_details($id_pesanan);

// Set download headers
header('Content-Type: text/html; charset=utf-8');
header('Content-Disposition: attachment; filename="invoice-' . $order['invoice'] . '.html"');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice - <?= e($order['invoice']) ?> | UMKMart</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; color: #333; }
        h2 { text-align: center; color: #2e7d32; margin-bottom: 5px; }
        .subtitle { text-align: center; color: #6b7280; font-size: 14px; margin-bottom: 20px; }
        .info { display: grid; grid-template-columns: 1fr 1fr; gap: 5px; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #e5e7eb; }
        .info div { font-size: 14px; }
        .customer { margin-bottom: 20px; }
        .customer h3 { font-size: 16px; margin-bottom: 5px; }
        .customer p { font-size: 14px; margin: 3px 0; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background: #e8f5e9; text-align: left; padding: 8px 12px; font-size: 14px; border-bottom: 1px solid #e5e7eb; }
        td { padding: 8px 12px; font-size: 14px; border-bottom: 1px solid #e5e7eb; }
        .total { text-align: right; font-size: 18px; font-weight: bold; color: #2e7d32; }
        .footer-text { text-align: center; color: #6b7280; font-size: 12px; margin-top: 30px; }
        .right { text-align: right; }
        .center { text-align: center; }
    </style>
</head>
<body>
    <h2>UMKMart</h2>
    <p class="subtitle">Invoice Pembelian</p>

    <div class="info">
        <div><strong>Invoice:</strong> <?= e($order['invoice']) ?></div>
        <div><strong>Tanggal:</strong> <?= tanggal_indo($order['created_at']) ?></div>
        <div><strong>Status:</strong> <?= e($order['status']) ?></div>
        <div><strong>Metode Pembayaran:</strong> <?= e($order['metode_pembayaran']) ?></div>
    </div>

    <div class="customer">
        <h3>Informasi Pelanggan</h3>
        <p><strong>Nama Penerima:</strong> <?= e($order['nama_penerima']) ?></p>
        <p><strong>No HP:</strong> <?= e($order['no_hp']) ?></p>
        <p><strong>Alamat:</strong> <?= e($order['alamat_pengiriman']) ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th class="center">Jumlah</th>
                <th class="right">Harga</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($details as $d): ?>
            <tr>
                <td><?= e($d['nama_produk'] ?? '') ?></td>
                <td class="center"><?= (int)$d['jumlah'] ?></td>
                <td class="right"><?= rupiah($d['harga']) ?></td>
                <td class="right"><?= rupiah($d['subtotal']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="total">Total: <?= rupiah($order['total']) ?></div>

    <p class="footer-text">Terima kasih telah berbelanja di UMKMart.</p>
</body>
</html>

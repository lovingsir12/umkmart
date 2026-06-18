<?php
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

$page_title = 'Invoice - ' . $order['invoice'];
require_once '../templates/header.php';
require_once '../templates/navbar.php';
?>

<div class="container mt-3 mb-4">
    <div class="no-print" style="margin-bottom: 1rem;">
        <a href="<?= BASE_URL ?>actions/download_invoice.php?id=<?= $id_pesanan ?>" class="button button-secondary">Download Invoice</a>
        <a href="<?= BASE_URL ?>pelanggan/detail_pesanan.php?id=<?= $id_pesanan ?>" class="button button-outline">Kembali</a>
    </div>

    <div class="invoice">
        <h2>UMKMart</h2>
        <p class="text-center text-muted" style="margin-bottom: 1.5rem;">Invoice Pembelian</p>

        <div class="invoice-info">
            <div><strong>Invoice:</strong> <?= e($order['invoice']) ?></div>
            <div><strong>Tanggal:</strong> <?= tanggal_indo($order['created_at']) ?></div>
            <div><strong>Status:</strong> <span class="status-badge status-<?= e(str_replace(' ', '-', $order['status'])) ?>"><?= e($order['status']) ?></span></div>
            <div><strong>Metode Pembayaran:</strong> <?= e($order['metode_pembayaran']) ?></div>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <h3 style="font-size: 1rem; margin-bottom: 0.5rem;">Informasi Pelanggan</h3>
            <p><strong>Nama Penerima:</strong> <?= e($order['nama_penerima']) ?></p>
            <p><strong>No HP:</strong> <?= e($order['no_hp']) ?></p>
            <p><strong>Alamat:</strong> <?= e($order['alamat_pengiriman']) ?></p>
        </div>

        <table style="margin-bottom: 1.5rem;">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th style="text-align: center;">Jumlah</th>
                    <th style="text-align: right;">Harga</th>
                    <th style="text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($details as $d): ?>
                    <tr>
                        <td><?= e($d['nama_produk'] ?? '') ?></td>
                        <td style="text-align: center;"><?= (int)$d['jumlah'] ?></td>
                        <td style="text-align: right;"><?= rupiah($d['harga']) ?></td>
                        <td style="text-align: right;"><?= rupiah($d['subtotal']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="text-align: right; font-size: 1.2rem; font-weight: 700; color: var(--primary);">
            Total: <?= rupiah($order['total']) ?>
        </div>

        <p class="text-center text-muted mt-3" style="font-size: 0.85rem;">
            Terima kasih telah berbelanja di UMKMart.
        </p>
    </div>
</div>

<?php require_once '../templates/footer.php'; ?>

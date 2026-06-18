<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';
require_once '../app/order_functions.php';
require_once '../app/payment_functions.php';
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
$payment = get_payment_by_order($id_pesanan);

$page_title = 'Detail Pesanan';
require_once '../templates/header.php';
require_once '../templates/navbar.php';
?>

<div class="dashboard-layout">
    <?php require_once '../templates/sidebar_pelanggan.php'; ?>
    <main class="dashboard-content">
        <h1 class="page-title">Detail Pesanan</h1>
        <?php require_once '../templates/flash.php'; ?>

        <!-- Order Info -->
        <div class="card mb-3">
            <h2 style="font-size: 1.1rem; margin-bottom: 1rem;">Informasi Pesanan</h2>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                <div><strong>Invoice:</strong> <?= e($order['invoice']) ?></div>
                <div><strong>Status:</strong> <span class="status-badge status-<?= e(str_replace(' ', '-', $order['status'])) ?>"><?= e($order['status']) ?></span></div>
                <div><strong>Tanggal:</strong> <?= tanggal_indo($order['created_at']) ?></div>
                <div><strong>Metode:</strong> <?= e($order['metode_pembayaran']) ?></div>
                <div><strong>Total:</strong> <?= rupiah($order['total']) ?></div>
                <div><strong>Catatan:</strong> <?= e($order['catatan'] ?? '-') ?></div>
            </div>
        </div>

        <!-- Shipping Info -->
        <div class="card mb-3">
            <h2 style="font-size: 1.1rem; margin-bottom: 1rem;">Pengiriman</h2>
            <div><strong>Nama Penerima:</strong> <?= e($order['nama_penerima']) ?></div>
            <div><strong>No HP:</strong> <?= e($order['no_hp']) ?></div>
            <div><strong>Alamat:</strong> <?= e($order['alamat_pengiriman']) ?></div>
        </div>

        <!-- Products -->
        <div class="card mb-3">
            <h2 style="font-size: 1.1rem; margin-bottom: 1rem;">Produk</h2>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($details as $d): ?>
                            <tr>
                                <td><?= e($d['nama_produk'] ?? '') ?></td>
                                <td><?= rupiah($d['harga']) ?></td>
                                <td><?= (int)$d['jumlah'] ?></td>
                                <td><?= rupiah($d['subtotal']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Payment Info -->
        <?php if ($payment): ?>
        <div class="card mb-3">
            <h2 style="font-size: 1.1rem; margin-bottom: 1rem;">Pembayaran</h2>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                <div><strong>Nama Pengirim:</strong> <?= e($payment['nama_pengirim']) ?></div>
                <div><strong>Tanggal Transfer:</strong> <?= e($payment['tanggal_transfer']) ?></div>
                <div><strong>Status:</strong> <span class="status-badge" style="background: <?= $payment['status_verifikasi'] === 'valid' ? '#dcfce7' : ($payment['status_verifikasi'] === 'tidak_valid' ? '#fee2e2' : '#fef3c7') ?>; color: <?= $payment['status_verifikasi'] === 'valid' ? '#166534' : ($payment['status_verifikasi'] === 'tidak_valid' ? '#991b1b' : '#92400e') ?>;"><?= e($payment['status_verifikasi']) ?></span></div>
                <?php if ($payment['status_verifikasi'] === 'tidak_valid' && !empty($payment['catatan_admin'])): ?>
                    <div style="grid-column: 1 / -1;"><strong>Catatan Admin:</strong> <?= e($payment['catatan_admin']) ?></div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Actions -->
        <div class="no-print" style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
            <a href="<?= BASE_URL ?>pelanggan/riwayat_pesanan.php" class="button button-outline">Kembali</a>
            
            <?php if ($order['metode_pembayaran'] === 'Transfer Bank'): ?>
                <?php if (in_array($order['status'], ['Menunggu Pembayaran'])): ?>
                    <a href="<?= BASE_URL ?>pelanggan/upload_bukti.php?id=<?= $order['id_pesanan'] ?>" class="button button-primary">Upload Bukti Pembayaran</a>
                <?php elseif ($order['status'] === 'Menunggu Verifikasi' && $payment && $payment['status_verifikasi'] === 'tidak_valid'): ?>
                    <a href="<?= BASE_URL ?>pelanggan/upload_bukti.php?id=<?= $order['id_pesanan'] ?>" class="button button-primary">Upload Ulang Bukti</a>
                <?php endif; ?>
            <?php endif; ?>

            <a href="<?= BASE_URL ?>pelanggan/invoice.php?id=<?= $order['id_pesanan'] ?>" class="button button-secondary">Cetak Invoice</a>
        </div>
    </main>
</div>

<?php require_once '../templates/footer.php'; ?>

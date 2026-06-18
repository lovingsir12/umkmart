<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';
require_once '../app/order_functions.php';

require_pelanggan();

$id_user = current_user_id();
$orders = get_user_orders($id_user);

$page_title = 'Riwayat Pesanan';
require_once '../templates/header.php';
require_once '../templates/navbar.php';
?>

<div class="dashboard-layout">
    <?php require_once '../templates/sidebar_pelanggan.php'; ?>
    <main class="dashboard-content">
        <h1 class="page-title">Riwayat Pesanan</h1>
        <?php require_once '../templates/flash.php'; ?>

        <div class="card">
            <?php if (!empty($orders)): ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $o): ?>
                                <tr>
                                    <td><?= e($o['invoice']) ?></td>
                                    <td><?= tanggal_indo($o['created_at']) ?></td>
                                    <td><?= rupiah($o['total']) ?></td>
                                    <td><?= e($o['metode_pembayaran']) ?></td>
                                    <td><span class="status-badge status-<?= e(str_replace(' ', '-', $o['status'])) ?>"><?= e($o['status']) ?></span></td>
                                    <td class="table-actions">
                                        <a href="<?= BASE_URL ?>pelanggan/detail_pesanan.php?id=<?= $o['id_pesanan'] ?>" class="button button-small button-outline">Detail</a>
                                        <?php if ($o['metode_pembayaran'] === 'Transfer Bank' && $o['status'] === 'Menunggu Pembayaran'): ?>
                                            <a href="<?= BASE_URL ?>pelanggan/upload_bukti.php?id=<?= $o['id_pesanan'] ?>" class="button button-small button-primary">Upload Bukti</a>
                                        <?php endif; ?>
                                        <a href="<?= BASE_URL ?>pelanggan/invoice.php?id=<?= $o['id_pesanan'] ?>" class="button button-small button-outline">Invoice</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <p>Belum ada pesanan.</p>
                    <a href="<?= BASE_URL ?>produk.php" class="button button-primary mt-2">Belanja Sekarang</a>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php require_once '../templates/footer.php'; ?>

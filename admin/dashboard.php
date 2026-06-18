<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';
require_once '../app/report_functions.php';

require_admin();

$page_title = 'Dashboard Admin';
$stats = get_dashboard_stats();
$latest_orders = get_latest_orders(5);

require_once '../templates/header.php';
require_once '../templates/navbar.php';
?>

<div class="dashboard-layout">
    <?php require_once '../templates/sidebar_admin.php'; ?>
    <main class="dashboard-content">
        <h1 class="page-title">Dashboard</h1>
        <?php require_once '../templates/flash.php'; ?>

        <!-- Stat Cards -->
        <div class="product-grid" style="margin-bottom: 2rem;">
            <div class="dashboard-stat-card">
                <span class="stat-number"><?= $stats['total_produk'] ?></span>
                <span class="stat-label">Total Produk</span>
            </div>
            <div class="dashboard-stat-card">
                <span class="stat-number"><?= $stats['total_kategori'] ?></span>
                <span class="stat-label">Total Kategori</span>
            </div>
            <div class="dashboard-stat-card">
                <span class="stat-number"><?= $stats['total_pelanggan'] ?></span>
                <span class="stat-label">Total Pelanggan</span>
            </div>
            <div class="dashboard-stat-card">
                <span class="stat-number"><?= $stats['total_pesanan'] ?></span>
                <span class="stat-label">Total Pesanan</span>
            </div>
            <div class="dashboard-stat-card">
                <span class="stat-number"><?= rupiah($stats['total_pendapatan']) ?></span>
                <span class="stat-label">Total Pendapatan</span>
            </div>
        </div>

        <!-- Shortcuts -->
        <div style="display: flex; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 2rem;">
            <a href="<?= BASE_URL ?>admin/produk.php" class="button button-primary">Kelola Produk</a>
            <a href="<?= BASE_URL ?>admin/kategori.php" class="button button-outline">Kelola Kategori</a>
            <a href="<?= BASE_URL ?>admin/pesanan.php" class="button button-outline">Kelola Pesanan</a>
            <a href="<?= BASE_URL ?>admin/pembayaran.php" class="button button-outline">Verifikasi Pembayaran</a>
            <a href="<?= BASE_URL ?>admin/laporan.php" class="button button-outline">Laporan Penjualan</a>
        </div>

        <!-- Latest Orders -->
        <div class="card">
            <div class="card-header">
                <h2>Pesanan Terbaru</h2>
                <a href="<?= BASE_URL ?>admin/pesanan.php" class="button button-small button-outline">Lihat Semua</a>
            </div>
            <?php if (!empty($latest_orders)): ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($latest_orders as $order): ?>
                                <tr>
                                    <td><?= e($order['invoice']) ?></td>
                                    <td><?= e($order['nama_pelanggan'] ?? '') ?></td>
                                    <td><?= rupiah($order['total']) ?></td>
                                    <td><span class="status-badge status-<?= e(str_replace(' ', '-', $order['status'])) ?>"><?= e($order['status']) ?></span></td>
                                    <td><a href="<?= BASE_URL ?>admin/detail_pesanan.php?id=<?= $order['id_pesanan'] ?>" class="button button-small button-outline">Detail</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state"><p>Belum ada pesanan.</p></div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php require_once '../templates/footer.php'; ?>

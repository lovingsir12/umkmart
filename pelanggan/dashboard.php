<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';

require_pelanggan();

$id_user = current_user_id();

// Order counts
$total_orders = query("SELECT COUNT(*) as total FROM pesanan WHERE id_user=?", 'i', [$id_user])->fetch_assoc()['total'];
$menunggu = query("SELECT COUNT(*) as total FROM pesanan WHERE id_user=? AND status='Menunggu Pembayaran'", 'i', [$id_user])->fetch_assoc()['total'];
$diproses = query("SELECT COUNT(*) as total FROM pesanan WHERE id_user=? AND status='Diproses'", 'i', [$id_user])->fetch_assoc()['total'];
$selesai = query("SELECT COUNT(*) as total FROM pesanan WHERE id_user=? AND status='Selesai'", 'i', [$id_user])->fetch_assoc()['total'];

// Latest orders
$latest = query("SELECT * FROM pesanan WHERE id_user=? ORDER BY created_at DESC LIMIT 5", 'i', [$id_user])->fetch_all(MYSQLI_ASSOC);

$page_title = 'Dashboard Saya';
require_once '../templates/header.php';
require_once '../templates/navbar.php';
?>

<div class="dashboard-layout">
    <?php require_once '../templates/sidebar_pelanggan.php'; ?>
    <main class="dashboard-content">
        <h1 class="page-title">Halo, <?= e(current_user_name()) ?>!</h1>
        <?php require_once '../templates/flash.php'; ?>

        <!-- Stats -->
        <div class="product-grid" style="margin-bottom: 2rem;">
            <div class="dashboard-stat-card">
                <span class="stat-number"><?= $total_orders ?></span>
                <span class="stat-label">Total Pesanan</span>
            </div>
            <div class="dashboard-stat-card" style="border-left-color: var(--warning);">
                <span class="stat-number" style="color: var(--warning);"><?= $menunggu ?></span>
                <span class="stat-label">Menunggu Pembayaran</span>
            </div>
            <div class="dashboard-stat-card" style="border-left-color: var(--info);">
                <span class="stat-number" style="color: var(--info);"><?= $diproses ?></span>
                <span class="stat-label">Diproses</span>
            </div>
            <div class="dashboard-stat-card" style="border-left-color: var(--success);">
                <span class="stat-number" style="color: var(--success);"><?= $selesai ?></span>
                <span class="stat-label">Selesai</span>
            </div>
        </div>

        <!-- Shortcuts -->
        <div style="display: flex; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 2rem;">
            <a href="<?= BASE_URL ?>produk.php" class="button button-primary">Belanja Sekarang</a>
            <a href="<?= BASE_URL ?>pelanggan/keranjang.php" class="button button-outline">Lihat Keranjang</a>
            <a href="<?= BASE_URL ?>pelanggan/riwayat_pesanan.php" class="button button-outline">Riwayat Pesanan</a>
        </div>

        <!-- Latest Orders -->
        <div class="card">
            <div class="card-header">
                <h2>Pesanan Terbaru</h2>
                <a href="<?= BASE_URL ?>pelanggan/riwayat_pesanan.php" class="button button-small button-outline">Lihat Semua</a>
            </div>
            <?php if (!empty($latest)): ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($latest as $o): ?>
                                <tr>
                                    <td><?= e($o['invoice']) ?></td>
                                    <td><?= rupiah($o['total']) ?></td>
                                    <td><span class="status-badge status-<?= e(str_replace(' ', '-', $o['status'])) ?>"><?= e($o['status']) ?></span></td>
                                    <td><?= tanggal_indo($o['created_at']) ?></td>
                                    <td><a href="<?= BASE_URL ?>pelanggan/detail_pesanan.php?id=<?= $o['id_pesanan'] ?>" class="button button-small button-outline">Detail</a></td>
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

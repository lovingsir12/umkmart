<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';
require_once '../app/report_functions.php';

require_admin();

$page_title = 'Laporan Penjualan';

$tanggal_awal = $_GET['tanggal_awal'] ?? '';
$tanggal_akhir = $_GET['tanggal_akhir'] ?? '';
$status_filter = $_GET['status'] ?? '';

$report = get_report_data($tanggal_awal, $tanggal_akhir, $status_filter);
$orders = $report['orders'];

require_once '../templates/header.php';
require_once '../templates/navbar.php';
?>

<div class="dashboard-layout">
    <?php require_once '../templates/sidebar_admin.php'; ?>
    <main class="dashboard-content">
        <h1 class="page-title">Laporan Penjualan</h1>
        <?php require_once '../templates/flash.php'; ?>

        <!-- Filter -->
        <form class="filter-bar" method="GET" action="<?= BASE_URL ?>admin/laporan.php">
            <div class="form-group">
                <label for="tanggal_awal">Tanggal Awal</label>
                <input type="date" name="tanggal_awal" id="tanggal_awal" class="form-control" value="<?= e($tanggal_awal) ?>">
            </div>
            <div class="form-group">
                <label for="tanggal_akhir">Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-control" value="<?= e($tanggal_akhir) ?>">
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" id="status" class="form-control">
                    <option value="">Semua Status</option>
                    <?php foreach (['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'] as $s): ?>
                        <option value="<?= e($s) ?>" <?= $status_filter === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="button button-primary">Tampilkan</button>
            <?php if ($tanggal_awal !== '' || $tanggal_akhir !== '' || $status_filter !== ''): ?>
                <a href="<?= BASE_URL ?>admin/laporan.php" class="button button-outline">Reset</a>
            <?php endif; ?>
        </form>

        <!-- Summary -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
            <div class="dashboard-stat-card">
                <span class="stat-number"><?= $report['total_count'] ?></span>
                <span class="stat-label">Total Transaksi</span>
            </div>
            <div class="dashboard-stat-card">
                <span class="stat-number"><?= rupiah($report['total_revenue']) ?></span>
                <span class="stat-label">Total Pendapatan</span>
            </div>
        </div>

        <!-- Actions -->
        <div class="no-print" style="display: flex; gap: 0.75rem; margin-bottom: 1rem; flex-wrap: wrap;">
            <a href="<?= BASE_URL ?>actions/download_laporan.php?<?= e(http_build_query($_GET)) ?>" class="button button-secondary">Download Laporan</a>
            <a href="<?= BASE_URL ?>actions/export_laporan_csv.php?<?= e(http_build_query($_GET)) ?>" class="button button-outline">Export CSV</a>
        </div>

        <!-- Report Table -->
        <div class="card">
            <?php if (!empty($orders)): ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Pelanggan</th>
                                <th>Tanggal</th>
                                <th>Metode</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $o): ?>
                                <tr>
                                    <td><?= e($o['invoice']) ?></td>
                                    <td><?= e($o['nama_pelanggan'] ?? '') ?></td>
                                    <td><?= tanggal_indo($o['created_at']) ?></td>
                                    <td><?= e($o['metode_pembayaran']) ?></td>
                                    <td><?= rupiah($o['total']) ?></td>
                                    <td><span class="status-badge status-<?= e(str_replace(' ', '-', $o['status'])) ?>"><?= e($o['status']) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state"><p>Belum ada laporan.</p></div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php require_once '../templates/footer.php'; ?>

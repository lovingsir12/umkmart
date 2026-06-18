<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';
require_once '../app/order_functions.php';

require_admin();

$page_title = 'Pesanan';

$search = trim($_GET['search'] ?? '');
$status_filter = $_GET['status'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 15;

$result = get_all_orders($search, $status_filter, $page, $limit);
$orders = $result['orders'];
$total_pages = $result['total_pages'];

require_once '../templates/header.php';
require_once '../templates/navbar.php';
?>

<div class="dashboard-layout">
    <?php require_once '../templates/sidebar_admin.php'; ?>
    <main class="dashboard-content">
        <h1 class="page-title">Pesanan</h1>
        <?php require_once '../templates/flash.php'; ?>

        <!-- Filter -->
        <form class="filter-bar" method="GET" action="<?= BASE_URL ?>admin/pesanan.php">
            <div class="form-group">
                <label for="search">Cari (Invoice / Pelanggan)</label>
                <input type="text" name="search" id="search" class="form-control" placeholder="Invoice atau nama..." value="<?= e($search) ?>">
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" id="status" class="form-control">
                    <option value="">Semua Status</option>
                    <?php foreach (get_order_statuses() as $s): ?>
                        <option value="<?= e($s) ?>" <?= $status_filter === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="button button-primary">Cari</button>
            <?php if ($search !== '' || $status_filter !== ''): ?>
                <a href="<?= BASE_URL ?>admin/pesanan.php" class="button button-outline">Reset</a>
            <?php endif; ?>
        </form>

        <!-- Orders Table -->
        <div class="card">
            <?php if (!empty($orders)): ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $o): ?>
                                <tr>
                                    <td><?= e($o['invoice']) ?></td>
                                    <td><?= e($o['nama_pelanggan'] ?? '') ?></td>
                                    <td><?= rupiah($o['total']) ?></td>
                                    <td><?= e($o['metode_pembayaran']) ?></td>
                                    <td><span class="status-badge status-<?= e(str_replace(' ', '-', $o['status'])) ?>"><?= e($o['status']) ?></span></td>
                                    <td><?= tanggal_indo($o['created_at']) ?></td>
                                    <td><a href="<?= BASE_URL ?>admin/detail_pesanan.php?id=<?= $o['id_pesanan'] ?>" class="button button-small button-outline">Detail</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php $total_pages = $total_pages; $page = $page; require '../templates/pagination.php'; ?>
            <?php else: ?>
                <div class="empty-state"><p>Data tidak ditemukan.</p></div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php require_once '../templates/footer.php'; ?>

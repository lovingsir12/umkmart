<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';
require_once '../app/payment_functions.php';

require_admin();

$page_title = 'Pembayaran';
$status_filter = $_GET['status'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 15;

$result = get_all_payments($status_filter, $page, $limit);
$payments = $result['payments'];
$total_pages = $result['total_pages'];

require_once '../templates/header.php';
require_once '../templates/navbar.php';
?>

<div class="dashboard-layout">
    <?php require_once '../templates/sidebar_admin.php'; ?>
    <main class="dashboard-content">
        <h1 class="page-title">Verifikasi Pembayaran</h1>
        <?php require_once '../templates/flash.php'; ?>

        <!-- Filter -->
        <form class="filter-bar" method="GET" action="<?= BASE_URL ?>admin/pembayaran.php">
            <div class="form-group">
                <label for="status">Status Verifikasi</label>
                <select name="status" id="status" class="form-control">
                    <option value="">Semua</option>
                    <option value="pending" <?= $status_filter === 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="valid" <?= $status_filter === 'valid' ? 'selected' : '' ?>>Valid</option>
                    <option value="tidak_valid" <?= $status_filter === 'tidak_valid' ? 'selected' : '' ?>>Tidak Valid</option>
                </select>
            </div>
            <button type="submit" class="button button-primary">Filter</button>
            <?php if ($status_filter !== ''): ?>
                <a href="<?= BASE_URL ?>admin/pembayaran.php" class="button button-outline">Reset</a>
            <?php endif; ?>
        </form>

        <div class="card">
            <?php if (!empty($payments)): ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Pelanggan</th>
                                <th>Nama Pengirim</th>
                                <th>Tanggal Transfer</th>
                                <th>Status</th>
                                <th>Bukti</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($payments as $pay): ?>
                                <tr>
                                    <td><?= e($pay['invoice']) ?></td>
                                    <td><?= e($pay['nama_pelanggan'] ?? '') ?></td>
                                    <td><?= e($pay['nama_pengirim']) ?></td>
                                    <td><?= e($pay['tanggal_transfer']) ?></td>
                                    <td>
                                        <span class="status-badge" style="background: <?= $pay['status_verifikasi'] === 'valid' ? '#dcfce7' : ($pay['status_verifikasi'] === 'tidak_valid' ? '#fee2e2' : '#fef3c7') ?>; color: <?= $pay['status_verifikasi'] === 'valid' ? '#166534' : ($pay['status_verifikasi'] === 'tidak_valid' ? '#991b1b' : '#92400e') ?>;">
                                            <?= e($pay['status_verifikasi']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php $proof_path = get_payment_proof_path($pay['bukti_bayar']); if ($proof_path): ?>
                                            <a href="<?= e($proof_path) ?>" target="_blank" class="button button-small button-outline">Lihat</a>
                                        <?php else: ?>
                                            <span class="text-muted">File hilang</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="table-actions">
                                        <?php if ($pay['status_verifikasi'] === 'pending'): ?>
                                            <form action="<?= BASE_URL ?>actions/pembayaran_action.php" method="POST" style="display:inline">
                                                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                                <input type="hidden" name="action" value="approve">
                                                <input type="hidden" name="id_pesanan" value="<?= $pay['id_pesanan'] ?>">
                                                <button type="submit" class="button button-small button-primary">Setuju</button>
                                            </form>
                                            <form action="<?= BASE_URL ?>actions/pembayaran_action.php" method="POST" style="display:inline">
                                                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                                <input type="hidden" name="action" value="reject">
                                                <input type="hidden" name="id_pesanan" value="<?= $pay['id_pesanan'] ?>">
                                                <button type="submit" class="button button-small button-danger">Tolak</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-muted">Selesai</span>
                                        <?php endif; ?>
                                    </td>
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

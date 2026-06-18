<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';
require_once '../app/order_functions.php';
require_once '../app/payment_functions.php';

require_admin();

$id_pesanan = (int)($_GET['id'] ?? 0);
$order = get_order_by_id($id_pesanan);

if (!$order) {
    set_flash('error', 'Pesanan tidak ditemukan.');
    redirect(BASE_URL . 'admin/pesanan.php');
}

$details = get_order_details($id_pesanan);
$payment = get_payment_by_order($id_pesanan);
$valid_transitions = get_valid_status_transitions($order['status']);

$page_title = 'Detail Pesanan';

require_once '../templates/header.php';
require_once '../templates/navbar.php';
?>

<div class="dashboard-layout">
    <?php require_once '../templates/sidebar_admin.php'; ?>
    <main class="dashboard-content">
        <h1 class="page-title">Detail Pesanan: <?= e($order['invoice']) ?></h1>
        <?php require_once '../templates/flash.php'; ?>

        <!-- Order Info -->
        <div class="card mb-3">
            <h2 style="font-size: 1.1rem; margin-bottom: 1rem;">Informasi Pesanan</h2>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                <div><strong>Invoice:</strong> <?= e($order['invoice']) ?></div>
                <div><strong>Status:</strong> <span class="status-badge status-<?= e(str_replace(' ', '-', $order['status'])) ?>"><?= e($order['status']) ?></span></div>
                <div><strong>Metode:</strong> <?= e($order['metode_pembayaran']) ?></div>
                <div><strong>Total:</strong> <?= rupiah($order['total']) ?></div>
                <div><strong>Tanggal:</strong> <?= tanggal_indo($order['created_at']) ?></div>
                <div><strong>Catatan:</strong> <?= e($order['catatan'] ?? '-') ?></div>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="card mb-3">
            <h2 style="font-size: 1.1rem; margin-bottom: 1rem;">Informasi Pengiriman</h2>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                <div><strong>Nama Penerima:</strong> <?= e($order['nama_penerima']) ?></div>
                <div><strong>No HP:</strong> <?= e($order['no_hp']) ?></div>
                <div style="grid-column: 1 / -1;"><strong>Alamat:</strong> <?= e($order['alamat_pengiriman']) ?></div>
            </div>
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
                <div><strong>Status Verifikasi:</strong> <span class="status-badge" style="background: <?= $payment['status_verifikasi'] === 'valid' ? '#dcfce7' : ($payment['status_verifikasi'] === 'tidak_valid' ? '#fee2e2' : '#fef3c7') ?>; color: <?= $payment['status_verifikasi'] === 'valid' ? '#166534' : ($payment['status_verifikasi'] === 'tidak_valid' ? '#991b1b' : '#92400e') ?>;"><?= e($payment['status_verifikasi']) ?></span></div>
                <div><strong>Catatan Admin:</strong> <?= e($payment['catatan_admin'] ?? '-') ?></div>
                <div style="grid-column: 1 / -1;">
                    <strong>Bukti Bayar:</strong><br>
                    <?php $proof_path = get_payment_proof_path($payment['bukti_bayar']); if ($proof_path): ?>
                        <?php if (is_payment_proof_image($payment['bukti_bayar'])): ?>
                            <a href="<?= e($proof_path) ?>" target="_blank"><img src="<?= e($proof_path) ?>" alt="Bukti Bayar" style="max-width: 300px; max-height: 300px; border: 1px solid var(--border); border-radius: var(--radius);"></a>
                        <?php else: ?>
                            <a href="<?= e($proof_path) ?>" target="_blank" class="button button-small button-outline">Lihat File PDF</a>
                        <?php endif; ?>
                    <?php else: ?>
                        <span class="text-muted">File tidak ditemukan.</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Status Update -->
        <?php if (!empty($valid_transitions)): ?>
        <div class="card">
            <h2 style="font-size: 1.1rem; margin-bottom: 1rem;">Update Status</h2>
            <form action="<?= BASE_URL ?>actions/pesanan_action.php" method="POST" style="display: flex; gap: 1rem; align-items: end; flex-wrap: wrap;">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <input type="hidden" name="id_pesanan" value="<?= $order['id_pesanan'] ?>">
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="status">Status Baru</label>
                    <select name="status" id="status" class="form-control">
                        <?php foreach ($valid_transitions as $st): ?>
                            <option value="<?= e($st) ?>"><?= e($st) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="button button-primary">Update Status</button>
            </form>
        </div>
        <?php endif; ?>

        <div class="mt-3">
            <a href="<?= BASE_URL ?>admin/pesanan.php" class="button button-outline">Kembali</a>
        </div>
    </main>
</div>

<?php require_once '../templates/footer.php'; ?>

<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';
require_once '../app/order_functions.php';
require_once '../app/payment_functions.php';

require_pelanggan();

$id_user = current_user_id();
$id_pesanan = (int)($_GET['id'] ?? 0);

$order = query("SELECT * FROM pesanan WHERE id_pesanan=? AND id_user=?", 'ii', [$id_pesanan, $id_user])->fetch_assoc();

if (!$order) {
    set_flash('error', 'Pesanan tidak ditemukan.');
    redirect(BASE_URL . 'pelanggan/riwayat_pesanan.php');
}

// Only for Transfer Bank
if ($order['metode_pembayaran'] !== 'Transfer Bank') {
    set_flash('error', 'Pembayaran COD tidak memerlukan upload bukti.');
    redirect(BASE_URL . 'pelanggan/detail_pesanan.php?id=' . $id_pesanan);
}

// Only allow upload if status allows it
if (!in_array($order['status'], ['Menunggu Pembayaran'])) {
    $payment = get_payment_by_order($id_pesanan);
    if ($payment && $payment['status_verifikasi'] === 'tidak_valid') {
        // Allow re-upload
    } else {
        set_flash('error', 'Tidak dapat mengupload bukti untuk pesanan ini.');
        redirect(BASE_URL . 'pelanggan/detail_pesanan.php?id=' . $id_pesanan);
    }
}

$existing = get_payment_by_order($id_pesanan);
if ($existing && $existing['status_verifikasi'] === 'valid') {
    set_flash('error', 'Pembayaran sudah divalidasi.');
    redirect(BASE_URL . 'pelanggan/detail_pesanan.php?id=' . $id_pesanan);
}

$page_title = 'Upload Bukti Pembayaran';
require_once '../templates/header.php';
require_once '../templates/navbar.php';
?>

<div class="dashboard-layout">
    <?php require_once '../templates/sidebar_pelanggan.php'; ?>
    <main class="dashboard-content">
        <h1 class="page-title">Upload Bukti Pembayaran</h1>
        <?php require_once '../templates/flash.php'; ?>

        <div class="card" style="max-width: 550px;">
            <p class="mb-2">Pesanan: <strong><?= e($order['invoice']) ?></strong></p>
            <p class="mb-2">Total: <strong><?= rupiah($order['total']) ?></strong></p>
            <p class="mb-3">Transfer ke rekening yang tertera di halaman invoice.</p>

            <form action="<?= BASE_URL ?>actions/upload_bukti_action.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <input type="hidden" name="id_pesanan" value="<?= $order['id_pesanan'] ?>">

                <div class="form-group">
                    <label for="nama_pengirim">Nama Pengirim</label>
                    <input type="text" name="nama_pengirim" id="nama_pengirim" class="form-control" required value="<?= $existing ? e($existing['nama_pengirim']) : '' ?>">
                </div>

                <div class="form-group">
                    <label for="tanggal_transfer">Tanggal Transfer</label>
                    <input type="date" name="tanggal_transfer" id="tanggal_transfer" class="form-control" required value="<?= $existing ? e($existing['tanggal_transfer']) : date('Y-m-d') ?>">
                </div>

                <div class="form-group">
                    <label for="bukti_bayar">File Bukti Pembayaran</label>
                    <input type="file" name="bukti_bayar" id="bukti_bayar" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required data-preview="preview">
                    <img id="preview" class="image-preview" alt="Preview">
                    <small class="text-muted">Format: JPG/PNG/PDF, Maks: 2 MB</small>
                </div>

                <button type="submit" class="button button-primary button-block mt-2">Upload Bukti</button>
            </form>

            <div class="mt-2">
                <a href="<?= BASE_URL ?>pelanggan/detail_pesanan.php?id=<?= $id_pesanan ?>" class="button button-outline button-block">Kembali</a>
            </div>
        </div>
    </main>
</div>

<?php require_once '../templates/footer.php'; ?>

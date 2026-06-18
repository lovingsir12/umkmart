<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';
require_once '../app/cart_functions.php';
require_once '../app/product_functions.php';

require_pelanggan();

$id_user = current_user_id();
$user = query("SELECT nama, no_hp, alamat FROM users WHERE id_user=?", 'i', [$id_user])->fetch_assoc();
$cart_items = get_cart_items($id_user);
$cart_total = get_cart_total($id_user);

if (empty($cart_items)) {
    set_flash('warning', 'Keranjang belanja masih kosong.');
    redirect(BASE_URL . 'pelanggan/keranjang.php');
}

$page_title = 'Checkout';
require_once '../templates/header.php';
require_once '../templates/navbar.php';
?>

<div class="dashboard-layout">
    <?php require_once '../templates/sidebar_pelanggan.php'; ?>
    <main class="dashboard-content">
        <h1 class="page-title">Checkout</h1>
        <?php require_once '../templates/flash.php'; ?>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
            <!-- Form -->
            <div class="card">
                <h2 style="font-size: 1.1rem; margin-bottom: 1rem;">Informasi Pengiriman</h2>
                <form action="<?= BASE_URL ?>actions/checkout_action.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

                    <div class="form-row">
                        <div class="form-group">
                            <label for="nama_penerima">Nama Penerima</label>
                            <input type="text" name="nama_penerima" id="nama_penerima" class="form-control" required value="<?= e(current_user_name()) ?>">
                        </div>
                        <div class="form-group">
                            <label for="no_hp">Nomor HP</label>
                            <input type="text" name="no_hp" id="no_hp" class="form-control" required value="<?= e($user['no_hp'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="alamat_pengiriman">Alamat Pengiriman</label>
                        <textarea name="alamat_pengiriman" id="alamat_pengiriman" class="form-control" rows="3" required><?= e($user['alamat'] ?? '') ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="metode_pembayaran">Metode Pembayaran</label>
                            <select name="metode_pembayaran" id="metode_pembayaran" class="form-control" required>
                                <option value="">-- Pilih --</option>
                                <option value="Transfer Bank">Transfer Bank</option>
                                <option value="COD">COD (Bayar di Tempat)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="catatan">Catatan (opsional)</label>
                            <input type="text" name="catatan" id="catatan" class="form-control" placeholder="Catatan untuk penjual">
                        </div>
                    </div>

                    <button type="submit" class="button button-primary button-large button-block mt-3">Buat Pesanan</button>
                </form>
            </div>

            <!-- Order Summary -->
            <div class="card">
                <h2 style="font-size: 1.1rem; margin-bottom: 1rem;">Ringkasan Belanja</h2>
                <?php foreach ($cart_items as $item): ?>
                    <?php $subtotal = $item['harga'] * $item['jumlah']; ?>
                    <div style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid var(--border); font-size: 0.9rem;">
                        <span><?= e($item['nama_produk']) ?> × <?= (int)$item['jumlah'] ?></span>
                        <span><?= rupiah($subtotal) ?></span>
                    </div>
                <?php endforeach; ?>
                <div style="display: flex; justify-content: space-between; padding: 1rem 0; font-size: 1.1rem; font-weight: 700;">
                    <span>Total</span>
                    <span style="color: var(--primary);"><?= rupiah($cart_total) ?></span>
                </div>
                <a href="<?= BASE_URL ?>pelanggan/keranjang.php" class="button button-outline button-block">Edit Keranjang</a>
            </div>
        </div>
    </main>
</div>

<?php require_once '../templates/footer.php'; ?>

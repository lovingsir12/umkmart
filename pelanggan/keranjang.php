<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';
require_once '../app/cart_functions.php';
require_once '../app/product_functions.php';

require_pelanggan();

$id_user = current_user_id();
$cart_items = get_cart_items($id_user);
$cart_total = get_cart_total($id_user);

$page_title = 'Keranjang Belanja';
require_once '../templates/header.php';
require_once '../templates/navbar.php';
?>

<div class="dashboard-layout">
    <?php require_once '../templates/sidebar_pelanggan.php'; ?>
    <main class="dashboard-content">
        <h1 class="page-title">Keranjang Belanja</h1>
        <?php require_once '../templates/flash.php'; ?>

        <?php if (!empty($cart_items)): ?>
            <div class="card">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): ?>
                                <?php $subtotal = $item['harga'] * $item['jumlah']; ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                                            <img src="<?= e(get_product_foto_path($item['foto'])) ?>" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                            <span><?= e($item['nama_produk']) ?></span>
                                        </div>
                                    </td>
                                    <td><?= rupiah($item['harga']) ?></td>
                                    <td>
                                        <form action="<?= BASE_URL ?>actions/keranjang_action.php" method="POST" style="display: flex; align-items: center; gap: 0.4rem;">
                                            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                            <input type="hidden" name="action" value="update">
                                            <input type="hidden" name="id_keranjang" value="<?= $item['id_keranjang'] ?>">
                                            <input type="number" name="jumlah" value="<?= (int)$item['jumlah'] ?>" min="1" max="<?= (int)$item['stok'] ?>" class="form-control" style="width: 70px; padding: 0.3rem;" onchange="this.form.submit()">
                                        </form>
                                    </td>
                                    <td><?= rupiah($subtotal) ?></td>
                                    <td>
                                        <form action="<?= BASE_URL ?>actions/keranjang_action.php" method="POST" style="display:inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id_keranjang" value="<?= $item['id_keranjang'] ?>">
                                            <button type="submit" class="button button-small button-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem; flex-wrap: wrap; gap: 1rem;">
                    <div>
                        <strong>Total: </strong>
                        <span style="font-size: 1.3rem; font-weight: 700; color: var(--primary);"><?= rupiah($cart_total) ?></span>
                    </div>
                    <div style="display: flex; gap: 0.75rem;">
                        <a href="<?= BASE_URL ?>produk.php" class="button button-outline">Lanjut Belanja</a>
                        <a href="<?= BASE_URL ?>pelanggan/checkout.php" class="button button-primary button-large">Lanjut Checkout</a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <p>Keranjang belanja masih kosong.</p>
                <a href="<?= BASE_URL ?>produk.php" class="button button-primary mt-2">Belanja Sekarang</a>
            </div>
        <?php endif; ?>
    </main>
</div>

<?php require_once '../templates/footer.php'; ?>

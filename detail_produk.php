<?php
require_once 'app/helpers.php';
require_once 'app/auth.php';
require_once 'app/db.php';
require_once 'app/product_functions.php';

$id_produk = (int)($_GET['id'] ?? 0);
$product = get_product_by_id($id_produk);

if (!$product || $product['status'] !== 'aktif') {
    require_once '404.php';
    exit;
}

$page_title = $product['nama_produk'];
$foto_path = get_product_foto_path($product['foto']);

require_once 'templates/header.php';
require_once 'templates/navbar.php';
?>

<div class="container mt-3 mb-4">
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <ol>
            <li><a href="<?= BASE_URL ?>">Beranda</a></li>
            <li><a href="<?= BASE_URL ?>produk.php">Produk</a></li>
            <li><span><?= e($product['nama_produk']) ?></span></li>
        </ol>
    </nav>

    <?php require_once 'templates/flash.php'; ?>

    <div class="card" style="display: flex; gap: 2rem; flex-wrap: wrap;">
        <!-- Image -->
        <div style="flex: 1; min-width: 300px;">
            <img src="<?= e($foto_path) ?>" alt="<?= e($product['nama_produk']) ?>" style="width: 100%; max-height: 400px; object-fit: contain; border-radius: var(--radius); border: 1px solid var(--border);">
        </div>

        <!-- Info -->
        <div style="flex: 1; min-width: 300px;">
            <h1 style="font-size: 1.5rem; margin-bottom: 0.5rem;"><?= e($product['nama_produk']) ?></h1>
            
            <?php if (!empty($product['nama_kategori'])): ?>
                <p class="text-muted mb-2">Kategori: <?= e($product['nama_kategori']) ?></p>
            <?php endif; ?>

            <?php if ($product['label_promo'] === 'ya'): ?>
                <span class="badge badge-promo" style="position: static; display: inline-block; margin-bottom: 0.5rem;">Promo</span>
            <?php endif; ?>

            <p style="font-size: 1.5rem; font-weight: 700; color: var(--primary); margin-bottom: 1rem;">
                <?= rupiah($product['harga']) ?>
            </p>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem; margin-bottom: 1rem;">
                <div><strong>Stok:</strong> 
                    <?php if ($product['stok'] > 0): ?>
                        <?= (int)$product['stok'] ?>
                        <?php if ($product['stok'] < 5): ?>
                            <span class="badge" style="background: var(--danger); color: white;">Stok Terbatas</span>
                        <?php endif; ?>
                    <?php else: ?>
                        <span class="text-danger">Stok habis</span>
                    <?php endif; ?>
                </div>
                <?php if ($product['berat'] > 0): ?>
                    <div><strong>Berat:</strong> <?= (int)$product['berat'] ?> gram</div>
                <?php endif; ?>
            </div>

            <?php if (!empty($product['deskripsi'])): ?>
                <div style="margin-bottom: 1.5rem;">
                    <h3 style="font-size: 1rem; margin-bottom: 0.5rem;">Deskripsi</h3>
                    <p style="color: var(--text-muted); white-space: pre-line;"><?= e($product['deskripsi']) ?></p>
                </div>
            <?php endif; ?>

            <!-- Add to Cart Form -->
            <?php if ($product['stok'] > 0): ?>
                <?php if (is_logged_in() && current_user_role() === 'pelanggan'): ?>
                    <form action="<?= BASE_URL ?>actions/keranjang_action.php" method="POST" style="display: flex; gap: 0.75rem; align-items: end; flex-wrap: wrap;">
                        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="id_produk" value="<?= (int)$product['id_produk'] ?>">
                        <div class="form-group" style="margin-bottom: 0; width: 100px;">
                            <label for="jumlah">Jumlah</label>
                            <input type="number" name="jumlah" id="jumlah" class="form-control" value="1" min="1" max="<?= (int)$product['stok'] ?>">
                        </div>
                        <button type="submit" class="button button-primary button-large">Tambah ke Keranjang</button>
                    </form>
                <?php elseif (!is_logged_in()): ?>
                    <p class="text-muted mt-2">
                        <a href="<?= BASE_URL ?>login.php">Silakan login terlebih dahulu</a> untuk menambahkan produk ke keranjang.
                    </p>
                <?php endif; ?>
            <?php else: ?>
                <p class="text-danger" style="font-size: 1.1rem; font-weight: 600;">Stok habis</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'templates/footer.php'; ?>

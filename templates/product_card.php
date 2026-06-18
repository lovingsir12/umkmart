<?php
/**
 * @param array $product Must have: id_produk, nama_produk, harga, stok, foto, label_promo, nama_kategori (optional)
 * @param bool  $show_add_to_cart Show add-to-cart button (default true)
 */
$foto_path = get_product_foto_path($product['foto'] ?? null);
$nama_kategori = $product['nama_kategori'] ?? '';
?>
<div class="product-card">
    <?php if (($product['label_promo'] ?? 'tidak') === 'ya'): ?>
        <span class="badge badge-promo">Promo</span>
    <?php endif; ?>
    <?php if (($product['stok'] ?? 0) > 0 && ($product['stok'] ?? 0) < 5): ?>
        <span class="badge badge-low-stock">Stok Terbatas</span>
    <?php endif; ?>
    <img src="<?= e($foto_path) ?>" alt="<?= e($product['nama_produk'] ?? 'Produk') ?>" class="product-card-img" loading="lazy">
    <div class="product-card-body">
        <h3 class="product-card-title"><?= e($product['nama_produk'] ?? '') ?></h3>
        <?php if ($nama_kategori): ?>
            <p class="product-card-category"><?= e($nama_kategori) ?></p>
        <?php endif; ?>
        <p class="product-card-price"><?= rupiah($product['harga'] ?? 0) ?></p>
        <p class="product-card-stock">
            Stok: <?= ($product['stok'] ?? 0) > 0 ? e((string)$product['stok']) : '<span class="text-danger">Stok habis</span>' ?>
        </p>
        <div class="product-card-actions">
            <a href="<?= BASE_URL ?>detail_produk.php?id=<?= (int)$product['id_produk'] ?>" class="button button-small button-outline">Detail</a>
            <?php if ($show_add_to_cart ?? true): ?>
                <?php if (($product['stok'] ?? 0) > 0): ?>
                    <form action="<?= BASE_URL ?>actions/keranjang_action.php" method="POST" style="display:inline">
                        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="id_produk" value="<?= (int)$product['id_produk'] ?>">
                        <button type="submit" class="button button-small button-primary">+ Keranjang</button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

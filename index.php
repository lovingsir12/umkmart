<?php
require_once 'app/helpers.php';
require_once 'app/auth.php';
require_once 'app/db.php';
require_once 'app/product_functions.php';
require_once 'app/category_functions.php';

$page_title = 'Beranda';
$active_products = get_active_products(8);
$promo_products = get_promo_products(8);
$categories = get_all_categories();

require_once 'templates/header.php';
require_once 'templates/navbar.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Belanja Produk UMKM Lokal dengan Mudah</h1>
        <p>Temukan berbagai produk lokal berkualitas dalam satu platform sederhana.</p>
        <div class="hero-actions">
            <a href="<?= BASE_URL ?>produk.php" class="button button-secondary button-large">Belanja Sekarang</a>
            <a href="<?= BASE_URL ?>produk.php" class="button button-outline button-large" style="border-color: white; color: white;">Lihat Produk</a>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="section">
    <div class="container">
        <h2 class="section-title">Kategori Produk</h2>
        <div class="product-grid">
            <?php foreach ($categories as $cat): ?>
                <a href="<?= BASE_URL ?>produk.php?kategori=<?= (int)$cat['id_kategori'] ?>" class="card text-center" style="text-decoration: none; color: var(--text-dark);">
                    <h3 style="color: var(--primary);"><?= e($cat['nama_kategori']) ?></h3>
                    <p class="text-muted mt-1"><?= e($cat['deskripsi'] ?: 'Produk ' . $cat['nama_kategori']) ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Latest Products -->
<section class="section" style="background: var(--surface);">
    <div class="container">
        <h2 class="section-title">Produk Terbaru</h2>
        <?php if (!empty($active_products)): ?>
            <div class="product-grid">
                <?php foreach ($active_products as $product): ?>
                    <?php require 'templates/product_card.php'; ?>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-3">
                <a href="<?= BASE_URL ?>produk.php" class="button button-primary">Lihat Semua Produk</a>
            </div>
        <?php else: ?>
            <div class="empty-state"><p>Produk belum tersedia.</p></div>
        <?php endif; ?>
    </div>
</section>

<!-- Promo Products -->
<?php if (!empty($promo_products)): ?>
<section class="section">
    <div class="container">
        <h2 class="section-title">Produk Promo</h2>
        <div class="product-grid">
            <?php foreach ($promo_products as $product): ?>
                <?php $show_add_to_cart = false; require 'templates/product_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- How to Order -->
<section class="section" style="background: var(--primary-light);">
    <div class="container">
        <h2 class="section-title">Cara Berbelanja</h2>
        <div class="steps">
            <div class="step-card">
                <div class="step-number">1</div>
                <h3>Daftar Akun</h3>
                <p>Buat akun pelanggan secara gratis.</p>
            </div>
            <div class="step-card">
                <div class="step-number">2</div>
                <h3>Pilih Produk</h3>
                <p>Cari dan pilih produk favorit Anda.</p>
            </div>
            <div class="step-card">
                <div class="step-number">3</div>
                <h3>Checkout</h3>
                <p>Lakukan pemesanan dengan mudah.</p>
            </div>
            <div class="step-card">
                <div class="step-number">4</div>
                <h3>Terima Pesanan</h3>
                <p>Pesanan akan diproses dan dikirim.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'templates/footer.php'; ?>

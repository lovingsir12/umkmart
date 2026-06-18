<?php
require_once 'app/helpers.php';
require_once 'app/auth.php';
require_once 'app/db.php';
require_once 'app/product_functions.php';
require_once 'app/category_functions.php';

$page_title = 'Produk';

$search = trim($_GET['search'] ?? '');
$kategori = (int)($_GET['kategori'] ?? 0);
$sort = $_GET['sort'] ?? 'terbaru';
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 12;

$result = get_all_products($search, $kategori, $sort, $page, $limit, 'aktif');
$products = $result['products'];
$total_pages = $result['total_pages'];
$categories = get_all_categories();

require_once 'templates/header.php';
require_once 'templates/navbar.php';
?>

<div class="container mt-3 mb-4">
    <h1 class="page-title">Produk UMKM</h1>

    <!-- Filter Bar -->
    <form class="filter-bar" method="GET" action="<?= BASE_URL ?>produk.php">
        <div class="form-group">
            <label for="search">Cari Produk</label>
            <input type="text" name="search" id="search" class="form-control" placeholder="Cari produk..." value="<?= e($search) ?>">
        </div>
        <div class="form-group">
            <label for="kategori">Kategori</label>
            <select name="kategori" id="kategori" class="form-control">
                <option value="0">Semua Kategori</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id_kategori'] ?>" <?= $kategori === (int)$cat['id_kategori'] ? 'selected' : '' ?>>
                        <?= e($cat['nama_kategori']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="sort">Urutkan</label>
            <select name="sort" id="sort" class="form-control">
                <option value="terbaru" <?= $sort === 'terbaru' ? 'selected' : '' ?>>Terbaru</option>
                <option value="harga_asc" <?= $sort === 'harga_asc' ? 'selected' : '' ?>>Harga Terendah</option>
                <option value="harga_desc" <?= $sort === 'harga_desc' ? 'selected' : '' ?>>Harga Tertinggi</option>
            </select>
        </div>
        <button type="submit" class="button button-primary">Cari</button>
        <?php if ($search !== '' || $kategori > 0 || $sort !== 'terbaru'): ?>
            <a href="<?= BASE_URL ?>produk.php" class="button button-outline">Reset</a>
        <?php endif; ?>
    </form>

    <!-- Products -->
    <?php require_once 'templates/flash.php'; ?>

    <?php if (!empty($products)): ?>
        <div class="product-grid">
            <?php foreach ($products as $product): ?>
                <?php $show_add_to_cart = is_logged_in() && current_user_role() === 'pelanggan'; ?>
                <?php require 'templates/product_card.php'; ?>
            <?php endforeach; ?>
        </div>

        <?php $total_pages = $total_pages; $page = $page; require 'templates/pagination.php'; ?>
    <?php else: ?>
        <div class="empty-state">
            <p>Data tidak ditemukan.</p>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'templates/footer.php'; ?>

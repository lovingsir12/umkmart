<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';
require_once '../app/product_functions.php';
require_once '../app/category_functions.php';

require_admin();

$page_title = 'Produk';

$search = trim($_GET['search'] ?? '');
$kategori = (int)($_GET['kategori'] ?? 0);
$status_filter = $_GET['status'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 10;

$result = get_all_products($search, $kategori, 'terbaru', $page, $limit, $status_filter);
$products = $result['products'];
$total_pages = $result['total_pages'];
$categories = get_all_categories();

require_once '../templates/header.php';
require_once '../templates/navbar.php';
?>

<div class="dashboard-layout">
    <?php require_once '../templates/sidebar_admin.php'; ?>
    <main class="dashboard-content">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1rem;">
            <h1 class="page-title" style="margin-bottom: 0;">Produk</h1>
            <a href="<?= BASE_URL ?>admin/tambah_produk.php" class="button button-primary">+ Tambah Produk</a>
        </div>
        <?php require_once '../templates/flash.php'; ?>

        <!-- Filter -->
        <form class="filter-bar" method="GET" action="<?= BASE_URL ?>admin/produk.php">
            <div class="form-group">
                <label for="search">Cari Produk</label>
                <input type="text" name="search" id="search" class="form-control" placeholder="Nama produk..." value="<?= e($search) ?>">
            </div>
            <div class="form-group">
                <label for="kategori">Kategori</label>
                <select name="kategori" id="kategori" class="form-control">
                    <option value="0">Semua</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id_kategori'] ?>" <?= $kategori === (int)$cat['id_kategori'] ? 'selected' : '' ?>><?= e($cat['nama_kategori']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" id="status" class="form-control">
                    <option value="">Semua</option>
                    <option value="aktif" <?= $status_filter === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="nonaktif" <?= $status_filter === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>
            <button type="submit" class="button button-primary">Cari</button>
            <?php if ($search !== '' || $kategori > 0 || $status_filter !== ''): ?>
                <a href="<?= BASE_URL ?>admin/produk.php" class="button button-outline">Reset</a>
            <?php endif; ?>
        </form>

        <!-- Product Table -->
        <div class="card">
            <?php if (!empty($products)): ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Promo</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $p): ?>
                                <tr>
                                    <td><img src="<?= e(get_product_foto_path($p['foto'])) ?>" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;"></td>
                                    <td><?= e($p['nama_produk']) ?></td>
                                    <td><?= e($p['nama_kategori'] ?? '') ?></td>
                                    <td><?= rupiah($p['harga']) ?></td>
                                    <td><?= (int)$p['stok'] ?></td>
                                    <td><?= $p['label_promo'] === 'ya' ? 'Ya' : '-' ?></td>
                                    <td><span class="status-badge" style="background: <?= $p['status'] === 'aktif' ? '#dcfce7' : '#fee2e2' ?>; color: <?= $p['status'] === 'aktif' ? '#166534' : '#991b1b' ?>;"><?= e($p['status']) ?></span></td>
                                    <td class="table-actions">
                                        <a href="<?= BASE_URL ?>admin/edit_produk.php?id=<?= $p['id_produk'] ?>" class="button button-small button-outline">Edit</a>
                                        <form action="<?= BASE_URL ?>actions/produk_action.php" method="POST" style="display:inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id_produk" value="<?= $p['id_produk'] ?>">
                                            <button type="submit" class="button button-small button-danger">Hapus</button>
                                        </form>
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

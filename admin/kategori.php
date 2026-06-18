<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';
require_once '../app/category_functions.php';

require_admin();

$page_title = 'Kategori';
$categories = get_all_categories();

require_once '../templates/header.php';
require_once '../templates/navbar.php';
?>

<div class="dashboard-layout">
    <?php require_once '../templates/sidebar_admin.php'; ?>
    <main class="dashboard-content">
        <h1 class="page-title">Kategori</h1>
        <?php require_once '../templates/flash.php'; ?>

        <!-- Add Category -->
        <div class="card mb-3">
            <h2 style="font-size: 1.1rem; margin-bottom: 1rem;">Tambah Kategori</h2>
            <form action="<?= BASE_URL ?>actions/kategori_action.php" method="POST" class="form-row" style="align-items: end;">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <input type="hidden" name="action" value="add">
                <div class="form-group">
                    <label for="nama_kategori">Nama Kategori</label>
                    <input type="text" name="nama_kategori" id="nama_kategori" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <input type="text" name="deskripsi" id="deskripsi" class="form-control">
                </div>
                <button type="submit" class="button button-primary">Tambah</button>
            </form>
        </div>

        <!-- Category List -->
        <div class="card">
            <div class="card-header">
                <h2>Daftar Kategori</h2>
            </div>
            <?php if (!empty($categories)): ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $cat): ?>
                                <tr>
                                    <td><?= $cat['id_kategori'] ?></td>
                                    <td><?= e($cat['nama_kategori']) ?></td>
                                    <td><?= e($cat['deskripsi'] ?? '-') ?></td>
                                    <td class="table-actions">
                                        <a href="<?= BASE_URL ?>admin/kategori.php?edit=<?= $cat['id_kategori'] ?>" class="button button-small button-outline">Edit</a>
                                        <!-- Delete -->
                                        <form action="<?= BASE_URL ?>actions/kategori_action.php" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id_kategori" value="<?= $cat['id_kategori'] ?>">
                                            <button type="submit" class="button button-small button-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state"><p>Data tidak ditemukan.</p></div>
            <?php endif; ?>
        </div>

        <!-- Edit Modal area (inline editing) -->
        <?php 
        $edit_id = (int)($_GET['edit'] ?? 0);
        if ($edit_id > 0):
            $edit_cat = get_category_by_id($edit_id);
            if ($edit_cat):
        ?>
        <div class="card mt-3" style="border: 2px solid var(--primary);">
            <h2 style="font-size: 1.1rem; margin-bottom: 1rem;">Edit Kategori: <?= e($edit_cat['nama_kategori']) ?></h2>
            <form action="<?= BASE_URL ?>actions/kategori_action.php" method="POST" class="form-row" style="align-items: end;">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id_kategori" value="<?= $edit_cat['id_kategori'] ?>">
                <div class="form-group">
                    <label for="edit_nama">Nama Kategori</label>
                    <input type="text" name="nama_kategori" id="edit_nama" class="form-control" value="<?= e($edit_cat['nama_kategori']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="edit_deskripsi">Deskripsi</label>
                    <input type="text" name="deskripsi" id="edit_deskripsi" class="form-control" value="<?= e($edit_cat['deskripsi'] ?? '') ?>">
                </div>
                <button type="submit" class="button button-primary">Simpan</button>
                <a href="<?= BASE_URL ?>admin/kategori.php" class="button button-outline">Batal</a>
            </form>
        </div>
        <?php endif; endif; ?>
    </main>
</div>

<?php require_once '../templates/footer.php'; ?>

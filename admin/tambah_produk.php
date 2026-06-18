<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';
require_once '../app/category_functions.php';

require_admin();

$page_title = 'Tambah Produk';
$categories = get_all_categories();

require_once '../templates/header.php';
require_once '../templates/navbar.php';
?>

<div class="dashboard-layout">
    <?php require_once '../templates/sidebar_admin.php'; ?>
    <main class="dashboard-content">
        <h1 class="page-title">Tambah Produk</h1>
        <?php require_once '../templates/flash.php'; ?>

        <div class="card" style="max-width: 700px;">
            <form action="<?= BASE_URL ?>actions/produk_action.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <input type="hidden" name="action" value="add">

                <div class="form-group">
                    <label for="nama_produk">Nama Produk</label>
                    <input type="text" name="nama_produk" id="nama_produk" class="form-control" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="id_kategori">Kategori</label>
                        <select name="id_kategori" id="id_kategori" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id_kategori'] ?>"><?= e($cat['nama_kategori']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="harga">Harga (Rp)</label>
                        <input type="number" name="harga" id="harga" class="form-control" required min="0" step="500">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="stok">Stok</label>
                        <input type="number" name="stok" id="stok" class="form-control" required min="0">
                    </div>
                    <div class="form-group">
                        <label for="berat">Berat (gram)</label>
                        <input type="number" name="berat" id="berat" class="form-control" min="0" value="0">
                    </div>
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" class="form-control" rows="4"></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="label_promo">Label Promo</label>
                        <select name="label_promo" id="label_promo" class="form-control">
                            <option value="tidak">Tidak</option>
                            <option value="ya">Ya</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control">
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="foto">Foto Produk</label>
                    <input type="file" name="foto" id="foto" class="form-control" accept=".jpg,.jpeg,.png" data-preview="preview">
                    <img id="preview" class="image-preview" alt="Preview">
                    <small class="text-muted">Format: JPG/PNG, Maks: 2 MB</small>
                </div>

                <div class="form-group mt-3">
                    <button type="submit" class="button button-primary">Simpan</button>
                    <a href="<?= BASE_URL ?>admin/produk.php" class="button button-outline">Batal</a>
                </div>
            </form>
        </div>
    </main>
</div>

<?php require_once '../templates/footer.php'; ?>

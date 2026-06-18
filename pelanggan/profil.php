<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';

require_pelanggan();

$id_user = current_user_id();
$user = query("SELECT * FROM users WHERE id_user=?", 'i', [$id_user])->fetch_assoc();

$page_title = 'Profil Saya';
require_once '../templates/header.php';
require_once '../templates/navbar.php';
?>

<div class="dashboard-layout">
    <?php require_once '../templates/sidebar_pelanggan.php'; ?>
    <main class="dashboard-content">
        <h1 class="page-title">Profil Saya</h1>
        <?php require_once '../templates/flash.php'; ?>

        <div class="card" style="max-width: 600px;">
            <form action="<?= BASE_URL ?>actions/profil_action.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" class="form-control" required value="<?= e($user['nama']) ?>">
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" required value="<?= e($user['email']) ?>">
                </div>

                <div class="form-group">
                    <label for="no_hp">Nomor HP</label>
                    <input type="text" name="no_hp" id="no_hp" class="form-control" value="<?= e($user['no_hp'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea name="alamat" id="alamat" class="form-control" rows="3"><?= e($user['alamat'] ?? '') ?></textarea>
                </div>

                <hr style="border: none; border-top: 1px solid var(--border); margin: 1.5rem 0;">

                <div class="form-group">
                    <label for="password">Password Baru (kosongkan jika tidak ingin mengganti)</label>
                    <input type="password" name="password" id="password" class="form-control" minlength="6">
                    <small class="text-muted">Minimal 6 karakter</small>
                </div>

                <button type="submit" class="button button-primary mt-2">Simpan Perubahan</button>
            </form>
        </div>
    </main>
</div>

<?php require_once '../templates/footer.php'; ?>

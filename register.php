<?php
require_once 'app/auth.php';
require_once 'app/helpers.php';
redirect_if_logged_in();

$page_title = 'Daftar';
require_once 'templates/header.php';
require_once 'templates/navbar.php';
?>

<div class="container mt-4 mb-4">
    <div class="card" style="max-width: 500px; margin: 2rem auto;">
        <h2 class="page-title text-center">Daftar Akun</h2>
        <?php require_once 'templates/flash.php'; ?>
        <form action="actions/register_action.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="no_hp">Nomor HP</label>
                    <input type="text" name="no_hp" id="no_hp" class="form-control">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required minlength="6">
                </div>
            </div>
            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea name="alamat" id="alamat" class="form-control" rows="3"></textarea>
            </div>
            <button type="submit" class="button button-primary button-block mt-2">Daftar</button>
        </form>
        <p class="text-center mt-2">
            Sudah punya akun? <a href="<?= BASE_URL ?>login.php">Masuk di sini</a>
        </p>
    </div>
</div>

<?php
require_once 'templates/footer.php';
?>

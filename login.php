<?php
require_once 'app/auth.php';
require_once 'app/helpers.php';
redirect_if_logged_in();

$page_title = 'Masuk';
require_once 'templates/header.php';
require_once 'templates/navbar.php';
?>

<div class="container mt-4 mb-4">
    <div class="card" style="max-width: 450px; margin: 2rem auto;">
        <h2 class="page-title text-center">Masuk</h2>
        <?php require_once 'templates/flash.php'; ?>
        <form action="actions/login_action.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" required autocomplete="email">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" required autocomplete="current-password">
            </div>
            <button type="submit" class="button button-primary button-block mt-2">Masuk</button>
        </form>
        <p class="text-center mt-2">
            Belum punya akun? <a href="<?= BASE_URL ?>register.php">Daftar di sini</a>
        </p>
    </div>
</div>

<?php
require_once 'templates/footer.php';
?>

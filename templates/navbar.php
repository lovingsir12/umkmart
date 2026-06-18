<nav class="navbar">
    <div class="container">
        <a href="<?= BASE_URL ?>" class="navbar-brand">UMKMart</a>
        <button class="navbar-toggle" id="navbarToggle" aria-label="Toggle menu">☰</button>
        <ul class="navbar-menu" id="navbarMenu">
            <li><a href="<?= BASE_URL ?>" class="<?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>">Beranda</a></li>
            <li><a href="<?= BASE_URL ?>produk.php" class="<?= basename($_SERVER['PHP_SELF']) === 'produk.php' ? 'active' : '' ?>">Produk</a></li>
            <?php if (is_logged_in()): ?>
                <?php if (current_user_role() === 'admin'): ?>
                    <li><a href="<?= BASE_URL ?>admin/dashboard.php">Dashboard Admin</a></li>
                <?php else: ?>
                    <li><a href="<?= BASE_URL ?>pelanggan/dashboard.php">Dashboard Saya</a></li>
                <?php endif; ?>
                <li><a href="<?= BASE_URL ?>logout.php">Logout (<?= e(current_user_name()) ?>)</a></li>
            <?php else: ?>
                <li><a href="<?= BASE_URL ?>login.php">Masuk</a></li>
                <li><a href="<?= BASE_URL ?>register.php">Daftar</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

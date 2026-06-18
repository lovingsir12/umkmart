<aside class="sidebar">
    <h3>Menu Saya</h3>
    <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">☰ Menu</button>
    <ul class="sidebar-menu" id="sidebarMenu">
        <li><a href="<?= BASE_URL ?>pelanggan/dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a></li>
        <li><a href="<?= BASE_URL ?>produk.php">Katalog Produk</a></li>
        <li><a href="<?= BASE_URL ?>pelanggan/keranjang.php" class="<?= basename($_SERVER['PHP_SELF']) === 'keranjang.php' ? 'active' : '' ?>">Keranjang</a></li>
        <li><a href="<?= BASE_URL ?>pelanggan/riwayat_pesanan.php" class="<?= basename($_SERVER['PHP_SELF']) === 'riwayat_pesanan.php' ? 'active' : '' ?>">Riwayat Pesanan</a></li>
        <li><a href="<?= BASE_URL ?>pelanggan/profil.php" class="<?= basename($_SERVER['PHP_SELF']) === 'profil.php' ? 'active' : '' ?>">Profil</a></li>
        <li><a href="<?= BASE_URL ?>logout.php">Logout</a></li>
    </ul>
</aside>

<aside class="sidebar">
    <h3>Menu Admin</h3>
    <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">☰ Menu</button>
    <ul class="sidebar-menu" id="sidebarMenu">
        <li><a href="<?= BASE_URL ?>admin/dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a></li>
        <li><a href="<?= BASE_URL ?>admin/kategori.php" class="<?= basename($_SERVER['PHP_SELF']) === 'kategori.php' ? 'active' : '' ?>">Kategori</a></li>
        <li><a href="<?= BASE_URL ?>admin/produk.php" class="<?= basename($_SERVER['PHP_SELF']) === 'produk.php' ? 'active' : '' ?>">Produk</a></li>
        <li><a href="<?= BASE_URL ?>admin/pelanggan.php" class="<?= basename($_SERVER['PHP_SELF']) === 'pelanggan.php' ? 'active' : '' ?>">Pelanggan</a></li>
        <li><a href="<?= BASE_URL ?>admin/pesanan.php" class="<?= basename($_SERVER['PHP_SELF']) === 'pesanan.php' ? 'active' : '' ?>">Pesanan</a></li>
        <li><a href="<?= BASE_URL ?>admin/pembayaran.php" class="<?= basename($_SERVER['PHP_SELF']) === 'pembayaran.php' ? 'active' : '' ?>">Pembayaran</a></li>
        <li><a href="<?= BASE_URL ?>admin/laporan.php" class="<?= basename($_SERVER['PHP_SELF']) === 'laporan.php' ? 'active' : '' ?>">Laporan</a></li>
        <li><a href="<?= BASE_URL ?>logout.php">Logout</a></li>
    </ul>
</aside>

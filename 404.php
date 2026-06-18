<?php
$page_title = 'Halaman Tidak Ditemukan';
require_once 'templates/header.php';
require_once 'templates/navbar.php';
?>

<div class="container mt-4 mb-4">
    <div class="empty-state">
        <h2>404</h2>
        <p>Halaman tidak ditemukan.</p>
        <a href="<?= BASE_URL ?>" class="button button-primary">Kembali ke Beranda</a>
    </div>
</div>

<?php require_once 'templates/footer.php'; ?>

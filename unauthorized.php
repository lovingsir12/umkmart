<?php
$page_title = 'Akses Ditolak';
require_once 'templates/header.php';
require_once 'templates/navbar.php';
?>

<div class="container mt-4 mb-4">
    <div class="empty-state">
        <h2>Akses Ditolak</h2>
        <p>Anda tidak memiliki akses ke halaman ini.</p>
        <a href="<?= BASE_URL ?>" class="button button-primary">Kembali ke Beranda</a>
    </div>
</div>

<?php require_once 'templates/footer.php'; ?>

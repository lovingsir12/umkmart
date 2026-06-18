<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';

require_admin();

$page_title = 'Pelanggan';
$search = trim($_GET['search'] ?? '');
$where = "WHERE role='pelanggan'";
$params = [];
$types = '';

if ($search !== '') {
    $where .= " AND (nama LIKE ? OR email LIKE ?)";
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
    $types .= 'ss';
}

$result = query("SELECT * FROM users $where ORDER BY created_at DESC", $types, $params);
$pelanggan = $result->fetch_all(MYSQLI_ASSOC);

require_once '../templates/header.php';
require_once '../templates/navbar.php';
?>

<div class="dashboard-layout">
    <?php require_once '../templates/sidebar_admin.php'; ?>
    <main class="dashboard-content">
        <h1 class="page-title">Pelanggan</h1>
        <?php require_once '../templates/flash.php'; ?>

        <form class="filter-bar" method="GET" action="<?= BASE_URL ?>admin/pelanggan.php">
            <div class="form-group">
                <label for="search">Cari Pelanggan</label>
                <input type="text" name="search" id="search" class="form-control" placeholder="Nama atau email..." value="<?= e($search) ?>">
            </div>
            <button type="submit" class="button button-primary">Cari</button>
            <?php if ($search !== ''): ?>
                <a href="<?= BASE_URL ?>admin/pelanggan.php" class="button button-outline">Reset</a>
            <?php endif; ?>
        </form>

        <div class="card">
            <?php if (!empty($pelanggan)): ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>No. HP</th>
                                <th>Alamat</th>
                                <th>Tanggal Daftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pelanggan as $p): ?>
                                <tr>
                                    <td><?= e($p['nama']) ?></td>
                                    <td><?= e($p['email']) ?></td>
                                    <td><?= e($p['no_hp'] ?? '-') ?></td>
                                    <td><?= e(mb_substr($p['alamat'] ?? '-', 0, 50)) ?></td>
                                    <td><?= tanggal_indo($p['created_at']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state"><p>Data tidak ditemukan.</p></div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php require_once '../templates/footer.php'; ?>

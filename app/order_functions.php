<?php
// UMKMart - Order Functions
require_once __DIR__ . '/db.php';

function create_order(int $id_user, string $invoice, string $nama_penerima, string $no_hp, string $alamat, float $total, string $metode, string $catatan = ''): int {
    $status = ($metode === 'COD') ? 'Diproses' : 'Menunggu Pembayaran';
    query_affect(
        "INSERT INTO pesanan (invoice, id_user, nama_penerima, no_hp, alamat_pengiriman, total, metode_pembayaran, status, catatan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
        'sisssssss',
        [$invoice, $id_user, $nama_penerima, $no_hp, $alamat, $total, $metode, $status, $catatan]
    );
    return insert_id();
}

function add_order_detail(int $id_pesanan, int $id_produk, float $harga, int $jumlah, float $subtotal): void {
    query_affect(
        "INSERT INTO detail_pesanan (id_pesanan, id_produk, harga, jumlah, subtotal) VALUES (?, ?, ?, ?, ?)",
        'iidid',
        [$id_pesanan, $id_produk, $harga, $jumlah, $subtotal]
    );
}

function get_order_by_id(int $id_pesanan): ?array {
    $result = query("SELECT * FROM pesanan WHERE id_pesanan=?", 'i', [$id_pesanan]);
    return $result->fetch_assoc() ?: null;
}

function get_order_details(int $id_pesanan): array {
    $result = query(
        "SELECT d.*, p.nama_produk, p.foto FROM detail_pesanan d LEFT JOIN produk p ON d.id_produk = p.id_produk WHERE d.id_pesanan=?",
        'i', [$id_pesanan]
    );
    return $result->fetch_all(MYSQLI_ASSOC);
}

function get_user_orders(int $id_user): array {
    $result = query("SELECT * FROM pesanan WHERE id_user=? ORDER BY created_at DESC", 'i', [$id_user]);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function get_all_orders(string $search = '', string $status = '', int $page = 1, int $limit = 10): array {
    $where = ['1=1'];
    $params = [];
    $types = '';

    if ($search !== '') {
        $where[] = '(p.invoice LIKE ? OR u.nama LIKE ?)';
        $params[] = '%' . $search . '%';
        $params[] = '%' . $search . '%';
        $types .= 'ss';
    }
    if ($status !== '') {
        $where[] = 'p.status = ?';
        $params[] = $status;
        $types .= 's';
    }

    $where_clause = implode(' AND ', $where);
    $offset = ($page - 1) * $limit;

    $count_result = query("SELECT COUNT(*) as total FROM pesanan p LEFT JOIN users u ON p.id_user = u.id_user WHERE $where_clause", $types, $params);
    $total = $count_result->fetch_assoc()['total'];
    $total_pages = ceil($total / $limit);

    $params[] = $limit;
    $params[] = $offset;
    $types .= 'ii';

    $result = query(
        "SELECT p.*, u.nama as nama_pelanggan FROM pesanan p LEFT JOIN users u ON p.id_user = u.id_user WHERE $where_clause ORDER BY p.created_at DESC LIMIT ? OFFSET ?",
        $types, $params
    );
    $orders = $result->fetch_all(MYSQLI_ASSOC);

    return ['orders' => $orders, 'total' => $total, 'total_pages' => $total_pages, 'page' => $page];
}

function update_order_status(int $id_pesanan, string $status): void {
    query_affect("UPDATE pesanan SET status=? WHERE id_pesanan=?", 'si', [$status, $id_pesanan]);
}

function get_valid_status_transitions(string $currentStatus): array {
    $map = [
        'Menunggu Pembayaran' => ['Menunggu Pembayaran', 'Dibatalkan'],
        'Menunggu Verifikasi' => ['Menunggu Pembayaran', 'Diproses', 'Dibatalkan'],
        'Diproses' => ['Dikirim', 'Dibatalkan'],
        'Dikirim' => ['Selesai'],
        'Selesai' => [],
        'Dibatalkan' => [],
    ];
    return $map[$currentStatus] ?? [];
}

function get_order_statuses(): array {
    return ['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'];
}

<?php
// UMKMart - Report Functions
require_once __DIR__ . '/db.php';

function get_report_data(string $tanggal_awal = '', string $tanggal_akhir = '', string $status = ''): array {
    $where = ['1=1'];
    $params = [];
    $types = '';

    if ($tanggal_awal !== '') {
        $where[] = 'p.created_at >= ?';
        $params[] = $tanggal_awal . ' 00:00:00';
        $types .= 's';
    }
    if ($tanggal_akhir !== '') {
        $where[] = 'p.created_at <= ?';
        $params[] = $tanggal_akhir . ' 23:59:59';
        $types .= 's';
    }
    if ($status !== '') {
        $where[] = 'p.status = ?';
        $params[] = $status;
        $types .= 's';
    }

    $where_clause = implode(' AND ', $where);

    $result = query(
        "SELECT p.*, u.nama as nama_pelanggan 
         FROM pesanan p 
         LEFT JOIN users u ON p.id_user = u.id_user 
         WHERE $where_clause 
         ORDER BY p.created_at DESC",
        $types, $params
    );
    $orders = $result->fetch_all(MYSQLI_ASSOC);

    // Calculate revenue (exclude cancelled)
    $revenue_sql = "SELECT COALESCE(SUM(total), 0) as total_revenue FROM pesanan WHERE $where_clause AND status != 'Dibatalkan'";
    $revenue_result = query($revenue_sql, $types, $params);
    $revenue = (float)$revenue_result->fetch_assoc()['total_revenue'];

    $count_sql = "SELECT COUNT(*) as total_count FROM pesanan WHERE $where_clause";
    $count_result = query($count_sql, $types, $params);
    $count = (int)$count_result->fetch_assoc()['total_count'];

    return ['orders' => $orders, 'total_revenue' => $revenue, 'total_count' => $count];
}

function get_dashboard_stats(): array {
    $total_produk = query("SELECT COUNT(*) as total FROM produk")->fetch_assoc()['total'];
    $total_kategori = query("SELECT COUNT(*) as total FROM kategori")->fetch_assoc()['total'];
    $total_pelanggan = query("SELECT COUNT(*) as total FROM users WHERE role='pelanggan'")->fetch_assoc()['total'];
    $total_pesanan = query("SELECT COUNT(*) as total FROM pesanan")->fetch_assoc()['total'];
    $total_pendapatan = query("SELECT COALESCE(SUM(total), 0) as total FROM pesanan WHERE status != 'Dibatalkan'")->fetch_assoc()['total'];

    return [
        'total_produk' => (int)$total_produk,
        'total_kategori' => (int)$total_kategori,
        'total_pelanggan' => (int)$total_pelanggan,
        'total_pesanan' => (int)$total_pesanan,
        'total_pendapatan' => (float)$total_pendapatan,
    ];
}

function get_latest_orders(int $limit = 5): array {
    $result = query(
        "SELECT p.*, u.nama as nama_pelanggan FROM pesanan p LEFT JOIN users u ON p.id_user = u.id_user ORDER BY p.created_at DESC LIMIT ?",
        'i', [$limit]
    );
    return $result->fetch_all(MYSQLI_ASSOC);
}

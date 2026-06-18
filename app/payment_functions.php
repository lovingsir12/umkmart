<?php
// UMKMart - Payment Functions
require_once __DIR__ . '/db.php';

function get_payment_by_order(int $id_pesanan): ?array {
    $result = query("SELECT * FROM pembayaran WHERE id_pesanan=?", 'i', [$id_pesanan]);
    return $result->fetch_assoc() ?: null;
}

function add_payment(int $id_pesanan, string $nama_pengirim, string $tanggal_transfer, string $bukti_bayar): int {
    query_affect(
        "INSERT INTO pembayaran (id_pesanan, nama_pengirim, tanggal_transfer, bukti_bayar) VALUES (?, ?, ?, ?)",
        'isss',
        [$id_pesanan, $nama_pengirim, $tanggal_transfer, $bukti_bayar]
    );
    return insert_id();
}

function get_all_payments(string $status = '', int $page = 1, int $limit = 10): array {
    $where = ['1=1'];
    $params = [];
    $types = '';

    if ($status !== '') {
        $where[] = 'pay.status_verifikasi = ?';
        $params[] = $status;
        $types .= 's';
    }

    $where_clause = implode(' AND ', $where);
    $offset = ($page - 1) * $limit;

    $count_result = query(
        "SELECT COUNT(*) as total FROM pembayaran pay LEFT JOIN pesanan p ON pay.id_pesanan = p.id_pesanan WHERE $where_clause",
        $types, $params
    );
    $total = $count_result->fetch_assoc()['total'];
    $total_pages = ceil($total / $limit);

    $params[] = $limit;
    $params[] = $offset;
    $types .= 'ii';

    $result = query(
        "SELECT pay.*, p.invoice, p.status as status_pesanan, u.nama as nama_pelanggan 
         FROM pembayaran pay 
         LEFT JOIN pesanan p ON pay.id_pesanan = p.id_pesanan 
         LEFT JOIN users u ON p.id_user = u.id_user 
         WHERE $where_clause 
         ORDER BY pay.created_at DESC 
         LIMIT ? OFFSET ?",
        $types, $params
    );
    $payments = $result->fetch_all(MYSQLI_ASSOC);

    return ['payments' => $payments, 'total' => $total, 'total_pages' => $total_pages, 'page' => $page];
}

function verify_payment(int $id_pesanan, string $status, string $catatan = ''): void {
    query_affect("UPDATE pembayaran SET status_verifikasi=?, catatan_admin=? WHERE id_pesanan=?", 'ssi', [$status, $catatan, $id_pesanan]);
}

function get_payment_proof_path(string $bukti_bayar): string {
    if ($bukti_bayar && file_exists(UPLOAD_BUKTI_PATH . $bukti_bayar)) {
        return BASE_URL . 'uploads/bukti_pembayaran/' . $bukti_bayar;
    }
    return '';
}

function is_payment_proof_image(string $bukti_bayar): bool {
    $ext = strtolower(pathinfo($bukti_bayar, PATHINFO_EXTENSION));
    return in_array($ext, ['jpg', 'jpeg', 'png']);
}

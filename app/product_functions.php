<?php
// UMKMart - Product Functions
require_once __DIR__ . '/db.php';

function get_all_products(string $search = '', int $kategori = 0, string $sort = 'terbaru', int $page = 1, int $limit = 8, string $status = ''): array {
    $where = ['1=1'];
    $params = [];
    $types = '';

    if ($search !== '') {
        $where[] = 'p.nama_produk LIKE ?';
        $params[] = '%' . $search . '%';
        $types .= 's';
    }
    if ($kategori > 0) {
        $where[] = 'p.id_kategori = ?';
        $params[] = $kategori;
        $types .= 'i';
    }
    if ($status !== '') {
        $where[] = 'p.status = ?';
        $params[] = $status;
        $types .= 's';
    }

    $where_clause = implode(' AND ', $where);

    $order = match ($sort) {
        'harga_asc' => 'p.harga ASC',
        'harga_desc' => 'p.harga DESC',
        default => 'p.created_at DESC',
    };

    $offset = ($page - 1) * $limit;

    $count_sql = "SELECT COUNT(*) as total FROM produk p WHERE $where_clause";
    $count_result = query($count_sql, $types, $params);
    $total = $count_result->fetch_assoc()['total'];
    $total_pages = ceil($total / $limit);

    $sql = "SELECT p.*, k.nama_kategori 
            FROM produk p 
            LEFT JOIN kategori k ON p.id_kategori = k.id_kategori 
            WHERE $where_clause 
            ORDER BY $order 
            LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    $types .= 'ii';

    $result = query($sql, $types, $params);
    $products = $result->fetch_all(MYSQLI_ASSOC);

    return ['products' => $products, 'total' => $total, 'total_pages' => $total_pages, 'page' => $page];
}

function get_product_by_id(int $id): ?array {
    $result = query(
        "SELECT p.*, k.nama_kategori FROM produk p LEFT JOIN kategori k ON p.id_kategori = k.id_kategori WHERE p.id_produk = ?",
        'i', [$id]
    );
    return $result->fetch_assoc() ?: null;
}

function get_active_products(int $limit = 8): array {
    $result = query(
        "SELECT p.*, k.nama_kategori FROM produk p LEFT JOIN kategori k ON p.id_kategori = k.id_kategori WHERE p.status = 'aktif' ORDER BY p.created_at DESC LIMIT ?",
        'i', [$limit]
    );
    return $result->fetch_all(MYSQLI_ASSOC);
}

function get_promo_products(int $limit = 4): array {
    $result = query(
        "SELECT p.*, k.nama_kategori FROM produk p LEFT JOIN kategori k ON p.id_kategori = k.id_kategori WHERE p.status = 'aktif' AND p.label_promo = 'ya' ORDER BY p.created_at DESC LIMIT ?",
        'i', [$limit]
    );
    return $result->fetch_all(MYSQLI_ASSOC);
}

function get_products_by_category(int $id_kategori): array {
    $result = query(
        "SELECT p.*, k.nama_kategori FROM produk p LEFT JOIN kategori k ON p.id_kategori = k.id_kategori WHERE p.id_kategori = ? AND p.status = 'aktif'",
        'i', [$id_kategori]
    );
    return $result->fetch_all(MYSQLI_ASSOC);
}

function add_product(array $data): int {
    $sql = "INSERT INTO produk (id_kategori, nama_produk, harga, stok, berat, deskripsi, foto, label_promo, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    query_affect($sql, 'issiissss', [
        $data['id_kategori'],
        $data['nama_produk'],
        $data['harga'],
        $data['stok'],
        $data['berat'],
        $data['deskripsi'],
        $data['foto'],
        $data['label_promo'],
        $data['status']
    ]);
    return insert_id();
}

function update_product(int $id, array $data): void {
    $sql = "UPDATE produk SET id_kategori=?, nama_produk=?, harga=?, stok=?, berat=?, deskripsi=?, foto=?, label_promo=?, status=? WHERE id_produk=?";
    query_affect($sql, 'issiissssi', [
        $data['id_kategori'],
        $data['nama_produk'],
        $data['harga'],
        $data['stok'],
        $data['berat'],
        $data['deskripsi'],
        $data['foto'],
        $data['label_promo'],
        $data['status'],
        $id
    ]);
}

function deactivate_product(int $id): void {
    query_affect("UPDATE produk SET status='nonaktif' WHERE id_produk=?", 'i', [$id]);
}

function delete_product(int $id): void {
    query_affect("DELETE FROM produk WHERE id_produk=?", 'i', [$id]);
}

function has_product_orders(int $id): bool {
    $result = query("SELECT COUNT(*) as total FROM detail_pesanan WHERE id_produk=?", 'i', [$id]);
    $row = $result->fetch_assoc();
    return $row['total'] > 0;
}

function get_product_foto_path(?string $foto): string {
    if (!$foto) {
        return PLACEHOLDER_PRODUK;
    }
    // Check uploaded files first
    if (file_exists(UPLOAD_PRODUK_PATH . $foto)) {
        return BASE_URL . 'uploads/produk/' . $foto;
    }
    // Check static assets (sample images)
    $asset_path = __DIR__ . '/../assets/img/produk/' . $foto;
    if (file_exists($asset_path)) {
        return BASE_URL . 'assets/img/produk/' . $foto;
    }
    return PLACEHOLDER_PRODUK;
}

<?php
// UMKMart - Cart Functions
require_once __DIR__ . '/db.php';

function get_cart_items(int $id_user): array {
    $result = query(
        "SELECT c.*, p.nama_produk, p.harga, p.foto, p.stok, p.status, k.nama_kategori 
         FROM keranjang c 
         LEFT JOIN produk p ON c.id_produk = p.id_produk 
         LEFT JOIN kategori k ON p.id_kategori = k.id_kategori 
         WHERE c.id_user = ? 
         ORDER BY c.created_at DESC",
        'i', [$id_user]
    );
    return $result->fetch_all(MYSQLI_ASSOC);
}

function get_cart_total(int $id_user): float {
    $result = query(
        "SELECT SUM(c.jumlah * p.harga) as total 
         FROM keranjang c 
         LEFT JOIN produk p ON c.id_produk = p.id_produk 
         WHERE c.id_user = ?",
        'i', [$id_user]
    );
    $row = $result->fetch_assoc();
    return (float)($row['total'] ?? 0);
}

function add_to_cart(int $id_user, int $id_produk, int $jumlah = 1): void {
    // Check if already in cart
    $existing = query("SELECT * FROM keranjang WHERE id_user=? AND id_produk=?", 'ii', [$id_user, $id_produk]);
    $row = $existing->fetch_assoc();
    if ($row) {
        $new_jumlah = $row['jumlah'] + $jumlah;
        query_affect("UPDATE keranjang SET jumlah=? WHERE id_keranjang=?", 'ii', [$new_jumlah, $row['id_keranjang']]);
    } else {
        query_affect("INSERT INTO keranjang (id_user, id_produk, jumlah) VALUES (?, ?, ?)", 'iii', [$id_user, $id_produk, $jumlah]);
    }
}

function update_cart_quantity(int $id_keranjang, int $jumlah, int $id_user): void {
    query_affect("UPDATE keranjang SET jumlah=? WHERE id_keranjang=? AND id_user=?", 'iii', [$jumlah, $id_keranjang, $id_user]);
}

function remove_from_cart(int $id_keranjang, int $id_user): void {
    query_affect("DELETE FROM keranjang WHERE id_keranjang=? AND id_user=?", 'ii', [$id_keranjang, $id_user]);
}

function clear_cart(int $id_user): void {
    query_affect("DELETE FROM keranjang WHERE id_user=?", 'i', [$id_user]);
}

function count_cart(int $id_user): int {
    $result = query("SELECT COUNT(*) as total FROM keranjang WHERE id_user=?", 'i', [$id_user]);
    $row = $result->fetch_assoc();
    return (int)$row['total'];
}

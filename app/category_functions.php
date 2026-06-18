<?php
// UMKMart - Category Functions
require_once __DIR__ . '/db.php';

function get_all_categories(): array {
    $result = query("SELECT * FROM kategori ORDER BY id_kategori ASC");
    return $result->fetch_all(MYSQLI_ASSOC);
}

function get_category_by_id(int $id): ?array {
    $result = query("SELECT * FROM kategori WHERE id_kategori=?", 'i', [$id]);
    return $result->fetch_assoc() ?: null;
}

function add_category(string $nama, string $deskripsi = ''): int {
    query_affect("INSERT INTO kategori (nama_kategori, deskripsi) VALUES (?, ?)", 'ss', [$nama, $deskripsi]);
    return insert_id();
}

function update_category(int $id, string $nama, string $deskripsi = ''): void {
    query_affect("UPDATE kategori SET nama_kategori=?, deskripsi=? WHERE id_kategori=?", 'ssi', [$nama, $deskripsi, $id]);
}

function delete_category(int $id): void {
    query_affect("DELETE FROM kategori WHERE id_kategori=?", 'i', [$id]);
}

function category_has_products(int $id): bool {
    $result = query("SELECT COUNT(*) as total FROM produk WHERE id_kategori=?", 'i', [$id]);
    $row = $result->fetch_assoc();
    return $row['total'] > 0;
}

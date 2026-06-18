<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';
require_once '../app/category_functions.php';

require_admin();

if (!is_post()) {
    redirect(BASE_URL . 'admin/kategori.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? '')) {
    set_flash('error', 'Token tidak valid.');
    redirect(BASE_URL . 'admin/kategori.php');
}

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'add':
        $nama = trim($_POST['nama_kategori'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');

        if ($nama === '') {
            set_flash('error', 'Nama kategori wajib diisi.');
            redirect(BASE_URL . 'admin/kategori.php');
        }

        add_category($nama, $deskripsi);
        set_flash('success', 'Kategori berhasil ditambahkan.');
        redirect(BASE_URL . 'admin/kategori.php');
        break;

    case 'edit':
        $id = (int)($_POST['id_kategori'] ?? 0);
        $nama = trim($_POST['nama_kategori'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');

        if ($nama === '') {
            set_flash('error', 'Nama kategori wajib diisi.');
            redirect(BASE_URL . 'admin/kategori.php');
        }

        update_category($id, $nama, $deskripsi);
        set_flash('success', 'Kategori berhasil diperbarui.');
        redirect(BASE_URL . 'admin/kategori.php');
        break;

    case 'delete':
        $id = (int)($_POST['id_kategori'] ?? 0);

        if (category_has_products($id)) {
            set_flash('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh produk.');
            redirect(BASE_URL . 'admin/kategori.php');
        }

        delete_category($id);
        set_flash('success', 'Kategori berhasil dihapus.');
        redirect(BASE_URL . 'admin/kategori.php');
        break;

    default:
        redirect(BASE_URL . 'admin/kategori.php');
}

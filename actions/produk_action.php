<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';
require_once '../app/product_functions.php';
require_once '../app/upload.php';

require_admin();

if (!is_post()) {
    redirect(BASE_URL . 'admin/produk.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? '')) {
    set_flash('error', 'Token tidak valid.');
    redirect(BASE_URL . 'admin/produk.php');
}

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'add':
        $id_kategori = (int)($_POST['id_kategori'] ?? 0);
        $nama_produk = trim($_POST['nama_produk'] ?? '');
        $harga = (float)($_POST['harga'] ?? 0);
        $stok = (int)($_POST['stok'] ?? 0);
        $berat = (int)($_POST['berat'] ?? 0);
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $label_promo = $_POST['label_promo'] ?? 'tidak';
        $status = $_POST['status'] ?? 'aktif';

        if ($nama_produk === '' || $id_kategori === 0) {
            set_flash('error', 'Nama produk dan kategori wajib diisi.');
            redirect(BASE_URL . 'admin/tambah_produk.php');
        }

        $foto = null;
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $foto = upload_product_image($_FILES['foto']);
            if (!$foto) {
                set_flash('error', 'Gagal mengupload foto. Pastikan format JPG/PNG dan maksimal 2 MB.');
                redirect(BASE_URL . 'admin/tambah_produk.php');
            }
        }

        add_product([
            'id_kategori' => $id_kategori,
            'nama_produk' => $nama_produk,
            'harga' => $harga,
            'stok' => $stok,
            'berat' => $berat,
            'deskripsi' => $deskripsi,
            'foto' => $foto ?? '',
            'label_promo' => $label_promo,
            'status' => $status
        ]);

        set_flash('success', 'Produk berhasil ditambahkan.');
        redirect(BASE_URL . 'admin/produk.php');
        break;

    case 'edit':
        $id_produk = (int)($_POST['id_produk'] ?? 0);
        $id_kategori = (int)($_POST['id_kategori'] ?? 0);
        $nama_produk = trim($_POST['nama_produk'] ?? '');
        $harga = (float)($_POST['harga'] ?? 0);
        $stok = (int)($_POST['stok'] ?? 0);
        $berat = (int)($_POST['berat'] ?? 0);
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $label_promo = $_POST['label_promo'] ?? 'tidak';
        $status = $_POST['status'] ?? 'aktif';

        $product = get_product_by_id($id_produk);
        if (!$product) {
            set_flash('error', 'Produk tidak ditemukan.');
            redirect(BASE_URL . 'admin/produk.php');
        }

        $foto = $product['foto'];
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $new_foto = upload_product_image($_FILES['foto']);
            if ($new_foto) {
                $foto = $new_foto;
            }
        }

        update_product($id_produk, [
            'id_kategori' => $id_kategori,
            'nama_produk' => $nama_produk,
            'harga' => $harga,
            'stok' => $stok,
            'berat' => $berat,
            'deskripsi' => $deskripsi,
            'foto' => $foto,
            'label_promo' => $label_promo,
            'status' => $status
        ]);

        set_flash('success', 'Produk berhasil diperbarui.');
        redirect(BASE_URL . 'admin/produk.php');
        break;

    case 'delete':
        $id_produk = (int)($_POST['id_produk'] ?? 0);

        if (has_product_orders($id_produk)) {
            deactivate_product($id_produk);
            set_flash('success', 'Produk dinonaktifkan karena memiliki riwayat pesanan.');
        } else {
            delete_product($id_produk);
            set_flash('success', 'Produk berhasil dihapus.');
        }
        redirect(BASE_URL . 'admin/produk.php');
        break;

    default:
        redirect(BASE_URL . 'admin/produk.php');
}

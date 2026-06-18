<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';

require_pelanggan();

if (!is_post()) {
    redirect(BASE_URL . 'pelanggan/profil.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? '')) {
    set_flash('error', 'Token tidak valid.');
    redirect(BASE_URL . 'pelanggan/profil.php');
}

$id_user = current_user_id();
$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$password = $_POST['password'] ?? '';

if ($nama === '' || $email === '') {
    set_flash('error', 'Nama dan email wajib diisi.');
    redirect(BASE_URL . 'pelanggan/profil.php');
}

// Check email uniqueness (exclude current user)
$check = query("SELECT id_user FROM users WHERE email = ? AND id_user != ?", 'si', [$email, $id_user]);
if ($check->fetch_assoc()) {
    set_flash('error', 'Email sudah digunakan oleh akun lain.');
    redirect(BASE_URL . 'pelanggan/profil.php');
}

if ($password !== '') {
    if (strlen($password) < 6) {
        set_flash('error', 'Password minimal 6 karakter.');
        redirect(BASE_URL . 'pelanggan/profil.php');
    }
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    query_affect("UPDATE users SET nama=?, email=?, no_hp=?, alamat=?, password=? WHERE id_user=?", 'sssssi', [$nama, $email, $no_hp, $alamat, $hashed, $id_user]);
} else {
    query_affect("UPDATE users SET nama=?, email=?, no_hp=?, alamat=? WHERE id_user=?", 'ssssi', [$nama, $email, $no_hp, $alamat, $id_user]);
}

set_flash('success', 'Profil berhasil diperbarui.');
redirect(BASE_URL . 'pelanggan/profil.php');

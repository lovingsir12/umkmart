<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';

if (!is_post()) {
    redirect(BASE_URL . 'register.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? '')) {
    set_flash('error', 'Token tidak valid. Silakan coba lagi.');
    redirect(BASE_URL . 'register.php');
}

$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$password = $_POST['password'] ?? '';
$alamat = trim($_POST['alamat'] ?? '');

// Validate
if ($nama === '' || $email === '' || $password === '') {
    set_flash('error', 'Nama, email, dan password wajib diisi.');
    redirect(BASE_URL . 'register.php');
}

if (strlen($password) < 6) {
    set_flash('error', 'Password minimal 6 karakter.');
    redirect(BASE_URL . 'register.php');
}

// Check email uniqueness
$check = query("SELECT id_user FROM users WHERE email = ?", 's', [$email]);
if ($check->fetch_assoc()) {
    set_flash('error', 'Email sudah terdaftar.');
    redirect(BASE_URL . 'register.php');
}

$hashed = password_hash($password, PASSWORD_DEFAULT);

query_affect(
    "INSERT INTO users (nama, email, password, no_hp, alamat, role) VALUES (?, ?, ?, ?, ?, 'pelanggan')",
    'sssss',
    [$nama, $email, $hashed, $no_hp, $alamat]
);

set_flash('success', 'Pendaftaran berhasil. Silakan login.');
redirect(BASE_URL . 'login.php');

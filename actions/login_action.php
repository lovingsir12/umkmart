<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';

if (!is_post()) {
    redirect(BASE_URL . 'login.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? '')) {
    set_flash('error', 'Token tidak valid. Silakan coba lagi.');
    redirect(BASE_URL . 'login.php');
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    set_flash('error', 'Email dan password wajib diisi.');
    redirect(BASE_URL . 'login.php');
}

$result = query("SELECT * FROM users WHERE email = ?", 's', [$email]);
$user = $result->fetch_assoc();

if (!$user || !password_verify($password, $user['password'])) {
    set_flash('error', 'Email atau password salah.');
    redirect(BASE_URL . 'login.php');
}

set_user_session($user);

if ($user['role'] === 'admin') {
    redirect(BASE_URL . 'admin/dashboard.php');
} else {
    redirect(BASE_URL . 'pelanggan/dashboard.php');
}

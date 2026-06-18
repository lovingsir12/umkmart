<?php
// UMKMart - Authentication Functions
require_once __DIR__ . '/db.php';

function start_session_once(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function is_logged_in(): bool {
    start_session_once();
    return isset($_SESSION['id_user']);
}

function current_user_id(): ?int {
    start_session_once();
    return $_SESSION['id_user'] ?? null;
}

function current_user_role(): ?string {
    start_session_once();
    return $_SESSION['role'] ?? null;
}

function current_user_name(): ?string {
    start_session_once();
    return $_SESSION['nama'] ?? null;
}

function set_user_session(array $user): void {
    start_session_once();
    $_SESSION['id_user'] = (int)$user['id_user'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
}

function destroy_session(): void {
    start_session_once();
    session_destroy();
}

function require_login(): void {
    start_session_once();
    if (!is_logged_in()) {
        set_flash('warning', 'Silakan login terlebih dahulu.');
        redirect(BASE_URL . 'login.php');
    }
}

function require_admin(): void {
    require_login();
    if (current_user_role() !== 'admin') {
        redirect(BASE_URL . 'unauthorized.php');
    }
}

function require_pelanggan(): void {
    require_login();
    if (current_user_role() !== 'pelanggan') {
        redirect(BASE_URL . 'unauthorized.php');
    }
}

function redirect_if_logged_in(): void {
    if (is_logged_in()) {
        $role = current_user_role();
        if ($role === 'admin') {
            redirect(BASE_URL . 'admin/dashboard.php');
        } else {
            redirect(BASE_URL . 'pelanggan/dashboard.php');
        }
    }
}

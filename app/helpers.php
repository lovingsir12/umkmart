<?php
// UMKMart - Helper Functions
require_once __DIR__ . '/config.php';

function e(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function rupiah(float|int|string $number): string {
    return 'Rp ' . number_format((float)$number, 0, ',', '.');
}

function tanggal_indo(string $date): string {
    $time = strtotime($date);
    $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $h = $hari[date('w', $time)] ?? '';
    $d = date('j', $time);
    $m = $bulan[(int)date('n', $time)] ?? '';
    $y = date('Y', $time);
    return "$h, $d $m $y";
}

function redirect(string $url): never {
    header('Location: ' . $url);
    exit;
}

function set_flash(string $type, string $message): void {
    if (!isset($_SESSION)) session_start();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array {
    if (!isset($_SESSION)) session_start();
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function generate_invoice(): string {
    return 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
}

function is_post(): bool {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function csrf_token(): string {
    if (!isset($_SESSION)) session_start();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(string $token): bool {
    if (!isset($_SESSION)) session_start();
    if (empty($_SESSION['csrf_token']) || empty($token)) return false;
    return hash_equals($_SESSION['csrf_token'], $token);
}

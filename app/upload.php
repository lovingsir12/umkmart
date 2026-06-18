<?php
// UMKMart - Upload Functions
require_once __DIR__ . '/config.php';

function validate_file_size(array $file, int $maxSize = 2097152): bool {
    return $file['size'] <= $maxSize;
}

function validate_file_extension(string $filename, array $allowedExtensions): bool {
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    return in_array($ext, $allowedExtensions);
}

function safe_file_name(string $originalName, string $prefix = ''): string {
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $name = $prefix . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    return $name;
}

function upload_product_image(array $file): ?string {
    $allowed = ['jpg', 'jpeg', 'png'];
    $maxSize = 2097152; // 2 MB

    if ($file['error'] !== UPLOAD_ERR_OK) return null;
    if (!validate_file_extension($file['name'], $allowed)) return null;
    if (!validate_file_size($file, $maxSize)) return null;

    $dir = UPLOAD_PRODUK_PATH;
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $filename = safe_file_name($file['name'], 'produk_');
    $dest = $dir . $filename;

    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return $filename;
    }
    return null;
}

function upload_payment_proof(array $file): ?string {
    $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
    $maxSize = 2097152; // 2 MB

    if ($file['error'] !== UPLOAD_ERR_OK) return null;
    if (!validate_file_extension($file['name'], $allowed)) return null;
    if (!validate_file_size($file, $maxSize)) return null;

    $dir = UPLOAD_BUKTI_PATH;
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $filename = safe_file_name($file['name'], 'bukti_');
    $dest = $dir . $filename;

    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return $filename;
    }
    return null;
}

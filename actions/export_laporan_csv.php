<?php
require_once '../app/helpers.php';
require_once '../app/auth.php';
require_once '../app/db.php';
require_once '../app/report_functions.php';

require_admin();

$tanggal_awal = $_GET['tanggal_awal'] ?? '';
$tanggal_akhir = $_GET['tanggal_akhir'] ?? '';
$status_filter = $_GET['status'] ?? '';

$report = get_report_data($tanggal_awal, $tanggal_akhir, $status_filter);
$orders = $report['orders'];

// Set CSV headers
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="laporan_penjualan_' . date('Ymd') . '.csv"');

$output = fopen('php://output', 'w');

// UTF-8 BOM for Excel compatibility
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Header row
fputcsv($output, ['Invoice', 'Pelanggan', 'Tanggal', 'Metode Pembayaran', 'Total', 'Status']);

// Data rows
foreach ($orders as $o) {
    fputcsv($output, [
        $o['invoice'],
        $o['nama_pelanggan'] ?? '',
        $o['created_at'],
        $o['metode_pembayaran'],
        (float)$o['total'],
        $o['status']
    ]);
}

fclose($output);
exit;

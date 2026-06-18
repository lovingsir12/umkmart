<?php
// UMKMart - Download Laporan Penjualan as HTML file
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

// Set download headers
header('Content-Type: text/html; charset=utf-8');
header('Content-Disposition: attachment; filename="laporan_penjualan_' . date('Ymd') . '.html"');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - UMKMart</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 0 auto; padding: 20px; color: #333; }
        h2 { text-align: center; color: #2e7d32; margin-bottom: 5px; }
        .subtitle { text-align: center; color: #6b7280; font-size: 14px; margin-bottom: 20px; }
        .summary { display: flex; gap: 20px; justify-content: center; margin-bottom: 20px; }
        .summary-item { text-align: center; padding: 10px 20px; border: 1px solid #e5e7eb; border-radius: 8px; }
        .summary-item .num { font-size: 24px; font-weight: bold; color: #2e7d32; }
        .summary-item .label { font-size: 12px; color: #6b7280; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #e8f5e9; text-align: left; padding: 8px 12px; font-size: 13px; border-bottom: 1px solid #e5e7eb; }
        td { padding: 8px 12px; font-size: 13px; border-bottom: 1px solid #e5e7eb; }
        .footer-text { text-align: center; color: #6b7280; font-size: 12px; margin-top: 30px; }
    </style>
</head>
<body>
    <h2>UMKMart</h2>
    <p class="subtitle">Laporan Penjualan<?php if ($tanggal_awal): ?> (<?= e($tanggal_awal) ?> s/d <?= e($tanggal_akhir ?: $tanggal_awal) ?>)<?php endif; ?></p>

    <div class="summary">
        <div class="summary-item">
            <div class="num">Rp <?= number_format($report['total_revenue'], 0, ',', '.') ?></div>
            <div class="label">Total Pendapatan</div>
        </div>
        <div class="summary-item">
            <div class="num"><?= $report['total_count'] ?></div>
            <div class="label">Total Transaksi</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Pelanggan</th>
                <th>Tanggal</th>
                <th>Metode</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $o): ?>
            <tr>
                <td><?= e($o['invoice']) ?></td>
                <td><?= e($o['nama_pelanggan'] ?? '') ?></td>
                <td><?= tanggal_indo($o['created_at']) ?></td>
                <td><?= e($o['metode_pembayaran']) ?></td>
                <td>Rp <?= number_format((float)$o['total'], 0, ',', '.') ?></td>
                <td><?= e($o['status']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p class="footer-text">Dibuat pada <?= tanggal_indo(date('Y-m-d H:i:s')) ?></p>
</body>
</html>

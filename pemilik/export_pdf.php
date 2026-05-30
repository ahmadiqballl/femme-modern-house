<?php
require_once '../includes/db.php';
require_once '../includes/session.php';
if($_SESSION['role'] != 'pemilik') exit;

$tahun = $_GET['tahun'] ?? date('Y');
$stmt = $pdo->prepare("SELECT p.bulan, SUM(k.harga) as total FROM pembayaran p JOIN users u ON p.penghuni_id = u.id JOIN kamar k ON u.kamar_id = k.id WHERE p.status='lunas' AND p.tahun = ? GROUP BY p.bulan ORDER BY p.bulan");
$stmt->execute([$tahun]);
$pendapatan = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
$bulan_nama = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$total_tahunan = array_sum($pendapatan);

// Generate PDF using FPDF-like approach or simple HTML
// For simplicity, using HTML with headers to force download
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan - ' . $tahun . '</title>
    <style>
        * { margin: 0; padding: 0; }
        body { font-family: "Arial", sans-serif; padding: 20px; color: #333; }
        .container { max-width: 800px; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { font-size: 24px; margin-bottom: 5px; }
        .header p { font-size: 14px; color: #666; }
        .info-box { margin: 20px 0; padding: 15px; background: #f5f5f5; border-radius: 5px; }
        .info-box p { margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        table, th, td { border: 1px solid #333; }
        th { background-color: #0066cc; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .total-row { background-color: #e8e8e8; font-weight: bold; }
        .footer { margin-top: 40px; padding-top: 20px; border-top: 1px solid #ddd; text-align: center; font-size: 12px; color: #666; }
        .text-right { text-align: right; }
        @media print {
            body { margin: 0; padding: 10px; }
            .header { page-break-after: avoid; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>LAPORAN KEUANGAN</h1>
            <h2>FEMME MODERN HOUSE</h2>
        </div>
        
        <div class="info-box">
            <p><strong>Tahun:</strong> ' . $tahun . '</p>
            <p><strong>Tanggal Cetak:</strong> ' . date('d-m-Y H:i:s') . '</p>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Bulan</th>
                    <th class="text-right">Total Pemasukan (Rp)</th>
                </tr>
            </thead>
            <tbody>';

for($i=1; $i<=12; $i++) {
    $total = $pendapatan[$i]??0;
    $html .= '
                <tr>
                    <td>' . $bulan_nama[$i-1] . '</td>
                    <td class="text-right">' . number_format($total, 0, ',', '.') . '</td>
                </tr>';
}

$html .= '
                <tr class="total-row">
                    <td>TOTAL TAHUNAN</td>
                    <td class="text-right">' . number_format($total_tahunan, 0, ',', '.') . '</td>
                </tr>
            </tbody>
        </table>
        
        <div class="footer">
            <p>Dokumen ini dicetak dari sistem FEMME MODERN HOUSE</p>
            <p>Hanya untuk penggunaan internal | &copy; 2026</p>
            <p style="margin-top: 20px; font-size: 11px;">Tekan Ctrl+P atau pilih File > Print untuk mencetak atau simpan sebagai PDF</p>
        </div>
    </div>
</body>
</html>';

// Output dengan header untuk download atau view
$filename = 'Laporan_Keuangan_' . $tahun . '.html';
header('Content-Type: text/html; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

echo $html;
?>


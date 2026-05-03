<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan Komprehensif - BengkelKu</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 11px; color: #333; line-height: 1.5; }
        .header { text-align: center; border-bottom: 2px solid #435ebe; padding-bottom: 20px; margin-bottom: 30px; }
        .logo { font-size: 28px; font-weight: bold; color: #435ebe; }
        .report-title { font-size: 16px; font-weight: bold; margin-top: 5px; }
        .period { color: #666; font-size: 12px; margin-top: 5px; }
        .stats-grid { width: 100%; margin-bottom: 30px; }
        .stat-card { border: 1px solid #dee2e6; padding: 15px; border-radius: 8px; background: #fcfcfc; }
        .stat-label { font-size: 10px; color: #666; text-transform: uppercase; font-weight: bold; }
        .stat-value { font-size: 18px; font-weight: bold; color: #25396f; margin-top: 5px; }
        table { width: 100%; border-collapse: collapse; }
        th { background-color: #f2f4f8; padding: 12px; border-bottom: 2px solid #dee2e6; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        .text-right { text-align: right; }
        .profit-box { margin-top: 30px; background: #435ebe; color: white; padding: 20px; border-radius: 10px; text-align: center; }
        .footer { margin-top: 50px; font-size: 9px; color: #999; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">BENGKELKU</div>
        <div class="report-title">Laporan Analisis Keuangan</div>
        <div class="period">Periode Laporan: {{ $start_date }} s/d {{ $end_date }}</div>
    </div>

    <table class="stats-grid">
        <tr>
            <td width="33%" style="border: none; padding: 5px;">
                <div class="stat-card">
                    <div class="stat-label">Total Pendapatan</div>
                    <div class="stat-value">Rp {{ number_format($income, 0, ',', '.') }}</div>
                </div>
            </td>
            <td width="33%" style="border: none; padding: 5px;">
                <div class="stat-card">
                    <div class="stat-label">Total Pengeluaran Stok</div>
                    <div class="stat-value" style="color: #dc3545;">Rp {{ number_format($expense, 0, ',', '.') }}</div>
                </div>
            </td>
            <td width="33%" style="border: none; padding: 5px;">
                <div class="stat-card">
                    <div class="stat-label">Margin Laba Kotor</div>
                    <div class="stat-value" style="color: #198754;">Rp {{ number_format($profit, 0, ',', '.') }}</div>
                </div>
            </td>
        </tr>
    </table>

    <h3 style="color: #25396f; border-bottom: 1px solid #dee2e6; padding-bottom: 5px;">Rincian Arus Kas</h3>
    <table>
        <thead>
            <tr>
                <th>Kategori Transaksi</th>
                <th>Keterangan</th>
                <th class="text-right">Jumlah (IDR)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="font-weight: bold; color: #198754;">PENDAPATAN (+)</td>
                <td>Penerimaan dari Jasa Service & Penjualan Barang</td>
                <td class="text-right fw-bold">Rp {{ number_format($income, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold; color: #dc3545;">PENGELUARAN (-)</td>
                <td>Pembelian Stok Sparepart (Restock)</td>
                <td class="text-right">Rp {{ number_format($expense, 0, ',', '.') }}</td>
            </tr>
        </tbody>
        <tfoot>
            <tr style="background: #f8f9fa; font-weight: bold;">
                <td colspan="2" class="text-right">ESTIMASI LABA BERSIH OPERASIONAL</td>
                <td class="text-right" style="color: #435ebe; font-size: 14px;">Rp {{ number_format($profit, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="profit-box">
        <div style="font-size: 12px; opacity: 0.8; text-transform: uppercase;">Total Keuntungan Periode Ini</div>
        <div style="font-size: 32px; font-weight: bold; margin-top: 5px;">Rp {{ number_format($profit, 0, ',', '.') }}</div>
    </div>

    <div class="footer">
        Laporan ini dihasilkan secara otomatis oleh sistem manajemen BengkelKu.<br>
        Dicetak pada: {{ date('d F Y, H:i') }}
    </div>
</body>
</html>

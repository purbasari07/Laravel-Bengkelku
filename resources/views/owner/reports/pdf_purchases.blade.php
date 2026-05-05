<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pengeluaran Stok - BengkelKu</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 10px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #dc3545; padding-bottom: 15px; margin-bottom: 20px; }
        .logo { font-size: 24px; font-weight: bold; color: #dc3545; }
        .report-title { font-size: 14px; font-weight: bold; margin-top: 5px; }
        .period { color: #666; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background-color: #fff5f5; color: #b02a37; padding: 10px; border: 1px solid #dee2e6; text-align: left; }
        td { padding: 10px; border: 1px solid #dee2e6; }
        .text-right { text-align: right; }
        .total-row { background-color: #dc3545; color: white; font-weight: bold; }
        .footer { margin-top: 30px; font-size: 8px; color: #999; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">BENGKELKU</div>
        <div class="report-title">Laporan Pembelian Stok (Pengeluaran)</div>
        <div class="period">Periode: {{ $start_date }} s/d {{ $end_date }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="15%">Tanggal Beli</th>
                <th width="30%">Nama Barang & Brand</th>
                <th width="10%">Quantity</th>
                <th width="20%" class="text-right">Harga Beli / Unit</th>
                <th width="25%" class="text-right">Total Pengeluaran</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @foreach($purchases as $p)
            <tr>
                <td>{{ date('d/m/Y', strtotime($p->purchase_date)) }}</td>
                <td>
                    <strong>{{ $p->sparepart->name }}</strong><br>
                    <small style="color: #666;">Brand: {{ $p->sparepart->brand }}</small>
                </td>
                <td>{{ $p->quantity }} unit</td>
                <td class="text-right">Rp {{ number_format($p->purchase_price, 0, ',', '.') }}</td>
                <td class="text-right" style="font-weight: bold;">Rp {{ number_format($p->purchase_price * $p->quantity, 0, ',', '.') }}</td>
            </tr>
            @php $grandTotal += ($p->purchase_price * $p->quantity); @endphp
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="4" class="text-right">TOTAL PENGELUARAN STOK</td>
                <td class="text-right">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
        <h4 style="margin: 0 0 10px 0; color: #b02a37;">Ringkasan Pengeluaran</h4>
        <div style="font-size: 11px;">
            Total Item Dibeli: <strong>{{ $purchases->sum('quantity') }} unit</strong><br>
            Total Dana Dikeluarkan: <strong>Rp {{ number_format($grandTotal, 0, ',', '.') }}</strong>
        </div>
    </div>

    <div class="footer">
        Dicetak pada: {{ date('d/m/Y H:i') }} | Sistem Manajemen BengkelKu
    </div>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan Terperinci - BengkelKu</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 9px; color: #333; line-height: 1.4; }
        .header { text-align: center; border-bottom: 2px solid #435ebe; padding-bottom: 15px; margin-bottom: 20px; }
        .logo { font-size: 24px; font-weight: bold; color: #435ebe; margin-bottom: 5px; }
        .report-title { font-size: 14px; font-weight: bold; text-transform: uppercase; margin-bottom: 5px; }
        .period { color: #666; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #f2f4f8; color: #25396f; font-weight: bold; text-align: left; border: 1px solid #dee2e6; padding: 8px; }
        td { border: 1px solid #dee2e6; padding: 8px; vertical-align: top; }
        .text-right { text-align: right; }
        .badge { display: inline-block; padding: 2px 5px; border-radius: 3px; font-size: 8px; background: #eee; margin-right: 2px; }
        .grand-total { background-color: #435ebe; color: white; font-weight: bold; font-size: 11px; }
        .footer { margin-top: 30px; font-size: 8px; color: #999; border-top: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">BENGKELKU</div>
        <div class="report-title">Laporan Penjualan Terperinci</div>
        <div class="period">Periode: {{ $start_date }} s/d {{ $end_date }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="10%">Tanggal</th>
                <th width="12%">No. Invoice</th>
                <th width="20%">Customer & Kendaraan</th>
                <th width="35%">Rincian (Jasa & Sparepart)</th>
                <th width="8%">Mekanik</th>
                <th width="15%" class="text-right">Total Tagihan</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @foreach($sales as $s)
            <tr>
                <td>{{ $s->created_at->format('d/m/Y') }}</td>
                <td style="font-weight: bold;">#INV-{{ $s->id }}</td>
                <td>
                    <strong>{{ $s->booking->user->name ?? ($s->user->name ?? 'Walk-in') }}</strong><br>
                    <span style="color: #666;">
                        @if($s->booking && $s->booking->vehicle)
                            {{ $s->booking->vehicle->brand }} ({{ $s->booking->vehicle->license_plate }})
                        @else
                            Penjualan Langsung
                        @endif
                    </span>
                </td>
                <td>
                    {{-- Services --}}
                    @if($s->booking && $s->booking->services->count() > 0)
                        <div style="margin-bottom: 4px;"><strong>Jasa:</strong>
                        @foreach($s->booking->services as $svc)
                            <span class="badge">{{ $svc->name }}</span>
                        @endforeach
                        </div>
                    @endif
                    
                    {{-- Spareparts --}}
                    @if($s->spareparts->count() > 0)
                        <div><strong>Barang:</strong>
                        @foreach($s->spareparts as $sp)
                            <span class="badge">{{ $sp->name }} ({{ $sp->pivot->qty }}x)</span>
                        @endforeach
                        </div>
                    @endif
                </td>
                <td>{{ $s->booking->mechanic->name ?? '-' }}</td>
                <td class="text-right" style="font-weight: bold;">Rp {{ number_format($s->grand_total, 0, ',', '.') }}</td>
            </tr>
            @php $grandTotal += $s->grand_total; @endphp
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" class="text-right grand-total">GRAND TOTAL PENDAPATAN</td>
                <td class="text-right grand-total">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        Dicetak secara otomatis oleh Sistem BengkelKu pada {{ date('d/m/Y H:i') }}
    </div>
</body>
</html>

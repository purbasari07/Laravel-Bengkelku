<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Struk #{{ $transaction->id }}</title>
    <style>
        @page { size: 80mm 200mm; margin: 0; }
        body { 
            font-family: 'Courier', monospace; 
            font-size: 10px; 
            color: #000; 
            line-height: 1.2; 
            width: 70mm; 
            margin: 5mm auto; 
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .line { border-top: 1px dashed #000; margin: 5px 0; }
        .header h2 { margin: 0; font-size: 16px; text-transform: uppercase; }
        .header p { margin: 2px 0; font-size: 9px; }
        
        .info { margin: 10px 0; font-size: 9px; }
        .info table { width: 100%; }
        
        .items table { width: 100%; border-collapse: collapse; }
        .items th { border-bottom: 1px dashed #000; padding: 5px 0; text-align: left; }
        .items td { padding: 3px 0; vertical-align: top; }
        
        .totals { margin-top: 10px; }
        .totals table { width: 100%; }
        .totals td { padding: 2px 0; }
        
        .footer { margin-top: 20px; font-size: 8px; }
    </style>
</head>
<body>
    <div class="header text-center">
        <h2>BENGKELKU</h2>
        <p>SMART AUTO SERVICE</p>
        <p>Jl. Raya Bengkel No. 99, Cibinong</p>
        <p>Telp: 0812-3456-7890</p>
    </div>

    <div class="line"></div>

    <div class="info">
        <table>
            <tr>
                <td>No: #INV-{{ $transaction->id }}</td>
                <td class="text-right">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td colspan="2">Cust: {{ $transaction->booking->user->name ?? ($transaction->user->name ?? 'Walk-in') }}</td>
            </tr>
            @if($transaction->booking && $transaction->booking->vehicle)
            <tr>
                <td colspan="2">Veh: {{ $transaction->booking->vehicle->license_plate }} ({{ $transaction->booking->vehicle->brand }})</td>
            </tr>
            @endif
        </table>
    </div>

    <div class="line"></div>

    <div class="items">
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @if($transaction->booking)
                    @foreach($transaction->booking->services as $s)
                    <tr>
                        <td>{{ $s->name }} (Jasa)</td>
                        <td class="text-right">{{ number_format($s->pivot->price, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                @endif
                
                @foreach($transaction->spareparts as $sp)
                <tr>
                    <td>{{ $sp->name }}<br>x{{ $sp->pivot->qty }} @ {{ number_format($sp->pivot->price, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($sp->pivot->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="line"></div>

    <div class="totals">
        <table>
            <tr>
                <td>Subtotal Service</td>
                <td class="text-right">{{ number_format($transaction->total_service, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Subtotal Sparepart</td>
                <td class="text-right">{{ number_format($transaction->total_sparepart, 0, ',', '.') }}</td>
            </tr>
            <tr style="font-weight: bold; font-size: 12px;">
                <td>TOTAL</td>
                <td class="text-right">Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <div class="line"></div>

    <div class="footer text-center">
        <p>Terima Kasih Atas Kunjungan Anda</p>
        <p>Layanan Garansi 30 Hari</p>
        <p>Simpan Struk Ini Sebagai Bukti</p>
        <div style="margin-top: 10px;">
            *** BengkelKu Digital Solution ***
        </div>
    </div>
</body>
</html>>

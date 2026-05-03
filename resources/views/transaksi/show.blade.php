@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-transparent border-0 py-3">
                <h4 class="mb-0">Detail Transaksi #TRX-{{ $transaction->id }}</h4>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted small text-uppercase">Informasi Customer</h6>
                        <p class="fw-bold mb-0">{{ $transaction->booking->user->name }}</p>
                        <p class="small text-muted">{{ $transaction->booking->vehicle->brand }} - {{ $transaction->booking->vehicle->license_plate }}</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h6 class="text-muted small text-uppercase">Tanggal Transaksi</h6>
                        <p class="fw-bold">{{ $transaction->created_at->format('d M Y H:i') }}</p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-borderless align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-3 small text-uppercase text-muted">Deskripsi</th>
                                <th class="text-center small text-uppercase text-muted">Qty</th>
                                <th class="text-end small text-uppercase text-muted">Harga Satuan</th>
                                <th class="pe-3 text-end small text-uppercase text-muted">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Services --}}
                            @if($transaction->booking && $transaction->booking->services)
                                @foreach($transaction->booking->services as $svc)
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-600">{{ $svc->name }}</div>
                                        <div class="text-muted small">Jasa Service</div>
                                    </td>
                                    <td class="text-center">1</td>
                                    <td class="text-end">Rp {{ number_format($svc->price, 0, ',', '.') }}</td>
                                    <td class="pe-3 text-end fw-600">Rp {{ number_format($svc->price, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            @elseif($transaction->total_service > 0)
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-600">Biaya Service</div>
                                        <div class="text-muted small">Jasa Service (Manual)</div>
                                    </td>
                                    <td class="text-center">1</td>
                                    <td class="text-end">Rp {{ number_format($transaction->total_service, 0, ',', '.') }}</td>
                                    <td class="pe-3 text-end fw-600">Rp {{ number_format($transaction->total_service, 0, ',', '.') }}</td>
                                </tr>
                            @endif

                            {{-- Spareparts --}}
                            @foreach($transaction->spareparts as $sp)
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-600">{{ $sp->name }}</div>
                                    <div class="text-muted small">{{ $sp->brand }}</div>
                                </td>
                                <td class="text-center">{{ $sp->pivot->qty }}</td>
                                <td class="text-end">Rp {{ number_format($sp->pivot->price, 0, ',', '.') }}</td>
                                <td class="pe-3 text-end fw-600">Rp {{ number_format($sp->pivot->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="border-top">
                            <tr>
                                <td colspan="3" class="text-end fw-bold py-3">Total Jasa:</td>
                                <td class="pe-3 text-end py-3">Rp {{ number_format($transaction->total_service, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end fw-bold py-3">Total Sparepart:</td>
                                <td class="pe-3 text-end py-3">Rp {{ number_format($transaction->total_sparepart, 0, ',', '.') }}</td>
                            </tr>
                            <tr class="bg-primary text-white">
                                <td colspan="3" class="text-end fw-800 fs-5 py-3 rounded-start">GRAND TOTAL:</td>
                                <td class="pe-3 text-end fw-800 fs-5 py-3 rounded-end">Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <h6 class="text-muted small text-uppercase mt-4">Status Pembayaran</h6>
                @if($transaction->payments->count() > 0)
                    @foreach($transaction->payments as $p)
                        <div class="alert alert-success d-flex justify-content-between align-items-center">
                            <div>
                                <strong>Lunas via {{ $p->payment_method }}</strong><br>
                                <span class="small">Diterima pada {{ $p->payment_date }}</span>
                            </div>
                            <span class="badge bg-success">PAID</span>
                        </div>
                    @endforeach
                @else
                    <div class="alert alert-warning d-flex justify-content-between align-items-center">
                        <strong>Belum ada pembayaran.</strong>
                        <span class="badge bg-warning">UNPAID</span>
                    </div>
                @endif

                <a href="{{ route('transaksi.index') }}" class="btn btn-light mt-3">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection

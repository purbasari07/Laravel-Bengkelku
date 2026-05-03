@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-transparent border-0 py-3 d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Detail Booking #{{ $booking->id }}</h4>
                <span class="badge bg-{{ $booking->status == 'selesai' ? 'success' : ($booking->status == 'dikerjakan' ? 'primary' : 'warning') }} px-3 py-2">
                    {{ strtoupper($booking->status) }}
                </span>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted small text-uppercase">Informasi Pemilik</h6>
                        <p class="fw-bold mb-1">{{ $booking->user->name }}</p>
                        <p class="small text-muted mb-0"><i class="bi bi-telephone me-1"></i> {{ $booking->user->customer->no_hp ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted small text-uppercase">Kendaraan</h6>
                        <p class="fw-bold mb-0">{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</p>
                        <p class="small text-muted">{{ $booking->vehicle->license_plate }} ({{ $booking->vehicle->color }})</p>
                    </div>
                </div>

                <div class="row mb-4 border-top pt-3">
                    <div class="col-md-6">
                        <h6 class="text-muted small text-uppercase">Jadwal</h6>
                        <p class="mb-1"><i class="bi bi-calendar-event me-2"></i> {{ $booking->booking_date }}</p>
                        <p><i class="bi bi-clock me-2"></i> {{ $booking->booking_time }} WIB</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted small text-uppercase">Mekanik Terpilih</h6>
                        <p class="fw-bold">{{ $booking->mechanic->name ?? 'Belum Ditugaskan' }}</p>
                    </div>
                </div>

                <div class="mb-4 border-top pt-3">
                    <h6 class="text-muted small text-uppercase">Layanan yang Dipilih</h6>
                    <ul class="list-group list-group-flush mb-2">
                        @php $totalService = 0; @endphp
                        @foreach($booking->services as $svc)
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                            <span><i class="bi bi-check2-circle text-success me-2"></i> {{ $svc->name }}</span>
                            <span class="fw-bold text-dark">Rp {{ number_format($svc->price, 0, ',', '.') }}</span>
                        </li>
                        @php $totalService += $svc->price; @endphp
                        @endforeach
                    </ul>
                    <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded-3">
                        <span class="fw-bold">Estimasi Total Jasa</span>
                        <span class="fw-800 fs-5 text-primary">Rp {{ number_format($totalService, 0, ',', '.') }}</span>
                    </div>
                    <small class="text-muted">*Belum termasuk biaya sparepart (jika ada) yang akan dihitung saat pengerjaan selesai.</small>
                </div>

                <div class="mb-4 border-top pt-3">
                    <h6 class="text-muted small text-uppercase">Informasi Pembayaran</h6>
                    @if($booking->transaction)
                        <div class="d-flex align-items-center mb-2">
                            <span class="me-2">Status:</span>
                            @if($booking->transaction->payments->where('payment_status', 'success')->count() > 0)
                                <span class="badge bg-success">TERBAYAR</span>
                            @else
                                <span class="badge bg-warning text-dark">MENUNGGU PEMBAYARAN</span>
                            @endif
                        </div>
                        <p class="mb-0">Total Transaksi: <strong class="text-dark">Rp {{ number_format($booking->transaction->grand_total, 0, ',', '.') }}</strong></p>
                        @if($booking->transaction->payments->where('payment_status', 'success')->count() == 0 && auth()->user()->role === 'customer')
                            <a href="{{ route('transaksi.pay', $booking->transaction->id) }}" class="btn btn-sm btn-success mt-2 rounded-pill px-3">
                                <i class="bi bi-credit-card me-1"></i> Bayar Sekarang
                            </a>
                        @endif
                    @else
                        <p class="text-muted mb-0 italic">Transaksi belum dibuat oleh kasir.</p>
                    @endif
                </div>

                <div class="mb-4 border-top pt-3">
                    <h6 class="text-muted small text-uppercase">Keluhan / Catatan</h6>
                    <div class="p-3 bg-light rounded border-start border-4 border-primary">
                        {{ $booking->complaint ?? 'Tidak ada catatan.' }}
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex gap-2">
                    <a href="{{ route('booking.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Kembali</a>
                    @if(in_array(auth()->user()->role, ['admin', 'kasir', 'mekanik']))
                        <a href="{{ route('booking.edit', $booking->id) }}" class="btn btn-primary rounded-pill px-4">Update Booking</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

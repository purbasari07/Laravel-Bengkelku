@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h3 class="fw-800"><i class="bi bi-wallet2 me-2"></i>Cashier Workspace</h3>
            <p class="text-muted">Kelola pembayaran, tagihan, dan persetujuan booking pelanggan.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <div class="bg-white shadow-sm rounded-pill px-4 py-2 d-inline-flex align-items-center">
                <i class="bi bi-calendar-event text-primary me-2"></i>
                <span class="small fw-bold">{{ date('d F Y') }}</span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 bg-warning text-white">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="bg-white bg-opacity-25 rounded-3 p-2">
                        <i class="bi bi-hourglass-split fs-4"></i>
                    </div>
                </div>
                <h6 class="opacity-75 small text-uppercase fw-bold mb-1">Menunggu Persetujuan</h6>
                <h3 class="fw-800 mb-0">{{ $waitingCount }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 bg-primary text-white">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="bg-white bg-opacity-25 rounded-3 p-2">
                        <i class="bi bi-tools fs-4"></i>
                    </div>
                </div>
                <h6 class="opacity-75 small text-uppercase fw-bold mb-1">Sedang Dikerjakan</h6>
                <h3 class="fw-800 mb-0">{{ $ongoingCount }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 bg-success text-white">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="bg-white bg-opacity-25 rounded-3 p-2">
                        <i class="bi bi-cash-coin fs-4"></i>
                    </div>
                </div>
                <h6 class="opacity-75 small text-uppercase fw-bold mb-1">Menunggu Pembayaran</h6>
                <h3 class="fw-800 mb-0">{{ $waitingPaymentCount }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Transaksi Perlu Tindakan</h5>
                <a href="{{ route('transaksi.index') }}" class="btn btn-light btn-sm rounded-pill px-3">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 border-0 small text-uppercase">Customer</th>
                                <th class="border-0 small text-uppercase">Total Tagihan</th>
                                <th class="border-0 small text-uppercase text-center">Status</th>
                                <th class="pe-4 border-0 small text-uppercase text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingTransactions as $t)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold">{{ $t->booking->user->name ?? 'N/A' }}</div>
                                    <small class="text-muted">#INV-{{ $t->id }}</small>
                                </td>
                                <td class="fw-bold">Rp {{ number_format($t->total_price, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <span class="badge bg-light-warning text-warning rounded-pill px-3">Belum Bayar</span>
                                </td>
                                <td class="pe-4 text-end">
                                    <a href="{{ route('payment.index') }}" class="btn btn-sm btn-primary rounded-pill px-3">
                                        Bayar Now
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                            @if(count($pendingTransactions) == 0)
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted small">Semua transaksi sudah lunas! 👏</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Manajemen Cepat</h5>
            </div>
            <div class="card-body p-4">
                <div class="list-group list-group-flush mb-4">
                    <a href="{{ route('booking.offline') }}" class="btn btn-primary w-100 rounded-pill mb-3 py-2 text-start px-3 d-flex align-items-center justify-content-between">
                        <span><i class="bi bi-calendar-plus me-2"></i> Offline Booking</span>
                        <i class="bi bi-plus-circle small"></i>
                    </a>
                    <a href="{{ route('transaksi.direct-sparepart') }}" class="btn btn-outline-primary w-100 rounded-pill mb-3 py-2 text-start px-3 d-flex align-items-center justify-content-between">
                        <span><i class="bi bi-cart-plus me-2"></i> Jual Sparepart Langsung</span>
                        <i class="bi bi-plus-circle small"></i>
                    </a>
                </div>

                <div class="list-group list-group-flush mt-2">
                    <h6 class="fw-bold small text-uppercase text-muted mb-3 border-top pt-3">Servis Siap Tagih</h6>
                    @foreach($completedBookings as $b)
                    <div class="list-group-item px-0 border-0 mb-3 bg-light rounded-4 p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold small">{{ $b->user->name ?? 'N/A' }}</div>
                            <div class="text-muted" style="font-size: 11px;">{{ $b->vehicle->license_plate ?? '-' }}</div>
                        </div>
                        <a href="{{ route('transaksi.create', ['booking_id' => $b->id]) }}" class="btn btn-sm btn-white shadow-sm rounded-pill text-primary border-0">
                            <i class="bi bi-plus-lg"></i>
                        </a>
                    </div>
                    @endforeach
                    @if(count($completedBookings) == 0)
                    <div class="text-center py-4 text-muted small border border-dashed rounded-4">
                        <i class="bi bi-emoji-smile d-block fs-3 mb-2 opacity-50"></i>
                        Tidak ada antrian tagihan.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

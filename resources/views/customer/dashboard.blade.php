@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="fw-800">👋 Halo, {{ auth()->user()->name }}!</h3>
            <p class="text-muted">Selamat datang di dashboard BengkelKu.</p>
        </div>
    </div>
</div>

<div class="page-content">
    <div class="row">
        <!-- STATS -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 bg-primary text-white mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-white text-primary rounded-3 p-3 me-3" style="width:50px;height:50px;display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-car-front-fill fs-4"></i>
                        </div>
                        <div>
                            <h6 class="text-white-50 small mb-0">Total Kendaraan</h6>
                            <h2 class="mb-0 fw-800">{{ $vehiclesCount }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 bg-info text-white mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-white text-info rounded-3 p-3 me-3" style="width:50px;height:50px;display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-calendar-check fs-4"></i>
                        </div>
                        <div>
                            <h6 class="text-white-50 small mb-0">Riwayat Servis</h6>
                            <h2 class="mb-0 fw-800">{{ $bookingHistory->count() }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 bg-success text-white mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-white text-success rounded-3 p-3 me-3" style="width:50px;height:50px;display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-cash-stack fs-4"></i>
                        </div>
                        <div>
                            <h6 class="text-white-50 small mb-0">Total Pengeluaran</h6>
                            <h2 class="mb-0 fw-800">Rp {{ number_format($totalSpending, 0, ',', '.') }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <!-- RECENT BOOKINGS -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-header bg-transparent border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-700">Riwayat Booking Terakhir</h5>
                    <a href="{{ route('booking.index') }}" class="btn btn-sm btn-light rounded-pill">Lihat Semua</a>
                </div>
                <div class="card-body px-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3 text-muted small fw-600">KENDARAAN</th>
                                    <th class="py-3 text-muted small fw-600">TANGGAL</th>
                                    <th class="py-3 text-muted small fw-600">STATUS</th>
                                    <th class="pe-4 py-3 text-end text-muted small fw-600">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bookingHistory as $b)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar bg-light-primary text-primary rounded-3 p-2 me-2">
                                                <i class="bi bi-car-front"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold small">{{ $b->vehicle->brand }} {{ $b->vehicle->model }}</div>
                                                <div class="text-muted" style="font-size:11px;">{{ $b->vehicle->license_plate }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small">{{ \Carbon\Carbon::parse($b->booking_date)->format('d M Y') }}</div>
                                        <div class="text-muted" style="font-size:11px;">{{ $b->booking_time }}</div>
                                    </td>
                                    <td>
                                        @php
                                            $badgeClass = match($b->status) {
                                                'pending' => 'bg-light-warning text-warning',
                                                'dikerjakan' => 'bg-light-primary text-primary',
                                                'selesai' => 'bg-light-success text-success',
                                                'batal' => 'bg-light-danger text-danger',
                                                default => 'bg-light text-dark'
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }} rounded-pill px-3">{{ ucfirst($b->status) }}</span>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <a href="{{ route('booking.show', $b->id) }}" class="btn btn-sm btn-primary rounded-pill">Detail</a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="bi bi-calendar-x fs-1 d-block mb-3 opacity-25"></i>
                                        Belum ada riwayat booking.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- QUICK ACTIONS -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div class="card-header bg-transparent border-0 py-3 px-4">
                    <h5 class="mb-0 fw-700">Aksi Cepat</h5>
                </div>
                <div class="card-body px-4">
                    <a href="{{ route('booking.create') }}" class="btn btn-primary w-100 rounded-pill mb-3 py-2 text-start px-3 d-flex align-items-center justify-content-between">
                        <span><i class="bi bi-calendar-plus me-2"></i> Buat Booking Baru</span>
                        <i class="bi bi-chevron-right small"></i>
                    </a>
                    <a href="{{ route('vehicle.create') }}" class="btn btn-outline-primary w-100 rounded-pill mb-3 py-2 text-start px-3 d-flex align-items-center justify-content-between">
                        <span><i class="bi bi-car-front me-2"></i> Tambah Kendaraan</span>
                        <i class="bi bi-chevron-right small"></i>
                    </a>
                    <hr class="my-4 opacity-50">
                    <div class="alert alert-light border-0 rounded-4 small">
                        <i class="bi bi-info-circle me-2 text-primary"></i>
                        Punya kendala? Hubungi tim support kami via WhatsApp untuk bantuan langsung.
                    </div>
                    <a href="#" class="btn btn-success w-100 rounded-pill py-2">
                        <i class="bi bi-whatsapp me-2"></i> Hubungi Support
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

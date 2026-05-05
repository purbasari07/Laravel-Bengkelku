@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h3 class="fw-800"><i class="bi bi-speedometer2 me-2"></i>Admin Overview</h3>
            <p class="text-muted">Selamat datang kembali, {{ auth()->user()->name }}. Berikut adalah ringkasan operasional BengkelKu.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <div class="btn-group shadow-sm rounded-pill">
                <button class="btn btn-white border-0 py-2 px-4 rounded-start-pill small fw-bold active">Overview</button>
                <button class="btn btn-white border-0 py-2 px-4 rounded-end-pill small fw-bold">Analytics</button>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-light-primary text-primary rounded-3 p-3 me-3">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small text-uppercase fw-bold mb-0">Customers</h6>
                        <h3 class="fw-800 mb-0">{{ $totalCustomer }}</h3>
                    </div>
                </div>
                <div class="progress" style="height: 4px;">
                    <div class="progress-bar bg-primary" style="width: 75%"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-light-success text-success rounded-3 p-3 me-3">
                        <i class="bi bi-calendar-check fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small text-uppercase fw-bold mb-0">Bookings</h6>
                        <h3 class="fw-800 mb-0">{{ $totalBooking }}</h3>
                    </div>
                </div>
                <div class="progress" style="height: 4px;">
                    <div class="progress-bar bg-success" style="width: 60%"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-light-warning text-warning rounded-3 p-3 me-3">
                        <i class="bi bi-tools fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small text-uppercase fw-bold mb-0">Spareparts</h6>
                        <h3 class="fw-800 mb-0">{{ $totalSparepart }}</h3>
                    </div>
                </div>
                <div class="progress" style="height: 4px;">
                    <div class="progress-bar bg-warning" style="width: 45%"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-light-danger text-danger rounded-3 p-3 me-3">
                        <i class="bi bi-receipt fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small text-uppercase fw-bold mb-0">Transactions</h6>
                        <h3 class="fw-800 mb-0">{{ $totalTransaksi }}</h3>
                    </div>
                </div>
                <div class="progress" style="height: 4px;">
                    <div class="progress-bar bg-danger" style="width: 85%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Aktivitas Booking Terbaru</h5>
                <a href="{{ route('booking.index') }}" class="btn btn-light btn-sm rounded-pill px-3">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 border-0 small text-uppercase">Customer</th>
                                <th class="border-0 small text-uppercase">Kendaraan</th>
                                <th class="border-0 small text-uppercase">Status</th>
                                <th class="pe-4 border-0 small text-uppercase text-end">Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($booking as $b)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded-circle p-2 me-2" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-person text-primary"></i>
                                        </div>
                                        <span class="fw-bold">{{ $b->user->name ?? 'User' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <small class="fw-bold">{{ $b->vehicle->license_plate ?? '-' }}</small>
                                    <div class="text-muted small">{{ $b->vehicle->brand ?? '-' }} {{ $b->vehicle->model ?? '-' }}</div>
                                </td>
                                <td>
                                    @php
                                        $statusClass = [
                                            'pending' => 'bg-light-warning text-warning',
                                            'dikerjakan' => 'bg-light-primary text-primary',
                                            'selesai' => 'bg-light-success text-success',
                                            'batal' => 'bg-light-danger text-danger',
                                        ][$b->status] ?? 'bg-light text-dark';
                                    @endphp
                                    <span class="badge {{ $statusClass }} rounded-pill px-3 small">{{ ucfirst($b->status) }}</span>
                                </td>
                                <td class="pe-4 text-end">
                                    <small class="text-muted">{{ $b->created_at->diffForHumans() }}</small>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Quick Actions</h5>
            </div>
            <div class="card-body p-4">
                <div class="d-grid gap-3">
                    <a href="{{ route('booking.create') }}" class="btn btn-primary py-3 rounded-4 d-flex align-items-center justify-content-between px-4">
                        <span><i class="bi bi-plus-lg me-2"></i> Buat Booking Baru</span>
                        <i class="bi bi-chevron-right small opacity-50"></i>
                    </a>
                    <a href="{{ route('sparepart.create') }}" class="btn btn-light-primary py-3 rounded-4 d-flex align-items-center justify-content-between px-4">
                        <span class="text-primary"><i class="bi bi-box-seam me-2"></i> Tambah Sparepart</span>
                        <i class="bi bi-chevron-right small opacity-50 text-primary"></i>
                    </a>
                    <a href="{{ route('carousel.index') }}" class="btn btn-light-info py-3 rounded-4 d-flex align-items-center justify-content-between px-4">
                        <span class="text-info"><i class="bi bi-images me-2"></i> Kelola Carousel</span>
                        <i class="bi bi-chevron-right small opacity-50 text-info"></i>
                    </a>
                    <a href="{{ route('user.index') }}" class="btn btn-light-secondary py-3 rounded-4 d-flex align-items-center justify-content-between px-4">
                        <span class="text-secondary"><i class="bi bi-person-gear me-2"></i> User Management</span>
                        <i class="bi bi-chevron-right small opacity-50 text-secondary"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
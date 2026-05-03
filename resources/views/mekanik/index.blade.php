@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h3 class="fw-800"><i class="bi bi-tools me-2"></i>Mechanic Station</h3>
            <p class="text-muted">Halo, {{ auth()->user()->name }}. Ayo selesaikan tugas servis pelanggan hari ini dengan teliti!</p>
        </div>
        <div class="col-md-4 text-md-end">
             <a href="{{ route('booking.offline') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class="bi bi-plus-lg me-2"></i>Booking Walk-in
            </a>
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100 bg-primary text-white">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="bg-white bg-opacity-25 rounded-4 p-3 me-3">
                    <i class="bi bi-wrench-adjustable fs-3"></i>
                </div>
                <div>
                    <h6 class="opacity-75 small text-uppercase fw-bold mb-0">Sedang Dikerjakan</h6>
                    <h3 class="fw-800 mb-0">{{ $ongoingCount }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100 bg-success text-white">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="bg-white bg-opacity-25 rounded-4 p-3 me-3">
                    <i class="bi bi-check2-circle fs-3"></i>
                </div>
                <div>
                    <h6 class="opacity-75 small text-uppercase fw-bold mb-0">Total Selesai</h6>
                    <h3 class="fw-800 mb-0">{{ $completedCount }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">Tugas Sedang Berjalan</h5>
        <div class="small text-muted"><i class="bi bi-circle-fill text-primary small me-1"></i> {{ $ongoingCount }} Aktif</div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 border-0 small text-uppercase">Kendaraan</th>
                        <th class="border-0 small text-uppercase">Pemilik</th>
                        <th class="border-0 small text-uppercase">Keluhan / Catatan</th>
                        <th class="pe-4 border-0 small text-uppercase text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ongoingBookings as $b)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-uppercase">{{ $b->vehicle->license_plate ?? '-' }}</div>
                            <small class="text-muted">{{ $b->vehicle->brand ?? '' }} {{ $b->vehicle->model ?? '' }}</small>
                        </td>
                        <td>{{ $b->user->name ?? 'N/A' }}</td>
                        <td>
                            <div class="text-truncate" style="max-width: 300px;" title="{{ $b->complaint }}">
                                {{ $b->complaint ?? '-' }}
                            </div>
                        </td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('booking.edit', $b->id) }}" class="btn btn-sm btn-primary rounded-pill px-3">
                                <i class="bi bi-pencil-square me-1"></i> Update Status
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i class="bi bi-emoji-smile fs-1 d-block mb-3 opacity-25"></i>
                            <p class="mb-0 small">Belum ada tugas pengerjaan yang sedang berjalan.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

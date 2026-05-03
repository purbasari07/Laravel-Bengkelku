@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3><i class="bi bi-cart-check me-2"></i>Laporan Penjualan</h3>
    <p>Daftar transaksi dan penjualan jasa/barang</p>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <form action="{{ route('reports.sales') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label small fw-bold">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control rounded-3" value="{{ $start_date }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control rounded-3" value="{{ $end_date }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">Jenis Kendaraan</label>
                <select name="vehicle_type" class="form-select rounded-3">
                    <option value="">Semua Jenis</option>
                    <option value="Mobil" {{ $vehicle_type == 'Mobil' ? 'selected' : '' }}>Mobil</option>
                    <option value="Motor" {{ $vehicle_type == 'Motor' ? 'selected' : '' }}>Motor</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100 rounded-3">
                    <i class="bi bi-filter me-2"></i>Terapkan Filter
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">Daftar Transaksi</h5>
        <a href="{{ route('reports.export', ['type' => 'sales', 'start_date' => $start_date, 'end_date' => $end_date, 'vehicle_type' => $vehicle_type]) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3" target="_blank">
            <i class="bi bi-file-earmark-pdf me-1"></i>Ekspor PDF
        </a>
    </div>
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>No. Invoice</th>
                        <th>Customer</th>
                        <th>Kendaraan</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $s)
                    <tr>
                        <td>{{ $s->created_at->format('d/m/Y H:i') }}</td>
                        <td><span class="fw-bold">#INV-{{ $s->id }}</span></td>
                        <td>{{ $s->booking->user->name ?? ($s->user->name ?? 'Walk-in') }}</td>
                        <td>
                            @if($s->booking && $s->booking->vehicle)
                            <span class="badge bg-light-primary text-primary px-3 rounded-pill">
                                {{ $s->booking->vehicle->type }}
                            </span>
                            <small class="d-block text-muted">{{ $s->booking->vehicle->license_plate }}</small>
                            @else
                            <span class="text-muted small">Tanpa Kendaraan</span>
                            @endif
                        </td>
                        <td class="fw-bold">Rp {{ number_format($s->grand_total, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">Tidak ada data transaksi ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

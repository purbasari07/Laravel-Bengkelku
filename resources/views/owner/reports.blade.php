@extends('layouts.app')

@section('content')
<div class="page-heading d-flex justify-content-between align-items-center mb-0">
    <div>
        <h3 class="fw-800" style="color: #25396f;">Laporan & Monitoring</h3>
        <p class="text-muted">Filter transaksi dan analisis sparepart</p>
    </div>
    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-light-primary rounded-pill px-3">
        <i class="bi bi-house-door me-1"></i> Dashboard
    </a>
</div>

<!-- FILTERS CARD -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <form method="GET" class="row g-3">
            <div class="col-md-2">
                <label class="form-label small fw-bold text-muted">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $start_date }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold text-muted">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $end_date }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold text-muted">Jenis Kendaraan</label>
                <input type="text" name="brand" class="form-control form-control-sm" placeholder="Semua" value="{{ $brand }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">Jasa / Service</label>
                <select name="service_id" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach($services as $s)
                    <option value="{{ $s->id }}" {{ $service_id == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">Sparepart</label>
                <select name="sparepart_id" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach($spareparts as $sp)
                    <option value="{{ $sp->id }}" {{ $sparepart_id == $sp->id ? 'selected' : '' }}>{{ $sp->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <!-- ACTION BUTTONS (LIKE IMAGE) -->
            <div class="col-12 d-flex flex-wrap gap-2 mt-4">
                <button type="submit" class="btn btn-primary rounded-3 px-4 py-2 shadow-sm" style="background-color: #000080; border: none;">
                    <i class="bi bi-funnel-fill me-2"></i>Filter
                </button>
                <a href="{{ route('reports.export', ['type' => 'sales', 'start_date' => $start_date, 'end_date' => $end_date]) }}" class="btn btn-danger rounded-3 px-4 py-2 shadow-sm" style="background-color: #ff5252; border: none;">
                    <i class="bi bi-file-earmark-pdf-fill me-2"></i>PDF Penjualan Filtered
                </a>
                <a href="{{ route('reports.export', ['type' => 'purchases', 'start_date' => $start_date, 'end_date' => $end_date]) }}" class="btn btn-warning text-white rounded-3 px-4 py-2 shadow-sm" style="background-color: #ff9800; border: none;">
                    <i class="bi bi-box-seam-fill me-2"></i>PDF Pembelian Barang
                </a>
                <a href="{{ route('reports.export', ['type' => 'financial', 'start_date' => $start_date, 'end_date' => $end_date]) }}" class="btn btn-success rounded-3 px-4 py-2 shadow-sm" style="background-color: #4caf50; border: none;">
                    <i class="bi bi-printer-fill me-2"></i>Cetak Laporan Keseluruhan (All)
                </a>
            </div>
        </form>
    </div>
</div>

<!-- TOP METRICS (IMAGE STYLE) -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="icon-box bg-success text-white rounded-4 me-4 d-flex align-items-center justify-content-center shadow" style="width: 70px; height: 70px; font-size: 30px;">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <div>
                    <h6 class="text-muted small fw-bold mb-1">Total Pendapatan</h6>
                    <h4 class="fw-800 mb-0" style="color: #25396f;">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="icon-box rounded-4 me-4 d-flex align-items-center justify-content-center shadow text-white" style="width: 70px; height: 70px; font-size: 30px; background-color: #000080;">
                    <i class="bi bi-receipt"></i>
                </div>
                <div>
                    <h6 class="text-muted small fw-bold mb-1">Total Transaksi</h6>
                    <h4 class="fw-800 mb-0" style="color: #25396f;">{{ $totalTrx }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="icon-box bg-info text-white rounded-4 me-4 d-flex align-items-center justify-content-center shadow" style="width: 70px; height: 70px; font-size: 30px; background-color: #4fc3f7 !important;">
                    <i class="bi bi-graph-up"></i>
                </div>
                <div>
                    <h6 class="text-muted small fw-bold mb-1">Rata-rata per Transaksi</h6>
                    <h4 class="fw-800 mb-0" style="color: #25396f;">Rp {{ number_format($avgTrx, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- GRAPH & POPULAR -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Tren Pendapatan Harian</h5>
            </div>
            <div class="card-body p-4">
                <canvas id="dailyChart" style="height: 300px;"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Layanan & Sparepart Terlaris</h5>
            </div>
            <div class="card-body p-4">
                <h6 class="fw-bold small text-primary mb-3">5 Layanan Teratas</h6>
                @foreach($bestServices as $bs)
                <div class="d-flex justify-content-between mb-2">
                    <span class="small">{{ $bs->name }}</span>
                    <span class="badge bg-light-primary text-primary px-3 rounded-pill">{{ $bs->total }}x</span>
                </div>
                @endforeach
                
                <hr class="my-4">
                
                <h6 class="fw-bold small text-success mb-3">5 Sparepart Teratas</h6>
                @foreach($bestSpareparts as $bsp)
                <div class="d-flex justify-content-between mb-2">
                    <span class="small">{{ $bsp->name }}</span>
                    <span class="badge bg-light-success text-success px-3 rounded-pill">{{ (int)$bsp->total }} unit</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- TABLES -->
<div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
    <div class="card-header bg-light-primary py-3 px-4 border-0">
        <h6 class="fw-bold mb-0">Rincian Transaksi Service</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Invoice</th>
                        <th>Customer / Kendaraan</th>
                        <th>Layanan</th>
                        <th>Mekanik</th>
                        <th class="text-end pe-4">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions->whereNotNull('booking_id') as $t)
                    <tr>
                        <td class="ps-4 fw-bold text-primary">#{{ $t->id }}</td>
                        <td>
                            <div>{{ $t->booking->user->name ?? '-' }}</div>
                            <small class="text-muted">{{ $t->booking->vehicle->brand ?? 'N/A' }} ({{ $t->booking->vehicle->license_plate ?? 'N/A' }})</small>
                        </td>
                        <td>
                            @foreach($t->booking->services as $s)
                            <span class="badge bg-light-info text-info small" style="font-size:10px">{{ $s->name }}</span>
                            @endforeach
                        </td>
                        <td>{{ $t->booking->mechanic->name ?? '-' }}</td>
                        <td class="text-end pe-4 fw-bold">Rp {{ number_format($t->grand_total, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
    <div class="card-header bg-light-success py-3 px-4 border-0">
        <h6 class="fw-bold mb-0 text-success">Penjualan Sparepart Langsung</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Invoice</th>
                        <th>Pelanggan</th>
                        <th>Barang yang Dibeli</th>
                        <th class="text-end pe-4">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions->whereNull('booking_id') as $t)
                    <tr>
                        <td class="ps-4 fw-bold text-success">#{{ $t->id }}</td>
                        <td>{{ $t->booking->user->name ?? 'Walk-in' }}</td>
                        <td>
                            @foreach($t->spareparts as $sp)
                            <span class="badge bg-light small text-dark">{{ $sp->name }} ({{ $sp->pivot->qty }}x)</span>
                            @endforeach
                        </td>
                        <td class="text-end pe-4 fw-bold">Rp {{ number_format($t->grand_total, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
    <div class="card-header bg-light-danger py-3 px-4 border-0">
        <h6 class="fw-bold mb-0 text-danger">Pembelian Stok Sparepart</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Tanggal</th>
                        <th>Nama Barang</th>
                        <th>Quantity</th>
                        <th>Harga Beli</th>
                        <th class="text-end pe-4">Total Pengeluaran</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($purchases as $p)
                    <tr>
                        <td class="ps-4 small">{{ $p->purchase_date }}</td>
                        <td class="fw-bold">{{ $p->sparepart->name }}</td>
                        <td>{{ $p->quantity }}</td>
                        <td>Rp {{ number_format($p->purchase_price, 0, ',', '.') }}</td>
                        <td class="text-end pe-4 fw-bold text-danger">Rp {{ number_format($p->purchase_price * $p->quantity, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('dailyChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode(array_keys($chartData->toArray())) !!},
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: {!! json_encode(array_values($chartData->toArray())) !!},
                borderColor: '#435ebe',
                borderWidth: 2,
                tension: 0.1,
                fill: false,
                pointRadius: 4,
                pointBackgroundColor: '#435ebe'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.03)' },
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString();
                        },
                    }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
</script>
@endsection

@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h3 class="fw-800" style="color: #25396f;">Owner Dashboard</h3>
            <p class="text-muted small">Monitor performa BengkelKu secara harian.</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('reports.index') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class="bi bi-graph-up-arrow me-2"></i>Buka Laporan & Analisis
            </a>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- STATS CARDS (HIGH CONTRAST STYLE) -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="icon-box bg-success text-white rounded-4 me-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 55px; height: 55px; font-size: 24px; flex-shrink: 0;">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <div>
                    <h6 class="text-muted small fw-bold mb-0" style="font-size: 11px;">Pendapatan Hari Ini</h6>
                    <h5 class="fw-800 mb-0" style="color: #25396f;">Rp {{ number_format($incomeToday, 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="icon-box bg-primary text-white rounded-4 me-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 55px; height: 55px; font-size: 24px; flex-shrink: 0; background-color: #000080 !important;">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div>
                    <h6 class="text-muted small fw-bold mb-0" style="font-size: 11px;">Pendapatan Bulan Ini</h6>
                    <h5 class="fw-800 mb-0" style="color: #25396f;">Rp {{ number_format($incomeMonth, 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="icon-box bg-info text-white rounded-4 me-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 55px; height: 55px; font-size: 24px; flex-shrink: 0; background-color: #4fc3f7 !important;">
                    <i class="bi bi-calendar-event"></i>
                </div>
                <div>
                    <h6 class="text-muted small fw-bold mb-0" style="font-size: 11px;">Booking Hari Ini</h6>
                    <h5 class="fw-800 mb-0" style="color: #25396f;">{{ $bookingsToday }} <small class="fw-normal text-muted" style="font-size: 10px;">unit</small></h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="icon-box bg-danger text-white rounded-4 me-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 55px; height: 55px; font-size: 24px; flex-shrink: 0;">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <h6 class="text-muted small fw-bold mb-0" style="font-size: 11px;">Booking Bulan Ini</h6>
                    <h5 class="fw-800 mb-0" style="color: #25396f;">{{ $bookingsMonth }} <small class="fw-normal text-muted" style="font-size: 10px;">unit</small></h5>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12 col-xl-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header border-0 bg-transparent py-4 px-4">
                <h5 class="fw-700 mb-0">Tren Pendapatan (7 Hari Terakhir)</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <canvas id="incomeChart" height="120"></canvas>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-4">
        <div class="card shadow-sm border-0 rounded-4 h-100">
            <div class="card-header border-0 bg-transparent py-4 px-4">
                <h5 class="fw-700 mb-0">Aktivitas Terakhir</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <tbody>
                            @foreach($recentTransactions as $t)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold small">{{ $t->booking->user->name ?? 'Walk-in' }}</div>
                                    <div class="text-muted" style="font-size:10px;">#INV-{{ $t->id }}</div>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="fw-800 small text-primary">Rp {{ number_format($t->grand_total, 0, ',', '.') }}</div>
                                    <span class="badge bg-light-success text-success fw-bold" style="font-size:9px">LUNAS</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('incomeChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [{
                label: 'Pendapatan',
                data: {!! json_encode($chartData) !!},
                fill: false,
                borderColor: '#435ebe',
                borderWidth: 2,
                tension: 0.1,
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
                        }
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

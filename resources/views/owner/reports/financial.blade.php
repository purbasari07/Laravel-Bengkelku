@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3><i class="bi bi-cash-stack me-2"></i>Laporan Keuangan</h3>
            <p>Rangkuman pendapatan dan pengeluaran operasional</p>
        </div>
        <form action="{{ route('reports.financial') }}" method="GET" class="d-flex gap-2">
            <select name="month" class="form-select border-0 shadow-sm rounded-pill px-3">
                @foreach(range(1, 12) as $m)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                        {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                    </option>
                @endforeach
            </select>
            <select name="year" class="form-select border-0 shadow-sm rounded-pill px-3">
                @foreach(range(date('Y')-2, date('Y')) as $y)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary rounded-pill px-4">Filter</button>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 bg-primary text-white">
            <div class="card-body p-4 text-center">
                <div class="small opacity-75 mb-1 text-uppercase fw-bold">Total Pendapatan</div>
                <h2 class="fw-800">Rp {{ number_format($details['income'], 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 bg-danger text-white">
            <div class="card-body p-4 text-center">
                <div class="small opacity-75 mb-1 text-uppercase fw-bold">Total Pengeluaran (Beli Stok)</div>
                <h2 class="fw-800">Rp {{ number_format($details['expense'], 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        @php $profitColor = $details['profit'] >= 0 ? 'bg-success' : 'bg-warning'; @endphp
        <div class="card border-0 shadow-sm rounded-4 {{ $profitColor }} text-white">
            <div class="card-body p-4 text-center">
                <div class="small opacity-75 mb-1 text-uppercase fw-bold">Profit / Loss</div>
                <h2 class="fw-800">Rp {{ number_format($details['profit'], 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 mt-4">
    <div class="card-body p-4 text-center py-5">
        <img src="https://illustrations.popsy.co/blue/data-analysis.svg" style="width: 200px;" class="mb-4">
        <h5 class="fw-bold">Analisis Keuangan Bulan Ini</h5>
        <p class="text-muted mx-auto" style="max-width: 500px;">
            @if($details['profit'] > 0)
                Bengkel Anda menghasilkan keuntungan sebesar <strong>Rp {{ number_format($details['profit'], 0, ',', '.') }}</strong> pada periode ini. Pastikan untuk terus memantau efisiensi penggunaan sparepart.
            @else
                Pengeluaran Anda melebihi pendapatan pada periode ini. Hal ini mungkin terjadi karena pembelian stok barang dalam jumlah besar.
            @endif
        </p>
        <a href="{{ route('reports.export', ['type' => 'financial', 'month' => $month, 'year' => $year]) }}" class="btn btn-primary rounded-pill px-4 mt-2" target="_blank">
            <i class="bi bi-file-earmark-pdf me-2"></i>Lihat PDF / Cetak Laporan Keuangan
        </a>
    </div>
</div>
@endsection

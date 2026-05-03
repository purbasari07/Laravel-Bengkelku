@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3><i class="bi bi-box-seam me-2"></i>Laporan Pembelian Barang</h3>
            <p>Riwayat pengadaan sparepart dan stok masuk</p>
        </div>
        <form action="{{ route('reports.purchases') }}" method="GET" class="d-flex gap-2">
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

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">Daftar Pengadaan Barang</h5>
        <a href="{{ route('reports.export', ['type' => 'purchases', 'month' => $month, 'year' => $year]) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3" target="_blank">
            <i class="bi bi-file-earmark-pdf me-1"></i>Ekspor PDF
        </a>
    </div>
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th>Tanggal Beli</th>
                        <th>Sparepart</th>
                        <th>Qty</th>
                        <th>Harga Beli</th>
                        <th>Total Pengeluaran</th>
                        <th>Supplier</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchases as $p)
                    <tr>
                        <td>{{ date('d/m/Y', strtotime($p->purchase_date)) }}</td>
                        <td>
                            <div class="fw-bold">{{ $p->sparepart->name }}</div>
                            <small class="text-muted">{{ $p->sparepart->brand }}</small>
                        </td>
                        <td><span class="badge bg-light-dark text-dark">{{ $p->quantity }} Unit</span></td>
                        <td>Rp {{ number_format($p->purchase_price, 0, ',', '.') }}</td>
                        <td class="fw-bold text-danger">Rp {{ number_format($p->purchase_price * $p->quantity, 0, ',', '.') }}</td>
                        <td>{{ $p->supplier ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Tidak ada riwayat pembelian pada periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

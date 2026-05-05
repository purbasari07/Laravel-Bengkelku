@extends('layouts.app')

@section('content')

<style>
:root {
    --primary: #435ebe;
    --primary-light: #6ea8fe;
    --primary-dark: #2d4aa8;
    --bg: #f0f4ff;
    --card-bg: #ffffff;
    --text: #1e293b;
    --text-muted: #64748b;
    --border: #e2e8f0;
}

body.dark-mode {
    --bg: #0f172a;
    --card-bg: #1e293b;
    --text: #e2e8f0;
    --text-muted: #94a3b8;
    --border: #334155;
}

/* PAGE HEADER */
.page-heading {
    background: linear-gradient(135deg, var(--primary-dark), var(--primary), var(--primary-light));
    padding: 24px 28px;
    border-radius: 16px;
    color: white;
    margin-bottom: 24px;
}

.page-heading h3 {
    font-weight: 800;
    font-size: 20px;
    margin-bottom: 4px;
}

.page-heading p {
    opacity: .8;
    font-size: 13px;
    margin: 0;
}

/* CARD */
.card-box {
    background: var(--card-bg);
    border-radius: 16px;
    border: 1px solid var(--border);
    overflow: hidden;
}

.card-head {
    padding: 16px 22px;
    border-bottom: 1px solid var(--border);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-head h5 {
    margin: 0;
    font-weight: 700;
}

/* TABLE */
.mod-table {
    width: 100%;
    border-collapse: collapse;
}

.mod-table th {
    font-size: 11px;
    text-transform: uppercase;
    color: var(--text-muted);
    background: var(--bg);
    padding: 12px;
}

.mod-table td {
    padding: 14px 12px;
    border-bottom: 1px solid var(--border);
    font-size: 13px;
}

.mod-table tr:hover {
    background: rgba(67,94,190,0.05);
}

/* ICON */
.icon-box {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: linear-gradient(135deg, var(--primary), var(--primary-light));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    margin-right: 10px;
}

/* BUTTON */
.btn-add {
    background: linear-gradient(135deg, var(--primary), var(--primary-light));
    color: white;
    padding: 8px 16px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
}

/* PRICE */
.price {
    color: var(--primary);
    font-weight: 700;
}

/* EMPTY */
.empty {
    text-align: center;
    padding: 40px;
    color: var(--text-muted);
}
</style>

<!-- HEADER -->
<div class="page-heading d-flex justify-content-between align-items-center">
    <div>
        <h3><i class="bi bi-gear me-2"></i>Sparepart</h3>
        <p>Kelola stok dan harga suku cadang</p>
    </div>

    @if(auth()->user()->role === 'admin')
    <a href="{{ route('sparepart.create') }}" class="btn-add">
        <i class="bi bi-plus-lg"></i> Tambah Sparepart
    </a>
    @endif
</div>

<!-- CARD -->
<div class="card-box">

    <div class="card-head">
        <h5>Daftar Sparepart</h5>
        <span style="font-size:12px;color:var(--primary);font-weight:700;">
            {{ count($data) }} Data
        </span>
    </div>

    <div style="overflow-x:auto;">
    <table class="mod-table">

        <thead>
            <tr>
                <th>No</th>
                <th>Nama Sparepart</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        @forelse($data as $i => $d)
            <tr>

                <td>{{ $i+1 }}</td>

                <td>
                    <div style="display:flex;align-items:center;">
                        <div class="icon-box">
                            <i class="bi bi-tools"></i>
                        </div>
                        <div>
                            <strong>{{ $d->name }}</strong>
                            <div style="font-size: 11px; color: var(--text-muted);">{{ $d->brand ?? 'Tanpa Merk' }}</div>
                        </div>
                    </div>
                </td>

                <td>
                    @php
                        $color = $d->stock == 0 ? 'red' : ($d->stock <= 5 ? 'orange' : 'green');
                    @endphp
                    <span style="color:{{ $color }};font-weight:700;">
                        {{ $d->stock }}
                    </span>
                </td>

                <td>
                    <span class="price">
                        Rp {{ number_format($d->price,0,',','.') }}
                    </span>
                </td>

                <td>
                    <div style="display:flex;gap:8px;align-items:center;">
                        @if(auth()->user()->role === 'admin')
                        <!-- Add Stock Button -->
                        <button type="button" class="btn btn-sm btn-light-success text-success rounded-pill px-3" 
                                data-bs-toggle="modal" data-bs-target="#addStock{{ $d->id }}" style="font-size:11px;font-weight:700;">
                            <i class="bi bi-plus-circle-fill"></i> Stok
                        </button>

                        <a href="{{ route('sparepart.edit',$d->id) }}"
                           style="width:32px;height:32px;border-radius:8px;background:rgba(253,126,20,.12);color:#fd7e14;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;">
                            <i class="bi bi-pencil-fill"></i>
                        </a>

                        <form action="{{ route('sparepart.destroy',$d->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button style="width:32px;height:32px;border-radius:8px;background:rgba(220,53,69,.12);color:red;border:none;cursor:pointer;" onclick="return confirm('Hapus?')">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </form>

                        <!-- Modal Add Stock -->
                        <div class="modal fade" id="addStock{{ $d->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow rounded-4">
                                    <div class="modal-header border-0 pb-0">
                                        <h5 class="modal-title fw-800">Tambah Stok: {{ $d->name }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('sparepart.addStock', $d->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">Jumlah Stok Masuk</label>
                                                <input type="number" name="quantity" class="form-control border-0 bg-light rounded-3" required min="1" placeholder="0">
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label small fw-bold">Harga Beli Per Unit (Rp)</label>
                                                    <input type="number" name="purchase_price" class="form-control border-0 bg-light rounded-3" required placeholder="0">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label small fw-bold">Tanggal Beli</label>
                                                    <input type="date" name="purchase_date" class="form-control border-0 bg-light rounded-3" required value="{{ date('Y-m-d') }}">
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">Supplier (Opsional)</label>
                                                <input type="text" name="supplier" class="form-control border-0 bg-light rounded-3" placeholder="Nama toko/pemasok">
                                            </div>
                                            <div class="mb-0">
                                                <label class="form-label small fw-bold">Catatan</label>
                                                <textarea name="notes" class="form-control border-0 bg-light rounded-3" rows="2" placeholder="Keterangan tambahan..."></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 pt-0">
                                            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Stok</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @else
                        <span style="font-size:12px;color:var(--text-muted);">—</span>
                        @endif
                    </div>
                </td>

            </tr>
        @empty
            <tr>
                <td colspan="5" class="empty">
                    Belum ada data sparepart
                </td>
            </tr>
        @endforelse
        </tbody>

    </table>
    </div>

</div>

@endsection
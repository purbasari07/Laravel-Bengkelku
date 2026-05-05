@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3 class="fw-800">Penjualan Sparepart Langsung</h3>
    <p class="text-muted">Proses transaksi sparepart tanpa melalui antrean service.</p>
</div>

<div class="page-content">
    <form action="{{ route('transaksi.direct-sparepart.store') }}" method="POST" id="sparepartForm">
        @csrf
        <div class="row">
            <!-- DATA PELANGGAN -->
            <div class="col-md-5">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-transparent border-0 pt-4 px-4">
                        <h5 class="fw-700 mb-0"><i class="bi bi-person-plus me-2 text-primary"></i>Data Pelanggan</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="form-group mb-3">
                            <label class="form-label small fw-600">Nama Pelanggan</label>
                            <input type="text" name="customer_name" class="form-control" required placeholder="Nama Lengkap">
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label small fw-600">Nomor HP / WhatsApp</label>
                            <input type="text" name="no_hp" class="form-control" required placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="alert alert-light-primary border-0 rounded-4 small">
                            <i class="bi bi-info-circle me-2"></i>
                            Sistem akan otomatis membuat akun customer jika nomor HP belum terdaftar.
                        </div>
                    </div>
                </div>
            </div>

            <!-- PILIH SPAREPART -->
            <div class="col-md-7">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                        <h5 class="fw-700 mb-0"><i class="bi bi-box-seam me-2 text-primary"></i>Daftar Belanja</h5>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill" onclick="addRow()">
                            <i class="bi bi-plus-lg"></i> Tambah Baris
                        </button>
                    </div>
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table align-middle" id="sparepartTable">
                                <thead class="small text-muted text-uppercase">
                                    <tr>
                                        <th style="width: 50%">Sparepart</th>
                                        <th style="width: 20%">Stok</th>
                                        <th style="width: 20%">Qty</th>
                                        <th style="width: 10%"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <select name="sparepart_id[]" class="form-select select-sp" required onchange="updateStock(this)">
                                                <option value="">-- Pilih --</option>
                                                @foreach($spareparts as $sp)
                                                <option value="{{ $sp->id }}" data-stock="{{ $sp->stock }}" data-price="{{ $sp->price }}">
                                                    {{ $sp->name }} (Rp {{ number_format($sp->price, 0, ',', '.') }})
                                                </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control-plaintext stock-display" readonly value="0">
                                        </td>
                                        <td>
                                            <input type="number" name="qty[]" class="form-control" min="1" value="1" required>
                                        </td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <hr class="my-4">

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow">
                                <i class="bi bi-cart-check me-2"></i>Proses Penjualan & Cetak Struk
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function addRow() {
        const table = document.getElementById('sparepartTable').getElementsByTagName('tbody')[0];
        const newRow = table.rows[0].cloneNode(true);
        newRow.querySelectorAll('input').forEach(input => input.value = input.name === 'qty[]' ? 1 : 0);
        newRow.querySelector('select').selectedIndex = 0;
        
        // Add delete button
        const deleteBtn = document.createElement('button');
        deleteBtn.type = 'button';
        deleteBtn.className = 'btn btn-sm btn-light-danger rounded-pill';
        deleteBtn.innerHTML = '<i class="bi bi-trash"></i>';
        deleteBtn.onclick = function() { this.closest('tr').remove(); };
        newRow.cells[3].appendChild(deleteBtn);
        
        table.appendChild(newRow);
    }

    function updateStock(select) {
        const row = select.closest('tr');
        const option = select.options[select.selectedIndex];
        const stock = option.getAttribute('data-stock') || 0;
        row.querySelector('.stock-display').value = stock;
        row.querySelector('input[name="qty[]"]').max = stock;
    }
</script>
@endsection

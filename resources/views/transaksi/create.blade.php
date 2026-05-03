@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3 class="fw-800">Buat Transaksi</h3>
    <p class="text-muted">Proses pembayaran untuk service atau pembelian sparepart.</p>
</div>

<div class="page-content">
    <form action="{{ route('transaksi.store') }}" method="POST" id="transactionForm">
        @csrf
        <div class="row">
            <!-- INFO BOOKING & SERVICE -->
            <div class="col-md-5">
                <div class="card shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-header bg-transparent border-0 pt-4 px-4">
                        <h5 class="fw-700 mb-0"><i class="bi bi-calendar-check me-2 text-primary"></i>Pilih Booking</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="form-group mb-4">
                            <label class="form-label small fw-600">Pilih Data Antrean (Selesai)</label>
                            <select name="booking_id" id="booking_id" class="form-select select2" onchange="loadBookingData(this)">
                                <option value="">-- Manual (Tanpa Booking) --</option>
                                @foreach($bookings as $b)
                                <option value="{{ $b->id }}" 
                                    data-services='@json($b->services)' 
                                    {{ request('booking_id') == $b->id ? 'selected' : '' }}>
                                    #{{ $b->id }} - {{ $b->user->name }} ({{ $b->vehicle->license_plate ?? 'N/A' }})
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div id="service-section">
                            <h6 class="fw-700 small text-uppercase mb-3 border-bottom pb-2">Biaya Jasa Service</h6>
                            <div id="service-list" class="mb-3">
                                <!-- Dynamic Service Items -->
                            </div>
                            <div class="form-group">
                                <label class="small fw-600">Total Biaya Jasa (Rp)</label>
                                <input type="number" name="total_service" id="total_service" class="form-control fw-bold text-primary" value="0" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SPAREPART & TOTAL -->
            <div class="col-md-7">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                        <h5 class="fw-700 mb-0"><i class="bi bi-gear-fill me-2 text-primary"></i>Sparepart yang Digunakan</h5>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill" onclick="addSparepartRow()">
                            <i class="bi bi-plus-lg"></i> Tambah Item
                        </button>
                    </div>
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table align-middle" id="sparepartTable">
                                <thead class="small text-muted text-uppercase">
                                    <tr>
                                        <th style="width: 45%">Item</th>
                                        <th style="width: 15%">Qty</th>
                                        <th style="width: 30%">Subtotal</th>
                                        <th style="width: 10%"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Dynamic Sparepart Rows -->
                                </tbody>
                            </table>
                        </div>

                        <hr class="my-4">

                        <div class="bg-light p-4 rounded-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted small">Total Jasa</span>
                                <span class="fw-600" id="display-service">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted small">Total Sparepart</span>
                                <span class="fw-600" id="display-sparepart">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between border-top pt-3 mt-2">
                                <h5 class="fw-800 mb-0">Grand Total</h5>
                                <h5 class="fw-800 mb-0 text-primary" id="display-grand-total">Rp 0</h5>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow">
                                <i class="bi bi-check-circle-fill me-2"></i>Simpan & Cetak Invoice
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initial load if booking_id is provided in URL
        const bookingSelect = document.getElementById('booking_id');
        if (bookingSelect.value) {
            loadBookingData(bookingSelect);
        }
    });

    function loadBookingData(select) {
        const option = select.options[select.selectedIndex];
        const services = JSON.parse(option.getAttribute('data-services') || '[]');
        const list = document.getElementById('service-list');
        let total = 0;

        list.innerHTML = '';
        services.forEach(s => {
            total += parseFloat(s.pivot.price);
            list.innerHTML += `
                <div class="d-flex justify-content-between small mb-1">
                    <span>${s.name}</span>
                    <span class="fw-600">Rp ${new Intl.NumberFormat('id-ID').format(s.pivot.price)}</span>
                </div>
            `;
        });

        if (services.length === 0) {
            list.innerHTML = '<p class="text-muted small fst-italic">Tidak ada layanan terdaftar. Silakan input manual total jasa.</p>';
            document.getElementById('total_service').readOnly = false;
        } else {
            document.getElementById('total_service').readOnly = true;
        }

        document.getElementById('total_service').value = total;
        updateTotals();
    }

    function addSparepartRow() {
        const table = document.getElementById('sparepartTable').getElementsByTagName('tbody')[0];
        const row = table.insertRow();
        row.innerHTML = `
            <td>
                <select name="sparepart_id[]" class="form-select form-select-sm" required onchange="updateRow(this)">
                    <option value="">-- Pilih --</option>
                    @foreach($spareparts as $s)
                    <option value="{{ $s->id }}" data-price="{{ $s->price }}">{{ $s->name }} (Rp {{ number_format($s->price, 0, ',', '.') }})</option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="number" name="qty[]" class="form-control form-control-sm" value="1" min="1" required onchange="updateRow(this)">
            </td>
            <td>
                <input type="number" name="subtotal[]" class="form-control form-control-sm bg-light" readonly value="0">
            </td>
            <td>
                <button type="button" class="btn btn-sm text-danger" onclick="this.closest('tr').remove(); updateTotals();">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;
    }

    function updateRow(el) {
        const row = el.closest('tr');
        const select = row.querySelector('select');
        const price = select.options[select.selectedIndex].getAttribute('data-price') || 0;
        const qty = row.querySelector('input[name="qty[]"]').value || 0;
        const subtotal = price * qty;
        row.querySelector('input[name="subtotal[]"]').value = subtotal;
        updateTotals();
    }

    function updateTotals() {
        const totalService = parseFloat(document.getElementById('total_service').value) || 0;
        let totalSparepart = 0;
        document.querySelectorAll('input[name="subtotal[]"]').forEach(input => {
            totalSparepart += parseFloat(input.value) || 0;
        });

        const grandTotal = totalService + totalSparepart;

        document.getElementById('display-service').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(totalService);
        document.getElementById('display-sparepart').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(totalSparepart);
        document.getElementById('display-grand-total').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(grandTotal);
    }
</script>
@endsection
@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h4 class="fw-bold mb-0">Tambah Sparepart Baru</h4>
                <p class="text-muted small">Daftarkan item sparepart baru dan catat pembelian awalnya.</p>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('sparepart.store') }}" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <label class="form-label small fw-600">Nama Sparepart</label>
                        <input type="text" name="name" class="form-control rounded-3" required placeholder="Contoh: Oli Shell Helix HX7 10W-40">
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label small fw-600">Merk / Brand</label>
                        <input type="text" name="brand" class="form-control rounded-3" placeholder="Contoh: Shell">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-600">Stok Awal</label>
                            <input type="number" name="stock" class="form-control rounded-3" required placeholder="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-600">Harga Jual Satuan (Rp)</label>
                            <input type="number" name="price" class="form-control rounded-3" required placeholder="0">
                        </div>
                    </div>

                    <div class="bg-light p-3 rounded-4 mb-4 mt-2">
                        <h6 class="fw-bold small text-uppercase text-primary mb-3">Informasi Pembelian Awal</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-600">Harga Beli Per Unit (Rp)</label>
                                <input type="number" name="purchase_price" class="form-control rounded-3 border-0 shadow-sm" required placeholder="0">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-600">Tanggal Beli</label>
                                <input type="date" name="purchase_date" class="form-control rounded-3 border-0 shadow-sm" required value="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow-sm">
                            <i class="bi bi-save me-2"></i>Simpan Data & Stok
                        </button>
                        <a href="{{ route('sparepart.index') }}" class="btn btn-light btn-lg rounded-pill">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


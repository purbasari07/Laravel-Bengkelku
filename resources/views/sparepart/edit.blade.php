@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h4 class="fw-bold mb-0">Edit Sparepart</h4>
                <p class="text-muted small">Update informasi dasar dan harga jual sparepart.</p>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('sparepart.update', $sparepart->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group mb-3">
                        <label class="form-label small fw-600">Nama Sparepart</label>
                        <input type="text" name="name" class="form-control rounded-3" value="{{ $sparepart->name }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label small fw-600">Merk / Brand</label>
                        <input type="text" name="brand" class="form-control rounded-3" value="{{ $sparepart->brand }}">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-600">Stok (Saat Ini)</label>
                            <input type="number" name="stock" class="form-control rounded-3 bg-light" value="{{ $sparepart->stock }}" required readonly>
                            <small class="text-muted" style="font-size: 10px;">Gunakan tombol "Tambah Stok" di halaman utama untuk menambah stok.</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-600">Harga Jual Satuan (Rp)</label>
                            <input type="number" name="price" class="form-control rounded-3" value="{{ $sparepart->price }}" required>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow-sm">
                            <i class="bi bi-save me-2"></i>Update Data
                        </button>
                        <a href="{{ route('sparepart.index') }}" class="btn btn-light btn-lg rounded-pill">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


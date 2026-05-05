@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3 class="fw-800">Booking Offline (Walk-in)</h3>
    <p class="text-muted">Input data pelanggan, kendaraan, dan layanan secara langsung.</p>
</div>

<div class="page-content">
    <form action="{{ route('booking.offline.store') }}" method="POST">
        @csrf
        <div class="row">
            <!-- DATA PELANGGAN -->
            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-4 mb-4">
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
                        <div class="form-group">
                            <label class="form-label small fw-600">Alamat (Opsional)</label>
                            <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-transparent border-0 pt-4 px-4">
                        <h5 class="fw-700 mb-0"><i class="bi bi-car-front me-2 text-primary"></i>Data Kendaraan</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="form-group mb-3">
                            <label class="form-label small fw-600">Nomor Polisi</label>
                            <input type="text" name="license_plate" class="form-control text-uppercase" required placeholder="B 1234 ABC">
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label small fw-600">Merk / Brand</label>
                                    <input type="text" name="vehicle_brand" class="form-control" required placeholder="Contoh: Toyota">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label small fw-600">Model / Type</label>
                                    <input type="text" name="vehicle_model" class="form-control" placeholder="Contoh: Avanza">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label small fw-600">Tahun</label>
                            <input type="number" name="vehicle_year" class="form-control" value="{{ date('Y') }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- LAYANAN & PENUGASAN -->
            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-header bg-transparent border-0 pt-4 px-4">
                        <h5 class="fw-700 mb-0"><i class="bi bi-wrench-adjustable me-2 text-primary"></i>Layanan & Mekanik</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="form-group mb-4">
                            <label class="form-label small fw-600">Pilih Layanan (Bisa pilih banyak)</label>
                            <div class="row g-2">
                                @foreach($services as $svc)
                                <div class="col-6">
                                    <div class="border rounded-3 p-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="services[]" value="{{ $svc->id }}" id="svc{{ $svc->id }}">
                                            <label class="form-check-label small" for="svc{{ $svc->id }}">
                                                {{ $svc->name }}<br>
                                                <span class="text-primary fw-bold">Rp {{ number_format($svc->price, 0, ',', '.') }}</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label small fw-600">Pilih Mekanik</label>
                            <select name="mechanic_id" class="form-select" required>
                                <option value="">-- Pilih Mekanik --</option>
                                @foreach($mechanics as $m)
                                <option value="{{ $m->id }}" {{ (isset($currentMechanicId) && $currentMechanicId == $m->id) ? 'selected' : '' }}>{{ $m->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label small fw-600">Keluhan / Catatan</label>
                            <textarea name="complaint" class="form-control" rows="4" placeholder="Ceritakan keluhan atau catatan tambahan..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow">
                        <i class="bi bi-check-circle me-2"></i>Buat Booking & Mulai Pengerjaan
                    </button>
                    <a href="{{ route('booking.index') }}" class="btn btn-light btn-lg rounded-pill">Batal</a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

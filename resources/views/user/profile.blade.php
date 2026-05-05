@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3 class="fw-800">Pengaturan Profil</h3>
    <p class="text-muted">Kelola informasi akun Anda di sini.</p>
</div>

<div class="page-content">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 text-center p-4">
                <div class="card-body">
                    <div class="avatar avatar-xl mb-3">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=435ebe&color=fff&size=128" class="rounded-circle shadow-sm" alt="Avatar">
                    </div>
                    <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                    <span class="badge bg-light-primary text-primary rounded-pill px-3">{{ ucfirst($user->role) }}</span>
                    <hr class="my-4 opacity-50">
                    <p class="text-muted small">Member sejak {{ $user->created_at->format('d M Y') }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-transparent border-0 pt-4 px-4">
                    <h5 class="fw-700 mb-0">Informasi Pribadi</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label small fw-600">Nama Lengkap</label>
                                    <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label small fw-600">Email</label>
                                    <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 opacity-50">
                        <h6 class="fw-700 mb-3 text-muted small text-uppercase">Ganti Password (Kosongkan jika tidak ingin mengganti)</h6>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label small fw-600">Password Baru</label>
                                    <input type="password" name="password" class="form-control" placeholder="Min. 8 karakter">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label small fw-600">Konfirmasi Password Baru</label>
                                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 text-end">
                            <button type="submit" class="btn btn-primary rounded-pill px-4">
                                <i class="bi bi-save me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

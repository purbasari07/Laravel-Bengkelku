@extends('layouts.guest')

@section('content')
<div class="auth-card">
    <div class="auth-header">
        <div class="brand mb-2">
            <div class="brand-logo">🔧</div>
            <span class="brand-name">Bengkel<em>Ku</em></span>
        </div>
        <p class="mb-0 text-white">Verifikasi Email Anda</p>
    </div>
    <div class="auth-body text-center">
        <p class="mb-4 text-muted">
            Silakan klik link verifikasi yang telah kami kirimkan ke email Anda.
        </p>

        @if (session('status') == 'verification-link-sent')
            <div class="alert alert-success mb-4">
                Link verifikasi baru telah dikirim!
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-primary">Kirim Ulang</button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-light">Logout</button>
            </form>
        </div>
    </div>
</div>
@endsection

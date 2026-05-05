@extends('layouts.app')

@section('content')
<div class="page-heading d-flex justify-content-between align-items-center">
    <div>
        <h3><i class="bi bi-images me-2"></i>Carousel Management</h3>
        <p>Kelola gambar dan teks untuk slider halaman utama</p>
    </div>
    <a href="{{ route('carousel.create') }}" class="btn btn-primary rounded-pill px-4">
        <i class="bi bi-plus-lg me-2"></i>Tambah Carousel
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="100">Image</th>
                        <th>Title & Description</th>
                        <th>Status</th>
                        <th>Order</th>
                        <th width="150">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($carousels as $c)
                    <tr>
                        <td>
                            <img src="{{ asset('storage/' . $c->image) }}" class="rounded-3" width="80" height="50" style="object-fit: cover;">
                        </td>
                        <td>
                            <div class="fw-bold">{{ $c->title ?? '-' }}</div>
                            <small class="text-muted text-truncate d-inline-block" style="max-width: 300px;">{{ $c->description ?? '-' }}</small>
                        </td>
                        <td>
                            @if($c->is_active)
                                <span class="badge bg-light-success text-success px-3 rounded-pill">Active</span>
                            @else
                                <span class="badge bg-light-danger text-danger px-3 rounded-pill">Inactive</span>
                            @endif
                        </td>
                        <td>{{ $c->order }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('carousel.edit', $c->id) }}" class="btn btn-sm btn-light-warning text-warning rounded-pill px-3">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <form action="{{ route('carousel.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Hapus carousel ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light-danger text-danger rounded-pill px-3">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-image-fill fs-1 d-block mb-2 opacity-25"></i>
                            Belum ada data carousel.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

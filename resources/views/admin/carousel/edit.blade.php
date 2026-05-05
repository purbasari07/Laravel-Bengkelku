@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h4 class="fw-bold mb-0">Edit Carousel</h4>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('carousel.update', $carousel->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4 text-center">
                        <label class="form-label d-block small fw-bold text-muted text-uppercase mb-3">Current Image Preview</label>
                        <img src="{{ asset('storage/' . $carousel->image) }}" class="rounded-4 shadow-sm" style="max-width: 100%; height: 200px; object-fit: cover;">
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label small fw-600">Ganti Gambar (Opsional)</label>
                        <input type="file" name="image" class="form-control rounded-3">
                        <small class="text-muted">Format: JPG, PNG, WEBP. Max 2MB.</small>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label small fw-600">Judul (Title)</label>
                        <input type="text" name="title" class="form-control rounded-3" value="{{ old('title', $carousel->title) }}" placeholder="Contoh: Promo Ganti Oli">
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label small fw-600">Deskripsi</label>
                        <textarea name="description" class="form-control rounded-3" rows="3" placeholder="Deskripsi singkat promo atau informasi...">{{ old('description', $carousel->description) }}</textarea>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label small fw-600">Urutan (Order)</label>
                                <input type="number" name="order" class="form-control rounded-3" value="{{ old('order', $carousel->order) }}">
                            </div>
                        </div>
                        <div class="col-md-6 d-flex align-items-center">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="is_active" id="isActive" {{ $carousel->is_active ? 'checked' : '' }}>
                                <label class="form-check-label fw-600" for="isActive">Aktifkan di Landing Page</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow-sm">
                            <i class="bi bi-save me-2"></i>Simpan Perubahan
                        </button>
                        <a href="{{ route('carousel.index') }}" class="btn btn-light btn-lg rounded-pill">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

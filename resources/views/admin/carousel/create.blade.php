@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3>Tambah Carousel Baru</h3>
    <p>Unggah gambar dan masukkan detail slider</p>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('carousel.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold small">Pilih Gambar</label>
                        <input type="file" name="image" class="form-control border-0 bg-light rounded-3" required accept="image/*">
                        <small class="text-muted">Rekomendasi ukuran: 1920x1080 (HD). Max: 2MB.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Judul (Optional)</label>
                        <input type="text" name="title" class="form-control border-0 bg-light rounded-3" placeholder="Masukkan judul slide">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Deskripsi (Optional)</label>
                        <textarea name="description" class="form-control border-0 bg-light rounded-3" rows="3" placeholder="Masukkan deskripsi singkat"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Urutan</label>
                            <input type="number" name="order" class="form-control border-0 bg-light rounded-3" value="0">
                        </div>
                        <div class="col-md-6 mb-3 d-flex align-items-center pt-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="isActive" checked>
                                <label class="form-check-label fw-bold small ms-2" for="isActive">Aktifkan Slide</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary rounded-pill px-5">Simpan Carousel</button>
                        <a href="{{ route('carousel.index') }}" class="btn btn-light rounded-pill px-4">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

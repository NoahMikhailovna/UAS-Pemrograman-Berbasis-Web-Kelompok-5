{{--
    View: admin/gallery/edit
    Fungsi: Form edit metadata foto galeri (admin).
--}}
@extends('admin.layouts.app')

@section('title', 'Edit Foto Galeri')
@section('page_title', 'Edit Foto Galeri')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-edit"></i> Edit Foto: {{ $photo->title }}
            </div>
            <div class="card-body">
                <form action="{{ route('admin.gallery.update', $photo) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label">Judul Foto <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $photo->title) }}" required>
                        @error('title')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <h5>Informasi Foto</h5>
                        <div class="mb-2">
                            <p class="mb-1"><strong>Total Penyuka:</strong> {{ $photo->likes }}</p>
                            @if($photo->user)
                                <p class="mb-1"><strong>Diunggah oleh:</strong> {{ $photo->user->name }}</p>
                            @endif
                            <p class="mb-0"><strong>Tanggal Unggah:</strong> {{ $photo->created_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Preview Saat Ini</label>
                        <div class="mb-3">
                            @if($photo->image_url)
                                <img src="{{ $photo->image_url }}" alt="{{ $photo->title }}" class="img-fluid rounded" style="max-height:200px;">
                            @else
                                <div class="text-muted">Tidak ada gambar</div>
                            @endif
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Unggah Gambar Baru (opsional)</label>
                        <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                        <small class="form-text text-muted">Format: JPG, PNG, GIF (Maks 5MB) - Kosongkan jika tidak ingin mengubah gambar</small>
                        @error('image')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description', $photo->description) }}</textarea>
                        @error('description')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Perbarui
                        </button>
                        <a href="{{ route('admin.gallery.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

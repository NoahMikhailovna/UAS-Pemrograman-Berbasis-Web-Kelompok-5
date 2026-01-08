{{--
    View: admin/destinations/edit
    Fungsi: Form untuk mengedit destinasi yang sudah ada (admin).
--}}
@extends('admin.layouts.app')

@section('title', 'Edit Destinasi')
@section('page_title', 'Edit Destinasi')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-edit"></i> Edit Destinasi: {{ $destination->name }}
            </div>
            <div class="card-body">
                <form action="{{ route('admin.destinations.update', $destination) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Destinasi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $destination->name) }}" required>
                        @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="category" class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                            <option value="alam" @if(old('category', $destination->category) == 'alam') selected @endif>Alam</option>
                            <option value="buatan" @if(old('category', $destination->category) == 'buatan') selected @endif>Buatan</option>
                        </select>
                        @error('category')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="rating" class="form-label">Rating (0-5) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('rating') is-invalid @enderror" id="rating" name="rating" step="0.1" min="0" max="5" value="{{ old('rating', $destination->rating) }}" required>
                        @error('rating')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label">Lokasi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location', $destination->location) }}" required>
                        @error('location')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="latitude" class="form-label">Latitude <span class="text-danger">*</span></label>
                            <input type="number" step="0.000001" class="form-control @error('latitude') is-invalid @enderror" id="latitude" name="latitude" value="{{ old('latitude', $destination->latitude) }}" placeholder="-6.200000" required>
                            @error('latitude')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="longitude" class="form-label">Longitude <span class="text-danger">*</span></label>
                            <input type="number" step="0.000001" class="form-control @error('longitude') is-invalid @enderror" id="longitude" name="longitude" value="{{ old('longitude', $destination->longitude) }}" placeholder="106.816666" required>
                            @error('longitude')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5" required>{{ old('description', $destination->description) }}</textarea>
                        @error('description')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Preview Gambar Saat Ini</label>
                        <div class="mb-3">
                            @if($destination->image_url)
                                <img src="{{ $destination->image_url }}" alt="{{ $destination->name }}" class="img-fluid rounded" style="max-height:200px;">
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

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Perbarui
                        </button>
                        <a href="{{ route('admin.destinations.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

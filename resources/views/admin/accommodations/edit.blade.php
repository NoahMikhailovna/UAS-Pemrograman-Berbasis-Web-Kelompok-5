{{--
    View: admin/accommodations/edit
    Fungsi: Form untuk mengedit data akomodasi (admin).
--}}
@extends('admin.layouts.app')

@section('title', 'Edit Akomodasi')
@section('page_title', 'Edit Akomodasi')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-edit"></i> Edit Akomodasi: {{ $accommodation->name }}
            </div>
            <div class="card-body">
                <form action="{{ route('admin.accommodations.update', $accommodation) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Akomodasi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $accommodation->name) }}" required>
                        @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="hotel_type" class="form-label">Tipe Hotel <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('hotel_type') is-invalid @enderror" id="hotel_type" name="hotel_type" value="{{ old('hotel_type', $accommodation->hotel_type) }}" required>
                        @error('hotel_type')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label">Lokasi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location', $accommodation->location) }}" required>
                        @error('location')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="latitude" class="form-label">Latitude <span class="text-danger">*</span></label>
                            <input type="number" step="0.000001" class="form-control @error('latitude') is-invalid @enderror" id="latitude" name="latitude" value="{{ old('latitude', $accommodation->latitude) }}" required>
                            @error('latitude')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="longitude" class="form-label">Longitude <span class="text-danger">*</span></label>
                            <input type="number" step="0.000001" class="form-control @error('longitude') is-invalid @enderror" id="longitude" name="longitude" value="{{ old('longitude', $accommodation->longitude) }}" required>
                            @error('longitude')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="star_rating" class="form-label">Rating Bintang (1-5) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('star_rating') is-invalid @enderror" id="star_rating" name="star_rating" min="1" max="5" value="{{ old('star_rating', $accommodation->star_rating) }}" required>
                        @error('star_rating')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="price_per_night" class="form-label">Harga per Malam (Rp) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('price_per_night') is-invalid @enderror" id="price_per_night" name="price_per_night" value="{{ old('price_per_night', $accommodation->price_per_night) }}" required>
                        @error('price_per_night')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="total_rooms" class="form-label">Total Kamar <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('total_rooms') is-invalid @enderror" id="total_rooms" name="total_rooms" value="{{ old('total_rooms', $accommodation->total_rooms) }}" required>
                            @error('total_rooms')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="available_rooms" class="form-label">Kamar Tersedia <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('available_rooms') is-invalid @enderror" id="available_rooms" name="available_rooms" value="{{ old('available_rooms', $accommodation->available_rooms) }}" required>
                            @error('available_rooms')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Nomor Telepon</label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $accommodation->phone) }}">
                        @error('phone')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $accommodation->email) }}">
                        @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="website" class="form-label">Website</label>
                        <input type="url" class="form-control @error('website') is-invalid @enderror" id="website" name="website" value="{{ old('website', $accommodation->website) }}">
                        @error('website')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="amenities_text" class="form-label">Fasilitas (pisahkan dengan koma)</label>
                        <textarea class="form-control @error('amenities_text') is-invalid @enderror" id="amenities_text" name="amenities_text" rows="3">{{ old('amenities_text', is_array($accommodation->amenities) ? implode(', ', $accommodation->amenities) : $accommodation->amenities) }}</textarea>
                        <small class="text-muted">Contoh: WiFi, Kolam Renang, Gym, Restoran</small>
                        @error('amenities_text')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5" required>{{ old('description', $accommodation->description) }}</textarea>
                        @error('description')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Preview Gambar Saat Ini</label>
                        <div class="mb-3">
                            @if($accommodation->image_url)
                                <img src="{{ $accommodation->image_url }}" alt="{{ $accommodation->name }}" class="img-fluid rounded" style="max-height:200px;">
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
                        <a href="{{ route('admin.accommodations.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

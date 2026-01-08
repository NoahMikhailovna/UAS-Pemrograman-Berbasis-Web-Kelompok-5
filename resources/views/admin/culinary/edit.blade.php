{{--
    View: admin/culinary/edit
    Fungsi: Form edit tempat kuliner (admin).
--}}
@extends('admin.layouts.app')

@section('title', 'Edit Kuliner')
@section('page_title', 'Edit Tempat Kuliner')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-edit"></i> Edit Tempat Kuliner: {{ $culinary->name }}
            </div>
            <div class="card-body">
                <form action="{{ route('admin.culinary.update', $culinary) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Tempat Kuliner <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $culinary->name) }}" required>
                        @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="destination_id" class="form-label">Destinasi <span class="text-danger">*</span></label>
                        <select class="form-select @error('destination_id') is-invalid @enderror" id="destination_id" name="destination_id" required>
                            @foreach(\App\Models\Destination::all() as $destination)
                                <option value="{{ $destination->id }}" @if(old('destination_id', $culinary->destination_id) == $destination->id) selected @endif>{{ $destination->name }}</option>
                            @endforeach
                        </select>
                        @error('destination_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="rating" class="form-label">Rating (0-5) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('rating') is-invalid @enderror" id="rating" name="rating" step="0.1" min="0" max="5" value="{{ old('rating', $culinary->rating) }}" required>
                        @error('rating')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="average_price" class="form-label">Harga Rata-rata (Rp) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('average_price') is-invalid @enderror" id="average_price" name="average_price" value="{{ old('average_price', $culinary->average_price) }}" step="1" min="0" required>
                        @error('average_price')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label">Lokasi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location', $culinary->location) }}" placeholder="Contoh: Jalan Malioboro No.1" required>
                        @error('location')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="latitude" class="form-label">Latitude <span class="text-danger">*</span></label>
                            <input type="number" step="0.000001" class="form-control @error('latitude') is-invalid @enderror" id="latitude" name="latitude" value="{{ old('latitude', $culinary->latitude) }}" placeholder="-6.200000" required>
                            @error('latitude')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="longitude" class="form-label">Longitude <span class="text-danger">*</span></label>
                            <input type="number" step="0.000001" class="form-control @error('longitude') is-invalid @enderror" id="longitude" name="longitude" value="{{ old('longitude', $culinary->longitude) }}" placeholder="106.816666" required>
                            @error('longitude')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="operating_hours" class="form-label">Jam Operasional</label>
                        <input type="text" class="form-control @error('operating_hours') is-invalid @enderror" id="operating_hours" name="operating_hours" value="{{ old('operating_hours', $culinary->operating_hours) }}" placeholder="Contoh: 09:00 - 21:00">
                        @error('operating_hours')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Nomor Telepon</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $culinary->phone) }}" placeholder="Contoh: 0274-123456">
                            @error('phone')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $culinary->email) }}" placeholder="Contoh: kuliner@example.com">
                            @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="specialty_menu_text" class="form-label">Menu Spesial (pisahkan dengan koma)</label>
                        <textarea class="form-control @error('specialty_menu_text') is-invalid @enderror" id="specialty_menu_text" name="specialty_menu_text" rows="3">{{ old('specialty_menu_text', is_array($culinary->specialty_menu) ? implode(', ', $culinary->specialty_menu) : $culinary->specialty_menu) }}</textarea>
                        <small class="text-muted">Contoh: Rendang Daging, Gulai Tambusu, Sambal Ijo</small>
                        @error('specialty_menu_text')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5" required>{{ old('description', $culinary->description) }}</textarea>
                        @error('description')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Preview Gambar Saat Ini</label>
                        <div class="mb-3">
                            @if($culinary->image_url)
                                <img src="{{ $culinary->image_url }}" alt="{{ $culinary->name }}" class="img-fluid rounded" style="max-height:200px;">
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
                        <a href="{{ route('admin.culinary.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

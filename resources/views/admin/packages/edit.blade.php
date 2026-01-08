{{--
    View: admin/packages/edit
    Fungsi: Form edit paket wisata (admin).
--}}
@extends('admin.layouts.app')

@section('title', 'Edit Paket Wisata')
@section('page_title', 'Edit Paket Wisata')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-edit"></i> Edit Paket Wisata: {{ $package->name }}
            </div>
            <div class="card-body">
                <form action="{{ route('admin.packages.update', $package) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Paket <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $package->name) }}" required>
                        @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="destination_id" class="form-label">Destinasi <span class="text-danger">*</span></label>
                        <select class="form-select @error('destination_id') is-invalid @enderror" id="destination_id" name="destination_id" required>
                            @foreach(\App\Models\Destination::all() as $destination)
                                <option value="{{ $destination->id }}" @if(old('destination_id', $package->destination_id) == $destination->id) selected @endif>{{ $destination->name }}</option>
                            @endforeach
                        </select>
                        @error('destination_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="duration_days" class="form-label">Durasi (hari) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('duration_days') is-invalid @enderror" id="duration_days" name="duration_days" value="{{ old('duration_days', $package->duration_days) }}" min="1" required>
                            @error('duration_days')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="max_participants" class="form-label">Maks Peserta <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('max_participants') is-invalid @enderror" id="max_participants" name="max_participants" value="{{ old('max_participants', $package->max_participants) }}" min="1" required>
                            @error('max_participants')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="current_participants" class="form-label">Peserta Saat Ini <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('current_participants') is-invalid @enderror" id="current_participants" name="current_participants" value="{{ old('current_participants', $package->current_participants ?? 0) }}" min="0" required>
                            @error('current_participants')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="difficulty_level" class="form-label">Tingkat Kesulitan <span class="text-danger">*</span></label>
                        <select class="form-select @error('difficulty_level') is-invalid @enderror" id="difficulty_level" name="difficulty_level" required>
                            <option value="">Pilih Tingkat</option>
                            <option value="easy" @if(old('difficulty_level', $package->difficulty_level)=='easy') selected @endif>Mudah</option>
                            <option value="moderate" @if(old('difficulty_level', $package->difficulty_level)=='moderate') selected @endif>Sedang</option>
                            <option value="hard" @if(old('difficulty_level', $package->difficulty_level)=='hard') selected @endif>Sulit</option>
                        </select>
                        @error('difficulty_level')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="itinerary" class="form-label">Itinerary</label>
                        <textarea class="form-control @error('itinerary') is-invalid @enderror" id="itinerary" name="itinerary" rows="4">{{ old('itinerary', $package->itinerary) }}</textarea>
                        @error('itinerary')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $package->price) }}" required>
                        @error('price')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="start_date" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ old('start_date', $package->start_date?->format('Y-m-d')) }}">
                        @error('start_date')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="end_date" class="form-label">Tanggal Selesai</label>
                        <input type="date" class="form-control @error('end_date') is-invalid @enderror" id="end_date" name="end_date" value="{{ old('end_date', $package->end_date?->format('Y-m-d')) }}">
                        @error('end_date')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="included_items_text" class="form-label">Termasuk (pisahkan dengan koma)</label>
                        <textarea class="form-control @error('included_items_text') is-invalid @enderror" id="included_items_text" name="included_items_text" rows="3">{{ old('included_items_text', is_array($package->included_items) ? implode(', ', $package->included_items) : $package->included_items) }}</textarea>
                        @error('included_items_text')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="not_included_items_text" class="form-label">Tidak Termasuk (pisahkan dengan koma)</label>
                        <textarea class="form-control @error('not_included_items_text') is-invalid @enderror" id="not_included_items_text" name="not_included_items_text" rows="3">{{ old('not_included_items_text', is_array($package->not_included_items) ? implode(', ', $package->not_included_items) : $package->not_included_items) }}</textarea>
                        @error('not_included_items_text')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5" required>{{ old('description', $package->description) }}</textarea>
                        @error('description')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        @if($package->image_url)
                            <div class="mb-2">
                                <img src="{{ $package->image_url }}" alt="{{ $package->name }}" class="img-fluid rounded" style="max-height:200px;">
                            </div>
                        @endif
                        <label for="image" class="form-label">Unggah Gambar (opsional)</label>
                        <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                        <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah gambar. Maks 5MB.</small>
                        @error('image')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Perbarui
                        </button>
                        <a href="{{ route('admin.packages.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

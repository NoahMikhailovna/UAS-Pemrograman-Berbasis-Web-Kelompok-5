{{--
    View: admin/souvenirs/create
    Fungsi: Form tambah oleh-oleh baru (admin).
--}}
@extends('admin.layouts.app')

@section('title', 'Tambah Oleh-oleh')
@section('page_title', 'Tambah Oleh-oleh')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-plus"></i> Form Tambah Oleh-oleh
            </div>
            <div class="card-body">
                <form action="{{ route('admin.souvenirs.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Oleh-oleh <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="destination_id" class="form-label">Destinasi <span class="text-danger">*</span></label>
                        <select class="form-select @error('destination_id') is-invalid @enderror" id="destination_id" name="destination_id" required>
                            <option value="">Pilih Destinasi</option>
                            @foreach(\App\Models\Destination::all() as $destination)
                                <option value="{{ $destination->id }}" @if(old('destination_id') == $destination->id) selected @endif>{{ $destination->name }}</option>
                            @endforeach
                        </select>
                        @error('destination_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price') }}" required>
                        @error('price')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Kategori <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('category') is-invalid @enderror" id="category" name="category" value="{{ old('category') }}" placeholder="Contoh: Kerajinan Tangan" required>
                            @error('category')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="stock" class="form-label">Stok <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('stock') is-invalid @enderror" id="stock" name="stock" value="{{ old('stock') }}" min="0" required>
                            @error('stock')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="materials_text" class="form-label">Bahan (pisahkan dengan koma)</label>
                        <textarea class="form-control @error('materials_text') is-invalid @enderror" id="materials_text" name="materials_text" rows="3" placeholder="Contoh: Kayu, Rotan, Kain">{{ old('materials_text') }}</textarea>
                        @error('materials_text')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
                        @error('description')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                         <label for="image" class="form-label">Unggah Gambar <span class="text-danger">*</span></label>
                        <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*" required>
                        <small class="form-text text-muted">Format: JPG, PNG, GIF (Maks 5MB)</small>
                        @error('image')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                        <a href="{{ route('admin.souvenirs.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

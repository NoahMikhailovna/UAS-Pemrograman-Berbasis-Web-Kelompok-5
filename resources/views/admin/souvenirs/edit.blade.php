{{--
    View: admin/souvenirs/edit
    Fungsi: Form edit oleh-oleh (admin).
--}}
@extends('admin.layouts.app')

@section('title', 'Edit Oleh-oleh')
@section('page_title', 'Edit Oleh-oleh')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-edit"></i> Edit Oleh-oleh: {{ $souvenir->name }}
            </div>
            <div class="card-body">
                <form action="{{ route('admin.souvenirs.update', $souvenir) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Oleh-oleh <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $souvenir->name) }}" required>
                        @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="destination_id" class="form-label">Destinasi <span class="text-danger">*</span></label>
                        <select class="form-select @error('destination_id') is-invalid @enderror" id="destination_id" name="destination_id" required>
                            @foreach(\App\Models\Destination::all() as $destination)
                                <option value="{{ $destination->id }}" @if(old('destination_id', $souvenir->destination_id) == $destination->id) selected @endif>{{ $destination->name }}</option>
                            @endforeach
                        </select>
                        @error('destination_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $souvenir->price) }}" required>
                        @error('price')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Kategori <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('category') is-invalid @enderror" id="category" name="category" value="{{ old('category', $souvenir->category) }}" required>
                            @error('category')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="stock" class="form-label">Stok <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('stock') is-invalid @enderror" id="stock" name="stock" value="{{ old('stock', $souvenir->stock) }}" min="0" required>
                            @error('stock')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="materials_text" class="form-label">Bahan (pisahkan dengan koma)</label>
                        <textarea class="form-control @error('materials_text') is-invalid @enderror" id="materials_text" name="materials_text" rows="3">{{ old('materials_text', is_array($souvenir->materials) ? implode(', ', $souvenir->materials) : $souvenir->materials) }}</textarea>
                        @error('materials_text')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5" required>{{ old('description', $souvenir->description) }}</textarea>
                        @error('description')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Unggah Gambar/File</label>
                        <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" >
                        <small class="form-text text-muted">Format: JPG, PNG, GIF (Maks 5MB)</small>
                        @error('image')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Perbarui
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

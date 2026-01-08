{{--
    View: admin/accommodations/create
    Fungsi: Form tambah penginapan baru (admin).
--}}
@extends('admin.layouts.app')

{{--
  Halaman Blade: Form untuk menambah data Akomodasi baru.
  File ini digunakan oleh halaman admin untuk menampilkan form input.
--}}

@section('title', 'Tambah Akomodasi')
@section('page_title', 'Tambah Akomodasi Baru')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            {{-- Header card: ikon dan judul form --}}
            <div class="card-header">
                <i class="fas fa-plus"></i> Form Tambah Akomodasi
            </div>
            <div class="card-body">
                {{-- Form utama: kirim ke route penyimpanan akomodasi dengan POST dan dukung upload file --}}
                <form action="{{ route('admin.accommodations.store') }}" method="POST" enctype="multipart/form-data">
                    {{-- Token CSRF untuk keamanan form --}}
                    @csrf

                    {{-- Field: Nama Akomodasi --}}
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Akomodasi <span class="text-danger">*</span></label>
                        {{-- Input teks untuk nama; menampilkan error jika validasi gagal --}}
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    {{-- Field: Tipe Hotel --}}
                    <div class="mb-3">
                        <label for="hotel_type" class="form-label">Tipe Hotel <span class="text-danger">*</span></label>
                        {{-- Contoh placeholder membantu admin mengisi tipe --}}
                        <input type="text" class="form-control @error('hotel_type') is-invalid @enderror" id="hotel_type" name="hotel_type" value="{{ old('hotel_type') }}" placeholder="Contoh: Hotel, Hostel, Resort" required>
                        @error('hotel_type')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    {{-- Field: Lokasi (alamat) --}}
                    <div class="mb-3">
                        <label for="location" class="form-label">Lokasi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location') }}" placeholder="Contoh: Jalan Pendidikan No.123" required>
                        @error('location')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    {{-- Row untuk koordinat GPS: latitude dan longitude --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="latitude" class="form-label">Latitude <span class="text-danger">*</span></label>
                            {{-- Input number dengan step untuk precision koordinat --}}
                            <input type="number" step="0.000001" class="form-control @error('latitude') is-invalid @enderror" id="latitude" name="latitude" value="{{ old('latitude') }}" placeholder="-6.200000" required>
                            @error('latitude')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="longitude" class="form-label">Longitude <span class="text-danger">*</span></label>
                            <input type="number" step="0.000001" class="form-control @error('longitude') is-invalid @enderror" id="longitude" name="longitude" value="{{ old('longitude') }}" placeholder="106.816666" required>
                            @error('longitude')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    {{-- Field: Rating bintang (1-5) --}}
                    <div class="mb-3">
                        <label for="star_rating" class="form-label">Rating Bintang (1-5) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('star_rating') is-invalid @enderror" id="star_rating" name="star_rating" min="1" max="5" value="{{ old('star_rating') }}" required>
                        @error('star_rating')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    {{-- Field: Harga per malam dalam Rupiah --}}
                    <div class="mb-3">
                        <label for="price_per_night" class="form-label">Harga per Malam (Rp) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('price_per_night') is-invalid @enderror" id="price_per_night" name="price_per_night" value="{{ old('price_per_night') }}" required>
                        @error('price_per_night')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    {{-- Row: total kamar dan kamar tersedia --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="total_rooms" class="form-label">Total Kamar <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('total_rooms') is-invalid @enderror" id="total_rooms" name="total_rooms" value="{{ old('total_rooms') }}" required>
                            @error('total_rooms')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="available_rooms" class="form-label">Kamar Tersedia <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('available_rooms') is-invalid @enderror" id="available_rooms" name="available_rooms" value="{{ old('available_rooms') }}" required>
                            @error('available_rooms')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    {{-- Kontak: nomor telepon (opsional) --}}
                    <div class="mb-3">
                        <label for="phone" class="form-label">Nomor Telepon</label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Contoh: 0274-123456">
                        @error('phone')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    {{-- Kontak: email (opsional) --}}
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="Contoh: hotel@example.com">
                        @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    {{-- Website (opsional) --}}
                    <div class="mb-3">
                        <label for="website" class="form-label">Website</label>
                        <input type="url" class="form-control @error('website') is-invalid @enderror" id="website" name="website" value="{{ old('website') }}" placeholder="Contoh: https://example.com">
                        @error('website')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    {{-- Fasilitas: teks yang dipisah koma agar mudah di-parse saat menyimpan --}}
                    <div class="mb-3">
                        <label for="amenities_text" class="form-label">Fasilitas (pisahkan dengan koma)</label>
                        <textarea class="form-control @error('amenities_text') is-invalid @enderror" id="amenities_text" name="amenities_text" rows="3" placeholder="Contoh: WiFi, Kolam Renang, Gym">{{ old('amenities_text') }}</textarea>
                        <small class="form-text text-muted">Contoh: WiFi, Kolam Renang, Gym, Restoran</small>
                        @error('amenities_text')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    {{-- Deskripsi lengkap akomodasi (wajib) --}}
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
                        @error('description')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    {{-- Upload gambar utama akomodasi (wajib) --}}
                    <div class="mb-3">
                        <label for="image" class="form-label">Unggah Gambar <span class="text-danger">*</span></label>
                        <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*" required>
                        <small class="form-text text-muted">Format: JPG, PNG, GIF (Maks 5MB)</small>
                        @error('image')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    {{-- Tombol aksi: simpan atau batal (kembali ke daftar akomodasi) --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan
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

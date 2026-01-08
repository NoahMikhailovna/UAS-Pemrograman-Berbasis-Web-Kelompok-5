{{--
    View: gallery/show
    Fungsi: Menampilkan foto tunggal dari galeri.
--}}
@extends('layouts.app')

@section('title', $gallery->title)

@section('content')
<div style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; padding: 60px 0; text-align: center;">
    <div class="container">
        <h1>{{ $gallery->title }}</h1>
        <p class="lead">Galeri Foto Wisatawan</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <img src="{{ $gallery->image_url }}" class="img-fluid rounded mb-4" alt="{{ $gallery->title }}" style="max-height: 600px; object-fit: cover; width: 100%;">

                <h2 class="mb-3">{{ $gallery->title }}</h2>

                @if($gallery->description)
                <p>{{ $gallery->description }}</p>
                @endif

                <hr>

                <h3 class="mb-3">Informasi Foto</h3>
                <div class="row">
                    <div class="col-md-6">
                        @if($gallery->photographer_name)
                        <p><strong><i class="fas fa-camera"></i> Fotografer:</strong> {{ $gallery->photographer_name }}</p>
                        @endif
                        @if($gallery->location)
                        <p><strong><i class="fas fa-map-marker-alt"></i> Lokasi:</strong> {{ $gallery->location }}</p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        @if($gallery->taken_date)
                        <p><strong><i class="fas fa-calendar"></i> Tanggal Pengambilan:</strong> {{ $gallery->taken_date->format('d M Y H:i') }}</p>
                        @endif
                    </div>
                </div>

                <hr>

                <div class="alert alert-light border mb-4">
                    <p class="mb-0">
                        <i class="fas fa-heart" style="color: var(--danger);"></i> 
                        <strong>{{ $gallery->likes }} orang menyukai foto ini</strong>
                    </p>
                </div>

                <div class="mb-4">
                    <form action="/gallery/{{ $gallery->id }}/like" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-lg">
                            <i class="fas fa-heart"></i> Suka
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Informasi Foto</h5>

                        <div class="mb-3">
                            <small class="text-muted">TOTAL PENYUKA</small>
                            <p style="font-size: 1.5rem; color: var(--danger); font-weight: 700;">
                                <i class="fas fa-heart"></i> {{ $gallery->likes }}
                            </p>
                        </div>

                        <hr>

                        @if($gallery->user)
                        <div class="mb-3">
                            <small class="text-muted">DIUNGGAH OLEH</small>
                            <p>{{ $gallery->user->name }}</p>
                        </div>
                        @endif

                        <div class="mb-3">
                            <small class="text-muted">TANGGAL UNGGAH</small>
                            <p>{{ $gallery->created_at->format('d M Y H:i') }}</p>
                        </div>

                        <hr>

                        <form action="/gallery/{{ $gallery->id }}/like" method="POST" class="d-grid">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-lg">
                                <i class="fas fa-heart"></i> Suka Foto Ini
                            </button>
                        </form>

                        <div class="mt-3">
                            <a href="/gallery" class="btn btn-outline-secondary w-100">Kembali ke Galeri</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Photos -->
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="section-title">Foto Lainnya</h3>
            </div>
            @php
                $related = \App\Models\PhotoGallery::where('id', '!=', $gallery->id)
                    ->orderBy('created_at', 'desc')
                    ->take(4)
                    ->get();
            @endphp

            @forelse($related as $photo)
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card h-100 position-relative">
                    <img src="{{ $photo->image_url }}" class="card-img" style="height: 200px; object-fit: cover;" alt="{{ $photo->title }}">
                    <div class="card-img-overlay d-flex flex-column justify-content-end" style="background: linear-gradient(180deg, rgba(0,0,0,0) 0%, rgba(0,0,0,0.7) 100%);">
                        <h6 class="card-title text-white mb-2">{{ Str::limit($photo->title, 25) }}</h6>
                        <a href="/gallery/{{ $photo->id }}" class="btn btn-sm btn-light align-self-start">Lihat</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-4">
                <p class="text-muted">Tidak ada foto lainnya</p>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection

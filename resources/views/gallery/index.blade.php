{{--
    View: gallery/index
    Fungsi: Menampilkan daftar foto di galeri untuk publik.
--}}
@extends('layouts.app')

@section('title', 'Galeri Foto Wisatawan')

@section('content')
<div style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; padding: 60px 0; text-align: center;">
    <div class="container">
        <h1>Galeri Foto Wisatawan</h1>
        <p class="lead">Bagikan momen indah liburan Anda bersama kami</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            @forelse($photos as $photo)
            <div class="col-lg-3 col-md-4 col-6 mb-4">
                <div class="card h-100 position-relative">
                    <img src="{{ $photo->image_url }}" class="card-img" style="height: 250px; object-fit: cover;" alt="{{ $photo->title }}">
                    <div class="card-img-overlay d-flex flex-column justify-content-end" style="background: linear-gradient(180deg, rgba(0,0,0,0) 0%, rgba(0,0,0,0.7) 100%);">
                        <h5 class="card-title text-white">{{ Str::limit($photo->title, 30) }}</h5>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-white">
                                <i class="fas fa-heart" style="color: var(--danger);"></i> {{ $photo->likes }}
                            </small>
                            <a href="/gallery/{{ $photo->id }}" class="btn btn-sm btn-light">Lihat</a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-inbox text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">Belum ada foto di galeri</p>
            </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $photos->links() }}
        </div>
    </div>
</section>
@endsection

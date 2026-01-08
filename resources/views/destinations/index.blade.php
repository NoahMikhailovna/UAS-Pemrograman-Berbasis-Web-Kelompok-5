{{--
    View: destinations/index
    Fungsi: Menampilkan daftar destinasi wisata untuk publik.
--}}
@extends('layouts.app')

@section('title', 'Destinasi Wisata')

@section('content')
<div style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; padding: 60px 0; text-align: center;">
    <div class="container">
        <h1>Destinasi Wisata</h1>
        <p class="lead">Jelajahi berbagai destinasi wisata alam dan buatan di daerah kami</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            @forelse($destinations as $destination)
            <div class="col-lg-4 mb-4">
                <div class="card h-100">
                    @if($destination->image_url)
                    <img src="{{ $destination->image_url }}" class="card-img-top gallery-img" alt="{{ $destination->name }}">
                    @else
                    <div class="card-img-top gallery-img bg-light d-flex align-items-center justify-content-center">
                        <i class="fas fa-image text-muted" style="font-size: 3rem;"></i>
                    </div>
                    @endif
                    <div class="card-body">
                        <span class="badge badge-category">{{ ucfirst($destination->category) }}</span>
                        <h5 class="card-title mt-2">{{ $destination->name }}</h5>
                        <p class="card-text text-muted small">
                            <i class="fas fa-map-marker-alt"></i> {{ $destination->location }}
                        </p>
                        <p class="card-text">{{ Str::limit($destination->description, 100) }}</p>
                        <div class="mb-3">
                            <span class="rating">
                                @for($i = 0; $i < 5; $i++)
                                    @if($i < $destination->rating)
                                    <i class="fas fa-star"></i>
                                    @else
                                    <i class="far fa-star"></i>
                                    @endif
                                @endfor
                            </span>
                            <br>
                            <small class="text-muted">{{ $destination->visit_count }} kunjungan</small>
                        </div>
                        <a href="/destinations/{{ $destination->slug }}" class="btn btn-primary btn-sm w-100">Lihat Detail</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-inbox text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">Belum ada destinasi wisata</p>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-5">
            {{ $destinations->links() }}
        </div>
    </div>
</section>
@endsection

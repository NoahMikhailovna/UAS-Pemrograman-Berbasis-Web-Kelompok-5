{{--
    View: accommodations/index
    Fungsi: Menampilkan daftar penginapan untuk pengguna publik.
--}}
@extends('layouts.app')

@section('title', 'Penginapan & Hotel')

@section('content')
<div style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; padding: 60px 0; text-align: center;">
    <div class="container">
        <h1>Penginapan & Hotel</h1>
        <p class="lead">Temukan akomodasi terbaik untuk menginap selama liburan Anda</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            @forelse($accommodations as $accommodation)
            <div class="col-lg-4 mb-4">
                <div class="card h-100">
                    @if($accommodation->image_url)
                    <img src="{{ $accommodation->image_url }}" class="card-img-top gallery-img" alt="{{ $accommodation->name }}">
                    @else
                    <div class="card-img-top gallery-img bg-light d-flex align-items-center justify-content-center">
                        <i class="fas fa-hotel text-muted" style="font-size: 3rem;"></i>
                    </div>
                    @endif
                    <div class="card-body">
                        <div class="mb-2">
                            <span class="badge" style="background-color: var(--success); color: white;">
                                <i class="fas fa-star"></i> {{ $accommodation->star_rating }}/5
                            </span>
                        </div>
                        <h5 class="card-title">{{ $accommodation->name }}</h5>
                        <p class="card-text text-muted small">{{ ucfirst($accommodation->hotel_type) }}</p>
                        <p class="card-text text-muted small">
                            <i class="fas fa-map-marker-alt"></i> {{ Str::limit($accommodation->location, 30) }}
                        </p>
                        <p class="card-text mb-3">
                            <strong style="color: var(--success); font-size: 1.1rem;">
                                Rp {{ number_format($accommodation->price_per_night, 0, ',', '.') }}
                            </strong><br>
                            <small class="text-muted">per malam</small>
                        </p>
                        <p class="card-text text-muted small">
                            <i class="fas fa-door-open"></i> {{ $accommodation->available_rooms }}/{{ $accommodation->total_rooms }} kamar tersedia
                        </p>
                        <a href="/accommodations/{{ $accommodation->slug }}" class="btn btn-primary btn-sm w-100">Lihat Detail</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-inbox text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">Belum ada penginapan tersedia</p>
            </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $accommodations->links() }}
        </div>
    </div>
</section>
@endsection

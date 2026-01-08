{{--
    View: culinary/index
    Fungsi: Menampilkan daftar tempat kuliner untuk publik.
--}}
@extends('layouts.app')

@section('title', 'Kuliner Khas')

@section('content')
<div style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; padding: 60px 0; text-align: center;">
    <div class="container">
        <h1>Kuliner Khas Daerah</h1>
        <p class="lead">Nikmati cita rasa autentik dari direktori kuliner lokal</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            @forelse($culinary_places as $place)
            <div class="col-lg-4 mb-4">
                <div class="card h-100">
                    @if($place->image_url)
                    <img src="{{ $place->image_url }}" class="card-img-top gallery-img" alt="{{ $place->name }}">
                    @else
                    <div class="card-img-top gallery-img bg-light d-flex align-items-center justify-content-center">
                        <i class="fas fa-utensils text-muted" style="font-size: 3rem;"></i>
                    </div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $place->name }}</h5>
                        <p class="card-text text-muted small">
                            <i class="fas fa-map-marker-alt"></i> {{ Str::limit($place->location, 30) }}
                        </p>
                        <div class="mb-2">
                            <span class="rating">
                                @for($i = 0; $i < 5; $i++)
                                    @if($i < $place->rating)
                                    <i class="fas fa-star"></i>
                                    @else
                                    <i class="far fa-star"></i>
                                    @endif
                                @endfor
                            </span>
                            <small class="text-muted">({{ $place->rating }})</small>
                        </div>
                        <p class="card-text">
                            <strong>Rp {{ number_format($place->average_price, 0, ',', '.') }}</strong> (rata-rata)
                        </p>
                        <a href="/culinary/{{ $place->slug }}" class="btn btn-primary btn-sm w-100">Lihat Detail</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-inbox text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">Belum ada tempat kuliner tersedia</p>
            </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $culinary_places->links() }}
        </div>
    </div>
</section>
@endsection

{{--
    View: souvenirs/index
    Fungsi: Menampilkan daftar oleh-oleh untuk pengguna publik.
--}}
@extends('layouts.app')

@section('title', 'Oleh-Oleh Khas')

@section('content')
<div style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; padding: 60px 0; text-align: center;">
    <div class="container">
        <h1>Oleh-Oleh Khas</h1>
        <p class="lead">Temukan kerajinan lokal dan souvenir dari pengrajin lokal terbaik</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            @forelse($souvenirs as $souvenir)
            <div class="col-lg-4 mb-4">
                <div class="card h-100">
                    @if($souvenir->image_url)
                    <img src="{{ $souvenir->image_url }}" class="card-img-top gallery-img" alt="{{ $souvenir->name }}">
                    @else
                    <div class="card-img-top gallery-img bg-light d-flex align-items-center justify-content-center">
                        <i class="fas fa-gift text-muted" style="font-size: 3rem;"></i>
                    </div>
                    @endif
                    <div class="card-body">
                        <span class="badge" style="background-color: var(--primary); color: white;">
                            {{ $souvenir->category }}
                        </span>
                        <h5 class="card-title mt-2">{{ $souvenir->name }}</h5>
                        <p class="card-text text-muted small">
                            {{ Str::limit($souvenir->description, 80) }}
                        </p>

                        <p class="card-text mb-2">
                            <strong style="color: var(--success); font-size: 1.2rem;">
                                Rp {{ number_format($souvenir->price, 0, ',', '.') }}
                            </strong>
                        </p>

                        <div class="mb-2">
                            <span class="rating">
                                @for($i = 0; $i < 5; $i++)
                                    @if($i < $souvenir->rating)
                                    <i class="fas fa-star"></i>
                                    @else
                                    <i class="far fa-star"></i>
                                    @endif
                                @endfor
                            </span>
                            <br>
                            <small class="text-muted">
                                @if($souvenir->stock > 0)
                                    <i class="fas fa-check-circle" style="color: var(--success);"></i> Tersedia
                                @else
                                    <i class="fas fa-times-circle" style="color: var(--danger);"></i> Habis
                                @endif
                            </small>
                        </div>

                        <a href="/souvenirs/{{ $souvenir->slug }}" class="btn btn-primary btn-sm w-100">Lihat Detail</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-inbox text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">Belum ada oleh-oleh tersedia</p>
            </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $souvenirs->links() }}
        </div>
    </div>
</section>
@endsection

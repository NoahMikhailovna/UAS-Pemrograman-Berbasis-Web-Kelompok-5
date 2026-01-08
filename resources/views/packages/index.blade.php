{{--
    View: packages/index
    Fungsi: Menampilkan daftar paket wisata untuk publik.
--}}
@extends('layouts.app')

@section('title', 'Paket Wisata')

@section('content')
<div style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; padding: 60px 0; text-align: center;">
    <div class="container">
        <h1>Paket Wisata</h1>
        <p class="lead">Pilih paket wisata terbaik untuk liburan impian Anda</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            @forelse($packages as $package)
            <div class="col-lg-4 mb-4">
                <div class="card h-100">
                    @if($package->image_url)
                    <img src="{{ $package->image_url }}" class="card-img-top gallery-img" alt="{{ $package->name }}">
                    @else
                    <div class="card-img-top gallery-img bg-light d-flex align-items-center justify-content-center">
                        <i class="fas fa-suitcase text-muted" style="font-size: 3rem;"></i>
                    </div>
                    @endif
                    <div class="card-body">
                        <span class="badge" style="background-color: var(--warning); color: var(--dark);">
                            {{ $package->duration_days }} Hari
                        </span>
                        <h5 class="card-title mt-2">{{ $package->name }}</h5>
                        <p class="card-text text-muted small">{{ Str::limit($package->description, 100) }}</p>
                        
                        <p class="card-text mb-2">
                            <strong style="color: var(--success); font-size: 1.2rem;">
                                Rp {{ number_format($package->price, 0, ',', '.') }}
                            </strong>
                        </p>

                        <p class="card-text text-muted small">
                            <i class="fas fa-user-group"></i> {{ $package->current_participants }}/{{ $package->max_participants }} peserta
                        </p>

                        <a href="/packages/{{ $package->slug }}" class="btn btn-primary btn-sm w-100">Lihat Detail</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-inbox text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">Belum ada paket wisata tersedia</p>
            </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $packages->links() }}
        </div>
    </div>
</section>
@endsection

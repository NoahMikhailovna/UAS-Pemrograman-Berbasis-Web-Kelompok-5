{{--
    View: culinary/show
    Fungsi: Menampilkan detail tempat kuliner.
--}}
@extends('layouts.app')

@section('title', $culinary_place->name)

@section('content')
<div style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; padding: 60px 0;">
    <div class="container">
        <h1>{{ $culinary_place->name }}</h1>
        <p class="lead">Direktori Kuliner Khas Daerah</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                @if($culinary_place->image_url)
                <img src="{{ $culinary_place->image_url }}" class="img-fluid rounded mb-4" alt="{{ $culinary_place->name }}" style="height: 400px; object-fit: cover; width: 100%;">
                @else
                <div class="bg-light d-flex align-items-center justify-content-center rounded mb-4" style="height: 400px;">
                    <i class="fas fa-utensils text-muted" style="font-size: 4rem;"></i>
                </div>
                @endif

                <h2 class="mb-3">Deskripsi</h2>
                <p>{{ $culinary_place->description }}</p>

                <hr>

                <h3 class="mb-3">Menu Unggulan</h3>
                @if($culinary_place->specialty_menu && is_array($culinary_place->specialty_menu) && count($culinary_place->specialty_menu) > 0)
                <ul class="list-group">
                    @foreach($culinary_place->specialty_menu as $menu)
                    <li class="list-group-item">
                        <i class="fas fa-check-circle" style="color: var(--success);"></i> {{ $menu }}
                    </li>
                    @endforeach
                </ul>
                @else
                <p class="text-muted">Belum ada informasi menu unggulan</p>
                @endif

                <hr>

                <h3 class="mb-3">Informasi</h3>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong><i class="fas fa-map-marker-alt"></i> Lokasi:</strong> {{ $culinary_place->location }}</p>
                        @if($culinary_place->operating_hours)
                        <p><strong><i class="fas fa-clock"></i> Jam Operasional:</strong> {{ $culinary_place->operating_hours }}</p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        @if($culinary_place->phone)
                        <p><strong><i class="fas fa-phone"></i> Telepon:</strong> {{ $culinary_place->phone }}</p>
                        @endif
                        @if($culinary_place->email)
                        <p><strong><i class="fas fa-envelope"></i> Email:</strong> {{ $culinary_place->email }}</p>
                        @endif
                    </div>
                </div>

                <div class="mt-3">
                    <p><strong><i class="fas fa-utensils"></i> Harga Rata-rata:</strong> Rp {{ number_format($culinary_place->average_price, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Ringkasan</h4>

                        <div class="mb-3">
                            <small class="text-muted">RATING</small>
                            <p>
                                <span class="rating">
                                    @for($i = 0; $i < 5; $i++)
                                        @if($i < $culinary_place->rating)
                                        <i class="fas fa-star"></i>
                                        @else
                                        <i class="far fa-star"></i>
                                        @endif
                                    @endfor
                                </span>
                                {{ $culinary_place->rating }}/5
                            </p>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">HARGA RATA-RATA</small>
                            <p style="font-size: 1.5rem; color: var(--success); font-weight: 700;">
                                Rp {{ number_format($culinary_place->average_price, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">LOKASI</small>
                            <p><i class="fas fa-map-marker-alt"></i> {{ $culinary_place->location }}</p>
                        </div>

                        <hr>

                        <div class="d-grid gap-2">
                            @if($culinary_place->phone)
                            <a href="tel:{{ $culinary_place->phone }}" class="btn btn-primary">
                                <i class="fas fa-phone"></i> Hubungi
                            </a>
                            @endif
                            <a href="/culinary" class="btn btn-outline-secondary">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

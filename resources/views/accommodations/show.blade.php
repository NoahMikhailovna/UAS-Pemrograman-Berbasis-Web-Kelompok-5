{{--
    View: accommodations/show
    Fungsi: Menampilkan detail satu penginapan.
--}}
@extends('layouts.app')

@section('title', $accommodation->name)

@section('content')
<div style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; padding: 60px 0;">
    <div class="container">
        <h1>{{ $accommodation->name }}</h1>
        <p class="lead">{{ ucfirst($accommodation->hotel_type) }} - ⭐ {{ $accommodation->star_rating }}/5</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                @if($accommodation->image_url)
                <img src="{{ $accommodation->image_url }}" class="img-fluid rounded mb-4" alt="{{ $accommodation->name }}" style="height: 400px; object-fit: cover; width: 100%;">
                @else
                <div class="bg-light d-flex align-items-center justify-content-center rounded mb-4" style="height: 400px;">
                    <i class="fas fa-hotel text-muted" style="font-size: 4rem;"></i>
                </div>
                @endif

                <h2 class="mb-3">Deskripsi</h2>
                <p>{{ $accommodation->description }}</p>

                <hr>

                <h3 class="mb-3">Fasilitas</h3>
                @if($accommodation->amenities && is_array($accommodation->amenities) && count($accommodation->amenities) > 0)
                <div class="row">
                    @foreach($accommodation->amenities as $amenity)
                    <div class="col-md-6 mb-2">
                        <p><i class="fas fa-check-circle" style="color: var(--success);"></i> {{ $amenity }}</p>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-muted">Belum ada informasi fasilitas</p>
                @endif

                <hr>

                <h3 class="mb-3">Kontak & Informasi</h3>
                <div class="row">
                    <div class="col-md-6">
                        @if($accommodation->phone)
                        <p><strong><i class="fas fa-phone"></i> Telepon:</strong> {{ $accommodation->phone }}</p>
                        @endif
                        @if($accommodation->email)
                        <p><strong><i class="fas fa-envelope"></i> Email:</strong> {{ $accommodation->email }}</p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        @if($accommodation->website)
                        <p><strong><i class="fas fa-globe"></i> Website:</strong> <a href="{{ $accommodation->website }}" target="_blank">{{ $accommodation->website }}</a></p>
                        @endif
                    </div>
                </div>

                <hr>

                <h3 class="mb-3">Lokasi</h3>
                <p><i class="fas fa-map-marker-alt"></i> {{ $accommodation->location }}</p>
                <p><strong>Koordinat:</strong> {{ $accommodation->latitude }}, {{ $accommodation->longitude }}</p>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Ringkasan</h4>

                        <div class="mb-3">
                            <small class="text-muted">RATING</small>
                            <p>
                                @for($i = 0; $i < $accommodation->star_rating; $i++)
                                <i class="fas fa-star" style="color: var(--warning);"></i>
                                @endfor
                                <span class="ms-2">{{ $accommodation->star_rating }}/5</span>
                            </p>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">HARGA PER MALAM</small>
                            <p style="font-size: 1.5rem; color: var(--success); font-weight: 700;">
                                Rp {{ number_format($accommodation->price_per_night, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">KAMAR TERSEDIA</small>
                            <p>{{ $accommodation->available_rooms }} dari {{ $accommodation->total_rooms }} kamar</p>
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" 
                                     style="width: {{ ($accommodation->available_rooms / $accommodation->total_rooms) * 100 }}%; background-color: var(--success);"
                                     aria-valuenow="{{ $accommodation->available_rooms }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="{{ $accommodation->total_rooms }}">
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="alert alert-info mb-3">
                            <i class="fas fa-info-circle"></i> Hubungi langsung untuk reservasi atau penawaran khusus
                        </div>

                        <div class="d-grid gap-2">
                            @if($accommodation->phone)
                            <a href="tel:{{ $accommodation->phone }}" class="btn btn-primary">
                                <i class="fas fa-phone"></i> Hubungi Sekarang
                            </a>
                            @endif
                            @if($accommodation->email)
                            <a href="mailto:{{ $accommodation->email }}" class="btn btn-outline-primary">
                                <i class="fas fa-envelope"></i> Email
                            </a>
                            @endif
                        </div>

                        <div class="mt-3">
                            <a href="/accommodations" class="btn btn-sm btn-outline-secondary w-100">Kembali ke Daftar</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

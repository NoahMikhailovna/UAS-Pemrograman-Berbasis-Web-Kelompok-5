{{--
    View: souvenirs/show
    Fungsi: Menampilkan detail sebuah souvenir.
--}}
@extends('layouts.app')

@section('title', $souvenir->name)

@section('content')
<div style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; padding: 60px 0;">
    <div class="container">
        <h1>{{ $souvenir->name }}</h1>
        <p class="lead">Oleh-Oleh Khas Lokal</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                @if($souvenir->image_url)
                <img src="{{ $souvenir->image_url }}" class="img-fluid rounded mb-4" alt="{{ $souvenir->name }}" style="height: 400px; object-fit: cover; width: 100%;">
                @else
                <div class="bg-light d-flex align-items-center justify-content-center rounded mb-4" style="height: 400px;">
                    <i class="fas fa-gift text-muted" style="font-size: 4rem;"></i>
                </div>
                @endif

                <h2 class="mb-3">Deskripsi Produk</h2>
                <p>{{ $souvenir->description }}</p>

                <hr>

                <h3 class="mb-3">Bahan & Komposisi</h3>
                @if($souvenir->materials && is_array($souvenir->materials) && count($souvenir->materials) > 0)
                <ul class="list-group">
                    @foreach($souvenir->materials as $material)
                    <li class="list-group-item">
                        <i class="fas fa-check-circle" style="color: var(--success);"></i> {{ $material }}
                    </li>
                    @endforeach
                </ul>
                @else
                <p class="text-muted">Belum ada informasi bahan</p>
                @endif

                <hr>

                <h3 class="mb-3">Informasi Produk</h3>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong><i class="fas fa-tag"></i> Kategori:</strong> {{ $souvenir->category }}</p>
                        @if($souvenir->craftsman_name)
                        <p><strong><i class="fas fa-user"></i> Pengrajin:</strong> {{ $souvenir->craftsman_name }}</p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        @if($souvenir->origin_location)
                        <p><strong><i class="fas fa-map-marker-alt"></i> Asal:</strong> {{ $souvenir->origin_location }}</p>
                        @endif
                        <p><strong><i class="fas fa-warehouse"></i> Stok:</strong> 
                            @if($souvenir->stock > 0)
                                <span style="color: var(--success);">{{ $souvenir->stock }} unit tersedia</span>
                            @else
                                <span style="color: var(--danger);">Habis terjual</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card sticky-top">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Informasi Harga</h4>

                        <div class="mb-3">
                            <small class="text-muted">HARGA</small>
                            <p style="font-size: 1.8rem; color: var(--success); font-weight: 700;">
                                Rp {{ number_format($souvenir->price, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">RATING</small>
                            <p>
                                <span class="rating">
                                    @for($i = 0; $i < 5; $i++)
                                        @if($i < $souvenir->rating)
                                        <i class="fas fa-star"></i>
                                        @else
                                        <i class="far fa-star"></i>
                                        @endif
                                    @endfor
                                </span>
                                {{ $souvenir->rating }}/5
                            </p>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">KETERSEDIAAN</small>
                            <p>
                                @if($souvenir->stock > 0)
                                    <span class="badge" style="background-color: var(--success); color: white;">
                                        <i class="fas fa-check-circle"></i> Tersedia ({{ $souvenir->stock }})
                                    </span>
                                @else
                                    <span class="badge" style="background-color: var(--danger);">
                                        <i class="fas fa-times-circle"></i> Habis
                                    </span>
                                @endif
                            </p>
                        </div>

                        @if($souvenir->craftsman_name)
                        <div class="mb-3">
                            <small class="text-muted">PENGRAJIN</small>
                            <p>{{ $souvenir->craftsman_name }}</p>
                        </div>
                        @endif

                        <hr>

                        <div class="alert alert-info mb-3">
                            <i class="fas fa-info-circle"></i> Produk berkualitas dari pengrajin lokal
                        </div>

                        <div class="d-grid gap-2">
                            @if($souvenir->stock > 0)
                            <button class="btn btn-primary" disabled>
                                <i class="fas fa-shopping-cart"></i> Pemesanan Dibuka Segera
                            </button>
                            @else
                            <button class="btn btn-secondary" disabled>
                                <i class="fas fa-times-circle"></i> Produk Habis
                            </button>
                            @endif
                            <a href="/souvenirs" class="btn btn-outline-secondary">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

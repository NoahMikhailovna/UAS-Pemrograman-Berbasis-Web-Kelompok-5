{{--
    View: destinations/show
    Fungsi: Menampilkan detail destinasi dan informasi terkait.
--}}
@extends('layouts.app')

@section('title', $destination->name)

@section('content')
<div style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; padding: 60px 0;">
    <div class="container">
        <h1>{{ $destination->name }}</h1>
        <p class="lead">Destinasi Wisata {{ ucfirst($destination->category) }}</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                @if($destination->image_url)
                <img src="{{ $destination->image_url }}" class="img-fluid rounded mb-4" alt="{{ $destination->name }}" style="height: 400px; object-fit: cover; width: 100%;">
                @else
                <div class="bg-light d-flex align-items-center justify-content-center rounded mb-4" style="height: 400px;">
                    <i class="fas fa-image text-muted" style="font-size: 4rem;"></i>
                </div>
                @endif

                <h2 class="mb-3">Deskripsi</h2>
                <p>{{ $destination->description }}</p>

                <hr>

                <h3 class="mb-3">Informasi Lokasi</h3>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><strong><i class="fas fa-map-marker-alt"></i> Lokasi:</strong> {{ $destination->location }}</p>
                        <p><strong><i class="fas fa-globe"></i> Koordinat:</strong><br>Latitude: {{ $destination->latitude }}<br>Longitude: {{ $destination->longitude }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong><i class="fas fa-tag"></i> Kategori:</strong> <span class="badge badge-category">{{ ucfirst($destination->category) }}</span></p>
                        <p><strong><i class="fas fa-star"></i> Rating:</strong> {{ $destination->rating }}/5</p>
                        <p><strong><i class="fas fa-eye"></i> Total Kunjungan:</strong> {{ $destination->visit_count }} kali</p>
                    </div>
                </div>

                <hr>

                <h3 class="mb-3">Tips Kunjungan</h3>
                <ul class="list-group">
                    <li class="list-group-item"><i class="fas fa-camera"></i> Jangan lupa membawa kamera untuk mengabadikan momen indah</li>
                    <li class="list-group-item"><i class="fas fa-sun"></i> Gunakan sunscreen dan topi untuk melindungi dari sinar matahari</li>
                    <li class="list-group-item"><i class="fas fa-water"></i> Bawa botol minum untuk tetap terhidrasi</li>
                    <li class="list-group-item"><i class="fas fa-shoe-prints"></i> Gunakan sepatu yang nyaman untuk berjalan</li>
                    <li class="list-group-item"><i class="fas fa-calendar"></i> Kunjungi di musim yang tepat untuk pengalaman terbaik</li>
                </ul>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Informasi Cepat</h4>

                        <div class="mb-3">
                            <small class="text-muted">KATEGORI</small>
                            <p><span class="badge badge-category">{{ ucfirst($destination->category) }}</span></p>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">RATING</small>
                            <p>
                                <span class="rating">
                                    @for($i = 0; $i < 5; $i++)
                                        @if($i < $destination->rating)
                                        <i class="fas fa-star"></i>
                                        @else
                                        <i class="far fa-star"></i>
                                        @endif
                                    @endfor
                                </span>
                                ({{ $destination->rating }}/5)
                            </p>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">TOTAL KUNJUNGAN</small>
                            <p><i class="fas fa-eye"></i> {{ $destination->visit_count }} kali</p>
                        </div>

                        <hr>

                        <div class="d-grid gap-2">
                            <a href="/packages" class="btn btn-primary">Cari Paket Wisata</a>
                            <a href="/accommodations" class="btn btn-outline-primary">Cari Penginapan</a>
                        </div>

                        <div class="mt-3 text-center">
                            <a href="/destinations" class="btn btn-sm btn-outline-secondary w-100">Kembali ke Daftar</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Destinations -->
<section class="py-5 bg-light">
    <div class="container">
        <h3 class="section-title text-center">Destinasi Serupa</h3>
        <div class="row">
            @php
                $related = \App\Models\Destination::where('category', $destination->category)
                    ->where('id', '!=', $destination->id)
                    ->take(3)
                    ->get();
            @endphp

            @forelse($related as $item)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    @if($item->image_url)
                    <img src="{{ $item->image_url }}" class="card-img-top gallery-img" alt="{{ $item->name }}">
                    @else
                    <div class="card-img-top gallery-img bg-light d-flex align-items-center justify-content-center">
                        <i class="fas fa-image text-muted" style="font-size: 3rem;"></i>
                    </div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $item->name }}</h5>
                        <p class="card-text text-muted small">{{ Str::limit($item->description, 80) }}</p>
                        <a href="/destinations/{{ $item->slug }}" class="btn btn-sm btn-primary">Lihat Detail</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-4">
                <p class="text-muted">Tidak ada destinasi serupa</p>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection

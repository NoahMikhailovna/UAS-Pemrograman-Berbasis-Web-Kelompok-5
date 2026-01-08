{{--
    View: packages/show
    Fungsi: Menampilkan detail paket wisata.
--}}
@extends('layouts.app')

@section('title', $tourism_package->name)

@section('content')
<div style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; padding: 60px 0;">
    <div class="container">
        <h1>{{ $tourism_package->name }}</h1>
        <p class="lead">{{ $tourism_package->duration_days }} Hari Petualangan Seru</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                @if($tourism_package->image_url)
                <img src="{{ $tourism_package->image_url }}" class="img-fluid rounded mb-4" alt="{{ $tourism_package->name }}" style="height: 400px; object-fit: cover; width: 100%;">
                @else
                <div class="bg-light d-flex align-items-center justify-content-center rounded mb-4" style="height: 400px;">
                    <i class="fas fa-suitcase text-muted" style="font-size: 4rem;"></i>
                </div>
                @endif

                <h2 class="mb-3">Deskripsi Paket</h2>
                <p>{{ $tourism_package->description }}</p>

                <hr>

                <h3 class="mb-3">Itinerary</h3>
                @if($tourism_package->itinerary)
                <div class="border-left ps-4 position-relative">
                    {!! nl2br(e($tourism_package->itinerary)) !!}
                </div>
                @else
                <p class="text-muted">Belum ada itinerary</p>
                @endif

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <h3 class="mb-3">Sudah Termasuk</h3>
                        @if($tourism_package->included_items && is_array($tourism_package->included_items) && count($tourism_package->included_items) > 0)
                        <ul class="list-group">
                            @foreach($tourism_package->included_items as $item)
                            <li class="list-group-item">
                                <i class="fas fa-check-circle" style="color: var(--success);"></i> {{ $item }}
                            </li>
                            @endforeach
                        </ul>
                        @else
                        <p class="text-muted">Belum ada informasi</p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h3 class="mb-3">Tidak Termasuk</h3>
                        @if($tourism_package->not_included_items && is_array($tourism_package->not_included_items) && count($tourism_package->not_included_items) > 0)
                        <ul class="list-group">
                            @foreach($tourism_package->not_included_items as $item)
                            <li class="list-group-item">
                                <i class="fas fa-times-circle" style="color: var(--danger);"></i> {{ $item }}
                            </li>
                            @endforeach
                        </ul>
                        @else
                        <p class="text-muted">Belum ada informasi</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Detail Paket</h4>

                        <div class="mb-3">
                            <small class="text-muted">HARGA PAKET</small>
                            <p style="font-size: 1.8rem; color: var(--success); font-weight: 700;">
                                Rp {{ number_format($tourism_package->price, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">DURASI</small>
                            <p>
                                <i class="fas fa-calendar"></i> {{ $tourism_package->duration_days }} Hari
                            </p>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">TINGKAT KESULITAN</small>
                            <p>
                                @if($tourism_package->difficulty_level === 'easy')
                                <span class="badge" style="background-color: var(--success);">Mudah</span>
                                @elseif($tourism_package->difficulty_level === 'moderate')
                                <span class="badge" style="background-color: var(--warning); color: var(--dark);">Sedang</span>
                                @else
                                <span class="badge" style="background-color: var(--danger);">Sulit</span>
                                @endif
                            </p>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">PESERTA</small>
                            <p>{{ $tourism_package->current_participants }}/{{ $tourism_package->max_participants }} peserta</p>
                            <div class="progress">
                                <div class="progress-bar" role="progressbar"
                                     style="width: {{ ($tourism_package->current_participants / $tourism_package->max_participants) * 100 }}%; background-color: var(--primary);"
                                     aria-valuenow="{{ $tourism_package->current_participants }}"
                                     aria-valuemin="0"
                                     aria-valuemax="{{ $tourism_package->max_participants }}">
                                </div>
                            </div>
                        </div>

                        @if($tourism_package->guide_name)
                        <div class="mb-3">
                            <small class="text-muted">PEMANDU WISATA</small>
                            <p><i class="fas fa-user"></i> {{ $tourism_package->guide_name }}</p>
                        </div>
                        @endif

                        @if($tourism_package->start_date)
                        <div class="mb-3">
                            <small class="text-muted">TANGGAL KEBERANGKATAN</small>
                            <p>{{ $tourism_package->start_date->format('d M Y') }}</p>
                        </div>
                        @endif

                        <hr>

                        <div class="alert alert-info mb-3">
                            <i class="fas fa-info-circle"></i> Hubungi kami untuk pemesanan paket wisata
                        </div>

                        <div class="d-grid gap-2">
                            <a href="/destinations" class="btn btn-primary">
                                <i class="fas fa-map-marker-alt"></i> Lihat Destinasi
                            </a>
                            <a href="/packages" class="btn btn-outline-secondary">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

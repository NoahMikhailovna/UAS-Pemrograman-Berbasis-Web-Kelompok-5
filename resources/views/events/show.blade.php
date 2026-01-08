{{--
    View: events/show
    Fungsi: Menampilkan detail event budaya.
--}}
@extends('layouts.app')

@section('title', $cultural_event->name)

@section('content')
<div style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; padding: 60px 0;">
    <div class="container">
        <h1>{{ $cultural_event->name }}</h1>
        <p class="lead">Event Budaya Lokal</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                @if($cultural_event->image_url)
                <img src="{{ $cultural_event->image_url }}" class="img-fluid rounded mb-4" alt="{{ $cultural_event->name }}" style="height: 400px; object-fit: cover; width: 100%;">
                @else
                <div class="bg-light d-flex align-items-center justify-content-center rounded mb-4" style="height: 400px;">
                    <i class="fas fa-calendar-days text-muted" style="font-size: 4rem;"></i>
                </div>
                @endif

                <h2 class="mb-3">Deskripsi Event</h2>
                <p>{{ $cultural_event->description }}</p>

                <hr>

                <h3 class="mb-3">Highlight Event</h3>
                @if($cultural_event->highlights && is_array($cultural_event->highlights) && count($cultural_event->highlights) > 0)
                <ul class="list-group">
                    @foreach($cultural_event->highlights as $highlight)
                    <li class="list-group-item">
                        <i class="fas fa-star" style="color: var(--warning);"></i> {{ $highlight }}
                    </li>
                    @endforeach
                </ul>
                @else
                <p class="text-muted">Belum ada informasi highlight</p>
                @endif

                <hr>

                <h3 class="mb-3">Informasi Lokasi & Waktu</h3>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong><i class="fas fa-calendar"></i> Tanggal Mulai:</strong> {{ $cultural_event->event_date->format('d M Y H:i') }} WIB</p>
                        @if($cultural_event->end_date)
                        <p><strong><i class="fas fa-calendar"></i> Tanggal Selesai:</strong> {{ $cultural_event->end_date->format('d M Y H:i') }} WIB</p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <p><strong><i class="fas fa-map-marker-alt"></i> Lokasi:</strong> {{ $cultural_event->location }}</p>
                        @if($cultural_event->latitude && $cultural_event->longitude)
                        <p><strong>Koordinat:</strong> {{ $cultural_event->latitude }}, {{ $cultural_event->longitude }}</p>
                        @endif
                    </div>
                </div>

                <hr>

                <h3 class="mb-3">Kontak Penyelenggara</h3>
                <div class="row">
                    <div class="col-md-6">
                        @if($cultural_event->organizer)
                        <p><strong><i class="fas fa-user"></i> Penyelenggara:</strong> {{ $cultural_event->organizer }}</p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        @if($cultural_event->contact)
                        <p><strong><i class="fas fa-phone"></i> Kontak:</strong> {{ $cultural_event->contact }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Detail Event</h4>

                        <div class="mb-3">
                            <small class="text-muted">HARGA TIKET</small>
                            <p style="font-size: 1.8rem; color: var(--success); font-weight: 700;">
                                @if($cultural_event->entry_price == 0)
                                GRATIS
                                @else
                                Rp {{ number_format($cultural_event->entry_price, 0, ',', '.') }}
                                @endif
                            </p>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">TANGGAL & JAM</small>
                            <p>
                                <i class="fas fa-calendar"></i> {{ $cultural_event->event_date->format('d M Y') }}<br>
                                <i class="fas fa-clock"></i> {{ $cultural_event->event_date->format('H:i') }} WIB
                            </p>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">LOKASI</small>
                            <p><i class="fas fa-map-marker-alt"></i> {{ $cultural_event->location }}</p>
                        </div>

                        <hr>

                        <div class="alert alert-success mb-3">
                            <i class="fas fa-check-circle"></i> Jangan lewatkan acara menarik ini!
                        </div>

                        <div class="d-grid gap-2">
                            @if($cultural_event->contact)
                            <a href="tel:{{ preg_replace('/[^0-9]/', '', $cultural_event->contact) }}" class="btn btn-primary">
                                <i class="fas fa-phone"></i> Info Lebih Lanjut
                            </a>
                            @endif
                            <a href="/events" class="btn btn-outline-secondary">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

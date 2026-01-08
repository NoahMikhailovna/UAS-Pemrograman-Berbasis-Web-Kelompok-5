{{--
    View: events/index
    Fungsi: Menampilkan daftar event budaya mendatang untuk publik.
--}}
@extends('layouts.app')

@section('title', 'Event Budaya')

@section('content')
<div style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; padding: 60px 0; text-align: center;">
    <div class="container">
        <h1>Kalender Event Budaya</h1>
        <p class="lead">Jangan lewatkan festival dan acara budaya yang menarik</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            @forelse($events as $event)
            <div class="col-lg-4 mb-4">
                <div class="card h-100">
                    @if($event->image_url)
                    <img src="{{ $event->image_url }}" class="card-img-top gallery-img" alt="{{ $event->name }}">
                    @else
                    <div class="card-img-top gallery-img bg-light d-flex align-items-center justify-content-center">
                        <i class="fas fa-calendar-days text-muted" style="font-size: 3rem;"></i>
                    </div>
                    @endif
                    <div class="card-body">
                        <span class="badge" style="background-color: var(--danger);">
                            {{ $event->event_date->format('d M Y') }}
                        </span>
                        <h5 class="card-title mt-2">{{ $event->name }}</h5>
                        <p class="card-text text-muted small">
                            <i class="fas fa-map-marker-alt"></i> {{ Str::limit($event->location, 30) }}
                        </p>
                        <p class="card-text text-muted small">
                            <i class="fas fa-clock"></i> {{ $event->event_date->format('H:i') }} WIB
                        </p>
                        <p class="card-text mb-3">
                            <strong>Harga Tiket:</strong> Rp {{ number_format($event->entry_price, 0, ',', '.') }}
                        </p>
                        <a href="/events/{{ $event->slug }}" class="btn btn-primary btn-sm w-100">Lihat Detail</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-inbox text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">Belum ada event yang akan datang</p>
            </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $events->links() }}
        </div>
    </div>
</section>
@endsection

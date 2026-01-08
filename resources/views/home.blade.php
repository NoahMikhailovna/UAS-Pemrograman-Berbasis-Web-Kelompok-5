{{--
    View: Beranda (Home)
    Fungsi: Menampilkan hero dan ringkasan layanan.
    Catatan: Beberapa bagian seperti 'Destinasi Populer' dan lainnya telah dihapus.
--}}
@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="hero-section">
    <div class="container">
        <h1>Selamat Datang di Wisata Daerah</h1>
        <p class="lead">Jelajahi keindahan destinasi wisata, nikmati kuliner khas, dan ciptakan momen tak terlupakan</p>
        <a href="/destinations" class="btn btn-light btn-lg">Mulai Jelajahi</a>
    </div>
</div>

<!-- The following sections were removed per request:
     - Destinasi Populer
     - Pilihan Penginapan Terbaik
     - Event Budaya Mendatang
     - Paket Wisata Spesial
-->

<!-- Features -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="section-title text-center">Layanan Kami</h2>
        <div class="row">
            <div class="col-md-4 text-center mb-4">
                <div class="feature-icon text-primary">
                    <i class="fas fa-mountain-sun"></i>
                </div>
                <h5>Destinasi Wisata</h5>
                <p class="text-muted">Jelajahi berbagai destinasi wisata alam dan buatan yang menakjubkan</p>
            </div>
            <div class="col-md-4 text-center mb-4">
                <div class="feature-icon text-primary">
                    <i class="fas fa-utensils"></i>
                </div>
                <h5>Kuliner Khas</h5>
                <p class="text-muted">Temukan restoran dan rumah makan dengan menu khas daerah yang lezat</p>
            </div>
            <div class="col-md-4 text-center mb-4">
                <div class="feature-icon text-primary">
                    <i class="fas fa-hotel"></i>
                </div>
                <h5>Penginapan Nyaman</h5>
                <p class="text-muted">Pesan kamar di hotel, resort, atau villa dengan harga terjangkau</p>
            </div>
            <div class="col-md-4 text-center mb-4">
                <div class="feature-icon text-primary">
                    <i class="fas fa-suitcase"></i>
                </div>
                <h5>Paket Wisata</h5>
                <p class="text-muted">Paket lengkap dengan transportasi, pemandu wisata, dan akomodasi</p>
            </div>
            <div class="col-md-4 text-center mb-4">
                <div class="feature-icon text-primary">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h5>Event Budaya</h5>
                <p class="text-muted">Ikuti festival dan acara budaya lokal yang unik dan menarik</p>
            </div>
            <div class="col-md-4 text-center mb-4">
                <div class="feature-icon text-primary">
                    <i class="fas fa-gift"></i>
                </div>
                <h5>Oleh-Oleh Khas</h5>
                <p class="text-muted">Koleksi kerajinan lokal dan souvenir dari pengrajin lokal</p>
            </div>
        </div>
    </div>
</section>
@endsection

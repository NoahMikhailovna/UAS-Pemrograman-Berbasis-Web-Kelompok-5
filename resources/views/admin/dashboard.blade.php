{{--
    View: admin/dashboard
    Fungsi: Menampilkan ringkasan statistik dan akses cepat untuk admin.
--}}
@extends('admin.layouts.app')

@section('title', 'Admin Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ $totalDestinations }}</div>
            <div class="stat-label">Destinasi</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ $totalAccommodations }}</div>
            <div class="stat-label">Akomodasi</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ $totalCulinaryPlaces }}</div>
            <div class="stat-label">Tempat Kuliner</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ $totalTourismPackages }}</div>
            <div class="stat-label">Paket Wisata</div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ $totalCulturalEvents }}</div>
            <div class="stat-label">Acara Budaya</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ $totalSouvenirs }}</div>
            <div class="stat-label">Oleh-oleh</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ $totalPhotos }}</div>
            <div class="stat-label">Foto Galeri</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ $totalDestinations + $totalAccommodations + $totalCulinaryPlaces + $totalTourismPackages + $totalCulturalEvents + $totalSouvenirs + $totalPhotos }}</div>
            <div class="stat-label">Total Konten</div>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-info-circle"></i> Informasi Sistem
            </div>
            <div class="card-body">
                <p><strong>Selamat datang di Admin Panel!</strong></p>
                <p>Sistem manajemen konten wisata dan pariwisata. Gunakan menu di sebelah kiri untuk mengelola semua konten website Anda.</p>
                <p class="text-muted mb-0">Versi Laravel 12 | Database: Tourism Management System</p>
            </div>
        </div>
    </div>
</div>
@endsection

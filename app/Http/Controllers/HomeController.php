<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Accommodation;
use App\Models\CulinaryPlace;
use App\Models\CulturalEvent;
use App\Models\TourismPackage;
use App\Models\PhotoGallery;
use Illuminate\View\View;

// Controller untuk halaman utama (home) situs publik.
// Mengumpulkan data yang dibutuhkan untuk menampilkan beranda,
// seperti destinasi unggulan, penginapan, event mendatang, dan paket.
// Komentar ditulis dalam Bahasa Indonesia.
//
// @package App\Http\Controllers
class HomeController extends Controller
{
    // Tampilkan halaman beranda dengan data ringkasan.
    public function index(): View
    {
        // Ambil data featured untuk ditampilkan di beranda
        $featured_destinations = Destination::where('is_featured', true)->take(6)->get();
        $featured_accommodations = Accommodation::where('is_featured', true)->take(3)->get();
        $upcoming_events = CulturalEvent::where('event_date', '>=', now())->orderBy('event_date', 'asc')->take(3)->get();
        $packages = TourismPackage::take(3)->get();

        return view('home', compact('featured_destinations', 'featured_accommodations', 'upcoming_events', 'packages'));
    }
}

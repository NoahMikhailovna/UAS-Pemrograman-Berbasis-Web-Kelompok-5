<?php

// Controller untuk dashboard admin.
//
// Mengumpulkan statistik ringkasan (jumlah destinasi, penginapan, kuliner, paket, event, souvenir, foto)
// yang ditampilkan pada halaman dashboard admin.
//
// @package App\Http\Controllers\Admin
namespace App\Http\Controllers\Admin;

use App\Models\Destination;
use App\Models\Accommodation;
use App\Models\CulinaryPlace;
use App\Models\TourismPackage;
use App\Models\CulturalEvent;
use App\Models\Souvenir;
use App\Models\PhotoGallery;
use Illuminate\View\View;

class AdminDashboardController
{
    // Tampilkan halaman dashboard admin dengan statistik ringkasan.
    //
    // @return View
    public function index(): View
    {
        $totalDestinations = Destination::count();
        $totalAccommodations = Accommodation::count();
        $totalCulinaryPlaces = CulinaryPlace::count();
        $totalTourismPackages = TourismPackage::count();
        $totalCulturalEvents = CulturalEvent::count();
        $totalSouvenirs = Souvenir::count();
        $totalPhotos = PhotoGallery::count();

        return view('admin.dashboard', compact(
            'totalDestinations',
            'totalAccommodations',
            'totalCulinaryPlaces',
            'totalTourismPackages',
            'totalCulturalEvents',
            'totalSouvenirs',
            'totalPhotos'
        ));
    }
}

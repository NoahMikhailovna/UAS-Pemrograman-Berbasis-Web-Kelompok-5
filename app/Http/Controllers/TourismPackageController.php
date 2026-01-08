<?php

// Controller untuk halaman Paket Wisata (tourism packages) di frontend.
//
// Menyediakan daftar paket wisata dan tampilan detail paket.
// Semua komentar berbahasa Indonesia.
//
// @package App.Http.Controllers
namespace App\Http\Controllers;

use App\Models\TourismPackage;
use Illuminate\View\View;
use Illuminate\Http\Request;

class TourismPackageController extends Controller
{
    // Tampilkan daftar paket wisata dengan paginasi.
    //
    // @return View
    public function index(): View
    {
        $packages = TourismPackage::paginate(9);
        return view('packages.index', compact('packages'));
    }

    // Tampilkan detail satu paket wisata.
    //
    // @param TourismPackage $tourism_package
    // @return View
    public function show(TourismPackage $tourism_package): View
    {
        return view('packages.show', compact('tourism_package'));
    }
}

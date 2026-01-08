<?php

// Controller untuk halaman penginapan publik.
// Menangani tampilan daftar penginapan dan detail penginapan.
// Komentar di sini menggunakan Bahasa Indonesia untuk dokumentasi.
//
// @package App\Http\Controllers
namespace App\Http\Controllers;

use App\Models\Accommodation;
use Illuminate\View\View;
use Illuminate\Http\Request;

class AccommodationController extends Controller
{
    // Tampilkan daftar penginapan dengan paginasi.
    //
    // @return View
    public function index(): View
    {
        $accommodations = Accommodation::paginate(12);
        return view('accommodations.index', compact('accommodations'));
    }

    // Tampilkan detail satu penginapan.
    //
    // @param Accommodation $accommodation
    // @return View
    public function show(Accommodation $accommodation): View
    {
        return view('accommodations.show', compact('accommodation'));
    }
}

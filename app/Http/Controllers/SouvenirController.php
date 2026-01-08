<?php

// Controller untuk halaman oleh-oleh (souvenirs) pada frontend.
//
// Menyediakan daftar souvenir dan detail masing-masing item.
// Dokumentasi berbahasa Indonesia.
//
// @package App.Http.Controllers
namespace App\Http\Controllers;

use App\Models\Souvenir;
use Illuminate\View\View;
use Illuminate\Http\Request;

class SouvenirController extends Controller
{
    // Tampilkan daftar souvenir dengan paginasi.
    //
    // @return View
    public function index(): View
    {
        $souvenirs = Souvenir::paginate(12);
        return view('souvenirs.index', compact('souvenirs'));
    }

    // Tampilkan detail satu souvenir.
    //
    // @param Souvenir $souvenir
    // @return View
    public function show(Souvenir $souvenir): View
    {
        return view('souvenirs.show', compact('souvenir'));
    }
}

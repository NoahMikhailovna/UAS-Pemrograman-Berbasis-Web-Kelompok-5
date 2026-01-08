<?php

// Controller untuk tampilan kuliner (tempat makan) di frontend.
// Berfungsi menampilkan daftar kuliner dan detail masing-masing tempat.
// Komentar menggunakan Bahasa Indonesia.
//
// @package App\Http\Controllers
namespace App\Http\Controllers;

use App\Models\CulinaryPlace;
use Illuminate\View\View;
use Illuminate\Http\Request;

class CulinaryController extends Controller
{
    // Tampilkan daftar tempat kuliner dengan paginasi.
    //
    // @return View
    public function index(): View
    {
        $culinary_places = CulinaryPlace::paginate(12);
        return view('culinary.index', compact('culinary_places'));
    }

    // Tampilkan detail satu tempat kuliner.
    //
    // @param CulinaryPlace $culinary_place
    // @return View
    public function show(CulinaryPlace $culinary_place): View
    {
        return view('culinary.show', compact('culinary_place'));
    }
}

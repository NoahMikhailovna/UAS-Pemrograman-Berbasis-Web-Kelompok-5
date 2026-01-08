<?php

// Controller untuk halaman destinasi publik.
// Menyediakan daftar destinasi dan tampilan detail destinasi.
// Pada method `show`, jumlah kunjungan (`visit_count`) akan ditingkatkan.
//
// @package App\Http\Controllers
namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\View\View;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    // Tampilkan daftar destinasi dengan paginasi.
    //
    // @return View
    public function index(): View
    {
        $destinations = Destination::paginate(12);
        return view('destinations.index', compact('destinations'));
    }

    // Tampilkan detail destinasi dan tingkatkan penghitung kunjungan.
    //
    // @param Destination $destination
    // @return View
    public function show(Destination $destination): View
    {
        $destination->increment('visit_count');
        return view('destinations.show', compact('destination'));
    }
}

<?php

// Controller untuk galeri foto publik.
// Menyediakan daftar foto, tampilan detail foto, dan aksi sederhana untuk menyukai foto.
// Komentar ditulis dalam Bahasa Indonesia.
//
// @package App\Http\Controllers
namespace App\Http\Controllers;

use App\Models\PhotoGallery;
use Illuminate\View\View;
use Illuminate\Http\Request;

class PhotoGalleryController extends Controller
{
    // Tampilkan daftar foto terbaru dengan paginasi.
    //
    // @return View
    public function index(): View
    {
        $photos = PhotoGallery::orderBy('created_at', 'desc')->paginate(20);
        return view('gallery.index', compact('photos'));
    }

    // Tampilkan detail satu item galeri.
    //
    // @param PhotoGallery $gallery
    // @return View
    public function show(PhotoGallery $gallery): View
    {
        return view('gallery.show', compact('gallery'));
    }

    // Tambah jumlah 'likes' pada foto.
    // Aksi sederhana tanpa validasi, hanya meng-increment kolom `likes`.
    //
    // @param PhotoGallery $gallery
    // @return \Illuminate\Http\RedirectResponse
    public function like(PhotoGallery $gallery)
    {
        $gallery->increment('likes');
        return back();
    }
}

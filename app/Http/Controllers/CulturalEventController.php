<?php

// Controller untuk Event Budaya (Cultural Events) pada frontend.
// Menyediakan daftar event (diurutkan berdasarkan tanggal) dan detail event.
// Dokumentasi ditulis dalam Bahasa Indonesia.
//
// @package App\Http\Controllers
namespace App\Http\Controllers;

use App\Models\CulturalEvent;
use Illuminate\View\View;
use Illuminate\Http\Request;

class CulturalEventController extends Controller
{
    // Tampilkan daftar event mendatang dengan paginasi.
    //
    // @return View
    public function index(): View
    {
        $events = CulturalEvent::orderBy('event_date', 'asc')->paginate(12);
        return view('events.index', compact('events'));
    }

    // Tampilkan detail satu event budaya.
    //
    // @param CulturalEvent $cultural_event
    // @return View
    public function show(CulturalEvent $cultural_event): View
    {
        return view('events.show', compact('cultural_event'));
    }
}

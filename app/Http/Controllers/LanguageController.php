<?php

// Controller untuk mengatur bahasa (locale) pengguna.
//
// Method `setLocale` menyimpan preferensi bahasa di sesi.
// Komentar dalam Bahasa Indonesia.
//
// @package App.Http.Controllers
namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    // Atur locale (bahasa) pengguna dan simpan ke sesi.
    // Memvalidasi hanya nilai yang tersedia (mis. 'en', 'id').
    //
    // @param Request $request
    // @param string $locale
    // @return RedirectResponse
    public function setLocale(Request $request, string $locale): RedirectResponse
    {
        $available = ['en', 'id'];
        if (!in_array($locale, $available)) {
            $locale = config('app.locale');
        }
        $request->session()->put('locale', $locale);
        return redirect()->back();
    }
}

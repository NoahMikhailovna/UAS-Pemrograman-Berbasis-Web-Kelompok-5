<?php

// Middleware untuk menetapkan locale aplikasi berdasarkan sesi pengguna.
//
// Mengambil nilai `locale` dari sesi (jika ada), jika tidak gunakan
// nilai default dari konfigurasi `app.locale`.
//
// Komentar ditulis dalam Bahasa Indonesia.
//
// @package App\Http\Middleware
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    // Setiap request akan menyetel locale aplikasi sesuai sesi.
    public function handle(Request $request, Closure $next)
    {
        $locale = session('locale', config('app.locale'));
        App::setLocale($locale);
        return $next($request);
    }
}

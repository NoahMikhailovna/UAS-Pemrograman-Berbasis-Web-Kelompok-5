<?php

// Middleware untuk memeriksa peran user saat mengakses area admin.
//
// Jika user belum login, akan diarahkan ke halaman login admin.
// Jika user login tetapi bukan `admin` atau `staff`, akan diarahkan ke beranda dengan pesan error.
// Komentar ditulis dalam Bahasa Indonesia.
//
// @package App\Http\Middleware
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckAdminRole
{
    // Handle an incoming request.
    // Memastikan hanya `admin` atau `staff` yang dapat melanjutkan.
    public function handle(Request $request, Closure $next)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        // Check if user role is admin or staff
        $user = Auth::user();
        if ($user->role !== 'admin' && $user->role !== 'staff') {
            // If user is public, redirect to home
            if ($user->role === 'public') {
                return redirect()->route('home')->with('error', 'Akses admin hanya untuk admin/staff.');
            }
            
            return redirect()->route('home')->with('error', 'Akses ditolak.');
        }

        return $next($request);
    }
}

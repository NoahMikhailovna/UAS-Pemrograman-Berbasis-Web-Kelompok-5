<?php
// Controller otentikasi untuk area admin.
//
// Menangani tampilan form login admin, proses login dengan pemeriksaan peran
// (hanya `admin` dan `staff` yang diizinkan), serta proses logout.
// Komentar menggunakan Bahasa Indonesia.
//
// @package App.Http.Controllers
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    // Tampilkan form login khusus admin.
    // Jika sudah login, arahkan berdasarkan peran user.
    public function showLoginForm()
    {
        if (Auth::check()) {
            if (Auth::user()->role === 'admin' || Auth::user()->role === 'staff') {
                return redirect()->route('admin.dashboard');
            } else {
                // Redirect public users to home
                return redirect()->route('home')->with('error', 'Akses admin hanya untuk admin/staff.');
            }
        }

        return view('admin.auth.login');
    }

    // Proses login admin/staff.
    // Validasi input dan periksa bahwa user memiliki peran yang sesuai.
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Try to authenticate
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $user = Auth::user();
            
            // Check if user is admin or staff
            if ($user->role === 'admin' || $user->role === 'staff') {
                $request->session()->regenerate();
                return redirect()->intended(route('admin.dashboard'))->with('success', 'Berhasil login sebagai ' . ucfirst($user->role) . '.');
            } else {
                // If user is public, logout and show error
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akses admin hanya untuk admin/staff.',
                ])->onlyInput('email');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // Logout pengguna dan bersihkan sesi.
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'Berhasil logout.');
    }
}


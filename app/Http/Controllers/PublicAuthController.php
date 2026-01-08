<?php

// Controller otentikasi untuk pengguna publik (guest).
// Mengelola tampilan login/registrasi public, proses login,
// pembuatan akun public, dan logout khusus untuk peran `public`.
// Semua penjelasan ditulis dalam bahasa Indonesia.
//
// @package App\Http\Controllers
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PublicAuthController extends Controller
{
    // Tampilkan form login untuk pengguna public.
    // Jika sudah login, arahkan ke halaman sesuai peran.
    public function showLoginForm()
    {
        if (Auth::check()) {
            if (Auth::user()->role === 'public') {
                return redirect()->route('home');
            } else {
                return redirect()->route('admin.dashboard');
            }
        }

        return view('auth.login');
    }
    // Proses login public.
    // Validasi input, batasi hanya peran `public`, lalu coba autentikasi.
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Add role filter to only allow public users
        $credentials['role'] = 'public';

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('home'))->with('success', 'Berhasil login sebagai public user.');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah, atau akun bukan public user.',
        ])->onlyInput('email');
    }
    // Tampilkan form registrasi untuk public.
    public function showRegisterForm()
    {
        if (Auth::check()) {
            if (Auth::user()->role === 'public') {
                return redirect()->route('home');
            } else {
                return redirect()->route('admin.dashboard');
            }
        }

        return view('auth.register');
    }
    // Proses pembuatan akun public baru.
    // Menyimpan user dengan role `public` dan langsung melakukan login.
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.required' => 'Nama harus diisi.',
            'name.max' => 'Nama tidak boleh lebih dari 255 karakter.',
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Email harus valid.',
            'email.unique' => 'Email sudah terdaftar. Silakan gunakan email lain atau login.',
            'password.required' => 'Password harus diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal harus 8 karakter.',
        ]);

        // Create new user with public role
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'public',
            'managed_modules' => [],
        ]);

        // Auto login setelah registrasi
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Akun berhasil dibuat! Selamat datang.');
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

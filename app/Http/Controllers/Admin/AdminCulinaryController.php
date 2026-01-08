<?php

// Controller admin untuk mengelola tempat kuliner (CulinaryPlace).
//
// Menyediakan fungsi CRUD untuk menambah, mengubah, dan menghapus tempat kuliner.
// File ini diberi komentar penjelasan dalam Bahasa Indonesia.
//
// @package App\Http\Controllers\Admin
namespace App\Http\Controllers\Admin;

use App\Models\CulinaryPlace;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminCulinaryController
{
    // Tampilkan daftar tempat kuliner untuk admin.
    public function index(): View
    {
        $culinaryPlaces = CulinaryPlace::paginate(10);
        return view('admin.culinary.index', compact('culinaryPlaces'));
    }

    // Tampilkan form pembuatan tempat kuliner baru.
    public function create(): View
    {
        return view('admin.culinary.create');
    }

    // Simpan tempat kuliner baru setelah validasi.
    // Proses slug unik, special menu, dan unggah gambar.
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'rating' => 'required|numeric|min:0|max:5',
            'average_price' => 'required|numeric|min:0',
            'operating_hours' => 'nullable|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'image' => 'required|image|max:5120',
            'specialty_menu_text' => 'nullable|string',
        ]);

        $baseSlug = Str::slug($validated['name']);
        $validated['slug'] = $baseSlug;
        
        // Handle duplicate slugs by appending a number
        $counter = 1;
        while (CulinaryPlace::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $baseSlug . '-' . $counter;
            $counter++;
        }
        
        if (!empty($validated['specialty_menu_text'])) {
            $menu = array_map('trim', explode(',', $validated['specialty_menu_text']));
            $validated['specialty_menu'] = $menu;
        } else {
            $validated['specialty_menu'] = [];
        }
        
        unset($validated['specialty_menu_text']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('images/culinary', 'public');
        }

        CulinaryPlace::create($validated);

        return redirect('/admin/culinary')->with('success', 'Tempat kuliner berhasil ditambahkan');
    }

    // Tampilkan form edit untuk tempat kuliner.
    public function edit(CulinaryPlace $culinary): View
    {
        return view('admin.culinary.edit', compact('culinary'));
    }

    // Perbarui data tempat kuliner setelah validasi.
    public function update(Request $request, CulinaryPlace $culinary): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'rating' => 'required|numeric|min:0|max:5',
            'average_price' => 'required|numeric|min:0',
            'operating_hours' => 'nullable|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'image' => 'nullable|image|max:5120',
            'specialty_menu_text' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        
        // Handle duplicate slugs by appending a number (excluding current culinary)
        $baseSlug = $validated['slug'];
        $counter = 1;
        while (CulinaryPlace::where('slug', $validated['slug'])->where('id', '!=', $culinary->id)->exists()) {
            $validated['slug'] = $baseSlug . '-' . $counter;
            $counter++;
        }
        
        if (!empty($validated['specialty_menu_text'])) {
            $menu = array_map('trim', explode(',', $validated['specialty_menu_text']));
            $validated['specialty_menu'] = $menu;
        } else {
            $validated['specialty_menu'] = [];
        }
        
        unset($validated['specialty_menu_text']);

        if ($request->hasFile('image')) {
            if ($culinary->image && ! Str::startsWith($culinary->image, ['http://', 'https://'])) {
                Storage::disk('public')->delete($culinary->image);
            }
            $validated['image'] = $request->file('image')->store('images/culinary', 'public');
        }

        $culinary->update($validated);

        return redirect('/admin/culinary')->with('success', 'Tempat kuliner berhasil diubah');
    }

    // Hapus tempat kuliner.
    public function destroy(CulinaryPlace $culinary): RedirectResponse
    {
        $culinary->delete();
        return redirect('/admin/culinary')->with('success', 'Tempat kuliner berhasil dihapus');
    }
}

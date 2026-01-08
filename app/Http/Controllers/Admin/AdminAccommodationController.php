<?php

// Controller admin untuk mengelola data penginapan (accommodation).
//
// Berisi metode CRUD lengkap: index, create, store, edit, update, destroy.
// Komentar menjelaskan alur validasi dan penyimpanan gambar.
//
// @package App\Http\Controllers\Admin
namespace App\Http\Controllers\Admin;

use App\Models\Accommodation;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminAccommodationController
{
    // Tampilkan daftar penginapan dengan paginasi untuk area admin.
    public function index(): View
    {
        $accommodations = Accommodation::paginate(10);
        return view('admin.accommodations.index', compact('accommodations'));
    }

    // Tampilkan form pembuatan penginapan baru.
    public function create(): View
    {
        return view('admin.accommodations.create');
    }

    // Simpan penginapan baru ke database.
    // Validasi input, proses amenities (jika ada), dan unggah gambar.
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'hotel_type' => 'required|string',
            'location' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'star_rating' => 'required|integer|min:1|max:5',
            'price_per_night' => 'required|numeric|min:0',
            'total_rooms' => 'required|integer|min:0',
            'available_rooms' => 'required|integer|min:0',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'website' => 'nullable|url',
            'image' => 'required|image|max:5120',
            'amenities_text' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        
        // Handle duplicate slugs by appending a number
        $baseSlug = $validated['slug'];
        $counter = 1;
        while (Accommodation::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $baseSlug . '-' . $counter;
            $counter++;
        }
        
        if (!empty($validated['amenities_text'])) {
            $amenities = array_map('trim', explode(',', $validated['amenities_text']));
            $validated['amenities'] = $amenities;
        } else {
            $validated['amenities'] = [];
        }
        
        unset($validated['amenities_text']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('images/accommodations', 'public');
        }

        Accommodation::create($validated);

        return redirect('/admin/accommodations')->with('success', 'Penginapan berhasil ditambahkan');
    }

    // Tampilkan form edit untuk penginapan tertentu.
    public function edit(Accommodation $accommodation): View
    {
        return view('admin.accommodations.edit', compact('accommodation'));
    }

    // Perbarui data penginapan setelah validasi. Hapus gambar lama jika diganti.
    public function update(Request $request, Accommodation $accommodation): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'hotel_type' => 'required|string',
            'location' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'star_rating' => 'required|integer|min:1|max:5',
            'price_per_night' => 'required|numeric|min:0',
            'total_rooms' => 'required|integer|min:0',
            'available_rooms' => 'required|integer|min:0',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'website' => 'nullable|url',
            'image' => 'nullable|image|max:5120',
            'amenities_text' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        
        // Handle duplicate slugs by appending a number (excluding current accommodation)
        $baseSlug = $validated['slug'];
        $counter = 1;
        while (Accommodation::where('slug', $validated['slug'])->where('id', '!=', $accommodation->id)->exists()) {
            $validated['slug'] = $baseSlug . '-' . $counter;
            $counter++;
        }
        
        if (!empty($validated['amenities_text'])) {
            $amenities = array_map('trim', explode(',', $validated['amenities_text']));
            $validated['amenities'] = $amenities;
        } else {
            $validated['amenities'] = [];
        }
        
        unset($validated['amenities_text']);

        if ($request->hasFile('image')) {
            if ($accommodation->image && ! Str::startsWith($accommodation->image, ['http://', 'https://'])) {
                Storage::disk('public')->delete($accommodation->image);
            }
            $validated['image'] = $request->file('image')->store('images/accommodations', 'public');
        }

        $accommodation->update($validated);

        return redirect('/admin/accommodations')->with('success', 'Penginapan berhasil diubah');
    }

    // Hapus penginapan dari database.
    public function destroy(Accommodation $accommodation): RedirectResponse
    {
        $accommodation->delete();
        return redirect('/admin/accommodations')->with('success', 'Penginapan berhasil dihapus');
    }
}

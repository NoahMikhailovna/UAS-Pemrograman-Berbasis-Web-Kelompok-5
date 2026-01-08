<?php

// Controller admin untuk mengelola destinasi.
// Menyediakan fungsi CRUD: daftar, tambah, simpan, edit, update, dan hapus destinasi.
// Penjelasan singkat pada setiap method menjelaskan tujuan utama.
//
// @package App\Http\Controllers\Admin
namespace App\Http\Controllers\Admin;

use App\Models\Destination;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminDestinationController
{
    // Tampilkan daftar destinasi dengan paginasi untuk area admin.
    public function index(): View
    {
        $destinations = Destination::paginate(10);
        return view('admin.destinations.index', compact('destinations'));
    }


    // Tampilkan form pembuatan destinasi baru.
    public function create(): View
    {
        return view('admin.destinations.create');
    }


    // Simpan destinasi baru ke database setelah validasi.
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|in:alam,buatan',
            'location' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'rating' => 'nullable|numeric|min:0|max:5',
            'image' => 'required|image|max:5120',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['visit_count'] = 0;
        
        // Handle duplicate slugs by appending a number
        $baseSlug = $validated['slug'];
        $counter = 1;
        while (Destination::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $baseSlug . '-' . $counter;
            $counter++;
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('images/destinations', 'public');
        }

        Destination::create($validated);

        return redirect('/admin/destinations')->with('success', 'Destinasi berhasil ditambahkan');
    }


    // Tampilkan form edit untuk destinasi tertentu.
    public function edit(Destination $destination): View
    {
        return view('admin.destinations.edit', compact('destination'));
    }


    // Perbarui data destinasi setelah validasi.
    public function update(Request $request, Destination $destination): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|in:alam,buatan',
            'location' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'rating' => 'nullable|numeric|min:0|max:5',
            'image' => 'nullable|image|max:5120',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        
        // Handle duplicate slugs by appending a number (excluding current destination)
        $baseSlug = $validated['slug'];
        $counter = 1;
        while (Destination::where('slug', $validated['slug'])->where('id', '!=', $destination->id)->exists()) {
            $validated['slug'] = $baseSlug . '-' . $counter;
            $counter++;
        }

        if ($request->hasFile('image')) {
            if ($destination->image && ! Str::startsWith($destination->image, ['http://', 'https://'])) {
                Storage::disk('public')->delete($destination->image);
            }
            $validated['image'] = $request->file('image')->store('images/destinations', 'public');
        }

        $destination->update($validated);

        return redirect('/admin/destinations')->with('success', 'Destinasi berhasil diubah');
    }


    // Hapus destinasi tertentu dari database.
    public function destroy(Destination $destination): RedirectResponse
    {
        $destination->delete();
        return redirect('/admin/destinations')->with('success', 'Destinasi berhasil dihapus');
    }
}

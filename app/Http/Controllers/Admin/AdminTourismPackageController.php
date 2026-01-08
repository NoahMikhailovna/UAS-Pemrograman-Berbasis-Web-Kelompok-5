<?php

// Controller admin untuk mengelola paket wisata.
//
// Menyediakan operasi CRUD pada `TourismPackage` termasuk pengelolaan
// daftar item yang termasuk/tidak termasuk serta unggah gambar.
// Komentar berbahasa Indonesia.
//
// @package App\Http\Controllers\Admin
namespace App\Http\Controllers\Admin;

use App\Models\TourismPackage;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminTourismPackageController
{
    // Tampilkan daftar paket wisata untuk admin.
    public function index(): View
    {
        $packages = TourismPackage::paginate(10);
        return view('admin.packages.index', compact('packages'));
    }

    // Tampilkan form pembuatan paket wisata.
    public function create(): View
    {
        return view('admin.packages.create');
    }

    // Simpan paket wisata baru setelah validasi. Proses included/not-included items.
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'itinerary' => 'required|string',
            'duration_days' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'max_participants' => 'required|integer|min:1',
            'image' => 'nullable|image|max:5120',
            'difficulty_level' => 'required|in:easy,moderate,hard',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'guide_name' => 'nullable|string',
            'included_items_text' => 'nullable|string',
            'not_included_items_text' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        
        // Handle duplicate slugs by appending a number
        $baseSlug = $validated['slug'];
        $counter = 1;
        while (TourismPackage::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $baseSlug . '-' . $counter;
            $counter++;
        }
        
        if (!empty($validated['included_items_text'])) {
            $included = array_map('trim', explode(',', $validated['included_items_text']));
            $validated['included_items'] = $included;
        } else {
            $validated['included_items'] = [];
        }
        
        if (!empty($validated['not_included_items_text'])) {
            $not_included = array_map('trim', explode(',', $validated['not_included_items_text']));
            $validated['not_included_items'] = $not_included;
        } else {
            $validated['not_included_items'] = [];
        }
        
        unset($validated['included_items_text'], $validated['not_included_items_text']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('images/packages', 'public');
        }

        TourismPackage::create($validated);

        return redirect('/admin/packages')->with('success', 'Paket wisata berhasil ditambahkan');
    }

    // Tampilkan form edit paket wisata.
    public function edit(TourismPackage $package): View
    {
        return view('admin.packages.edit', compact('package'));
    }

    // Perbarui paket wisata; hapus gambar lama saat diganti.
    public function update(Request $request, TourismPackage $package): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|max:5120',
            'itinerary' => 'nullable|string',
            'duration_days' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'max_participants' => 'required|integer|min:1',
            'current_participants' => 'required|integer|min:0',
            'difficulty_level' => 'required|in:easy,moderate,hard',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'image' => 'nullable|image|max:5120',
            'included_items_text' => 'nullable|string',
            'not_included_items_text' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        
        // Handle duplicate slugs by appending a number (excluding current package)
        $baseSlug = $validated['slug'];
        $counter = 1;
        while (TourismPackage::where('slug', $validated['slug'])->where('id', '!=', $package->id)->exists()) {
            $validated['slug'] = $baseSlug . '-' . $counter;
            $counter++;
        }
        
        if (!empty($validated['included_items_text'])) {
            $included = array_map('trim', explode(',', $validated['included_items_text']));
            $validated['included_items'] = $included;
        } else {
            $validated['included_items'] = [];
        }
        
        if (!empty($validated['not_included_items_text'])) {
            $not_included = array_map('trim', explode(',', $validated['not_included_items_text']));
            $validated['not_included_items'] = $not_included;
        } else {
            $validated['not_included_items'] = [];
        }
        
        unset($validated['included_items_text'], $validated['not_included_items_text']);

        if ($request->hasFile('image')) {
            if ($package->image && ! Str::startsWith($package->image, ['http://', 'https://'])) {
                Storage::disk('public')->delete($package->image);
            }
            $validated['image'] = $request->file('image')->store('images/packages', 'public');
        }

        $package->update($validated);

        return redirect('/admin/packages')->with('success', 'Paket wisata berhasil diubah');
    }

    // Hapus paket wisata.
    public function destroy(TourismPackage $package): RedirectResponse
    {
        $package->delete();
        return redirect('/admin/packages')->with('success', 'Paket wisata berhasil dihapus');
    }
}

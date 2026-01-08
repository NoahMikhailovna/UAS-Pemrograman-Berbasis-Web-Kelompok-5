<?php

// Controller admin untuk mengelola oleh-oleh (souvenirs).
//
// Menyediakan operasi CRUD serta pengelolaan materials dan gambar.
// Komentar menggunakan Bahasa Indonesia.
//
// @package App\Http\Controllers\Admin
namespace App\Http\Controllers\Admin;

use App\Models\Souvenir;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminSouvenirController
{
    // Tampilkan daftar oleh-oleh untuk admin.
    public function index(): View
    {
        $souvenirs = Souvenir::paginate(10);
        return view('admin.souvenirs.index', compact('souvenirs'));
    }

    // Tampilkan form pembuatan oleh-oleh baru.
    public function create(): View
    {
        return view('admin.souvenirs.create');
    }

    // Simpan oleh-oleh baru setelah validasi.
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'rating' => 'nullable|numeric|min:0|max:5',
            'craftsman_name' => 'nullable|string',
            'origin_location' => 'nullable|string',
            'image' => 'required|image|max:5120',
            'materials_text' => 'nullable|string',
        ]);

        $baseSlug = Str::slug($validated['name']);
        $validated['slug'] = $baseSlug;
        
        // Handle duplicate slugs by appending a number
        $counter = 1;
        while (Souvenir::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $baseSlug . '-' . $counter;
            $counter++;
        }
        
        if (!empty($validated['materials_text'])) {
            $materials = array_map('trim', explode(',', $validated['materials_text']));
            $validated['materials'] = $materials;
        } else {
            $validated['materials'] = [];
        }
        
        unset($validated['materials_text']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('images/souvenirs', 'public');
        }

        Souvenir::create($validated);

        return redirect('/admin/souvenirs')->with('success', 'Oleh-oleh berhasil ditambahkan');
    }

    // Tampilkan form edit untuk oleh-oleh.
    public function edit(Souvenir $souvenir): View
    {
        return view('admin.souvenirs.edit', compact('souvenir'));
    }

    // Perbarui data oleh-oleh setelah validasi.
    public function update(Request $request, Souvenir $souvenir): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'rating' => 'nullable|numeric|min:0|max:5',
            'craftsman_name' => 'nullable|string',
            'origin_location' => 'nullable|string',
            'image' => 'nullable|image|max:5120',
            'materials_text' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        
        // Handle duplicate slugs by appending a number (excluding current souvenir)
        $baseSlug = $validated['slug'];
        $counter = 1;
        while (Souvenir::where('slug', $validated['slug'])->where('id', '!=', $souvenir->id)->exists()) {
            $validated['slug'] = $baseSlug . '-' . $counter;
            $counter++;
        }
        
        if (!empty($validated['materials_text'])) {
            $materials = array_map('trim', explode(',', $validated['materials_text']));
            $validated['materials'] = $materials;
        } else {
            $validated['materials'] = [];
        }
        
        unset($validated['materials_text']);

        if ($request->hasFile('image')) {
            if ($souvenir->image && ! Str::startsWith($souvenir->image, ['http://', 'https://'])) {
                Storage::disk('public')->delete($souvenir->image);
            }
            $validated['image'] = $request->file('image')->store('images/souvenirs', 'public');
        }

        $souvenir->update($validated);

        return redirect('/admin/souvenirs')->with('success', 'Oleh-oleh berhasil diubah');
    }

    // Hapus oleh-oleh dari database.
    public function destroy(Souvenir $souvenir): RedirectResponse
    {
        $souvenir->delete();
        return redirect('/admin/souvenirs')->with('success', 'Oleh-oleh berhasil dihapus');
    }
}

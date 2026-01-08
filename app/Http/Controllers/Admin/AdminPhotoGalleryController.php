<?php

// Controller admin untuk mengelola galeri foto.
//
// Mengatur upload, penyimpanan, update, dan penghapusan foto dalam galeri.
// Menangani juga penghapusan file fisik dari storage ketika dihapus.
// Komentar menggunakan Bahasa Indonesia.
//
// @package App\Http\Controllers\Admin
namespace App\Http\Controllers\Admin;

use App\Models\PhotoGallery;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminPhotoGalleryController
{
    // Tampilkan daftar foto di area admin.
    public function index(): View
    {
        $photos = PhotoGallery::paginate(10);
        return view('admin.gallery.index', compact('photos'));
    }

    // Tampilkan form untuk menambah foto baru.
    public function create(): View
    {
        return view('admin.gallery.create');
    }

    // Simpan foto baru ke storage dan database.
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'photographer_name' => 'nullable|string',
            'location' => 'nullable|string',
            'taken_date' => 'nullable|date_format:Y-m-d H:i',
            'image' => 'required|image|max:5120',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('photo_galleries', 'public');
            $validated['image_path'] = $path;
            $validated['thumbnail_path'] = $path;
        }

        unset($validated['image']);

        PhotoGallery::create($validated);

        return redirect('/admin/gallery')->with('success', 'Foto berhasil ditambahkan');
    }

    // Tampilkan form edit untuk foto tertentu.
    public function edit(PhotoGallery $photo): View
    {
        return view('admin.gallery.edit', compact('photo'));
    }

    // Perbarui metadata foto dan ganti file jika ada upload baru.
    public function update(Request $request, PhotoGallery $photo): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'photographer_name' => 'nullable|string',
            'location' => 'nullable|string',
            'taken_date' => 'nullable|date_format:Y-m-d H:i',
            'image' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('image')) {
            // delete old stored file if it exists
            if ($photo->image_path) {
                Storage::disk('public')->delete($photo->image_path);
            }
            $path = $request->file('image')->store('photo_galleries', 'public');
            $validated['image_path'] = $path;
            $validated['thumbnail_path'] = $path;
        }

        unset($validated['image']);

        $photo->update($validated);

        return redirect('/admin/gallery')->with('success', 'Foto berhasil diubah');
    }

    // Hapus foto dan file terkait dari storage.
    public function destroy(PhotoGallery $photo): RedirectResponse
    {
        try {
            // Delete image file from storage if it exists
            if ($photo->image_path && !Str::startsWith($photo->image_path, ['http://', 'https://'])) {
                Storage::disk('public')->delete($photo->image_path);
            }
            
            $photo->delete();
            return redirect('/admin/gallery')->with('success', 'Foto berhasil dihapus');
        } catch (\Exception $e) {
            return redirect('/admin/gallery')->with('error', 'Gagal menghapus foto: ' . $e->getMessage());
        }
    }
}

<?php

// Controller admin untuk mengelola event budaya (CulturalEvent).
//
// Menyediakan operasi CRUD serta pengelolaan highlights dan unggah gambar.
// Komentar ditulis dalam Bahasa Indonesia.
//
// @package App\Http\Controllers\Admin
namespace App\Http\Controllers\Admin;

use App\Models\CulturalEvent;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminCulturalEventController
{
    // Tampilkan daftar event untuk admin.
    public function index(): View
    {
        $events = CulturalEvent::paginate(10);
        return view('admin.events.index', compact('events'));
    }

    // Tampilkan form pembuatan event baru.
    public function create(): View
    {
        return view('admin.events.create');
    }

    // Simpan event baru setelah validasi. Proses slug unik dan highlights.
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'event_date' => 'required|date_format:Y-m-d\TH:i',
            'end_date' => 'nullable|date_format:Y-m-d\TH:i',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'entry_price' => 'required|numeric|min:0',
            'organizer' => 'nullable|string',
            'contact' => 'nullable|string',
            'image' => 'required|image|max:5120',
            'highlights_text' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        
        // Handle duplicate slugs by appending a number
        $baseSlug = $validated['slug'];
        $counter = 1;
        while (CulturalEvent::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $baseSlug . '-' . $counter;
            $counter++;
        }
        
        if (!empty($validated['highlights_text'])) {
            $highlights = array_map('trim', explode(',', $validated['highlights_text']));
            $validated['highlights'] = $highlights;
        } else {
            $validated['highlights'] = [];
        }
        
        unset($validated['highlights_text']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('images/events', 'public');
        }

        CulturalEvent::create($validated);

        return redirect('/admin/events')->with('success', 'Event budaya berhasil ditambahkan');
    }

    // Tampilkan form edit untuk event tertentu.
    public function edit(CulturalEvent $event): View
    {
        return view('admin.events.edit', compact('event'));
    }

    // Perbarui event setelah validasi; hapus gambar lama jika diganti.
    public function update(Request $request, CulturalEvent $event): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'event_date' => 'required|date_format:Y-m-d\TH:i',
            'end_date' => 'nullable|date_format:Y-m-d\TH:i',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'entry_price' => 'required|numeric|min:0',
            'organizer' => 'nullable|string',
            'contact' => 'nullable|string',
            'image' => 'nullable|image|max:5120',
            'highlights_text' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        
        // Handle duplicate slugs by appending a number (exclude current event)
        $baseSlug = $validated['slug'];
        $counter = 1;
        while (CulturalEvent::where('slug', $validated['slug'])->where('id', '!=', $event->id)->exists()) {
            $validated['slug'] = $baseSlug . '-' . $counter;
            $counter++;
        }
        
        if (!empty($validated['highlights_text'])) {
            $highlights = array_map('trim', explode(',', $validated['highlights_text']));
            $validated['highlights'] = $highlights;
        } else {
            $validated['highlights'] = [];
        }
        
        unset($validated['highlights_text']);

        if ($request->hasFile('image')) {
            if ($event->image && ! Str::startsWith($event->image, ['http://', 'https://'])) {
                Storage::disk('public')->delete($event->image);
            }
            $validated['image'] = $request->file('image')->store('images/events', 'public');
        }

        $event->update($validated);

        return redirect('/admin/events')->with('success', 'Event budaya berhasil diubah');
    }

    // Hapus event budaya.
    public function destroy(CulturalEvent $event): RedirectResponse
    {
        $event->delete();
        return redirect('/admin/events')->with('success', 'Event budaya berhasil dihapus');
    }
}

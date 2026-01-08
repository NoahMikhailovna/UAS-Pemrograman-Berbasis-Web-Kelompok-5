<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TourismPackage extends Model
{
    // Model: TourismPackage
    // - Menyimpan paket wisata: name, slug, itinerary, duration_days, price, included_items, not_included_items, image
    // - Casts: price decimal, start_date/end_date date, included_items/not_included_items arrays

    protected $fillable = [
        'name',
        'slug',
        'description',
        'itinerary',
        'duration_days',
        'price',
        'max_participants',
        'current_participants',
        'difficulty_level',
        'start_date',
        'end_date',
        'included_items',
        'not_included_items',
        'guide_name',
        'image',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'included_items' => 'array',
        'not_included_items' => 'array',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function getImageUrlAttribute(): ?string
    {
        // Jika gambar disimpan secara lokal, gunakan Storage untuk menghasilkan URL
        if (! $this->image) {
            return null;
        }

        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        return Storage::url($this->image);
    }
}

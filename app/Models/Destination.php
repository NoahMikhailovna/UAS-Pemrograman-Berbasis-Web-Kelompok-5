<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Destination extends Model
{
    // Model: Destination
    // - Menyimpan informasi destinasi wisata.
    // - Atribut penting: name, slug, description, category, location, latitude, longitude, rating, visit_count, image
    // - Casts: latitude/longitude sebagai decimal, rating sebagai decimal

    protected $fillable = [
        'name',
        'slug',
        'description',
        'category',
        'location',
        'latitude',
        'longitude',
        'rating',
        'visit_count',
        'is_featured',
        'image',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'rating' => 'decimal:2',
        'is_featured' => 'boolean',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function getImageUrlAttribute(): ?string
    {
        // Jika kolom image berisi URL penuh (http/https) kembalikan langsung,
        // jika tidak, gunakan Storage untuk menghasilkan URL publik.
        if (! $this->image) {
            return null;
        }

        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        return Storage::url($this->image);
    }
}

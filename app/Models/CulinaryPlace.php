<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CulinaryPlace extends Model
{
    // Model: CulinaryPlace
    // - Menyimpan informasi tempat makan/kuliner
    // - Atribut penting: name, slug, description, location, specialty_menu (array), average_price, operating_hours, image
    // - Casts: latitude/longitude decimal, rating decimal, specialty_menu array

    protected $fillable = [
        'name',
        'slug',
        'description',
        'location',
        'latitude',
        'longitude',
        'rating',
        'specialty_menu',
        'average_price',
        'operating_hours',
        'phone',
        'email',
        'image',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'rating' => 'decimal:2',
        'specialty_menu' => 'array',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function getImageUrlAttribute(): ?string
    {
        // Kembalikan URL gambar; jika kolom image berisi external URL, pakai langsung
        if (! $this->image) {
            return null;
        }

        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        return Storage::url($this->image);
    }
}

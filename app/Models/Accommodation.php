<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Accommodation extends Model
{
    // Model: Accommodation
    // - Menyimpan data penginapan (hotel/villa/etc)
    // - Atribut penting: name, slug, hotel_type, location, latitude, longitude, star_rating, price_per_night, amenities, image
    // - Casts: latitude/longitude decimal, amenities array

    protected $fillable = [
        'name',
        'slug',
        'description',
        'hotel_type',
        'location',
        'latitude',
        'longitude',
        'star_rating',
        'price_per_night',
        'total_rooms',
        'available_rooms',
        'is_featured',
        'amenities',
        'phone',
        'email',
        'website',
        'image',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'amenities' => 'array',
        'is_featured' => 'boolean',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function getImageUrlAttribute(): ?string
    {
        // Menghasilkan URL gambar; mendukung path lokal dan absolute URL
        if (! $this->image) {
            return null;
        }

        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        return Storage::url($this->image);
    }
}

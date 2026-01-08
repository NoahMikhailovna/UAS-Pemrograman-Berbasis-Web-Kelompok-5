<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Souvenir extends Model
{
    // Model: Souvenir
    // - Menyimpan data oleh-oleh: name, slug, category, price, stock, rating, materials (array), image
    // - Casts: price/rating decimal, materials array

    protected $fillable = [
        'name',
        'slug',
        'description',
        'category',
        'price',
        'stock',
        'rating',
        'craftsman_name',
        'origin_location',
        'materials',
        'image',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'rating' => 'decimal:2',
        'materials' => 'array',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function getImageUrlAttribute(): ?string
    {
        // Mendukung path lokal dan external; gunakan Storage untuk path lokal
        if (! $this->image) {
            return null;
        }

        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        return Storage::url($this->image);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CulturalEvent extends Model
{
    // Model: CulturalEvent
    // - Menyimpan data event budaya: name, slug, event_date, end_date, location, entry_price, highlights (array), organizer, contact, image
    // - Casts: event_date/end_date datetime, latitude/longitude decimal, entry_price decimal, highlights array

    protected $fillable = [
        'name',
        'slug',
        'description',
        'location',
        'event_date',
        'end_date',
        'latitude',
        'longitude',
        'entry_price',
        'highlights',
        'organizer',
        'contact',
        'image',
    ];

    protected $casts = [
        'event_date' => 'datetime',
        'end_date' => 'datetime',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'entry_price' => 'decimal:2',
        'highlights' => 'array',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function getImageUrlAttribute(): ?string
    {
        // Jika ada gambar yang diupload, kembalikan URL publiknya
        if (! $this->image) {
            return null;
        }

        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        return Storage::url($this->image);
    }
}

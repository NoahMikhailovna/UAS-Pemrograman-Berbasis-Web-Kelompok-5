<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PhotoGallery extends Model
{
    // Model: PhotoGallery
    // - Menyimpan foto untuk galeri: title, description, photographer_name, taken_date, likes, image_path
    // - Relasi: belongsTo User
    // - Casts: taken_date datetime

    protected $fillable = [
        'title',
        'description',
        'photographer_name',
        'location',
        'taken_date',
        'likes',
        'user_id',
        'image_path',
        'thumbnail_path',
    ];

    protected $casts = [
        'taken_date' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    public function getImageUrlAttribute(): ?string
    {
        // Kembalikan URL file yang tersimpan secara publik jika tersedia
        if (! $this->image_path) {
            return null;
        }

        if (Str::startsWith($this->image_path, ['http://', 'https://'])) {
            return $this->image_path;
        }

        return Storage::url($this->image_path);
    }

}

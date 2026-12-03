<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryAlbum extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'cover_image', 'images', 'is_published', 'display_order'];

    protected $casts = ['images' => 'array', 'is_published' => 'boolean', 'display_order' => 'integer'];

    public function getCoverImageUrlAttribute(): ?string
    {
        $path = $this->cover_image ?: ($this->images[0] ?? null);

        if (blank($path)) {
            return null;
        }

        return str_starts_with($path, 'http') ? $path : asset('storage/' . $path);
    }

    public function imageUrls(): array
    {
        return collect($this->images ?? [])
            ->map(fn (string $path): string => str_starts_with($path, 'http') ? $path : asset('storage/' . $path))
            ->all();
    }
}

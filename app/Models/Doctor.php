<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Doctor extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_available_for_booking' => 'boolean',
        'expertise_areas' => 'array',
        'education_training' => 'array',
        'awards_recognitions' => 'array',
        'opd_days' => 'array',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Present doctor titles consistently across public and administrative views.
     */
    public function getNameAttribute(?string $value): string
    {
        $name = trim((string) $value);

        return preg_replace('/^Dr\.?\s*/i', 'Dr. ', $name) ?? $name;
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->card_name;
    }

    /**
     * A compact name for doctor cards, without a clinical designation prefix.
     */
    public function getCardNameAttribute(): string
    {
        $name = trim($this->name);
        $prefixes = array_filter([
            'Senior Consultant',
            'Consultant Surgeon',
            'Consultant Physician',
            'Consultant',
        ]);

        foreach ($prefixes as $prefix) {
            $name = preg_replace('/^' . preg_quote($prefix, '/') . '\\s+/i', '', $name) ?? $name;
        }

        return $name;
    }

    /**
     * SEO Title fallback
     */
    public function getSeoTitleAttribute(): string
    {
        return $this->meta_title ?: "{$this->name} - {$this->specialty} | Lumbini Health Care Center, Bhairahawa";
    }

    /**
     * SEO Description fallback
     */
    public function getSeoDescriptionAttribute(): string
    {
        if ($this->meta_description) {
            return $this->meta_description;
        }

        $bio = $this->bio ? strip_tags($this->bio) : '';
        return "Book appointment with {$this->name}, {$this->specialty} at Lumbini Health Care Center, Bhairahawa. {$bio}";
    }

    /**
     * Featured Profile Image URL fallback
     */
    public function getProfileImageUrlAttribute(): string
    {
        if (!empty($this->image_url)) {
            if (str_starts_with($this->image_url, 'http')) {
                return $this->image_url;
            }

            if (Storage::disk('public')->exists($this->image_url)) {
                return asset('storage/' . $this->image_url);
            }
        }

        return 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=600&q=80';
    }

    /**
     * Social OG Image URL fallback
     */
    public function getOgImageUrlAttribute(): string
    {
        if (!empty($this->og_image)) {
            return str_starts_with($this->og_image, 'http') ? $this->og_image : asset('storage/' . $this->og_image);
        }

        return $this->profile_image_url;
    }
}

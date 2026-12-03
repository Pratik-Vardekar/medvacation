<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeSectionItem extends Model
{
    public const SECTION_TRAVEL_SLIDE = 'travel_slide';
    public const SECTION_EXPERIENCE_CARD = 'experience_card';
    public const SECTION_WHY_FEATURE = 'why_feature';
    public const SECTION_EMERGENCY_FEATURE = 'emergency_feature';
    public const SECTION_ADVANTAGE_FEATURE = 'advantage_feature';

    protected $fillable = [
        'section_type',
        'title',
        'description',
        'image',
        'link',
        'badge_text',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Resolve item image or icon URL with graceful fallback.
     */
    public function getImageUrlAttribute(): string
    {
        if (empty($this->image)) {
            return asset('frontend/images/icons/care.png');
        }

        $raw = ltrim($this->image, '/');
        $clean = preg_replace('#^public/#', '', $raw);

        if (file_exists(public_path($clean)) || file_exists(base_path($clean))) {
            return asset($clean);
        }

        if (file_exists(public_path($raw))) {
            return asset($raw);
        }

        return asset($clean);
    }
}

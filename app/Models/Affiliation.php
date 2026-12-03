<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Affiliation extends Model
{
    protected $fillable = [
        'sr_no',
        'title',
        'image',
        'layout_size',
        'is_active',
    ];

    protected $casts = [
        'sr_no' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Resolve full image URL handling public, double-public, and root paths.
     */
    public function getImageUrlAttribute(): string
    {
        if (empty($this->image)) {
            return asset('frontend/images/affiliations/10.jpeg');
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

    /**
     * CSS class matching masonry grid size on frontend.
     */
    public function getSizeClassAttribute(): string
    {
        return match ($this->layout_size) {
            'large' => 'affiliation-item-large',
            'wide' => 'affiliation-item-wide',
            default => '',
        };
    }
}

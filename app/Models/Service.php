<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'sr_no',
        'title',
        'description',
        'image',
        'link',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Resolve service image URL with fallback to default asset.
     */
    public function getImageUrlAttribute(): string
    {
        if (empty($this->image)) {
            return asset('frontend/images/services/medical-tourism.jpg');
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

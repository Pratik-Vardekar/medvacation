<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    protected $fillable = [
        'title',
        'description',
        'icon',
        'sr_no',
    ];

    /**
     * Accessor for icon URL with intelligent path detection and fallback.
     */
    public function getIconUrlAttribute()
    {
        if (empty($this->icon)) {
            return asset('frontend/images/icons/care.png');
        }

        $raw = ltrim($this->icon, '/');
        $clean = preg_replace('#^public/#', '', $raw);

        // Check if icon exists in public/
        if (file_exists(public_path($clean))) {
            return asset($clean);
        }

        // Check if icon exists in public/public/
        if (file_exists(public_path($raw))) {
            return asset($raw);
        }

        // Check if icon exists in root
        if (file_exists(base_path($clean))) {
            return asset($clean);
        }

        // If it starts with frontend/ or uploads/, asset() can resolve it directly
        return asset($clean);
    }
}

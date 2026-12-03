<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory;

    // Table name (optional, Laravel auto-detects)
    protected $table = 'sliders';

    // Fillable fields
    protected $fillable = [
        'sr_no',
        'image',
        'bg_image',
        'title',
        'subtitle',
        'description',
        'btn_text_1',
        'btn_url_1',
        'btn_text_2',
        'btn_url_2',
    ];

    // Casts (optional but good practice)
    protected $casts = [
        'sr_no' => 'integer',
    ];

    /**
     * Shared path resolver handling standard, double-public, and root paths.
     */
    private function resolveImageUrl(?string $value, string $default): string
    {
        if (empty($value)) {
            return asset($default);
        }

        $raw = ltrim($value, '/');
        $clean = preg_replace('#^public/#', '', $raw);

        if (file_exists(public_path($clean))) {
            return asset($clean);
        }

        if (file_exists(public_path($raw))) {
            return asset($raw);
        }

        if (file_exists(base_path($clean))) {
            return asset($clean);
        }

        return asset($clean);
    }

    /**
     * Accessor for full foreground banner image URL.
     */
    public function getImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->image, 'frontend/images/banner.jpg');
    }

    /**
     * Accessor for hero section background image URL.
     */
    public function getBgImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->bg_image ?? null, 'frontend/images/banner-bg.jpg');
    }
}

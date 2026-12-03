<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomePageSetting extends Model
{
    protected $fillable = [
        'travel_title',
        'travel_bg_image',
        'experience_bg_image',
        'why_subtitle',
        'why_title',
        'emergency_title',
        'emergency_phone_1',
        'emergency_phone_2',
        'emergency_description',
        'emergency_btn_1_text',
        'emergency_btn_1_url',
        'emergency_btn_2_text',
        'emergency_btn_2_url',
        'emergency_image',
        'emergency_image_title',
        'services_bg_title',
        'services_title',
        'services_btn_text',
        'services_btn_url',
        'advantage_title',
        'advantage_subtitle',
        'advantage_image',
        'advantage_image_title',
        'advantage_btn_text',
        'advantage_btn_url',
        'testimonial_label',
        'testimonial_title',
        'testimonial_btn_text',
        'testimonial_btn_url',
    ];

    /**
     * Shared image path resolver with default fallback.
     */
    public function resolveImageUrl(?string $value, string $default): string
    {
        if (empty($value)) {
            return asset($default);
        }

        $raw = ltrim($value, '/');
        $clean = preg_replace('#^public/#', '', $raw);

        if (file_exists(public_path($clean)) || file_exists(base_path($clean))) {
            return asset($clean);
        }

        if (file_exists(public_path($raw))) {
            return asset($raw);
        }

        return asset($clean);
    }

    public function getTravelBgImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->travel_bg_image, 'frontend/images/travel-experience.jpg');
    }

    public function getExperienceBgImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->experience_bg_image, 'frontend/images/why-us-bg.jpg');
    }

    public function getEmergencyImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->emergency_image, 'frontend/images/emergency-doctor.jpg');
    }

    public function getAdvantageImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->advantage_image, 'frontend/images/advantage-doctor.jpg');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutPage extends Model
{
    protected $fillable = [
        // SEO Settings
        'meta_title',
        'meta_description',

        // Section 1: About MedVacation
        'about_subtitle',
        'main_title',
        'about_image',
        'home_about_image',
        'about_description_1',
        'about_description_2',
        'about_description_3',

        // Experience Badge & Action Button
        'experience_years',
        'experience_badge_text',
        'about_btn_text',
        'about_btn_link',

        // Homepage Stats Section
        'stat_1_number',
        'stat_1_suffix',
        'stat_1_label',
        'stat_2_number',
        'stat_2_suffix',
        'stat_2_label',
        'stat_3_number',
        'stat_3_suffix',
        'stat_3_label',
        'stat_4_number',
        'stat_4_suffix',
        'stat_4_label',

        // Section 2: Vision & Mission
        'purpose_subtitle',
        'purpose_title',
        'vision',
        'mission',

        // Section 3: Meet Our Founders
        'founders_subtitle',
        'founders_title',
        'founders_description',
    ];

    public function founders()
    {
        return $this->hasMany(AboutFounder::class, 'about_page_id')
            ->orderBy('sort_order', 'asc');
    }

    /**
     * Get image URL for Homepage About Section (Globe / Healthcare illustration)
     */
    public function getHomeAboutImageUrlAttribute()
    {
        if (!empty($this->home_about_image)) {
            $path = ltrim($this->home_about_image, '/');
            if (file_exists(public_path($path))) {
                return asset($path);
            }
            return asset($this->home_about_image);
        }

        return asset('frontend/images/about-globe.png');
    }

    /**
     * Get image URL for About Us Page Section 1
     */
    public function getAboutImageUrlAttribute()
    {
        if (!empty($this->about_image)) {
            $path = ltrim($this->about_image, '/');
            if (file_exists(public_path($path))) {
                return asset($path);
            }
            return asset($this->about_image);
        }

        return asset('frontend/images/about-pg.jpg');
    }
}

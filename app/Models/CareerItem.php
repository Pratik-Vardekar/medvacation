<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerItem extends Model
{
    public const TYPE_JOB = 'job';
    public const TYPE_BENEFIT = 'benefit';

    protected $fillable = [
        'type',
        'sr_no',
        'title',
        'subtitle',
        'description',
        'image',
        'meta_label',
        'meta_text',
        'button_text',
        'apply_url',
        'is_active',
    ];

    protected $casts = [
        'sr_no'     => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Resolve job card image URL supporting external URLs and local uploads.
     */
    public function getImageUrlAttribute(): string
    {
        $val = trim((string) ($this->image ?? ''));
        if ($val === '') {
            return asset('frontend/images/banner.jpg');
        }

        if (str_starts_with($val, 'http://') || str_starts_with($val, 'https://')) {
            return $val;
        }

        $clean = ltrim($val, '/');
        if (file_exists(public_path($clean)) || file_exists(base_path($clean))) {
            return asset($clean);
        }

        return asset($clean);
    }

    /**
     * Return zero-padded 2-digit serial number (e.g. 01, 02).
     */
    public function getFormattedNumberAttribute(): string
    {
        return str_pad((string) max(1, (int) $this->sr_no), 2, '0', STR_PAD_LEFT);
    }

    /**
     * Resolve Apply Now link (custom URL or mailto with job title subject).
     */
    public function resolveApplyUrl(?string $defaultEmail = 'info@medvacations.care'): string
    {
        $custom = trim((string) ($this->apply_url ?? ''));
        if ($custom !== '') {
            return $custom;
        }

        $email = trim((string) ($defaultEmail ?: 'info@medvacations.care'));
        return 'mailto:' . $email . '?subject=' . rawurlencode('Application - ' . $this->title);
    }
}

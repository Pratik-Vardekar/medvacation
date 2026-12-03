<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactDetail extends Model
{
    protected $fillable = [
        'phone',
        'secondary_phone',
        'email',
        'secondary_email',
        'address',
        'facebook',
        'instagram',
        'youtube',
        'linkedin',
        'twitter',
        'newsletter_title',
        'footer_logo',
        'footer_phone',
        'footer_email',
        'footer_address',
        'map_url',
    ];

    /**
     * Get the footer logo URL with fallback to default white logo.
     */
    public function getFooterLogoUrlAttribute(): string
    {
        if (!empty($this->footer_logo)) {
            $path = ltrim($this->footer_logo, '/');
            if (file_exists(public_path($path)) || file_exists(base_path($path))) {
                return asset($path);
            }
            return asset($this->footer_logo);
        }

        return asset('frontend/images/logo-white.png');
    }

    /**
     * Split a comma- or pipe-delimited string into a clean list.
     *
     * @return array<int, string>
     */
    protected function splitDelimited(?string $value): array
    {
        if (empty($value)) {
            return [];
        }

        $items = [];
        foreach (preg_split('/\s*[|,]\s*/', trim($value)) as $part) {
            $part = trim($part);
            if ($part !== '') {
                $items[] = $part;
            }
        }

        return $items;
    }

    /**
     * Return Contact Us page phone numbers.
     *
     * @return array<int, string>
     */
    public function getPhoneListAttribute(): array
    {
        $phones = $this->splitDelimited($this->phone);

        if (!empty($this->secondary_phone)) {
            $secondary = trim($this->secondary_phone);
            if ($secondary !== '' && !in_array($secondary, $phones, true)) {
                $phones[] = $secondary;
            }
        }

        return $phones;
    }

    /**
     * Return Footer phone numbers (prefers footer_phone, falls back to phone_list).
     *
     * @return array<int, string>
     */
    public function getFooterPhoneListAttribute(): array
    {
        $footerPhones = $this->splitDelimited($this->footer_phone);

        return !empty($footerPhones) ? $footerPhones : $this->phone_list;
    }

    /**
     * Return Footer email addresses (prefers footer_email, falls back to primary/secondary email).
     *
     * @return array<int, string>
     */
    public function getFooterEmailListAttribute(): array
    {
        $footerEmails = $this->splitDelimited($this->footer_email);
        if (!empty($footerEmails)) {
            return $footerEmails;
        }

        return array_values(array_filter([$this->email, $this->secondary_email]));
    }

    /**
     * Return Footer location text (prefers footer_address, falls back to address).
     */
    public function getResolvedFooterAddressAttribute(): ?string
    {
        $footerAddr = trim((string) ($this->footer_address ?? ''));
        if ($footerAddr !== '') {
            return $this->footer_address;
        }

        return $this->address;
    }

    /**
     * Return active social links configured for the footer.
     *
     * @return array<int, array{url: string, label: string, icon: string}>
     */
    public function getSocialLinksAttribute(): array
    {
        $map = [
            'linkedin'  => ['label' => 'LinkedIn', 'icon' => 'fa-brands fa-linkedin-in'],
            'twitter'   => ['label' => 'X', 'icon' => 'fa-brands fa-x-twitter'],
            'facebook'  => ['label' => 'Facebook', 'icon' => 'fa-brands fa-facebook-f'],
            'instagram' => ['label' => 'Instagram', 'icon' => 'fa-brands fa-instagram'],
            'youtube'   => ['label' => 'YouTube', 'icon' => 'fa-brands fa-youtube'],
        ];

        $links = [];
        foreach ($map as $field => $meta) {
            $value = trim((string) ($this->{$field} ?? ''));
            if ($value !== '' && $value !== '#') {
                $links[] = [
                    'url'   => $value,
                    'label' => $meta['label'],
                    'icon'  => $meta['icon'],
                ];
            }
        }

        return $links;
    }
}

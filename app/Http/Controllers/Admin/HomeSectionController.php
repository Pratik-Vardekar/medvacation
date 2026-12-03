<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutPage;
use App\Models\Feature;
use App\Models\HomePageSetting;
use App\Models\HomeSectionItem;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;

class HomeSectionController extends Controller
{
    /**
     * Seed initial content matching the frontend defaults when tables are empty.
     */
    public static function seedDefaults(): void
    {
        try {
            if (!Schema::hasTable('home_page_settings') || !Schema::hasTable('home_section_items')) {
                return;
            }

            if (HomePageSetting::count() === 0) {
                HomePageSetting::create([
                    'travel_title' => 'We Provide Tailored Medical &<br />Travel Experiences',
                    'travel_bg_image' => 'frontend/images/travel-experience.jpg',
                    'experience_bg_image' => 'frontend/images/why-us-bg.jpg',
                    'why_subtitle' => 'WHY CHOOSE US',
                    'why_title' => "Trusted Expertise.<br />\nPersonalized Care.<br />\nExceptional Outcomes.",
                    'emergency_title' => 'Need Emergency<br /><span class="italic-heading curtainLeft reveal-left">medical care?</span>',
                    'emergency_phone_1' => '+91 7208605067',
                    'emergency_phone_2' => '+91 7021562437',
                    'emergency_description' => 'We provide immediate, expert medical assistance 24/7 to ensure your health and safety.',
                    'emergency_btn_1_text' => 'Connect Us',
                    'emergency_btn_1_url' => 'tel:+917208605067',
                    'emergency_btn_2_text' => 'Explore More',
                    'emergency_btn_2_url' => '/contact',
                    'emergency_image' => 'frontend/images/emergency-doctor.jpg',
                    'emergency_image_title' => '<span class="italic-heading curtainLeft reveal-left">Healing</span> Beyond Borders.',
                    'services_bg_title' => 'Services',
                    'services_title' => 'Comprehensive Care, Tailored for <span>Every Patient.</span>',
                    'services_btn_text' => 'Explore All',
                    'services_btn_url' => '/services',
                    'advantage_title' => 'The Med Vacation <span class="italic-heading curtainLeft reveal-left">Advantage</span>',
                    'advantage_subtitle' => 'Six reasons patients across the world trust us for their healthcare journey.',
                    'advantage_image' => 'frontend/images/advantage-doctor.jpg',
                    'advantage_image_title' => '<span>Healing Beyond</span> <br />Treatment',
                    'advantage_btn_text' => 'Book Now',
                    'advantage_btn_url' => '/contact',
                    'testimonial_label' => 'TESTIMONIAL',
                    'testimonial_title' => "Real experiences.<br />\nTrusted care. Lasting recovery.",
                    'testimonial_btn_text' => 'Read all Stories',
                    'testimonial_btn_url' => '/testimonials',
                ]);
            }

            if (HomeSectionItem::count() === 0) {
                $defaultItems = [
                    // Travel Text Slides
                    [
                        'section_type' => HomeSectionItem::SECTION_TRAVEL_SLIDE,
                        'title' => 'Slide 1',
                        'description' => 'MED VACATION is dedicated to offering personalized healthcare and travel services for a seamless and meaningful journey.',
                        'sort_order' => 1,
                    ],
                    [
                        'section_type' => HomeSectionItem::SECTION_TRAVEL_SLIDE,
                        'title' => 'Slide 2',
                        'description' => 'We connect international patients with trusted doctors and leading healthcare facilities across India.',
                        'sort_order' => 2,
                    ],
                    [
                        'section_type' => HomeSectionItem::SECTION_TRAVEL_SLIDE,
                        'title' => 'Slide 3',
                        'description' => 'From treatment coordination to travel arrangements, we make your healthcare journey simple and comfortable.',
                        'sort_order' => 3,
                    ],
                    [
                        'section_type' => HomeSectionItem::SECTION_TRAVEL_SLIDE,
                        'title' => 'Slide 4',
                        'description' => 'Our team provides personalized support throughout your medical journey, from consultation to post-treatment care.',
                        'sort_order' => 4,
                    ],

                    // Experience Cards
                    [
                        'section_type' => HomeSectionItem::SECTION_EXPERIENCE_CARD,
                        'title' => 'Personalized Treatment<br />Plans',
                        'description' => 'Receive customized medical plans tailored to your health needs, preferences, and medical history.',
                        'image' => 'frontend/images/experience/personalized-treatment.jpg',
                        'link' => '/personalized-treatment',
                        'sort_order' => 1,
                    ],
                    [
                        'section_type' => HomeSectionItem::SECTION_EXPERIENCE_CARD,
                        'title' => 'Customizable Travel<br />Packages',
                        'description' => 'Flexible travel arrangements to suit client requirements.',
                        'image' => 'frontend/images/experience/travel-packages.jpg',
                        'link' => '/services',
                        'sort_order' => 2,
                    ],
                    [
                        'section_type' => HomeSectionItem::SECTION_EXPERIENCE_CARD,
                        'title' => 'Cultural Immersion<br />Programs',
                        'description' => 'Unique local experiences, such as cooking classes, local tours, and cultural events.',
                        'image' => 'frontend/images/experience/cultural-immersion.jpg',
                        'link' => '/cultural-immersion',
                        'sort_order' => 3,
                    ],
                    [
                        'section_type' => HomeSectionItem::SECTION_EXPERIENCE_CARD,
                        'title' => 'Dedicated Case<br />Managers',
                        'description' => 'Assigned case managers for personalized support throughout the journey.',
                        'image' => 'frontend/images/experience/case-manager.jpg',
                        'link' => '/case-managers',
                        'sort_order' => 4,
                    ],

                    // Why Choose Us Features (7)
                    [
                        'section_type' => HomeSectionItem::SECTION_WHY_FEATURE,
                        'title' => 'Expertise',
                        'description' => 'Our team has extensive experience in medical tourism, ensuring seamless coordination and exceptional care.',
                        'image' => 'frontend/images/icons/expertise.png',
                        'sort_order' => 1,
                    ],
                    [
                        'section_type' => HomeSectionItem::SECTION_WHY_FEATURE,
                        'title' => 'Trusted Network',
                        'description' => "We've established partnerships with top medical facilities and specialists, guaranteeing high-quality treatment.",
                        'image' => 'frontend/images/icons/trusted.png',
                        'sort_order' => 2,
                    ],
                    [
                        'section_type' => HomeSectionItem::SECTION_WHY_FEATURE,
                        'title' => 'Personalized approach',
                        'description' => "We tailor our services to meet each client's unique needs and preferences.",
                        'image' => 'frontend/images/icons/personalized.png',
                        'sort_order' => 3,
                    ],
                    [
                        'section_type' => HomeSectionItem::SECTION_WHY_FEATURE,
                        'title' => 'Comprehensive support',
                        'description' => "Our dedicated team handles every aspect of the client's journey, providing peace of mind.",
                        'image' => 'frontend/images/icons/comprehensive.png',
                        'sort_order' => 4,
                    ],
                    [
                        'section_type' => HomeSectionItem::SECTION_WHY_FEATURE,
                        'title' => 'Memorable Experiences',
                        'description' => 'We curate unforgettable experiences, blending medical care with cultural immersion and exploration.',
                        'image' => 'frontend/images/icons/memorable.png',
                        'sort_order' => 5,
                    ],
                    [
                        'section_type' => HomeSectionItem::SECTION_WHY_FEATURE,
                        'title' => 'Proven Results',
                        'description' => 'Our success stories and satisfied clients speak to our commitment to excellence.',
                        'image' => 'frontend/images/icons/proven.png',
                        'sort_order' => 6,
                    ],
                    [
                        'section_type' => HomeSectionItem::SECTION_WHY_FEATURE,
                        'title' => 'Compassionate Care',
                        'description' => "We prioritize our clients' well-being, providing emotional support and empathy.",
                        'image' => 'frontend/images/icons/compassionate.png',
                        'sort_order' => 7,
                    ],

                    // Emergency Bottom Features (4)
                    [
                        'section_type' => HomeSectionItem::SECTION_EMERGENCY_FEATURE,
                        'title' => '24/7 Support',
                        'description' => 'Round-the-clock medical assistance whenever you need it.',
                        'image' => 'frontend/images/icons/24.png',
                        'badge_text' => '24/7',
                        'sort_order' => 1,
                    ],
                    [
                        'section_type' => HomeSectionItem::SECTION_EMERGENCY_FEATURE,
                        'title' => 'Expert Care',
                        'description' => 'Access experienced doctors and trusted healthcare specialists.',
                        'image' => 'frontend/images/icons/expert.png',
                        'sort_order' => 2,
                    ],
                    [
                        'section_type' => HomeSectionItem::SECTION_EMERGENCY_FEATURE,
                        'title' => 'Global Assistance',
                        'description' => 'Supporting international patients from arrival to recovery.',
                        'image' => 'frontend/images/icons/global.png',
                        'sort_order' => 3,
                    ],
                    [
                        'section_type' => HomeSectionItem::SECTION_EMERGENCY_FEATURE,
                        'title' => 'Patient-First Care',
                        'description' => 'Your health, comfort, and safety are always our priority.',
                        'image' => 'frontend/images/icons/patient.png',
                        'sort_order' => 4,
                    ],

                    // Advantage Features (6)
                    [
                        'section_type' => HomeSectionItem::SECTION_ADVANTAGE_FEATURE,
                        'title' => 'Personalized Care',
                        'description' => 'Treatment plans tailored to your unique healthcare needs.',
                        'image' => 'frontend/images/icons/personalized-care.png',
                        'sort_order' => 1,
                    ],
                    [
                        'section_type' => HomeSectionItem::SECTION_ADVANTAGE_FEATURE,
                        'title' => 'Trusted Hospital<br />Network',
                        'description' => "Access India's leading hospitals and expert specialists.",
                        'image' => 'frontend/images/icons/thn.png',
                        'sort_order' => 2,
                    ],
                    [
                        'section_type' => HomeSectionItem::SECTION_ADVANTAGE_FEATURE,
                        'title' => 'End-to-End Support',
                        'description' => 'From consultation to recovery, we manage every step.',
                        'image' => 'frontend/images/icons/endt-n.png',
                        'sort_order' => 3,
                    ],
                    [
                        'section_type' => HomeSectionItem::SECTION_ADVANTAGE_FEATURE,
                        'title' => 'Holistic Support',
                        'description' => 'Medical, travel, and emotional care under one roof.',
                        'image' => 'frontend/images/icons/holistic.png',
                        'sort_order' => 4,
                    ],
                    [
                        'section_type' => HomeSectionItem::SECTION_ADVANTAGE_FEATURE,
                        'title' => 'Transparent<br />Guidance',
                        'description' => 'Clear communication and trusted support throughout your journey.',
                        'image' => 'frontend/images/icons/transparent.png',
                        'sort_order' => 5,
                    ],
                    [
                        'section_type' => HomeSectionItem::SECTION_ADVANTAGE_FEATURE,
                        'title' => 'Quality<br />assurance',
                        'description' => 'We maintain rigorous quality standards, ensuring exceptional care and service.',
                        'image' => 'frontend/images/icons/quality.png',
                        'sort_order' => 6,
                    ],
                ];

                foreach ($defaultItems as $item) {
                    HomeSectionItem::create($item);
                }
            }
        } catch (\Throwable $e) {
            // Silently continue if DB is unreachable
        }
    }

    /**
     * Save uploaded file to both public/uploads/home and base_path/uploads/home.
     */
    protected function uploadImage(UploadedFile $file, string $prefix = 'home'): string
    {
        $publicDir = public_path('uploads/home');
        if (!file_exists($publicDir)) {
            @mkdir($publicDir, 0777, true);
        }

        $rootDir = base_path('uploads/home');
        if (!file_exists($rootDir)) {
            @mkdir($rootDir, 0777, true);
        }

        $filename = time() . '_' . $prefix . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($publicDir, $filename);
        @copy($publicDir . '/' . $filename, $rootDir . '/' . $filename);

        return 'uploads/home/' . $filename;
    }

    /**
     * Display tabbed editor for Homepage Sections.
     */
    public function edit(Request $request)
    {
        self::seedDefaults();
        FeatureCardController::seedDefaults();

        $setting = HomePageSetting::first() ?? new HomePageSetting();
        $about = AboutPage::first() ?? new AboutPage();
        $heroFeatures = Feature::orderBy('sr_no', 'asc')->get();

        $allItems = HomeSectionItem::orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();

        $travelSlides = $allItems->where('section_type', HomeSectionItem::SECTION_TRAVEL_SLIDE);
        $experienceCards = $allItems->where('section_type', HomeSectionItem::SECTION_EXPERIENCE_CARD);
        $whyFeatures = $allItems->where('section_type', HomeSectionItem::SECTION_WHY_FEATURE);
        $emergencyFeatures = $allItems->where('section_type', HomeSectionItem::SECTION_EMERGENCY_FEATURE);
        $advantageFeatures = $allItems->where('section_type', HomeSectionItem::SECTION_ADVANTAGE_FEATURE);

        $activeTab = session('active_tab', $request->query('tab', 'hero_features'));

        return view('admin.home-sections.edit', compact(
            'setting',
            'about',
            'heroFeatures',
            'travelSlides',
            'experienceCards',
            'whyFeatures',
            'emergencyFeatures',
            'advantageFeatures',
            'activeTab'
        ));
    }

    /**
     * Update general section settings and inline items.
     */
    public function update(Request $request)
    {
        self::seedDefaults();

        $setting = HomePageSetting::first() ?? new HomePageSetting();

        $request->validate([
            'travel_bg_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
            'experience_bg_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
            'emergency_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
            'advantage_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
            'home_about_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
            'hero_features.*.icon' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
        ]);

        $data = $request->only([
            'travel_title',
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
            'emergency_image_title',
            'services_bg_title',
            'services_title',
            'services_btn_text',
            'services_btn_url',
            'advantage_title',
            'advantage_subtitle',
            'advantage_image_title',
            'advantage_btn_text',
            'advantage_btn_url',
            'testimonial_label',
            'testimonial_title',
            'testimonial_btn_text',
            'testimonial_btn_url',
        ]);

        foreach (['travel_bg_image', 'experience_bg_image', 'emergency_image', 'advantage_image'] as $imageField) {
            if ($request->hasFile($imageField)) {
                $data[$imageField] = $this->uploadImage($request->file($imageField), $imageField);
            }
        }

        if ($setting->exists) {
            $setting->update($data);
        } else {
            $setting = HomePageSetting::create($data);
        }

        // Update existing section items
        if ($request->has('items') && is_array($request->items)) {
            foreach ($request->items as $id => $itemData) {
                $item = HomeSectionItem::find($id);
                if (!$item) {
                    continue;
                }

                $payload = [
                    'title' => $itemData['title'] ?? $item->title,
                    'description' => $itemData['description'] ?? $item->description,
                    'link' => $itemData['link'] ?? $item->link,
                    'badge_text' => $itemData['badge_text'] ?? $item->badge_text,
                    'sort_order' => isset($itemData['sort_order']) ? (int) $itemData['sort_order'] : $item->sort_order,
                    'is_active' => isset($itemData['is_active']) ? (bool) $itemData['is_active'] : true,
                ];

                if ($request->hasFile("items.{$id}.image")) {
                    $payload['image'] = $this->uploadImage($request->file("items.{$id}.image"), 'item_' . $id);
                }

                $item->update($payload);
            }
        }

        // Update Hero Features inline
        if ($request->has('hero_features') && is_array($request->hero_features)) {
            foreach ($request->hero_features as $id => $featureData) {
                $feature = Feature::find($id);
                if (!$feature) {
                    continue;
                }

                $fPayload = [
                    'title' => $featureData['title'] ?? $feature->title,
                    'description' => $featureData['description'] ?? $feature->description,
                    'sr_no' => isset($featureData['sr_no']) ? (int) $featureData['sr_no'] : $feature->sr_no,
                ];

                if ($request->hasFile("hero_features.{$id}.icon")) {
                    $file = $request->file("hero_features.{$id}.icon");
                    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $publicDir = public_path('uploads/feature-cards');
                    if (!file_exists($publicDir)) {
                        @mkdir($publicDir, 0777, true);
                    }
                    $file->move($publicDir, $filename);
                    $rootDir = base_path('uploads/feature-cards');
                    if (!file_exists($rootDir)) {
                        @mkdir($rootDir, 0777, true);
                    }
                    @copy($publicDir . '/' . $filename, $rootDir . '/' . $filename);
                    $fPayload['icon'] = 'uploads/feature-cards/' . $filename;
                }

                $feature->update($fPayload);
            }
        }

        // Update Homepage About & Stats (synced with AboutPage)
        if ($request->has('about') || $request->hasFile('home_about_image')) {
            $about = AboutPage::first() ?? new AboutPage();
            $aboutInput = $request->input('about', []);
            $allowedAboutFields = [
                'about_subtitle',
                'main_title',
                'about_description_1',
                'experience_years',
                'experience_badge_text',
                'about_btn_text',
                'about_btn_link',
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
            ];

            $aboutData = [];
            foreach ($allowedAboutFields as $col) {
                if (array_key_exists($col, $aboutInput) && Schema::hasColumn('about_pages', $col)) {
                    $aboutData[$col] = $aboutInput[$col];
                }
            }

            if ($request->hasFile('home_about_image') && Schema::hasColumn('about_pages', 'home_about_image')) {
                $img = $request->file('home_about_image');
                $imgName = time() . '_home_globe.' . $img->getClientOriginalExtension();
                $publicDir = public_path('uploads/about');
                if (!file_exists($publicDir)) {
                    @mkdir($publicDir, 0777, true);
                }
                $img->move($publicDir, $imgName);
                $rootDir = base_path('uploads/about');
                if (!file_exists($rootDir)) {
                    @mkdir($rootDir, 0777, true);
                }
                @copy($publicDir . '/' . $imgName, $rootDir . '/' . $imgName);
                $aboutData['home_about_image'] = 'uploads/about/' . $imgName;
            }

            if (!empty($aboutData)) {
                if ($about->exists) {
                    $about->update($aboutData);
                } else {
                    AboutPage::create($aboutData);
                }
            }
        }

        $activeTab = $request->input('active_tab', 'hero_features');

        return redirect()->route('admin.home-sections.edit')
            ->with('active_tab', $activeTab)
            ->with('success', 'Homepage sections updated successfully.');
    }

    /**
     * Store a new item for any section.
     */
    public function storeItem(Request $request)
    {
        self::seedDefaults();

        $request->validate([
            'section_type' => 'required|in:travel_slide,experience_card,why_feature,emergency_feature,advantage_feature',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'link' => 'nullable|string|max:255',
            'badge_text' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $this->uploadImage($request->file('image'), $request->section_type);
        }

        $nextOrder = (HomeSectionItem::where('section_type', $request->section_type)->max('sort_order') ?? 0) + 1;

        HomeSectionItem::create([
            'section_type' => $request->section_type,
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imagePath,
            'link' => $request->link,
            'badge_text' => $request->badge_text,
            'sort_order' => $request->input('sort_order') ?: $nextOrder,
            'is_active' => true,
        ]);

        return redirect()->route('admin.home-sections.edit')
            ->with('active_tab', $request->input('active_tab', 'travel'))
            ->with('success', 'New item added successfully.');
    }

    /**
     * Delete a home section item.
     */
    public function destroyItem(Request $request, $id)
    {
        self::seedDefaults();

        $item = HomeSectionItem::findOrFail($id);

        if ($item->image && str_starts_with($item->image, 'uploads/')) {
            @unlink(public_path($item->image));
            @unlink(base_path($item->image));
        }

        $item->delete();

        return redirect()->route('admin.home-sections.edit')
            ->with('active_tab', $request->input('active_tab', 'travel'))
            ->with('success', 'Item removed successfully.');
    }
}

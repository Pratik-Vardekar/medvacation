<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Admin\AboutPageController;
use App\Http\Controllers\Admin\AffiliationController;
use App\Http\Controllers\Admin\CareerController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\FeatureCardController;
use App\Http\Controllers\Admin\HomeSectionController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Controller;
use App\Models\AboutPage;
use App\Models\Affiliation;
use App\Models\CareerItem;
use App\Models\CareerPage;
use App\Models\Faq;
use App\Models\Feature;
use App\Models\HomePageSetting;
use App\Models\HomeSectionItem;
use App\Models\Service;
use App\Models\Slider;
use App\Models\Testimonial;

class FrontendController extends Controller
{
    public function home()
    {
        try {
            $about = AboutPage::first();
        } catch (\Throwable $e) {
            $about = null;
        }

        try {
            $sliders = Slider::orderBy('sr_no', 'asc')->get();
        } catch (\Throwable $e) {
            $sliders = collect([]);
        }

        try {
            FeatureCardController::seedDefaults();
            $features = Feature::orderBy('sr_no', 'asc')->get();
        } catch (\Throwable $e) {
            $features = collect([]);
        }

        $homeSetting = null;
        $travelSlides = collect([]);
        $experienceCards = collect([]);
        $whyFeatures = collect([]);
        $emergencyFeatures = collect([]);
        $advantageFeatures = collect([]);

        try {
            HomeSectionController::seedDefaults();
            $homeSetting = HomePageSetting::first();
            $items = HomeSectionItem::where('is_active', true)
                ->orderBy('sort_order', 'asc')
                ->orderBy('id', 'asc')
                ->get();

            $travelSlides = $items->where('section_type', HomeSectionItem::SECTION_TRAVEL_SLIDE)->values();
            $experienceCards = $items->where('section_type', HomeSectionItem::SECTION_EXPERIENCE_CARD)->values();
            $whyFeatures = $items->where('section_type', HomeSectionItem::SECTION_WHY_FEATURE)->values();
            $emergencyFeatures = $items->where('section_type', HomeSectionItem::SECTION_EMERGENCY_FEATURE)->values();
            $advantageFeatures = $items->where('section_type', HomeSectionItem::SECTION_ADVANTAGE_FEATURE)->values();
        } catch (\Throwable $e) {
            // Fallback safely to blade defaults
        }

        try {
            ServiceController::seedDefaults();
            $services = Service::where('is_active', true)->orderBy('sr_no', 'asc')->get();
        } catch (\Throwable $e) {
            $services = collect([]);
        }

        try {
            $testimonials = Testimonial::latest()->get();
        } catch (\Throwable $e) {
            $testimonials = collect([]);
        }

        return view('frontend.home', compact(
            'about',
            'sliders',
            'features',
            'homeSetting',
            'travelSlides',
            'experienceCards',
            'whyFeatures',
            'emergencyFeatures',
            'advantageFeatures',
            'services',
            'testimonials'
        ));
    }

    public function about()
    {
        try {
            $about = AboutPage::with(['founders' => function ($query) {
                $query->where('is_active', true)->orderBy('sort_order', 'asc');
            }])->first();
        } catch (\Throwable $e) {
            $about = null;
        }

        return view('frontend.about-us', compact('about'));
    }

    public function services()
    {
        try {
            ServiceController::seedDefaults();
            $services = Service::where('is_active', true)->orderBy('sr_no', 'asc')->get();
        } catch (\Throwable $e) {
            $services = collect([]);
        }

        return view('frontend.services', compact('services'));
    }

    public function affiliations()
    {
        try {
            AffiliationController::seedDefaults();
            $affiliations = Affiliation::where('is_active', true)
                ->orderBy('sr_no', 'asc')
                ->orderBy('id', 'asc')
                ->get();
        } catch (\Throwable $e) {
            $affiliations = collect([]);
        }

        return view('frontend.affiliations', compact('affiliations'));
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function careers()
    {
        $page = null;
        $jobs = collect([]);
        $benefits = collect([]);

        try {
            if (CareerController::tablesReady()) {
                CareerController::seedDefaults();
                $page = CareerPage::first();
                $jobs = CareerItem::where('type', CareerItem::TYPE_JOB)
                    ->where('is_active', true)
                    ->orderBy('sr_no', 'asc')
                    ->orderBy('id', 'asc')
                    ->get();
                $benefits = CareerItem::where('type', CareerItem::TYPE_BENEFIT)
                    ->where('is_active', true)
                    ->orderBy('sr_no', 'asc')
                    ->orderBy('id', 'asc')
                    ->get();
            }
        } catch (\Throwable $e) {
            $page = null;
            $jobs = collect([]);
            $benefits = collect([]);
        }

        return view('frontend.careers', compact('page', 'jobs', 'benefits'));
    }

    public function testimonials()
    {
        try {
            $testimonials = Testimonial::latest()->get();
        } catch (\Throwable $e) {
            $testimonials = collect([]);
        }

        return view('frontend.testimonials', compact('testimonials'));
    }

    public function faq()
    {
        try {
            FaqController::seedDefaults();
            $faqs = Faq::where('is_active', true)
                ->orderBy('sr_no', 'asc')
                ->orderBy('id', 'asc')
                ->get();
        } catch (\Throwable $e) {
            $faqs = collect([]);
        }

        return view('frontend.faq', compact('faqs'));
    }
}

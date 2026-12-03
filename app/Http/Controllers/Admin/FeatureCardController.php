<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class FeatureCardController extends Controller
{
    /**
     * Seed the 4 default Hero Features if table exists and is empty.
     */
    public static function seedDefaults(): void
    {
        try {
            if (!Schema::hasTable('features') || Feature::count() > 0) {
                return;
            }

            $defaultFeatures = [
                [
                    'sr_no' => 1,
                    'title' => 'Top Doctors',
                    'description' => 'Expert Medical Care',
                    'icon' => 'frontend/images/icons/doctors.png',
                ],
                [
                    'sr_no' => 2,
                    'title' => 'Trusted Hospitals',
                    'description' => 'World-Class Facilities',
                    'icon' => 'frontend/images/icons/hospital.png',
                ],
                [
                    'sr_no' => 3,
                    'title' => 'Complete Travel',
                    'description' => 'Hassle-Free Assistance',
                    'icon' => 'frontend/images/icons/travel.png',
                ],
                [
                    'sr_no' => 4,
                    'title' => 'Personalized Care',
                    'description' => 'Support Throughout',
                    'icon' => 'frontend/images/icons/care.png',
                ],
            ];

            foreach ($defaultFeatures as $item) {
                Feature::create($item);
            }
        } catch (\Throwable $e) {
            // Silently ignore if database is unavailable
        }
    }

    /**
     * Display a listing of features.
     */
    public function index()
    {
        self::seedDefaults();
        $cards = Feature::orderBy('sr_no', 'asc')->get();

        return view('admin.features.index', compact('cards'));
    }

    /**
     * Show form for creating a new feature.
     */
    public function create()
    {
        $nextSrNo = (Feature::max('sr_no') ?? 0) + 1;
        return view('admin.features.create', compact('nextSrNo'));
    }

    /**
     * Store a newly created feature.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:5120',
            'sr_no' => 'nullable|integer',
        ], [
            'title.required' => 'Title is required.',
            'description.required' => 'Description is required.',
            'icon.image' => 'The uploaded file must be an image/icon.',
            'icon.max' => 'Icon size must not exceed 5MB.',
        ]);

        $icon = null;

        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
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

            $icon = 'uploads/feature-cards/' . $filename;
        }

        $srNo = $request->filled('sr_no') ? (int) $request->sr_no : ((Feature::max('sr_no') ?? 0) + 1);

        Feature::create([
            'title' => $request->title,
            'description' => $request->description,
            'icon' => $icon,
            'sr_no' => $srNo,
        ]);

        return redirect()->route('admin.features.index')
            ->with('success', 'Feature & Service card added successfully!');
    }

    /**
     * Show form for editing an existing feature.
     */
    public function edit($id)
    {
        $feature = Feature::findOrFail($id);

        return view('admin.features.edit', compact('feature'));
    }

    /**
     * Update an existing feature.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:5120',
            'sr_no' => 'nullable|integer',
        ]);

        $card = Feature::findOrFail($id);
        $icon = $card->icon;

        if ($request->hasFile('icon')) {
            // Delete old icon if it was an uploaded file
            $cleanOld = ltrim(preg_replace('#^public/#', '', $card->icon ?? ''), '/');
            if (!empty($cleanOld) && !str_starts_with($cleanOld, 'frontend/')) {
                @unlink(public_path($cleanOld));
                @unlink(base_path($cleanOld));
            }

            $file = $request->file('icon');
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

            $icon = 'uploads/feature-cards/' . $filename;
        }

        $card->update([
            'title' => $request->title,
            'description' => $request->description,
            'icon' => $icon,
            'sr_no' => $request->filled('sr_no') ? (int) $request->sr_no : $card->sr_no,
        ]);

        return redirect()->route('admin.features.index')
            ->with('success', 'Feature Card Updated Successfully');
    }

    /**
     * Delete an existing feature.
     */
    public function destroy($id)
    {
        $card = Feature::findOrFail($id);

        // Delete icon if uploaded
        $cleanOld = ltrim(preg_replace('#^public/#', '', $card->icon ?? ''), '/');
        if (!empty($cleanOld) && !str_starts_with($cleanOld, 'frontend/')) {
            @unlink(public_path($cleanOld));
            @unlink(base_path($cleanOld));
        }

        $card->delete();

        return redirect()->route('admin.features.index')
            ->with('success', 'Feature card removed successfully.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;

class ServiceController extends Controller
{
    /**
     * Seed initial services if table exists and is empty.
     */
    public static function seedDefaults(): void
    {
        try {
            if (!Schema::hasTable('services')) {
                return;
            }

            if (Service::count() === 0) {
                $defaults = [
                    [
                        'sr_no' => 1,
                        'title' => 'Medical Tourism',
                        'description' => 'Connecting patients with top medical facilities and specialists worldwide.',
                        'image' => 'frontend/images/services/medical-tourism.jpg',
                        'link' => '/services',
                        'is_active' => true,
                    ],
                    [
                        'sr_no' => 2,
                        'title' => 'Treatment Coordination',
                        'description' => 'Managing medical appointments, procedures, and follow-up care.',
                        'image' => 'frontend/images/services/treatment-coordination.jpg',
                        'link' => '/services',
                        'is_active' => true,
                    ],
                    [
                        'sr_no' => 3,
                        'title' => 'Travel Arrangements',
                        'description' => 'Booking flights, accommodations, and transportation.',
                        'image' => 'frontend/images/services/travel-arrangements.jpg',
                        'link' => '/services',
                        'is_active' => true,
                    ],
                    [
                        'sr_no' => 4,
                        'title' => 'Personalized Care Packages',
                        'description' => 'Tailored services for individual client needs.',
                        'image' => 'frontend/images/services/personalized-care-packages.jpg',
                        'link' => '/services',
                        'is_active' => true,
                    ],
                    [
                        'sr_no' => 5,
                        'title' => 'Cultural Experiences',
                        'description' => 'Curated local experiences, tours, and activities.',
                        'image' => 'frontend/images/services/cultural-experiences.jpg',
                        'link' => '/services',
                        'is_active' => true,
                    ],
                    [
                        'sr_no' => 6,
                        'title' => 'Post-Treatment Care',
                        'description' => 'Ensuring smooth recovery and follow-up care.',
                        'image' => 'frontend/images/services/post-treatment-care.jpg',
                        'link' => '/services',
                        'is_active' => true,
                    ],
                    [
                        'sr_no' => 7,
                        'title' => 'Logistical Support',
                        'description' => 'Handling documentation, insurance, and other administrative tasks.',
                        'image' => 'frontend/images/services/logistical-support.jpg',
                        'link' => '/services',
                        'is_active' => true,
                    ],
                ];

                foreach ($defaults as $item) {
                    Service::create($item);
                }
            }
        } catch (\Throwable $e) {
            // Skip silently if database connection is unavailable
        }
    }

    /**
     * Save uploaded service image to both public and root uploads folders.
     */
    protected function uploadImage(UploadedFile $file): string
    {
        $publicDir = public_path('uploads/services');
        if (!file_exists($publicDir)) {
            @mkdir($publicDir, 0777, true);
        }

        $rootDir = base_path('uploads/services');
        if (!file_exists($rootDir)) {
            @mkdir($rootDir, 0777, true);
        }

        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($publicDir, $filename);
        @copy($publicDir . '/' . $filename, $rootDir . '/' . $filename);

        return 'uploads/services/' . $filename;
    }

    public function index()
    {
        self::seedDefaults();
        $services = Service::orderBy('sr_no', 'asc')->get();

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        self::seedDefaults();
        $nextSrNo = (Service::max('sr_no') ?? 0) + 1;

        return view('admin.services.create', compact('nextSrNo'));
    }

    public function store(Request $request)
    {
        self::seedDefaults();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'sr_no' => 'nullable|integer|min:1',
            'link' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
        ]);

        $imagePath = $this->uploadImage($request->file('image'));

        Service::create([
            'sr_no' => $request->input('sr_no', (Service::max('sr_no') ?? 0) + 1),
            'title' => $request->title,
            'description' => $request->description,
            'link' => $request->link ?: '/services',
            'image' => $imagePath,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service added successfully.');
    }

    public function edit($id)
    {
        self::seedDefaults();
        $service = Service::findOrFail($id);

        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        self::seedDefaults();
        $service = Service::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'sr_no' => 'nullable|integer|min:1',
            'link' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
        ]);

        $imagePath = $service->image;
        if ($request->hasFile('image')) {
            $imagePath = $this->uploadImage($request->file('image'));
        }

        $service->update([
            'sr_no' => $request->input('sr_no', $service->sr_no),
            'title' => $request->title,
            'description' => $request->description,
            'link' => $request->link ?: '#',
            'image' => $imagePath,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service updated successfully.');
    }

    public function destroy($id)
    {
        self::seedDefaults();
        $service = Service::findOrFail($id);

        if ($service->image && str_starts_with($service->image, 'uploads/')) {
            @unlink(public_path($service->image));
            @unlink(base_path($service->image));
        }

        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Service deleted successfully.');
    }
}

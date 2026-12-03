<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CareerItem;
use App\Models\CareerPage;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class CareerController extends Controller
{
    /**
     * Check whether the careers database tables exist.
     */
    public static function tablesReady(): bool
    {
        try {
            return Schema::hasTable('career_pages') && Schema::hasTable('career_items');
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Seed default Careers page settings, 3 job cards, and 4 Why Join Us benefits when tables are empty.
     */
    public static function seedDefaults(): void
    {
        try {
            if (!self::tablesReady()) {
                return;
            }

            if (CareerPage::count() === 0) {
                CareerPage::create([
                    'hero_title'          => 'Career',
                    'section_label'       => 'Join Our Team',
                    'section_title'       => "Build a Career <br>\n<span>That Makes a Difference</span>",
                    'section_description' => 'At Med Vacation, we’re always looking for passionate and dedicated professionals who want to make a meaningful difference in the healthcare and tourism industry.',
                    'benefits_label'      => 'WHY JOIN US',
                    'benefits_title'      => 'Why Join <span>Med Vacation?</span>',
                    'apply_email'         => 'info@medvacations.care',
                ]);
            }

            if (CareerItem::count() === 0) {
                $defaultJobs = [
                    [
                        'type'        => CareerItem::TYPE_JOB,
                        'sr_no'       => 1,
                        'title'       => 'Medical Tourism Coordinator',
                        'subtitle'    => 'Manage. Coordinate. Care.',
                        'description' => "Manage travel, treatment, and logistical arrangements for international patients.\nYou’ll work closely with patients, hospitals, and service providers to ensure a\nsmooth and well-coordinated medical journey.",
                        'image'       => 'https://www.medvacation.care/img/caree1.webp',
                        'meta_label'  => 'Preferred:',
                        'meta_text'   => 'Background in healthcare, hospitality, or medical tourism.',
                        'button_text' => 'Apply Now',
                        'apply_url'   => null,
                        'is_active'   => true,
                    ],
                    [
                        'type'        => CareerItem::TYPE_JOB,
                        'sr_no'       => 2,
                        'title'       => 'Travel Consultant',
                        'subtitle'    => 'Plan Experiences. Create Journeys.',
                        'description' => "Design wellness-focused travel experiences tailored to individual client needs.\nFrom accommodation and transportation to local experiences, help create\ncomfortable and memorable journeys for our clients.",
                        'image'       => 'https://www.medvacation.care/img/Travel-agent.jpg',
                        'meta_label'  => 'Required:',
                        'meta_text'   => 'Experience in tourism, travel agencies, or hospitality.',
                        'button_text' => 'Apply Now',
                        'apply_url'   => null,
                        'is_active'   => true,
                    ],
                    [
                        'type'        => CareerItem::TYPE_JOB,
                        'sr_no'       => 3,
                        'title'       => 'Senior Travel Consultant',
                        'subtitle'    => 'Lead. Mentor. Deliver Excellence.',
                        'description' => "Lead premium wellness and medical travel planning while managing complex\nitineraries and client requirements. You’ll also mentor junior consultants\nand help maintain the high level of service our clients expect.",
                        'image'       => 'https://www.medvacation.care/img/Travel%20Consultant.jpg',
                        'meta_label'  => 'Required:',
                        'meta_text'   => "Strong experience in luxury tourism, travel planning,\nor premium hospitality.",
                        'button_text' => 'Apply Now',
                        'apply_url'   => null,
                        'is_active'   => true,
                    ],
                ];

                $defaultBenefits = [
                    [
                        'type'        => CareerItem::TYPE_BENEFIT,
                        'sr_no'       => 1,
                        'title'       => 'Meaningful Work',
                        'description' => 'Be part of journeys that can genuinely change lives.',
                        'is_active'   => true,
                    ],
                    [
                        'type'        => CareerItem::TYPE_BENEFIT,
                        'sr_no'       => 2,
                        'title'       => 'Professional Growth',
                        'description' => 'Develop your skills across healthcare, tourism, and international patient services.',
                        'is_active'   => true,
                    ],
                    [
                        'type'        => CareerItem::TYPE_BENEFIT,
                        'sr_no'       => 3,
                        'title'       => 'People-First Culture',
                        'description' => 'Work with a team that values empathy, professionalism, and collaboration.',
                        'is_active'   => true,
                    ],
                    [
                        'type'        => CareerItem::TYPE_BENEFIT,
                        'sr_no'       => 4,
                        'title'       => 'Global Exposure',
                        'description' => 'Interact with international patients, healthcare providers, and travel partners.',
                        'is_active'   => true,
                    ],
                ];

                foreach (array_merge($defaultJobs, $defaultBenefits) as $item) {
                    CareerItem::create($item);
                }
            }
        } catch (\Throwable $e) {
            // Silently ignore if database is unavailable
        }
    }

    private function uploadImage(UploadedFile $file): string
    {
        $imageName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $publicDir = public_path('uploads/careers');
        $rootDir = base_path('uploads/careers');

        File::ensureDirectoryExists($publicDir);
        File::ensureDirectoryExists($rootDir);

        $file->move($publicDir, $imageName);
        File::copy($publicDir . DIRECTORY_SEPARATOR . $imageName, $rootDir . DIRECTORY_SEPARATOR . $imageName);

        return 'uploads/careers/' . $imageName;
    }

    private function deleteLocalImage(?string $path): void
    {
        if (empty($path) || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        $clean = ltrim($path, '/');
        foreach ([public_path($clean), base_path($clean)] as $fullPath) {
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }
    }

    public function edit()
    {
        $tablesReady = self::tablesReady();
        $page = null;
        $jobs = collect([]);
        $benefits = collect([]);

        if ($tablesReady) {
            self::seedDefaults();
            $page = CareerPage::first();
            $jobs = CareerItem::where('type', CareerItem::TYPE_JOB)
                ->orderBy('sr_no', 'asc')
                ->orderBy('id', 'asc')
                ->get();
            $benefits = CareerItem::where('type', CareerItem::TYPE_BENEFIT)
                ->orderBy('sr_no', 'asc')
                ->orderBy('id', 'asc')
                ->get();
        }

        return view('admin.careers.edit', compact('tablesReady', 'page', 'jobs', 'benefits'));
    }

    public function updatePage(Request $request)
    {
        if (!self::tablesReady()) {
            return back()->with('error', 'Please create the career tables in your database first.');
        }

        $data = $request->validate([
            'hero_title'          => 'required|string|max:255',
            'section_label'       => 'nullable|string|max:255',
            'section_title'       => 'nullable|string',
            'section_description' => 'nullable|string',
            'benefits_label'      => 'nullable|string|max:255',
            'benefits_title'      => 'nullable|string',
            'apply_email'         => 'nullable|email|max:255',
        ]);

        $page = CareerPage::first() ?? new CareerPage();
        $page->fill($data);
        $page->save();

        return redirect()
            ->route('admin.careers.edit')
            ->with('success', 'Careers page settings updated successfully.');
    }

    public function storeItem(Request $request)
    {
        if (!self::tablesReady()) {
            return back()->with('error', 'Please create the career tables in your database first.');
        }

        $validated = $request->validate([
            'type'        => 'required|in:job,benefit',
            'sr_no'       => 'required|integer|min:1',
            'title'       => 'required|string|max:255',
            'subtitle'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'image_url'   => 'nullable|string|max:500',
            'meta_label'  => 'nullable|string|max:100',
            'meta_text'   => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'apply_url'   => 'nullable|string|max:500',
            'is_active'   => 'nullable|boolean',
        ]);

        $imagePath = $request->filled('image_url') ? trim($request->image_url) : null;
        if ($request->hasFile('image')) {
            $imagePath = $this->uploadImage($request->file('image'));
        }

        CareerItem::create([
            'type'        => $validated['type'],
            'sr_no'       => $validated['sr_no'],
            'title'       => $validated['title'],
            'subtitle'    => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'image'       => $imagePath,
            'meta_label'  => $validated['meta_label'] ?? null,
            'meta_text'   => $validated['meta_text'] ?? null,
            'button_text' => $validated['button_text'] ?? 'Apply Now',
            'apply_url'   => $validated['apply_url'] ?? null,
            'is_active'   => $request->boolean('is_active', true),
        ]);

        $tab = $validated['type'] === CareerItem::TYPE_BENEFIT ? 'benefits' : 'jobs';

        return redirect()
            ->route('admin.careers.edit', ['tab' => $tab])
            ->with('success', ($validated['type'] === CareerItem::TYPE_BENEFIT ? 'Benefit' : 'Job opening') . ' added successfully.');
    }

    public function updateItem(Request $request, int $id)
    {
        if (!self::tablesReady()) {
            return back()->with('error', 'Please create the career tables in your database first.');
        }

        $item = CareerItem::findOrFail($id);

        $validated = $request->validate([
            'sr_no'       => 'required|integer|min:1',
            'title'       => 'required|string|max:255',
            'subtitle'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'image_url'   => 'nullable|string|max:500',
            'meta_label'  => 'nullable|string|max:100',
            'meta_text'   => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'apply_url'   => 'nullable|string|max:500',
            'is_active'   => 'nullable|boolean',
        ]);

        $imagePath = $item->image;
        if ($request->hasFile('image')) {
            $this->deleteLocalImage($item->image);
            $imagePath = $this->uploadImage($request->file('image'));
        } elseif ($request->filled('image_url')) {
            $imagePath = trim($request->image_url);
        }

        $item->update([
            'sr_no'       => $validated['sr_no'],
            'title'       => $validated['title'],
            'subtitle'    => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'image'       => $imagePath,
            'meta_label'  => $validated['meta_label'] ?? null,
            'meta_text'   => $validated['meta_text'] ?? null,
            'button_text' => $validated['button_text'] ?? $item->button_text,
            'apply_url'   => $validated['apply_url'] ?? null,
            'is_active'   => $request->boolean('is_active'),
        ]);

        $tab = $item->type === CareerItem::TYPE_BENEFIT ? 'benefits' : 'jobs';

        return redirect()
            ->route('admin.careers.edit', ['tab' => $tab])
            ->with('success', ($item->type === CareerItem::TYPE_BENEFIT ? 'Benefit' : 'Job opening') . ' updated successfully.');
    }

    public function destroyItem(int $id)
    {
        if (!self::tablesReady()) {
            return back()->with('error', 'Please create the career tables in your database first.');
        }

        $item = CareerItem::findOrFail($id);
        $tab = $item->type === CareerItem::TYPE_BENEFIT ? 'benefits' : 'jobs';

        $this->deleteLocalImage($item->image);
        $item->delete();

        return redirect()
            ->route('admin.careers.edit', ['tab' => $tab])
            ->with('success', 'Item deleted successfully.');
    }
}

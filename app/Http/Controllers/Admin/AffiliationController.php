<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Affiliation;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;

class AffiliationController extends Controller
{
    /**
     * Seed the 10 default affiliation gallery images if the table exists and is empty.
     */
    public static function seedDefaults(): void
    {
        try {
            if (!Schema::hasTable('affiliations') || Affiliation::count() > 0) {
                return;
            }

            $defaults = [
                ['sr_no' => 1,  'title' => 'MED VACATION affiliation',   'image' => 'frontend/images/affiliations/10.jpeg', 'layout_size' => 'large'],
                ['sr_no' => 2,  'title' => 'MED VACATION accreditation', 'image' => 'frontend/images/affiliations/2.jpeg',  'layout_size' => 'normal'],
                ['sr_no' => 3,  'title' => 'MED VACATION partner',       'image' => 'frontend/images/affiliations/3.jpeg',  'layout_size' => 'normal'],
                ['sr_no' => 4,  'title' => 'MED VACATION affiliation',   'image' => 'frontend/images/affiliations/4.jpeg',  'layout_size' => 'wide'],
                ['sr_no' => 5,  'title' => 'MED VACATION accreditation', 'image' => 'frontend/images/affiliations/5.jpeg',  'layout_size' => 'normal'],
                ['sr_no' => 6,  'title' => 'MED VACATION affiliation',   'image' => 'frontend/images/affiliations/6.jpeg',  'layout_size' => 'normal'],
                ['sr_no' => 7,  'title' => 'MED VACATION partner',       'image' => 'frontend/images/affiliations/7.jpeg',  'layout_size' => 'normal'],
                ['sr_no' => 8,  'title' => 'MED VACATION accreditation', 'image' => 'frontend/images/affiliations/8.jpeg',  'layout_size' => 'normal'],
                ['sr_no' => 9,  'title' => 'MED VACATION affiliation',   'image' => 'frontend/images/affiliations/9.jpeg',  'layout_size' => 'wide'],
                ['sr_no' => 10, 'title' => 'MED VACATION partner',       'image' => 'frontend/images/affiliations/10.jpeg', 'layout_size' => 'normal'],
            ];

            foreach ($defaults as $item) {
                Affiliation::create($item + ['is_active' => true]);
            }
        } catch (\Throwable $e) {
            // Silently ignore if database is unavailable
        }
    }

    /**
     * Save uploaded image into both public and root uploads/affiliations folders.
     */
    private function uploadImage(UploadedFile $file): string
    {
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

        $publicDir = public_path('uploads/affiliations');
        if (!file_exists($publicDir)) {
            @mkdir($publicDir, 0777, true);
        }
        $file->move($publicDir, $filename);

        $rootDir = base_path('uploads/affiliations');
        if (!file_exists($rootDir)) {
            @mkdir($rootDir, 0777, true);
        }
        @copy($publicDir . '/' . $filename, $rootDir . '/' . $filename);

        return 'uploads/affiliations/' . $filename;
    }

    private function deleteUploadedImage(?string $path): void
    {
        $clean = ltrim(preg_replace('#^public/#', '', $path ?? ''), '/');
        if (!empty($clean) && str_starts_with($clean, 'uploads/')) {
            @unlink(public_path($clean));
            @unlink(base_path($clean));
        }
    }

    public function index()
    {
        self::seedDefaults();
        $affiliations = Affiliation::orderBy('sr_no', 'asc')->orderBy('id', 'asc')->get();

        return view('admin.affiliations.index', compact('affiliations'));
    }

    public function create()
    {
        self::seedDefaults();
        $nextSrNo = (Affiliation::max('sr_no') ?? 0) + 1;

        return view('admin.affiliations.create', compact('nextSrNo'));
    }

    public function store(Request $request)
    {
        self::seedDefaults();

        $request->validate([
            'sr_no' => 'nullable|integer|min:1',
            'title' => 'nullable|string|max:255',
            'layout_size' => 'required|in:normal,large,wide',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $imagePath = $this->uploadImage($request->file('image'));

        Affiliation::create([
            'sr_no' => $request->input('sr_no') ?: ((Affiliation::max('sr_no') ?? 0) + 1),
            'title' => $request->title ?: 'MED VACATION affiliation',
            'image' => $imagePath,
            'layout_size' => $request->layout_size,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.affiliations.index')
            ->with('success', 'Affiliation image added successfully.');
    }

    public function show(Affiliation $affiliation)
    {
        return redirect()->route('admin.affiliations.index');
    }

    public function edit(Affiliation $affiliation)
    {
        return view('admin.affiliations.edit', compact('affiliation'));
    }

    public function update(Request $request, Affiliation $affiliation)
    {
        $request->validate([
            'sr_no' => 'nullable|integer|min:1',
            'title' => 'nullable|string|max:255',
            'layout_size' => 'required|in:normal,large,wide',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $imagePath = $affiliation->image;
        if ($request->hasFile('image')) {
            $this->deleteUploadedImage($affiliation->image);
            $imagePath = $this->uploadImage($request->file('image'));
        }

        $affiliation->update([
            'sr_no' => $request->input('sr_no', $affiliation->sr_no),
            'title' => $request->title ?: 'MED VACATION affiliation',
            'image' => $imagePath,
            'layout_size' => $request->layout_size,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.affiliations.index')
            ->with('success', 'Affiliation updated successfully.');
    }

    public function destroy(Affiliation $affiliation)
    {
        $this->deleteUploadedImage($affiliation->image);
        $affiliation->delete();

        return redirect()->route('admin.affiliations.index')
            ->with('success', 'Affiliation deleted successfully.');
    }
}

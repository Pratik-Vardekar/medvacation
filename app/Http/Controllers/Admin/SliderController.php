<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class SliderController extends Controller
{
    /**
     * Move uploaded slider image and mirror it to root and double-public folders.
     */
    private function uploadSliderImage(UploadedFile $file, string $prefix = ''): string
    {
        $imageName = time() . '_' . ($prefix ? $prefix . '_' : '') . uniqid() . '.' . $file->getClientOriginalExtension();

        $publicUploadDir = public_path('uploads/sliders');
        if (!file_exists($publicUploadDir)) {
            @mkdir($publicUploadDir, 0777, true);
        }
        $file->move($publicUploadDir, $imageName);

        $rootUploadDir = base_path('uploads/sliders');
        if (!file_exists($rootUploadDir)) {
            @mkdir($rootUploadDir, 0777, true);
        }
        @copy($publicUploadDir . '/' . $imageName, $rootUploadDir . '/' . $imageName);

        $doublePublicDir = public_path('public/uploads/sliders');
        if (!file_exists($doublePublicDir)) {
            @mkdir($doublePublicDir, 0777, true);
        }
        @copy($publicUploadDir . '/' . $imageName, $doublePublicDir . '/' . $imageName);

        return 'uploads/sliders/' . $imageName;
    }

    // List / redirect to first slider edit page
    public function index()
    {
        $slider = Slider::orderBy('sr_no', 'asc')->first();

        if (!$slider) {
            $slider = Slider::create([
                'sr_no' => 1,
                'image' => '',
            ]);
        }

        return redirect()->route('admin.slider.edit', $slider->id);
    }

    // Redirect create to index/edit
    public function create()
    {
        return $this->index();
    }

    // (optional, not used)
    public function show(Slider $slider)
    {
        return redirect()->route('admin.slider.edit', $slider->id);
    }

    // Edit form
    public function edit(Slider $slider)
    {
        $sliders = Slider::orderBy('sr_no', 'asc')->get();
        return view('admin.slider.edit', compact('slider', 'sliders'));
    }

    // Update slider
    public function update(Request $request, Slider $slider)
    {
        $request->validate([
            'sr_no' => 'required|integer|unique:sliders,sr_no,' . $slider->id,
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'bg_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'title' => 'nullable|string|max:500',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'btn_text_1' => 'nullable|string|max:255',
            'btn_url_1' => 'nullable|string|max:500',
            'btn_text_2' => 'nullable|string|max:255',
            'btn_url_2' => 'nullable|string|max:500',
        ], [
            'sr_no.required' => 'Serial number is required.',
            'sr_no.unique' => 'This serial number is already taken.',
            'image.image' => 'The uploaded file must be an image.',
            'image.mimes' => 'Allowed image formats: JPG, JPEG, PNG, WEBP.',
            'image.max' => 'Image size must not exceed 5MB.',
            'bg_image.image' => 'The uploaded background file must be an image.',
            'bg_image.mimes' => 'Allowed background formats: JPG, JPEG, PNG, WEBP.',
            'bg_image.max' => 'Background image size must not exceed 5MB.',
        ]);

        $data = [
            'sr_no' => $request->sr_no,
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'description' => $request->description,
            'btn_text_1' => $request->btn_text_1,
            'btn_url_1' => $request->btn_url_1,
            'btn_text_2' => $request->btn_text_2,
            'btn_url_2' => $request->btn_url_2,
        ];

        if ($request->hasFile('image')) {
            $this->deleteSliderImage($slider->image);
            $data['image'] = $this->uploadSliderImage($request->file('image'));
        }

        if ($request->hasFile('bg_image')) {
            $this->deleteSliderImage($slider->bg_image ?? null);
            $data['bg_image'] = $this->uploadSliderImage($request->file('bg_image'), 'bg');
        }

        $slider->update($data);

        return redirect()->route('admin.slider.edit', $slider->id)->with('success', 'Slider updated successfully');
    }

    // Delete slider
    public function destroy(Slider $slider)
    {
        $this->deleteSliderImage($slider->image);
        $this->deleteSliderImage($slider->bg_image ?? null);

        $slider->delete();

        return back()->with('success', 'Slider deleted successfully');
    }

    /**
     * Delete slider image from all three upload directories.
     */
    private function deleteSliderImage(?string $imagePath): void
    {
        if (empty($imagePath)) {
            return;
        }

        $imageName = basename($imagePath);

        $paths = [
            public_path('uploads/sliders/' . $imageName),
            base_path('uploads/sliders/' . $imageName),
            public_path('public/uploads/sliders/' . $imageName),
        ];

        foreach ($paths as $path) {
            if (file_exists($path)) {
                @unlink($path);
            }
        }
    }
}

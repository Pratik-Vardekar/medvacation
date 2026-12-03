<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutFounder;
use App\Models\AboutPage;
use Illuminate\Http\Request;

class AboutPageController extends Controller
{
    /**
     * Show the form for editing the About Page.
     */
    public function edit()
    {
        $about = AboutPage::with(['founders' => function ($query) {
            $query->orderBy('sort_order', 'asc');
        }])->first();

        if (!$about) {
            $about = AboutPage::create([
                'meta_title' => 'About Us | Med Vacation - India Healthcare Excellence',
                'meta_description' => 'Med Vacation connects international patients with India\'s premier hospitals and specialist doctors.',
                'about_subtitle' => 'ABOUT MED VACATION',
                'main_title' => 'Connecting the World to <span>India\'s Healthcare Excellence.</span>',
                'about_image' => 'frontend/images/about-pg.jpg',
                'home_about_image' => 'frontend/images/about-globe.png',
                'experience_years' => '+',
                'experience_badge_text' => 'EXPERIENCE · 10+ YEARS OF TRUSTED EXPERIENCE · 10+ YEARS OF TRUSTED',
                'about_btn_text' => 'Explore More',
                'about_btn_link' => route('about'),
                'about_description_1' => "MED VACATION is a leading medical tourism company linking global patients with India's premier medical facilities and specialists. We provide bespoke healthcare solutions, seamlessly integrating top-notch medical care with exceptional travel experiences.",
                'about_description_2' => "We combine India's medical expertise with global patient needs to deliver world-class treatments at the most affordable prices, while ensuring a seamless and personalized healthcare journey.",
                'about_description_3' => "From identifying the right medical specialists and healthcare facilities to coordinating the patient's journey, our focus is to make medical travel simple, reliable, and comfortable.",
                'stat_1_number' => '300',
                'stat_1_suffix' => '+',
                'stat_1_label' => 'Top Hospitals',
                'stat_2_number' => '300',
                'stat_2_suffix' => '+',
                'stat_2_label' => 'Specialist Doctors',
                'stat_3_number' => '120',
                'stat_3_suffix' => '+',
                'stat_3_label' => 'Medical Treatments',
                'stat_4_number' => '98',
                'stat_4_suffix' => '%',
                'stat_4_label' => 'Patient Satisfaction',
                'purpose_subtitle' => 'OUR PURPOSE',
                'purpose_title' => 'Vision & <span>Mission</span>',
                'vision' => "To be India's leading Medical Value Tourism company, connecting the world to the country's exceptional doctors and healthcare facilities.\n\nWe aim to combine India's medical expertise with global patient needs, delivering world-class treatments at the most affordable prices.",
                'mission' => "• To ensure uncompromising quality in every aspect of the patient's medical journey.\n• To provide a hassle-free, end-to-end experience, from the patient's home country to India and back.\n• To identify and collaborate with top doctors and healthcare facilities, continuously expanding our network.\n• To integrate these medical experts into a well-organized system that elevates the overall standard of care for international patients.",
                'founders_subtitle' => 'OUR LEADERSHIP',
                'founders_title' => 'Meet Our <span>Founders</span>',
                'founders_description' => 'Meet the experienced professionals driving MED VACATION towards a more connected and patient-focused healthcare experience.',
            ]);

            $defaultFounders = [
                ['name' => 'Swati Lodha', 'designation' => 'Vice President', 'image' => 'frontend/images/profile/swati.webp', 'sort_order' => 1],
                ['name' => 'Anita Bajaj', 'designation' => 'Chief Coordinator Global Sales', 'image' => 'frontend/images/profile/anita.webp', 'sort_order' => 2],
                ['name' => 'Dr. Ramanand Yadaw', 'designation' => 'Chief Medical Strategy and Alliance Officer', 'image' => 'frontend/images/profile/ramanand.webp', 'sort_order' => 3],
                ['name' => 'Deepak Singhania', 'designation' => 'CFO / Chief Financial Officer', 'image' => 'frontend/images/profile/user.jpg', 'sort_order' => 4],
                ['name' => 'Mahip Agarwal', 'designation' => 'Travel Agent - International', 'image' => 'frontend/images/profile/mahip.webp', 'sort_order' => 5],
            ];

            foreach ($defaultFounders as $founder) {
                $about->founders()->create($founder);
            }

            $about->load('founders');
        } elseif ($about->founders->isEmpty()) {
            $defaultFounders = [
                ['name' => 'Swati Lodha', 'designation' => 'Vice President', 'image' => 'frontend/images/profile/swati.webp', 'sort_order' => 1],
                ['name' => 'Anita Bajaj', 'designation' => 'Chief Coordinator Global Sales', 'image' => 'frontend/images/profile/anita.webp', 'sort_order' => 2],
                ['name' => 'Dr. Ramanand Yadaw', 'designation' => 'Chief Medical Strategy and Alliance Officer', 'image' => 'frontend/images/profile/ramanand.webp', 'sort_order' => 3],
                ['name' => 'Deepak Singhania', 'designation' => 'CFO / Chief Financial Officer', 'image' => 'frontend/images/profile/user.jpg', 'sort_order' => 4],
                ['name' => 'Mahip Agarwal', 'designation' => 'Travel Agent - International', 'image' => 'frontend/images/profile/mahip.webp', 'sort_order' => 5],
            ];

            foreach ($defaultFounders as $founder) {
                $about->founders()->create($founder);
            }

            $about->load('founders');
        }

        return view('admin.about.edit', compact('about'));
    }

    /**
     * Update the About Page and its founders.
     */
    public function update(Request $request)
    {
        $about = AboutPage::first();
        if (!$about) {
            $about = new AboutPage();
        }

        $validated = $request->validate([
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'about_subtitle' => 'nullable|string|max:255',
            'main_title' => 'nullable|string|max:255',
            'about_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'home_about_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'about_description_1' => 'nullable|string',
            'about_description_2' => 'nullable|string',
            'about_description_3' => 'nullable|string',
            'experience_years' => 'nullable|string|max:50',
            'experience_badge_text' => 'nullable|string|max:255',
            'about_btn_text' => 'nullable|string|max:100',
            'about_btn_link' => 'nullable|string|max:255',

            // Homepage Stats Section
            'stat_1_number' => 'nullable|string|max:50',
            'stat_1_suffix' => 'nullable|string|max:20',
            'stat_1_label' => 'nullable|string|max:100',
            'stat_2_number' => 'nullable|string|max:50',
            'stat_2_suffix' => 'nullable|string|max:20',
            'stat_2_label' => 'nullable|string|max:100',
            'stat_3_number' => 'nullable|string|max:50',
            'stat_3_suffix' => 'nullable|string|max:20',
            'stat_3_label' => 'nullable|string|max:100',
            'stat_4_number' => 'nullable|string|max:50',
            'stat_4_suffix' => 'nullable|string|max:20',
            'stat_4_label' => 'nullable|string|max:100',

            'purpose_subtitle' => 'nullable|string|max:255',
            'purpose_title' => 'nullable|string|max:255',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'founders_subtitle' => 'nullable|string|max:255',
            'founders_title' => 'nullable|string|max:255',
            'founders_description' => 'nullable|string',
        ]);

        $data = $request->only([
            'meta_title',
            'meta_description',
            'about_subtitle',
            'main_title',
            'about_description_1',
            'about_description_2',
            'about_description_3',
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
            'purpose_subtitle',
            'purpose_title',
            'vision',
            'mission',
            'founders_subtitle',
            'founders_title',
            'founders_description',
        ]);

        // Ensure upload directories exist
        $uploadDir = public_path('uploads/about');
        if (!file_exists($uploadDir)) {
            @mkdir($uploadDir, 0777, true);
        }
        $rootUploadDir = base_path('uploads/about');
        if (!file_exists($rootUploadDir)) {
            @mkdir($rootUploadDir, 0777, true);
        }

        // Section 1 Image Upload (About page main image)
        if ($request->hasFile('about_image')) {
            $image = $request->file('about_image');
            $imageName = time() . '_about.' . $image->getClientOriginalExtension();
            $image->move($uploadDir, $imageName);
            @copy($uploadDir . '/' . $imageName, $rootUploadDir . '/' . $imageName);
            $data['about_image'] = 'uploads/about/' . $imageName;
        }

        // Homepage About Globe/Feature Image Upload
        if ($request->hasFile('home_about_image')) {
            $image = $request->file('home_about_image');
            $imageName = time() . '_home_globe.' . $image->getClientOriginalExtension();
            $image->move($uploadDir, $imageName);
            @copy($uploadDir . '/' . $imageName, $rootUploadDir . '/' . $imageName);
            $data['home_about_image'] = 'uploads/about/' . $imageName;
        }

        if ($about->exists) {
            $about->update($data);
        } else {
            $about = AboutPage::create($data);
        }

        // Update Existing Founders
        if ($request->has('founders') && is_array($request->founders)) {
            foreach ($request->founders as $id => $founderData) {
                $founder = AboutFounder::find($id);
                if ($founder && $founder->about_page_id == $about->id) {
                    $updatePayload = [
                        'name' => $founderData['name'] ?? $founder->name,
                        'designation' => $founderData['designation'] ?? $founder->designation,
                        'sort_order' => isset($founderData['sort_order']) ? (int) $founderData['sort_order'] : $founder->sort_order,
                    ];

                    // Check if new image uploaded for this founder
                    if ($request->hasFile("founders.{$id}.image")) {
                        $fImage = $request->file("founders.{$id}.image");
                        $fImageName = time() . '_founder_' . $id . '.' . $fImage->getClientOriginalExtension();
                        $fImage->move($uploadDir, $fImageName);
                        @copy($uploadDir . '/' . $fImageName, $rootUploadDir . '/' . $fImageName);
                        $updatePayload['image'] = 'uploads/about/' . $fImageName;
                    }

                    $founder->update($updatePayload);
                }
            }
        }

        // Handle Add New Founders (array from Add Team Member button)
        if ($request->has('new_founders') && is_array($request->new_founders)) {
            foreach ($request->new_founders as $idx => $founderData) {
                $name = trim($founderData['name'] ?? '');
                if ($name === '') {
                    continue;
                }

                $newFounderData = [
                    'name' => $name,
                    'designation' => $founderData['designation'] ?? null,
                    'sort_order' => isset($founderData['sort_order']) ? (int) $founderData['sort_order'] : 0,
                    'is_active' => true,
                ];

                if ($request->hasFile("new_founders.{$idx}.image")) {
                    $fImage = $request->file("new_founders.{$idx}.image");
                    $fImageName = time() . '_founder_new_' . $idx . '_' . uniqid() . '.' . $fImage->getClientOriginalExtension();
                    $fImage->move($uploadDir, $fImageName);
                    @copy($uploadDir . '/' . $fImageName, $rootUploadDir . '/' . $fImageName);
                    $newFounderData['image'] = 'uploads/about/' . $fImageName;
                }

                $about->founders()->create($newFounderData);
            }
        }

        // Legacy fallback for single new_founder_name field
        if ($request->filled('new_founder_name')) {
            $newFounderData = [
                'name' => $request->new_founder_name,
                'designation' => $request->new_founder_designation,
                'sort_order' => (int) ($request->new_founder_sort_order ?? 0),
                'is_active' => true,
            ];

            if ($request->hasFile('new_founder_image')) {
                $fImage = $request->file('new_founder_image');
                $fImageName = time() . '_founder_new.' . $fImage->getClientOriginalExtension();
                $fImage->move($uploadDir, $fImageName);
                @copy($uploadDir . '/' . $fImageName, $rootUploadDir . '/' . $fImageName);
                $newFounderData['image'] = 'uploads/about/' . $fImageName;
            }

            $about->founders()->create($newFounderData);
        }

        return redirect()->route('admin.about.edit')
            ->with('active_tab', $request->input('active_tab', 'section1'))
            ->with('success', 'About Page and Section settings updated successfully.');
    }

    /**
     * Delete a founder.
     */
    public function destroyFounder($id)
    {
        $founder = AboutFounder::findOrFail($id);
        $founder->delete();

        return redirect()->route('admin.about.edit')
            ->with('active_tab', 'section3')
            ->with('success', 'Founder member removed successfully.');
    }

    /**
     * Alias matching web.php route definition if called as deleteFounder.
     */
    public function deleteFounder($id)
    {
        return $this->destroyFounder($id);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class ContactDetailController extends Controller
{
    /**
     * Seed default contact & footer details if none exist yet.
     */
    public static function seedDefaults(): ?ContactDetail
    {
        if (!Schema::hasTable('contact_details')) {
            return null;
        }

        $contact = ContactDetail::first();
        if ($contact) {
            return $contact;
        }

        $hasSecondaryPhone = Schema::hasColumn('contact_details', 'secondary_phone');

        $data = [
            'phone'           => '+91 72086 05067',
            'email'           => 'info@medvacation.care',
            'secondary_email' => null,
            'address'         => 'India',
            'facebook'        => null,
            'instagram'       => null,
            'youtube'         => null,
            'linkedin'        => 'https://www.linkedin.com/company/medvaction-llp/',
            'map_url'         => null,
        ];

        if ($hasSecondaryPhone) {
            $data['secondary_phone'] = '+91 7021562437';
        }
        if (Schema::hasColumn('contact_details', 'newsletter_title')) {
            $data['newsletter_title'] = 'Subscribe to our newsletter';
        }
        if (Schema::hasColumn('contact_details', 'footer_phone')) {
            $data['footer_phone'] = '+91 7208605067 | +91 7021562437';
        }
        if (Schema::hasColumn('contact_details', 'footer_email')) {
            $data['footer_email'] = 'info@medvacations.care';
        }
        if (Schema::hasColumn('contact_details', 'footer_address')) {
            $data['footer_address'] = "Mumbai, India\nIndia";
        }

        return ContactDetail::create($data);
    }

    public function edit()
    {
        $contact = self::seedDefaults() ?? ContactDetail::first();

        return view('admin.contact-details.edit', compact('contact'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'phone'            => 'nullable|string|max:255',
            'secondary_phone'  => 'nullable|string|max:255',
            'email'            => 'nullable|email|max:255',
            'secondary_email'  => 'nullable|email|max:255',
            'address'          => 'nullable|string',
            'facebook'         => 'nullable|string|max:255',
            'instagram'        => 'nullable|string|max:255',
            'youtube'          => 'nullable|string|max:255',
            'linkedin'         => 'nullable|string|max:255',
            'twitter'          => 'nullable|string|max:255',
            'newsletter_title' => 'nullable|string|max:255',
            'footer_logo'      => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
            'footer_phone'     => 'nullable|string|max:255',
            'footer_email'     => 'nullable|string|max:255',
            'footer_address'   => 'nullable|string',
            'map_url'          => 'nullable|string|max:255',
        ]);

        $contact = ContactDetail::first() ?? new ContactDetail();

        $contact->phone           = $request->phone;
        $contact->email           = $request->email;
        $contact->secondary_email = $request->secondary_email;
        $contact->address         = $request->address;
        $contact->facebook        = $request->facebook;
        $contact->instagram       = $request->instagram;
        $contact->youtube         = $request->youtube;
        $contact->linkedin        = $request->linkedin;
        $contact->map_url         = $request->map_url;

        foreach (['secondary_phone', 'twitter', 'newsletter_title', 'footer_phone', 'footer_email', 'footer_address'] as $optionalCol) {
            if (Schema::hasColumn('contact_details', $optionalCol)) {
                $contact->{$optionalCol} = $request->input($optionalCol);
            }
        }

        if ($request->hasFile('footer_logo') && Schema::hasColumn('contact_details', 'footer_logo')) {
            $uploadDir = public_path('uploads/contact');
            $rootUploadDir = base_path('uploads/contact');
            File::ensureDirectoryExists($uploadDir);
            File::ensureDirectoryExists($rootUploadDir);

            $file = $request->file('footer_logo');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            File::copy($uploadDir . DIRECTORY_SEPARATOR . $fileName, $rootUploadDir . DIRECTORY_SEPARATOR . $fileName);

            $contact->footer_logo = 'uploads/contact/' . $fileName;
        }

        $contact->save();

        return redirect()
            ->back()
            ->with('success', 'Contact and footer details updated successfully.');
    }
}

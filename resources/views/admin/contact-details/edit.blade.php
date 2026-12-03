@extends('layouts.admin')

@section('title', 'Contact & Footer Details')

@section('content')

    <div class="container-fluid">
        <div class="page-title-head d-flex align-items-center mb-3">
            <div class="flex-grow-1">
                <h4 class="page-main-title m-0">Contact &amp; Footer Management</h4>
                <small class="text-muted">Manage Contact Us page information and website Footer section
                    independently.</small>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.contact-details.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-4">

                <!-- LEFT COLUMN: CONTACT DETAILS SECTION -->
                <div class="col-lg-6">
                    <div class="card h-100">
                        <div class="card-header bg-light border-bottom">
                            <h5 class="card-title mb-0">
                                <i class="fa-solid fa-address-book me-1 text-primary"></i>
                                Contact Details
                            </h5>
                            <small class="text-muted">Displayed on the Contact Us page &amp; enquiry CTAs.</small>
                        </div>

                        <div class="card-body">
                            <div class="row">
                                <!-- Primary Phone -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Primary Phone Number</label>
                                    <input type="text" name="phone" class="form-control"
                                        value="{{ old('phone', $contact->phone ?? '') }}"
                                        placeholder="e.g. +91 72086 05067">
                                </div>

                                <!-- Secondary Phone -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Secondary Phone Number</label>
                                    <input type="text" name="secondary_phone" class="form-control"
                                        value="{{ old('secondary_phone', $contact->secondary_phone ?? '') }}"
                                        placeholder="e.g. +91 7021562437">
                                </div>

                                <!-- Primary Email -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Primary Email</label>
                                    <input type="email" name="email" class="form-control"
                                        value="{{ old('email', $contact->email ?? '') }}"
                                        placeholder="e.g. info@medvacation.care">
                                </div>

                                <!-- Secondary Email -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Secondary Email</label>
                                    <input type="email" name="secondary_email" class="form-control"
                                        value="{{ old('secondary_email', $contact->secondary_email ?? '') }}"
                                        placeholder="Enter secondary email">
                                </div>

                                <!-- Google Map URL -->
                                <div class="col-12 mb-3">
                                    <label class="form-label">Google Map URL</label>
                                    <input type="text" name="map_url" class="form-control"
                                        value="{{ old('map_url', $contact->map_url ?? '') }}"
                                        placeholder="Enter Google map embed URL">
                                </div>

                                <!-- Office Address -->
                                <div class="col-12 mb-0">
                                    <label class="form-label">Office Address</label>
                                    <textarea name="address" rows="4" class="form-control" placeholder="e.g. India">{{ old('address', $contact->address ?? '') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN: FOOTER SECTION -->
                <div class="col-lg-6">
                    <div class="card h-100">
                        <div class="card-header bg-light border-bottom">
                            <h5 class="card-title mb-0">
                                <i class="fa-solid fa-shoe-prints me-1 text-primary"></i>
                                Footer Section
                            </h5>
                            <small class="text-muted">Displayed across the website footer (copyright remains
                                static).</small>
                        </div>

                        <div class="card-body">
                            <div class="row">
                                <!-- Footer Logo -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Footer Logo</label>
                                    <input type="file" name="footer_logo" class="form-control" accept="image/*">
                                    <div class="mt-2 p-2 bg-dark rounded d-inline-block">
                                        <img src="{{ $contact?->footer_logo_url ?? asset('frontend/images/logo-white.png') }}"
                                            alt="Footer Logo Preview" style="max-height: 40px;">
                                    </div>
                                </div>

                                <!-- Newsletter Heading -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Footer Newsletter Heading</label>
                                    <input type="text" name="newsletter_title" class="form-control"
                                        value="{{ old('newsletter_title', $contact->newsletter_title ?? 'Subscribe to our newsletter') }}"
                                        placeholder="Subscribe to our newsletter">
                                </div>

                                <!-- Footer Phone(s) -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Footer Phone Number(s)</label>
                                    <input type="text" name="footer_phone" class="form-control"
                                        value="{{ old('footer_phone', $contact->footer_phone ?? '') }}"
                                        placeholder="+91 7208605067 | +91 7021562437">
                                    <small class="text-muted">Separate multiple numbers with <code>|</code>. Falls back to
                                        Contact Phone if left blank.</small>
                                </div>

                                <!-- Footer Email -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Footer Email</label>
                                    <input type="text" name="footer_email" class="form-control"
                                        value="{{ old('footer_email', $contact->footer_email ?? '') }}"
                                        placeholder="info@medvacations.care">
                                    <small class="text-muted">Falls back to Primary Email if left blank.</small>
                                </div>

                                <!-- Footer Address / Location -->
                                <div class="col-12 mb-3">
                                    <label class="form-label">Footer Location / Address</label>
                                    <textarea name="footer_address" rows="3" class="form-control" placeholder="Mumbai, India&#10;India">{{ old('footer_address', $contact->footer_address ?? '') }}</textarea>
                                    <small class="text-muted">Line breaks render cleanly in the footer location
                                        block.</small>
                                </div>

                                <div class="col-12">
                                    <hr class="my-2">
                                    <h6 class="text-muted mb-3">Footer Social Links</h6>
                                </div>

                                <!-- Linkedin -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">LinkedIn URL</label>
                                    <input type="text" name="linkedin" class="form-control"
                                        value="{{ old('linkedin', $contact->linkedin ?? '') }}"
                                        placeholder="Enter LinkedIn URL">
                                </div>

                                <!-- Twitter / X -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">X (Twitter) URL</label>
                                    <input type="text" name="twitter" class="form-control"
                                        value="{{ old('twitter', $contact->twitter ?? '') }}"
                                        placeholder="Enter X / Twitter URL">
                                </div>

                                <!-- Facebook -->
                                <div class="col-md-4 mb-3 mb-md-0">
                                    <label class="form-label">Facebook URL</label>
                                    <input type="text" name="facebook" class="form-control"
                                        value="{{ old('facebook', $contact->facebook ?? '') }}"
                                        placeholder="Enter Facebook URL">
                                </div>

                                <!-- Instagram -->
                                <div class="col-md-4 mb-3 mb-md-0">
                                    <label class="form-label">Instagram URL</label>
                                    <input type="text" name="instagram" class="form-control"
                                        value="{{ old('instagram', $contact->instagram ?? '') }}"
                                        placeholder="Enter Instagram URL">
                                </div>

                                <!-- Youtube -->
                                <div class="col-md-4 mb-0">
                                    <label class="form-label">YouTube URL</label>
                                    <input type="text" name="youtube" class="form-control"
                                        value="{{ old('youtube', $contact->youtube ?? '') }}"
                                        placeholder="Enter YouTube URL">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- SUBMIT BAR -->
            <div class="card mt-4">
                <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span class="text-muted small">All changes take effect immediately across the Contact Us page and
                        Footer.</span>
                    <button type="submit" class="btn btn-primary px-4">
                        Update Contact &amp; Footer Details
                    </button>
                </div>
            </div>

        </form>
    </div>

@endsection

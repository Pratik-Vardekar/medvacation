@extends('layouts.admin')

@section('title', 'Homepage Sections Manager')

@section('content')
    <div class="container-fluid">
        <div
            class="page-title-head d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-4">
            <div>
                <h4 class="page-main-title fw-bold mb-1">Homepage Sections</h4>
                <p class="text-muted mb-0 small">Manage all dynamic sections, cards, icons, and backgrounds on the Homepage
                </p>
            </div>
            <div class="d-flex gap-2 mt-2 mt-md-0 p-4">
                <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-primary btn-sm">
                    <i class="ti ti-external-link me-1"></i> Preview Homepage
                </a>
                <button type="submit" form="homeSectionsForm" class="btn btn-primary btn-sm">
                    <i class="ti ti-device-floppy me-1"></i> Save All Changes
                </button>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="ti ti-circle-check me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @php
            $tab = $activeTab ?? 'hero_features';
        @endphp

        <form action="{{ route('admin.home-sections.update') }}" method="POST" enctype="multipart/form-data"
            id="homeSectionsForm">
            @csrf
            <input type="hidden" name="active_tab" id="active_tab_input" value="{{ $tab }}">

            <!-- Navigation Tabs -->
            <ul class="nav nav-pills flex-wrap bg-white rounded shadow-sm p-2 mb-4 gap-1" id="homeSectionTabs"
                role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold {{ $tab === 'hero_features' ? 'active' : '' }}"
                        data-tab-name="hero_features" data-bs-toggle="pill" data-bs-target="#tab-hero-features"
                        type="button" role="tab">
                        <i class="ti ti-layout-grid me-1"></i> Hero Features
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold {{ $tab === 'about_stats' ? 'active' : '' }}"
                        data-tab-name="about_stats" data-bs-toggle="pill" data-bs-target="#tab-about-stats" type="button"
                        role="tab">
                        <i class="ti ti-info-circle me-1"></i> About & Stats
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold {{ $tab === 'travel' ? 'active' : '' }}" data-tab-name="travel"
                        data-bs-toggle="pill" data-bs-target="#tab-travel" type="button" role="tab">
                        <i class="ti ti-plane-departure me-1"></i> Travel Experience
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold {{ $tab === 'experience' ? 'active' : '' }}"
                        data-tab-name="experience" data-bs-toggle="pill" data-bs-target="#tab-experience" type="button"
                        role="tab">
                        <i class="ti ti-cards me-1"></i> Experience Cards
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold {{ $tab === 'why' ? 'active' : '' }}" data-tab-name="why"
                        data-bs-toggle="pill" data-bs-target="#tab-why" type="button" role="tab">
                        <i class="ti ti-star me-1"></i> Why Choose Us
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold {{ $tab === 'emergency' ? 'active' : '' }}"
                        data-tab-name="emergency" data-bs-toggle="pill" data-bs-target="#tab-emergency" type="button"
                        role="tab">
                        <i class="ti ti-ambulance me-1"></i> Emergency Care
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold {{ $tab === 'headers' ? 'active' : '' }}" data-tab-name="headers"
                        data-bs-toggle="pill" data-bs-target="#tab-headers" type="button" role="tab">
                        <i class="ti ti-layout-navbar me-1"></i> Services & Testimonials Headers
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold {{ $tab === 'advantage' ? 'active' : '' }}"
                        data-tab-name="advantage" data-bs-toggle="pill" data-bs-target="#tab-advantage" type="button"
                        role="tab">
                        <i class="ti ti-award me-1"></i> Advantage Section
                    </button>
                </li>
            </ul>

            <div class="tab-content">
                <!-- ==========================================
                                                                     TAB 0A: HERO FEATURES
                                                                     ========================================== -->
                <div class="tab-pane fade {{ $tab === 'hero_features' ? 'show active' : '' }}" id="tab-hero-features"
                    role="tabpanel">
                    <div class="card border-0 shadow-sm mb-4">
                        <div
                            class="card-header bg-white py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <h5 class="card-title mb-0 fw-bold text-primary">Hero Feature Cards
                                    ({{ $heroFeatures->count() }})</h5>
                                <small class="text-muted">Cards shown inside the bottom bar of the homepage Hero
                                    Banner</small>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                @forelse ($heroFeatures as $feature)
                                    <div class="col-12 col-md-6">
                                        <div class="border rounded p-3 bg-light h-100">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="badge bg-primary-subtle text-primary">Feature
                                                    #{{ $feature->sr_no }}</span>
                                                <a href="{{ route('admin.features.edit', $feature->id) }}"
                                                    class="small text-decoration-none">Full Edit →</a>
                                            </div>
                                            <div class="row g-2 align-items-center">
                                                <div class="col-4 col-sm-3 text-center">
                                                    <div class="p-2 bg-white border rounded mb-1">
                                                        <img id="heroFeatPreview{{ $feature->id }}"
                                                            src="{{ $feature->icon_url }}"
                                                            style="height: 44px; width: 44px; object-fit: contain;"
                                                            alt="{{ $feature->title }}"
                                                            onerror="this.onerror=null; this.src='{{ asset('frontend/images/icons/care.png') }}';">
                                                    </div>
                                                    <input type="file" name="hero_features[{{ $feature->id }}][icon]"
                                                        class="form-control form-control-sm" accept="image/*"
                                                        onchange="previewImage(event, 'heroFeatPreview{{ $feature->id }}')">
                                                </div>
                                                <div class="col-8 col-sm-9">
                                                    <div class="row g-2 mb-2">
                                                        <div class="col-8">
                                                            <label class="form-label small fw-semibold">Title</label>
                                                            <input type="text"
                                                                name="hero_features[{{ $feature->id }}][title]"
                                                                class="form-control form-control-sm"
                                                                value="{{ $feature->title }}" required>
                                                        </div>
                                                        <div class="col-4">
                                                            <label class="form-label small fw-semibold">Order</label>
                                                            <input type="number"
                                                                name="hero_features[{{ $feature->id }}][sr_no]"
                                                                class="form-control form-control-sm"
                                                                value="{{ $feature->sr_no }}" min="1">
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <label class="form-label small fw-semibold">Subtitle /
                                                            Description</label>
                                                        <input type="text"
                                                            name="hero_features[{{ $feature->id }}][description]"
                                                            class="form-control form-control-sm"
                                                            value="{{ $feature->description }}" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-center text-muted py-4">
                                        No hero features found. <a href="{{ route('admin.features.create') }}">Add your
                                            first feature</a>.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ==========================================
                                    TAB 0B: HOMEPAGE ABOUT US & STATS
                            ========================================== -->
                <div class="tab-pane fade {{ $tab === 'about_stats' ? 'show active' : '' }}" id="tab-about-stats"
                    role="tabpanel">
                    <div class="card border-0 shadow-sm mb-4">
                        <div
                            class="card-header bg-white py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <h5 class="card-title mb-0 fw-bold text-primary">About Us Section (Homepage)</h5>
                                <small class="text-muted">Controls the globe graphic, rotating badge, headline, paragraph,
                                    and CTA button</small>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-12 col-md-4">
                                    <label class="form-label fw-semibold">Homepage Globe / Graphic Image</label>
                                    <div class="border rounded p-2 text-center bg-light mb-2">
                                        <img id="homeAboutGlobePreview"
                                            src="{{ $about?->home_about_image_url ?? asset('frontend/images/about-globe.png') }}"
                                            class="img-fluid rounded" style="max-height: 170px; object-fit: contain;"
                                            alt="About Graphic">
                                    </div>
                                    <input type="file" name="home_about_image" class="form-control form-control-sm"
                                        accept="image/*" onchange="previewImage(event, 'homeAboutGlobePreview')">
                                </div>

                                <div class="col-12 col-md-8">
                                    <div class="row g-3">
                                        <div class="col-12 col-sm-6">
                                            <label class="form-label fw-semibold">Section Label / Subtitle</label>
                                            <input type="text" name="about[about_subtitle]" class="form-control"
                                                value="{{ old('about.about_subtitle', $about->about_subtitle ?? 'ABOUT US') }}"
                                                placeholder="ABOUT US">
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <label class="form-label fw-semibold">Experience Center Symbol</label>
                                            <input type="text" name="about[experience_years]" class="form-control"
                                                value="{{ old('about.experience_years', $about->experience_years ?? '+') }}"
                                                placeholder="+ or 10+">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-semibold">Circular Rotating Badge Text</label>
                                            <input type="text" name="about[experience_badge_text]"
                                                class="form-control"
                                                value="{{ old('about.experience_badge_text', $about->experience_badge_text ?? 'EXPERIENCE · 10+ YEARS OF TRUSTED EXPERIENCE · 10+ YEARS OF TRUSTED') }}">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-semibold">Main Headline (supports
                                                &lt;span&gt;...&lt;/span&gt;)</label>
                                            <textarea name="about[main_title]" class="form-control" rows="2">{{ old('about.main_title', $about->main_title ?? "Connecting <span>international</span> patients with India's leading hospitals and specialists, we deliver personalized healthcare solutions with complete medical travel support—from consultation to recovery.") }}</textarea>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-semibold">Description Paragraph</label>
                                            <textarea name="about[about_description_1]" class="form-control" rows="3">{{ old('about.about_description_1', $about->about_description_1 ?? "MED VACATION is a leading medical tourism company linking global patients with India's premier medical facilities and specialists. We provide bespoke healthcare solutions, seamlessly integrating top-notch medical care with exceptional travel experiences.") }}</textarea>
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <label class="form-label fw-semibold">Button Text</label>
                                            <input type="text" name="about[about_btn_text]" class="form-control"
                                                value="{{ old('about.about_btn_text', $about->about_btn_text ?? 'Explore More') }}">
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <label class="form-label fw-semibold">Button Link / URL</label>
                                            <input type="text" name="about[about_btn_link]" class="form-control"
                                                value="{{ old('about.about_btn_link', $about->about_btn_link ?? route('about')) }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="card-title mb-0 fw-bold text-primary">Statistics Counters (4 Metrics)</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                @php
                                    $statDefaults = [
                                        1 => ['num' => '300', 'sfx' => '+', 'lbl' => 'Top Hospitals'],
                                        2 => ['num' => '300', 'sfx' => '+', 'lbl' => 'Specialist Doctors'],
                                        3 => ['num' => '120', 'sfx' => '+', 'lbl' => 'Medical Treatments'],
                                        4 => ['num' => '98', 'sfx' => '%', 'lbl' => 'Patient Satisfaction'],
                                    ];
                                @endphp
                                @foreach ($statDefaults as $n => $def)
                                    @php
                                        $numField = "stat_{$n}_number";
                                        $sfxField = "stat_{$n}_suffix";
                                        $lblField = "stat_{$n}_label";
                                    @endphp
                                    <div class="col-12 col-sm-6 col-xl-3">
                                        <div class="p-3 border rounded bg-light h-100">
                                            <h6 class="fw-bold text-dark mb-2">Stat #{{ $n }}</h6>
                                            <div class="mb-2">
                                                <label class="form-label small fw-semibold">Target Number</label>
                                                <input type="text" name="about[{{ $numField }}]"
                                                    class="form-control form-control-sm"
                                                    value="{{ old("about.{$numField}", $about->$numField ?? $def['num']) }}">
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label small fw-semibold">Suffix</label>
                                                <input type="text" name="about[{{ $sfxField }}]"
                                                    class="form-control form-control-sm"
                                                    value="{{ old("about.{$sfxField}", $about->$sfxField ?? $def['sfx']) }}">
                                            </div>
                                            <div>
                                                <label class="form-label small fw-semibold">Label</label>
                                                <input type="text" name="about[{{ $lblField }}]"
                                                    class="form-control form-control-sm"
                                                    value="{{ old("about.{$lblField}", $about->$lblField ?? $def['lbl']) }}">
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ==========================================
                                                                     TAB 1: TRAVEL EXPERIENCE SECTION
                                                                     ========================================== -->
                <div class="tab-pane fade {{ $tab === 'travel' ? 'show active' : '' }}" id="tab-travel" role="tabpanel">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="card-title mb-0 fw-bold text-primary">Travel Experience Banner & Title</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold">Section Heading Title</label>
                                    <textarea name="travel_title" class="form-control" rows="3"
                                        placeholder="We Provide Tailored Medical &amp;<br />Travel Experiences">{{ old('travel_title', $setting->travel_title) }}</textarea>
                                    <small class="text-muted">HTML <code>&lt;br /&gt;</code> allowed for line
                                        breaks.</small>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Background Image</label>
                                    <div class="border rounded p-2 text-center bg-light mb-2">
                                        <img id="travelBgPreview" src="{{ $setting->travel_bg_image_url }}"
                                            class="img-fluid rounded" style="max-height: 110px; object-fit: cover;"
                                            alt="Travel BG">
                                    </div>
                                    <input type="file" name="travel_bg_image" class="form-control form-control-sm"
                                        accept="image/*" onchange="previewImage(event, 'travelBgPreview')">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div
                            class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0 fw-bold">Text Slider Quotes ({{ $travelSlides->count() }})</h5>
                            <button type="button" class="btn btn-sm btn-primary"
                                onclick="openAddItemModal('travel_slide', 'Add Travel Experience Slide', 'travel', {showImage: false, showLink: false, showBadge: false})">
                                <i class="ti ti-plus me-1"></i> Add Slide Text
                            </button>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                @forelse ($travelSlides as $slide)
                                    <div class="col-md-6">
                                        <div class="border rounded p-3 bg-light h-100">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="badge bg-primary-subtle text-primary">Slide
                                                    #{{ $slide->sort_order }}</span>
                                                <button type="button" class="btn btn-xs btn-outline-danger"
                                                    onclick="confirmDeleteItem({{ $slide->id }}, 'travel')">
                                                    <i class="ti ti-trash"></i> Remove
                                                </button>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label small fw-semibold">Label (Admin Only)</label>
                                                <input type="text" name="items[{{ $slide->id }}][title]"
                                                    class="form-control form-control-sm" value="{{ $slide->title }}">
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label small fw-semibold">Quote / Slide Text</label>
                                                <textarea name="items[{{ $slide->id }}][description]" class="form-control form-control-sm" rows="3"
                                                    required>{{ $slide->description }}</textarea>
                                            </div>
                                            <div>
                                                <label class="form-label small fw-semibold">Sort Order</label>
                                                <input type="number" name="items[{{ $slide->id }}][sort_order]"
                                                    class="form-control form-control-sm" value="{{ $slide->sort_order }}"
                                                    min="1">
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-center text-muted py-4">No travel slides added yet.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ==========================================
                                                                     TAB 2: EXPERIENCE CARDS SLIDER
                                                                     ========================================== -->
                <div class="tab-pane fade {{ $tab === 'experience' ? 'show active' : '' }}" id="tab-experience"
                    role="tabpanel">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="card-title mb-0 fw-bold text-primary">Experience Slider Background</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row align-items-center g-3">
                                <div class="col-md-4">
                                    <img id="experienceBgPreview" src="{{ $setting->experience_bg_image_url }}"
                                        class="img-fluid rounded border" style="max-height: 120px; object-fit: cover;"
                                        alt="Experience BG">
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold">Change Section Background Image</label>
                                    <input type="file" name="experience_bg_image" class="form-control"
                                        accept="image/*" onchange="previewImage(event, 'experienceBgPreview')">
                                    <small class="text-muted">Spans behind the Experience Cards slider & Why Choose Us
                                        section.</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div
                            class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0 fw-bold">Experience Cards ({{ $experienceCards->count() }})</h5>
                            <button type="button" class="btn btn-sm btn-primary"
                                onclick="openAddItemModal('experience_card', 'Add Experience Card', 'experience', {showImage: true, showLink: true, showBadge: false, imageLabel: 'Card Image'})">
                                <i class="ti ti-plus me-1"></i> Add Card
                            </button>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                @forelse ($experienceCards as $card)
                                    <div class="col-md-6">
                                        <div class="border rounded p-3 bg-light h-100">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <span class="badge bg-primary-subtle text-primary">Card
                                                    #{{ $card->sort_order }}</span>
                                                <button type="button" class="btn btn-xs btn-outline-danger"
                                                    onclick="confirmDeleteItem({{ $card->id }}, 'experience')">
                                                    <i class="ti ti-trash"></i> Remove
                                                </button>
                                            </div>
                                            <div class="row g-2 mb-2">
                                                <div class="col-4 text-center">
                                                    <img id="itemPreview{{ $card->id }}"
                                                        src="{{ $card->image_url }}"
                                                        class="img-fluid rounded border mb-1"
                                                        style="height: 85px; width: 100%; object-fit: cover;"
                                                        alt="Card">
                                                    <input type="file" name="items[{{ $card->id }}][image]"
                                                        class="form-control form-control-sm" accept="image/*"
                                                        onchange="previewImage(event, 'itemPreview{{ $card->id }}')">
                                                </div>
                                                <div class="col-8">
                                                    <div class="mb-2">
                                                        <label class="form-label small fw-semibold">Title (supports &lt;br
                                                            /&gt;)</label>
                                                        <input type="text" name="items[{{ $card->id }}][title]"
                                                            class="form-control form-control-sm"
                                                            value="{{ $card->title }}" required>
                                                    </div>
                                                    <div class="row g-2">
                                                        <div class="col-8">
                                                            <label class="form-label small fw-semibold">Card Link</label>
                                                            <input type="text" name="items[{{ $card->id }}][link]"
                                                                class="form-control form-control-sm"
                                                                value="{{ $card->link }}">
                                                        </div>
                                                        <div class="col-4">
                                                            <label class="form-label small fw-semibold">Order</label>
                                                            <input type="number"
                                                                name="items[{{ $card->id }}][sort_order]"
                                                                class="form-control form-control-sm"
                                                                value="{{ $card->sort_order }}" min="1">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div>
                                                <label class="form-label small fw-semibold">Description</label>
                                                <textarea name="items[{{ $card->id }}][description]" class="form-control form-control-sm" rows="2">{{ $card->description }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-center text-muted py-4">No experience cards added yet.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ==========================================
                                                                     TAB 3: WHY CHOOSE US
                                                                     ========================================== -->
                <div class="tab-pane fade {{ $tab === 'why' ? 'show active' : '' }}" id="tab-why" role="tabpanel">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="card-title mb-0 fw-bold text-primary">Why Choose Us Header</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Section Label / Subtitle</label>
                                    <input type="text" name="why_subtitle" class="form-control"
                                        value="{{ old('why_subtitle', $setting->why_subtitle) }}"
                                        placeholder="WHY CHOOSE US">
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold">Main Heading Title</label>
                                    <textarea name="why_title" class="form-control" rows="3">{{ old('why_title', $setting->why_title) }}</textarea>
                                    <small class="text-muted">Use <code>&lt;br /&gt;</code> for multi-line title.</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div
                            class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0 fw-bold">Why Choose Us Features ({{ $whyFeatures->count() }})</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                @forelse ($whyFeatures as $item)
                                    <div class="col-md-6">
                                        <div class="border rounded p-3 bg-light h-100">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="badge bg-primary-subtle text-primary">Feature
                                                    #{{ $item->sort_order }}</span>
                                                <button type="button" class="btn btn-xs btn-outline-danger"
                                                    onclick="confirmDeleteItem({{ $item->id }}, 'why')">
                                                    <i class="ti ti-trash"></i> Remove
                                                </button>
                                            </div>
                                            <div class="row g-2 mb-2 align-items-center">
                                                <div class="col-3 text-center">
                                                    <div class="p-2 bg-dark rounded mb-1">
                                                        <img id="itemPreview{{ $item->id }}"
                                                            src="{{ $item->image_url }}"
                                                            style="height: 40px; width: 40px; object-fit: contain;"
                                                            alt="Icon">
                                                    </div>
                                                    <input type="file" name="items[{{ $item->id }}][image]"
                                                        class="form-control form-control-sm" accept="image/*"
                                                        onchange="previewImage(event, 'itemPreview{{ $item->id }}')">
                                                </div>
                                                <div class="col-9">
                                                    <div class="row g-2">
                                                        <div class="col-8">
                                                            <label class="form-label small fw-semibold">Title</label>
                                                            <input type="text"
                                                                name="items[{{ $item->id }}][title]"
                                                                class="form-control form-control-sm"
                                                                value="{{ $item->title }}" required>
                                                        </div>
                                                        <div class="col-4">
                                                            <label class="form-label small fw-semibold">Order</label>
                                                            <input type="number"
                                                                name="items[{{ $item->id }}][sort_order]"
                                                                class="form-control form-control-sm"
                                                                value="{{ $item->sort_order }}" min="1">
                                                        </div>
                                                    </div>
                                                    <div class="mt-2">
                                                        <label class="form-label small fw-semibold">Description</label>
                                                        <textarea name="items[{{ $item->id }}][description]" class="form-control form-control-sm" rows="2">{{ $item->description }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-center text-muted py-4">No features added yet.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ==========================================
                                                                     TAB 4: EMERGENCY MEDICAL CARE
                                                                     ========================================== -->
                <div class="tab-pane fade {{ $tab === 'emergency' ? 'show active' : '' }}" id="tab-emergency"
                    role="tabpanel">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="card-title mb-0 fw-bold text-primary">Emergency Section Main Content</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Main Title</label>
                                    <textarea name="emergency_title" class="form-control" rows="2">{{ old('emergency_title', $setting->emergency_title) }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Right Image Overlay Title</label>
                                    <textarea name="emergency_image_title" class="form-control" rows="2">{{ old('emergency_image_title', $setting->emergency_image_title) }}</textarea>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Phone Number 1</label>
                                    <input type="text" name="emergency_phone_1" class="form-control"
                                        value="{{ old('emergency_phone_1', $setting->emergency_phone_1) }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Phone Number 2</label>
                                    <input type="text" name="emergency_phone_2" class="form-control"
                                        value="{{ old('emergency_phone_2', $setting->emergency_phone_2) }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Right Doctor Image</label>
                                    <div class="d-flex align-items-center gap-2">
                                        <img id="emergencyImgPreview" src="{{ $setting->emergency_image_url }}"
                                            style="height: 45px; width: 65px; object-fit: cover; border-radius: 6px;"
                                            alt="Emergency">
                                        <input type="file" name="emergency_image" class="form-control form-control-sm"
                                            accept="image/*" onchange="previewImage(event, 'emergencyImgPreview')">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Description</label>
                                    <textarea name="emergency_description" class="form-control" rows="2">{{ old('emergency_description', $setting->emergency_description) }}</textarea>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">Button 1 Text</label>
                                    <input type="text" name="emergency_btn_1_text" class="form-control"
                                        value="{{ old('emergency_btn_1_text', $setting->emergency_btn_1_text) }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">Button 1 URL</label>
                                    <input type="text" name="emergency_btn_1_url" class="form-control"
                                        value="{{ old('emergency_btn_1_url', $setting->emergency_btn_1_url) }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">Button 2 Text</label>
                                    <input type="text" name="emergency_btn_2_text" class="form-control"
                                        value="{{ old('emergency_btn_2_text', $setting->emergency_btn_2_text) }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">Button 2 URL</label>
                                    <input type="text" name="emergency_btn_2_url" class="form-control"
                                        value="{{ old('emergency_btn_2_url', $setting->emergency_btn_2_url) }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div
                            class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0 fw-bold">Bottom Emergency Highlights
                                ({{ $emergencyFeatures->count() }})</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                @forelse ($emergencyFeatures as $item)
                                    <div class="col-md-6">
                                        <div class="border rounded p-3 bg-light h-100">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="badge bg-primary-subtle text-primary">Highlight
                                                    #{{ $item->sort_order }}</span>
                                                <button type="button" class="btn btn-xs btn-outline-danger"
                                                    onclick="confirmDeleteItem({{ $item->id }}, 'emergency')">
                                                    <i class="ti ti-trash"></i> Remove
                                                </button>
                                            </div>
                                            <div class="row g-2 align-items-center">
                                                <div class="col-3 text-center">
                                                    <div class="p-2 bg-white border rounded mb-1">
                                                        <img id="itemPreview{{ $item->id }}"
                                                            src="{{ $item->image_url }}"
                                                            style="height: 40px; width: 40px; object-fit: contain; background-color: black"
                                                            alt="Icon">
                                                    </div>
                                                    <input type="file" name="items[{{ $item->id }}][image]"
                                                        class="form-control form-control-sm" accept="image/*"
                                                        onchange="previewImage(event, 'itemPreview{{ $item->id }}')">
                                                </div>
                                                <div class="col-9">
                                                    <div class="row g-2 mb-2">
                                                        <div class="col-6">
                                                            <label class="form-label small fw-semibold">Title</label>
                                                            <input type="text"
                                                                name="items[{{ $item->id }}][title]"
                                                                class="form-control form-control-sm"
                                                                value="{{ $item->title }}" required>
                                                        </div>
                                                        <div class="col-3">
                                                            <label class="form-label small fw-semibold">Badge</label>
                                                            <input type="text"
                                                                name="items[{{ $item->id }}][badge_text]"
                                                                class="form-control form-control-sm"
                                                                value="{{ $item->badge_text }}" placeholder="e.g. 24/7">
                                                        </div>
                                                        <div class="col-3">
                                                            <label class="form-label small fw-semibold">Order</label>
                                                            <input type="number"
                                                                name="items[{{ $item->id }}][sort_order]"
                                                                class="form-control form-control-sm"
                                                                value="{{ $item->sort_order }}" min="1">
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <label class="form-label small fw-semibold">Description</label>
                                                        <textarea name="items[{{ $item->id }}][description]" class="form-control form-control-sm" rows="2">{{ $item->description }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-center text-muted py-4">No highlights added yet.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ==========================================
                                TAB 5: MED VACATION ADVANTAGE SECTION
                    ========================================== -->
                <div class="tab-pane fade {{ $tab === 'advantage' ? 'show active' : '' }}" id="tab-advantage"
                    role="tabpanel">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="card-title mb-0 fw-bold text-primary">Advantage Section Content & Image</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Main Heading</label>
                                    <input type="text" name="advantage_title" class="form-control"
                                        value="{{ old('advantage_title', $setting->advantage_title) }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Subtitle</label>
                                    <input type="text" name="advantage_subtitle" class="form-control"
                                        value="{{ old('advantage_subtitle', $setting->advantage_subtitle) }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Right Doctor Image</label>
                                    <div class="border rounded p-2 text-center bg-light mb-2">
                                        <img id="advantageImgPreview" src="{{ $setting->advantage_image_url }}"
                                            class="img-fluid rounded" style="max-height: 110px; object-fit: cover;"
                                            alt="Advantage">
                                    </div>
                                    <input type="file" name="advantage_image" class="form-control form-control-sm"
                                        accept="image/*" onchange="previewImage(event, 'advantageImgPreview')">
                                </div>
                                <div class="col-md-8">
                                    <div class="row g-3">
                                        <div class="col-md-12">
                                            <label class="form-label fw-semibold">Right Image Overlay Heading</label>
                                            <input type="text" name="advantage_image_title" class="form-control"
                                                value="{{ old('advantage_image_title', $setting->advantage_image_title) }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Button Text</label>
                                            <input type="text" name="advantage_btn_text" class="form-control"
                                                value="{{ old('advantage_btn_text', $setting->advantage_btn_text) }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Button Link / URL</label>
                                            <input type="text" name="advantage_btn_url" class="form-control"
                                                value="{{ old('advantage_btn_url', $setting->advantage_btn_url) }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div
                            class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0 fw-bold">Advantage Features ({{ $advantageFeatures->count() }})
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                @forelse ($advantageFeatures as $item)
                                    <div class="col-md-6">
                                        <div class="border rounded p-3 bg-light h-100">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="badge bg-primary-subtle text-primary">Advantage
                                                    #{{ $item->sort_order }}</span>
                                                <button type="button" class="btn btn-xs btn-outline-danger"
                                                    onclick="confirmDeleteItem({{ $item->id }}, 'advantage')">
                                                    <i class="ti ti-trash"></i> Remove
                                                </button>
                                            </div>
                                            <div class="row g-2 align-items-center">
                                                <div class="col-3 text-center">
                                                    <div class="p-2 bg-white border rounded mb-1">
                                                        <img id="itemPreview{{ $item->id }}"
                                                            src="{{ $item->image_url }}"
                                                            style="height: 40px; width: 40px; object-fit: cover; background-color: black"
                                                            alt="Icon">
                                                    </div>
                                                    <input type="file" name="items[{{ $item->id }}][image]"
                                                        class="form-control form-control-sm" accept="image/*"
                                                        onchange="previewImage(event, 'itemPreview{{ $item->id }}')">
                                                </div>
                                                <div class="col-9">
                                                    <div class="row g-2 mb-2">
                                                        <div class="col-8">
                                                            <label class="form-label small fw-semibold">Title (supports
                                                                &lt;br /&gt;)</label>
                                                            <input type="text"
                                                                name="items[{{ $item->id }}][title]"
                                                                class="form-control form-control-sm"
                                                                value="{{ $item->title }}" required>
                                                        </div>
                                                        <div class="col-4">
                                                            <label class="form-label small fw-semibold">Order</label>
                                                            <input type="number"
                                                                name="items[{{ $item->id }}][sort_order]"
                                                                class="form-control form-control-sm"
                                                                value="{{ $item->sort_order }}" min="1">
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <label class="form-label small fw-semibold">Description</label>
                                                        <textarea name="items[{{ $item->id }}][description]" class="form-control form-control-sm" rows="2">{{ $item->description }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-center text-muted py-4">No advantage features added yet.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ==========================================
                                                                     TAB 6: SERVICES & TESTIMONIALS HEADERS
                                                                     ========================================== -->
                <div class="tab-pane fade {{ $tab === 'headers' ? 'show active' : '' }}" id="tab-headers"
                    role="tabpanel">
                    <div class="card border-0 shadow-sm mb-4">
                        <div
                            class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0 fw-bold text-primary">Services Section Header</h5>
                            <a href="{{ route('admin.services.index') }}" class="btn btn-sm btn-outline-primary">
                                <i class="ti ti-external-link me-1"></i> Manage Services List
                            </a>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Background Watermark Text</label>
                                    <input type="text" name="services_bg_title" class="form-control"
                                        value="{{ old('services_bg_title', $setting->services_bg_title) }}">
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold">Main Heading</label>
                                    <input type="text" name="services_title" class="form-control"
                                        value="{{ old('services_title', $setting->services_title) }}">
                                    <small class="text-muted">Use <code>&lt;span&gt;...&lt;/span&gt;</code> for accent
                                        text.</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Explore Button Text</label>
                                    <input type="text" name="services_btn_text" class="form-control"
                                        value="{{ old('services_btn_text', $setting->services_btn_text) }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Explore Button URL</label>
                                    <input type="text" name="services_btn_url" class="form-control"
                                        value="{{ old('services_btn_url', $setting->services_btn_url) }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div
                            class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0 fw-bold text-primary">Testimonials Section Header</h5>
                            <a href="{{ route('admin.testimonials.index') }}" class="btn btn-sm btn-outline-primary">
                                <i class="ti ti-external-link me-1"></i> Manage Testimonials
                            </a>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Section Label</label>
                                    <input type="text" name="testimonial_label" class="form-control"
                                        value="{{ old('testimonial_label', $setting->testimonial_label) }}">
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold">Main Heading</label>
                                    <textarea name="testimonial_title" class="form-control" rows="2">{{ old('testimonial_title', $setting->testimonial_title) }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Button Text</label>
                                    <input type="text" name="testimonial_btn_text" class="form-control"
                                        value="{{ old('testimonial_btn_text', $setting->testimonial_btn_text) }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Button URL</label>
                                    <input type="text" name="testimonial_btn_url" class="form-control"
                                        value="{{ old('testimonial_btn_url', $setting->testimonial_btn_url) }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <span class="text-muted small">Remember to save after modifying fields or existing items.</span>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="ti ti-device-floppy me-1"></i> Save All Changes
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Add New Item Modal (Outside Main Form) -->
    <div class="modal fade" id="addItemModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('admin.home-sections.items.store') }}" method="POST" enctype="multipart/form-data"
                class="modal-content">
                @csrf
                <input type="hidden" name="section_type" id="modal_section_type">
                <input type="hidden" name="active_tab" id="modal_active_tab">

                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="addItemModalTitle">Add New Item</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description / Content</label>
                        <textarea name="description" class="form-control" rows="3" required></textarea>
                    </div>

                    <div class="mb-3" id="modalImageGroup">
                        <label class="form-label fw-semibold" id="modalImageLabel">Image / Icon</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>

                    <div class="mb-3" id="modalLinkGroup">
                        <label class="form-label fw-semibold">Link / URL</label>
                        <input type="text" name="link" class="form-control" placeholder="/services">
                    </div>

                    <div class="mb-3" id="modalBadgeGroup">
                        <label class="form-label fw-semibold">Badge Overlay Text (optional)</label>
                        <input type="text" name="badge_text" class="form-control" placeholder="e.g. 24/7">
                    </div>

                    <div>
                        <label class="form-label fw-semibold">Display Order</label>
                        <input type="number" name="sort_order" class="form-control" value="1" min="1">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-plus me-1"></i> Save Item
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Item Hidden Form -->
    <form id="deleteItemForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
        <input type="hidden" name="active_tab" id="delete_active_tab">
    </form>

    <script>
        function previewImage(event, targetId) {
            const reader = new FileReader();
            reader.onload = function() {
                const el = document.getElementById(targetId);
                if (el) el.src = reader.result;
            };
            if (event.target.files && event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            }
        }

        document.querySelectorAll('#homeSectionTabs button[data-tab-name]').forEach(function(btn) {
            btn.addEventListener('shown.bs.tab', function() {
                document.getElementById('active_tab_input').value = this.getAttribute('data-tab-name');
            });
        });

        function openAddItemModal(sectionType, modalTitle, activeTab, options) {
            document.getElementById('modal_section_type').value = sectionType;
            document.getElementById('modal_active_tab').value = activeTab;
            document.getElementById('addItemModalTitle').textContent = modalTitle;

            document.getElementById('modalImageGroup').style.display = options.showImage ? 'block' : 'none';
            if (options.imageLabel) {
                document.getElementById('modalImageLabel').textContent = options.imageLabel;
            }
            document.getElementById('modalLinkGroup').style.display = options.showLink ? 'block' : 'none';
            document.getElementById('modalBadgeGroup').style.display = options.showBadge ? 'block' : 'none';

            const modal = new bootstrap.Modal(document.getElementById('addItemModal'));
            modal.show();
        }

        function confirmDeleteItem(itemId, activeTab) {
            if (confirm('Are you sure you want to remove this item?')) {
                const form = document.getElementById('deleteItemForm');
                document.getElementById('delete_active_tab').value = activeTab;
                form.action = '{{ url('admin/home-sections/items') }}/' + itemId;
                form.submit();
            }
        }
    </script>
@endsection

@extends('layouts.app')

@section('content')
    @php
        $heroTitle = $page->hero_title ?? 'Career';
        $sectionLabel = $page->section_label ?? 'Join Our Team';
        $sectionTitle = !empty($page?->section_title)
            ? $page->section_title
            : "Build a Career <br>\n<span>That Makes a Difference</span>";
        $sectionDescription = !empty($page?->section_description)
            ? $page->section_description
            : 'At Med Vacation, we’re always looking for passionate and dedicated professionals who want to make a meaningful difference in the healthcare and tourism industry.';
        $benefitsLabel = $page->benefits_label ?? 'WHY JOIN US';
        $benefitsTitle = !empty($page?->benefits_title) ? $page->benefits_title : 'Why Join <span>Med Vacation?</span>';
        $defaultApplyEmail = $page->apply_email ?? 'info@medvacations.care';

        $displayJobs =
            isset($jobs) && $jobs->count() > 0
                ? $jobs
                : collect([
                    (object) [
                        'formatted_number' => '01',
                        'image_url' => 'https://www.medvacation.care/img/caree1.webp',
                        'title' => 'Medical Tourism Coordinator',
                        'subtitle' => 'Manage. Coordinate. Care.',
                        'description' =>
                            'Manage travel, treatment, and logistical arrangements for international patients. You’ll work closely with patients, hospitals, and service providers to ensure a smooth and well-coordinated medical journey.',
                        'meta_label' => 'Preferred:',
                        'meta_text' => 'Background in healthcare, hospitality, or medical tourism.',
                        'button_text' => 'Apply Now',
                        'apply_href' =>
                            'mailto:info@medvacations.care?subject=Application%20-%20Medical%20Tourism%20Coordinator',
                    ],
                    (object) [
                        'formatted_number' => '02',
                        'image_url' => 'https://www.medvacation.care/img/Travel-agent.jpg',
                        'title' => 'Travel Consultant',
                        'subtitle' => 'Plan Experiences. Create Journeys.',
                        'description' =>
                            'Design wellness-focused travel experiences tailored to individual client needs. From accommodation and transportation to local experiences, help create comfortable and memorable journeys for our clients.',
                        'meta_label' => 'Required:',
                        'meta_text' => 'Experience in tourism, travel agencies, or hospitality.',
                        'button_text' => 'Apply Now',
                        'apply_href' => 'mailto:info@medvacations.care?subject=Application%20-%20Travel%20Consultant',
                    ],
                    (object) [
                        'formatted_number' => '03',
                        'image_url' => 'https://www.medvacation.care/img/Travel%20Consultant.jpg',
                        'title' => 'Senior Travel Consultant',
                        'subtitle' => 'Lead. Mentor. Deliver Excellence.',
                        'description' =>
                            'Lead premium wellness and medical travel planning while managing complex itineraries and client requirements. You’ll also mentor junior consultants and help maintain the high level of service our clients expect.',
                        'meta_label' => 'Required:',
                        'meta_text' => 'Strong experience in luxury tourism, travel planning, or premium hospitality.',
                        'button_text' => 'Apply Now',
                        'apply_href' =>
                            'mailto:info@medvacations.care?subject=Application%20-%20Senior%20Travel%20Consultant',
                    ],
                ]);

        $displayBenefits =
            isset($benefits) && $benefits->count() > 0
                ? $benefits
                : collect([
                    (object) [
                        'formatted_number' => '01',
                        'title' => 'Meaningful Work',
                        'description' => 'Be part of journeys that can genuinely change lives.',
                    ],
                    (object) [
                        'formatted_number' => '02',
                        'title' => 'Professional Growth',
                        'description' =>
                            'Develop your skills across healthcare, tourism, and international patient services.',
                    ],
                    (object) [
                        'formatted_number' => '03',
                        'title' => 'People-First Culture',
                        'description' => 'Work with a team that values empathy, professionalism, and collaboration.',
                    ],
                    (object) [
                        'formatted_number' => '04',
                        'title' => 'Global Exposure',
                        'description' =>
                            'Interact with international patients, healthcare providers, and travel partners.',
                    ],
                ]);
    @endphp

    <!-- =========================================================
                                       CAREER HERO
                                    ========================================================= -->
    <section class="breadcrumb-hero">
        <div class="breadcrumb-hero-bg"></div>

        <div class="container">
            <div class="breadcrumb-hero-content reveal-up">
                <h1>{{ $heroTitle }}</h1>

                <div class="about-breadcrumb">
                    <a href="{{ route('home') }}">Home</a>

                    <i class="fa-solid fa-chevron-right"></i>

                    <span>{{ $heroTitle }}</span>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================
                                         CAREERS & BENEFITS
                                    ========================================= -->
    <section class="testimonials-section">
        <div class="container">
            <div class="services-page-heading reveal-up">
                <span class="section-label">{{ $sectionLabel }}</span>

                <h2>{!! $sectionTitle !!}</h2>

                <p>{{ $sectionDescription }}</p>
            </div>

            <div class="careers-grid">
                @foreach ($displayJobs as $index => $job)
                    @php
                        $number = $job->formatted_number ?? str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                        $applyLink = method_exists($job, 'resolveApplyUrl')
                            ? $job->resolveApplyUrl($defaultApplyEmail)
                            : $job->apply_href ?? 'mailto:' . $defaultApplyEmail;
                    @endphp
                    <article class="career-card">
                        <div class="career-image">
                            <img src="{{ $job->image_url }}" alt="{{ $job->title }}">
                            <span class="career-number">{{ $number }}</span>
                        </div>

                        <div class="career-content">
                            <h3>{{ $job->title }}</h3>

                            @if (!empty($job->subtitle))
                                <h4>{{ $job->subtitle }}</h4>
                            @endif

                            @if (!empty($job->description))
                                <p>{!! nl2br(e($job->description)) !!}</p>
                            @endif

                            @if (!empty($job->meta_text))
                                <span class="career-meta">
                                    @if (!empty($job->meta_label))
                                        <strong>{{ $job->meta_label }}</strong>
                                    @endif
                                    {!! nl2br(e($job->meta_text)) !!}
                                </span>
                            @endif

                            <a href="{{ $applyLink }}" class="consultation-btn">
                                <span>{{ $job->button_text ?: 'Apply Now' }}</span>
                                <img src="{{ asset('frontend/images/icons/arrow.png') }}" alt="">
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- WHY JOIN -->
            <div class="careers-benefits">
                <div class="careers-benefits-heading">
                    <span class="section-label">{{ $benefitsLabel }}</span>
                    <h2>{!! $benefitsTitle !!}</h2>
                </div>

                <div class="benefits-grid">
                    @foreach ($displayBenefits as $index => $benefit)
                        @php
                            $benefitNo =
                                $benefit->formatted_number ?? str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                        @endphp
                        <div class="benefit-item">
                            <span class="benefit-number">{{ $benefitNo }}</span>
                            <h3>{{ $benefit->title }}</h3>
                            @if (!empty($benefit->description))
                                <p>{{ $benefit->description }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection

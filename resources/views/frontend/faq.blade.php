@extends('layouts.app')
@section('content')

    <!-- =========================================================
                     FAQ HERO
                ========================================================= -->
    <section class="breadcrumb-hero">
        <div class="breadcrumb-hero-bg"></div>

        <div class="container">
            <div class="breadcrumb-hero-content reveal-up">
                <h1> FAQs </h1>

                <div class="about-breadcrumb">
                    <a href="{{ route('home') }}">Home</a>

                    <i class="fa-solid fa-chevron-right"></i>

                    <span>FAQs</span>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ SECTION START -->
    <section class="testimonials-section">
        <div class="container">
            <!-- FAQ Heading -->
            <div class="services-page-heading reveal-up">
                <span class="section-label"> HAVE QUESTIONS? </span>

                <h2>
                    Frequently Asked <br>
                    <span>Questions</span>
                </h2>

                <p>
                    Find answers to common questions about medical tourism,
                    treatment options, and planning your medical journey to India.
                </p>
            </div>

            <!-- FAQ Accordion -->
            <div class="faq-wrap">
                <ul class="accordion">
                    @if (isset($faqs) && $faqs->count() > 0)
                        @foreach ($faqs as $index => $faq)
                            <li class="faq-item {{ $index === 0 ? 'active' : '' }}">
                                <button class="faq-question" type="button"
                                    aria-expanded="{{ $index === 0 ? 'true' : 'false' }}">
                                    <span>{{ $faq->question }}</span>
                                    <span class="faq-icon" aria-hidden="true">{{ $index === 0 ? '−' : '+' }}</span>
                                </button>

                                <div class="faq-answer">
                                    <p>{!! nl2br(e($faq->answer)) !!}</p>
                                </div>
                            </li>
                        @endforeach
                    @else
                        <!-- FAQ 1 -->
                        <li class="faq-item active">
                            <button class="faq-question" type="button" aria-expanded="false">
                                <span>How do I select a medical tourism destination?</span>
                                <span class="faq-icon" aria-hidden="true">+</span>
                            </button>

                            <div class="faq-answer">
                                <p>
                                    Different destinations specialize in specific
                                    treatments. Consider treatment availability,
                                    hospital accreditation, doctor expertise, costs,
                                    and travel requirements before choosing a
                                    destination.
                                </p>
                            </div>
                        </li>

                        <!-- FAQ 2 -->
                        <li class="faq-item">
                            <button class="faq-question" type="button" aria-expanded="false">
                                <span>How do I plan medical tourism travel?</span>
                                <span class="faq-icon" aria-hidden="true">+</span>
                            </button>

                            <div class="faq-answer">
                                <p>
                                    Start by identifying your treatment requirements
                                    and consulting qualified healthcare professionals.
                                    Next, arrange medical appointments, travel
                                    documents, accommodation, transportation, and
                                    follow-up care. Our team can help coordinate
                                    your journey.
                                </p>
                            </div>
                        </li>

                        <!-- FAQ 3 -->
                        <li class="faq-item">
                            <button class="faq-question" type="button" aria-expanded="false">
                                <span>Which treatments is India known for?</span>
                                <span class="faq-icon" aria-hidden="true">+</span>
                            </button>

                            <div class="faq-answer">
                                <p>
                                    India offers a wide range of medical services,
                                    including cardiac care, orthopaedics, oncology,
                                    organ transplantation, dental care, and other
                                    specialized treatments. Suitability depends on
                                    individual medical needs and professional advice.
                                </p>
                            </div>
                        </li>

                        <!-- FAQ 4 -->
                        <li class="faq-item">
                            <button class="faq-question" type="button" aria-expanded="false">
                                <span>Which Indian cities offer international flights?</span>
                                <span class="faq-icon" aria-hidden="true">+</span>
                            </button>

                            <div class="faq-answer">
                                <p>
                                    Major Indian cities such as Mumbai, Delhi,
                                    and Bengaluru have international air connections.
                                    Flight availability depends on your departure
                                    city, airline, and travel dates.
                                </p>
                            </div>
                        </li>

                        <!-- FAQ 5 -->
                        <li class="faq-item">
                            <button class="faq-question" type="button" aria-expanded="false">
                                <span>Who travels to India for medical tourism?</span>
                                <span class="faq-icon" aria-hidden="true">+</span>
                            </button>

                            <div class="faq-answer">
                                <p>
                                    Patients from various countries travel to India
                                    for medical consultations and treatments.
                                    International patients and Non-Resident Indians
                                    may consider India based on treatment needs,
                                    accessibility, and personal circumstances.
                                </p>
                            </div>
                        </li>

                        <!-- FAQ 6 -->
                        <li class="faq-item">
                            <button class="faq-question" type="button" aria-expanded="false">
                                <span>How do I choose a doctor in India?</span>
                                <span class="faq-icon" aria-hidden="true">+</span>
                            </button>

                            <div class="faq-answer">
                                <p>
                                    Review the doctor's qualifications, relevant
                                    specialization, experience, hospital affiliations,
                                    and professional registration. Discuss your
                                    medical history, treatment options, risks,
                                    expected outcomes, and recovery plan before
                                    making a decision.
                                </p>
                            </div>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </section>
    <!-- FAQ SECTION END -->

@endsection

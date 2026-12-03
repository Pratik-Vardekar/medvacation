{{-- CONTACT PAGE --}}

@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')

    <!-- =========================================================
   CONTACT HERO
========================================================= -->

<section class="breadcrumb-hero">
      <div class="breadcrumb-hero-bg"></div>

      <div class="container">
        <div class="breadcrumb-hero-content reveal-up">
        <h1> Contact Us </h1>


          <div class="about-breadcrumb">
            <a href="{{ route('home') }}">Home</a>

            <i class="fa-solid fa-chevron-right"></i>

            <span>Contact Us</span>
          </div>
        </div>
      </div>
    </section>

    <!-- =========================================================
   CONTACT SECTION
========================================================= -->

    <section class="contact-section">
      <div class="container">
        <div class="contact-grid">
          <!-- =================================================
               CONTACT INFORMATION
          ================================================== -->

          <div class="contact-info reveal-left">
            <span class="section-label"> CONTACT US </span>

            <h2>
              Let’s Start Your
              <span>Healthcare Journey.</span>
            </h2>

            <p class="contact-intro">
              Whether you are looking for medical treatment, specialist
              consultation, travel assistance, or complete medical tourism
              support, our team is ready to assist you.
            </p>

            @php
              $contactAddress = trim((string) ($contactDetail?->address ?? '')) !== '' ? $contactDetail->address : 'India';
              $contactPhones = $contactDetail && !empty($contactDetail->phone_list) ? $contactDetail->phone_list : ['+91 72086 05067'];
              $contactEmails = $contactDetail
                  ? array_values(array_filter([$contactDetail->email, $contactDetail->secondary_email]))
                  : ['info@medvacation.care'];
              if (empty($contactEmails)) {
                  $contactEmails = ['info@medvacation.care'];
              }
              $primaryPhone = $contactPhones[0];
              $primaryTel = preg_replace('/[^+\d]/', '', $primaryPhone);
              $waDigits = preg_replace('/\D/', '', $primaryPhone);
            @endphp

            <!-- ADDRESS -->

            <div class="contact-info-item reveal-up">
              <div class="contact-icon">
                <i class="fa-solid fa-location-dot"></i>
              </div>

              <div>
                <span>Our Office</span>

                <p>{!! nl2br(e($contactAddress)) !!}</p>
              </div>
            </div>

            <!-- PHONE -->

            <div class="contact-info-item reveal-up reveal-delay-1">
              <div class="contact-icon">
                <i class="fa-solid fa-phone"></i>
              </div>

              <div>
                <span>Call Us</span>

                <p>
                  @foreach ($contactPhones as $idx => $phoneNum)
                    @if ($idx > 0)
                      <br>
                    @endif
                    <a href="tel:{{ preg_replace('/[^+\d]/', '', $phoneNum) }}">{{ $phoneNum }}</a>
                  @endforeach
                </p>
              </div>
            </div>

            <!-- EMAIL -->

            <div class="contact-info-item reveal-up reveal-delay-2">
              <div class="contact-icon">
                <i class="fa-solid fa-envelope"></i>
              </div>

              <div>
                <span>Email Us</span>

                <p>
                  @foreach ($contactEmails as $idx => $emailAddr)
                    @if ($idx > 0)
                      <br>
                    @endif
                    <a href="mailto:{{ $emailAddr }}">{{ $emailAddr }}</a>
                  @endforeach
                </p>
              </div>
            </div>

            <!-- WHATSAPP -->

            <div class="contact-info-item reveal-up reveal-delay-3">
              <div class="contact-icon">
                <i class="fa-brands fa-whatsapp"></i>
              </div>

              <div>
                <span>WhatsApp</span>

                <p>
                  <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener noreferrer">
                    Chat With Our Team
                  </a>
                </p>
              </div>
            </div>
          </div>

          <!-- =================================================
               CONTACT FORM
          ================================================== -->

          <div class="contact-form-wrapper reveal-right">
            <div class="contact-form-header">
              <span class="section-label"> SEND AN ENQUIRY </span>

              <h3>
                How Can We
                <span>Help You?</span>
              </h3>

              <p>
                Fill in the details below and our team will get back to you
                shortly.
              </p>
            </div>

            @if (session('success'))
              <div class="alert alert-success" style="padding:12px 16px;margin-bottom:16px;border-radius:8px;background:#e6f6ec;color:#1e7a3c;">
                {{ session('success') }}
              </div>
            @endif

            @if ($errors->any())
              <div class="alert alert-danger" style="padding:12px 16px;margin-bottom:16px;border-radius:8px;background:#fdecec;color:#b42318;">
                @foreach ($errors->all() as $error)
                  <div>{{ $error }}</div>
                @endforeach
              </div>
            @endif

            <form class="contact-form" action="{{ route('contact.submit') }}" method="POST"
                  onsubmit="var b = this.querySelector('button[type=submit]'); b.disabled = true; b.style.opacity = '0.7'; b.style.cursor = 'not-allowed'; b.querySelector('span').textContent = 'Sending...';">
              @csrf
              <div class="form-row">
                <div class="form-group">
                  <label for="contact-name"> Full Name </label>

                  <input
                    type="text"
                    id="contact-name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Enter your name"
                    required
                  />
                </div>

                <div class="form-group">
                  <label for="contact-email"> Email Address </label>

                  <input
                    type="email"
                    id="contact-email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter your email"
                    required
                  />
                </div>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label for="contact-phone"> Phone Number </label>

                  <input
                    type="tel"
                    id="contact-phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="Enter your phone number"
                    pattern="[6-9][0-9]{9}"
                    maxlength="10"
                    required
                  />
                </div>

                <div class="form-group">
                  <label for="contact-country"> Country </label>

                  <input
                    type="text"
                    id="contact-country"
                    name="country"
                    value="{{ old('country') }}"
                    placeholder="Enter your country"
                  />
                </div>
              </div>

              <div class="form-group">
                <label for="contact-service"> Service Required </label>

                <select id="contact-service" name="service" required>
                  <option value="">Select a service</option>

                  @foreach ([
                    'Medical Tourism',
                    'Treatment Coordination',
                    'Travel Arrangements',
                    'Personalized Care Packages',
                    'Post-Treatment Care',
                    'Other',
                  ] as $service)
                    <option value="{{ $service }}" @selected(old('service') == $service)>{{ $service }}</option>
                  @endforeach
                </select>
              </div>

              <div class="form-group">
                <label for="contact-message"> Message </label>

                <textarea
                  id="contact-message"
                  name="message"
                  rows="5"
                  placeholder="Tell us how we can help you..."
                  required
                >{{ old('message') }}</textarea>
              </div>

              <button type="submit" class="side-consultation-btn" style="border:none;cursor:pointer;">
                <span> Send Enquiry </span>

                <img src="{{ asset('frontend/images/icons/arrow.png') }}" alt="" />
              </button>
            </form>
          </div>
        </div>
      </div>
    </section>

    <!-- =========================================================
   QUICK HELP SECTION
========================================================= -->

    <section class="contact-help-section">
      <div class="container">
        <div class="contact-help-content reveal-up">
          <span class="section-label"> WE ARE HERE FOR YOU </span>

          <h2>
            Need Help Planning Your
            <span>Medical Journey?</span>
          </h2>

          <p>
            From finding the right specialist to coordinating treatment,
            travel, and post-treatment care, MED VACATION is here to support
            you every step of the way.
          </p>

          <div class="contact-help-buttons">
            <a href="tel:{{ $primaryTel }}" class="contact-btn primary">
              <i class="fa-solid fa-phone"></i>
              Call Us
            </a>

            <a
              href="https://wa.me/{{ $waDigits }}"
              target="_blank"
              rel="noopener noreferrer"
              class="contact-btn secondary"
            >
              <i class="fa-brands fa-whatsapp"></i>
              WhatsApp Us
            </a>
          </div>
        </div>
      </div>
    </section>

 


@endsection
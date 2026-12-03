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
                        $contactAddress =
                            trim((string) ($contactDetail?->address ?? '')) !== '' ? $contactDetail->address : 'India';
                        $contactPhones =
                            $contactDetail && !empty($contactDetail->phone_list)
                                ? $contactDetail->phone_list
                                : ['+91 72086 05067'];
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

                    <div id="contactAjaxAlert" style="display:none;padding:12px 16px;margin-bottom:16px;border-radius:8px;">
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success"
                            style="padding:12px 16px;margin-bottom:16px;border-radius:8px;background:#e6f6ec;color:#1e7a3c;">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger"
                            style="padding:12px 16px;margin-bottom:16px;border-radius:8px;background:#fdecec;color:#b42318;">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form class="contact-form" id="contactEnquiryForm" action="{{ route('contact.submit') }}"
                        method="POST">
                        @csrf
                        <div class="form-row">
                            <div class="form-group">
                                <label for="contact-name"> Full Name </label>

                                <input type="text" id="contact-name" name="name" value="{{ old('name') }}"
                                    placeholder="Enter your name" required />
                            </div>

                            <div class="form-group">
                                <label for="contact-email"> Email Address </label>

                                <input type="email" id="contact-email" name="email" value="{{ old('email') }}"
                                    placeholder="Enter your email" required />
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="contact-phone"> Phone Number </label>

                                <input type="tel" id="contact-phone" name="phone" value="{{ old('phone') }}"
                                    placeholder="Enter your phone number" pattern="[6-9][0-9]{9}" maxlength="10" required />
                            </div>

                            <div class="form-group">
                                <label for="contact-country"> Country </label>

                                <input type="text" id="contact-country" name="country" value="{{ old('country') }}"
                                    placeholder="Enter your country" />
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="contact-service"> Service Required </label>

                            <select id="contact-service" name="service" required>
                                <option value="">Select a service</option>

                                @foreach (['Medical Tourism', 'Treatment Coordination', 'Travel Arrangements', 'Personalized Care Packages', 'Post-Treatment Care', 'Other'] as $service)
                                    <option value="{{ $service }}" @selected(old('service') == $service)>{{ $service }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="contact-message"> Message </label>

                            <textarea id="contact-message" name="message" rows="5" placeholder="Tell us how we can help you..." required>{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" id="contactSubmitBtn" class="side-consultation-btn"
                            style="border:none;cursor:pointer;">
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

                    <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener noreferrer"
                        class="contact-btn secondary">
                        <i class="fa-brands fa-whatsapp"></i>
                        WhatsApp Us
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Centered Loading & Submitted Status Overlay -->
    <div id="contactStatusOverlay" class="mv-status-overlay" aria-hidden="true" style="display: none;">
        <div class="mv-status-card" role="dialog" aria-modal="true" aria-labelledby="mvStatusTitle">
            <!-- Loading State -->
            <div id="mvLoadingState" class="mv-status-state">
                <div class="mv-spinner" aria-hidden="true"></div>
                <h4 id="mvStatusTitle">Submitting Enquiry...</h4>
                <p>Please wait while we send your details to our care team.</p>
            </div>

            <!-- Submitted State -->
            <div id="mvSuccessState" class="mv-status-state" style="display: none;">
                <div class="mv-success-icon" aria-hidden="true">
                    <i class="fa-solid fa-check"></i>
                </div>
                <h4>Enquiry Submitted!</h4>
                <p id="mvSuccessMessage">Thank you for contacting Med Vacation. Our team will get back to you shortly.</p>
                <button type="button" id="mvStatusCloseBtn" class="mv-status-btn">OK, Done</button>
            </div>
        </div>
    </div>

    <style>
        .mv-status-overlay {
            position: fixed;
            inset: 0;
            background: rgba(11, 29, 51, 0.58);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .mv-status-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 16px;
            padding: 34px 28px;
            text-align: center;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.22);
            animation: mvPopIn 0.22s ease-out;
        }

        @keyframes mvPopIn {
            from {
                opacity: 0;
                transform: scale(0.94);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .mv-status-state h4 {
            margin: 0 0 8px;
            font-size: 22px;
            font-weight: 700;
            color: #0b1d33;
        }

        .mv-status-state p {
            margin: 0;
            font-size: 15px;
            line-height: 1.55;
            color: #516173;
        }

        .mv-spinner {
            width: 54px;
            height: 54px;
            margin: 0 auto 18px;
            border: 4px solid #e2ecf5;
            border-top-color: #0e6b8c;
            border-radius: 50%;
            animation: mvSpin 0.8s linear infinite;
        }

        @keyframes mvSpin {
            to {
                transform: rotate(360deg);
            }
        }

        .mv-success-icon {
            width: 62px;
            height: 62px;
            margin: 0 auto 18px;
            border-radius: 50%;
            background: #e6f6ec;
            color: #16a34a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        .mv-status-btn {
            margin-top: 22px;
            padding: 11px 30px;
            border: none;
            border-radius: 999px;
            background: #0e6b8c;
            color: #ffffff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.15s ease;
        }

        .mv-status-btn:hover {
            background: #09526c;
            transform: translateY(-1px);
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('contactEnquiryForm');
            const submitBtn = document.getElementById('contactSubmitBtn');
            const alertBox = document.getElementById('contactAjaxAlert');
            const overlay = document.getElementById('contactStatusOverlay');
            const loadingState = document.getElementById('mvLoadingState');
            const successState = document.getElementById('mvSuccessState');
            const successMsgEl = document.getElementById('mvSuccessMessage');
            const closeBtn = document.getElementById('mvStatusCloseBtn');

            let isSubmitting = false;

            function showLoadingOverlay() {
                isSubmitting = true;
                loadingState.style.display = 'block';
                successState.style.display = 'none';
                overlay.style.display = 'flex';
                overlay.setAttribute('aria-hidden', 'false');
            }

            function showSuccessOverlay(message) {
                isSubmitting = false;
                loadingState.style.display = 'none';
                successState.style.display = 'block';
                successMsgEl.textContent = message ||
                    'Thank you for contacting Med Vacation. Our team will get back to you shortly.';
                overlay.style.display = 'flex';
                overlay.setAttribute('aria-hidden', 'false');
            }

            function hideOverlay() {
                if (isSubmitting) return;
                overlay.style.display = 'none';
                overlay.setAttribute('aria-hidden', 'true');
            }

            function showInlineAlert(type, messages) {
                if (!alertBox) return;
                alertBox.style.display = 'block';
                if (type === 'success') {
                    alertBox.style.background = '#e6f6ec';
                    alertBox.style.color = '#1e7a3c';
                } else {
                    alertBox.style.background = '#fdecec';
                    alertBox.style.color = '#b42318';
                }
                alertBox.innerHTML = '';
                const list = Array.isArray(messages) ? messages : [messages];
                list.forEach(function(text) {
                    const div = document.createElement('div');
                    div.textContent = text;
                    alertBox.appendChild(div);
                });
            }

            if (closeBtn) {
                closeBtn.addEventListener('click', hideOverlay);
            }

            if (overlay) {
                overlay.addEventListener('click', function(e) {
                    if (e.target === overlay && !isSubmitting) {
                        hideOverlay();
                    }
                });
            }

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    hideOverlay();
                }
            });

            @if (session('success'))
                showSuccessOverlay(@json(session('success')));
            @endif

            if (form) {
                form.addEventListener('submit', async function(e) {
                    e.preventDefault();

                    if (alertBox) {
                        alertBox.style.display = 'none';
                        alertBox.innerHTML = '';
                    }

                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.style.opacity = '0.7';
                        submitBtn.style.cursor = 'not-allowed';
                        const span = submitBtn.querySelector('span');
                        if (span) span.textContent = 'Sending...';
                    }

                    showLoadingOverlay();

                    try {
                        const response = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: new FormData(form)
                        });

                        const data = await response.json().catch(function() {
                            return {};
                        });

                        if (response.ok && data.status === 'success') {
                            const msg = data.message ||
                                'Thank you for contacting Med Vacation. Our team will get back to you shortly.';
                            form.reset();
                            showInlineAlert('success', msg);
                            showSuccessOverlay(msg);
                        } else if (response.status === 422 && data.errors) {
                            isSubmitting = false;
                            hideOverlay();
                            const messages = [];
                            Object.values(data.errors).forEach(function(arr) {
                                if (Array.isArray(arr)) {
                                    arr.forEach(function(m) {
                                        messages.push(m);
                                    });
                                }
                            });
                            showInlineAlert('error', messages.length ? messages :
                                'Please check the form fields and try again.');
                            if (alertBox) {
                                alertBox.scrollIntoView({
                                    behavior: 'smooth',
                                    block: 'center'
                                });
                            }
                        } else {
                            isSubmitting = false;
                            hideOverlay();
                            showInlineAlert('error', data.message ||
                                'Unable to submit your enquiry right now. Please try again.');
                            if (alertBox) {
                                alertBox.scrollIntoView({
                                    behavior: 'smooth',
                                    block: 'center'
                                });
                            }
                        }
                    } catch (err) {
                        isSubmitting = false;
                        hideOverlay();
                        showInlineAlert('error',
                            'Network error occurred. Please check your connection and try again.');
                        if (alertBox) {
                            alertBox.scrollIntoView({
                                behavior: 'smooth',
                                block: 'center'
                            });
                        }
                    } finally {
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.style.opacity = '1';
                            submitBtn.style.cursor = 'pointer';
                            const span = submitBtn.querySelector('span');
                            if (span) span.textContent = 'Send Enquiry';
                        }
                    }
                });
            }
        });
    </script>

@endsection

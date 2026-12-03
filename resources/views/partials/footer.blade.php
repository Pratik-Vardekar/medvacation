@php
    $footerLogoUrl = $contactDetail?->footer_logo_url ?? asset('frontend/images/logo-white.png');
    $socialLinks = $contactDetail
        ? $contactDetail->social_links
        : [
            [
                'url' => 'https://www.linkedin.com/company/medvaction-llp/',
                'label' => 'LinkedIn',
                'icon' => 'fa-brands fa-linkedin-in',
            ],
        ];
    $newsletterTitle = !empty($contactDetail?->newsletter_title)
        ? $contactDetail->newsletter_title
        : 'Subscribe to our newsletter';
    $footerPhones = $contactDetail ? $contactDetail->footer_phone_list : ['+91 7208605067', '+91 7021562437'];
    $footerEmails = $contactDetail ? $contactDetail->footer_email_list : ['info@medvacations.care'];
    $footerAddress = $contactDetail ? $contactDetail->resolved_footer_address : "Mumbai, India\nIndia";
@endphp

<footer class="site-footer">
    <div class="container">
        <!-- FOOTER MAIN -->
        <div class="footer-main">
            <!-- BRAND -->
            <div class="footer-brand reveal-left">
                <a href="{{ route('home') }}" class="footer-logo">
                    <img src="{{ $footerLogoUrl }}" alt="Med Vacation" />
                </a>

                @if (!empty($socialLinks))
                    <div class="footer-social reveal-up reveal-delay-1">
                        @foreach ($socialLinks as $social)
                            <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                                aria-label="{{ $social['label'] }}">
                                <i class="{{ $social['icon'] }}"></i>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- NEWSLETTER + CONTACT -->
            <div class="footer-middle reveal-up reveal-delay-1">
                <!-- Newsletter -->
                <div class="footer-newsletter">
                    <h3>{{ $newsletterTitle }}</h3>

                    <form class="newsletter-form" action="{{ route('newsletter.subscribe') }}" method="POST"
                        id="newsletterForm">
                        @csrf
                        <input type="email" name="email" id="newsletterEmail" placeholder="Enter your email address"
                            aria-label="Email Address" required value="{{ old('email') }}" />

                        <button type="submit" id="newsletterSubmitBtn" aria-label="Subscribe">
                            <img src="{{ asset('frontend/images/icons/arrow.png') }}" alt="" />
                        </button>
                    </form>

                    <div id="newsletterMessage" class="mt-2 small" style="display: none;"></div>

                    @if (session('newsletter_success'))
                        <div class="alert alert-success py-1 px-2 mt-2 small">
                            <i class="fa-solid fa-circle-check me-1"></i> {{ session('newsletter_success') }}
                        </div>
                    @elseif(session('newsletter_info'))
                        <div class="alert alert-info py-1 px-2 mt-2 small">
                            <i class="fa-solid fa-circle-info me-1"></i> {{ session('newsletter_info') }}
                        </div>
                    @elseif(session('newsletter_error'))
                        <div class="alert alert-danger py-1 px-2 mt-2 small">
                            <i class="fa-solid fa-triangle-exclamation me-1"></i> {{ session('newsletter_error') }}
                        </div>
                    @elseif(isset($errors) && $errors->newsletter && $errors->newsletter->any())
                        <div class="alert alert-danger py-1 px-2 mt-2 small">
                            {{ $errors->newsletter->first() }}
                        </div>
                    @endif
                </div>

                <!-- Contact -->
                <div class="footer-contact">
                    <h3>Contact on</h3>

                    <div class="footer-contact-grid">
                        <div class="footer-contact-details">
                            @foreach ($footerPhones as $phoneIndex => $phoneNumber)
                                @php
                                    $telHref = preg_replace('/[^+\d]/', '', $phoneNumber);
                                @endphp
                                @if ($phoneIndex > 0)
                                    <span class="contact-separator"> | </span>
                                @endif
                                <a href="tel:{{ $telHref }}">
                                    @if ($phoneIndex === 0)
                                        <i class="fa-solid fa-phone"></i>
                                    @endif
                                    <span>{{ $phoneNumber }}</span>
                                </a>
                            @endforeach

                            @foreach ($footerEmails as $emailAddress)
                                <a href="mailto:{{ $emailAddress }}">
                                    <i class="fa-solid fa-envelope"></i>
                                    <span>{{ $emailAddress }}</span>
                                </a>
                            @endforeach
                        </div>

                        @if (!empty($footerAddress))
                            <div class="footer-location">
                                <i class="fa-solid fa-location-dot"></i>

                                <span>
                                    {!! nl2br(e($footerAddress)) !!}
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- QUICK LINKS -->
            <div class="footer-links reveal-right reveal-delay-2">
                <h3>Quick Links</h3>

                <ul>
                    <li>
                        <a href="{{ route('home') }}">Home</a>
                    </li>

                    <li>
                        <a href="{{ route('about') }}">About Us</a>
                    </li>

                    <li>
                        <a href="{{ route('services') }}">Services</a>
                    </li>

                    <li>
                        <a href="{{ route('careers') }}">Careers</a>
                    </li>
                </ul>
            </div>

            <!-- USEFUL LINKS -->
            <div class="footer-links reveal-right reveal-delay-3">
                <h3>Useful Links</h3>

                <ul>
                    <li>
                        <a href="{{ route('testimonials') }}">Testimonial</a>
                    </li>

                    <li>
                        <a href="{{ route('affiliations') }}">Certificates &amp; Accreditations</a>
                    </li>

                    <li>
                        <a href="{{ route('faq') }}">FAQ</a>
                    </li>

                    <li>
                        <a href="{{ route('contact') }}">Contact Us</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- COPYRIGHT -->
    <div class="footer-bottom">
        <p>
            Copyright © 2026 Med Vacation. All rights reserved. Designed by
            <a href="https://goyalinfotech.com/">Goyal Infotech</a>
        </p>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('newsletterForm');
            const msgBox = document.getElementById('newsletterMessage');
            const submitBtn = document.getElementById('newsletterSubmitBtn');

            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const emailInput = document.getElementById('newsletterEmail');
                    const email = emailInput ? emailInput.value.trim() : '';
                    if (!email) return;

                    const tokenInput = form.querySelector('input[name="_token"]');
                    const token = tokenInput ? tokenInput.value : '';

                    if (submitBtn) submitBtn.disabled = true;
                    if (msgBox) {
                        msgBox.style.display = 'block';
                        msgBox.className = 'mt-2 small text-muted';
                        msgBox.innerHTML =
                            '<i class="fa-solid fa-spinner fa-spin me-1"></i> Subscribing...';
                    }

                    fetch("{{ route('newsletter.subscribe') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': token
                            },
                            body: JSON.stringify({
                                email: email
                            })
                        })
                        .then(function(res) {
                            return res.json().then(function(data) {
                                return {
                                    status: res.status,
                                    body: data
                                };
                            });
                        })
                        .then(function(result) {
                            if (submitBtn) submitBtn.disabled = false;
                            if (msgBox) {
                                if (result.body && result.body.success) {
                                    msgBox.className = 'mt-2 small text-success fw-semibold';
                                    msgBox.innerHTML =
                                        '<i class="fa-solid fa-circle-check me-1"></i> ' + result.body
                                        .message;
                                    if (emailInput) emailInput.value = '';
                                } else {
                                    msgBox.className = 'mt-2 small text-danger fw-semibold';
                                    msgBox.innerHTML =
                                        '<i class="fa-solid fa-triangle-exclamation me-1"></i> ' + ((
                                                result.body && result.body.message) ? result.body
                                            .message : 'Subscription failed. Please check your email.');
                                }
                            }
                        })
                        .catch(function(err) {
                            if (submitBtn) submitBtn.disabled = false;
                            if (msgBox) {
                                msgBox.className = 'mt-2 small text-danger fw-semibold';
                                msgBox.innerHTML =
                                    '<i class="fa-solid fa-triangle-exclamation me-1"></i> Something went wrong. Please try again.';
                            }
                        });
                });
            }
        });
    </script>
</footer>

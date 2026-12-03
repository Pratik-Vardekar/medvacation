<div class="sidenav-menu">
    <a href="{{ route('dashboard') }}"
        class="logo iraaya-sidebar-logo d-flex align-items-center justify-content-center p-3">
        <img src="{{ asset('frontend/images/logo.png') }}" alt="Med Vacation" class="iraaya-sidebar-logo-img"
            onerror="this.onerror=null; this.src='{{ asset('admin/assets/images/favicon.png') }}';">
    </a>

    <button class="button-close-offcanvas">
        <i class="ti ti-menu-4 align-middle"></i>
    </button>

    <div class="scrollbar" data-simplebar="">
        <div id="user-profile-settings" class="sidenav-user iraaya-sidenav-user">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <img src="{{ asset('frontend/images/favicon.png') }}" alt="Admin"
                        class="rounded-circle avatar-md" width="40" height="40" />
                    <div>
                        <span class="sidenav-user-name fw-bold d-block text-truncate"
                            style="max-width: 120px;">{{ auth()->user()?->name ?? 'Administrator' }}</span>
                        <span class="fs-12 text-muted fw-semibold">Admin Panel</span>
                    </div>
                </div>
                <div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="#" class="link-reset sidenav-user-set-icon text-danger"
                            onclick="event.preventDefault(); this.closest('form').submit();" title="Logout">
                            <i class="ti ti-logout fs-20 align-middle"></i>
                        </a>
                    </form>
                </div>
            </div>
        </div>

        <div id="sidenav-menu">
            <ul class="side-nav">
                <li class="side-nav-title">Overview</li>

                <li class="side-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}" class="side-nav-link">
                        <span class="menu-icon"><i class="ti ti-dashboard"></i></span>
                        <span class="menu-text">Dashboard</span>
                    </a>
                </li>

                <li class="side-nav-title">Website Content</li>

                <li class="side-nav-item {{ request()->routeIs('admin.slider.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.slider.index') }}" class="side-nav-link">
                        <span class="menu-icon"><i class="ti ti-photo"></i></span>
                        <span class="menu-text">Sliders / Banners</span>
                    </a>
                </li>

                {{-- <li class="side-nav-item {{ request()->routeIs('admin.features.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.features.index') }}" class="side-nav-link">
                        <span class="menu-icon"><i class="ti ti-layout-grid"></i></span>
                        <span class="menu-text">Features & Highlights</span>
                    </a>
                </li> --}}

                <li class="side-nav-item {{ request()->routeIs('admin.home-sections.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.home-sections.edit') }}" class="side-nav-link">
                        <span class="menu-icon"><i class="ti ti-home-edit"></i></span>
                        <span class="menu-text">Homepage Sections</span>
                    </a>
                </li>

                <li class="side-nav-item {{ request()->routeIs('admin.about.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.about.edit') }}" class="side-nav-link">
                        <span class="menu-icon"><i class="ti ti-info-circle"></i></span>
                        <span class="menu-text">About Us Page</span>
                    </a>
                </li>

                <li class="side-nav-item {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.services.index') }}" class="side-nav-link">
                        <span class="menu-icon"><i class="ti ti-medical-cross"></i></span>
                        <span class="menu-text">Services</span>
                    </a>
                </li>

                <li class="side-nav-item {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.testimonials.index') }}" class="side-nav-link">
                        <span class="menu-icon"><i class="ti ti-message-dots"></i></span>
                        <span class="menu-text">Testimonials</span>
                    </a>
                </li>

                <li class="side-nav-item {{ request()->routeIs('admin.affiliations.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.affiliations.index') }}" class="side-nav-link">
                        <span class="menu-icon"><i class="ti ti-certificate"></i></span>
                        <span class="menu-text">Affiliations Gallery</span>
                    </a>
                </li>

                <li class="side-nav-item {{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.faqs.index') }}" class="side-nav-link">
                        <span class="menu-icon"><i class="ti ti-help"></i></span>
                        <span class="menu-text">FAQs</span>
                    </a>
                </li>

                <li class="side-nav-item {{ request()->routeIs('admin.careers.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.careers.edit') }}" class="side-nav-link">
                        <span class="menu-icon"><i class="ti ti-briefcase"></i></span>
                        <span class="menu-text">Careers Page</span>
                    </a>
                </li>

                <li class="side-nav-item {{ request()->routeIs('admin.contact-details.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.contact-details.edit') }}" class="side-nav-link">
                        <span class="menu-icon"><i class="ti ti-address-book"></i></span>
                        <span class="menu-text">Contact and Footer</span>
                    </a>
                </li>

                <li class="side-nav-title">Leads & Enquiries</li>

                <li class="side-nav-item {{ request()->routeIs('admin.enquiries.contact') ? 'active' : '' }}">
                    <a href="{{ route('admin.enquiries.contact') }}" class="side-nav-link">
                        <span class="menu-icon"><i class="ti ti-mail"></i></span>
                        <span class="menu-text">Contact Enquiries</span>
                    </a>
                </li>

                <li class="side-nav-item {{ request()->routeIs('admin.newsletters.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.newsletters.index') }}" class="side-nav-link">
                        <span class="menu-icon"><i class="ti ti-news"></i></span>
                        <span class="menu-text">Newsletter Subscribers</span>
                    </a>
                </li>

                {{-- <li class="side-nav-item {{ request()->routeIs('admin.enquiries.index') ? 'active' : '' }}">
                    <a href="{{ route('admin.enquiries.index') }}" class="side-nav-link">
                        <span class="menu-icon"><i class="ti ti-inbox"></i></span>
                        <span class="menu-text">All Enquiries</span>
                    </a>
                </li> --}}

                {{-- <li class="side-nav-title">Quick Links</li>

                <li class="side-nav-item">
                    <a href="{{ route('home') }}" target="_blank" class="side-nav-link">
                        <span class="menu-icon"><i class="ti ti-world"></i></span>
                        <span class="menu-text">View Live Website</span>
                    </a>
                </li> --}}
            </ul>
        </div>
    </div>
</div>

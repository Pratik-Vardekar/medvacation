<!DOCTYPE html>
<html lang="en" data-sidenav-size="default" data-bs-theme="light" data-menu-color="light" data-topbar-color="light">

<head>
    <meta charset="utf-8" />
    <title>@yield('title', 'Dashboard') | Med Vacation Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="Med Vacation admin panel - Medical Tourism in India" />
    <meta name="keywords" content="Med Vacation, Medical Tourism, Admin, Enquiries" />
    <meta name="author" content="Med Vacation" />

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('frontend/images/favicon.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('frontend/images/favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('frontend/images/favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('frontend/images/favicon.png') }}" type="image/x-icon">

    <link href="{{ asset('admin/assets/plugins/jsvectormap/jsvectormap.min.css') }}" rel="stylesheet" type="text/css" />
    <script>
        // Ensure default expanded sidebar instead of collapsed on-hover mode
        try {
            var themeCfg = sessionStorage.getItem("__THEME_CONFIG__");
            if (themeCfg) {
                var parsed = JSON.parse(themeCfg);
                if (parsed["sidenav-size"] === "on-hover-active" || parsed["sidenav-size"] === "condensed") {
                    parsed["sidenav-size"] = "default";
                    sessionStorage.setItem("__THEME_CONFIG__", JSON.stringify(parsed));
                }
            }
        } catch (e) {}
    </script>
    <script src="{{ asset('admin/assets/js/config.js') }}"></script>
    <link href="{{ asset('admin/assets/css/vendors.min.css') }}" rel="stylesheet" type="text/css" />
    <link id="app-style" href="{{ asset('admin/assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />

    <style>
        :root {
            --mv-primary: #036584;
            --mv-primary-dark: #024a61;
            --mv-secondary: #0dcaf0;
            --mv-green: #10b981;
            --mv-ink: #1e293b;
            --mv-soft: #f4f7f9;
            --iraaya-red: #036584;
            --iraaya-red-dark: #024a61;
            --iraaya-gold: #0dcaf0;
            --iraaya-ink: #1e293b;
            --iraaya-soft: #f4f7f9;
        }

        body {
            background-color: var(--mv-soft) !important;
            color: var(--mv-ink);
        }

        .btn-primary,
        .btn-iraaya {
            background-color: var(--mv-primary) !important;
            border-color: var(--mv-primary) !important;
            color: #fff !important;
        }

        .btn-primary:hover,
        .btn-iraaya:hover {
            background-color: var(--mv-primary-dark) !important;
            border-color: var(--mv-primary-dark) !important;
            color: #fff !important;
        }

        .btn-outline-primary {
            border-color: var(--mv-primary) !important;
            color: var(--mv-primary) !important;
        }

        .btn-outline-primary:hover {
            background-color: var(--mv-primary) !important;
            border-color: var(--mv-primary) !important;
            color: #fff !important;
        }

        .btn-iraaya-outline {
            background: #fff !important;
            border: 1px solid var(--mv-primary) !important;
            color: var(--mv-primary) !important;
        }

        .btn-iraaya-outline:hover {
            background: var(--mv-primary) !important;
            color: #fff !important;
        }

        .sidenav-toggle-button {
            background-color: #0dcaf0 !important;
            border-color: #0dcaf0 !important;
            color: #fff !important;
        }

        .sidenav-toggle-button:hover,
        .sidenav-toggle-button:focus {
            background-color: #0baccc !important;
            border-color: #0baccc !important;
            color: #fff !important;
        }

        /* Sidebar Styling */
        .sidenav-menu {
            background: #ffffff !important;
            border-right: 1px solid #e2e8f0;
            box-shadow: 2px 0 12px rgba(0, 0, 0, 0.03);
        }

        .sidenav-menu .logo-light,
        .sidenav-menu .logo-sm {
            display: none !important;
        }

        .sidenav-menu>a.iraaya-sidebar-logo {
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
            width: 100% !important;
            padding: 1rem 0.75rem !important;
            margin: 0 !important;
            line-height: normal !important;
            position: relative !important;
            border-bottom: 1px solid #f1f5f9;
        }

        .sidenav-menu .iraaya-sidebar-logo-img {
            max-height: 48px !important;
            width: auto !important;
            max-width: 85% !important;
            object-fit: contain;
            display: block;
            margin: 0 auto;
        }

        html[data-sidenav-size=condensed] .sidenav-menu .iraaya-sidebar-logo-img {
            max-height: 36px !important;
            max-width: 36px !important;
        }

        .iraaya-sidenav-user {
            background: #f8fafc !important;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            margin: 12px;
            padding: 12px !important;
        }

        .iraaya-sidenav-user .sidenav-user-name,
        .iraaya-sidenav-user .fs-12,
        .iraaya-sidenav-user .link-reset {
            color: var(--mv-ink) !important;
        }

        .side-nav-title {
            color: #94a3b8 !important;
            font-size: 11px !important;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            font-weight: 700;
            padding: 12px 18px 6px !important;
        }

        .side-nav .side-nav-link {
            color: #475569 !important;
            border-radius: 8px;
            margin: 2px 10px;
            padding: 9px 12px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            transition: all 0.2s ease;
        }

        .side-nav .side-nav-link .menu-icon {
            font-size: 1.15rem;
            margin-right: 8px;
            color: #64748b;
        }

        .side-nav .side-nav-link:hover {
            color: var(--mv-primary) !important;
            background: #f0f9ff !important;
        }

        .side-nav .side-nav-link:hover .menu-icon {
            color: var(--mv-primary) !important;
        }

        .side-nav>.side-nav-item.active>.side-nav-link,
        .side-nav .side-nav-link.active {
            color: #ffffff !important;
            background: linear-gradient(135deg, #036584 0%, #0284c7 100%) !important;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(3, 101, 132, 0.22);
        }

        .side-nav>.side-nav-item.active>.side-nav-link .menu-icon,
        .side-nav>.side-nav-item.active>.side-nav-link .menu-icon i,
        .side-nav>.side-nav-item.active>.side-nav-link .menu-text,
        .side-nav .side-nav-link.active .menu-icon,
        .side-nav .side-nav-link.active .menu-icon i,
        .side-nav .side-nav-link.active .menu-text {
            color: #ffffff !important;
        }

        .sidenav-menu .button-close-offcanvas,
        .sidenav-menu .button-on-hover {
            color: var(--mv-ink) !important;
        }

        /* Topbar Styling */
        .app-topbar {
            background: linear-gradient(120deg, #036584 0%, #0891b2 55%, #0ea5e9 100%) !important;
            border-bottom: 1px solid #0891b2;
            color: #fff !important;
        }

        .app-topbar a,
        .app-topbar i,
        .app-topbar .nav-link {
            color: #fff !important;
        }

        .page-title-head h4,
        .card-header h5 {
            color: var(--mv-ink);
        }

        /* Simple Modern Dashboard Cards */
        .dash-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
        }

        .dash-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
            transform: translateY(-2px);
        }

        .dash-stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
        }

        /* Stat Cards */
        .iraaya-stat-card {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #024a61 0%, #036584 55%, #0284c7 100%);
            color: #fff !important;
            border: 0;
            border-radius: 1.25rem;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            box-shadow: 0 10px 25px rgba(3, 101, 132, 0.18);
        }

        .iraaya-stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 32px rgba(3, 101, 132, 0.28);
        }

        .iraaya-stat-card .stat-icon {
            background: rgba(255, 255, 255, 0.16);
            color: #fff;
            border-radius: 16px;
        }

        .iraaya-stat-card::before {
            content: "";
            position: absolute;
            top: -30px;
            right: -30px;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
        }

        .iraaya-stat-card::after {
            content: "";
            position: absolute;
            bottom: -40px;
            left: -20px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
        }

        .iraaya-stat-card.gold {
            background: linear-gradient(120deg, #0f766e 0%, #0d9488 55%, #14b8a6 100%) !important;
            box-shadow: 0 10px 25px rgba(13, 148, 136, 0.20);
        }

        .iraaya-stat-card.gold:hover {
            box-shadow: 0 16px 32px rgba(13, 148, 136, 0.28);
        }

        .iraaya-stat-card.green {
            background: linear-gradient(135deg, #065f46 0%, #059669 55%, #10b981 100%) !important;
            box-shadow: 0 10px 25px rgba(5, 150, 105, 0.20);
        }

        .iraaya-stat-card.green:hover {
            box-shadow: 0 16px 32px rgba(5, 150, 105, 0.28);
        }

        .iraaya-stat-card .card-body {
            position: relative;
            z-index: 1;
        }

        .iraaya-stat-card h2,
        .iraaya-stat-card p,
        .iraaya-stat-card .fw-bold,
        .iraaya-stat-card .stat-label {
            color: #fff !important;
        }

        .iraaya-stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.20);
            font-size: 1.4rem;
            margin-bottom: 0.75rem;
            backdrop-filter: blur(4px);
            color: #fff;
        }

        .iraaya-stat-card a {
            text-decoration: none;
            color: inherit;
        }

        .page-title-head {
            gap: 0.75rem;
            margin: 0 !important;
            padding: 0 !important;
            min-height: auto;
        }

        .content-page>.container-fluid {
            padding-top: 1.25rem;
        }

        .admin-action-btns {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            flex-wrap: nowrap;
        }

        /* Fix Table Card Body */
        .admin-table-card .card-body {
            background: #ffffff !important;
        }

        @media (max-width: 767.98px) {
            .page-title-head {
                flex-direction: column !important;
                align-items: flex-start !important;
            }

            .content-page>.container-fluid {
                padding-top: 0.75rem;
                padding-left: 0.625rem;
                padding-right: 0.625rem;
            }

            .admin-table-card .card-body {
                padding: 0.5rem 0.35rem;
                background: #ffffff !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    <div class="wrapper">
        @include('admin.partials.header')
        @include('admin.partials.sidebar')

        <div class="content-page">
            <div class="container-fluid">
                @yield('content')
            </div>
            @include('admin.partials.footer')
        </div>
    </div>

    <script src="{{ asset('admin/assets/js/vendors.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/app.js') }}"></script>
    @stack('scripts')

    @yield('page-scripts')

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: @json(session('success')),
                confirmButtonColor: '#036584'
            });
        </script>
    @endif
</body>

</html>

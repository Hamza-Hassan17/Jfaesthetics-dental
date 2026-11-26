@php
    $lowStockCount = \App\Models\InventoryItem::lowStock()->count();
    $adminSettings = \App\Models\Settings::pluck('value', 'key')->toArray();
@endphp
<!doctype html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ env('APP_NAME') }} Admin</title>
    <link href="{{ config('app.url') }}assets/vendor/fontawesome/css/fontawesome.min.css" rel="stylesheet">
    <link href="{{ config('app.url') }}assets/vendor/fontawesome/css/solid.min.css" rel="stylesheet">
    <link href="{{ config('app.url') }}assets/vendor/fontawesome/css/brands.min.css" rel="stylesheet">
    <link href="{{ config('app.url') }}assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ config('app.url') }}assets/css/master.css" rel="stylesheet">
    <link href="{{  config('app.url') }}assets/vendor/chartsjs/Chart.min.css" rel="stylesheet">
    <script src="{{ config('app.url') }}assets/vendor/chartsjs/Chart.min.js"></script>
    <link href="{{ config('app.url') }}assets/vendor/flagiconcss/css/flag-icon.min.css" rel="stylesheet">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">



    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        #sidebar ul li a:hover,
        #sidebar ul li.active > a {
            color: #0a3535;
            background: rgba(20, 128, 128, 0.1);
            font-weight: 700;
            border-right: 3px solid #148080;
        }

        #sidebar ul li a:hover i,
        #sidebar ul li.active > a i {
            color: #148080;
        }

        #sidebar {
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
        }

        .jf-sidebar-logo {
            position: relative;
            padding: 18px 20px;
            border-bottom: 1px solid #eef2f2;
            flex-shrink: 0;
            display: flex;
            justify-content: center;
        }

        .jf-sidebar-logo img {
            height: 45px;
            width: auto;
            max-width: 100%;
        }

        .jf-navbar-grid {
            position: relative;
            display: grid;
            grid-template-columns: auto 1fr auto;
            align-items: center;
            gap: 16px;
            min-height: 64px;
            padding: 6px 24px;
        }

        .jf-navbar-grid .jf-navbar-logo-wrap {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
        }

        .jf-navbar-grid .jf-navbar-logo {
            position: relative;
            right: 45px;
        }

        .jf-navbar-grid .jf-navbar-logo img {
            height: 45px;
            width: auto;
        }

        .jf-navbar-grid .navbar-collapse {
            grid-column: 3;
        }

        /* On desktop the sidebar already shows the logo, and the centred
           copy here sits under the search bar - show it on mobile only. */
        @media (min-width: 992px) {
            .jf-navbar-grid .jf-navbar-logo-wrap {
                display: none;
            }
        }

        @media (max-width: 991px) {
            /* Switches from the desktop grid (hamburger | logo | nav) to
               a flex row - avoids the grid/absolute-logo mismatch
               entirely, since there's no second grid row for
               .navbar-collapse to wrap onto and grow the box taller
               than the hamburger's own row. justify-content: center
               (rather than space-between) would cluster the hamburger
               and navbar-collapse in the exact same horizontal center
               as the absolutely-positioned logo below, so they'd
               visually collide - space-between pins them to the edges,
               leaving the center clear. */
            .jf-navbar-grid {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            /* The -45px nudge below exists to visually re-center the logo
               against the desktop layout's wider right-hand nav; at this
               narrower grid it overshoots and drags the logo off-center. */
            .jf-navbar-grid .jf-navbar-logo {
                right: 0;
            }

            /* The vendor theme only shows .navbar-collapse (bell/avatar)
               below 680px when #body has an "active" class
               (master.css: #body.active .navbar-collapse). #body's
               active class is really tracking the sidebar drawer's
               open/closed state now, not header visibility - closing the
               drawer via the backdrop or X button can leave #body
               without "active", which silently hides the bell/avatar
               (and centers the now-lone hamburger behind the logo).
               Header content visibility shouldn't depend on the sidebar
               at all, so force it visible unconditionally here. */
            .jf-navbar-grid .navbar-collapse {
                display: flex !important;
            }
        }

        #body > .jf-admin-content {
            padding-bottom: .5rem;
        }

        /* Header sits beside the sidebar (in the #body column) instead of
           overlaying the full viewport, so the hamburger/logo live in the
           header's own width rather than floating over the sidebar. */
        .jf-navbar-grid.fixed-top {
            position: sticky;
            top: 0;
            left: auto;
            right: auto;
            width: auto;
            z-index: 1020;
        }

        /* #body is a flex sibling of the sidebar; flex items refuse to
           shrink below their content's natural width unless min-width is
           reset, so widening .container below can overflow past the
           sidebar instead of actually fitting beside it. */
        #body {
            min-width: 0;
        }

        /* Denser, wider admin UI across the whole panel */
        .jf-admin-content .container {
            width: 100%;
            max-width: 100%;
            padding-top: 15px;
        }

        .jf-admin-content {
            font-size: 0.9rem;
        }

        .jf-admin-content .form-control,
        .jf-admin-content .btn,
        .jf-admin-content table,
        .jf-admin-content .table,
        .jf-admin-content select,
        .jf-admin-content .input-group-text,
        .jf-admin-content .badge,
        .jf-admin-content .card,
        .jf-admin-content .modal-body,
        .jf-admin-content .modal-title,
        .jf-admin-content .alert,
        .jf-admin-content label {
            font-size: 0.9rem;
        }

        #sidebar ul.components {
            overflow-y: auto;
        }

        .jf-support-card {
            margin-top: auto;
            flex-shrink: 0;
            padding: 10px;
        }

        .jf-support-card .inner {
            background: linear-gradient(135deg, rgba(20, 128, 128, 0.1), rgba(201, 162, 39, 0.08));
            border: 1px solid rgba(20, 128, 128, 0.15);
            border-radius: 10px;
            padding: 10px 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .jf-support-card i.fa-life-ring {
            font-size: 15px;
            color: #148080;
        }

        .jf-support-card h6 {
            font-weight: 700;
            font-size: 12.5px;
            color: #0a3535;
            margin-bottom: 0;
        }

        .jf-support-card .btn-jf-support {
            background: #148080;
            color: #fff;
            font-size: 11.5px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 20px;
            display: inline-block;
            flex-shrink: 0;
        }

        .jf-support-card .btn-jf-support:hover {
            background: #0d5c5c;
            color: #fff;
        }

        .jf-sidebar-version {
            text-align: center;
            font-size: 11px;
            color: #97a5a5;
            padding: 8px 16px 16px;
            flex-shrink: 0;
        }

        .jf-navbar-icon-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid #e6ecec;
            background: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #4a5a5a;
            position: relative;
        }

        .jf-navbar-icon-btn:hover {
            background: #f6f9f9;
            color: #148080;
        }

        .jf-navbar-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: #e05353;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            min-width: 16px;
            height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 3px;
        }

        .jf-navbar-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(20, 128, 128, 0.12);
            color: #148080;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .jf-navbar-user-text {
            line-height: 1.2;
            text-align: left;
        }

        .jf-navbar-user-text .name {
            font-weight: 700;
            font-size: 13.5px;
            color: #0a3535;
            display: block;
        }

        .jf-navbar-user-text .role {
            font-size: 11.5px;
            color: #97a5a5;
            display: block;
        }

        .jf-sidebar-close {
            display: none;
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #97a5a5;
            font-size: 18px;
            line-height: 1;
            padding: 4px;
        }

        .jf-sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(10, 53, 53, 0.45);
            z-index: 1035;
        }

        /* Below 992px the fixed 250px sidebar leaves almost no room for
           content, so it becomes an off-canvas drawer instead: hidden by
           default, slid in over the content (not pushing it) when the
           hamburger is tapped, with a tap-outside backdrop to close it -
           the same #sidebar.active class the desktop collapse already
           uses, just reinterpreted at this breakpoint. */
        @media (max-width: 991px) {
            #sidebar {
                position: fixed;
                top: 0;
                left: 0;
                margin-left: 0;
                width: 260px;
                min-width: 260px;
                max-width: 80vw;
                height: 100vh;
                z-index: 1040;
                transform: translateX(-100%);
                transition: transform 0.3s ease;
                box-shadow: 4px 0 24px rgba(0, 0, 0, 0.15);
            }

            /* Same specificity as sidebar-default.css's own
               #sidebar.active { margin-left: -250px; } (the vendor
               theme's desktop-collapse rule) - without this explicit
               reset that rule wins the tie and drags the drawer back
               off-screen, cancelling out the transform below. */
            #sidebar.active {
                margin-left: 0;
                transform: translateX(0);
            }

            #body {
                width: 100%;
            }

            .jf-sidebar-close {
                display: inline-block;
            }

            .jf-sidebar-overlay.active {
                display: block;
            }
        }
    </style>
    @livewireStyles
</head>

<body class="clinic_version">

    <div class="wrapper">
        <nav id="sidebar">
            <div class="jf-sidebar-logo">
                <a href="{{ route(auth()->user()->landingRouteName()) }}">
                    <img src="{{ config('app.url') }}{{ config('app.logo') }}" alt="{{ $adminSettings['title'] ?? env('APP_NAME') }} logo">
                </a>
                <button type="button" id="jfSidebarClose" class="jf-sidebar-close" aria-label="Close menu"><i class="fas fa-times"></i></button>
            </div>
            <ul class="list-unstyled components text-secondary">
                {{-- @auth --}}
                @if (auth()->user()->hasAnyPermissionFor('dashboard'))
                <li class="{{ request()->routeIs('admin_dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin_dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
                </li>
                @endif
                {{-- <li>
                    <a href="{{ route('admin_docters') }}"><i class="fas fa-file-alt"></i>Docters</a>
                </li> --}}
                {{-- Hidden per request: Operation report --}}
                {{-- <li>
                    <a href="{{ route('admin_operations_report') }}"><i class="fas fa-file-alt"></i>Operation
                        report</a>
                </li> --}}
                {{-- Hidden per request: Birth Report --}}
                {{-- <li>
                    <a href="{{ route('admin_birth_report') }}"><i class="fas fa-file-alt"></i>Birth Report</a>
                </li> --}}
                @if (auth()->user()->hasAnyPermissionFor('patients'))
                <li class="{{ request()->routeIs('admin_patients') ? 'active' : '' }}">
                    <a href="{{ route('admin_patients') }}"><i class="fas fa-file-alt"></i>Patients</a>
                </li>
                @endif
                {{-- Hidden per request: Nurses --}}
                {{-- <li>
                    <a href="{{ route('nurses') }}"><i class="fas fa-file-alt"></i>Nurses</a>
                </li> --}}
                @if (auth()->user()->hasAnyPermissionFor('appointments'))
                <li class="{{ request()->routeIs('appointment') ? 'active' : '' }}">
                    <a href="{{ route('appointment') }}"><i class="fas fa-calendar-check"></i>Appointments</a>
                </li>
                @endif
                @if (auth()->user()->hasAnyPermissionFor('employees'))
                <li class="{{ request()->routeIs('employees') ? 'active' : '' }}">
                    <a href="{{ route('employees') }}"><i class="fas fa-file-alt"></i>Employees</a>
                </li>
                @endif
                @if (auth()->user()->hasAnyPermissionFor('invoices'))
                <li class="{{ request()->routeIs('admin_invoices*') ? 'active' : '' }}">
                    <a href="{{ route('admin_invoices') }}"><i class="fas fa-file-invoice"></i>Invoices</a>
                </li>
                @endif
                @if (auth()->user()->hasAnyPermissionFor('expenses'))
                <li class="{{ request()->routeIs('admin_expenses*') ? 'active' : '' }}">
                    <a href="{{ route('admin_expenses') }}"><i class="fas fa-money-bill-wave"></i>Expenses</a>
                </li>
                @endif
                @if (auth()->user()->hasAnyPermissionFor('consultation_form'))
                <li class="{{ request()->routeIs('admin_consultation_forms*') ? 'active' : '' }}">
                    <a href="{{ route('admin_consultation_forms') }}"><i class="fas fa-notes-medical"></i>Consultation Form</a>
                </li>
                @endif
                {{-- Hidden per request: Department --}}
                {{-- <li>
                    <a href="{{ route('departments') }}"><i class="fas fa-file-alt"></i>Department</a>
                </li> --}}
                {{-- Hidden per request: Rooms --}}
                {{-- <li>
                    <a href="{{ route('Rooms') }}"><i class="fas fa-file-alt"></i>Rooms</a>
                </li> --}}
                {{-- Hidden per request: Beds --}}
                {{-- <li>
                    <a href="{{ route('patients_beds') }}"><i class="fas fa-file-alt"></i>Beds</a>
                </li> --}}
                {{-- Hidden per request: Doctor Performance --}}
                {{-- <li class="{{ request()->routeIs('admin_doctor_performance_report') ? 'active' : '' }}">
                    <a href="{{ route('admin_doctor_performance_report') }}"><i class="fas fa-chart-line"></i>Doctor Performance</a>
                </li> --}}

                @if (auth()->user()->hasAnyPermissionFor('inventory'))
                <li class="{{ request()->routeIs('admin_inventory*') ? 'active' : '' }}">
                    <a href="{{ route('admin_inventory_items') }}"><i class="fas fa-boxes"></i>Inventory</a>
                </li>
                @endif
                @if (auth()->user()->hasAnyPermissionFor('services'))
                <li class="{{ request()->routeIs('admin_services') ? 'active' : '' }}">
                    <a href="{{ route('admin_services') }}"><i class="fas fa-list"></i>Services</a>
                </li>
                @endif
                {{-- Hidden per request: HOD's --}}
                {{-- <li>
                    <a href="{{ route('hods') }}"><i class="fas fa-file-alt"></i>HOD's</a>
                </li> --}}
                {{-- Hidden per request: Blocks --}}
                {{-- <li>
                    <a href="{{ route('blocks') }}"><i class="fas fa-file-alt"></i>Blocks</a>
                </li> --}}
                {{-- Hidden per request: Appointment Requests --}}
                {{-- <li>
                    <a href="{{ route('requestedAppointment') }}"><i class="fas fa-file-alt"></i>Appointment
                        Requests</a>
                </li> --}}
                {{-- Hidden per request: Subscribers --}}
                {{-- <li>
                    <a href="{{ route('subscibers') }}"><i class="fas fa-file-alt"></i>Subscribers</a>
                </li> --}}
                {{-- Hidden per request: Contacted Messages --}}
                {{-- <li>
                    <a href="{{ route('contactedus') }}"><i class="fas fa-file-alt"></i>Contacted Messages</a>
                </li> --}}
                @if (auth()->user()->hasAnyPermissionFor('reports'))
                <li class="{{ request()->routeIs('admin_reports*') ? 'active' : '' }}">
                    <a href="{{ route('admin_reports') }}"><i class="fas fa-file-invoice-dollar"></i>Reports</a>
                </li>
                @endif
                @if (auth()->user()->hasAnyPermissionFor('settings'))
                <li class="{{ request()->routeIs('admin_settings') ? 'active' : '' }}">
                    <a href="{{ route('admin_settings') }}"><i class="fas fa-cog"></i>Settings</a>
                </li>
                @endif
                @if (auth()->user()->hasAnyPermissionFor('invoices'))
                <li class="{{ request()->routeIs('admin_whatsapp') ? 'active' : '' }}">
                    <a href="{{ route('admin_whatsapp') }}"><i class="fab fa-whatsapp"></i>WhatsApp</a>
                </li>
                @endif
                @if (auth()->user()->hasAnyPermissionFor('roles'))
                <li class="{{ request()->routeIs('admin_roles_permissions') ? 'active' : '' }}">
                    <a href="{{ route('admin_roles_permissions') }}"><i class="fas fa-user-shield"></i>Roles &amp; Permissions</a>
                </li>
                @endif
            </ul>

            <div class="jf-support-card">
                <div class="inner">
                    <i class="fas fa-life-ring"></i>
                    <h6>Need Help?</h6>
                    <a href="mailto:{{ $adminSettings['business_email'] ?? 'info@jfaesthetics.com' }}" class="btn-jf-support">Get Support</a>
                </div>
            </div>
            <div class="jf-sidebar-version">
                Version 1.0.0<br>
                &copy; {{ date('Y') }} {{ $adminSettings['title'] ?? env('APP_NAME') }}
            </div>
        </nav>
        <div id="jfSidebarOverlay" class="jf-sidebar-overlay"></div>
        <div id="body" class="active d-flex flex-column" style="min-height: 100vh;">
            <nav class="navbar navbar-expand-lg fixed-top navbar-white bg-white jf-navbar-grid">
                <button type="button" id="sidebarCollapse" class="btn btn-light"><i
                        class="fas fa-bars"></i><span></span></button>
                <div class="jf-navbar-logo-wrap">
                    <a href="{{ route(auth()->user()->landingRouteName()) }}" class="jf-navbar-logo">
                        <img src="{{ config('app.url') }}{{ config('app.logo') }}" alt="{{ $adminSettings['title'] ?? env('APP_NAME') }} logo">
                    </a>
                </div>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="nav navbar-nav ml-auto align-items-center" style="gap: 12px;">
                        @if (\App\Support\AppSwitch::allowedFor(auth()->user()))
                            <li class="nav-item mr-2">
                                <a href="{{ route('app_switch_go') }}" class="btn btn-sm btn-outline-secondary" title="Open {{ config('app.switch.label') }}" style="white-space: nowrap;">
                                    <i class="fas fa-exchange-alt"></i> <span class="d-none d-md-inline">Switch to {{ config('app.switch.label') }}</span>
                                </a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <a href="{{ route('admin_inventory_items') }}" class="jf-navbar-icon-btn" title="Low stock alerts">
                                <i class="fas fa-bell"></i>
                                @if ($lowStockCount > 0)
                                    <span class="jf-navbar-badge">{{ $lowStockCount }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item d-none d-md-block">
                            <button type="button" id="jfFullscreenToggle" class="jf-navbar-icon-btn" title="Toggle fullscreen" style="border: 1px solid #e6ecec;">
                                <i class="fas fa-expand"></i>
                            </button>
                        </li>
                        <li class="nav-item dropdown">
                            <div class="nav-dropdown">
                                <a href="" class="nav-item nav-link dropdown-toggle text-secondary d-flex align-items-center"
                                    data-toggle="dropdown" style="gap: 8px;">
                                    <span class="jf-navbar-avatar"><i class="fas fa-user"></i></span>
                                    <span class="jf-navbar-user-text d-none d-md-block">
                                        <span class="name">{{ auth()->user()->name ?? 'Admin' }}</span>
                                        <span class="role">{{ auth()->user()->role->name ?? 'Administrator' }}</span>
                                    </span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right nav-link-menu">
                                    <ul class="nav-list">
                                        <li><a href="{{ route('admin_profile') }}" class="dropdown-item"><i
                                                    class="fas fa-address-card"></i>
                                                Profile</a></li>
                                        <li><a href="{{ route('admin_settings') }}" class="dropdown-item"><i class="fas fa-cog"></i>
                                                Settings</a>
                                        </li>
                                        <div class="dropdown-divider"></div>
                                        <li>
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <button type="submit" class="dropdown-item logout-button">
                                                    <i class="fas fa-sign-out-alt"></i> Logout
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
            <div class="content jf-admin-content" style="flex: 1 0 auto;">
                <div class="container">
                    {{ $slot }}

                    @yield('admin_content')
                </div>
            </div>

            <footer class="text-center text-muted py-3" style="font-size: 13px; border-top: 1px solid #e6ecf5; background: #fff; flex-shrink: 0;">
                Designed and Developed by <a href="https://supersofttechnology.com/" target="_blank" rel="noopener" class="text-muted" style="text-decoration: underline;">Supersoft Technologies</a>
            </footer>

            @livewireScripts

            <script src="{{ config('app.url') }}js/livewire-turbolinks.js"></script>
            <script src="{{ config('app.url') }}js/alpine.js"></script>
            <script src="{{ config('app.url') }}assets/vendor/jquery/jquery.min.js"></script>
            <script src="{{ config('app.url') }}assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
            <script src="{{ config('app.url') }}assets/js/script.js"></script>
            <script>
                (function () {
                    // #sidebarCollapse already toggles #sidebar/#body's
                    // "active" class (script.js) - on mobile that class is
                    // reinterpreted by CSS as "drawer open" instead of the
                    // desktop "collapsed" meaning, so this just keeps the
                    // backdrop in sync and gives it a couple of ways to
                    // close: tapping outside, or the X button in the drawer.
                    var sidebar = document.getElementById('sidebar');
                    var overlay = document.getElementById('jfSidebarOverlay');
                    var closeBtn = document.getElementById('jfSidebarClose');
                    if (!sidebar || !overlay) return;

                    function closeDrawer() {
                        sidebar.classList.remove('active');
                        document.getElementById('body')?.classList.remove('active');
                        overlay.classList.remove('active');
                    }

                    var toggleBtn = document.getElementById('sidebarCollapse');
                    toggleBtn?.addEventListener('click', function () {
                        overlay.classList.toggle('active', sidebar.classList.contains('active'));
                    });
                    overlay.addEventListener('click', closeDrawer);
                    closeBtn?.addEventListener('click', closeDrawer);
                })();

                document.getElementById('jfFullscreenToggle')?.addEventListener('click', function () {
                    if (!document.fullscreenElement) {
                        document.documentElement.requestFullscreen?.();
                    } else {
                        document.exitFullscreen?.();
                    }
                });
            </script>
        </div>
</body>

</html>

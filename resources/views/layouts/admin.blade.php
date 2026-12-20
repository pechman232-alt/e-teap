
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light">

    <title>@yield('page-title', 'Dashboard') | Wedding Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Battambang:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #b7791f;
            --primary-dark: #8a5a16;
            --primary-soft: #faf3e8;
            --sidebar-width: 265px;
            --background: #f8f7f5;
            --surface: #ffffff;
            --text: #292524;
            --muted: #a8a29e;
            --border: #eeeae5;
            --radius: 16px;
            --shadow: 0 4px 20px rgba(28, 25, 23, .035);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--background);
            color: var(--text);
            font-family: 'Plus Jakarta Sans', 'Battambang', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        button, input, select, textarea, a {
            font: inherit;
        }

        button:focus-visible,
        a:focus-visible {
            outline: 3px solid rgba(183, 121, 31, .35);
            outline-offset: 3px;
        }

        a {
            text-decoration: none;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sidebar-width);
            padding: 26px 18px;
            background: var(--surface);
            border-right: 1px solid var(--border);
            z-index: 1000;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            transition: transform .3s ease;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 4px 8px;
            margin-bottom: 38px;
        }

        .brand-logo {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: linear-gradient(145deg, #d6a34f, #98631c);
            color: white;
            font-size: 22px;
            box-shadow: 0 5px 12px rgba(183, 121, 31, .2);
        }

        .brand-name {
            font-size: 16px;
            font-weight: 800;
            letter-spacing: -.6px;
        }

        .brand-name span {
            color: var(--primary);
        }

        .brand-caption {
            font-size: 10px;
            color: var(--muted);
            margin-top: 3px;
            letter-spacing: 1px;
        }

        .menu-title {
            padding: 0 12px;
            margin: 24px 0 10px;
            color: #aaa39b;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.3px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .menu a {
            min-height: 46px;
            padding: 0 13px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-radius: 11px;
            color: #78716c;
            font-size: 12.5px;
            font-weight: 600;
            transition: background .2s ease, color .2s ease,
                        transform .2s ease;
        }

        .menu a:hover {
            background: #faf8f5;
            color: var(--primary-dark);
            transform: translateX(3px);
        }

        .menu a.active {
            background: var(--primary-soft);
            color: var(--primary-dark);
            font-weight: 700;
        }

        .menu-icon {
            width: 30px;
            height: 30px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            background: #f7f5f2;
            font-size: 15px;
            flex-shrink: 0;
        }

        .menu a.active .menu-icon {
            background: #f0dfc4;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 20px;
        }

        .sidebar-profile {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 14px 10px;
            margin-bottom: 12px;
            background: #faf9f7;
            border: 1px solid var(--border);
            border-radius: 13px;
        }

        .profile-avatar {
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 50%;
            background: #f0dfc4;
            color: var(--primary-dark);
            font-size: 14px;
            font-weight: 800;
        }

        .profile-name {
            font-size: 11px;
            font-weight: 700;
        }

        .profile-role {
            margin-top: 3px;
            font-size: 10px;
            color: var(--muted);
        }

        .logout button {
            width: 100%;
            min-height: 43px;
            border: 1px solid var(--border);
            background: white;
            border-radius: 11px;
            color: #78716c;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s ease;
        }

        .logout button:hover {
            color: #b91c1c;
            background: #fef2f2;
            border-color: #fecaca;
        }

        /* MAIN AREA */

        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        .topbar {
            height: 78px;
            padding: 0 35px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(255,255,255,.92);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 900;
            backdrop-filter: blur(12px);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .page-heading {
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .page-subtitle {
            margin-top: 4px;
            font-size: 11px;
            color: var(--muted);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .topbar-date {
            color: #78716c;
            font-size: 11px;
            font-weight: 600;
        }

        .topbar-user {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--primary-soft);
            color: var(--primary-dark);
            font-weight: 800;
            border: 1px solid #efdfc5;
        }

        .content {
            padding: 30px 35px 45px;
            animation: pageEnter .45s ease both;
        }

        @keyframes pageEnter {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* MOBILE */

        .mobile-menu-btn {
            display: none;
            width: 40px;
            height: 40px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: white;
            color: var(--primary-dark);
            font-size: 20px;
            cursor: pointer;
        }

        .menu-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(28, 25, 23, .4);
            backdrop-filter: blur(2px);
            z-index: 950;
            opacity: 0;
            transition: opacity .25s ease;
        }

        .menu-overlay.show {
            display: block;
            opacity: 1;
        }

        /* COMMON COMPONENTS */

        .card {
            background: white;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 17px;
            border: 0;
            border-radius: 10px;
            background: var(--primary);
            color: white;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s ease;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(183,121,31,.2);
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .sidebar {
                transform: translateX(-105%);
                box-shadow: 15px 0 40px rgba(0,0,0,.08);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0;
            }

            .mobile-menu-btn {
                display: grid;
                place-items: center;
            }

            .topbar {
                padding: 0 22px;
                height: 68px;
            }

            .content {
                padding: 25px 22px;
            }
        }

        @media (max-width: 550px) {
            .topbar {
                padding: 0 15px;
            }

            .content {
                padding: 20px 14px 35px;
            }

            .topbar-date {
                display: none;
            }

            .page-heading {
                font-size: 15px;
            }

            .page-subtitle {
                font-size: 10px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

@php
    $currentUser = auth()->user();
    $displayName = $currentUser?->name ?? 'Administrator';
    $initial = strtoupper(substr($displayName, 0, 1));
@endphp

<div class="menu-overlay" id="menuOverlay"></div>

<!-- SIDEBAR -->
<aside class="sidebar" id="adminSidebar">

    <div class="brand">
        <div class="brand-logo">💍</div>

        <div>
            <div class="brand-name">Wedding<span>Admin</span></div>
            <div class="brand-caption">MANAGEMENT SYSTEM</div>
        </div>
    </div>

    <!-- MAIN MENU -->
    <div class="menu-title">MAIN MENU</div>

    <nav class="menu">

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

            <span class="menu-icon">▦</span>
            Dashboard
        </a>

    </nav>

    <!-- WEDDING MANAGEMENT -->
    <div class="menu-title">WEDDING MANAGEMENT</div>

    <nav class="menu">

        <a href="{{ route('admin.guests.index') }}"
           class="{{ request()->routeIs('admin.guests.*') ? 'active' : '' }}">

            <span class="menu-icon">♙</span>
            Guest Management
        </a>

        @if(Route::has('admin.gifts.index'))
            <a href="{{ route('admin.gifts.index') }}"
               class="{{ request()->routeIs('admin.gifts.*') ? 'active' : '' }}">
                <span class="menu-icon">🎁</span>
                Wedding Gift Register
            </a>
        @endif

        <a href="{{ route('admin.check-in.index') }}"
           class="{{ request()->routeIs('admin.check-in.*') ? 'active' : '' }}">

            <span class="menu-icon">✓</span>
            Wedding Check-in
        </a>

        <a href="{{ route('admin.events.index') }}"
           class="{{ request()->routeIs('admin.events.*') ? 'active' : '' }}">

            <span class="menu-icon">▣</span>
            Wedding Events
        </a>

        <a href="{{ route('admin.photos.index') }}"
           class="{{ request()->routeIs('admin.photos.*') ? 'active' : '' }}">

            <span class="menu-icon">▧</span>
            Photo Gallery
        </a>

    </nav>


<!-- FINANCIAL MANAGEMENT -->
<div class="menu-title">FINANCIAL MANAGEMENT</div>

<nav class="menu">

    @if(Route::has('admin.finance.dashboard'))

        <a href="{{ route('admin.finance.dashboard') }}"
           class="{{ request()->routeIs('admin.finance.dashboard') ? 'active' : '' }}">
            <span class="menu-icon">◈</span>
            Finance Dashboard
        </a>

        <a href="{{ route('admin.finance.transactions.index') }}"
           class="{{ request()->routeIs('admin.finance.transactions.*') ? 'active' : '' }}">
            <span class="menu-icon">↔</span>
            Transactions
        </a>

        <a href="{{ route('admin.finance.reports.index') }}"
           class="{{ request()->routeIs('admin.finance.reports.*') ? 'active' : '' }}">
            <span class="menu-icon">▤</span>
            Reports & Analytics
        </a>

        <a href="{{ route('admin.finance.categories.index') }}"
           class="{{ request()->routeIs('admin.finance.categories.*') ? 'active' : '' }}">
            <span class="menu-icon">◫</span>
            Categories
        </a>

        <a href="{{ route('admin.finance.exchange-rates.index') }}"
           class="{{ request()->routeIs('admin.finance.exchange-rates.*') ? 'active' : '' }}">
            <span class="menu-icon">＄</span>
            Exchange Rates
        </a>

    @endif

</nav>


    <!-- SYSTEM -->
    <div class="menu-title">SYSTEM</div>

    <nav class="menu">

        <a href="{{ route('admin.settings.index') }}"
           class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">

            <span class="menu-icon">⚙</span>
            Settings
        </a>

    </nav>

    <!-- SIDEBAR BOTTOM -->
    <div class="sidebar-bottom">

        <div class="sidebar-profile">

            <div class="profile-avatar">
                {{ $initial }}
            </div>

            <div>
                <div class="profile-name">
                    {{ $displayName }}
                </div>

                <div class="profile-role">
                    Administrator
                </div>
            </div>

        </div>

        <form class="logout"
              method="POST"
              action="{{ route('admin.logout') }}">

            @csrf

            <button type="submit">
                ↗ &nbsp; Sign Out
            </button>

        </form>

    </div>

</aside>


<!-- MAIN CONTENT -->
<div class="main-wrapper">

    <!-- TOPBAR -->
    <header class="topbar">

        <div class="topbar-left">

            <button type="button"
                    class="mobile-menu-btn"
                    id="menuToggle"
                    aria-label="Open navigation menu"
                    aria-controls="adminSidebar"
                    aria-expanded="false">

                ☰

            </button>

            <div>

                <div class="page-heading">
                    @yield('page-title', 'Dashboard')
                </div>

                <div class="page-subtitle">
                    @yield('page-subtitle', 'Welcome to your management workspace.')
                </div>

            </div>

        </div>

        <div class="topbar-right">

            <div class="topbar-date">
                {{ now()->format('D, d M Y') }}
            </div>

            <div class="topbar-user"
                 title="{{ $displayName }}">

                {{ $initial }}

            </div>

        </div>

    </header>


    <!-- PAGE CONTENT -->
    <main class="content" id="main-content" tabindex="-1">

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))

            <div style="
                padding:13px 16px;
                margin-bottom:20px;
                border:1px solid #bbf7d0;
                background:#f0fdf4;
                color:#166534;
                border-radius:12px;
                font-size:13px;
            ">

                ✓ {{ session('success') }}

            </div>

        @endif


        <!-- ERROR MESSAGE -->
        @if(session('error'))

            <div style="
                padding:13px 16px;
                margin-bottom:20px;
                border:1px solid #fecaca;
                background:#fef2f2;
                color:#991b1b;
                border-radius:12px;
                font-size:13px;
            ">

                {{ session('error') }}

            </div>

        @endif


        <!-- VALIDATION ERRORS -->
        @if($errors->any())

            <div style="
                padding:13px 16px;
                margin-bottom:20px;
                border:1px solid #fecaca;
                background:#fef2f2;
                color:#991b1b;
                border-radius:12px;
                font-size:13px;
            ">

                <strong>Please check the following:</strong>

                <ul style="margin:8px 0 0;padding-left:20px;">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        @yield('content')

    </main>

</div>


<!-- PAGE SCRIPTS -->
@stack('scripts')


<!-- MOBILE SIDEBAR SCRIPT -->
<script>
    (() => {

        const toggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('menuOverlay');

        if (!toggle || !sidebar || !overlay) {
            return;
        }

        function setMenu(open) {

            sidebar.classList.toggle('open', open);

            overlay.classList.toggle('show', open);

            toggle.setAttribute(
                'aria-expanded',
                String(open)
            );

            toggle.setAttribute(
                'aria-label',
                open
                    ? 'Close navigation menu'
                    : 'Open navigation menu'
            );

            document.body.style.overflow = open
                ? 'hidden'
                : '';

        }

        toggle.addEventListener('click', () => {

            setMenu(
                !sidebar.classList.contains('open')
            );

        });

        overlay.addEventListener('click', () => {

            setMenu(false);

        });

        sidebar.querySelectorAll('.menu a').forEach(link => {

            link.addEventListener('click', () => {

                setMenu(false);

            });

        });

        document.addEventListener('keydown', event => {

            if (event.key === 'Escape') {

                setMenu(false);

            }

        });

        window.addEventListener('resize', () => {

            if (window.innerWidth > 900) {

                setMenu(false);

            }

        });

    })();
</script>

</body>
</html>

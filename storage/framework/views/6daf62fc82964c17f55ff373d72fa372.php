
<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <meta name="color-scheme" content="light">

    <title><?php echo $__env->yieldContent('title', 'Wedding Admin'); ?> | Wedding Admin</title>

    <link href="https://fonts.googleapis.com/css2?family=Battambang:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: #f8f7f5;
            color: #292524;
            font-family: 'Plus Jakarta Sans', 'Battambang', sans-serif;
        }

        a, button, input, select, textarea {
            font: inherit;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible {
            outline: 3px solid #d6a34f;
            outline-offset: 3px;
        }

        .skip-link {
            position: absolute;
            top: -100px;
            left: 10px;
            z-index: 2000;
            padding: 12px 16px;
            background: #fff;
            color: #292524;
            border-radius: 8px;
        }

        .skip-link:focus {
            top: 10px;
        }

        /* Desktop Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: #fff;
            border-right: 1px solid #eee;
            padding: 28px 20px;
            overflow-y: auto;
            z-index: 1000;
        }

        .brand {
            font-size: 21px;
            font-weight: 800;
            margin-bottom: 45px;
        }

        .brand span {
            color: #b7791f;
        }

        .menu-title {
            font-size: 11px;
            color: #a8a29e;
            font-weight: 700;
            margin: 25px 0 12px;
        }

        .menu a {
            display: block;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 10px;
            text-decoration: none;
            color: #57534e;
            font-size: 13px;
            transition: background .2s ease, color .2s ease;
        }

        .menu a:hover {
            background: #faf5eb;
            color: #8a5a16;
        }

        .menu a.active {
            background: #f5e2c5;
            color: #8a5a16;
            font-weight: 700;
        }

        .sidebar-footer {
            margin-top: 35px;
            border-top: 1px solid #eee;
            padding-top: 18px;
        }

        .logout button {
            width: 100%;
            border: 1px solid #e7e5e4;
            background: white;
            padding: 11px 18px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
        }

        .logout button:hover {
            background: #fff4e5;
        }

        /* Main Content */
        .main {
            margin-left: 250px;
            min-height: 100vh;
            padding: 35px;
        }

        /* Mobile Header */
        .mobile-header {
            display: none;
        }

        .menu-overlay {
            display: none;
        }

        @media(max-width: 768px) {
            .mobile-header {
                display: flex;
                position: sticky;
                top: 0;
                z-index: 1100;
                width: 100%;
                min-height: 64px;
                padding: 10px 16px;
                align-items: center;
                justify-content: space-between;
                background: #fff;
                border-bottom: 1px solid #eee;
            }

            .mobile-brand {
                font-size: 18px;
                font-weight: 800;
            }

            .mobile-brand span {
                color: #b7791f;
            }

            .menu-toggle {
                width: 42px;
                height: 42px;
                border: 1px solid #eee;
                border-radius: 10px;
                background: #fff;
                color: #8a5a16;
                font-size: 23px;
                cursor: pointer;
            }

            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                width: min(290px, 85vw);
                height: 100dvh;
                padding: 25px 20px;
                transform: translateX(-105%);
                transition: transform .25s ease;
                z-index: 1200;
                box-shadow: none;
            }

            .sidebar.open {
                transform: translateX(0);
                box-shadow: 10px 0 40px rgba(0,0,0,.12);
            }

            .menu-overlay {
                position: fixed;
                inset: 0;
                z-index: 1150;
                background: rgba(0,0,0,.35);
            }

            .menu-overlay.show {
                display: block;
            }

            .main {
                margin-left: 0;
                width: 100%;
                min-height: calc(100vh - 64px);
                padding: 22px 16px;
            }

            .sidebar .brand {
                margin-bottom: 35px;
            }
        }

        @media(max-width: 420px) {
            .main {
                padding: 18px 12px;
            }
        }

        @media(prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            *, *::before, *::after {
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body>

<a href="#main-content" class="skip-link">Skip to main content</a>

<!-- Mobile Header -->
<header class="mobile-header">
    <div class="mobile-brand">
        💍 Wedding<span>Admin</span>
    </div>

    <button
        type="button"
        class="menu-toggle"
        id="menuToggle"
        aria-label="Open navigation menu"
        aria-controls="adminSidebar"
        aria-expanded="false">
        ☰
    </button>
</header>

<!-- Mobile Overlay -->
<div class="menu-overlay" id="menuOverlay"></div>

<!-- Sidebar -->
<aside class="sidebar" id="adminSidebar" aria-label="Admin sidebar">

    <div class="brand">
        💍 Wedding<span>Admin</span>
    </div>

    <div class="menu-title">MAIN MENU</div>

    <nav class="menu" aria-label="Main navigation">

        <a href="<?php echo e(route('admin.dashboard')); ?>"
           <?php if(request()->routeIs('admin.dashboard')): ?> aria-current="page" <?php endif; ?>
           class="<?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
            ▦ Dashboard
        </a>

        <a href="<?php echo e(route('admin.guests.index')); ?>"
           <?php if(request()->routeIs('admin.guests.*')): ?> aria-current="page" <?php endif; ?>
           class="<?php echo e(request()->routeIs('admin.guests.*') ? 'active' : ''); ?>">
            ♙ Guest Management
        </a>

        <a href="<?php echo e(route('admin.check-in.index')); ?>"
           <?php if(request()->routeIs('admin.check-in.*')): ?> aria-current="page" <?php endif; ?>
           class="<?php echo e(request()->routeIs('admin.check-in.*') ? 'active' : ''); ?>">
            ✓ Wedding Check-in
        </a>

        <a href="<?php echo e(route('admin.events.index')); ?>"
           <?php if(request()->routeIs('admin.events.*')): ?> aria-current="page" <?php endif; ?>
           class="<?php echo e(request()->routeIs('admin.events.*') ? 'active' : ''); ?>">
            ▣ Wedding Events
        </a>

        <a href="<?php echo e(route('admin.photos.index')); ?>"
           <?php if(request()->routeIs('admin.photos.*')): ?> aria-current="page" <?php endif; ?>
           class="<?php echo e(request()->routeIs('admin.photos.*') ? 'active' : ''); ?>">
            ▧ Photo Gallery
        </a>

        <a href="<?php echo e(route('admin.settings.index')); ?>"
           <?php if(request()->routeIs('admin.settings.*')): ?> aria-current="page" <?php endif; ?>
           class="<?php echo e(request()->routeIs('admin.settings.*') ? 'active' : ''); ?>">
            ⚙ Settings
        </a>

    </nav>

    <div class="sidebar-footer">
        <form class="logout" method="POST" action="<?php echo e(route('admin.logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit">Logout ↗</button>
        </form>
    </div>

</aside>

<!-- Main Content -->
<main class="main" id="main-content" tabindex="-1">
    <?php echo $__env->yieldContent('content'); ?>
</main>

<?php echo $__env->yieldPushContent('scripts'); ?>

<script>
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('adminSidebar');
    const menuOverlay = document.getElementById('menuOverlay');

    function setMenu(open) {
        if (!menuToggle || !sidebar || !menuOverlay) return;

        sidebar.classList.toggle('open', open);
        menuOverlay.classList.toggle('show', open);
        menuToggle.setAttribute('aria-expanded', String(open));
        menuToggle.setAttribute(
            'aria-label',
            open ? 'Close navigation menu' : 'Open navigation menu'
        );

        document.body.style.overflow = open ? 'hidden' : '';
    }

    menuToggle?.addEventListener('click', () => {
        setMenu(!sidebar.classList.contains('open'));
    });

    menuOverlay?.addEventListener('click', () => setMenu(false));

    sidebar?.querySelectorAll('.menu a').forEach(link => {
        link.addEventListener('click', () => setMenu(false));
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') setMenu(false);
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 768) setMenu(false);
    });
</script>

</body>
</html>
<?php /**PATH /Users/Pech/Documents/Pech/wedding-mini-app/resources/views/layouts/admin.blade.php ENDPATH**/ ?>
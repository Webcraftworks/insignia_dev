<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Dashboard') - INSIGNIA Admin
    </title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    @stack('styles')

    <style>
        :root {
            --admin-sidebar-width: 260px;
            --admin-primary: #111827;
            --admin-secondary: #6b7280;
            --admin-border: #e5e7eb;
            --admin-bg: #f5f7fb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--admin-bg);
            color: #111827;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont,
                "Segoe UI", sans-serif;
        }

        .admin-wrapper {
            min-height: 100vh;
        }

        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--admin-sidebar-width);
            height: 100vh;
            background: #111827;
            z-index: 1050;
            overflow-y: auto;
            transition: transform .25s ease;
        }

        .admin-brand {
            height: 72px;
            display: flex;
            align-items: center;
            padding: 0 24px;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .admin-brand a {
            color: #fff;
            text-decoration: none;
            font-size: 21px;
            font-weight: 700;
            letter-spacing: .5px;
        }

        .admin-brand small {
            display: block;
            color: #9ca3af;
            font-size: 10px;
            letter-spacing: 1.5px;
            margin-top: 2px;
        }

        .admin-nav {
            padding: 18px 12px;
        }

        .admin-nav-section {
            padding: 12px 12px 8px;
            color: #6b7280;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
        }

        .admin-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 13px;
            margin-bottom: 4px;
            border-radius: 8px;
            color: #d1d5db;
            text-decoration: none;
            font-size: 14px;
            transition: all .2s ease;
        }

        .admin-nav-link i {
            width: 20px;
            font-size: 17px;
        }

        .admin-nav-link:hover {
            background: rgba(255,255,255,.07);
            color: #fff;
        }

        .admin-nav-link.active {
            background: #fff;
            color: #111827;
            font-weight: 600;
        }

        .admin-main {
            margin-left: var(--admin-sidebar-width);
            min-height: 100vh;
        }

        .admin-header {
            height: 72px;
            background: #fff;
            border-bottom: 1px solid var(--admin-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .admin-header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .sidebar-toggle {
            border: 0;
            background: transparent;
            font-size: 22px;
            display: none;
        }

        .admin-header-title {
            font-size: 18px;
            font-weight: 600;
            margin: 0;
        }

        .admin-header-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .admin-user {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #111827;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
        }

        .admin-user-info strong {
            display: block;
            font-size: 13px;
            line-height: 1.2;
        }

        .admin-user-info span {
            display: block;
            font-size: 11px;
            color: #6b7280;
        }

        .admin-content {
            padding: 28px;
        }

        .page-heading {
            margin-bottom: 24px;
        }

        .page-heading h1 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .page-heading p {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
        }

        .admin-overlay {
            display: none;
        }

        @media (max-width: 991.98px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }

            .admin-sidebar.show {
                transform: translateX(0);
            }

            .admin-main {
                margin-left: 0;
            }

            .sidebar-toggle {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .admin-overlay {
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.45);
                z-index: 1040;
            }

            .admin-overlay.show {
                display: block;
            }

            .admin-content {
                padding: 20px;
            }

            .admin-user-info {
                display: none;
            }
        }
    </style>

    @stack('head')
</head>

<body>

<div class="admin-wrapper">

    @include('admin.layouts.sidebar')

    <div class="admin-overlay" id="adminOverlay"></div>

    <main class="admin-main">

        @include('admin.layouts.header')

        <div class="admin-content">
            @yield('content')
        </div>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('adminOverlay');
        const toggle = document.getElementById('sidebarToggle');

        function closeSidebar() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        }

        toggle?.addEventListener('click', function () {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        });

        overlay?.addEventListener('click', closeSidebar);

    });
</script>

@stack('scripts')

</body>
</html>

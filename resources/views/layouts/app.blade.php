<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Inventaris Kampus') - STTI Cirebon</title>

    <!-- Fonts -->

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- 🔥 CSS UNTUK HORIZONTAL SCROLL HINT 🔥 -->
    <style>
        .scroll-hint {
            position: fixed;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            background: #1e293b;
            color: #f8fafc;
            padding: 10px 20px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 500;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            z-index: 99999;
            width: max-content;
            max-width: 95vw;
            white-space: nowrap;
            display: block;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .scroll-hint.show {
            opacity: 1;
            visibility: visible;
            transform: translateX(-50%) translateY(-10px);
        }

        .scroll-hint .kbd {
            background: #334155;
            color: #e2e8f0;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: monospace;
            font-size: 12px;
            font-weight: bold;
            border-bottom: 2px solid #0f172a;
        }

        .notification-menu { position: relative; }
        .notification-bell { position: relative; display: grid; place-items: center; width: 40px; height: 40px; list-style: none; cursor: pointer; border-radius: 8px; background: var(--secondary-color, #f1f5f9); }
        .notification-bell::-webkit-details-marker { display: none; }
        .notification-count { position: absolute; top: -5px; right: -5px; min-width: 18px; padding: 1px 4px; border-radius: 999px; background: #dc2626; color: #fff; text-align: center; font-size: 10px; font-weight: 700; }
        .notification-dropdown { position: absolute; z-index: 1000; top: calc(100% + 8px); right: 0; width: min(360px, calc(100vw - 32px)); max-height: 70vh; overflow-y: auto; padding: 10px; border: 1px solid #e2e8f0; border-radius: 10px; background: #fff; color: #1f2937; box-shadow: 0 12px 30px #0f172a24; }
        @media (max-width: 768px) {
            .notification-dropdown {
                position: fixed !important;
                top: 66px !important;
                left: 12px !important;
                right: 12px !important;
                width: auto !important;
                max-width: none !important;
                max-height: 72vh !important;
            }
        }
        .notification-dropdown-heading, .notification-entry { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; }
        .notification-dropdown-heading { padding: 6px 8px 10px; border-bottom: 1px solid #e5e7eb; }
        .notification-entry { padding: 10px 8px; border-bottom: 1px solid #f1f5f9; }
        .notification-entry.is-unread { background: #eff6ff; }
        .notification-entry-link { display: grid; gap: 4px; min-width: 0; color: inherit; text-decoration: none; }
        .notification-entry-link span { font-size: 13px; }
        .notification-entry-link small { color: #64748b; font-size: 11px; }
        .notification-action { padding: 0; border: 0; background: none; color: #2563eb; cursor: pointer; white-space: nowrap; font-size: 11px; }
        .notification-empty { margin: 12px 8px; color: #64748b; font-size: 13px; }
        /* Buka kunci overflow parent agar position: sticky bekerja di seluruh halaman */
        html, body, #app, .dashboard, .main-content {
            overflow-x: clip !important;
            overflow-y: visible !important;
        }

        /* Pastikan main-content & navbar selalu pas dengan lebar layar (tidak terpotong saat sidebar dibuka) */
        .main-content {
            min-width: 0 !important;
            flex: 1 1 auto !important;
            max-width: 100% !important;
        }

        /* Buka kunci overflow pembungkus tabel/card agar .table-header & filter bar bisa sticky */
        .main-content .card,
        .main-content .content-card,
        .main-content .data-table-container {
            overflow: visible !important;
        }

        /* Jadikan seluruh .table-header (bar judul + kotak pencarian + filter) sticky di semua halaman */
        .data-table-container > .table-header {
            position: -webkit-sticky !important;
            position: sticky !important;
            top: 0 !important;
            z-index: 900 !important;
            background: var(--card-bg, #ffffff) !important;
            border-bottom: 1px solid var(--border-color, #e2e8f0);
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            box-shadow: 0 4px 10px -4px rgba(15, 23, 42, 0.08);
        }

        /* Untuk halaman yang meletakkan <form method="GET"> tepat di bawah .table-header (Peminjaman, Pemeliharaan, Pengajuan, Log, Pengguna) */
        .data-table-container > form[method="GET"] {
            position: -webkit-sticky !important;
            position: sticky !important;
            top: var(--sinadas-tblheader-h, 78px) !important;
            z-index: 890 !important;
            background: var(--card-bg, #ffffff) !important;
            border-bottom: 1px solid var(--border-color, #e2e8f0);
            box-shadow: 0 4px 10px -4px rgba(15, 23, 42, 0.08);
        }

        body.dark-mode .data-table-container > .table-header,
        body.dark-mode .data-table-container > form[method="GET"] {
            background: var(--card-bg, #1e293b) !important;
            border-bottom-color: rgba(148, 163, 184, 0.16);
            box-shadow: 0 4px 12px -4px rgba(0, 0, 0, 0.35);
        }

        /* Sticky Top Navbar & Sticky Filter/Search Bar di semua halaman */
        .main-content > nav.navbar,
        nav.navbar {
            position: -webkit-sticky !important;
            position: sticky !important;
            top: 0 !important;
            z-index: 950 !important;
            width: 100% !important;
            max-width: 100% !important;
            box-sizing: border-box !important;
            background: var(--card-bg, #ffffff) !important;
            border-bottom: 1px solid var(--border-color, #e2e8f0);
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06);
        }

        .navbar-nav {
            display: flex !important;
            align-items: center !important;
            gap: 0.65rem !important;
            flex-shrink: 0 !important;
        }

        body.dark-mode .main-content > nav.navbar {
            background: var(--card-bg, #1e293b);
            border-bottom-color: rgba(148, 163, 184, 0.16);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
        }

        .sinadas-sticky-filter {
            position: sticky;
            top: var(--sinadas-navbar-h, 64px);
            z-index: 900;
            background: var(--card-bg, #ffffff);
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
            margin-bottom: 0.75rem;
            border-bottom: 1px solid var(--border-color, #e2e8f0);
            box-shadow: 0 4px 10px -4px rgba(15, 23, 42, 0.08);
        }

        body.dark-mode .sinadas-sticky-filter {
            background: var(--card-bg, #1e293b);
            border-bottom-color: rgba(148, 163, 184, 0.16);
            box-shadow: 0 4px 12px -4px rgba(0, 0, 0, 0.35);
        }

        /* Mencegah ikon panah SVG pagination Tailwind membengkak raksasa */
        nav[role="navigation"] svg,
        .pagination svg {
            width: 1.125rem !important;
            height: 1.125rem !important;
            max-width: 1.125rem !important;
            max-height: 1.125rem !important;
            display: inline-block;
            vertical-align: middle;
        }

        nav[role="navigation"] {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            font-size: 0.875rem;
        }

        nav[role="navigation"] > div:first-child {
            display: none;
        }

        nav[role="navigation"] > div:last-child {
            width: 100%;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }

        nav[role="navigation"] a,
        nav[role="navigation"] span[aria-current="page"] > span,
        nav[role="navigation"] span[aria-disabled="true"] > span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2rem;
            height: 2rem;
            padding: 0 0.6rem;
            border-radius: 6px;
            border: 1px solid var(--border-color, #cbd5e1);
            text-decoration: none;
            font-size: 0.8125rem;
        }

        nav[role="navigation"] span[aria-current="page"] > span {
            background: #2563eb;
            color: #ffffff;
            border-color: #2563eb;
            font-weight: 600;
        }

        @media print {
            .main-content > nav.navbar,
            .sinadas-sticky-filter {
                position: static !important;
                box-shadow: none !important;
            }
        }
    </style>
    @stack('styles')
    <style>
        html, body, #app, .dashboard, .main-content, .content-area, .page-container, .data-table-container, .card, .content-card {
            overflow-x: clip !important;
            overflow-y: visible !important;
        }
        .table-wrapper {
            overflow-x: auto !important;
            overflow-y: visible !important;
        }
        .main-content > nav.navbar,
        nav.navbar {
            position: sticky !important;
            top: 0 !important;
            z-index: 950 !important;
            width: 100% !important;
            max-width: 100% !important;
            box-sizing: border-box !important;
            background: var(--card-bg, #ffffff) !important;
        }
        /* Desktop (>= 769px): Navbar + Filter/Search Bar menempel ramping di atas */
        @media (min-width: 769px) {
            .data-table-container > .table-header {
                position: sticky !important;
                top: var(--sinadas-navbar-h, 64px) !important;
                z-index: 900 !important;
                background: var(--card-bg, #ffffff) !important;
                border-bottom: 1px solid var(--border-color, #e2e8f0);
                padding-top: 0.9rem !important;
                padding-bottom: 0.9rem !important;
            }
            .data-table-container > form[method="GET"],
            .sinadas-sticky-filter {
                position: sticky !important;
                top: var(--sinadas-subfilter-top, 130px) !important;
                z-index: 890 !important;
                background: var(--card-bg, #ffffff) !important;
                border-bottom: 1px solid var(--border-color, #e2e8f0);
            }
        }

        /* Mobile (<= 768px): Navbar tetap sticky di atas; filter bar tidak memakan setengah layar HP saat scroll */
        @media (max-width: 768px) {
            .data-table-container > .table-header,
            .data-table-container > form[method="GET"],
            .sinadas-sticky-filter {
                position: static !important;
            }
        }
        body.dark-mode .main-content > nav.navbar,
        body.dark-mode nav.navbar,
        body.dark-mode .data-table-container > .table-header,
        body.dark-mode .data-table-container > form[method="GET"] {
            background: var(--card-bg, #1e293b) !important;
        }
        @media print {
            .main-content > nav.navbar,
            nav.navbar,
            .data-table-container > .table-header,
            .data-table-container > form[method="GET"] {
                position: static !important;
            }
        }
    </style>
    <style>
        @media (min-width: 1024px) {
            .sidebar.collapsed .sidebar-header {
                padding: 1rem 0.5rem !important;
                display: flex !important;
                justify-content: center !important;
                align-items: center !important;
            }
            .sidebar.collapsed .logo {
                justify-content: center !important;
                gap: 0 !important;
            }
            .sidebar.collapsed .logo-img {
                display: block !important;
                width: 36px !important;
                height: 36px !important;
                object-fit: contain !important;
                margin: 0 auto !important;
            }
            .sidebar.collapsed .logo-text {
                display: none !important;
            }
        }
        @media (max-width: 1023px) {
            .sidebar .logo-text,
            .sidebar.collapsed .logo-text {
                display: flex !important;
                opacity: 1 !important;
                pointer-events: auto !important;
            }
        }
        .footer, .footer-content, .footer-section, .footer-bottom {
            box-sizing: border-box !important;
        }
        .footer {
            width: 100% !important;
            max-width: 100% !important;
            overflow: visible !important;
        }
        .footer-section {
            min-width: 0 !important;
        }
        @media (min-width: 1024px) {
            .footer-content {
                width: 100% !important;
                max-width: 100% !important;
                padding: 1.5rem 1.75rem !important;
                grid-template-columns: minmax(210px, 1.25fr) minmax(210px, 1.15fr) minmax(180px, 0.95fr) minmax(155px, 0.85fr) !important;
                gap: 1.5rem !important;
                align-items: start !important;
            }
            .footer-links {
                display: grid !important;
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
                column-gap: 0.85rem !important;
                row-gap: 0.35rem !important;
            }
            .footer-links li {
                margin-bottom: 0 !important;
            }
            .footer-logo-text p {
                font-size: 0.76rem !important;
                line-height: 1.3 !important;
            }
            .footer-bottom {
                padding: 0.85rem 4.75rem 0.85rem 1.75rem !important;
            }
        }
        .footer-description {
            text-align: justify !important;
            text-justify: inter-word !important;
            line-height: 1.45 !important;
            font-size: 0.8125rem !important;
            margin-top: 0.65rem !important;
        }
        .footer-links li {
            margin-bottom: 0.35rem !important;
            line-height: 1.4 !important;
        }
        @media (max-width: 768px) {
            .footer-logo-text p {
                white-space: normal !important;
                line-height: 1.35 !important;
                font-size: 0.78rem !important;
            }
            .footer-description {
                text-align: justify !important;
                line-height: 1.45 !important;
                max-width: 100% !important;
                padding-inline: 0.25rem !important;
            }
        }
        .footer-bottom {
            padding-right: 4.75rem !important;
        }
        @media (max-width: 768px) {
            .footer-bottom {
                padding-right: 1rem !important;
                padding-bottom: 5rem !important;
            }
        }
        .footer-bottom .back-to-top,
        .footer-bottom button[onclick*="scrollTo"] {
            display: none !important;
        }
        #sidebar,
        #mainContent,
        #sidebar .sidebar-header,
        #sidebar .logo,
        #sidebar .logo-img,
        #sidebar .logo-text,
        #sidebar .nav-link,
        #sidebar .nav-link span,
        #sidebar .nav-link svg {
            transition: none !important;
            animation: none !important;
        }
        @media (min-width: 1024px) {
            html.sinadas-sb-open #sidebar.collapsed {
                width: var(--sidebar-width, 260px) !important;
            }
            html.sinadas-sb-open #mainContent.sidebar-collapsed {
                margin-left: var(--sidebar-width, 260px) !important;
            }
            .footer {
                margin-left: 0 !important;
                width: 100% !important;
                transition: none !important;
            }
            html.sinadas-sb-open #sidebar.collapsed .sidebar-header {
                padding: 12px 14px !important;
                justify-content: flex-start !important;
            }
            html.sinadas-sb-open #sidebar.collapsed .logo {
                justify-content: flex-start !important;
                gap: 0.75rem !important;
            }
            html.sinadas-sb-open #sidebar.collapsed .logo-img {
                margin: 0 !important;
            }
            html.sinadas-sb-open #sidebar.collapsed .logo-text,
            html.sinadas-sb-open #sidebar.collapsed .sinadas-brand-wrap {
                display: flex !important;
                opacity: 1 !important;
            }
            html.sinadas-sb-open #sidebar.collapsed .nav-link {
                justify-content: flex-start !important;
                padding: 0.65rem 1rem !important;
            }
            html.sinadas-sb-open #sidebar.collapsed .nav-link span {
                display: inline !important;
                opacity: 1 !important;
            }
        }
    </style>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@1,900&display=swap"
        rel="stylesheet">
    <script>
        (function () {
            try {
                if (localStorage.getItem('darkMode') === 'true') {
                    document.documentElement.classList.add('dark-mode');
                }
                if (window.innerWidth >= 1024 && localStorage.getItem('sinadas_sidebar_expanded') === '1') {
                    document.documentElement.classList.add('sinadas-sb-open');
                }
            } catch (e) {}
        })();
    </script>
    <style>
        html.dark-mode,
        html.dark-mode body {
            background-color: #0f172a !important;
            color: #f1f5f9 !important;
            color-scheme: dark;
        }
    </style>
    @include('partials.dark-mode-theme')
    @include('partials.mobile-ux-styles')
    <style>
        /* Hilangkan ruang kosong berlebih di bagian bawah kartu & main-content pada SEMUA halaman */
        .main-content {
            min-height: 0 !important;
        }
        .data-table-container {
            min-height: 0 !important;
            height: auto !important;
            flex: 0 0 auto !important;
            margin-bottom: 0 !important;
        }
        @media (max-width: 768px) {
            .main-content {
                padding-bottom: 1rem !important;
            }
            .data-table-container {
                padding-bottom: 0.25rem !important;
            }
        }
    </style>
    <style>
        @media (min-width: 1024px) {
            body .footer {
                margin-top: 2rem !important;
                margin-left: 72px !important;
                width: calc(100% - 72px) !important;
                box-sizing: border-box !important;
            }
            html.sinadas-sb-open body .footer,
            body:has(#sidebar:not(.collapsed)) .footer {
                margin-left: 260px !important;
                width: calc(100% - 260px) !important;
            }
            /* Jika footer berada di dalam #mainContent (seperti Dashboard), samakan jarak atas & lebarnya dengan halaman lain */
            #mainContent .footer {
                margin-left: 0 !important;
                margin-top: 1.5rem !important;
                width: 100% !important;
            }
        }
    </style>
    <style>
        /* Haluskan transisi perpindahan halaman & cegah layout shift avatar/logo saat refresh */
        @view-transition {
            navigation: auto;
        }
        .profile-img {
            width: 36px !important;
            height: 36px !important;
            aspect-ratio: 1 / 1 !important;
            object-fit: cover !important;
            border-radius: 50% !important;
            background-color: #2563eb !important;
            flex-shrink: 0 !important;
        }
        .logo-img {
            width: 38px !important;
            height: 38px !important;
            aspect-ratio: 1 / 1 !important;
            object-fit: contain !important;
            flex-shrink: 0 !important;
        }
    </style>
    <script>
        // Prefetch halaman tujuan seketika saat jari menyentuh atau kursor mengarah ke tautan internal (perpindahan halaman instan)
        (function () {
            const prefetched = new Set();
            const prefetchUrl = (url) => {
                if (!url || prefetched.has(url)) return;
                try {
                    const parsed = new URL(url, window.location.origin);
                    if (parsed.origin !== window.location.origin) return;
                    if (parsed.pathname === window.location.pathname && parsed.search === window.location.search) return;
                    if (/logout|export|pdf|excel|print|delete|destroy/i.test(parsed.pathname)) return;
                    prefetched.add(url);
                    const link = document.createElement('link');
                    link.rel = 'prefetch';
                    link.href = parsed.href;
                    document.head.appendChild(link);
                } catch (_) {}
            };
            document.addEventListener('touchstart', (e) => {
                const a = e.target.closest && e.target.closest('a[href]');
                if (a) prefetchUrl(a.href);
            }, { passive: true });
            document.addEventListener('mouseover', (e) => {
                const a = e.target.closest && e.target.closest('a[href]');
                if (a) prefetchUrl(a.href);
            }, { passive: true });
        })();
    </script>
    <style>
        @media (min-width: 1024px) {
            /* Kondisi Sidebar Terbuka (260px) */
            html.sinadas-sb-open #sidebar,
            #sidebar:not(.collapsed) {
                width: 260px !important;
                left: 0 !important;
            }
            html.sinadas-sb-open #mainContent,
            #sidebar:not(.collapsed) ~ #mainContent {
                margin-left: 260px !important;
                width: calc(100% - 260px) !important;
            }
            html.sinadas-sb-open .navbar,
            #sidebar:not(.collapsed) ~ .navbar,
            #sidebar:not(.collapsed) ~ #mainContent .navbar {
                left: 260px !important;
                right: 0 !important;
                width: auto !important;
            }
            html.sinadas-sb-open footer.footer,
            #sidebar:not(.collapsed) ~ footer.footer {
                margin-left: 260px !important;
                width: calc(100% - 260px) !important;
            }

            /* Kondisi Sidebar Tertutup / Collapsed (72px) */
            html:not(.sinadas-sb-open) #sidebar.collapsed,
            #sidebar.collapsed {
                width: 72px !important;
                left: 0 !important;
            }
            html:not(.sinadas-sb-open) #mainContent,
            #sidebar.collapsed ~ #mainContent {
                margin-left: 72px !important;
                width: calc(100% - 72px) !important;
            }
            html:not(.sinadas-sb-open) .navbar,
            #sidebar.collapsed ~ .navbar,
            #sidebar.collapsed ~ #mainContent .navbar {
                left: 72px !important;
                right: 0 !important;
                width: auto !important;
            }
            html:not(.sinadas-sb-open) footer.footer,
            #sidebar.collapsed ~ footer.footer {
                margin-left: 72px !important;
                width: calc(100% - 72px) !important;
            }

            /* Jika footer di dalam #mainContent (seperti Dashboard), menempel penuh 100% tanpa gap kiri */
            #mainContent footer.footer {
                margin-left: 0 !important;
                width: 100% !important;
            }
        }
    </style>
    <style>
        @media (min-width: 1024px) {
            #mainContent {
                padding: 0 !important;
                display: flex !important;
                flex-direction: column !important;
                min-height: 100vh !important;
            }
            #mainContent > .navbar {
                position: sticky !important;
                top: 0 !important;
                left: 0 !important;
                right: 0 !important;
                width: 100% !important;
                margin: 0 !important;
                border-radius: 0 !important;
            }
            #mainContent > .content-area {
                flex: 1 0 auto !important;
                padding: 1.15rem 1.5rem !important;
                width: 100% !important;
                box-sizing: border-box !important;
            }
            #mainContent > footer.footer {
                margin: 0 !important;
                width: 100% !important;
                border-radius: 0 !important;
                box-sizing: border-box !important;
            }
        }
    </style>
    <style>
        /* Cegah header tabel & table-header menimpa / memotong baris data saat scroll di SEMUA halaman */
        .data-table-container .table-header,
        .data-table-container .table-wrapper,
        .data-table-container .data-table thead,
        .data-table-container .data-table thead th,
        .sinadas-sticky-filter-bar {
            position: static !important;
            top: auto !important;
            transform: none !important;
        }
        .data-table-container .data-table thead th {
            background: var(--light-bg, #f8fafc) !important;
            z-index: 1 !important;
        }
        body.dark-mode .data-table-container .data-table thead th {
            background: #0f172a !important;
        }
    </style>
</head>

<body class="@if (session('dark_mode')) dark-mode @endif"
    data-sinadas-user-id="{{ auth()->id() }}"
    data-sinadas-draft-success="{{ session()->has('draft_cleanup') ? '1' : '0' }}"
    data-sinadas-draft-failure="{{ ($errors->any() || session()->has('error')) ? '1' : '0' }}">
    <script>if(document.documentElement.classList.contains('dark-mode'))document.body.classList.add('dark-mode');</script>
    <div id="app" class="dashboard">
        <!-- Sidebar -->
        <aside id="sidebar" class="sidebar collapsed">
            <div class="sidebar-header">
                <a href="{{ route('dashboard') }}" class="logo">
                    <img src="{{ asset('assets/logo-stti.png') }}" alt="STTI Logo" class="logo-img" width="38" height="38" loading="eager" decoding="sync">
                    <span class="logo-text sinadas-brand-wrap">
    <span class="sinadas-brand-title">SINADAS</span>
    <span class="sinadas-brand-sub">Sistem Informasi Inventaris dan Administrasi Aset</span>
</span>
                </a>
            </div>

            <nav class="sidebar-nav">
                @can('access-module', 'dashboard')
                    <a href="{{ route('dashboard') }}"
                        class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" data-page="dashboard">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="7" height="7" />
                            <rect x="14" y="3" width="7" height="7" />
                            <rect x="14" y="14" width="7" height="7" />
                            <rect x="3" y="14" width="7" height="7" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                @endcan

                @can('access-module', 'assets-inv')
                    <a href="{{ route('assets-inv.index') }}"
                        class="nav-link {{ request()->routeIs(['assets-inv.*', 'intangible-assets.*']) ? 'active' : '' }}"
                        data-page="assets">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path
                                d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                            <polyline points="3.27,6.96 12,12.01 20.73,6.96" />
                            <line x1="12" y1="22.08" x2="12" y2="12" />
                        </svg>
                        <span>Master Data Aset</span>
                    </a>
                @endcan

                @can('access-module', 'borrowing')
                    <a href="{{ route('borrowings.index') }}"
                        class="nav-link {{ request()->routeIs('borrowings.*') ? 'active' : '' }}" data-page="borrowing">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z" />
                        </svg>
                        <span>Peminjaman</span>
                    </a>
                @endcan

                @can('access-module', 'maintenance')
                    <a href="{{ route('maintenances.index') }}"
                        class="nav-link {{ request()->routeIs('maintenances.*') ? 'active' : '' }}"
                        data-page="maintenance">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path
                                d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z" />
                        </svg>
                        <span>Pemeliharaan</span>
                    </a>
                @endcan

                {{-- MENU PENGGUNA & LOG AKTIVITAS --}}
                @can('access-module', 'users')
                    <a href="{{ route('users.index') }}"
                        class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" data-page="users">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                        <span>Pengguna</span>
                    </a>

                @endcan

                @can('view-activity-logs')
                    <a href="{{ route('activity-logs.index') }}"
                        class="nav-link {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}"
                        data-page="activity-logs">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14,2 14,8 20,8" />
                            <line x1="16" y1="13" x2="8" y2="13" />
                            <line x1="16" y1="17" x2="8" y2="17" />
                            <polyline points="10,9 9,9 8,9" />
                        </svg>
                        <span>Log Aktivitas</span>
                    </a>
                @endcan

                @can('access-module', 'requests')
                    <a href="{{ route('requests.index') }}"
                        class="nav-link {{ request()->routeIs('requests.*') ? 'active' : '' }}" data-page="requests">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14,2 14,8 20,8" />
                            <line x1="16" y1="13" x2="8" y2="13" />
                            <line x1="16" y1="17" x2="8" y2="17" />
                            <polyline points="10,9 9,9 8,9" />
                        </svg>
                        <span>Pengajuan</span>
                    </a>
                @endcan

                @can('access-module', 'reports')
                    <a href="{{ route('reports.index') }}"
                        class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" data-page="reports">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14,2 14,8 20,8" />
                            <line x1="16" y1="13" x2="8" y2="13" />
                            <line x1="16" y1="17" x2="8" y2="17" />
                        </svg>
                        <span>Laporan</span>
                    </a>
                @endcan

                @can('manage-qr-codes')
                    <a href="{{ route('qrcodes.index') }}"
                        class="nav-link {{ request()->routeIs('qrcodes.*') ? 'active' : '' }}" data-page="qrCode">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="7" height="7" rx="1" />
                            <rect x="14" y="3" width="7" height="7" rx="1" />
                            <rect x="3" y="14" width="7" height="7" rx="1" />
                            <rect x="14" y="14" width="3" height="3" />
                            <rect x="18" y="14" width="3" height="3" />
                            <rect x="14" y="18" width="3" height="3" />
                            <rect x="18" y="18" width="3" height="3" />
                        </svg>
                        <span>Manajemen QR Code</span>
                    </a>
                @endcan
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content sidebar-collapsed" id="mainContent">
            <script>
                (function () {
                    if (window.innerWidth >= 1024 && localStorage.getItem('sinadas_sidebar_expanded') === '1') {
                        document.getElementById('sidebar')?.classList.remove('collapsed');
                        document.getElementById('mainContent')?.classList.remove('sidebar-collapsed');
                    }
                })();
            </script>
            <!-- Navbar -->
            <nav class="navbar">
                <div class="navbar-left">
                    <button class="menu-toggle" id="menuToggle" aria-label="Toggle Menu">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                    <span class="navbar-brand" id="pageTitle">@yield('page-title', 'Dashboard')</span>
                </div>
                <div class="navbar-nav">
                    @php
                        $notificationUser = auth()->user();
                        $headerNotifications = $notificationUser->notifications()
                            ->select('notifications.*')
                            ->selectSub($notificationUser->unreadNotifications()->reorder()->selectRaw('count(*)'), 'header_unread_count')
                            ->latest()
                            ->limit(8)
                            ->get();
                        $headerUnreadCount = (int) ($headerNotifications->first()->header_unread_count ?? 0);
                    @endphp
                    <details class="notification-menu">
                        <summary class="notification-bell" aria-label="Notifikasi" title="Notifikasi">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                            @if ($headerUnreadCount > 0)
                                <span class="notification-count">{{ $headerUnreadCount > 99 ? '99+' : $headerUnreadCount }}</span>
                            @endif
                        </summary>
                        <div class="notification-dropdown">
                            <div class="notification-dropdown-heading">
                                <strong>Notifikasi</strong>
                                @if ($headerUnreadCount > 0)
                                    <form method="POST" action="{{ route('notifications.read-all') }}">
                                        @csrf
                                        <button type="submit" class="notification-action">Tandai semua dibaca</button>
                                    </form>
                                @endif
                            </div>
                            @forelse ($headerNotifications as $notification)
                                @php $notificationData = $notification->data ?? []; @endphp
                                <div class="notification-entry {{ $notification->read_at ? '' : 'is-unread' }}">
                                    @if (!empty($notificationData['url']))
                                        <a href="{{ $notificationData['url'] }}" class="notification-entry-link">
                                            <strong>{{ $notificationData['title'] ?? $notificationData['ticket_number'] ?? 'Notifikasi SINADAS' }}</strong>
                                            <span>{{ $notificationData['message'] ?? 'Ada informasi baru.' }}</span>
                                            <small>{{ $notification->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</small>
                                        </a>
                                    @else
                                        <div class="notification-entry-link">
                                            <strong>{{ $notificationData['title'] ?? 'Notifikasi SINADAS' }}</strong>
                                            <span>{{ $notificationData['message'] ?? 'Ada informasi baru.' }}</span>
                                            <small>{{ $notification->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</small>
                                        </div>
                                    @endif
                                    @if (!$notification->read_at)
                                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                            @csrf
                                            <button type="submit" class="notification-action">Tandai dibaca</button>
                                        </form>
                                    @endif
                                </div>
                            @empty
                                <p class="notification-empty">Belum ada notifikasi.</p>
                            @endforelse
                        </div>
                    </details>
                    <button class="btn btn-secondary" onclick="toggleDarkMode()" id="darkModeBtn"
                        aria-label="Toggle Dark Mode">
                        <span id="darkModeToggleIcon" style="display:inline-flex;align-items:center;justify-content:center;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg></span>
                    </button>
                    <details class="user-profile-menu" style="position:relative">
                        <summary class="user-profile sinadas-profile-trigger" aria-label="Menu Profil Pengguna">
                            <img src="{{ auth()->user()->avatar_url }}" alt="Profile" class="profile-img" id="userAvatarImg" width="36" height="36" loading="eager" decoding="sync" style="background:#2563eb;">
                            <div class="sinadas-profile-text">
                                <span id="currentUser">{{ auth()->user()->name }}</span>
                                <span id="userRole" class="user-role">{{ auth()->user()->level }}</span>
                            </div>
                            <svg class="sinadas-profile-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </summary>
                        <div class="sinadas-profile-dropdown">
                            <div class="sinadas-profile-dropdown-head">
                                <img src="{{ auth()->user()->avatar_url }}" alt="" class="sinadas-profile-dropdown-avatar" width="42" height="42" loading="lazy" decoding="async" style="background:#2563eb;">
                                <div class="sinadas-profile-dropdown-meta">
                                    <strong>{{ auth()->user()->name }}</strong>
                                    <span>{{ '@' . auth()->user()->username }} · {{ auth()->user()->level }}</span>
                                    @if (auth()->user()->unit?->name)
                                        <span>{{ auth()->user()->unit->name }}</span>
                                    @endif
                                </div>
                            </div>
                            <a href="{{ route('profile.show') }}" class="sinadas-profile-menu-link">Profil Saya</a>
                            <a href="{{ route('profile.notifications.edit') }}" class="sinadas-profile-menu-link">Pengaturan Notifikasi Email</a>
                            <form action="{{ route('logout') }}" method="POST" class="sinadas-profile-logout-form">
                                @csrf
                                <button type="submit" class="sinadas-profile-menu-link">Keluar</button>
                            </form>
                        </div>
                    </details>
                </div>
            </nav>

            <!-- Content Area -->
            <div class="content-area">
                <!-- Flash Messages -->
                @if (session('success'))
                    <div class="alert alert-success" id="flashMessage"
                        style="margin-bottom: 1rem; padding: 1rem; background: #d1fae5; color: #065f46; border-radius: 8px; border-left: 4px solid #10b981;">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-error" id="flashMessage"
                        style="margin-bottom: 1rem; padding: 1rem; background: #fee2e2; color: #991b1b; border-radius: 8px; border-left: 4px solid #ef4444;">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>

            <!-- Footer -->
            <footer class="footer footer--dashboard">
                <div class="footer-content">
                    <div class="footer-section">
                        <div class="footer-logo">
                            <img src="{{ asset('assets/logo-stti.png') }}" alt="STTI Logo" class="footer-logo-img">
                            <div class="footer-logo-text">
                                <h3 class="sinadas-brand-title" style="font-size: 1.35rem !important; margin-bottom: 2px;">SINADAS</h3>
                                <p>Sekolah Tinggi Teknologi Indonesia Cirebon</p>
                            </div>
                        </div>
                        <p class="footer-description">
                            Sistem Informasi Inventaris dan Administrasi Aset terpadu untuk pencatatan, peminjaman, pemeliharaan, dan pelaporan sarana prasarana STTI Cirebon secara transparan dan akuntabel.
                        </p>
                    </div>

                    <div class="footer-section">
                        <h4 class="footer-title">Tautan Cepat</h4>
                        <ul class="footer-links">
                            <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            @can('access-module', 'assets-inv')
                                <li><a href="{{ route('assets-inv.index') }}">Master Data Aset</a></li>
                            @endcan
                            @can('access-module', 'borrowing')
                                <li><a href="{{ route('borrowings.index') }}">Peminjaman</a></li>
                            @endcan
                            @can('access-module', 'maintenance')
                                <li><a href="{{ route('maintenances.index') }}">Pemeliharaan</a></li>
                            @endcan
                            @can('access-module', 'requests')
                                <li><a href="{{ route('requests.index') }}">Pengajuan</a></li>
                            @endcan
                            @can('access-module', 'reports')
                                <li><a href="{{ route('reports.index') }}">Laporan</a></li>
                            @endcan
                            @can('access-module', 'users')
                                <li><a href="{{ route('users.index') }}">Manajemen Pengguna</a></li>
                            @endcan
                            @can('access-module', 'qr-codes')
                                <li><a href="{{ route('qrcodes.index') }}">Manajemen QR Code</a></li>
                            @endcan
                        </ul>
                    </div>

                    <div class="footer-section">
                        <h4 class="footer-title">Kontak</h4>
                        <div class="footer-contact">
                            <div class="contact-item">
                                <span class="contact-icon" style="display:inline-flex;align-items:center;"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg></span>
                                <span>akademik@stti.ac.id</span>
                            </div>
                            <div class="contact-item">
                                <span class="contact-icon" style="display:inline-flex;align-items:center;"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg></span>
                                <span>081392637640</span>
                            </div>
                            <div class="contact-item">
                                <span class="contact-icon" style="display:inline-flex;align-items:center;"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"></path><circle cx="12" cy="10" r="3"></circle></svg></span>
                                <span>Jalan Raya Cirebon Kuningan Desa Kondangsari</span>
                            </div>
                        </div>
                    </div>

                    <div class="footer-section">
                        <h4 class="footer-title">Status Sistem</h4>
                        <div class="system-status">
                            <div class="status-item">
                                <span class="status-dot online"></span>
                                <span>Sistem: Online</span>
                            </div>
                            <div class="status-item">
                                <span class="status-dot"></span>
                                <span>Pengguna: <span id="footerUserStatus">{{ auth()->user()->level }}</span></span>
                            </div>
                            <div class="status-item">
                                <span class="status-icon">🕒</span>
                                <span id="footerServerTime">{{ now()->format('H:i:s') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="footer-bottom">
                    <div class="footer-bottom-content">
                        <div class="copyright">
                            © {{ date('Y') }} STTI - Sekolah Tinggi Teknologi Indonesia Cirebon. All rights
                            reserved.
                        </div>
                        <div class="footer-meta">
                            @php
                                $footerTotals = \Illuminate\Support\Facades\DB::query()
                                    ->selectSub(\App\Models\Asset::selectRaw('count(*)'), 'assets_count')
                                    ->selectSub(\App\Models\User::selectRaw('count(*)'), 'users_count')
                                    ->first();
                            @endphp
                            <span id="footerAssetCount">{{ $footerTotals->assets_count }}</span> Aset •
                            <span id="footerUserCount">{{ $footerTotals->users_count }}</span> Pengguna • v1.0.0
                            <button class="footer-scroll-top" onclick="scrollToTop()">
                                <span class="arrow-up">↑</span> Ke Atas
                            </button>
                        </div>
                    </div>
                </div>
            </footer>
<script>
    (function () {
        window.syncSinadasFooter = () => {
            const ftEl = document.querySelector('footer.footer');
            const mainEl = document.getElementById('mainContent');
            const sbEl = document.getElementById('sidebar');
            if (!ftEl) return;
            if (window.innerWidth >= 1024) {
                const insideMain = !!ftEl.closest('#mainContent');
                if (insideMain) {
                    ftEl.style.setProperty('margin-left', '0px', 'important');
                    ftEl.style.setProperty('width', '100%', 'important');
                } else if (sbEl) {
                    const sbWidth = Math.round(sbEl.getBoundingClientRect().width) || (sbEl.classList.contains('collapsed') ? 72 : 260);
                    ftEl.style.setProperty('margin-left', sbWidth + 'px', 'important');
                    ftEl.style.setProperty('width', 'calc(100% - ' + sbWidth + 'px)', 'important');
                } else {
                    const isCollapsed = sbEl ? sbEl.classList.contains('collapsed') : !document.documentElement.classList.contains('sinadas-sb-open');
                    ftEl.style.setProperty('margin-left', isCollapsed ? '72px' : '260px', 'important');
                    ftEl.style.setProperty('width', isCollapsed ? 'calc(100% - 72px)' : 'calc(100% - 260px)', 'important');
                }
            } else {
                ftEl.style.removeProperty('margin-left');
                ftEl.style.removeProperty('width');
            }
        };
        window.syncSinadasFooter();
        requestAnimationFrame(window.syncSinadasFooter);
        window.addEventListener('load', window.syncSinadasFooter);
        window.addEventListener('resize', window.syncSinadasFooter);
    })();
</script>
        </main>

        <!-- Overlay -->
        <div class="overlay" id="overlay"></div>
    </div>

    <!-- Scroll Hint -->
    <div class="scroll-hint" id="scrollHint">
        ↔️ Geser tabel dengan <span class="kbd">Ctrl</span> / <span class="kbd">Shift</span> + <span class="kbd">Scroll</span> atau trackpad horizontal
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="loading-overlay">
        <div class="loading-content">
            <div class="loading-spinner"></div>
            <p>Memproses...</p>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>

    <script>
        // CSRF Token for AJAX
        window.Laravel = {
            csrfToken: '{{ csrf_token() }}'
        };

        // Initialize sidebar
        document.addEventListener('DOMContentLoaded', function() {
            initializeSidebar();
            initializeFlashMessages();
            initializeTableScrolling();
            initializeScrollHint();
            updateServerTime();
            setInterval(updateServerTime, 1000);
        });

        function initializeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            const menuToggle = document.getElementById('menuToggle');
            const overlay = document.getElementById('overlay');

            if (menuToggle) {
                menuToggle.addEventListener('click', toggleSidebar);
            }

            if (overlay) {
                overlay.addEventListener('click', function() {
                    if (window.innerWidth < 1024) {
                        closeMobileSidebar();
                    }
                });
            }

            window.addEventListener('resize', handleResize);
        }

        function toggleSidebar() {
            if (window.innerWidth < 1024) {
                toggleMobileSidebar();
            } else {
                toggleDesktopSidebar();
            }
        }

        function toggleDesktopSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');

            const isCollapsed = sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('sidebar-collapsed', isCollapsed);
            document.documentElement.classList.toggle('sinadas-sb-open', !isCollapsed);
            if (typeof window.syncSinadasFooter === 'function') {
                window.syncSinadasFooter();
                requestAnimationFrame(window.syncSinadasFooter);
            }
            localStorage.setItem('sinadas_sidebar_expanded', isCollapsed ? '0' : '1');
        }

        function toggleMobileSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');

            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }

        function closeMobileSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');

            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        }

        function handleResize() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');

            if (window.innerWidth >= 1024) {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            }
        }

        function renderDarkModeSvg(isDark) {
            const icon = document.getElementById('darkModeToggleIcon');
            if (!icon) return;
            icon.innerHTML = isDark
                ? '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>'
                : '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>';
        }

        function toggleDarkMode() {
            const isDarkMode = document.body.classList.toggle('dark-mode');
            document.documentElement.classList.toggle('dark-mode', isDarkMode);
            try {
                localStorage.setItem('darkMode', isDarkMode);
            } catch (error) {}
            renderDarkModeSvg(isDarkMode);
        }

        if (document.documentElement.classList.contains('dark-mode')) {
            document.body.classList.add('dark-mode');
            renderDarkModeSvg(true);
        }

        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        function updateServerTime() {
            const now = new Date();

            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const timeString = `${hours}.${minutes}.${seconds}`;

            const days = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

            const dayName = days[now.getDay()];
            const day = String(now.getDate()).padStart(2, '0');
            const monthName = months[now.getMonth()];
            const year = now.getFullYear();

            const dateString = `${dayName}, ${day} ${monthName} ${year}`;

            const element = document.getElementById('footerServerTime');
            if (element) {
                element.textContent = `${timeString} • ${dateString}`;
            }
        }

        function initializeFlashMessages() {
            const flashMessage = document.getElementById('flashMessage');
            if (flashMessage) {
                setTimeout(function() {
                    flashMessage.style.opacity = '0';
                    flashMessage.style.transition = 'opacity 0.3s ease';
                    setTimeout(function() {
                        flashMessage.remove();
                    }, 300);
                }, 3000);
            }
        }

        function initializeScrollHint() {
            if (window.innerWidth <= 768) return;

            const scrollableElements = document.querySelectorAll('.table-wrapper');
            let hasHorizontalScroll = false;

            scrollableElements.forEach(element => {
                if (element && element.scrollWidth > element.clientWidth) {
                    hasHorizontalScroll = true;
                }
            });

            if (hasHorizontalScroll) {
                const hint = document.getElementById('scrollHint');
                if (hint) {
                    let lastShown = null;
                    try {
                        lastShown = sessionStorage.getItem('scrollHintLastShown');
                    } catch (error) {
                        lastShown = null;
                    }
                    if (lastShown && (Date.now() - lastShown < 30000)) return;

                    setTimeout(() => {
                        hint.classList.add('show');
                        try {
                            sessionStorage.setItem('scrollHintLastShown', Date.now());
                        } catch (error) {
                            // The hint remains available for this page when session storage is blocked.
                        }

                        setTimeout(() => {
                            hint.classList.remove('show');
                        }, 5000);
                    }, 500);
                }
            }
        }

        function initializeTableScrolling() {
            document.querySelectorAll('.table-wrapper').forEach((wrapper) => {
                wrapper.addEventListener('wheel', (event) => {
                    if (!event.ctrlKey && !event.shiftKey) return;
                    if (wrapper.scrollWidth <= wrapper.clientWidth) return;

                    const horizontalDelta = Math.abs(event.deltaX) > Math.abs(event.deltaY)
                        ? event.deltaX
                        : event.deltaY;

                    if (horizontalDelta === 0) return;

                    event.preventDefault();
                    wrapper.scrollLeft += horizontalDelta;
                }, { passive: false });
            });
        }

        function showLoading() {
            document.getElementById('loadingOverlay').style.display = 'flex';
        }

        function hideLoading() {
            document.getElementById('loadingOverlay').style.display = 'none';
        }

        function showToast(message, type = 'success') {
            let toastContainer = document.getElementById('toastContainer');
            if (!toastContainer) {
                toastContainer = document.createElement('div');
                toastContainer.id = 'toastContainer';
                toastContainer.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 10000;';
                document.body.appendChild(toastContainer);
            }

            const toast = document.createElement('div');
            const bgColor = type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#f59e0b';
            toast.style.cssText =
                `background: ${bgColor}; color: white; padding: 12px 20px; border-radius: 6px; margin-bottom: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transform: translateX(100%); transition: transform 0.3s ease;`;
            toast.textContent = message;

            toastContainer.appendChild(toast);

            setTimeout(() => {
                toast.style.transform = 'translateX(0)';
            }, 100);
            setTimeout(() => {
                toast.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    toast.remove();
                }, 300);
            }, 3000);
        }
    </script>

    @stack('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const navbar = document.querySelector('.main-content > nav.navbar');
    const syncNavbarHeight = () => {
        const navH = navbar ? navbar.offsetHeight : 64;
        document.documentElement.style.setProperty('--sinadas-navbar-h', navH + 'px');
        const tblHeader = document.querySelector('.data-table-container > .table-header');
        const tblH = tblHeader ? tblHeader.offsetHeight : 0;
        document.documentElement.style.setProperty('--sinadas-tblheader-h', tblH + 'px');
        document.documentElement.style.setProperty('--sinadas-subfilter-top', (navH + tblH) + 'px');
    };
    syncNavbarHeight();
    window.addEventListener('resize', syncNavbarHeight);

    const mainArea = document.querySelector('.main-content') || document.body;
    if (mainArea) {
        const searchInputs = mainArea.querySelectorAll('input[type="text"], input[type="search"], input[placeholder*="Cari"], select');
        for (const inp of searchInputs) {
            if (inp.closest('nav.navbar') || inp.closest('table') || inp.closest('.modal') || inp.closest('footer')) continue;
            const bar = inp.closest('.card-header, .filter-bar, .search-filter, .filters-section, .filter-section, .filters, .controls-bar, .toolbar, .page-controls, form') || inp.parentElement?.parentElement;
            if (bar && bar !== mainArea && !bar.classList.contains('card') && bar.offsetHeight > 0 && bar.offsetHeight < 240) {
                bar.classList.add('sinadas-sticky-filter');
                break;
            }
        }
    }

    const profileMenu = document.querySelector('.user-profile-menu');
    if (profileMenu) {
        document.addEventListener('click', (event) => {
            if (profileMenu.open && !profileMenu.contains(event.target)) profileMenu.open = false;
        });
        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape' || !profileMenu.open) return;
            profileMenu.open = false;
            profileMenu.querySelector('summary')?.focus();
        });
    }
});
</script>
    @include('partials.mobile-ux')
<!-- SINADAS UNIVERSAL TABLE PREVIEW & PRINT START -->
<style>
    .sinadas-tbl-toolbar {
        display: none;
    }
    .sinadas-global-zoom-modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.94);
        z-index: 100030;
        flex-direction: column;
    }
    .sinadas-gz-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding: 0.65rem 0.95rem;
        background: #0f172a;
        color: #f8fafc;
        border-bottom: 1px solid #334155;
        flex-shrink: 0;
    }
    .sinadas-gz-title {
        font-size: 0.8rem;
        font-weight: 700;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 135px;
    }
    .sinadas-gz-actions {
        display: flex;
        align-items: center;
        gap: 0.35rem;
    }
    .sinadas-gz-btn {
        background: #1e293b;
        color: #f8fafc;
        border: 1px solid #475569;
        border-radius: 7px;
        padding: 0.34rem 0.52rem;
        font-size: 0.72rem;
        font-weight: 700;
        white-space: nowrap;
        cursor: pointer;
    }
    .sinadas-gz-btn.is-active {
        background: #2563eb;
        border-color: #3b82f6;
    }
    .sinadas-gz-viewport {
        flex: 1;
        overflow: auto;
        -webkit-overflow-scrolling: touch;
        touch-action: pan-x pan-y pinch-zoom;
        padding: 0.9rem;
    }
    .sinadas-gz-stage {
        position: relative;
        transform-origin: top left;
        background: #ffffff;
        border-radius: 8px;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.45);
    }

    @media screen and (max-width: 768px) {
        .sinadas-tbl-toolbar {
            display: flex !important;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            padding: 0.5rem 0.85rem;
            background: var(--light-bg, #f8fafc);
            border-bottom: 1px dashed var(--border-color, #cbd5e1);
        }
        .sinadas-tbl-hint {
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--text-secondary, #475569);
        }
        .sinadas-tbl-btns {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            flex-shrink: 0;
        }
        .sinadas-tbl-mini-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.3rem 0.6rem;
            font-size: 0.72rem;
            font-weight: 700;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #1e293b;
            white-space: nowrap;
            cursor: pointer;
        }
        .sinadas-tbl-mini-btn.is-primary {
            background: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
        }
        body.dark-mode .sinadas-tbl-toolbar {
            background: #0f172a;
            border-bottom-color: #334155;
        }
        body.dark-mode .sinadas-tbl-mini-btn {
            background: #1e293b;
            border-color: #475569;
            color: #f1f5f9;
        }

        .sinadas-scaled-tbl-scroll {
            width: 100%;
            overflow: auto;
            -webkit-overflow-scrolling: touch;
            touch-action: pan-x pan-y pinch-zoom;
            padding: 0.45rem;
            background: #f1f5f9;
            cursor: zoom-in;
        }
        body.dark-mode .sinadas-scaled-tbl-scroll {
            background: #0f172a;
        }
        .sinadas-scaled-tbl-host {
            position: relative;
            overflow: hidden;
            margin: 0 auto;
            background: var(--card-bg, #ffffff);
            border: 1px solid var(--border-color, #cbd5e1);
            border-radius: 8px;
        }
        .sinadas-scaled-tbl-host > .table-wrapper {
            position: absolute !important;
            top: 0 !important;
            left: 0 !important;
            width: 860px !important;
            max-width: 860px !important;
            margin: 0 !important;
            padding: 0 !important;
            overflow: visible !important;
            transform-origin: top left !important;
        }
        .sinadas-scaled-tbl-host .data-table {
            width: 860px !important;
            min-width: 860px !important;
            max-width: 860px !important;
            margin: 0 !important;
        }
    }

    @media print {
        .sinadas-tbl-toolbar,
        .sinadas-global-zoom-modal,
        .navbar,
        .sidebar,
        .sidebar-overlay,
        .footer,
        .no-print,
        .btn,
        form[method="GET"] {
            display: none !important;
        }
        .main-content,
        .content-area {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
        }
        .sinadas-scaled-tbl-scroll,
        .sinadas-scaled-tbl-host,
        .sinadas-scaled-tbl-host > .table-wrapper {
            position: static !important;
            transform: none !important;
            width: 100% !important;
            max-width: 100% !important;
            height: auto !important;
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
            overflow: visible !important;
            background: transparent !important;
        }
        .sinadas-scaled-tbl-host .data-table {
            width: 100% !important;
            min-width: 0 !important;
            max-width: 100% !important;
            font-size: 9.5pt !important;
        }
        .data-table-container {
            box-shadow: none !important;
            border: 1px solid #cbd5e1 !important;
        }
        .sinadas-print-only-active {
            display: block !important;
        }
        body.sinadas-printing-single .content-area > *:not(.sinadas-print-target) {
            display: none !important;
        }
    }
</style>

<div id="sinadasGlobalZoomModal" class="sinadas-global-zoom-modal no-print" role="dialog" aria-modal="true">
    <div class="sinadas-gz-bar">
        <span id="sinadasGzTitle" class="sinadas-gz-title">Pratinjau Tabel</span>
        <div class="sinadas-gz-actions">
            <button type="button" class="sinadas-gz-btn" data-gz="100" onclick="setSinadasGlobalZoom(100)">100%</button>
            <button type="button" class="sinadas-gz-btn is-active" data-gz="160" onclick="setSinadasGlobalZoom(160)">160%</button>
            <button type="button" class="sinadas-gz-btn" data-gz="220" onclick="setSinadasGlobalZoom(220)">220%</button>
            <button type="button" class="sinadas-gz-btn" style="background: #0284c7; border-color: #0ea5e9;" onclick="printSinadasGlobalZoom()">Cetak</button>
            <button type="button" class="sinadas-gz-btn" style="background: #dc2626; border-color: #ef4444;" onclick="closeSinadasGlobalZoom()">Tutup</button>
        </div>
    </div>
    <div class="sinadas-gz-viewport" id="sinadasGzViewport">
        <div id="sinadasGzStage" class="sinadas-gz-stage"></div>
    </div>
</div>

<script>
(function () {
    let activeZoomSource = null;

    function initUniversalTablePreviews() {
        const containers = document.querySelectorAll('.data-table-container');
        containers.forEach((container) => {
            if (container.closest('#mobileSheetScaleHost') || container.classList.contains('workflow-history-card')) return;
            const wrapper = container.querySelector(':scope > .table-wrapper');
            if (!wrapper || !wrapper.querySelector('table')) return;

            if (!container.dataset.sinadasPreviewReady) {
                container.dataset.sinadasPreviewReady = '1';
                const titleEl = container.querySelector('.table-title');
                const titleText = titleEl ? titleEl.textContent.trim() : 'Tabel Data';

                const toolbar = document.createElement('div');
                toolbar.className = 'sinadas-tbl-toolbar no-print';
                toolbar.innerHTML = `
                    <span class="sinadas-tbl-hint">Pratinjau Tabel (tap / cubit)</span>
                    <div class="sinadas-tbl-btns">
                        <button type="button" class="sinadas-tbl-mini-btn is-primary" data-act="zoom">Perbesar</button>
                        <button type="button" class="sinadas-tbl-mini-btn" data-act="print">Cetak</button>
                    </div>
                `;

                const scrollBox = document.createElement('div');
                scrollBox.className = 'sinadas-scaled-tbl-scroll';

                const host = document.createElement('div');
                host.className = 'sinadas-scaled-tbl-host';

                wrapper.parentNode.insertBefore(toolbar, wrapper);
                wrapper.parentNode.insertBefore(scrollBox, wrapper);
                scrollBox.appendChild(host);
                host.appendChild(wrapper);

                toolbar.querySelector('[data-act="zoom"]').addEventListener('click', (e) => {
                    e.stopPropagation();
                    window.openSinadasGlobalZoom(wrapper, titleText);
                });
                toolbar.querySelector('[data-act="print"]').addEventListener('click', (e) => {
                    e.stopPropagation();
                    window.printSinadasContainer(container);
                });
                scrollBox.addEventListener('click', (e) => {
                    if (window.innerWidth <= 768 && !e.target.closest('a, button, input, select, form')) {
                        window.openSinadasGlobalZoom(wrapper, titleText);
                    }
                });
            }
        });
        scaleAllUniversalPreviews();
    }

    function scaleAllUniversalPreviews() {
        const hosts = document.querySelectorAll('.sinadas-scaled-tbl-host');
        hosts.forEach(host => {
            const wrapper = host.querySelector(':scope > .table-wrapper');
            const scrollBox = host.parentElement;
            if (!wrapper || !scrollBox) return;

            if (window.innerWidth > 768) {
                host.style.width = '';
                host.style.height = '';
                wrapper.style.transform = '';
                return;
            }

            const virtualWidth = 860;
            const availWidth = Math.max(260, scrollBox.clientWidth - 10);
            const scale = availWidth / virtualWidth;
            const virtualHeight = Math.max(180, wrapper.scrollHeight);

            host.style.width = Math.round(virtualWidth * scale) + 'px';
            host.style.height = Math.round(virtualHeight * scale) + 'px';
            wrapper.style.transform = 'scale(' + scale + ')';
        });
    }

    window.openSinadasGlobalZoom = function (wrapperEl, titleText) {
        const modal = document.getElementById('sinadasGlobalZoomModal');
        const stage = document.getElementById('sinadasGzStage');
        const titleNode = document.getElementById('sinadasGzTitle');
        if (!modal || !stage || !wrapperEl) return;

        activeZoomSource = wrapperEl.closest('.data-table-container') || wrapperEl;
        if (titleNode) titleNode.textContent = titleText || 'Pratinjau Tabel';
        stage.innerHTML = '';

        const clone = wrapperEl.cloneNode(true);
        clone.style.position = 'static';
        clone.style.width = '860px';
        clone.style.maxWidth = '860px';
        clone.style.transformOrigin = 'top left';
        stage.appendChild(clone);

        modal.style.display = 'flex';
        window.setSinadasGlobalZoom(150);
    };

    window.setSinadasGlobalZoom = function (percent) {
        const stage = document.getElementById('sinadasGzStage');
        const viewport = document.getElementById('sinadasGzViewport');
        if (!stage || !viewport) return;
        const inner = stage.firstElementChild;
        if (!inner) return;

        document.querySelectorAll('.sinadas-gz-btn[data-gz]').forEach(btn => {
            btn.classList.toggle('is-active', Number(btn.dataset.gz) === percent);
        });

        const virtualWidth = 860;
        const baseScale = Math.max(280, viewport.clientWidth - 24) / virtualWidth;
        const finalScale = baseScale * (percent / 100);
        const virtualHeight = Math.max(220, inner.scrollHeight);

        stage.style.width = Math.round(virtualWidth * finalScale) + 'px';
        stage.style.height = Math.round(virtualHeight * finalScale) + 'px';
        inner.style.transform = 'scale(' + finalScale + ')';
    };

    window.closeSinadasGlobalZoom = function () {
        const modal = document.getElementById('sinadasGlobalZoomModal');
        if (modal) modal.style.display = 'none';
    };

    window.printSinadasContainer = function (containerEl) {
        if (!containerEl) {
            window.print();
            return;
        }
        document.body.classList.add('sinadas-printing-single');
        containerEl.classList.add('sinadas-print-target');
        setTimeout(() => {
            window.print();
            setTimeout(() => {
                document.body.classList.remove('sinadas-printing-single');
                containerEl.classList.remove('sinadas-print-target');
            }, 300);
        }, 80);
    };

    window.printSinadasGlobalZoom = function () {
        window.closeSinadasGlobalZoom();
        window.printSinadasContainer(activeZoomSource);
    };

    window.addEventListener('load', initUniversalTablePreviews);
    window.addEventListener('resize', scaleAllUniversalPreviews);
    document.addEventListener('DOMContentLoaded', () => {
        initUniversalTablePreviews();
        setTimeout(scaleAllUniversalPreviews, 250);
    });
})();
</script>
<!-- SINADAS UNIVERSAL TABLE PREVIEW & PRINT END -->
</body>

</html>

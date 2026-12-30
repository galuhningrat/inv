<!DOCTYPE html>
<html lang="id">

<head>
    <style>
        /* Critical Anti-Flash Rules (dieksekusi sebelum <body> dirender) */
        img[src*="logo-stti.png"] { max-width: 44px !important; max-height: 44px !important; width: auto; height: auto; }
        .navbar-nav img, .user-avatar { width: 36px !important; height: 36px !important; object-fit: cover; border-radius: 50%; }
        .sinadas-mobile-clock-wrap { display: none; }
        @media (max-width: 540px) {
            .sinadas-nav-datetime { display: none !important; }
            .sinadas-mobile-clock-wrap { display: inline-flex !important; align-items: center !important; }
            .sinadas-analog-btn { width: 38px !important; height: 38px !important; }
        }
        @media (max-width: 430px) {
        .top-navbar .page-title,
        #pageTitle {
            font-size: 0.92rem !important;
            line-height: 1.22 !important;
            word-break: normal !important;
            overflow-wrap: break-word !important;
            hyphens: none !important;
        }
    }
    .sinadas-mobile-clock-wrap,
    .sinadas-nav-datetime {
        display: none !important;
    }

        /* Tombol Kembali Lingkaran Universal (Light & Dark Mode) */
        .sinadas-circle-back {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 40px !important;
            height: 40px !important;
            min-width: 40px !important;
            min-height: 40px !important;
            padding: 0 !important;
            border-radius: 9999px !important;
            background: var(--card-background, #ffffff) !important;
            color: var(--text-primary, #1e293b) !important;
            border: 1.5px solid var(--border-color, #e2e8f0) !important;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06) !important;
            text-decoration: none !important;
            flex-shrink: 0 !important;
            cursor: pointer !important;
            transition: transform 0.16s ease, background-color 0.16s ease, border-color 0.16s ease, box-shadow 0.16s ease !important;
        }
        .sinadas-circle-back:hover {
            transform: translateX(-2px) !important;
            border-color: var(--primary-color, #2563eb) !important;
            color: var(--primary-color, #2563eb) !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.14) !important;
        }
        .sinadas-circle-back:active {
            transform: scale(0.95) !important;
        }
        .sinadas-circle-back:focus-visible {
            outline: 3px solid var(--primary-color, #2563eb) !important;
            outline-offset: 2px !important;
        }
        body.dark-mode .sinadas-circle-back {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35) !important;
        }
        body.dark-mode .sinadas-circle-back:hover {
            background: #273549 !important;
            border-color: #60a5fa !important;
            color: #60a5fa !important;
        }
    </style>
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
        .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
    .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
.sinadas-mobile-only-date { display: none !important; }
    .sinadas-mobile-date-bar {
        display: none;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-date-bar {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            font-size: 0.74rem !important;
            font-weight: 600 !important;
            color: var(--text-secondary, #64748b) !important;
            margin: -0.25rem 0 0.65rem !important;
            padding: 0 0.15rem !important;
        }
        body.dark-mode .sinadas-mobile-date-bar {
            color: #94a3b8 !important;
        }
    }
    .sinadas-mobile-clock-wrap {
        display: none;
        position: relative;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-clock-wrap {
            display: inline-flex !important;
            align-items: center !important;
        }
        .sinadas-analog-btn {
            width: 38px !important;
            height: 38px !important;
            border-radius: 11px !important;
            background: var(--card-bg, #ffffff) !important;
            border: 1px solid var(--border-color, #e2e8f0) !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 0 !important;
            cursor: pointer !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
        }
        body.dark-mode .sinadas-analog-btn {
            background: #1e293b !important;
            border-color: #334155 !important;
        }
        .sinadas-analog-popover {
            position: absolute;
            top: calc(100% + 8px);
            right: -36px;
            background: var(--card-bg, #ffffff);
            border: 1px solid var(--border-color, #cbd5e1);
            border-radius: 10px;
            padding: 0.55rem 0.8rem;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.16);
            white-space: nowrap;
            z-index: 9999;
            display: none;
            text-align: right;
        }
        .sinadas-analog-popover.is-open {
            display: block;
        }
        body.dark-mode .sinadas-analog-popover {
            background: #1e293b;
            border-color: #334155;
        }
        .sap-time {
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--text-primary, #0f172a);
            font-variant-numeric: tabular-nums;
        }
        .sap-date {
            font-size: 0.72rem;
            color: var(--text-secondary, #64748b);
            margin-top: 0.1rem;
        }
        body.dark-mode .sap-time { color: #f8fafc; }
        body.dark-mode .sap-date { color: #94a3b8; }
    }
    @media (max-width: 430px) {
        .top-navbar .page-title,
        #pageTitle {
            font-size: 0.92rem !important;
            line-height: 1.22 !important;
            word-break: normal !important;
            overflow-wrap: break-word !important;
            hyphens: none !important;
        }
    }
    .sinadas-mobile-clock-wrap,
    .sinadas-nav-datetime {
        display: none !important;
    }

        /* Tombol Kembali Lingkaran Universal (Light & Dark Mode) */
        .sinadas-circle-back {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 40px !important;
            height: 40px !important;
            min-width: 40px !important;
            min-height: 40px !important;
            padding: 0 !important;
            border-radius: 9999px !important;
            background: var(--card-background, #ffffff) !important;
            color: var(--text-primary, #1e293b) !important;
            border: 1.5px solid var(--border-color, #e2e8f0) !important;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06) !important;
            text-decoration: none !important;
            flex-shrink: 0 !important;
            cursor: pointer !important;
            transition: transform 0.16s ease, background-color 0.16s ease, border-color 0.16s ease, box-shadow 0.16s ease !important;
        }
        .sinadas-circle-back:hover {
            transform: translateX(-2px) !important;
            border-color: var(--primary-color, #2563eb) !important;
            color: var(--primary-color, #2563eb) !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.14) !important;
        }
        .sinadas-circle-back:active {
            transform: scale(0.95) !important;
        }
        .sinadas-circle-back:focus-visible {
            outline: 3px solid var(--primary-color, #2563eb) !important;
            outline-offset: 2px !important;
        }
        body.dark-mode .sinadas-circle-back {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35) !important;
        }
        body.dark-mode .sinadas-circle-back:hover {
            background: #273549 !important;
            border-color: #60a5fa !important;
            color: #60a5fa !important;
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
        .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
    .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
.sinadas-mobile-only-date { display: none !important; }
    .sinadas-mobile-date-bar {
        display: none;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-date-bar {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            font-size: 0.74rem !important;
            font-weight: 600 !important;
            color: var(--text-secondary, #64748b) !important;
            margin: -0.25rem 0 0.65rem !important;
            padding: 0 0.15rem !important;
        }
        body.dark-mode .sinadas-mobile-date-bar {
            color: #94a3b8 !important;
        }
    }
    .sinadas-mobile-clock-wrap {
        display: none;
        position: relative;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-clock-wrap {
            display: inline-flex !important;
            align-items: center !important;
        }
        .sinadas-analog-btn {
            width: 38px !important;
            height: 38px !important;
            border-radius: 11px !important;
            background: var(--card-bg, #ffffff) !important;
            border: 1px solid var(--border-color, #e2e8f0) !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 0 !important;
            cursor: pointer !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
        }
        body.dark-mode .sinadas-analog-btn {
            background: #1e293b !important;
            border-color: #334155 !important;
        }
        .sinadas-analog-popover {
            position: absolute;
            top: calc(100% + 8px);
            right: -36px;
            background: var(--card-bg, #ffffff);
            border: 1px solid var(--border-color, #cbd5e1);
            border-radius: 10px;
            padding: 0.55rem 0.8rem;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.16);
            white-space: nowrap;
            z-index: 9999;
            display: none;
            text-align: right;
        }
        .sinadas-analog-popover.is-open {
            display: block;
        }
        body.dark-mode .sinadas-analog-popover {
            background: #1e293b;
            border-color: #334155;
        }
        .sap-time {
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--text-primary, #0f172a);
            font-variant-numeric: tabular-nums;
        }
        .sap-date {
            font-size: 0.72rem;
            color: var(--text-secondary, #64748b);
            margin-top: 0.1rem;
        }
        body.dark-mode .sap-time { color: #f8fafc; }
        body.dark-mode .sap-date { color: #94a3b8; }
    }
    @media (max-width: 430px) {
        .top-navbar .page-title,
        #pageTitle {
            font-size: 0.92rem !important;
            line-height: 1.22 !important;
            word-break: normal !important;
            overflow-wrap: break-word !important;
            hyphens: none !important;
        }
    }
    .sinadas-mobile-clock-wrap,
    .sinadas-nav-datetime {
        display: none !important;
    }

        /* Tombol Kembali Lingkaran Universal (Light & Dark Mode) */
        .sinadas-circle-back {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 40px !important;
            height: 40px !important;
            min-width: 40px !important;
            min-height: 40px !important;
            padding: 0 !important;
            border-radius: 9999px !important;
            background: var(--card-background, #ffffff) !important;
            color: var(--text-primary, #1e293b) !important;
            border: 1.5px solid var(--border-color, #e2e8f0) !important;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06) !important;
            text-decoration: none !important;
            flex-shrink: 0 !important;
            cursor: pointer !important;
            transition: transform 0.16s ease, background-color 0.16s ease, border-color 0.16s ease, box-shadow 0.16s ease !important;
        }
        .sinadas-circle-back:hover {
            transform: translateX(-2px) !important;
            border-color: var(--primary-color, #2563eb) !important;
            color: var(--primary-color, #2563eb) !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.14) !important;
        }
        .sinadas-circle-back:active {
            transform: scale(0.95) !important;
        }
        .sinadas-circle-back:focus-visible {
            outline: 3px solid var(--primary-color, #2563eb) !important;
            outline-offset: 2px !important;
        }
        body.dark-mode .sinadas-circle-back {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35) !important;
        }
        body.dark-mode .sinadas-circle-back:hover {
            background: #273549 !important;
            border-color: #60a5fa !important;
            color: #60a5fa !important;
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
        .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
    .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
.sinadas-mobile-only-date { display: none !important; }
    .sinadas-mobile-date-bar {
        display: none;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-date-bar {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            font-size: 0.74rem !important;
            font-weight: 600 !important;
            color: var(--text-secondary, #64748b) !important;
            margin: -0.25rem 0 0.65rem !important;
            padding: 0 0.15rem !important;
        }
        body.dark-mode .sinadas-mobile-date-bar {
            color: #94a3b8 !important;
        }
    }
    .sinadas-mobile-clock-wrap {
        display: none;
        position: relative;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-clock-wrap {
            display: inline-flex !important;
            align-items: center !important;
        }
        .sinadas-analog-btn {
            width: 38px !important;
            height: 38px !important;
            border-radius: 11px !important;
            background: var(--card-bg, #ffffff) !important;
            border: 1px solid var(--border-color, #e2e8f0) !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 0 !important;
            cursor: pointer !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
        }
        body.dark-mode .sinadas-analog-btn {
            background: #1e293b !important;
            border-color: #334155 !important;
        }
        .sinadas-analog-popover {
            position: absolute;
            top: calc(100% + 8px);
            right: -36px;
            background: var(--card-bg, #ffffff);
            border: 1px solid var(--border-color, #cbd5e1);
            border-radius: 10px;
            padding: 0.55rem 0.8rem;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.16);
            white-space: nowrap;
            z-index: 9999;
            display: none;
            text-align: right;
        }
        .sinadas-analog-popover.is-open {
            display: block;
        }
        body.dark-mode .sinadas-analog-popover {
            background: #1e293b;
            border-color: #334155;
        }
        .sap-time {
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--text-primary, #0f172a);
            font-variant-numeric: tabular-nums;
        }
        .sap-date {
            font-size: 0.72rem;
            color: var(--text-secondary, #64748b);
            margin-top: 0.1rem;
        }
        body.dark-mode .sap-time { color: #f8fafc; }
        body.dark-mode .sap-date { color: #94a3b8; }
    }
    @media (max-width: 430px) {
        .top-navbar .page-title,
        #pageTitle {
            font-size: 0.92rem !important;
            line-height: 1.22 !important;
            word-break: normal !important;
            overflow-wrap: break-word !important;
            hyphens: none !important;
        }
    }
    .sinadas-mobile-clock-wrap,
    .sinadas-nav-datetime {
        display: none !important;
    }

        /* Tombol Kembali Lingkaran Universal (Light & Dark Mode) */
        .sinadas-circle-back {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 40px !important;
            height: 40px !important;
            min-width: 40px !important;
            min-height: 40px !important;
            padding: 0 !important;
            border-radius: 9999px !important;
            background: var(--card-background, #ffffff) !important;
            color: var(--text-primary, #1e293b) !important;
            border: 1.5px solid var(--border-color, #e2e8f0) !important;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06) !important;
            text-decoration: none !important;
            flex-shrink: 0 !important;
            cursor: pointer !important;
            transition: transform 0.16s ease, background-color 0.16s ease, border-color 0.16s ease, box-shadow 0.16s ease !important;
        }
        .sinadas-circle-back:hover {
            transform: translateX(-2px) !important;
            border-color: var(--primary-color, #2563eb) !important;
            color: var(--primary-color, #2563eb) !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.14) !important;
        }
        .sinadas-circle-back:active {
            transform: scale(0.95) !important;
        }
        .sinadas-circle-back:focus-visible {
            outline: 3px solid var(--primary-color, #2563eb) !important;
            outline-offset: 2px !important;
        }
        body.dark-mode .sinadas-circle-back {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35) !important;
        }
        body.dark-mode .sinadas-circle-back:hover {
            background: #273549 !important;
            border-color: #60a5fa !important;
            color: #60a5fa !important;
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
        .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
    .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
.sinadas-mobile-only-date { display: none !important; }
    .sinadas-mobile-date-bar {
        display: none;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-date-bar {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            font-size: 0.74rem !important;
            font-weight: 600 !important;
            color: var(--text-secondary, #64748b) !important;
            margin: -0.25rem 0 0.65rem !important;
            padding: 0 0.15rem !important;
        }
        body.dark-mode .sinadas-mobile-date-bar {
            color: #94a3b8 !important;
        }
    }
    .sinadas-mobile-clock-wrap {
        display: none;
        position: relative;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-clock-wrap {
            display: inline-flex !important;
            align-items: center !important;
        }
        .sinadas-analog-btn {
            width: 38px !important;
            height: 38px !important;
            border-radius: 11px !important;
            background: var(--card-bg, #ffffff) !important;
            border: 1px solid var(--border-color, #e2e8f0) !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 0 !important;
            cursor: pointer !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
        }
        body.dark-mode .sinadas-analog-btn {
            background: #1e293b !important;
            border-color: #334155 !important;
        }
        .sinadas-analog-popover {
            position: absolute;
            top: calc(100% + 8px);
            right: -36px;
            background: var(--card-bg, #ffffff);
            border: 1px solid var(--border-color, #cbd5e1);
            border-radius: 10px;
            padding: 0.55rem 0.8rem;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.16);
            white-space: nowrap;
            z-index: 9999;
            display: none;
            text-align: right;
        }
        .sinadas-analog-popover.is-open {
            display: block;
        }
        body.dark-mode .sinadas-analog-popover {
            background: #1e293b;
            border-color: #334155;
        }
        .sap-time {
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--text-primary, #0f172a);
            font-variant-numeric: tabular-nums;
        }
        .sap-date {
            font-size: 0.72rem;
            color: var(--text-secondary, #64748b);
            margin-top: 0.1rem;
        }
        body.dark-mode .sap-time { color: #f8fafc; }
        body.dark-mode .sap-date { color: #94a3b8; }
    }
    @media (max-width: 430px) {
        .top-navbar .page-title,
        #pageTitle {
            font-size: 0.92rem !important;
            line-height: 1.22 !important;
            word-break: normal !important;
            overflow-wrap: break-word !important;
            hyphens: none !important;
        }
    }
    .sinadas-mobile-clock-wrap,
    .sinadas-nav-datetime {
        display: none !important;
    }

        /* Tombol Kembali Lingkaran Universal (Light & Dark Mode) */
        .sinadas-circle-back {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 40px !important;
            height: 40px !important;
            min-width: 40px !important;
            min-height: 40px !important;
            padding: 0 !important;
            border-radius: 9999px !important;
            background: var(--card-background, #ffffff) !important;
            color: var(--text-primary, #1e293b) !important;
            border: 1.5px solid var(--border-color, #e2e8f0) !important;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06) !important;
            text-decoration: none !important;
            flex-shrink: 0 !important;
            cursor: pointer !important;
            transition: transform 0.16s ease, background-color 0.16s ease, border-color 0.16s ease, box-shadow 0.16s ease !important;
        }
        .sinadas-circle-back:hover {
            transform: translateX(-2px) !important;
            border-color: var(--primary-color, #2563eb) !important;
            color: var(--primary-color, #2563eb) !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.14) !important;
        }
        .sinadas-circle-back:active {
            transform: scale(0.95) !important;
        }
        .sinadas-circle-back:focus-visible {
            outline: 3px solid var(--primary-color, #2563eb) !important;
            outline-offset: 2px !important;
        }
        body.dark-mode .sinadas-circle-back {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35) !important;
        }
        body.dark-mode .sinadas-circle-back:hover {
            background: #273549 !important;
            border-color: #60a5fa !important;
            color: #60a5fa !important;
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
        .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
    .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
.sinadas-mobile-only-date { display: none !important; }
    .sinadas-mobile-date-bar {
        display: none;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-date-bar {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            font-size: 0.74rem !important;
            font-weight: 600 !important;
            color: var(--text-secondary, #64748b) !important;
            margin: -0.25rem 0 0.65rem !important;
            padding: 0 0.15rem !important;
        }
        body.dark-mode .sinadas-mobile-date-bar {
            color: #94a3b8 !important;
        }
    }
    .sinadas-mobile-clock-wrap {
        display: none;
        position: relative;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-clock-wrap {
            display: inline-flex !important;
            align-items: center !important;
        }
        .sinadas-analog-btn {
            width: 38px !important;
            height: 38px !important;
            border-radius: 11px !important;
            background: var(--card-bg, #ffffff) !important;
            border: 1px solid var(--border-color, #e2e8f0) !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 0 !important;
            cursor: pointer !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
        }
        body.dark-mode .sinadas-analog-btn {
            background: #1e293b !important;
            border-color: #334155 !important;
        }
        .sinadas-analog-popover {
            position: absolute;
            top: calc(100% + 8px);
            right: -36px;
            background: var(--card-bg, #ffffff);
            border: 1px solid var(--border-color, #cbd5e1);
            border-radius: 10px;
            padding: 0.55rem 0.8rem;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.16);
            white-space: nowrap;
            z-index: 9999;
            display: none;
            text-align: right;
        }
        .sinadas-analog-popover.is-open {
            display: block;
        }
        body.dark-mode .sinadas-analog-popover {
            background: #1e293b;
            border-color: #334155;
        }
        .sap-time {
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--text-primary, #0f172a);
            font-variant-numeric: tabular-nums;
        }
        .sap-date {
            font-size: 0.72rem;
            color: var(--text-secondary, #64748b);
            margin-top: 0.1rem;
        }
        body.dark-mode .sap-time { color: #f8fafc; }
        body.dark-mode .sap-date { color: #94a3b8; }
    }
    @media (max-width: 430px) {
        .top-navbar .page-title,
        #pageTitle {
            font-size: 0.92rem !important;
            line-height: 1.22 !important;
            word-break: normal !important;
            overflow-wrap: break-word !important;
            hyphens: none !important;
        }
    }
    .sinadas-mobile-clock-wrap,
    .sinadas-nav-datetime {
        display: none !important;
    }

        /* Tombol Kembali Lingkaran Universal (Light & Dark Mode) */
        .sinadas-circle-back {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 40px !important;
            height: 40px !important;
            min-width: 40px !important;
            min-height: 40px !important;
            padding: 0 !important;
            border-radius: 9999px !important;
            background: var(--card-background, #ffffff) !important;
            color: var(--text-primary, #1e293b) !important;
            border: 1.5px solid var(--border-color, #e2e8f0) !important;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06) !important;
            text-decoration: none !important;
            flex-shrink: 0 !important;
            cursor: pointer !important;
            transition: transform 0.16s ease, background-color 0.16s ease, border-color 0.16s ease, box-shadow 0.16s ease !important;
        }
        .sinadas-circle-back:hover {
            transform: translateX(-2px) !important;
            border-color: var(--primary-color, #2563eb) !important;
            color: var(--primary-color, #2563eb) !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.14) !important;
        }
        .sinadas-circle-back:active {
            transform: scale(0.95) !important;
        }
        .sinadas-circle-back:focus-visible {
            outline: 3px solid var(--primary-color, #2563eb) !important;
            outline-offset: 2px !important;
        }
        body.dark-mode .sinadas-circle-back {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35) !important;
        }
        body.dark-mode .sinadas-circle-back:hover {
            background: #273549 !important;
            border-color: #60a5fa !important;
            color: #60a5fa !important;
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
        .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
    .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
.sinadas-mobile-only-date { display: none !important; }
    .sinadas-mobile-date-bar {
        display: none;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-date-bar {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            font-size: 0.74rem !important;
            font-weight: 600 !important;
            color: var(--text-secondary, #64748b) !important;
            margin: -0.25rem 0 0.65rem !important;
            padding: 0 0.15rem !important;
        }
        body.dark-mode .sinadas-mobile-date-bar {
            color: #94a3b8 !important;
        }
    }
    .sinadas-mobile-clock-wrap {
        display: none;
        position: relative;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-clock-wrap {
            display: inline-flex !important;
            align-items: center !important;
        }
        .sinadas-analog-btn {
            width: 38px !important;
            height: 38px !important;
            border-radius: 11px !important;
            background: var(--card-bg, #ffffff) !important;
            border: 1px solid var(--border-color, #e2e8f0) !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 0 !important;
            cursor: pointer !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
        }
        body.dark-mode .sinadas-analog-btn {
            background: #1e293b !important;
            border-color: #334155 !important;
        }
        .sinadas-analog-popover {
            position: absolute;
            top: calc(100% + 8px);
            right: -36px;
            background: var(--card-bg, #ffffff);
            border: 1px solid var(--border-color, #cbd5e1);
            border-radius: 10px;
            padding: 0.55rem 0.8rem;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.16);
            white-space: nowrap;
            z-index: 9999;
            display: none;
            text-align: right;
        }
        .sinadas-analog-popover.is-open {
            display: block;
        }
        body.dark-mode .sinadas-analog-popover {
            background: #1e293b;
            border-color: #334155;
        }
        .sap-time {
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--text-primary, #0f172a);
            font-variant-numeric: tabular-nums;
        }
        .sap-date {
            font-size: 0.72rem;
            color: var(--text-secondary, #64748b);
            margin-top: 0.1rem;
        }
        body.dark-mode .sap-time { color: #f8fafc; }
        body.dark-mode .sap-date { color: #94a3b8; }
    }
    @media (max-width: 430px) {
        .top-navbar .page-title,
        #pageTitle {
            font-size: 0.92rem !important;
            line-height: 1.22 !important;
            word-break: normal !important;
            overflow-wrap: break-word !important;
            hyphens: none !important;
        }
    }
    .sinadas-mobile-clock-wrap,
    .sinadas-nav-datetime {
        display: none !important;
    }

        /* Tombol Kembali Lingkaran Universal (Light & Dark Mode) */
        .sinadas-circle-back {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 40px !important;
            height: 40px !important;
            min-width: 40px !important;
            min-height: 40px !important;
            padding: 0 !important;
            border-radius: 9999px !important;
            background: var(--card-background, #ffffff) !important;
            color: var(--text-primary, #1e293b) !important;
            border: 1.5px solid var(--border-color, #e2e8f0) !important;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06) !important;
            text-decoration: none !important;
            flex-shrink: 0 !important;
            cursor: pointer !important;
            transition: transform 0.16s ease, background-color 0.16s ease, border-color 0.16s ease, box-shadow 0.16s ease !important;
        }
        .sinadas-circle-back:hover {
            transform: translateX(-2px) !important;
            border-color: var(--primary-color, #2563eb) !important;
            color: var(--primary-color, #2563eb) !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.14) !important;
        }
        .sinadas-circle-back:active {
            transform: scale(0.95) !important;
        }
        .sinadas-circle-back:focus-visible {
            outline: 3px solid var(--primary-color, #2563eb) !important;
            outline-offset: 2px !important;
        }
        body.dark-mode .sinadas-circle-back {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35) !important;
        }
        body.dark-mode .sinadas-circle-back:hover {
            background: #273549 !important;
            border-color: #60a5fa !important;
            color: #60a5fa !important;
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
        .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
    .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
.sinadas-mobile-only-date { display: none !important; }
    .sinadas-mobile-date-bar {
        display: none;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-date-bar {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            font-size: 0.74rem !important;
            font-weight: 600 !important;
            color: var(--text-secondary, #64748b) !important;
            margin: -0.25rem 0 0.65rem !important;
            padding: 0 0.15rem !important;
        }
        body.dark-mode .sinadas-mobile-date-bar {
            color: #94a3b8 !important;
        }
    }
    .sinadas-mobile-clock-wrap {
        display: none;
        position: relative;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-clock-wrap {
            display: inline-flex !important;
            align-items: center !important;
        }
        .sinadas-analog-btn {
            width: 38px !important;
            height: 38px !important;
            border-radius: 11px !important;
            background: var(--card-bg, #ffffff) !important;
            border: 1px solid var(--border-color, #e2e8f0) !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 0 !important;
            cursor: pointer !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
        }
        body.dark-mode .sinadas-analog-btn {
            background: #1e293b !important;
            border-color: #334155 !important;
        }
        .sinadas-analog-popover {
            position: absolute;
            top: calc(100% + 8px);
            right: -36px;
            background: var(--card-bg, #ffffff);
            border: 1px solid var(--border-color, #cbd5e1);
            border-radius: 10px;
            padding: 0.55rem 0.8rem;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.16);
            white-space: nowrap;
            z-index: 9999;
            display: none;
            text-align: right;
        }
        .sinadas-analog-popover.is-open {
            display: block;
        }
        body.dark-mode .sinadas-analog-popover {
            background: #1e293b;
            border-color: #334155;
        }
        .sap-time {
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--text-primary, #0f172a);
            font-variant-numeric: tabular-nums;
        }
        .sap-date {
            font-size: 0.72rem;
            color: var(--text-secondary, #64748b);
            margin-top: 0.1rem;
        }
        body.dark-mode .sap-time { color: #f8fafc; }
        body.dark-mode .sap-date { color: #94a3b8; }
    }
    @media (max-width: 430px) {
        .top-navbar .page-title,
        #pageTitle {
            font-size: 0.92rem !important;
            line-height: 1.22 !important;
            word-break: normal !important;
            overflow-wrap: break-word !important;
            hyphens: none !important;
        }
    }
    .sinadas-mobile-clock-wrap,
    .sinadas-nav-datetime {
        display: none !important;
    }

        /* Tombol Kembali Lingkaran Universal (Light & Dark Mode) */
        .sinadas-circle-back {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 40px !important;
            height: 40px !important;
            min-width: 40px !important;
            min-height: 40px !important;
            padding: 0 !important;
            border-radius: 9999px !important;
            background: var(--card-background, #ffffff) !important;
            color: var(--text-primary, #1e293b) !important;
            border: 1.5px solid var(--border-color, #e2e8f0) !important;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06) !important;
            text-decoration: none !important;
            flex-shrink: 0 !important;
            cursor: pointer !important;
            transition: transform 0.16s ease, background-color 0.16s ease, border-color 0.16s ease, box-shadow 0.16s ease !important;
        }
        .sinadas-circle-back:hover {
            transform: translateX(-2px) !important;
            border-color: var(--primary-color, #2563eb) !important;
            color: var(--primary-color, #2563eb) !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.14) !important;
        }
        .sinadas-circle-back:active {
            transform: scale(0.95) !important;
        }
        .sinadas-circle-back:focus-visible {
            outline: 3px solid var(--primary-color, #2563eb) !important;
            outline-offset: 2px !important;
        }
        body.dark-mode .sinadas-circle-back {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35) !important;
        }
        body.dark-mode .sinadas-circle-back:hover {
            background: #273549 !important;
            border-color: #60a5fa !important;
            color: #60a5fa !important;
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
        .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
    .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
.sinadas-mobile-only-date { display: none !important; }
    .sinadas-mobile-date-bar {
        display: none;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-date-bar {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            font-size: 0.74rem !important;
            font-weight: 600 !important;
            color: var(--text-secondary, #64748b) !important;
            margin: -0.25rem 0 0.65rem !important;
            padding: 0 0.15rem !important;
        }
        body.dark-mode .sinadas-mobile-date-bar {
            color: #94a3b8 !important;
        }
    }
    .sinadas-mobile-clock-wrap {
        display: none;
        position: relative;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-clock-wrap {
            display: inline-flex !important;
            align-items: center !important;
        }
        .sinadas-analog-btn {
            width: 38px !important;
            height: 38px !important;
            border-radius: 11px !important;
            background: var(--card-bg, #ffffff) !important;
            border: 1px solid var(--border-color, #e2e8f0) !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 0 !important;
            cursor: pointer !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
        }
        body.dark-mode .sinadas-analog-btn {
            background: #1e293b !important;
            border-color: #334155 !important;
        }
        .sinadas-analog-popover {
            position: absolute;
            top: calc(100% + 8px);
            right: -36px;
            background: var(--card-bg, #ffffff);
            border: 1px solid var(--border-color, #cbd5e1);
            border-radius: 10px;
            padding: 0.55rem 0.8rem;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.16);
            white-space: nowrap;
            z-index: 9999;
            display: none;
            text-align: right;
        }
        .sinadas-analog-popover.is-open {
            display: block;
        }
        body.dark-mode .sinadas-analog-popover {
            background: #1e293b;
            border-color: #334155;
        }
        .sap-time {
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--text-primary, #0f172a);
            font-variant-numeric: tabular-nums;
        }
        .sap-date {
            font-size: 0.72rem;
            color: var(--text-secondary, #64748b);
            margin-top: 0.1rem;
        }
        body.dark-mode .sap-time { color: #f8fafc; }
        body.dark-mode .sap-date { color: #94a3b8; }
    }
    @media (max-width: 430px) {
        .top-navbar .page-title,
        #pageTitle {
            font-size: 0.92rem !important;
            line-height: 1.22 !important;
            word-break: normal !important;
            overflow-wrap: break-word !important;
            hyphens: none !important;
        }
    }
    .sinadas-mobile-clock-wrap,
    .sinadas-nav-datetime {
        display: none !important;
    }

        /* Tombol Kembali Lingkaran Universal (Light & Dark Mode) */
        .sinadas-circle-back {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 40px !important;
            height: 40px !important;
            min-width: 40px !important;
            min-height: 40px !important;
            padding: 0 !important;
            border-radius: 9999px !important;
            background: var(--card-background, #ffffff) !important;
            color: var(--text-primary, #1e293b) !important;
            border: 1.5px solid var(--border-color, #e2e8f0) !important;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06) !important;
            text-decoration: none !important;
            flex-shrink: 0 !important;
            cursor: pointer !important;
            transition: transform 0.16s ease, background-color 0.16s ease, border-color 0.16s ease, box-shadow 0.16s ease !important;
        }
        .sinadas-circle-back:hover {
            transform: translateX(-2px) !important;
            border-color: var(--primary-color, #2563eb) !important;
            color: var(--primary-color, #2563eb) !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.14) !important;
        }
        .sinadas-circle-back:active {
            transform: scale(0.95) !important;
        }
        .sinadas-circle-back:focus-visible {
            outline: 3px solid var(--primary-color, #2563eb) !important;
            outline-offset: 2px !important;
        }
        body.dark-mode .sinadas-circle-back {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35) !important;
        }
        body.dark-mode .sinadas-circle-back:hover {
            background: #273549 !important;
            border-color: #60a5fa !important;
            color: #60a5fa !important;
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
        .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
    .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
.sinadas-mobile-only-date { display: none !important; }
    .sinadas-mobile-date-bar {
        display: none;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-date-bar {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            font-size: 0.74rem !important;
            font-weight: 600 !important;
            color: var(--text-secondary, #64748b) !important;
            margin: -0.25rem 0 0.65rem !important;
            padding: 0 0.15rem !important;
        }
        body.dark-mode .sinadas-mobile-date-bar {
            color: #94a3b8 !important;
        }
    }
    .sinadas-mobile-clock-wrap {
        display: none;
        position: relative;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-clock-wrap {
            display: inline-flex !important;
            align-items: center !important;
        }
        .sinadas-analog-btn {
            width: 38px !important;
            height: 38px !important;
            border-radius: 11px !important;
            background: var(--card-bg, #ffffff) !important;
            border: 1px solid var(--border-color, #e2e8f0) !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 0 !important;
            cursor: pointer !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
        }
        body.dark-mode .sinadas-analog-btn {
            background: #1e293b !important;
            border-color: #334155 !important;
        }
        .sinadas-analog-popover {
            position: absolute;
            top: calc(100% + 8px);
            right: -36px;
            background: var(--card-bg, #ffffff);
            border: 1px solid var(--border-color, #cbd5e1);
            border-radius: 10px;
            padding: 0.55rem 0.8rem;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.16);
            white-space: nowrap;
            z-index: 9999;
            display: none;
            text-align: right;
        }
        .sinadas-analog-popover.is-open {
            display: block;
        }
        body.dark-mode .sinadas-analog-popover {
            background: #1e293b;
            border-color: #334155;
        }
        .sap-time {
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--text-primary, #0f172a);
            font-variant-numeric: tabular-nums;
        }
        .sap-date {
            font-size: 0.72rem;
            color: var(--text-secondary, #64748b);
            margin-top: 0.1rem;
        }
        body.dark-mode .sap-time { color: #f8fafc; }
        body.dark-mode .sap-date { color: #94a3b8; }
    }
    @media (max-width: 430px) {
        .top-navbar .page-title,
        #pageTitle {
            font-size: 0.92rem !important;
            line-height: 1.22 !important;
            word-break: normal !important;
            overflow-wrap: break-word !important;
            hyphens: none !important;
        }
    }
    .sinadas-mobile-clock-wrap,
    .sinadas-nav-datetime {
        display: none !important;
    }

        /* Tombol Kembali Lingkaran Universal (Light & Dark Mode) */
        .sinadas-circle-back {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 40px !important;
            height: 40px !important;
            min-width: 40px !important;
            min-height: 40px !important;
            padding: 0 !important;
            border-radius: 9999px !important;
            background: var(--card-background, #ffffff) !important;
            color: var(--text-primary, #1e293b) !important;
            border: 1.5px solid var(--border-color, #e2e8f0) !important;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06) !important;
            text-decoration: none !important;
            flex-shrink: 0 !important;
            cursor: pointer !important;
            transition: transform 0.16s ease, background-color 0.16s ease, border-color 0.16s ease, box-shadow 0.16s ease !important;
        }
        .sinadas-circle-back:hover {
            transform: translateX(-2px) !important;
            border-color: var(--primary-color, #2563eb) !important;
            color: var(--primary-color, #2563eb) !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.14) !important;
        }
        .sinadas-circle-back:active {
            transform: scale(0.95) !important;
        }
        .sinadas-circle-back:focus-visible {
            outline: 3px solid var(--primary-color, #2563eb) !important;
            outline-offset: 2px !important;
        }
        body.dark-mode .sinadas-circle-back {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35) !important;
        }
        body.dark-mode .sinadas-circle-back:hover {
            background: #273549 !important;
            border-color: #60a5fa !important;
            color: #60a5fa !important;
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
        .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
    .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
.sinadas-mobile-only-date { display: none !important; }
    .sinadas-mobile-date-bar {
        display: none;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-date-bar {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            font-size: 0.74rem !important;
            font-weight: 600 !important;
            color: var(--text-secondary, #64748b) !important;
            margin: -0.25rem 0 0.65rem !important;
            padding: 0 0.15rem !important;
        }
        body.dark-mode .sinadas-mobile-date-bar {
            color: #94a3b8 !important;
        }
    }
    .sinadas-mobile-clock-wrap {
        display: none;
        position: relative;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-clock-wrap {
            display: inline-flex !important;
            align-items: center !important;
        }
        .sinadas-analog-btn {
            width: 38px !important;
            height: 38px !important;
            border-radius: 11px !important;
            background: var(--card-bg, #ffffff) !important;
            border: 1px solid var(--border-color, #e2e8f0) !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 0 !important;
            cursor: pointer !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
        }
        body.dark-mode .sinadas-analog-btn {
            background: #1e293b !important;
            border-color: #334155 !important;
        }
        .sinadas-analog-popover {
            position: absolute;
            top: calc(100% + 8px);
            right: -36px;
            background: var(--card-bg, #ffffff);
            border: 1px solid var(--border-color, #cbd5e1);
            border-radius: 10px;
            padding: 0.55rem 0.8rem;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.16);
            white-space: nowrap;
            z-index: 9999;
            display: none;
            text-align: right;
        }
        .sinadas-analog-popover.is-open {
            display: block;
        }
        body.dark-mode .sinadas-analog-popover {
            background: #1e293b;
            border-color: #334155;
        }
        .sap-time {
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--text-primary, #0f172a);
            font-variant-numeric: tabular-nums;
        }
        .sap-date {
            font-size: 0.72rem;
            color: var(--text-secondary, #64748b);
            margin-top: 0.1rem;
        }
        body.dark-mode .sap-time { color: #f8fafc; }
        body.dark-mode .sap-date { color: #94a3b8; }
    }
    @media (max-width: 430px) {
        .top-navbar .page-title,
        #pageTitle {
            font-size: 0.92rem !important;
            line-height: 1.22 !important;
            word-break: normal !important;
            overflow-wrap: break-word !important;
            hyphens: none !important;
        }
    }
    .sinadas-mobile-clock-wrap,
    .sinadas-nav-datetime {
        display: none !important;
    }

        /* Tombol Kembali Lingkaran Universal (Light & Dark Mode) */
        .sinadas-circle-back {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 40px !important;
            height: 40px !important;
            min-width: 40px !important;
            min-height: 40px !important;
            padding: 0 !important;
            border-radius: 9999px !important;
            background: var(--card-background, #ffffff) !important;
            color: var(--text-primary, #1e293b) !important;
            border: 1.5px solid var(--border-color, #e2e8f0) !important;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06) !important;
            text-decoration: none !important;
            flex-shrink: 0 !important;
            cursor: pointer !important;
            transition: transform 0.16s ease, background-color 0.16s ease, border-color 0.16s ease, box-shadow 0.16s ease !important;
        }
        .sinadas-circle-back:hover {
            transform: translateX(-2px) !important;
            border-color: var(--primary-color, #2563eb) !important;
            color: var(--primary-color, #2563eb) !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.14) !important;
        }
        .sinadas-circle-back:active {
            transform: scale(0.95) !important;
        }
        .sinadas-circle-back:focus-visible {
            outline: 3px solid var(--primary-color, #2563eb) !important;
            outline-offset: 2px !important;
        }
        body.dark-mode .sinadas-circle-back {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35) !important;
        }
        body.dark-mode .sinadas-circle-back:hover {
            background: #273549 !important;
            border-color: #60a5fa !important;
            color: #60a5fa !important;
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
                    <img src="{{ asset('assets/logo-stti.png') }}" alt="STTI Logo" class="logo-img" width="38" height="38" loading="eager" decoding="sync" width="36" height="36" decoding="async">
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
            @if (auth()->check() && !in_array(auth()->user()->level, ['Admin', 'Sarpras', 'Rektor'], true) && auth()->user()->unit_id)
            @endif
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
                            <img src="{{ auth()->user()->avatar_url }}" alt="Profile" class="profile-img" id="userAvatarImg" width="36" height="36" loading="eager" decoding="sync" style="background:#2563eb;" width="36" height="36" decoding="async">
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
                                <img src="{{ auth()->user()->avatar_url }}" alt="" class="sinadas-profile-dropdown-avatar" width="42" height="42" loading="lazy" decoding="async" style="background:#2563eb;" width="36" height="36" decoding="async">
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
            <footer class="footer footer--dashboard sinadas-slim-footer">
                @php
                    $footerTotals = \Illuminate\Support\Facades\DB::query()
                        ->selectSub(\App\Models\Asset::selectRaw('count(*)'), 'assets_count')
                        ->selectSub(\App\Models\User::selectRaw('count(*)'), 'users_count')
                        ->first();
                @endphp
                <div class="ssf-main">
                    <div class="ssf-brand">
                        <img src="{{ asset('assets/logo-stti.png') }}" alt="STTI Cirebon" class="ssf-logo" width="36" height="36" decoding="async">
                        <strong class="sinadas-brand-title ssf-title">SINADAS</strong>
                        <div class="ssf-badge-inst">Sekolah Tinggi Teknologi Indonesia Cirebon</div>
                        <p class="ssf-desc">
                            Sistem Informasi Inventaris dan Administrasi Aset terpadu untuk pencatatan, peminjaman, pemeliharaan, dan pelaporan sarana prasarana STTI Cirebon secara transparan dan akuntabel.
                        </p>
                        <div class="ssf-contact">
                            <span>Jl. Raya Cirebon Kuningan, Desa Kondangsari</span>
                        </div>
                    </div>

                    <div class="ssf-stats-inline">
                        <span><strong id="footerAssetCount">{{ number_format($footerTotals->assets_count, 0, ',', '.') }}</strong> Aset Terdaftar</span>
                        <span>|</span>
                        <span><strong id="footerUserCount">{{ $footerTotals->users_count }}</strong> Pengguna Aktif</span>
                    </div>
                </div>

                <div class="ssf-bottom" style="justify-content: center !important; text-align: center !important; padding-left: 1.25rem !important; padding-right: 1.25rem !important;">
                    <span>&copy; {{ date('Y') }} Sekolah Tinggi Teknologi Indonesia Cirebon. Hak Cipta Dilindungi.</span>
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
<style>
    /* ==================== GLOBAL MODERN ADAPTIVE SELECT (DESKTOP POPOVER + MOBILE BOTTOM SHEET) ==================== */
    .sinadas-select-wrap {
        position: relative;
        width: 100%;
    }
    .sinadas-select-trigger {
        width: 100%;
        min-height: 42px;
        padding: 0.52rem 2.25rem 0.52rem 0.8rem;
        background: var(--card-bg, #ffffff);
        color: var(--text-primary, #0f172a);
        border: 1px solid var(--border-color, #cbd5e1);
        border-radius: 8px;
        font-family: inherit;
        font-size: 0.86rem;
        line-height: 1.4;
        text-align: left;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
        word-break: break-word;
    }
    .sinadas-select-trigger:focus,
    .sinadas-select-wrap.is-open .sinadas-select-trigger {
        outline: none;
        border-color: var(--primary-color, #2563eb);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
    }
    .sinadas-select-trigger.is-placeholder {
        color: var(--text-secondary, #64748b);
    }
    .sinadas-select-chevron {
        position: absolute;
        right: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
        color: var(--text-secondary, #64748b);
        transition: transform 0.18s ease;
    }
    .sinadas-select-wrap.is-open .sinadas-select-chevron {
        transform: translateY(-50%) rotate(180deg);
    }
    .sinadas-select-backdrop {
        display: none;
    }
    .sinadas-select-menu {
        position: absolute;
        left: 0;
        right: 0;
        top: calc(100% + 5px);
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #cbd5e1);
        border-radius: 11px;
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.16);
        z-index: 10050;
        display: none;
        overflow: hidden;
    }
    .sinadas-select-wrap.is-open .sinadas-select-menu {
        display: block;
    }
    .sinadas-select-wrap.is-open.open-upward .sinadas-select-menu {
        top: auto;
        bottom: calc(100% + 5px);
    }
    .sinadas-select-sheet-head {
        display: none;
    }
    .sinadas-select-search-box {
        padding: 0.55rem 0.65rem;
        border-bottom: 1px solid var(--border-color, #e2e8f0);
        background: var(--light-bg, #f8fafc);
    }
    .sinadas-select-search-input {
        width: 100%;
        padding: 0.42rem 0.65rem;
        border: 1px solid var(--border-color, #cbd5e1);
        border-radius: 7px;
        font-size: 0.84rem;
        background: var(--card-bg, #ffffff);
        color: var(--text-primary, #0f172a);
    }
    .sinadas-select-list {
        max-height: 255px;
        overflow-y: auto;
        padding: 0.3rem;
    }
    .sinadas-select-opt {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.65rem;
        padding: 0.56rem 0.72rem;
        border-radius: 7px;
        font-size: 0.85rem;
        line-height: 1.38;
        color: var(--text-primary, #0f172a);
        cursor: pointer;
    }
    .sinadas-select-opt:hover {
        background: rgba(37, 99, 235, 0.08);
    }
    .sinadas-select-opt.is-selected {
        background: rgba(37, 99, 235, 0.13);
        color: var(--primary-color, #2563eb);
        font-weight: 700;
    }
    .sinadas-select-opt.is-disabled {
        opacity: 0.45;
        cursor: not-allowed;
        pointer-events: none;
    }
    .sinadas-select-check {
        flex-shrink: 0;
        font-weight: 800;
        color: var(--primary-color, #2563eb);
    }
    body.dark-mode .sinadas-select-trigger,
    body.dark-mode .sinadas-select-menu,
    body.dark-mode .sinadas-select-search-input {
        background: #1e293b;
        color: #f1f5f9;
        border-color: #334155;
    }
    body.dark-mode .sinadas-select-search-box {
        background: #0f172a;
        border-bottom-color: #334155;
    }
    @media (max-width: 768px) {
        .sinadas-select-wrap.is-open .sinadas-select-backdrop {
            display: block;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.52);
            backdrop-filter: blur(2px);
            z-index: 10048;
        }
        .sinadas-select-wrap.is-open .sinadas-select-menu,
        .sinadas-select-wrap.is-open.open-upward .sinadas-select-menu {
            position: fixed;
            left: 0;
            right: 0;
            top: auto;
            bottom: 0;
            border-radius: 18px 18px 0 0;
            border: none;
            box-shadow: 0 -10px 30px rgba(15, 23, 42, 0.25);
            z-index: 10050;
            animation: sinadasSheetUp 0.2s cubic-bezier(0.22, 1, 0.36, 1);
        }
        @keyframes sinadasSheetUp {
            from { transform: translateY(100%); }
            to { transform: translateY(0); }
        }
        .sinadas-select-sheet-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.85rem 1rem 0.65rem;
            border-bottom: 1px solid var(--border-color, #e2e8f0);
            font-weight: 700;
            font-size: 0.92rem;
        }
        .sinadas-select-sheet-close {
            background: var(--light-bg, #f1f5f9);
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            font-size: 1.1rem;
            color: var(--text-secondary);
            cursor: pointer;
        }
        .sinadas-select-list {
            max-height: 56vh;
            padding: 0.45rem 0.6rem 1.25rem;
        }
        .sinadas-select-opt {
            padding: 0.72rem 0.8rem;
            font-size: 0.88rem;
            border-bottom: 1px solid rgba(148, 163, 184, 0.15);
        }
    }
    .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
    .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
.sinadas-mobile-only-date { display: none !important; }
    .sinadas-mobile-date-bar {
        display: none;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-date-bar {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            font-size: 0.74rem !important;
            font-weight: 600 !important;
            color: var(--text-secondary, #64748b) !important;
            margin: -0.25rem 0 0.65rem !important;
            padding: 0 0.15rem !important;
        }
        body.dark-mode .sinadas-mobile-date-bar {
            color: #94a3b8 !important;
        }
    }
    .sinadas-mobile-clock-wrap {
        display: none;
        position: relative;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-clock-wrap {
            display: inline-flex !important;
            align-items: center !important;
        }
        .sinadas-analog-btn {
            width: 38px !important;
            height: 38px !important;
            border-radius: 11px !important;
            background: var(--card-bg, #ffffff) !important;
            border: 1px solid var(--border-color, #e2e8f0) !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 0 !important;
            cursor: pointer !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
        }
        body.dark-mode .sinadas-analog-btn {
            background: #1e293b !important;
            border-color: #334155 !important;
        }
        .sinadas-analog-popover {
            position: absolute;
            top: calc(100% + 8px);
            right: -36px;
            background: var(--card-bg, #ffffff);
            border: 1px solid var(--border-color, #cbd5e1);
            border-radius: 10px;
            padding: 0.55rem 0.8rem;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.16);
            white-space: nowrap;
            z-index: 9999;
            display: none;
            text-align: right;
        }
        .sinadas-analog-popover.is-open {
            display: block;
        }
        body.dark-mode .sinadas-analog-popover {
            background: #1e293b;
            border-color: #334155;
        }
        .sap-time {
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--text-primary, #0f172a);
            font-variant-numeric: tabular-nums;
        }
        .sap-date {
            font-size: 0.72rem;
            color: var(--text-secondary, #64748b);
            margin-top: 0.1rem;
        }
        body.dark-mode .sap-time { color: #f8fafc; }
        body.dark-mode .sap-date { color: #94a3b8; }
    }
    @media (max-width: 430px) {
        .top-navbar .page-title,
        #pageTitle {
            font-size: 0.92rem !important;
            line-height: 1.22 !important;
            word-break: normal !important;
            overflow-wrap: break-word !important;
            hyphens: none !important;
        }
    }
    .sinadas-mobile-clock-wrap,
    .sinadas-nav-datetime {
        display: none !important;
    }

        /* Tombol Kembali Lingkaran Universal (Light & Dark Mode) */
        .sinadas-circle-back {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 40px !important;
            height: 40px !important;
            min-width: 40px !important;
            min-height: 40px !important;
            padding: 0 !important;
            border-radius: 9999px !important;
            background: var(--card-background, #ffffff) !important;
            color: var(--text-primary, #1e293b) !important;
            border: 1.5px solid var(--border-color, #e2e8f0) !important;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06) !important;
            text-decoration: none !important;
            flex-shrink: 0 !important;
            cursor: pointer !important;
            transition: transform 0.16s ease, background-color 0.16s ease, border-color 0.16s ease, box-shadow 0.16s ease !important;
        }
        .sinadas-circle-back:hover {
            transform: translateX(-2px) !important;
            border-color: var(--primary-color, #2563eb) !important;
            color: var(--primary-color, #2563eb) !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.14) !important;
        }
        .sinadas-circle-back:active {
            transform: scale(0.95) !important;
        }
        .sinadas-circle-back:focus-visible {
            outline: 3px solid var(--primary-color, #2563eb) !important;
            outline-offset: 2px !important;
        }
        body.dark-mode .sinadas-circle-back {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35) !important;
        }
        body.dark-mode .sinadas-circle-back:hover {
            background: #273549 !important;
            border-color: #60a5fa !important;
            color: #60a5fa !important;
        }
    </style>
<script>
(function () {
    function shouldEnhanceSelect(sel) {
        if (!sel || sel.tagName !== 'SELECT') return false;
        if (sel.multiple || sel.size > 1) return false;
        if (sel.dataset.sinadasEnhanced === '1' || sel.dataset.noCustomSelect === '1') return false;
        if (sel.hasAttribute('data-asset-select') || sel.id === 'asset_id') return false;
        if (sel.closest('.sinadas-select-wrap') || sel.closest('template')) return false;
        return sel.classList.contains('form-control');
    }

    function enhanceSelect(sel) {
        if (!shouldEnhanceSelect(sel)) return;
        sel.dataset.sinadasEnhanced = '1';

        const wrap = document.createElement('div');
        wrap.className = 'sinadas-select-wrap';

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'sinadas-select-trigger';

        const labelSpan = document.createElement('span');
        trigger.appendChild(labelSpan);
        trigger.insertAdjacentHTML('beforeend', '<svg class="sinadas-select-chevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>');

        const backdrop = document.createElement('div');
        backdrop.className = 'sinadas-select-backdrop';

        const menu = document.createElement('div');
        menu.className = 'sinadas-select-menu';

        const fieldLabel = sel.getAttribute('aria-label') || sel.closest('.form-group')?.querySelector('label')?.textContent?.replace('*', '').trim() || 'Pilih Opsi';
        const sheetHead = document.createElement('div');
        sheetHead.className = 'sinadas-select-sheet-head';
        sheetHead.innerHTML = `<span>${fieldLabel}</span><button type="button" class="sinadas-select-sheet-close">&times;</button>`;
        menu.appendChild(sheetHead);

        let searchInput = null;
        if (sel.options.length > 7) {
            const searchBox = document.createElement('div');
            searchBox.className = 'sinadas-select-search-box';
            searchInput = document.createElement('input');
            searchInput.type = 'text';
            searchInput.className = 'sinadas-select-search-input';
            searchInput.placeholder = 'Cari pilihan...';
            searchBox.appendChild(searchInput);
            menu.appendChild(searchBox);
        }

        const listEl = document.createElement('div');
        listEl.className = 'sinadas-select-list';
        menu.appendChild(listEl);

        sel.parentNode.insertBefore(wrap, sel);
        wrap.appendChild(trigger);
        wrap.appendChild(backdrop);
        wrap.appendChild(menu);
        wrap.appendChild(sel);

        sel.style.position = 'absolute';
        sel.style.width = '1px';
        sel.style.height = '1px';
        sel.style.opacity = '0';
        sel.style.pointerEvents = 'none';

        function syncTriggerText() {
            const opt = sel.options[sel.selectedIndex];
            const txt = opt ? opt.textContent.trim() : 'Pilih';
            labelSpan.textContent = txt;
            trigger.classList.toggle('is-placeholder', !opt || opt.value === '');
            trigger.disabled = sel.disabled;
            trigger.style.opacity = sel.disabled ? '0.6' : '1';
        }

        function renderOptions(filter = '') {
            const q = filter.trim().toLowerCase();
            listEl.innerHTML = '';
            Array.from(sel.options).forEach((opt) => {
                const txt = opt.textContent.trim();
                if (q && opt.value !== '' && !txt.toLowerCase().includes(q)) return;
                const item = document.createElement('div');
                item.className = 'sinadas-select-opt'
                    + (opt.value === sel.value && opt.value !== '' ? ' is-selected' : '')
                    + (opt.disabled ? ' is-disabled' : '');
                item.innerHTML = `<span>${txt}</span>${opt.value === sel.value && opt.value !== '' ? '<span class="sinadas-select-check">&#10003;</span>' : ''}`;
                item.addEventListener('click', (e) => {
                    e.stopPropagation();
                    if (opt.disabled) return;
                    sel.value = opt.value;
                    sel.dispatchEvent(new Event('change', { bubbles: true }));
                    syncTriggerText();
                    closeMenu();
                });
                listEl.appendChild(item);
            });
        }

        function openMenu() {
            if (sel.disabled) return;
            document.querySelectorAll('.sinadas-select-wrap.is-open').forEach(w => { if (w !== wrap) w.classList.remove('is-open', 'open-upward'); });
            const rect = trigger.getBoundingClientRect();
            wrap.classList.toggle('open-upward', window.innerWidth > 768 && (window.innerHeight - rect.bottom) < 310);
            if (searchInput) searchInput.value = '';
            renderOptions('');
            wrap.classList.add('is-open');
            if (searchInput && window.innerWidth > 768) {
                setTimeout(() => searchInput.focus(), 25);
            }
        }

        function closeMenu() {
            wrap.classList.remove('is-open', 'open-upward');
        }

        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            wrap.classList.contains('is-open') ? closeMenu() : openMenu();
        });
        backdrop.addEventListener('click', closeMenu);
        sheetHead.querySelector('.sinadas-select-sheet-close').addEventListener('click', closeMenu);

        if (searchInput) {
            searchInput.addEventListener('input', () => renderOptions(searchInput.value));
            searchInput.addEventListener('click', (e) => e.stopPropagation());
        }

        const valDesc = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');
        Object.defineProperty(sel, 'value', {
            get() { return valDesc.get.call(this); },
            set(v) { valDesc.set.call(this, v); syncTriggerText(); }
        });

        sel.addEventListener('change', syncTriggerText);
        syncTriggerText();
    }

    function scanSelects(root = document) {
        root.querySelectorAll('select.form-control').forEach(enhanceSelect);
    }

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.sinadas-select-wrap')) {
            document.querySelectorAll('.sinadas-select-wrap.is-open').forEach(w => w.classList.remove('is-open', 'open-upward'));
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.sinadas-select-wrap.is-open').forEach(w => w.classList.remove('is-open', 'open-upward'));
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        scanSelects(document);
        const obs = new MutationObserver((muts) => {
            muts.forEach(m => m.addedNodes.forEach(n => { if (n.nodeType === 1) scanSelects(n); }));
        });
        obs.observe(document.body, { childList: true, subtree: true });
    });
})();
</script>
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
<style>
    /* ==================== UNIVERSAL AUTO-EXPANDING INPUT & WRAP SELECT (DESKTOP, TABLET, MOBILE) ==================== */
    textarea.form-control,
    textarea.sinadas-chat-input {
        resize: none;
        overflow-y: hidden;
        min-height: 40px;
        max-height: 185px;
        line-height: 1.45;
        word-break: break-word;
        overflow-wrap: anywhere;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    textarea.sinadas-chat-input {
        padding-top: 0.52rem;
        padding-bottom: 0.52rem;
    }
    textarea.form-control.is-scrollable,
    textarea.sinadas-chat-input.is-scrollable {
        overflow-y: auto;
    }
    /* Pastikan teks panjang pada dropdown <select> di Desktop, Tablet, & Mobile tidak terpotong ke samping */
    select.form-control {
        white-space: normal !important;
        height: auto !important;
        min-height: 40px;
        line-height: 1.38;
        padding-top: 0.48rem;
        padding-bottom: 0.48rem;
    }
    .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
    .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
.sinadas-mobile-only-date { display: none !important; }
    .sinadas-mobile-date-bar {
        display: none;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-date-bar {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            font-size: 0.74rem !important;
            font-weight: 600 !important;
            color: var(--text-secondary, #64748b) !important;
            margin: -0.25rem 0 0.65rem !important;
            padding: 0 0.15rem !important;
        }
        body.dark-mode .sinadas-mobile-date-bar {
            color: #94a3b8 !important;
        }
    }
    .sinadas-mobile-clock-wrap {
        display: none;
        position: relative;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-clock-wrap {
            display: inline-flex !important;
            align-items: center !important;
        }
        .sinadas-analog-btn {
            width: 38px !important;
            height: 38px !important;
            border-radius: 11px !important;
            background: var(--card-bg, #ffffff) !important;
            border: 1px solid var(--border-color, #e2e8f0) !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 0 !important;
            cursor: pointer !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
        }
        body.dark-mode .sinadas-analog-btn {
            background: #1e293b !important;
            border-color: #334155 !important;
        }
        .sinadas-analog-popover {
            position: absolute;
            top: calc(100% + 8px);
            right: -36px;
            background: var(--card-bg, #ffffff);
            border: 1px solid var(--border-color, #cbd5e1);
            border-radius: 10px;
            padding: 0.55rem 0.8rem;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.16);
            white-space: nowrap;
            z-index: 9999;
            display: none;
            text-align: right;
        }
        .sinadas-analog-popover.is-open {
            display: block;
        }
        body.dark-mode .sinadas-analog-popover {
            background: #1e293b;
            border-color: #334155;
        }
        .sap-time {
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--text-primary, #0f172a);
            font-variant-numeric: tabular-nums;
        }
        .sap-date {
            font-size: 0.72rem;
            color: var(--text-secondary, #64748b);
            margin-top: 0.1rem;
        }
        body.dark-mode .sap-time { color: #f8fafc; }
        body.dark-mode .sap-date { color: #94a3b8; }
    }
    @media (max-width: 430px) {
        .top-navbar .page-title,
        #pageTitle {
            font-size: 0.92rem !important;
            line-height: 1.22 !important;
            word-break: normal !important;
            overflow-wrap: break-word !important;
            hyphens: none !important;
        }
    }
    .sinadas-mobile-clock-wrap,
    .sinadas-nav-datetime {
        display: none !important;
    }

        /* Tombol Kembali Lingkaran Universal (Light & Dark Mode) */
        .sinadas-circle-back {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 40px !important;
            height: 40px !important;
            min-width: 40px !important;
            min-height: 40px !important;
            padding: 0 !important;
            border-radius: 9999px !important;
            background: var(--card-background, #ffffff) !important;
            color: var(--text-primary, #1e293b) !important;
            border: 1.5px solid var(--border-color, #e2e8f0) !important;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06) !important;
            text-decoration: none !important;
            flex-shrink: 0 !important;
            cursor: pointer !important;
            transition: transform 0.16s ease, background-color 0.16s ease, border-color 0.16s ease, box-shadow 0.16s ease !important;
        }
        .sinadas-circle-back:hover {
            transform: translateX(-2px) !important;
            border-color: var(--primary-color, #2563eb) !important;
            color: var(--primary-color, #2563eb) !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.14) !important;
        }
        .sinadas-circle-back:active {
            transform: scale(0.95) !important;
        }
        .sinadas-circle-back:focus-visible {
            outline: 3px solid var(--primary-color, #2563eb) !important;
            outline-offset: 2px !important;
        }
        body.dark-mode .sinadas-circle-back {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35) !important;
        }
        body.dark-mode .sinadas-circle-back:hover {
            background: #273549 !important;
            border-color: #60a5fa !important;
            color: #60a5fa !important;
        }
    </style>
<script>
(function () {
    const LONG_TEXT_KEYWORDS = [
        'item_name', 'specification', 'name', 'title', 'subject',
        'location', 'location_detail', 'venue', 'topic',
        'certification_target', 'rental_purpose', 'installation_scope',
        'output_target', 'description', 'damage_description',
        'reason', 'notes', 'completion_notes', 'approval_notes',
        'selection_reason', 'vendor_name', 'address', 'chronology',
        'operational_impact', 'emergency_actions', 'recommendation'
    ];

    const EXCLUDED_KEYWORDS = [
        'email', 'password', 'username', 'code', 'asset_id',
        'serial', 'phone', 'tel', 'url', 'link', 'number',
        'offer_number', 'contract_number', 'sku', 'version',
        'edition', 'quota', 'max_users', 'search', 'date'
    ];

    function shouldUpgradeTextInput(inp) {
        if (!inp || inp.tagName !== 'INPUT') return false;
        const type = (inp.getAttribute('type') || 'text').toLowerCase();
        if (type !== 'text') return false;
        if (inp.hasAttribute('list') || inp.hasAttribute('readonly') || inp.disabled) return false;
        if (inp.dataset.noChatExpand === '1' || inp.hasAttribute('data-asset-search') || inp.id === 'mnt_asset_search') return false;
        if (inp.closest('.asset-combo') || inp.closest('.mnt-asset-combo') || inp.closest('.search-box')) return false;

        const identifier = `${inp.name || ''} ${inp.id || ''}`.toLowerCase();
        if (!identifier.trim()) return false;
        if (EXCLUDED_KEYWORDS.some(ex => identifier.includes(ex))) return false;
        return LONG_TEXT_KEYWORDS.some(kw => identifier.includes(kw));
    }

    function autoResizeTextarea(ta) {
        if (!ta || ta.tagName !== 'TEXTAREA') return;
        const maxH = 185;
        ta.style.height = 'auto';
        const nextH = Math.max(40, ta.scrollHeight);
        if (nextH > maxH) {
            ta.style.height = maxH + 'px';
            ta.classList.add('is-scrollable');
        } else {
            ta.style.height = nextH + 'px';
            ta.classList.remove('is-scrollable');
        }
    }

    function upgradeInputElement(inp) {
        if (!shouldUpgradeTextInput(inp)) return;

        const ta = document.createElement('textarea');
        ta.rows = 1;
        ta.value = inp.value;

        Array.from(inp.attributes).forEach(attr => {
            if (['type', 'value', 'rows'].includes(attr.name.toLowerCase())) return;
            ta.setAttribute(attr.name, attr.value);
        });

        ta.classList.add('sinadas-chat-input');
        ta.dataset.singleLineSubmit = '1';

        inp.parentNode.replaceChild(ta, inp);
        autoResizeTextarea(ta);
    }

    function scanAndUpgradeInputs(root = document) {
        root.querySelectorAll('input[type="text"], input:not([type])').forEach(upgradeInputElement);
        root.querySelectorAll('textarea').forEach(autoResizeTextarea);
    }

    document.addEventListener('input', (e) => {
        if (e.target && e.target.tagName === 'TEXTAREA') {
            autoResizeTextarea(e.target);
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey && e.target?.dataset?.singleLineSubmit === '1') {
            e.preventDefault();
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        scanAndUpgradeInputs(document);

        const observer = new MutationObserver((mutations) => {
            mutations.forEach(m => {
                m.addedNodes.forEach(node => {
                    if (node.nodeType === 1) scanAndUpgradeInputs(node);
                });
            });
        });
        observer.observe(document.body, { childList: true, subtree: true });
    });

    window.addEventListener('resize', () => {
        document.querySelectorAll('textarea').forEach(autoResizeTextarea);
    });
})();
</script>
<style>
    /* ==================== COMPACT RESPONSIVE FOOTER (DESKTOP, TABLET, MOBILE) ==================== */
    @media (min-width: 1024px) {
        footer.footer .footer-content {
            padding: 1.05rem 1.75rem !important;
            gap: 1.25rem !important;
        }
        footer.footer .footer-description {
            margin-top: 0.45rem !important;
            font-size: 0.78rem !important;
            line-height: 1.4 !important;
        }
        footer.footer .footer-title {
            margin-bottom: 0.5rem !important;
            font-size: 0.88rem !important;
        }
        footer.footer .footer-bottom {
            padding: 0.65rem 4.75rem 0.65rem 1.75rem !important;
        }
    }

    @media (min-width: 769px) and (max-width: 1023px) {
        footer.footer .footer-content {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 1.15rem 1.5rem !important;
            padding: 1.15rem 1.35rem !important;
        }
        footer.footer .footer-links {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 0.3rem 0.75rem !important;
        }
        footer.footer .footer-links li {
            margin-bottom: 0 !important;
            font-size: 0.82rem !important;
        }
        footer.footer .footer-bottom {
            padding: 0.75rem 1.35rem !important;
        }
    }

    @media (max-width: 768px) {
        footer.footer .footer-content {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 0.95rem 0.85rem !important;
            padding: 1rem 0.95rem 0.85rem !important;
            text-align: left !important;
        }
        /* Blok Brand memanjang penuh di atas dengan susunan horizontal ringkas */
        footer.footer .footer-section:first-child {
            grid-column: 1 / -1 !important;
            padding-bottom: 0.75rem !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.25) !important;
        }
        footer.footer .footer-logo {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: flex-start !important;
            gap: 0.65rem !important;
            text-align: left !important;
        }
        footer.footer .footer-logo-img {
            width: 36px !important;
            height: 36px !important;
            margin: 0 !important;
        }
        footer.footer .footer-logo-text h3 {
            font-size: 1.05rem !important;
            margin: 0 !important;
        }
        footer.footer .footer-logo-text p {
            font-size: 0.74rem !important;
            margin: 0 !important;
        }
        footer.footer .footer-description {
            font-size: 0.75rem !important;
            line-height: 1.4 !important;
            margin-top: 0.45rem !important;
            padding-inline: 0 !important;
            text-align: left !important;
        }
        /* Tautan Cepat memanjang penuh dalam 2 kolom ringkas */
        footer.footer .footer-section:nth-child(2) {
            grid-column: 1 / -1 !important;
            padding-bottom: 0.75rem !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.25) !important;
        }
        footer.footer .footer-title {
            font-size: 0.82rem !important;
            margin-bottom: 0.45rem !important;
            padding-bottom: 0.25rem !important;
        }
        footer.footer .footer-links {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 0.28rem 0.65rem !important;
        }
        footer.footer .footer-links li {
            margin-bottom: 0 !important;
            font-size: 0.78rem !important;
        }
        /* Kontak & Status Sistem berdampingan 2 kolom di bawah */
        footer.footer .footer-contact,
        footer.footer .system-status {
            display: flex !important;
            flex-direction: column !important;
            gap: 0.35rem !important;
            font-size: 0.74rem !important;
        }
        footer.footer .contact-item,
        footer.footer .status-item {
            align-items: flex-start !important;
            gap: 0.4rem !important;
            line-height: 1.32 !important;
            word-break: break-word !important;
        }
        footer.footer .footer-bottom {
            padding: 0.7rem 0.95rem 4.25rem !important;
            font-size: 0.73rem !important;
            line-height: 1.4 !important;
        }
    }
    .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
    .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
.sinadas-mobile-only-date { display: none !important; }
    .sinadas-mobile-date-bar {
        display: none;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-date-bar {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            font-size: 0.74rem !important;
            font-weight: 600 !important;
            color: var(--text-secondary, #64748b) !important;
            margin: -0.25rem 0 0.65rem !important;
            padding: 0 0.15rem !important;
        }
        body.dark-mode .sinadas-mobile-date-bar {
            color: #94a3b8 !important;
        }
    }
    .sinadas-mobile-clock-wrap {
        display: none;
        position: relative;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-clock-wrap {
            display: inline-flex !important;
            align-items: center !important;
        }
        .sinadas-analog-btn {
            width: 38px !important;
            height: 38px !important;
            border-radius: 11px !important;
            background: var(--card-bg, #ffffff) !important;
            border: 1px solid var(--border-color, #e2e8f0) !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 0 !important;
            cursor: pointer !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
        }
        body.dark-mode .sinadas-analog-btn {
            background: #1e293b !important;
            border-color: #334155 !important;
        }
        .sinadas-analog-popover {
            position: absolute;
            top: calc(100% + 8px);
            right: -36px;
            background: var(--card-bg, #ffffff);
            border: 1px solid var(--border-color, #cbd5e1);
            border-radius: 10px;
            padding: 0.55rem 0.8rem;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.16);
            white-space: nowrap;
            z-index: 9999;
            display: none;
            text-align: right;
        }
        .sinadas-analog-popover.is-open {
            display: block;
        }
        body.dark-mode .sinadas-analog-popover {
            background: #1e293b;
            border-color: #334155;
        }
        .sap-time {
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--text-primary, #0f172a);
            font-variant-numeric: tabular-nums;
        }
        .sap-date {
            font-size: 0.72rem;
            color: var(--text-secondary, #64748b);
            margin-top: 0.1rem;
        }
        body.dark-mode .sap-time { color: #f8fafc; }
        body.dark-mode .sap-date { color: #94a3b8; }
    }
    @media (max-width: 430px) {
        .top-navbar .page-title,
        #pageTitle {
            font-size: 0.92rem !important;
            line-height: 1.22 !important;
            word-break: normal !important;
            overflow-wrap: break-word !important;
            hyphens: none !important;
        }
    }
    .sinadas-mobile-clock-wrap,
    .sinadas-nav-datetime {
        display: none !important;
    }

        /* Tombol Kembali Lingkaran Universal (Light & Dark Mode) */
        .sinadas-circle-back {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 40px !important;
            height: 40px !important;
            min-width: 40px !important;
            min-height: 40px !important;
            padding: 0 !important;
            border-radius: 9999px !important;
            background: var(--card-background, #ffffff) !important;
            color: var(--text-primary, #1e293b) !important;
            border: 1.5px solid var(--border-color, #e2e8f0) !important;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06) !important;
            text-decoration: none !important;
            flex-shrink: 0 !important;
            cursor: pointer !important;
            transition: transform 0.16s ease, background-color 0.16s ease, border-color 0.16s ease, box-shadow 0.16s ease !important;
        }
        .sinadas-circle-back:hover {
            transform: translateX(-2px) !important;
            border-color: var(--primary-color, #2563eb) !important;
            color: var(--primary-color, #2563eb) !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.14) !important;
        }
        .sinadas-circle-back:active {
            transform: scale(0.95) !important;
        }
        .sinadas-circle-back:focus-visible {
            outline: 3px solid var(--primary-color, #2563eb) !important;
            outline-offset: 2px !important;
        }
        body.dark-mode .sinadas-circle-back {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35) !important;
        }
        body.dark-mode .sinadas-circle-back:hover {
            background: #273549 !important;
            border-color: #60a5fa !important;
            color: #60a5fa !important;
        }
    </style>
<style>
    /* ==================== NAVBAR LIVE CLOCK & DENSE FOOTER ==================== */
    .sinadas-nav-datetime {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        justify-content: center;
        line-height: 1.2;
        padding-right: 0.35rem;
        margin-right: 0.15rem;
        border-right: 1px solid var(--border-color, #e2e8f0);
        font-variant-numeric: tabular-nums;
        user-select: none;
    }
    .sinadas-nav-time {
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--text-primary, #0f172a);
    }
    .sinadas-nav-date {
        font-size: 0.69rem;
        font-weight: 500;
        color: var(--text-secondary, #64748b);
    }
    body.dark-mode .sinadas-nav-datetime {
        border-right-color: #334155;
    }
    body.dark-mode .sinadas-nav-time {
        color: #f8fafc;
    }
    body.dark-mode .sinadas-nav-date {
        color: #94a3b8;
    }
        .sinadas-title-stack {
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 0;
    }
    .sinadas-mobile-only-date {
        display: none;
    }
    @media (max-width: 540px) {
        .sinadas-nav-datetime {
            display: none !important;
        }
        .sinadas-mobile-only-date {
            display: none !important;
            font-size: 0.66rem !important;
            font-weight: 500 !important;
            color: var(--text-secondary, #64748b) !important;
            margin-top: 0.1rem !important;
            line-height: 1.2 !important;
        }
        body.dark-mode .sinadas-mobile-only-date {
            color: #94a3b8 !important;
        }
    }

    footer.sinadas-slim-footer {
        background: var(--card-bg, #ffffff) !important;
        border-top: 1px solid var(--border-color, #e2e8f0) !important;
        color: var(--text-secondary, #64748b) !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    .ssf-main {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
        gap: 0.45rem !important;
        padding: 0.85rem 1.25rem 0.75rem !important;
    }
    .ssf-brand {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
        gap: 0.12rem !important;
        max-width: 680px !important;
        width: 100% !important;
    }
    .ssf-logo {
        width: 34px !important;
        height: 34px !important;
        object-fit: contain !important;
        margin-bottom: 0.12rem !important;
    }
    .ssf-title {
        font-size: 1rem !important;
        letter-spacing: 0.04em !important;
        line-height: 1.2 !important;
    }
    .ssf-badge-inst {
        font-size: 0.8rem !important;
        font-weight: 700 !important;
        color: var(--text-primary, #0f172a) !important;
        line-height: 1.25 !important;
    }
    .ssf-desc {
        margin: 0.2rem 0 0 !important;
        font-size: 0.74rem !important;
        line-height: 1.42 !important;
        color: var(--text-secondary, #64748b) !important;
    }
    .ssf-contact {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex-wrap: wrap !important;
        gap: 0.15rem 0.5rem !important;
        margin-top: 0.22rem !important;
        font-size: 0.66rem !important;
        color: var(--text-secondary, #64748b) !important;
    }
    .ssf-contact a {
        color: var(--primary-color, #2563eb) !important;
        text-decoration: none !important;
        font-weight: 600 !important;
    }
    .ssf-stats-inline {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex-wrap: wrap !important;
        gap: 0.2rem 0.6rem !important;
        margin-top: 0.15rem !important;
        font-size: 0.73rem !important;
        font-variant-numeric: tabular-nums !important;
        color: var(--text-secondary, #64748b) !important;
    }
    .ssf-stats-inline strong {
        color: var(--text-primary, #0f172a) !important;
        font-weight: 700 !important;
    }
    .ssf-bottom {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        flex-wrap: wrap !important;
        gap: 0.25rem 1rem !important;
        padding: 0.52rem 5.5rem 0.52rem 1.75rem !important;
        background: var(--light-bg, #f8fafc) !important;
        border-top: 1px solid var(--border-color, #e2e8f0) !important;
        font-size: 0.66rem !important;
        margin: 0 !important;
    }
    .ssf-ver {
        font-weight: 600 !important;
        opacity: 0.85 !important;
    }

    body.dark-mode footer.sinadas-slim-footer {
        background: #0f172a !important;
        border-top-color: #1e293b !important;
    }
    body.dark-mode .ssf-badge-inst,
    body.dark-mode .ssf-stats-inline strong {
        color: #f8fafc !important;
    }
    body.dark-mode .ssf-bottom {
        background: #0b1120 !important;
        border-top-color: #1e293b !important;
    }

    @media (max-width: 960px) {
        .ssf-bottom {
            flex-direction: column !important;
            align-items: center !important;
            text-align: center !important;
            padding: 0.55rem 1rem !important;
            gap: 0.15rem !important;
        }
    }
    .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
    .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
.sinadas-mobile-only-date { display: none !important; }
    .sinadas-mobile-date-bar {
        display: none;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-date-bar {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            font-size: 0.74rem !important;
            font-weight: 600 !important;
            color: var(--text-secondary, #64748b) !important;
            margin: -0.25rem 0 0.65rem !important;
            padding: 0 0.15rem !important;
        }
        body.dark-mode .sinadas-mobile-date-bar {
            color: #94a3b8 !important;
        }
    }
    .sinadas-mobile-clock-wrap {
        display: none;
        position: relative;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-clock-wrap {
            display: inline-flex !important;
            align-items: center !important;
        }
        .sinadas-analog-btn {
            width: 38px !important;
            height: 38px !important;
            border-radius: 11px !important;
            background: var(--card-bg, #ffffff) !important;
            border: 1px solid var(--border-color, #e2e8f0) !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 0 !important;
            cursor: pointer !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
        }
        body.dark-mode .sinadas-analog-btn {
            background: #1e293b !important;
            border-color: #334155 !important;
        }
        .sinadas-analog-popover {
            position: absolute;
            top: calc(100% + 8px);
            right: -36px;
            background: var(--card-bg, #ffffff);
            border: 1px solid var(--border-color, #cbd5e1);
            border-radius: 10px;
            padding: 0.55rem 0.8rem;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.16);
            white-space: nowrap;
            z-index: 9999;
            display: none;
            text-align: right;
        }
        .sinadas-analog-popover.is-open {
            display: block;
        }
        body.dark-mode .sinadas-analog-popover {
            background: #1e293b;
            border-color: #334155;
        }
        .sap-time {
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--text-primary, #0f172a);
            font-variant-numeric: tabular-nums;
        }
        .sap-date {
            font-size: 0.72rem;
            color: var(--text-secondary, #64748b);
            margin-top: 0.1rem;
        }
        body.dark-mode .sap-time { color: #f8fafc; }
        body.dark-mode .sap-date { color: #94a3b8; }
    }
    @media (max-width: 430px) {
        .top-navbar .page-title,
        #pageTitle {
            font-size: 0.92rem !important;
            line-height: 1.22 !important;
            word-break: normal !important;
            overflow-wrap: break-word !important;
            hyphens: none !important;
        }
    }
    .sinadas-mobile-clock-wrap,
    .sinadas-nav-datetime {
        display: none !important;
    }

        /* Tombol Kembali Lingkaran Universal (Light & Dark Mode) */
        .sinadas-circle-back {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 40px !important;
            height: 40px !important;
            min-width: 40px !important;
            min-height: 40px !important;
            padding: 0 !important;
            border-radius: 9999px !important;
            background: var(--card-background, #ffffff) !important;
            color: var(--text-primary, #1e293b) !important;
            border: 1.5px solid var(--border-color, #e2e8f0) !important;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06) !important;
            text-decoration: none !important;
            flex-shrink: 0 !important;
            cursor: pointer !important;
            transition: transform 0.16s ease, background-color 0.16s ease, border-color 0.16s ease, box-shadow 0.16s ease !important;
        }
        .sinadas-circle-back:hover {
            transform: translateX(-2px) !important;
            border-color: var(--primary-color, #2563eb) !important;
            color: var(--primary-color, #2563eb) !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.14) !important;
        }
        .sinadas-circle-back:active {
            transform: scale(0.95) !important;
        }
        .sinadas-circle-back:focus-visible {
            outline: 3px solid var(--primary-color, #2563eb) !important;
            outline-offset: 2px !important;
        }
        body.dark-mode .sinadas-circle-back {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35) !important;
        }
        body.dark-mode .sinadas-circle-back:hover {
            background: #273549 !important;
            border-color: #60a5fa !important;
            color: #60a5fa !important;
        }
    </style>
<script src="{{ asset('js/sinadas-select.js') }}?v={{ filemtime(public_path('js/sinadas-select.js')) }}"></script>
<style>
    /* ==================== DARK MODE POLISH: NOTIFICATION PANEL & USER MENU ==================== */
    body.dark-mode .notification-dropdown,
    body.dark-mode .notification-panel,
    body.dark-mode #notificationDropdown,
    body.dark-mode .user-dropdown-menu,
    body.dark-mode #userDropdown {
        background: #0f172a !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
        box-shadow: 0 16px 36px rgba(2, 6, 23, 0.65) !important;
    }
    body.dark-mode .notification-item,
    body.dark-mode .notification-dropdown li,
    body.dark-mode #notificationDropdown > div > div {
        background: #1e293b !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
    }
    body.dark-mode .notification-item strong,
    body.dark-mode .notification-title,
    body.dark-mode #notificationDropdown strong {
        color: #f8fafc !important;
    }
    body.dark-mode .notification-item p,
    body.dark-mode .notification-message,
    body.dark-mode #notificationDropdown p {
        color: #cbd5e1 !important;
    }
    body.dark-mode .user-dropdown-menu a,
    body.dark-mode #userDropdown a {
        color: #e2e8f0 !important;
    }
    body.dark-mode .user-dropdown-menu a:hover,
    body.dark-mode #userDropdown a:hover {
        background: #1e293b !important;
    }
    .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
    .ssf-mobile-date {
        display: none;
    }
    @media (max-width: 540px) {
        .ssf-mobile-date {
            display: block !important;
            font-weight: 600 !important;
            color: var(--text-primary, #334155) !important;
            margin-bottom: 0.2rem !important;
        }
        body.dark-mode .ssf-mobile-date {
            color: #cbd5e1 !important;
        }
    }
.sinadas-mobile-only-date { display: none !important; }
    .sinadas-mobile-date-bar {
        display: none;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-date-bar {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            font-size: 0.74rem !important;
            font-weight: 600 !important;
            color: var(--text-secondary, #64748b) !important;
            margin: -0.25rem 0 0.65rem !important;
            padding: 0 0.15rem !important;
        }
        body.dark-mode .sinadas-mobile-date-bar {
            color: #94a3b8 !important;
        }
    }
    .sinadas-mobile-clock-wrap {
        display: none;
        position: relative;
    }
    @media (max-width: 540px) {
        .sinadas-mobile-clock-wrap {
            display: inline-flex !important;
            align-items: center !important;
        }
        .sinadas-analog-btn {
            width: 38px !important;
            height: 38px !important;
            border-radius: 11px !important;
            background: var(--card-bg, #ffffff) !important;
            border: 1px solid var(--border-color, #e2e8f0) !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 0 !important;
            cursor: pointer !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
        }
        body.dark-mode .sinadas-analog-btn {
            background: #1e293b !important;
            border-color: #334155 !important;
        }
        .sinadas-analog-popover {
            position: absolute;
            top: calc(100% + 8px);
            right: -36px;
            background: var(--card-bg, #ffffff);
            border: 1px solid var(--border-color, #cbd5e1);
            border-radius: 10px;
            padding: 0.55rem 0.8rem;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.16);
            white-space: nowrap;
            z-index: 9999;
            display: none;
            text-align: right;
        }
        .sinadas-analog-popover.is-open {
            display: block;
        }
        body.dark-mode .sinadas-analog-popover {
            background: #1e293b;
            border-color: #334155;
        }
        .sap-time {
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--text-primary, #0f172a);
            font-variant-numeric: tabular-nums;
        }
        .sap-date {
            font-size: 0.72rem;
            color: var(--text-secondary, #64748b);
            margin-top: 0.1rem;
        }
        body.dark-mode .sap-time { color: #f8fafc; }
        body.dark-mode .sap-date { color: #94a3b8; }
    }
    @media (max-width: 430px) {
        .top-navbar .page-title,
        #pageTitle {
            font-size: 0.92rem !important;
            line-height: 1.22 !important;
            word-break: normal !important;
            overflow-wrap: break-word !important;
            hyphens: none !important;
        }
    }
    .sinadas-mobile-clock-wrap,
    .sinadas-nav-datetime {
        display: none !important;
    }

        /* Tombol Kembali Lingkaran Universal (Light & Dark Mode) */
        .sinadas-circle-back {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 40px !important;
            height: 40px !important;
            min-width: 40px !important;
            min-height: 40px !important;
            padding: 0 !important;
            border-radius: 9999px !important;
            background: var(--card-background, #ffffff) !important;
            color: var(--text-primary, #1e293b) !important;
            border: 1.5px solid var(--border-color, #e2e8f0) !important;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06) !important;
            text-decoration: none !important;
            flex-shrink: 0 !important;
            cursor: pointer !important;
            transition: transform 0.16s ease, background-color 0.16s ease, border-color 0.16s ease, box-shadow 0.16s ease !important;
        }
        .sinadas-circle-back:hover {
            transform: translateX(-2px) !important;
            border-color: var(--primary-color, #2563eb) !important;
            color: var(--primary-color, #2563eb) !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.14) !important;
        }
        .sinadas-circle-back:active {
            transform: scale(0.95) !important;
        }
        .sinadas-circle-back:focus-visible {
            outline: 3px solid var(--primary-color, #2563eb) !important;
            outline-offset: 2px !important;
        }
        body.dark-mode .sinadas-circle-back {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35) !important;
        }
        body.dark-mode .sinadas-circle-back:hover {
            background: #273549 !important;
            border-color: #60a5fa !important;
            color: #60a5fa !important;
        }
    </style>
<script>
(function () {
    function updateSplitFooterClock() {
        const clockEl = document.getElementById('navbarLiveClock');
        const dateEl = document.getElementById('navbarLiveDate');
        if (!clockEl && !dateEl) return;
        const now = new Date();
        if (clockEl) {
            clockEl.textContent = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        }
        const dateStr = now.toLocaleDateString('id-ID', { weekday: 'short', day: '2-digit', month: 'short', year: 'numeric' });
        if (dateEl) dateEl.textContent = dateStr;
        
    }
    updateSplitFooterClock();
    setInterval(updateSplitFooterClock, 1000);
})();
</script>
<script>
(function () {
    function tickAnalogClock() {
        const now = new Date();
        const sec = now.getSeconds();
        const min = now.getMinutes();
        const hr = now.getHours() % 12;

        const secDeg = sec * 6;
        const minDeg = min * 6 + sec * 0.1;
        const hrDeg = hr * 30 + min * 0.5;

        const hEl = document.getElementById('clkHourHand');
        const mEl = document.getElementById('clkMinHand');
        const sEl = document.getElementById('clkSecHand');
        if (hEl) hEl.setAttribute('transform', 'rotate(' + hrDeg + ' 18 18)');
        if (mEl) mEl.setAttribute('transform', 'rotate(' + minDeg + ' 18 18)');
        if (sEl) sEl.setAttribute('transform', 'rotate(' + secDeg + ' 18 18)');

        const digTime = document.getElementById('sapDigitalTime');
        const digDate = document.getElementById('sapDigitalDate');
        if (digTime) digTime.textContent = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }) + ' WIB';
        if (digDate) digDate.textContent = now.toLocaleDateString('id-ID', { weekday: 'long', day: '2-digit', month: 'short', year: 'numeric' });
    }
    tickAnalogClock();
    setInterval(tickAnalogClock, 1000);

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('#sinadasAnalogClockBtn');
        const pop = document.getElementById('sinadasAnalogPopover');
        if (!pop) return;
        if (btn) {
            e.stopPropagation();
            pop.classList.toggle('is-open');
        } else if (!e.target.closest('#sinadasAnalogPopover')) {
            pop.classList.remove('is-open');
        }
    });
})();
</script>
</body>

</html>

<style>
    /* Brand SINADAS (Playfair Display Italic 900) & Subjudul identik dengan Halaman Login */
    .sinadas-brand-wrap {
        display: flex !important;
        flex-direction: column !important;
        min-width: 0 !important;
        line-height: 1.2 !important;
    }
    .sinadas-brand-title,
    .sinadas-sidebar-brand strong {
        font-family: 'Playfair Display', Georgia, serif !important;
        font-weight: 900 !important;
        font-style: italic !important;
        font-size: 1.28rem !important;
        line-height: 1.08 !important;
        letter-spacing: -0.02em !important;
        color: #0067B1 !important;
        background: linear-gradient(135deg, #0067B1 0%, #1d4ed8 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .sinadas-brand-sub,
    .sinadas-sidebar-subtitle {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
        font-size: 0.66rem !important;
        font-weight: 500 !important;
        line-height: 1.28 !important;
        letter-spacing: 0.01em !important;
        color: #6b7280 !important;
        white-space: normal !important;
        margin-top: 2px !important;
    }
    body.dark-mode .sinadas-brand-title,
    body.dark-mode .sinadas-sidebar-brand strong {
        background: none !important;
        -webkit-text-fill-color: #60a5fa !important;
        color: #60a5fa !important;
    }
    body.dark-mode .sinadas-brand-sub,
    body.dark-mode .sinadas-sidebar-subtitle {
        color: #94a3b8 !important;
    }
    .sidebar:not(.collapsed) .sidebar-header {
        height: auto !important;
        min-height: 68px !important;
        padding: 12px 14px !important;
        justify-content: flex-start !important;
    }
    @media (min-width: 1024px) {
        .sidebar.collapsed .sinadas-brand-wrap {
            display: none !important;
        }
    }
    @media (max-width: 1023px) {
        .sinadas-brand-wrap {
            display: flex !important;
        }
    }

    /* Standarisasi Ukuran Font & Ikon untuk Setiap Modul di Sidebar (Desktop & Mobile) */
    .sidebar-nav .nav-link {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
        font-size: 0.875rem !important;
        font-weight: 500 !important;
        line-height: 1.4 !important;
        letter-spacing: -0.005em !important;
        padding: 0.65rem 1rem !important;
        gap: 0.75rem !important;
    }
    .sidebar-nav .nav-link.active {
        font-weight: 600 !important;
    }
    .sidebar-nav .nav-link svg {
        width: 18px !important;
        height: 18px !important;
        min-width: 18px !important;
        stroke-width: 1.85 !important;
        flex-shrink: 0 !important;
    }
    .sidebar-nav .nav-link span {
        font-size: 0.875rem !important;
        line-height: 1.4 !important;
        white-space: nowrap !important;
    }
    /* Penyelarasan Tipografi & Gaya Ikon Navbar dengan Halaman Login (Inter + Line Icons) */
    body, .navbar, .sidebar, .main-content {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
    }
    .navbar {
        padding-inline: 1rem !important;
        gap: 0.5rem !important;
    }
    .navbar-left {
        display: flex !important;
        align-items: center !important;
        gap: 0.65rem !important;
        min-width: 0 !important;
    }
    .menu-toggle {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 38px !important;
        height: 38px !important;
        border-radius: 10px !important;
        border: 1px solid #e5e7eb !important;
        background: #fafbfc !important;
        color: #1a1a1a !important;
        padding: 0 !important;
        flex-shrink: 0 !important;
    }
    .menu-toggle svg {
        width: 19px !important;
        height: 19px !important;
        stroke-width: 1.8 !important;
    }
    .navbar-brand {
        font-family: 'Inter', sans-serif !important;
        font-size: 0.98rem !important;
        font-weight: 600 !important;
        letter-spacing: -0.015em !important;
        color: #1a1a1a !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
    }
    .navbar-nav {
        display: flex !important;
        align-items: center !important;
        gap: 0.45rem !important;
        flex-shrink: 0 !important;
    }
    .notification-menu summary::-webkit-details-marker { display: none; }
    .notification-bell,
    #darkModeBtn {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 38px !important;
        height: 38px !important;
        min-width: 38px !important;
        min-height: 38px !important;
        padding: 0 !important;
        border-radius: 10px !important;
        border: 1px solid #e5e7eb !important;
        background: #fafbfc !important;
        color: #1a1a1a !important;
        box-shadow: none !important;
        cursor: pointer !important;
        list-style: none !important;
        position: relative !important;
        transition: background-color 0.15s ease, border-color 0.15s ease !important;
    }
    .notification-bell:hover,
    #darkModeBtn:hover,
    .menu-toggle:hover {
        background: #ffffff !important;
        border-color: #cbd5e1 !important;
        color: #0067B1 !important;
    }
    .notification-count {
        position: absolute !important;
        top: -4px !important;
        right: -4px !important;
        min-width: 17px !important;
        height: 17px !important;
        padding: 0 4px !important;
        border-radius: 999px !important;
        background: #0067B1 !important;
        color: #ffffff !important;
        font-size: 0.65rem !important;
        font-weight: 600 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
    }
    .sinadas-profile-trigger {
        min-height: 38px !important;
        height: 38px !important;
        padding: 3px 9px 3px 4px !important;
        margin-right: 0 !important;
        border: 1px solid #e5e7eb !important;
        background: #fafbfc !important;
        color: #1a1a1a !important;
    }
    .sinadas-profile-trigger .profile-img {
        width: 28px !important;
        height: 28px !important;
    }
    .sinadas-profile-text span#currentUser {
        font-size: 0.82rem !important;
        font-weight: 600 !important;
        color: #1a1a1a !important;
    }
    .sinadas-profile-text span#userRole {
        font-size: 0.7rem !important;
        font-weight: 500 !important;
        color: #6b7280 !important;
    }
    .navbar-nav form[action*="logout"] button,
    .navbar-nav .logout-btn,
    .navbar-nav a[href*="logout"] {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        height: 38px !important;
        min-height: 38px !important;
        padding: 0 0.75rem !important;
        border-radius: 10px !important;
        border: 1px solid #e5e7eb !important;
        background: #fafbfc !important;
        color: #1a1a1a !important;
        font-family: 'Inter', sans-serif !important;
        font-size: 0.82rem !important;
        font-weight: 500 !important;
        letter-spacing: -0.01em !important;
        box-shadow: none !important;
        text-decoration: none !important;
    }
    .navbar-nav form[action*="logout"] button:hover {
        background: #fef2f2 !important;
        border-color: #fecaca !important;
        color: #b42318 !important;
    }

    body.dark-mode .menu-toggle,
    body.dark-mode .notification-bell,
    body.dark-mode #darkModeBtn,
    body.dark-mode .sinadas-profile-trigger,
    body.dark-mode .navbar-nav form[action*="logout"] button {
        background: rgba(30, 41, 59, 0.9) !important;
        border-color: rgba(148, 163, 184, 0.25) !important;
        color: #f8fafc !important;
    }
    body.dark-mode .navbar-brand,
    body.dark-mode .sinadas-profile-text span#currentUser {
        color: #f8fafc !important;
    }
    body.dark-mode .sinadas-profile-text span#userRole {
        color: #94a3b8 !important;
    }

    @media (max-width: 480px) {
        .navbar {
            padding-inline: 0.65rem !important;
        }
        .navbar-brand {
            font-size: 0.92rem !important;
        }
        .navbar-nav {
            gap: 0.35rem !important;
        }
        .navbar-nav form[action*="logout"] button {
            padding: 0 0.55rem !important;
            font-size: 0.78rem !important;
        }
    }
    @media (max-width: 420px) {
        .navbar-nav form[action*="logout"] button span {
            display: none !important;
        }
        .navbar-nav form[action*="logout"] button {
            width: 38px !important;
            padding: 0 !important;
        }
    }
    /* Signifier & Affordance Tombol Profil Navbar (Desktop & Mobile) */
    .user-profile-menu summary::-webkit-details-marker { display: none; }
    .sinadas-profile-trigger {
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
        min-height: 44px !important;
        min-width: 44px !important;
        padding: 4px 10px 4px 5px !important;
        margin-right: 4px !important;
        border-radius: 999px !important;
        border: 1px solid var(--border-color, #cbd5e1) !important;
        background: var(--surface-muted, #f8fafc) !important;
        color: var(--text-primary, #0f172a) !important;
        cursor: pointer !important;
        list-style: none !important;
        user-select: none;
        transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.12s ease !important;
    }
    .sinadas-profile-trigger:hover {
        background: rgba(37, 99, 235, 0.08) !important;
        border-color: #93c5fd !important;
    }
    .sinadas-profile-trigger:active {
        transform: scale(0.97) !important;
    }
    .sinadas-profile-trigger:focus-visible {
        outline: 2px solid #2563eb !important;
        outline-offset: 2px !important;
    }
    .user-profile-menu[open] .sinadas-profile-trigger {
        background: rgba(37, 99, 235, 0.1) !important;
        border-color: #2563eb !important;
    }
    .sinadas-profile-trigger .profile-img {
        width: 34px !important;
        height: 34px !important;
        border-radius: 50% !important;
        object-fit: cover !important;
        border: 1.5px solid rgba(37, 99, 235, 0.28) !important;
        flex-shrink: 0 !important;
    }
    .sinadas-profile-chevron {
        color: #64748b;
        flex-shrink: 0;
        transition: transform 0.18s ease !important;
    }
    .user-profile-menu[open] .sinadas-profile-chevron {
        transform: rotate(180deg);
        color: #2563eb;
    }
    .sinadas-profile-dropdown {
        position: absolute;
        right: 0;
        top: calc(100% + 8px);
        z-index: 1200;
        min-width: 230px;
        padding: 0.65rem;
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #cbd5e1);
        border-radius: 12px;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.18);
    }
    .sinadas-profile-dropdown-head {
        padding: 4px 6px 8px;
        margin-bottom: 6px;
        border-bottom: 1px solid var(--border-color, #e2e8f0);
    }
    .sinadas-profile-dropdown-head strong {
        display: block;
        font-size: 0.88rem;
        color: var(--text-primary, #0f172a);
    }
    .sinadas-profile-dropdown-head span {
        display: block;
        font-size: 0.76rem;
        color: #64748b;
    }
    body.dark-mode .sinadas-profile-trigger {
        background: rgba(30, 41, 59, 0.9) !important;
        border-color: rgba(148, 163, 184, 0.28) !important;
        color: #f8fafc !important;
    }
    body.dark-mode .sinadas-profile-trigger:hover,
    body.dark-mode .user-profile-menu[open] .sinadas-profile-trigger {
        background: rgba(59, 130, 246, 0.18) !important;
        border-color: #60a5fa !important;
    }
    body.dark-mode .sinadas-profile-chevron { color: #cbd5e1; }
    body.dark-mode .sinadas-profile-dropdown {
        background: var(--card-bg, #1e293b);
        border-color: rgba(148, 163, 184, 0.25);
    }
    body.dark-mode .sinadas-profile-dropdown-head strong { color: #f8fafc; }
    body.dark-mode .sinadas-profile-dropdown-head span { color: #94a3b8; }
    /* Back-to-Top Kontekstual */
    .sinadas-btt {
        position: fixed;
        right: max(20px, env(safe-area-inset-right, 0px));
        bottom: calc(20px + env(safe-area-inset-bottom, 0px));
        z-index: 940;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        border: 1px solid var(--border-color, #cbd5e1);
        background: var(--card-bg, #ffffff);
        color: var(--text-primary, #0f172a);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.16);
        cursor: pointer;
        opacity: 0;
        pointer-events: none;
        transform: translateY(12px);
        transition: opacity 0.2s ease, transform 0.2s ease;
    }
    .sinadas-btt.is-visible {
        opacity: 1;
        pointer-events: auto;
        transform: translateY(0);
    }
    .sinadas-btt:active { transform: scale(0.94); }
    body.dark-mode .sinadas-btt {
        background: var(--card-bg, #1e293b);
        color: #f8fafc;
        border-color: rgba(148, 163, 184, 0.25);
    }

    /* EasyTouch Global untuk halaman daftar selain assets-inv (menyamai gaya asli assets-inv) */
    .sinadas-et-btn {
        position: fixed;
        right: 20px;
        bottom: calc(82px + env(safe-area-inset-bottom, 0px));
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 24px rgba(37, 99, 235, 0.38);
        z-index: 945;
        cursor: grab;
        user-select: none;
        touch-action: none;
        transition: opacity 0.35s ease, transform 0.35s ease, box-shadow 0.2s ease;
    }
    .sinadas-et-btn img {
        width: 30px;
        height: 30px;
        object-fit: contain;
        pointer-events: none;
    }
    .sinadas-et-btn.faded {
        opacity: 0.42;
    }
    .sinadas-et-btn.faded.snap-right {
        transform: translateX(34%);
    }
    .sinadas-et-btn.faded.snap-left {
        transform: translateX(-34%);
    }
    .sinadas-et-btn:hover,
    .sinadas-et-btn:focus-visible {
        opacity: 1 !important;
        transform: translateX(0) !important;
    }
    .sinadas-et-menu {
        position: fixed;
        right: 20px;
        bottom: calc(144px + env(safe-area-inset-bottom, 0px));
        z-index: 946;
        min-width: 195px;
        padding: 6px;
        border-radius: 12px;
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.22);
        display: none;
        flex-direction: column;
        gap: 4px;
    }
    .sinadas-et-menu.active { display: flex; }
    .sinadas-et-menu.snap-left { right: auto; left: 20px; }
    .sinadas-et-item {
        display: flex;
        align-items: center;
        gap: 10px;
        min-height: 44px;
        padding: 8px 12px;
        border-radius: 8px;
        border: none;
        background: transparent;
        color: var(--text-primary, #0f172a);
        font: inherit;
        font-size: 0.875rem;
        cursor: pointer;
        text-align: left;
    }
    .sinadas-et-item:hover { background: rgba(37, 99, 235, 0.08); }
    body.dark-mode .sinadas-et-menu {
        background: var(--card-bg, #1e293b);
        border-color: rgba(148, 163, 184, 0.2);
    }
    body.dark-mode .sinadas-et-item { color: #f1f5f9; }

    /* Mobile-only (< 769px): Navbar Profile Chip, Sidebar Safe-Area & Compact Filter Sheet */
    .sidebar-mobile-profile,
    .sinadas-m-bar,
    .sinadas-m-backdrop,
    .sinadas-m-sheet { display: none !important; }

    /* Custom Select List di dalam Bottom Sheet Mobile agar tidak pernah meluber keluar tepi layar */
    .sinadas-m-custom-select {
        border: 1px solid var(--border-color, #cbd5e1);
        border-radius: 10px;
        overflow: hidden;
        background: var(--card-bg, #ffffff);
    }
    .sinadas-m-custom-label {
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #64748b;
        margin-bottom: 4px;
        display: block;
    }
    .sinadas-m-custom-options {
        max-height: 175px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
    }
    .sinadas-m-opt {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        min-height: 42px;
        padding: 8px 12px;
        border: none;
        border-bottom: 1px solid rgba(148, 163, 184, 0.16);
        background: transparent;
        color: var(--text-primary, #0f172a);
        font: inherit;
        font-size: 0.85rem;
        text-align: left;
        line-height: 1.35;
        word-break: break-word;
        cursor: pointer;
    }
    .sinadas-m-opt:last-child { border-bottom: none; }
    .sinadas-m-opt.is-selected {
        background: rgba(37, 99, 235, 0.12);
        color: #1d4ed8;
        font-weight: 600;
    }
    body.dark-mode .sinadas-m-custom-select {
        background: #0f172a;
        border-color: rgba(148, 163, 184, 0.25);
    }
    body.dark-mode .sinadas-m-opt { color: #f1f5f9; }
    body.dark-mode .sinadas-m-opt.is-selected {
        background: rgba(59, 130, 246, 0.22);
        color: #93c5fd;
    }

    @media (max-width: 768px) {
        .user-profile-menu .sinadas-profile-trigger {
            padding: 4px 8px 4px 4px !important;
            gap: 4px !important;
        }
        .user-profile-menu .sinadas-profile-text {
            display: none !important;
        }
        .sidebar {
            height: 100dvh !important;
            max-height: 100dvh !important;
            overflow-y: auto !important;
            overscroll-behavior: contain;
            padding-top: env(safe-area-inset-top, 0px);
            padding-bottom: calc(16px + env(safe-area-inset-bottom, 0px));
        }
        .sidebar .nav-link,
        .sidebar.collapsed .nav-link {
            justify-content: flex-start !important;
            text-align: left !important;
            padding-left: 1.25rem !important;
            padding-right: 1.25rem !important;
            min-height: 44px;
            margin-block: 3px;
        }
        .sidebar .nav-link span,
        .sidebar.collapsed .nav-link span {
            text-align: left !important;
            transform: none !important;
        }
        .sidebar-mobile-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 8px 12px 4px;
            padding: 10px 12px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.08);
            color: #f8fafc;
            font-size: 0.82rem;
        }
        .sidebar-mobile-profile img {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
        }
        .sidebar-mobile-profile-meta {
            min-width: 0;
            flex: 1;
        }
        .sidebar-mobile-profile-meta strong {
            display: block;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            font-size: 0.88rem;
        }
        .sidebar-mobile-profile-meta span {
            display: block;
            opacity: 0.82;
            font-size: 0.75rem;
        }

        /* Compact Sticky Search & Filter Bar di Mobile */
        .sinadas-m-bar {
            display: flex !important;
            position: sticky;
            top: var(--sinadas-navbar-h, 64px);
            z-index: 900;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 10px;
            background: var(--card-bg, #ffffff);
            border-bottom: 1px solid var(--border-color, #e2e8f0);
            box-shadow: 0 4px 10px -4px rgba(15, 23, 42, 0.1);
        }
        body.dark-mode .sinadas-m-bar {
            background: var(--card-bg, #1e293b);
            border-bottom-color: rgba(148, 163, 184, 0.18);
        }
        body.dark-mode .sinadas-m-search-wrap span { color: #f8fafc !important; }
        .sinadas-m-search-wrap {
            flex: 1;
            min-width: 0;
        }
        .sinadas-m-search-wrap input {
            width: 100% !important;
            min-height: 44px !important;
            font-size: 16px !important;
        }
        .sinadas-m-filter-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-width: 44px;
            min-height: 44px;
            padding: 0 12px;
            border-radius: 8px;
            border: 1px solid var(--border-color, #cbd5e1);
            background: var(--card-bg, #ffffff);
            color: var(--text-primary, #0f172a);
            font-weight: 600;
            font-size: 0.875rem;
            cursor: pointer;
            flex-shrink: 0;
        }
        body.dark-mode .sinadas-m-filter-btn {
            background: #0f172a;
            color: #f8fafc;
            border-color: rgba(148, 163, 184, 0.25);
        }
        .sinadas-m-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 20px;
            height: 20px;
            padding: 0 5px;
            border-radius: 999px;
            background: #2563eb;
            color: #fff;
            font-size: 0.72rem;
        }
        .sinadas-m-backdrop {
            position: fixed;
            inset: 0;
            z-index: 1040;
            background: rgba(15, 23, 42, 0.5);
            display: none;
        }
        .sinadas-m-backdrop.open { display: block !important; }
        .sinadas-m-sheet {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 1050;
            width: 100%;
            max-width: 100vw;
            box-sizing: border-box;
            max-height: 80dvh;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 16px 16px calc(18px + env(safe-area-inset-bottom, 0px));
            border-radius: 18px 18px 0 0;
            background: var(--card-bg, #ffffff);
            color: var(--text-primary, #0f172a);
            box-shadow: 0 -10px 30px rgba(15, 23, 42, 0.25);
            display: none;
            flex-direction: column;
            gap: 12px;
        }
        .sinadas-m-sheet.open { display: flex !important; }
        body.dark-mode .sinadas-m-sheet {
            background: var(--card-bg, #1e293b);
            color: #f8fafc;
        }
        .sinadas-m-sheet-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border-color, #e2e8f0);
            padding-bottom: 10px;
        }
        .sinadas-m-sheet-body {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .sinadas-m-sheet-body {
            width: 100%;
            max-width: 100%;
            min-width: 0;
        }
        .sinadas-m-sheet-body input {
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            box-sizing: border-box !important;
            min-height: 44px !important;
            font-size: 15px !important;
            padding-right: 2rem !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            white-space: nowrap !important;
        }
        .sinadas-m-sheet-foot {
            display: flex;
            gap: 8px;
            justify-content: flex-end;
            padding-top: 8px;
        }
        .sinadas-m-sheet-foot .btn {
            min-height: 44px;
            flex: 1;
        }

        /* Ruang aman bawah daftar agar baris terakhir & pagination tidak tertutup tombol mengambang */
        .data-table-container {
            padding-bottom: 110px !important;
        }
    }

    .sinadas-sidebar-close-btn,
    .sinadas-sidebar-backdrop {
        display: none;
    }

    @media (max-width: 768px) {
        .sidebar-header {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 8px !important;
        }
        .sinadas-sidebar-close-btn {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            min-width: 44px !important;
            min-height: 44px !important;
            border-radius: 10px !important;
            border: 1px solid rgba(255, 255, 255, 0.22) !important;
            background: rgba(255, 255, 255, 0.1) !important;
            color: #ffffff !important;
            font-size: 1.45rem !important;
            line-height: 1 !important;
            cursor: pointer !important;
            flex-shrink: 0 !important;
        }
        .sinadas-sidebar-close-btn:active {
            transform: scale(0.94);
            background: rgba(255, 255, 255, 0.2) !important;
        }
        .sinadas-sidebar-backdrop {
            position: fixed;
            inset: 0;
            z-index: 995;
            background: rgba(15, 23, 42, 0.52);
            backdrop-filter: blur(1px);
            display: none;
        }
        .sinadas-sidebar-backdrop.is-open {
            display: block !important;
        }
        .sidebar {
            z-index: 1005 !important;
        }
    }
    .sinadas-sidebar-close-btn,
    .sinadas-sidebar-backdrop {
        display: none;
    }

    @media (max-width: 768px) {
        .sidebar-header {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 8px !important;
        }
        .sinadas-sidebar-close-btn {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            min-width: 44px !important;
            min-height: 44px !important;
            border-radius: 10px !important;
            border: 1px solid rgba(255, 255, 255, 0.22) !important;
            background: rgba(255, 255, 255, 0.1) !important;
            color: #ffffff !important;
            font-size: 1.45rem !important;
            line-height: 1 !important;
            cursor: pointer !important;
            flex-shrink: 0 !important;
        }
        .sinadas-sidebar-close-btn:active {
            transform: scale(0.94);
            background: rgba(255, 255, 255, 0.2) !important;
        }
        .sinadas-sidebar-backdrop {
            position: fixed;
            inset: 0;
            z-index: 995;
            background: rgba(15, 23, 42, 0.52);
            backdrop-filter: blur(1px);
            display: none;
        }
        .sinadas-sidebar-backdrop.is-open {
            display: block !important;
        }
        .sidebar {
            z-index: 1005 !important;
        }
    }
    .sinadas-sidebar-close-btn,
    .sinadas-sidebar-backdrop {
        display: none;
    }

    @media (max-width: 768px) {
        .sidebar-header {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 8px !important;
        }
        .sinadas-sidebar-close-btn {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            min-width: 44px !important;
            min-height: 44px !important;
            border-radius: 10px !important;
            border: 1px solid rgba(255, 255, 255, 0.22) !important;
            background: rgba(255, 255, 255, 0.1) !important;
            color: #ffffff !important;
            font-size: 1.45rem !important;
            line-height: 1 !important;
            cursor: pointer !important;
            flex-shrink: 0 !important;
        }
        .sinadas-sidebar-close-btn:active {
            transform: scale(0.94);
            background: rgba(255, 255, 255, 0.2) !important;
        }
        .sinadas-sidebar-backdrop {
            position: fixed;
            inset: 0;
            z-index: 995;
            background: rgba(15, 23, 42, 0.52);
            backdrop-filter: blur(1px);
            display: none;
        }
        .sinadas-sidebar-backdrop.is-open {
            display: block !important;
        }
        .sidebar {
            z-index: 1005 !important;
        }
    }
    .sinadas-sidebar-close-btn {
        display: none;
    }

    @media (max-width: 768px) {
        .sidebar {
            z-index: 1005 !important;
        }
        #overlay.active,
        .overlay.active {
            display: block !important;
            position: fixed !important;
            inset: 0 !important;
            z-index: 998 !important;
            background: rgba(15, 23, 42, 0.55) !important;
            backdrop-filter: blur(1px);
            opacity: 1 !important;
            visibility: visible !important;
            pointer-events: auto !important;
        }
        .sidebar-header {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 10px !important;
            height: auto !important;
            min-height: 68px !important;
            padding: 14px 14px !important;
        }
        .sidebar-header .logo {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            min-width: 0 !important;
            flex: 1 !important;
        }
        .sinadas-brand-wrap {
            display: flex !important;
        }
        .sidebar-header .logo-img {
            display: block !important;
            width: 36px !important;
            height: 36px !important;
            border-radius: 8px !important;
            flex-shrink: 0 !important;
        }
        .sinadas-sidebar-brand {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .sinadas-sidebar-brand strong {
            font-size: 0.92rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            color: var(--text-primary, #0f172a);
            line-height: 1.2;
        }
        .sinadas-sidebar-subtitle {
            display: block !important;
            font-size: 0.68rem !important;
            font-weight: 500 !important;
            line-height: 1.3 !important;
            color: #64748b !important;
            margin-top: 2px !important;
            white-space: normal !important;
        }
        body.dark-mode .sinadas-sidebar-brand strong { color: #f8fafc; }
        body.dark-mode .sinadas-sidebar-subtitle { color: #94a3b8 !important; }
        .sinadas-sidebar-close-btn {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 38px !important;
            height: 38px !important;
            border-radius: 50% !important;
            border: none !important;
            background: transparent !important;
            color: #64748b !important;
            cursor: pointer !important;
            flex-shrink: 0 !important;
            transition: background-color 0.15s ease, color 0.15s ease !important;
        }
        .sinadas-sidebar-close-btn:hover,
        .sinadas-sidebar-close-btn:active {
            background: rgba(148, 163, 184, 0.16) !important;
            color: var(--text-primary, #0f172a) !important;
        }
        body.dark-mode .sinadas-sidebar-close-btn {
            color: #94a3b8 !important;
        }
        body.dark-mode .sinadas-sidebar-close-btn:hover {
            background: rgba(148, 163, 184, 0.18) !important;
            color: #f8fafc !important;
        }
        body.dark-mode .sinadas-sidebar-close-btn {
            background: rgba(30, 41, 59, 0.92) !important;
            border-color: rgba(148, 163, 184, 0.3) !important;
            color: #f8fafc !important;
        }
        .sinadas-sidebar-close-btn:active {
            transform: scale(0.94);
        }
    }
    @media print {
        .sinadas-btt, .sinadas-et-btn, .sinadas-et-menu, .sinadas-m-bar, .sinadas-m-backdrop, .sinadas-m-sheet {
            display: none !important;
        }
    }
</style>

<button type="button" id="sinadasBackToTop" class="sinadas-btt" aria-label="Kembali ke atas" title="Kembali ke atas">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5"/><path d="m5 12 7-7 7 7"/></svg>
</button>

@if (request()->routeIs('qrcodes.index', 'borrowings.index', 'maintenances.index', 'requests.index', 'users.index', 'activity-logs.index'))
    <div id="sinadasGlobalEtBtn" class="sinadas-et-btn snap-right" role="button" tabindex="0" aria-label="EasyTouch Menu Cepat" title="Menu Cepat (Bisa Digeser)">
        <img src="{{ asset('assets/logo-stti.png') }}" alt="">
    </div>
    <div id="sinadasGlobalEtMenu" class="sinadas-et-menu" role="menu"></div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Contextual Back-to-Top (hanya aktif jika halaman belum memiliki tombol 'Ke Atas' / 'Kembali ke Atas' bawaan)
    const nativeTopBtns = [...document.querySelectorAll('button, a')].filter(
        el => el.id !== 'sinadasBackToTop' && /^(kembali\s+ke\s+atas|ke\s+atas)$/i.test((el.textContent || '').trim())
    );
    const hasNativeTopBtn = nativeTopBtns.length > 0;
    // Jika halaman punya lebih dari 1 tombol bawaan (misal 'Kembali ke Atas' + 'Ke Atas' di /activity-logs), sisakan 1 saja
    if (nativeTopBtns.length > 1) {
        nativeTopBtns.slice(1).forEach(el => { el.style.display = 'none'; });
    }

    const btt = document.getElementById('sinadasBackToTop');
    if (btt) {
        if (hasNativeTopBtn) {
            btt.style.display = 'none';
        } else {
            const toggleBtt = () => btt.classList.toggle('is-visible', window.scrollY > 320);
            toggleBtt();
            window.addEventListener('scroll', toggleBtt, { passive: true });
            btt.addEventListener('click', () => {
                const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });
            });
        }
    }

    // 2. EasyTouch Global (Draggable + Snap Left/Right + Auto-Fade 3 detik seperti di assets-inv)
    const etBtn = document.getElementById('sinadasGlobalEtBtn');
    const etMenu = document.getElementById('sinadasGlobalEtMenu');
    if (etBtn && etMenu) {
        const addEtItem = (icon, label, fn) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'sinadas-et-item';
            btn.innerHTML = `<span aria-hidden="true">${icon}</span><span>${label}</span>`;
            btn.addEventListener('click', () => {
                etMenu.classList.remove('active');
                fn();
            });
            etMenu.appendChild(btn);
        };

        // Deteksi tombol aksi yang benar-benar ada di halaman (kecuali tombol Cari/Reset)
        const createEl = [...document.querySelectorAll('.data-table-container .table-header a.btn-primary, .data-table-container .table-header button.btn-primary')]
            .find(el => /tambah|buat|ajukan|\+/i.test(el.textContent || '') && !/cari|filter|reset/i.test(el.textContent || ''));
        if (createEl) {
            addEtItem('➕', createEl.textContent.trim().replace(/^\+\s*/, ''), () => {
                if (createEl.tagName === 'A' && createEl.href) window.location.assign(createEl.href);
                else createEl.click();
            });
        }

        const exportEl = [...document.querySelectorAll('.data-table-container .table-header a[href]')]
            .find(el => /export|pdf|excel|cetak/i.test(`${el.textContent} ${el.href}`));
        if (exportEl) {
            addEtItem('📥', exportEl.textContent.trim() || 'Ekspor / Cetak', () => window.location.assign(exportEl.href));
        }

        addEtItem('⬆️', 'Kembali ke Atas', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

        let isDragging = false, hasDragged = false, startX = 0, startY = 0, initLeft = 0, initTop = 0;
        let fadeTimer = setTimeout(() => etBtn.classList.add('faded'), 3000);
        const resetFade = () => {
            etBtn.classList.remove('faded');
            clearTimeout(fadeTimer);
            fadeTimer = setTimeout(() => {
                if (!etMenu.classList.contains('active')) etBtn.classList.add('faded');
            }, 3000);
        };

        etBtn.addEventListener('pointerdown', (e) => {
            isDragging = true;
            hasDragged = false;
            resetFade();
            etBtn.style.cursor = 'grabbing';
            const rect = etBtn.getBoundingClientRect();
            startX = e.clientX;
            startY = e.clientY;
            initLeft = rect.left;
            initTop = rect.top;
            etBtn.classList.remove('snap-left', 'snap-right');
            etBtn.style.right = 'auto';
            etBtn.style.bottom = 'auto';
            etBtn.style.left = `${initLeft}px`;
            etBtn.style.top = `${initTop}px`;
            etBtn.setPointerCapture(e.pointerId);
        });

        etBtn.addEventListener('pointermove', (e) => {
            if (!isDragging) return;
            const dx = e.clientX - startX;
            const dy = e.clientY - startY;
            if (Math.abs(dx) > 5 || Math.abs(dy) > 5) hasDragged = true;
            if (!hasDragged) return;
            const newLeft = Math.max(0, Math.min(initLeft + dx, window.innerWidth - etBtn.offsetWidth));
            const newTop = Math.max(0, Math.min(initTop + dy, window.innerHeight - etBtn.offsetHeight));
            etBtn.style.left = `${newLeft}px`;
            etBtn.style.top = `${newTop}px`;
        });

        etBtn.addEventListener('pointerup', (e) => {
            if (!isDragging) return;
            isDragging = false;
            etBtn.style.cursor = 'grab';
            try { etBtn.releasePointerCapture(e.pointerId); } catch (_) {}
            if (!hasDragged) {
                etMenu.classList.toggle('active');
                resetFade();
                return;
            }
            const center = etBtn.getBoundingClientRect().left + (etBtn.offsetWidth / 2);
            if (center < window.innerWidth / 2) {
                etBtn.style.left = '20px';
                etBtn.style.right = 'auto';
                etBtn.classList.add('snap-left');
                etMenu.classList.add('snap-left');
            } else {
                etBtn.style.left = 'auto';
                etBtn.style.right = '20px';
                etBtn.classList.add('snap-right');
                etMenu.classList.remove('snap-left');
            }
            resetFade();
        });

        document.addEventListener('click', (e) => {
            if (etMenu.classList.contains('active') && !etMenu.contains(e.target) && !etBtn.contains(e.target)) {
                etMenu.classList.remove('active');
                resetFade();
            }
        });
    }

    // 3. Mobile-Only (< 769px): Compact Sticky Search + Bottom Sheet Filter Drawer (tanpa menyentuh DOM Desktop)
    const isListPage = ['/assets-inv', '/qrcodes', '/borrowings', '/maintenances', '/requests', '/users', '/activity-logs'].includes(window.location.pathname);
    if (window.innerWidth <= 768 && isListPage) {
        const container = document.querySelector('.data-table-container');
        if (container) {
            const searchInput = [...container.querySelectorAll('input[type="text"], input[type="search"]')]
                .find(el => /cari|search/i.test(`${el.placeholder} ${el.name} ${el.id}`));
            const filterControls = [...container.querySelectorAll('select, input[type="date"]')]
                .filter(el => !el.closest('table, .modal, nav'));

            if (searchInput || filterControls.length > 0) {
                const bar = document.createElement('div');
                bar.className = 'sinadas-m-bar';

                const searchWrap = document.createElement('div');
                searchWrap.className = 'sinadas-m-search-wrap';
                const origParent = searchInput ? searchInput.parentElement : null;
                if (searchInput) {
                    searchWrap.appendChild(searchInput);
                    if (origParent && origParent.children.length === 0) origParent.style.display = 'none';
                } else {
                    searchWrap.innerHTML = '<span style="font-size:0.875rem;font-weight:600;color:var(--text-primary,#0f172a);padding-left:4px;">Filter &amp; Saring Data</span>';
                }
                bar.appendChild(searchWrap);

                if (filterControls.length > 0) {
                    const activeCount = filterControls.filter(c => c.value && !['per_page', 'view', 'module'].includes(c.name)).length;
                    const filterBtn = document.createElement('button');
                    filterBtn.type = 'button';
                    filterBtn.className = 'sinadas-m-filter-btn';
                    filterBtn.innerHTML = `<span>Filter</span>${activeCount > 0 ? `<span class="sinadas-m-badge">${activeCount}</span>` : ''}`;
                    bar.appendChild(filterBtn);

                    const backdrop = document.createElement('div');
                    backdrop.className = 'sinadas-m-backdrop';
                    const sheet = document.createElement('div');
                    sheet.className = 'sinadas-m-sheet';
                    sheet.innerHTML = `<div class="sinadas-m-sheet-head"><strong>Filter Data</strong><button type="button" class="btn btn-secondary sinadas-m-close" style="min-height:36px;padding:0 12px;">Tutup</button></div>`;

                    const body = document.createElement('div');
                    body.className = 'sinadas-m-sheet-body';
                    const form = filterControls[0].closest('form[method="GET"]');
                    if (form) {
                        form.style.display = 'none';
                    }
                    filterControls.forEach(ctrl => {
                        if (ctrl.getAttribute('onchange')) ctrl.dataset.origOnchange = ctrl.getAttribute('onchange');
                        ctrl.removeAttribute('onchange');
                        if (ctrl.tagName === 'SELECT') {
                            ctrl.hidden = true;
                            ctrl.style.setProperty('display', 'none', 'important');
                            body.appendChild(ctrl);

                            const wrapper = document.createElement('div');
                            const firstOpt = ctrl.options[0]?.text || 'Pilih Filter';
                            wrapper.innerHTML = `<span class="sinadas-m-custom-label">${firstOpt}</span>`;
                            const box = document.createElement('div');
                            box.className = 'sinadas-m-custom-select';
                            const list = document.createElement('div');
                            list.className = 'sinadas-m-custom-options';

                            [...ctrl.options].forEach(opt => {
                                const item = document.createElement('button');
                                item.type = 'button';
                                item.className = 'sinadas-m-opt' + (opt.value === ctrl.value ? ' is-selected' : '');
                                item.innerHTML = `<span>${opt.text}</span>${opt.value === ctrl.value ? '<span>✓</span>' : ''}`;
                                item.addEventListener('click', () => {
                                    ctrl.value = opt.value;
                                    list.querySelectorAll('.sinadas-m-opt').forEach(b => {
                                        b.classList.remove('is-selected');
                                        if (b.children.length > 1) b.lastElementChild.remove();
                                    });
                                    item.classList.add('is-selected');
                                    item.insertAdjacentHTML('beforeend', '<span>✓</span>');
                                });
                                list.appendChild(item);
                            });

                            box.appendChild(list);
                            wrapper.appendChild(box);
                            body.appendChild(wrapper);
                        } else {
                            body.appendChild(ctrl);
                        }
                    });

                    const foot = document.createElement('div');
                    foot.className = 'sinadas-m-sheet-foot';
                    foot.innerHTML = `<button type="button" class="btn btn-secondary sinadas-m-reset">Reset</button><button type="button" class="btn btn-primary sinadas-m-apply">Terapkan</button>`;

                    sheet.append(body, foot);
                    document.body.append(backdrop, sheet);

                    const openSheet = () => { backdrop.classList.add('open'); sheet.classList.add('open'); };
                    const closeSheet = () => { backdrop.classList.remove('open'); sheet.classList.remove('open'); };

                    filterBtn.addEventListener('click', openSheet);
                    backdrop.addEventListener('click', closeSheet);
                    sheet.querySelector('.sinadas-m-close').addEventListener('click', closeSheet);

                    sheet.querySelector('.sinadas-m-apply').addEventListener('click', () => {
                        closeSheet();
                        const url = new URL(window.location.href);
                        url.searchParams.delete('page');

                        // Pertahankan parameter tersembunyi di dalam form (seperti module, view, dll.)
                        if (form) {
                            form.querySelectorAll('input[type="hidden"]').forEach(h => {
                                if (h.name && h.name !== '_token') {
                                    if (h.value) url.searchParams.set(h.name, h.value);
                                    else url.searchParams.delete(h.name);
                                }
                            });
                        }

                        // Baca seluruh nilai filter terpilih dari Bottom Sheet
                        filterControls.forEach(c => {
                            let key = c.name;
                            if (!key) {
                                if (c.id === 'filterUnit') key = 'unit_id';
                                else if (c.id === 'filterStatus') key = 'status';
                                else if (c.id === 'filterType') key = 'type';
                                else {
                                    const oc = c.dataset.origOnchange || c.getAttribute('onchange') || '';
                                    if (oc.includes('unit_id')) key = 'unit_id';
                                    else if (oc.includes('per_page')) key = 'per_page';
                                    else if (oc.includes('status')) key = 'status';
                                }
                            }
                            if (key) {
                                if (c.value !== '') url.searchParams.set(key, c.value);
                                else url.searchParams.delete(key);
                            }
                        });

                        // Baca kotak pencarian jika ada
                        if (searchInput) {
                            const sKey = searchInput.name || 'search';
                            if (searchInput.value.trim() !== '') url.searchParams.set(sKey, searchInput.value.trim());
                            else url.searchParams.delete(sKey);
                        }

                        window.location.assign(url.toString());
                    });

                    sheet.querySelector('.sinadas-m-reset').addEventListener('click', () => {
                        filterControls.forEach(c => { if (!['view', 'module'].includes(c.name)) c.value = ''; });
                        if (searchInput) searchInput.value = '';
                        sheet.querySelector('.sinadas-m-apply').click();
                    });
                }

                if (searchInput) {
                    searchInput.addEventListener('keydown', (e) => {
                        if (e.key === 'Enter') {
                            e.preventDefault();
                            const applyBtn = document.querySelector('.sinadas-m-apply');
                            if (applyBtn) {
                                applyBtn.click();
                            } else {
                                const url = new URL(window.location.href);
                                if (searchInput.value) url.searchParams.set(searchInput.name || 'search', searchInput.value);
                                else url.searchParams.delete(searchInput.name || 'search');
                                window.location.assign(url.toString());
                            }
                        }
                    });
                }
                container.prepend(bar);
            }
        }
    }
    

    

    

    // Sisipkan teks judul penuh & tombol tutup (X tipis) ke .sidebar-header
    const sbHeader = document.querySelector('#sidebar .sidebar-header');
    const sbLogo = sbHeader?.querySelector('.logo');
    if (sbHeader && !document.getElementById('sinadasInjectedCloseBtn')) {
        const closeBtn = document.createElement('button');
        closeBtn.id = 'sinadasInjectedCloseBtn';
        closeBtn.type = 'button';
        closeBtn.className = 'sinadas-sidebar-close-btn';
        closeBtn.setAttribute('aria-label', 'Tutup menu navigasi');
        closeBtn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>';

        const doCloseMobileSidebar = () => {
            const sb = document.getElementById('sidebar');
            const ov = document.getElementById('overlay');
            if (typeof window.closeMobileSidebar === 'function') {
                window.closeMobileSidebar();
            }
            if (sb) {
                sb.classList.remove('active', 'open', 'show', 'mobile-open');
                sb.classList.add('collapsed');
            }
            if (ov) {
                ov.classList.remove('active');
                ov.style.removeProperty('display');
            }
        };

        closeBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            doCloseMobileSidebar();
        });

        document.getElementById('overlay')?.addEventListener('click', doCloseMobileSidebar);
        sbHeader.appendChild(closeBtn);
    }

    let lastIsMobile = window.innerWidth <= 768;
    window.addEventListener('resize', () => {
        const nowMobile = window.innerWidth <= 768;
        if (nowMobile !== lastIsMobile) {
            lastIsMobile = nowMobile;
            window.location.reload();
        }
    });
});
</script>
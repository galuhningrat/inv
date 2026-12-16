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
        font-family: 'Playfair Display', serif !important;
        font-weight: 900 !important;
        font-style: italic !important;
        font-size: 1.45rem !important;
        line-height: 1.05 !important;
        letter-spacing: -0.02em !important;
        color: #1a1a1a !important;
        background: none !important;
        -webkit-text-fill-color: #1a1a1a !important;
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
        -webkit-text-fill-color: #f8fafc !important;
        color: #f8fafc !important;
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
        .footer {
            margin-left: 0 !important;
        }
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
    /* ==================== UNIFIED MODERN EASY TOUCH (ALL PAGES) ==================== */
    .sinadas-et-btn {
        position: fixed !important;
        right: 20px !important;
        bottom: 84px !important;
        width: 56px !important;
        height: 56px !important;
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;
        border: 2px solid rgba(255, 255, 255, 0.85) !important;
        border-radius: 50% !important;
        box-shadow: 0 10px 25px rgba(37, 99, 235, 0.35) !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        cursor: grab !important;
        z-index: 99999 !important;
        touch-action: none !important;
        user-select: none !important;
        transition: opacity 0.25s ease, transform 0.2s ease !important;
    }
    .sinadas-et-btn.faded {
        opacity: 0.55 !important;
    }
    .sinadas-et-btn:hover,
    .sinadas-et-btn:active {
        opacity: 1 !important;
        transform: scale(1.04) !important;
    }
    .sinadas-et-btn img {
        width: 34px !important;
        height: 34px !important;
        padding: 4px !important;
        background: #ffffff !important;
        border-radius: 50% !important;
        object-fit: contain !important;
        pointer-events: none !important;
    }
    .sinadas-et-menu {
        position: fixed !important;
        right: 20px !important;
        bottom: 150px !important;
        display: none !important;
        flex-direction: column !important;
        align-items: flex-end !important;
        gap: 10px !important;
        z-index: 99998 !important;
    }
    .sinadas-et-menu.active {
        display: flex !important;
    }
    .sinadas-et-menu.snap-left {
        left: 20px !important;
        right: auto !important;
        align-items: flex-start !important;
    }
    .sinadas-et-menu.snap-left .sinadas-et-item {
        flex-direction: row-reverse !important;
        padding: 6px 14px 6px 6px !important;
    }
    .sinadas-et-item {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 10px !important;
        width: auto !important;
        min-width: max-content !important;
        height: 44px !important;
        padding: 6px 6px 6px 14px !important;
        background: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 999px !important;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.16) !important;
        color: #0f172a !important;
        font-family: 'Inter', sans-serif !important;
        font-size: 0.84rem !important;
        font-weight: 600 !important;
        white-space: nowrap !important;
        cursor: pointer !important;
        text-decoration: none !important;
    }
    .sinadas-et-item .et-ico {
        width: 32px !important;
        height: 32px !important;
        border-radius: 50% !important;
        background: #eff6ff !important;
        color: #2563eb !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex-shrink: 0 !important;
    }
    .sinadas-et-item:hover,
    .sinadas-et-item:active {
        background: #f8fafc !important;
        border-color: #2563eb !important;
        transform: translateY(-1px) !important;
    }
    body.dark-mode .sinadas-et-item {
        background: #1e293b !important;
        border-color: #475569 !important;
        color: #f8fafc !important;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.5) !important;
    }
    body.dark-mode .sinadas-et-item .et-ico {
        background: rgba(59, 130, 246, 0.25) !important;
        color: #93c5fd !important;
    }
    /* ==================== KOMPAKSI LEBAR KOLOM MASTER DATA ASET ==================== */
    @media (min-width: 1024px) {
        #assetsContent .data-table,
        .data-table-container .data-table {
            min-width: 100% !important;
            width: 100% !important;
        }
        .data-table th,
        .data-table td {
            padding: 0.65rem 0.75rem !important;
            font-size: 0.84rem !important;
        }
        .sinadas-sticky-thead-clone th {
            padding: 0.65rem 0.75rem !important;
            font-size: 0.76rem !important;
        }
    }
    /* Sticky Filter Bar pada Tab Non-Fisik di Desktop (>= 1024px) */
    @media (min-width: 1024px) {
        .sinadas-sticky-filter-bar {
            position: sticky !important;
            top: 132px !important;
            z-index: 35 !important;
            background: var(--card-bg, #ffffff) !important;
            border-bottom: 1px solid var(--border-color, #e2e8f0) !important;
            margin-bottom: 0 !important;
        }
        body.dark-mode .sinadas-sticky-filter-bar {
            background: var(--card-bg, #1e293b) !important;
            border-bottom-color: #334155 !important;
        }
    }
    /* Rapikan Input File & Tombol Form pada Mobile */
    input[type="file"].form-control,
    .form-group input[type="file"] {
        display: block !important;
        width: 100% !important;
        padding: 0.55rem 0.75rem !important;
        border: 1px dashed var(--border-color, #cbd5e1) !important;
        border-radius: 10px !important;
        background: var(--light-bg, #f8fafc) !important;
        color: var(--text-primary, #0f172a) !important;
        font-size: 0.85rem !important;
        cursor: pointer !important;
    }
    body.dark-mode input[type="file"].form-control,
    body.dark-mode .form-group input[type="file"] {
        background: #0f172a !important;
        border-color: #475569 !important;
        color: #f1f5f9 !important;
    }
    @media (max-width: 768px) {
        .form-actions,
        form .btn-group {
            display: flex !important;
            flex-direction: column-reverse !important;
            gap: 0.65rem !important;
            width: 100% !important;
        }
        .form-actions .btn,
        form .btn-group .btn {
            width: 100% !important;
            min-height: 44px !important;
            justify-content: center !important;
        }
    }
    /* ==================== JUDUL HALAMAN NAVBAR MOBILE TAMPIL UTUH ==================== */
    @media (max-width: 768px) {
        .navbar {
            padding-inline: 0.65rem !important;
            gap: 0.4rem !important;
        }
        .navbar-left {
            flex: 1 1 auto !important;
            min-width: 0 !important;
            gap: 0.45rem !important;
        }
        .page-title,
        .navbar-title,
        .navbar-left h1,
        .navbar-left h2,
        .navbar-left span {
            white-space: normal !important;
            overflow: visible !important;
            text-overflow: unset !important;
            display: -webkit-box !important;
            -webkit-line-clamp: 2 !important;
            -webkit-box-orient: vertical !important;
            font-size: 0.92rem !important;
            line-height: 1.25 !important;
            word-break: break-word !important;
        }
        .navbar-right {
            flex-shrink: 0 !important;
            gap: 0.25rem !important;
        }
        .navbar-right .notification-btn,
        .navbar-right .dark-mode-toggle,
        .navbar-right #darkModeToggle {
            width: 34px !important;
            height: 34px !important;
            padding: 0 !important;
        }
    }
    /* ==================== JUDUL HALAMAN NAVBAR MOBILE TAMPIL UTUH ==================== */
    @media (max-width: 768px) {
        .navbar {
            padding-inline: 0.65rem !important;
            gap: 0.4rem !important;
        }
        .navbar-left {
            flex: 1 1 auto !important;
            min-width: 0 !important;
            gap: 0.45rem !important;
        }
        .page-title,
        .navbar-title,
        .navbar-left h1,
        .navbar-left h2,
        .navbar-left span {
            white-space: normal !important;
            overflow: visible !important;
            text-overflow: unset !important;
            display: -webkit-box !important;
            -webkit-line-clamp: 2 !important;
            -webkit-box-orient: vertical !important;
            font-size: 0.92rem !important;
            line-height: 1.25 !important;
            word-break: break-word !important;
        }
        .navbar-right {
            flex-shrink: 0 !important;
            gap: 0.25rem !important;
        }
        .navbar-right .notification-btn,
        .navbar-right .dark-mode-toggle,
        .navbar-right #darkModeToggle {
            width: 34px !important;
            height: 34px !important;
            padding: 0 !important;
        }
    }
    /* ==================== PENYELARASAN GLOBAL UI/UX MOBILE (SEMUA HALAMAN) ==================== */
    @media (max-width: 768px) {
        /* 1. Hilangkan duplikasi judul kartu saat navbar atas sudah menampilkan judul modul */
        .data-table-container > .table-header > .table-title,
        .data-table-container > .table-header > div:first-child > .table-title {
            display: none !important;
        }

        /* 2. Rapikan container header kartu & seragamkan tombol aksi utama mobile */
        .data-table-container > .table-header {
            padding: 0.85rem 1rem !important;
            gap: 0.65rem !important;
        }
        .data-table-container > .table-header > div {
            width: 100% !important;
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 0.6rem !important;
            padding: 0 !important;
            border: none !important;
            background: transparent !important;
        }
        .data-table-container > .table-header a.btn,
        .data-table-container > .table-header button.btn {
            flex: 1 1 auto !important;
            min-height: 44px !important;
            padding: 0.6rem 1rem !important;
            font-size: 0.875rem !important;
            font-weight: 600 !important;
            border-radius: 10px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 0.45rem !important;
            white-space: nowrap !important;
            margin: 0 !important;
        }

        /* 3. Perbaiki padding input pencarian pada mobile bar (tidak menjorok ke tengah) */
        .sinadas-m-search-wrap input {
            padding-left: 0.9rem !important;
            padding-right: 0.9rem !important;
            border-radius: 10px !important;
        }
        .sinadas-m-filter-btn {
            min-height: 44px !important;
            padding: 0 1rem !important;
            border-radius: 10px !important;
            font-size: 0.875rem !important;
        }

        /* 4. Rapikan badge status & tipe di dalam sel tabel agar tidak tertekan vertikal */
        .data-table td .status-badge,
        .data-table td .badge {
            white-space: nowrap !important;
            word-break: keep-all !important;
            font-size: 0.72rem !important;
            padding: 0.3rem 0.65rem !important;
            border-radius: 999px !important;
        }

        /* 5. Proporsi kartu QR Code & tombol 3 kolom di /qrcodes mobile */
        .qr-grid .qr-card-actions,
        .qr-card .btn-group {
            display: grid !important;
            grid-template-columns: repeat(3, 1fr) !important;
            gap: 0.5rem !important;
            width: 100% !important;
        }
        .qr-grid .qr-card-actions .btn,
        .qr-card .btn-group .btn {
            min-height: 40px !important;
            padding: 0.45rem 0.5rem !important;
            font-size: 0.8125rem !important;
            justify-content: center !important;
        }

        /* 6. Skala tipografi & jarak kartu yang konsisten di seluruh modul mobile */
        .main-content {
            padding: 0.85rem !important;
        }
        .data-table-container {
            border-radius: 12px !important;
            flex: 0 0 auto !important;
            align-self: stretch !important;
            min-height: 0 !important;
            height: auto !important;
        }
        .qr-show-actions {
            margin-bottom: 0 !important;
            padding-bottom: 0 !important;
        }
        /* Hilangkan ruang kosong tinggi di bagian bawah kartu konten pada mobile */
        .data-table-container,
        .card,
        .qr-show-body {
            min-height: 0 !important;
            height: auto !important;
        }
        .main-content {
            min-height: 0 !important;
            padding-bottom: 1.25rem !important;
        }
    }
    /* ==================== POLESAN MOBILE: BADGE STATUS PEMELIHARAAN & FILTER ASET ==================== */
    @media (max-width: 768px) {
        .data-table td .status-badge {
            white-space: normal !important;
            text-align: center !important;
            line-height: 1.35 !important;
            max-width: 185px !important;
            display: inline-block !important;
        }
        .data-table td .action-buttons {
            display: flex !important;
            flex-direction: column !important;
            gap: 0.45rem !important;
            min-width: 118px !important;
        }
        .data-table td .action-buttons .btn {
            width: 100% !important;
            min-height: 38px !important;
            justify-content: center !important;
            white-space: nowrap !important;
        }
        /* Sembunyikan ikon kaca pembesar desktop yang tertinggal di atas tombol Panduan pada mobile */
        .table-header .search-icon,
        .data-table-container .table-header > .search-box .search-icon {
            display: none !important;
        }
    }
    /* ==================== PEMADATAN GLOBAL HEADER & FILTER SELURUH MODUL (DESKTOP >= 1024px) ==================== */
    @media (min-width: 1024px) {
        .main-content {
            padding: 0 !important;
        }
        .content-area {
            padding: 1.15rem 1.5rem !important;
        }
        .data-table-container > .table-header {
            padding: 0.85rem 1.25rem !important;
            gap: 0.65rem !important;
        }
        .data-table-container > .table-header .table-title {
            font-size: 1.05rem !important;
            margin: 0 !important;
        }
        .data-table-container > .table-header form,
        .data-table-container > .table-header > div {
            gap: 0.55rem !important;
        }
        .data-table-container .table-header .search-input,
        .data-table-container .table-header select.form-control,
        .data-table-container .table-header input.form-control,
        .data-table-container .table-header .btn,
        .sinadas-sticky-filter-bar .form-control,
        .sinadas-sticky-filter-bar .btn {
            height: 38px !important;
            min-height: 38px !important;
            padding-top: 0.35rem !important;
            padding-bottom: 0.35rem !important;
            font-size: 0.84rem !important;
        }
        .sinadas-sticky-filter-bar {
            padding: 0.75rem 1.25rem !important;
        }
    }
    /* ==================== STICKY TABLE HEADER PERSIS DI BAWAH FILTER & PENCARIAN ==================== */
    .sinadas-sticky-thead-clone {
        position: fixed;
        z-index: 95;
        display: none;
        overflow: hidden;
        background-color: #f8fafc;
        border-bottom: 1px solid #cbd5e1;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.08);
    }
    .sinadas-sticky-thead-clone.is-visible {
        display: block;
    }
    .sinadas-sticky-thead-clone table {
        margin: 0 !important;
        border-collapse: collapse !important;
        table-layout: fixed !important;
    }
    .sinadas-sticky-thead-clone th {
        background-color: #f8fafc !important;
        color: var(--text-primary, #0f172a) !important;
        font-weight: 700 !important;
        font-size: 0.78rem !important;
        text-transform: uppercase !important;
        letter-spacing: 0.03em !important;
        padding: 0.85rem 1rem !important;
        text-align: left !important;
        white-space: nowrap !important;
    }
    body.dark-mode .sinadas-sticky-thead-clone,
    body.dark-mode .sinadas-sticky-thead-clone th {
        background-color: #162032 !important;
        border-bottom-color: #334155 !important;
        color: #cbd5e1 !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4) !important;
    }
    @media print {
        .sinadas-sticky-thead-clone {
            display: none !important;
        }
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
    .navbar-nav > form[action*="logout"] button,
    .navbar-nav .logout-btn,
    .navbar-nav > a[href*="logout"] {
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
    .navbar-nav > form[action*="logout"] button:hover {
        background: #fef2f2 !important;
        border-color: #fecaca !important;
        color: #b42318 !important;
    }

    body.dark-mode .menu-toggle,
    body.dark-mode .notification-bell,
    body.dark-mode #darkModeBtn,
    body.dark-mode .sinadas-profile-trigger,
    body.dark-mode .navbar-nav > form[action*="logout"] button {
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
        .navbar-nav > form[action*="logout"] button {
            padding: 0 0.55rem !important;
            font-size: 0.78rem !important;
        }
    }
    @media (max-width: 420px) {
        .navbar-nav > form[action*="logout"] button span {
            display: none !important;
        }
        .navbar-nav > form[action*="logout"] button {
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
        width: min(320px, calc(100vw - 24px));
        box-sizing: border-box;
        padding: 0.65rem;
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #cbd5e1);
        border-radius: 12px;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.18);
    }
    .sinadas-profile-dropdown-head {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 4px 6px 8px;
        margin-bottom: 6px;
        border-bottom: 1px solid var(--border-color, #e2e8f0);
    }
    .sinadas-profile-dropdown-avatar {
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        border-radius: 50%;
        object-fit: cover;
    }
    .sinadas-profile-dropdown-meta { min-width: 0; }
    .sinadas-profile-dropdown-head strong {
        display: block;
        font-size: 0.88rem;
        color: var(--text-primary, #0f172a);
        overflow-wrap: anywhere;
    }
    .sinadas-profile-dropdown-head span {
        display: block;
        font-size: 0.76rem;
        color: #64748b;
        overflow-wrap: anywhere;
    }
    .sinadas-profile-menu-link {
        display: flex;
        align-items: center;
        width: 100%;
        min-height: 44px;
        padding: 0.65rem 0.7rem;
        border: 0;
        border-radius: 8px;
        background: transparent;
        color: var(--text-primary, #0f172a);
        font: inherit;
        font-size: 0.88rem;
        text-align: left;
        text-decoration: none;
        cursor: pointer;
    }
    .sinadas-profile-menu-link:hover,
    .sinadas-profile-menu-link:focus-visible { background: var(--surface-muted, #f1f5f9); }
    .sinadas-profile-logout-form { padding-top: 6px; margin-top: 6px; border-top: 1px solid var(--border-color, #e2e8f0); }
    .sinadas-profile-logout-form .sinadas-profile-menu-link { color: #b91c1c; }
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
    body.dark-mode .sinadas-profile-menu-link { color: #f1f5f9; }
    body.dark-mode .sinadas-profile-menu-link:hover,
    body.dark-mode .sinadas-profile-menu-link:focus-visible { background: rgba(148, 163, 184, 0.12); }
    body.dark-mode .sinadas-profile-logout-form .sinadas-profile-menu-link { color: #fca5a5; }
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
        /* Anti-FOUC: Sembunyikan filter mentah desktop seketika saat halaman dimuat di layar mobile (<= 768px) sebelum dipindah ke sinadas-m-bar */
        html:not(.sinadas-m-filter-ready) .data-table-container .table-header select,
        html:not(.sinadas-m-filter-ready) .data-table-container .table-header input[type="text"],
        html:not(.sinadas-m-filter-ready) .data-table-container .table-header input[type="search"],
        html:not(.sinadas-m-filter-ready) .data-table-container .table-header input[type="date"],
        html:not(.sinadas-m-filter-ready) .data-table-container form[method="GET"],
        html:not(.sinadas-m-filter-ready) .sinadas-sticky-filter-bar {
            display: none !important;
        }

        /* Kunci Bottom Sheet Filter & Tombol Reset / Terapkan di Bagian Bawah pada Semua Halaman */
        .sinadas-m-backdrop {
            z-index: 100005 !important;
        }
        .sinadas-m-sheet {
            z-index: 100006 !important;
            flex-direction: column !important;
            max-height: 82vh !important;
            overflow: hidden !important;
            padding: 0 !important;
        }
        .sinadas-m-sheet-head {
            flex-shrink: 0 !important;
            padding: 1rem 1.15rem 0.75rem !important;
            background: var(--card-bg, #ffffff) !important;
            margin: 0 !important;
        }
        .sinadas-m-sheet-body {
            flex: 1 1 auto !important;
            overflow-y: auto !important;
            padding: 0.9rem 1.15rem !important;
            -webkit-overflow-scrolling: touch !important;
        }
        .sinadas-m-sheet-foot {
            flex-shrink: 0 !important;
            position: sticky !important;
            bottom: 0 !important;
            z-index: 10 !important;
            display: grid !important;
            grid-template-columns: 1fr 1fr !important;
            gap: 0.75rem !important;
            padding: 0.85rem 1.15rem calc(0.85rem + env(safe-area-inset-bottom, 0px)) !important;
            background: var(--card-bg, #ffffff) !important;
            border-top: 1px solid var(--border-color, #e2e8f0) !important;
            box-shadow: 0 -4px 12px rgba(15, 23, 42, 0.06) !important;
            margin: 0 !important;
        }
        .sinadas-m-sheet-foot .btn {
            min-height: 44px !important;
            width: 100% !important;
            justify-content: center !important;
        }
        body.dark-mode .sinadas-m-sheet-head,
        body.dark-mode .sinadas-m-sheet-foot {
            background: #1e293b !important;
            border-color: #334155 !important;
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

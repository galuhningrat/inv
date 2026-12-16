<style id="sinadasGlobalDarkMode">
    /* ==================== GLOBAL DARK MODE PALETTE & CONSISTENCY ==================== */
    body.dark-mode {
        --bg-color: #0f172a;
        --surface: #1e293b;
        --surface-muted: #162032;
        --card-bg: #1e293b;
        --text-primary: #f1f5f9;
        --text-secondary: #94a3b8;
        --border-color: #334155;
        background-color: #0f172a !important;
        color: #f1f5f9 !important;
    }

    /* Layout Utama: Sidebar, Navbar, Content Area, Footer */
    body.dark-mode .sidebar {
        background: #1e293b !important;
        border-right: 1px solid #334155 !important;
    }
    body.dark-mode .sidebar-header {
        border-bottom-color: #334155 !important;
    }
    body.dark-mode .nav-link {
        color: #cbd5e1 !important;
    }
    body.dark-mode .nav-link:hover {
        background-color: rgba(59, 130, 246, 0.16) !important;
        color: #60a5fa !important;
    }
    body.dark-mode .nav-link.active {
        background-color: #2563eb !important;
        color: #ffffff !important;
    }
    body.dark-mode .navbar {
        background: #1e293b !important;
        border-bottom: 1px solid #334155 !important;
    }
    body.dark-mode .footer {
        background: #1e293b !important;
        border-top: 1px solid #334155 !important;
        color: #94a3b8 !important;
    }

    /* Kartu, Kontainer Tabel, Modal, & Tab Navigasi */
    body.dark-mode .card,
    body.dark-mode .content-card,
    body.dark-mode .data-table-container,
    body.dark-mode .stat-card,
    body.dark-mode .chart-container,
    body.dark-mode .modal-content,
    body.dark-mode .detail-card,
    body.dark-mode .info-card,
    body.dark-mode .summary-card,
    body.dark-mode .filter-card,
    body.dark-mode .qr-card,
    body.dark-mode .notification-dropdown {
        background: #1e293b !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
    }

    body.dark-mode .card-header,
    body.dark-mode .table-header,
    body.dark-mode .modal-header,
    body.dark-mode .modal-footer,
    body.dark-mode .notification-dropdown-heading {
        background: #1e293b !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
    }

    /* Tabel & Baris Data */
    body.dark-mode .data-table thead th,
    body.dark-mode table thead th {
        background: #162032 !important;
        color: #cbd5e1 !important;
        border-bottom: 1px solid #334155 !important;
    }
    body.dark-mode .data-table tbody td,
    body.dark-mode table tbody td {
        border-bottom-color: #293548 !important;
        color: #e2e8f0 !important;
    }
    body.dark-mode .data-table tbody tr:hover,
    body.dark-mode table tbody tr:hover {
        background-color: rgba(59, 130, 246, 0.08) !important;
    }

    /* Form Controls: Input, Select, Textarea, Label */
    body.dark-mode .form-control,
    body.dark-mode input[type="text"],
    body.dark-mode input[type="email"],
    body.dark-mode input[type="password"],
    body.dark-mode input[type="number"],
    body.dark-mode input[type="date"],
    body.dark-mode input[type="search"],
    body.dark-mode select,
    body.dark-mode textarea,
    body.dark-mode .search-input {
        background-color: #0f172a !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
    }
    body.dark-mode .form-control:focus,
    body.dark-mode input:focus,
    body.dark-mode select:focus,
    body.dark-mode textarea:focus {
        border-color: #60a5fa !important;
        box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.18) !important;
    }
    body.dark-mode input::placeholder,
    body.dark-mode textarea::placeholder {
        color: #64748b !important;
    }
    body.dark-mode label,
    body.dark-mode .form-label,
    body.dark-mode .table-title,
    body.dark-mode h1, body.dark-mode h2, body.dark-mode h3, body.dark-mode h4 {
        color: #f8fafc !important;
    }

    /* Tombol Sekunder & Pagination */
    body.dark-mode .btn-secondary {
        background-color: #263349 !important;
        border-color: #3b4b66 !important;
        color: #f1f5f9 !important;
    }
    body.dark-mode .btn-secondary:hover {
        background-color: #334155 !important;
        border-color: #475569 !important;
    }
    body.dark-mode .pagination a,
    body.dark-mode .pagination span {
        background-color: #1e293b !important;
        border-color: #334155 !important;
        color: #e2e8f0 !important;
    }
    body.dark-mode .pagination .active span,
    body.dark-mode .pagination [aria-current="page"] span {
        background-color: #2563eb !important;
        border-color: #2563eb !important;
        color: #ffffff !important;
    }

    /* Tab Navigasi (Master Data Aset: Semua / Fisik / Non-Fisik, dll.) */
    body.dark-mode .view-tabs,
    body.dark-mode .tab-nav,
    body.dark-mode .nav-tabs {
        border-bottom-color: #334155 !important;
    }
    body.dark-mode .view-tab:not(.active),
    body.dark-mode .tab-btn:not(.active) {
        background: #162032 !important;
        color: #cbd5e1 !important;
        border-color: #334155 !important;
    }

    /* Netralkan Inline Style Latar Terang (#fff, #ffffff, #f8fafc, #f1f5f9, white) & Teks Gelap di Halaman Detail/Form */
    body.dark-mode .main-content [style*="background:#fff"],
    body.dark-mode .main-content [style*="background: #fff"],
    body.dark-mode .main-content [style*="background:#ffffff"],
    body.dark-mode .main-content [style*="background: #ffffff"],
    body.dark-mode .main-content [style*="background:white"],
    body.dark-mode .main-content [style*="background: white"],
    body.dark-mode .main-content [style*="background-color:#fff"],
    body.dark-mode .main-content [style*="background-color: #fff"],
    body.dark-mode .main-content [style*="background-color:#ffffff"],
    body.dark-mode .main-content [style*="background-color: #ffffff"],
    body.dark-mode .main-content [style*="background-color: white"] {
        background-color: #1e293b !important;
        border-color: #334155 !important;
    }

    body.dark-mode .main-content [style*="background:#f8fafc"],
    body.dark-mode .main-content [style*="background: #f8fafc"],
    body.dark-mode .main-content [style*="background:#f1f5f9"],
    body.dark-mode .main-content [style*="background: #f1f5f9"],
    body.dark-mode .main-content [style*="background-color:#f8fafc"],
    body.dark-mode .main-content [style*="background-color: #f8fafc"],
    body.dark-mode .main-content [style*="background-color:#f1f5f9"],
    body.dark-mode .main-content [style*="background-color: #f1f5f9"] {
        background-color: #162032 !important;
        border-color: #334155 !important;
    }

    body.dark-mode .main-content [style*="color:#0f172a"],
    body.dark-mode .main-content [style*="color: #0f172a"],
    body.dark-mode .main-content [style*="color:#1e293b"],
    body.dark-mode .main-content [style*="color: #1e293b"],
    body.dark-mode .main-content [style*="color:#1a1a1a"],
    body.dark-mode .main-content [style*="color: #1a1a1a"],
    body.dark-mode .main-content [style*="color:#334155"],
    body.dark-mode .main-content [style*="color: #334155"] {
        color: #f1f5f9 !important;
    }

    body.dark-mode .main-content [style*="color:#64748b"],
    body.dark-mode .main-content [style*="color: #64748b"],
    body.dark-mode .main-content [style*="color:#475569"],
    body.dark-mode .main-content [style*="color: #475569"] {
        color: #94a3b8 !important;
    }

    /* Selaraskan Semua Kartu Statistik, Alert, & Box Berwarna Pastel (Amber, Blue, Green, Red) di Dark Mode */
    body.dark-mode .main-content [style*="background: #fef3c7"],
    body.dark-mode .main-content [style*="background:#fef3c7"],
    body.dark-mode .main-content [style*="background: #fff7ed"],
    body.dark-mode .main-content [style*="background:#fff7ed"] {
        background-color: rgba(245, 158, 11, 0.16) !important;
        border: 1px solid rgba(251, 191, 36, 0.32) !important;
        color: #fcd34d !important;
    }
    body.dark-mode .main-content [style*="color: #92400e"],
    body.dark-mode .main-content [style*="color:#92400e"],
    body.dark-mode .main-content [style*="color: #78350f"],
    body.dark-mode .main-content [style*="color:#78350f"] {
        color: #fcd34d !important;
    }

    body.dark-mode .main-content [style*="background: #dbeafe"],
    body.dark-mode .main-content [style*="background:#dbeafe"],
    body.dark-mode .main-content [style*="background: #eff6ff"],
    body.dark-mode .main-content [style*="background:#eff6ff"] {
        background-color: rgba(59, 130, 246, 0.16) !important;
        border: 1px solid rgba(96, 165, 250, 0.32) !important;
        color: #93c5fd !important;
    }
    body.dark-mode .main-content [style*="color: #1e40af"],
    body.dark-mode .main-content [style*="color:#1e40af"],
    body.dark-mode .main-content [style*="color: #1e3a8a"],
    body.dark-mode .main-content [style*="color:#1e3a8a"] {
        color: #93c5fd !important;
    }

    body.dark-mode .main-content [style*="background: #dcfce7"],
    body.dark-mode .main-content [style*="background:#dcfce7"],
    body.dark-mode .main-content [style*="background: #d1fae5"],
    body.dark-mode .main-content [style*="background:#d1fae5"],
    body.dark-mode .main-content [style*="background: #ecfdf5"],
    body.dark-mode .main-content [style*="background:#ecfdf5"] {
        background-color: rgba(16, 185, 129, 0.16) !important;
        border: 1px solid rgba(52, 211, 153, 0.32) !important;
        color: #6ee7b7 !important;
    }
    body.dark-mode .main-content [style*="color: #065f46"],
    body.dark-mode .main-content [style*="color:#065f46"],
    body.dark-mode .main-content [style*="color: #047857"],
    body.dark-mode .main-content [style*="color:#047857"],
    body.dark-mode .main-content [style*="color: #166534"],
    body.dark-mode .main-content [style*="color:#166534"] {
        color: #6ee7b7 !important;
    }

    body.dark-mode .main-content [style*="background: #fee2e2"],
    body.dark-mode .main-content [style*="background:#fee2e2"],
    body.dark-mode .main-content [style*="background: #fef2f2"],
    body.dark-mode .main-content [style*="background:#fef2f2"] {
        background-color: rgba(239, 68, 68, 0.18) !important;
        border: 1px solid rgba(248, 113, 113, 0.34) !important;
        color: #fca5a5 !important;
    }
    body.dark-mode .main-content [style*="color: #7f1d1d"],
    body.dark-mode .main-content [style*="color:#7f1d1d"],
    body.dark-mode .main-content [style*="color: #991b1b"],
    body.dark-mode .main-content [style*="color:#991b1b"],
    body.dark-mode .main-content [style*="color: #b91c1c"],
    body.dark-mode .main-content [style*="color:#b91c1c"] {
        color: #fca5a5 !important;
    }

    /* Jangan pernah ubah tampilan cetak kertas */
    @media print {
        body.dark-mode,
        body.dark-mode * {
            background: #ffffff !important;
            color: #000000 !important;
            border-color: #cbd5e1 !important;
        }
    }
    /* Selaraskan Blok Spesifikasi Khusus Kategori & Kartu Form Tambah/Edit Aset pada Dark Mode */
    body.dark-mode .main-content [style*="background: #f8fafc"],
    body.dark-mode .main-content [style*="background:#f8fafc"],
    body.dark-mode .main-content [style*="background-color: #f8fafc"],
    body.dark-mode .main-content [style*="background: white"],
    body.dark-mode .main-content [style*="background: #ffffff"],
    body.dark-mode .main-content [style*="background:#ffffff"],
    body.dark-mode .main-content #categorySpecsSection,
    body.dark-mode .main-content #batchFieldsContainer {
        background-color: #1e293b !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
    }
    body.dark-mode .main-content #categorySpecsSection h4,
    body.dark-mode .main-content #categorySpecsSection label {
        color: #f1f5f9 !important;
        border-bottom-color: #334155 !important;
    }
</style>
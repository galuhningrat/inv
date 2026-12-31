@extends('layouts.app')

@section('title', 'Form Pengajuan ' . $assetRequest->request_id)
@section('page-title', 'Detail Pengajuan')

@push('styles')
<style>
    .req-toolbar-top {
        max-width: 900px;
        margin: 0 auto 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    .req-paper-sheet {
        max-width: 900px;
        margin: 0 auto 2rem;
        background: #ffffff;
        color: #000000;
        border: 1px solid #cbd5e1;
        border-radius: 4px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        padding: 2rem 2.4rem;
        font-family: 'Times New Roman', Times, Georgia, serif;
    }
    body.dark-mode .main-content .req-paper-sheet {
        background-color: #ffffff !important;
        color: #000000 !important;
        border-color: #475569 !important;
    }
    body.dark-mode .main-content .req-paper-sheet h1,
    body.dark-mode .main-content .req-paper-sheet h2,
    body.dark-mode .main-content .req-paper-sheet h3,
    body.dark-mode .main-content .req-paper-sheet h4,
    body.dark-mode .main-content .req-paper-sheet strong,
    body.dark-mode .main-content .req-paper-sheet td,
    body.dark-mode .main-content .req-paper-sheet th,
    body.dark-mode .main-content .req-paper-sheet p,
    body.dark-mode .main-content .req-paper-sheet span:not(.status-badge) {
        color: #000000 !important;
        background: transparent !important;
    }

    /* Kop surat asli tanpa garis tambahan */
    .req-letterhead {
        margin-bottom: 1.1rem;
        text-align: center;
    }
    .req-letterhead img {
        width: 100%;
        max-height: 145px;
        object-fit: contain;
        display: block;
        margin: 0 auto;
    }

    .req-doc-title-block {
        text-align: center;
        margin-bottom: 1.25rem;
    }
    .req-doc-title-block h2 {
        margin: 0;
        font-size: 1.12rem;
        font-weight: 700;
        line-height: 1.35;
        text-transform: uppercase;
        color: #000000;
    }
    .req-doc-meta-pill {
        margin-top: 0.35rem;
        font-family: 'Inter', sans-serif;
        font-size: 0.82rem;
        color: #334155;
    }

    /* Tabel Identitas & Checklist Template STTI */
    .stti-info-table {
        width: 100% !important;
        table-layout: fixed !important;
        border-collapse: separate !important;
        border-spacing: 0 !important;
        border-top: 1pt solid #000000 !important;
        border-left: 1pt solid #000000 !important;
        font-size: 0.92rem;
        margin-bottom: 1.35rem;
    }
    .stti-info-table td {
        border: none !important;
        border-right: 1pt solid #000000 !important;
        border-bottom: 1pt solid #000000 !important;
        padding: 0.36rem 0.6rem;
        vertical-align: top;
        color: #000000;
    }
    .stti-info-table td:first-child {
        width: 28%;
        font-weight: 700;
    }
    .stti-chk-group {
        display: flex;
        flex-wrap: wrap;
        gap: 0.45rem 1.25rem;
        align-items: center;
    }
    .stti-chk-item {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        white-space: nowrap;
    }
    .stti-chk-box {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 15px;
        height: 15px;
        border: 1pt solid #000000 !important;
        font-family: 'Inter', sans-serif;
        font-size: 0.75rem;
        font-weight: 700;
        line-height: 1;
    }

    .stti-section-label {
        font-size: 0.94rem;
        font-weight: 700;
        text-transform: uppercase;
        margin: 0 0 0.5rem 0.6rem;
        color: #000000;
    }

    /* Tabel Rincian Barang Template STTI */
    .stti-items-table {
        width: 100% !important;
        table-layout: fixed !important;
        border-collapse: separate !important;
        border-spacing: 0 !important;
        border-top: 1pt solid #000000 !important;
        border-left: 1pt solid #000000 !important;
        font-size: 0.88rem;
        margin-bottom: 1.5rem;
    }
    .stti-items-table th,
    .stti-items-table td {
        border: none !important;
        border-right: 1pt solid #000000 !important;
        border-bottom: 1pt solid #000000 !important;
        padding: 0.42rem 0.5rem;
        vertical-align: top;
        color: #000000;
    }
    .stti-items-table th {
        text-align: center;
        font-weight: 700;
        background: #ffffff;
    }
    .stti-items-table td.center { text-align: center; }
    .stti-items-table td.num { text-align: right; white-space: nowrap; }
    .stti-items-table tr.total-row td {
        font-weight: 700;
    }

    /* Proporsi Kolom Tabel Rincian Barang agar Rapi & Seimbang di Layar maupun Cetak */
    .stti-items-table th:nth-child(1), .stti-items-table td:nth-child(1) { width: 4%; text-align: center; }
    .stti-items-table th:nth-child(2), .stti-items-table td:nth-child(2) { width: 31%; }
    .stti-items-table th:nth-child(3), .stti-items-table td:nth-child(3) { width: 7%; text-align: center; }
    .stti-items-table th:nth-child(4), .stti-items-table td:nth-child(4) { width: 7%; text-align: center; }
    .stti-items-table th:nth-child(5), .stti-items-table td:nth-child(5) { width: 13%; }
    .stti-items-table th:nth-child(6), .stti-items-table td:nth-child(6) { width: 14%; }
    .stti-items-table th:nth-child(7), .stti-items-table td:nth-child(7) { width: 24%; }
    .stti-items-table th { font-size: 0.82rem; padding: 0.4rem 0.25rem; }

    /* Tanda Tangan Resmi STTI (3 Kolom Horizontal Sejajar) */
    .stti-signatures {
        display: table !important;
        width: 100% !important;
        table-layout: fixed !important;
        margin-top: 1.75rem;
        text-align: center;
        font-size: 0.9rem;
        color: #000000;
        page-break-inside: avoid;
        break-inside: avoid;
    }
    .stti-sig-col {
        display: table-cell !important;
        width: 33.33% !important;
        vertical-align: top;
        padding: 0 0.5rem;
    }
    .stti-sig-head {
        height: 2.8em;
        min-height: 2.8em;
        line-height: 1.35;
    }
    .stti-sig-name {
        display: inline-block;
        margin-top: 3.4rem;
        font-weight: 700;
        border-bottom: 1pt solid #000000 !important;
        min-width: 170px;
        padding-bottom: 2px;
    }
    .stti-sig-name.solid-under {
        border-bottom: 1pt solid #000000 !important;
    }

    .req-workflow-table {
        width: 100% !important;
        table-layout: fixed !important;
    }
    .req-workflow-table th,
    .req-workflow-table td {
        white-space: normal !important;
        word-break: break-word !important;
        overflow-wrap: anywhere !important;
        vertical-align: top !important;
        line-height: 1.5 !important;
    }
    .req-workflow-table {
        width: 100% !important;
        table-layout: fixed !important;
    }
    .req-workflow-table th,
    .req-workflow-table td {
        white-space: normal !important;
        word-break: break-word !important;
        overflow-wrap: anywhere !important;
        vertical-align: top !important;
        line-height: 1.5 !important;
    }
    div.req-action-panel .table-wrapper {
        overflow-x: visible !important;
    }
    div.req-action-panel table.data-table {
        width: 100% !important;
        table-layout: auto !important;
    }
    div.req-action-panel table.data-table th:nth-child(1),
    div.req-action-panel table.data-table td:nth-child(1),
    div.req-action-panel table.data-table th:nth-child(2),
    div.req-action-panel table.data-table td:nth-child(2),
    div.req-action-panel table.data-table th:nth-child(3),
    div.req-action-panel table.data-table td:nth-child(3) {
        width: 1% !important;
        white-space: nowrap !important;
        vertical-align: top !important;
    }
    div.req-action-panel table.data-table th:nth-child(4),
    div.req-action-panel table.data-table td:nth-child(4) {
        width: auto !important;
        white-space: normal !important;
        word-wrap: break-word !important;
        overflow-wrap: break-word !important;
        vertical-align: top !important;
        line-height: 1.5 !important;
    }
    .req-action-panel {
        max-width: 900px;
        margin: 0 auto 2rem;
        font-family: 'Inter', sans-serif;
    }

    @media screen and (max-width: 768px) {
        .req-paper-sheet { padding: 1.15rem 0.9rem; }
        .stti-info-table td:first-child { width: 38%; }
        .stti-items-table {
            min-width: 680px !important;
            table-layout: auto !important;
        }
        div.req-action-panel .table-wrapper {
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch !important;
        }
        div.req-action-panel table.data-table {
            min-width: 560px !important;
        }
        .stti-signatures { display: flex !important; flex-direction: column; gap: 1.4rem; }
        .stti-sig-col { display: block !important; width: 100% !important; }
    }

    @page {
        size: A4 portrait;
        margin: 1cm 1.2cm;
    }

    @media print {
        @page {
            size: A4 portrait;
            margin: 10mm 12mm 14mm 12mm;
            @bottom-left {
                content: "Dokumen Pengajuan: {{ $assetRequest->request_id }}";
                font-family: 'Times New Roman', serif;
                font-size: 8pt;
                color: #475569;
            }
            @bottom-right {
                content: "Halaman " counter(page) " dari " counter(pages);
                font-family: 'Times New Roman', serif;
                font-size: 8pt;
                color: #475569;
            }
        }
        html, body {
            background: #ffffff !important;
            margin: 0 !important;
            padding: 0 !important;
            height: auto !important;
        }
        .sidebar, .navbar, .footer, .sinadas-btt, .sinadas-et-btn, .sinadas-et-menu, .no-print, .req-action-panel, .modal {
            display: none !important;
        }
        .main-content {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }
        .req-paper-sheet {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            box-shadow: none !important;
            font-size: 10.5pt !important;
        }
        .req-letterhead {
            margin-bottom: 0.7rem !important;
        }
        .req-letterhead img {
            max-height: 115px !important;
        }
        .req-doc-title-block {
            margin-bottom: 0.85rem !important;
        }
        .req-doc-title-block h2 {
            font-size: 12pt !important;
        }
        .stti-info-table {
            margin-bottom: 0.9rem !important;
            font-size: 9.5pt !important;
        }
        .stti-info-table td {
            padding: 0.25rem 0.45rem !important;
        }
        .table-wrapper {
            overflow: visible !important;
            margin-bottom: 1rem !important;
        }
        .stti-info-table td {
            padding: 0.24rem 0.45rem !important;
            font-size: 8.8pt !important;
            line-height: 1.25 !important;
        }
        .stti-section-label {
            margin: 0.55rem 0 0.35rem !important;
            font-size: 9pt !important;
        }
        .stti-items-table {
            width: 100% !important;
            min-width: 0 !important;
            table-layout: fixed !important;
            word-wrap: break-word !important;
            margin-bottom: 0 !important;
            font-size: 8.4pt !important;
            line-height: 1.25 !important;
        }
        .stti-items-table thead {
            display: table-header-group !important;
        }
        .stti-items-table tr {
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }
        .stti-items-table th,
        .stti-items-table td {
            padding: 0.24rem 0.35rem !important;
        }
        .stti-items-table th:nth-child(1), .stti-items-table td:nth-child(1) { width: 5% !important; white-space: nowrap !important; }
        .stti-items-table th:nth-child(2), .stti-items-table td:nth-child(2) { width: 30% !important; }
        .stti-items-table th:nth-child(3), .stti-items-table td:nth-child(3) { width: 10% !important; white-space: nowrap !important; }
        .stti-items-table th:nth-child(4), .stti-items-table td:nth-child(4) { width: 9% !important; white-space: nowrap !important; }
        .stti-items-table th:nth-child(5), .stti-items-table td:nth-child(5) { width: 13% !important; }
        .stti-items-table th:nth-child(6), .stti-items-table td:nth-child(6) { width: 14% !important; }
        .stti-items-table th:nth-child(7), .stti-items-table td:nth-child(7) { width: 19% !important; }
        .stti-signatures {
            margin-top: 0.9rem !important;
            font-size: 9pt !important;
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }
        .stti-sig-name {
            margin-top: 2.3rem !important;
        }
    }
    @media (max-width: 768px) {
        .workflow-history-section table {
            display: block !important;
            width: 100% !important;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch !important;
            white-space: nowrap !important;
        }
        .workflow-actions-bar {
            display: flex !important;
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 0.5rem !important;
            width: 100% !important;
            margin-top: 1rem !important;
            padding: 0.75rem !important;
            background: var(--light-bg, #f8fafc) !important;
            border: 1px solid var(--border-color, #e2e8f0) !important;
            border-radius: 10px !important; box-sizing: border-box !important; max-width: 100% !important;
        }
        .workflow-actions-bar > form:has(button.btn-primary) {
            order: 1 !important;
        }
        .workflow-actions-bar > a.btn {
            order: 2 !important;
        }
        .workflow-actions-bar > button.btn-danger {
            order: 3 !important;
            margin-top: 0.3rem !important;
        }
        .workflow-actions-bar > a.btn,
        .workflow-actions-bar > button.btn,
        .workflow-actions-bar > form,
        .workflow-actions-bar > form > button.btn {
            width: 100% !important;
            min-height: 38px !important;
            padding: 0.45rem 0.85rem !important;
            font-size: 0.8125rem !important;
            font-weight: 600 !important;
            border-radius: 8px !important;
            justify-content: center !important;
        }
        body.dark-mode .workflow-actions-bar {
            background: #0f172a !important;
            border-color: #334155 !important;
        }
    }
    @media (max-width: 768px) {
        .workflow-history-card,
        .workflow-history-card .table-wrapper {
            padding: 0.75rem 0.85rem !important;
            overflow-x: hidden !important;
            max-width: 100% !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }
        .workflow-history-card .data-table,
        .workflow-history-card .data-table tbody,
        .workflow-history-card .data-table tr,
        .workflow-history-card .data-table td {
            display: block !important;
            width: 100% !important;
            min-width: 0 !important;
            white-space: normal !important;
        }
        .workflow-history-card .data-table thead {
            display: none !important;
        }
        .workflow-history-card .data-table tr {
            position: relative !important;
            background: var(--light-bg, #f8fafc) !important;
            border: 1px solid var(--border-color, #e2e8f0) !important;
            border-left: 3.5px solid #2563eb !important;
            border-radius: 10px !important; box-sizing: border-box !important; max-width: 100% !important;
            padding: 0.75rem 0.85rem !important;
            margin-bottom: 0.65rem !important;
        }
        .workflow-history-card .data-table td {
            border: none !important;
            padding: 0 !important;
        }
        /* Baris 1: Waktu (kiri) & Aktor (kanan) */
        .workflow-history-card .data-table td:nth-child(1) {
            font-size: 0.72rem !important;
            font-weight: 600 !important;
            color: var(--text-secondary, #64748b) !important;
            margin-bottom: 0.25rem !important;
        }
        .workflow-history-card .data-table td:nth-child(3) {
            display: inline-block !important;
            width: auto !important;
            font-size: 0.73rem !important;
            font-weight: 700 !important;
            color: #1d4ed8 !important;
            background: rgba(37, 99, 235, 0.09) !important;
            padding: 0.15rem 0.55rem !important;
            border-radius: 999px !important;
            margin-bottom: 0.4rem !important;
        }
        /* Baris 2: Tindakan */
        .workflow-history-card .data-table td:nth-child(2) {
            font-size: 0.88rem !important;
            font-weight: 700 !important;
            color: var(--text-primary, #1e293b) !important;
            line-height: 1.35 !important;
            margin-bottom: 0.35rem !important;
        }
        /* Baris 3: Catatan lebar penuh */
        .workflow-history-card .data-table td:nth-child(4) {
            font-size: 0.8rem !important;
            line-height: 1.45 !important;
            color: var(--text-secondary, #475569) !important;
            background: var(--card-bg, #ffffff) !important;
            padding: 0.5rem 0.65rem !important;
            border-radius: 7px !important;
            border: 1px solid var(--border-color, #e2e8f0) !important;
            overflow-wrap: anywhere !important;
        }
        body.dark-mode .workflow-history-card .data-table tr {
            background: #0f172a !important;
            border-color: #334155 !important;
        }
        body.dark-mode .workflow-history-card .data-table td:nth-child(4) {
            background: #1e293b !important;
            border-color: #334155 !important;
        }
    }
    @media (max-width: 768px) {
        .content-area,
        .req-paper-sheet,
        .workflow-history-card,
        .workflow-history-card .table-wrapper,
        .workflow-history-card .data-table,
        .workflow-history-card .data-table tbody,
        .workflow-history-card .data-table tr,
        .workflow-history-card .data-table td {
            max-width: 100% !important;
            min-width: 0 !important;
            width: 100% !important;
            box-sizing: border-box !important;
            table-layout: fixed !important;
            overflow-wrap: break-word !important;
            word-break: break-word !important;
            white-space: normal !important;
        }
        .content-area {
            overflow-x: hidden !important;
        }
        .workflow-history-card .table-wrapper {
            padding: 0.75rem !important;
            overflow-x: hidden !important;
        }
        .workflow-history-card .data-table tr {
            padding: 0.75rem !important;
            margin: 0 0 0.65rem 0 !important;
        }
        .workflow-history-card .data-table td:nth-child(3) {
            display: inline-block !important;
            width: auto !important;
            max-width: 100% !important;
        }
    }
    .wf-mobile-timeline {
        display: none;
    }
    @media (max-width: 768px) {
        .workflow-history-card .wf-desktop-table {
            display: none !important;
        }
        .workflow-history-card .wf-mobile-timeline {
            display: flex !important;
            flex-direction: column !important;
            padding: 1rem 1rem 0.65rem !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }
        .wf-step {
            display: grid;
            grid-template-columns: 28px minmax(0, 1fr);
            gap: 0.75rem;
            position: relative;
        }
        .wf-step-rail {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .wf-step-node {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 800;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
        }
        .wf-step-line {
            width: 2px;
            flex: 1;
            min-height: 18px;
            background: linear-gradient(180deg, rgba(148, 163, 184, 0.45), rgba(148, 163, 184, 0.15));
            margin: 4px 0;
        }
        .tone-ok .wf-step-node   { background: #dcfce7; color: #15803d; border: 1.5px solid #86efac; }
        .tone-no .wf-step-node   { background: #fee2e2; color: #b91c1c; border: 1.5px solid #fca5a5; }
        .tone-hold .wf-step-node { background: #fef3c7; color: #b45309; border: 1.5px solid #fcd34d; }
        .tone-info .wf-step-node { background: #dbeafe; color: #1d4ed8; border: 1.5px solid #93c5fd; }

        .wf-step-content {
            padding-bottom: 1.15rem;
            min-width: 0;
        }
        .wf-step:last-child .wf-step-content {
            padding-bottom: 0.35rem;
        }
        .wf-step-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.35rem;
            margin-bottom: 0.25rem;
        }
        .wf-step-date {
            font-size: 0.71rem;
            font-weight: 600;
            color: var(--text-secondary, #64748b);
            font-variant-numeric: tabular-nums;
        }
        .wf-step-user {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--text-secondary, #475569);
        }
        .wf-step-avatar {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: rgba(37, 99, 235, 0.14);
            color: #1d4ed8;
            font-size: 0.62rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .wf-step-heading {
            font-size: 0.87rem;
            font-weight: 700;
            color: var(--text-primary, #1e293b);
            line-height: 1.38;
            overflow-wrap: break-word;
            word-break: break-word;
        }
        .wf-step-quote {
            margin-top: 0.38rem;
            padding: 0.42rem 0.65rem;
            font-size: 0.79rem;
            font-style: italic;
            line-height: 1.45;
            color: var(--text-secondary, #475569);
            background: rgba(148, 163, 184, 0.09);
            border-left: 2.5px solid rgba(100, 116, 139, 0.45);
            border-radius: 0 8px 8px 0;
            overflow-wrap: break-word;
            word-break: break-word;
        }
    }
            /* ==================== MOBILE ZOOMABLE PAPER SHEET PREVIEW ==================== */
    .mobile-sheet-image-box {
        display: block;
    }
    .mobile-sheet-image-header {
        display: none;
    }
    .sheet-zoom-modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.94);
        z-index: 100020;
        flex-direction: column;
    }
    .sheet-zoom-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding: 0.7rem 1rem;
        background: #0f172a;
        color: #f8fafc;
        border-bottom: 1px solid #334155;
        flex-shrink: 0;
    }
    .sheet-zoom-controls {
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }
    .sheet-zoom-btn {
        background: #1e293b;
        color: #f8fafc;
        border: 1px solid #475569;
        border-radius: 7px;
        padding: 0.35rem 0.55rem;
        font-size: 0.74rem;
        font-weight: 700;
        white-space: nowrap;
        cursor: pointer;
    }
    .sheet-zoom-btn.is-active {
        background: #2563eb;
        border-color: #3b82f6;
    }
    .sheet-zoom-viewport {
        flex: 1;
        overflow: auto;
        -webkit-overflow-scrolling: touch;
        touch-action: pan-x pan-y pinch-zoom;
        padding: 1rem;
    }
    .sheet-zoom-stage {
        position: relative;
        transform-origin: top left;
    }
    .sheet-zoom-stage .req-paper-sheet {
        width: 820px !important;
        max-width: 820px !important;
        margin: 0 !important;
        padding: 2rem 2.25rem !important;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.5) !important;
    }
    .mobile-sheet-scale-host .stti-signatures,
    .sheet-zoom-stage .stti-signatures {
        display: grid !important;
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
        gap: 1.5rem !important;
        margin-top: 2rem !important;
    }

    @media screen and (max-width: 768px) {
        .mobile-sheet-image-box {
            display: block !important;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 0.75rem;
            margin-bottom: 1.25rem;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.08);
        }
        .mobile-sheet-image-header {
            display: flex !important;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            margin-bottom: 0.65rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px dashed #cbd5e1;
        }
        .mobile-sheet-hint {
            font-size: 0.74rem;
            color: #475569;
            font-weight: 600;
        }
        .mobile-sheet-preview-scroll {
            width: 100%;
            overflow: auto;
            -webkit-overflow-scrolling: touch;
            touch-action: pan-x pan-y pinch-zoom;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #f1f5f9;
            padding: 0.35rem;
            cursor: zoom-in;
        }
        .mobile-sheet-scale-host {
            position: relative;
            overflow: hidden;
            margin: 0 auto;
        }
        .mobile-sheet-scale-host .req-paper-sheet {
            position: absolute !important;
            top: 0 !important;
            left: 0 !important;
            width: 820px !important;
            max-width: 820px !important;
            margin: 0 !important;
            transform-origin: top left !important;
            box-shadow: none !important;
            border: 1px solid #cbd5e1 !important;
        }
    }
    @media print {
        .sheet-zoom-modal,
        .mobile-sheet-image-header {
            display: none !important;
        }
        .mobile-sheet-image-box,
        .mobile-sheet-preview-scroll,
        .mobile-sheet-scale-host {
            display: block !important;
            position: static !important;
            width: 100% !important;
            height: auto !important;
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
            background: transparent !important;
            box-shadow: none !important;
            overflow: visible !important;
        }
        .mobile-sheet-scale-host .req-paper-sheet {
            position: static !important;
            transform: none !important;
            width: 100% !important;
            max-width: 100% !important;
            border: none !important;
            box-shadow: none !important;
        }
    }
    .mobile-sheet-scale-host .stti-items-table,
    .sheet-zoom-stage .stti-items-table {
        width: 100% !important;
        max-width: 100% !important;
        table-layout: fixed !important;
        border-collapse: collapse !important;
    }
    .mobile-sheet-scale-host .stti-items-table th,
    .mobile-sheet-scale-host .stti-items-table td,
    .sheet-zoom-stage .stti-items-table th,
    .sheet-zoom-stage .stti-items-table td {
        min-width: 0 !important;
        padding: 0.42rem 0.38rem !important;
        font-size: 0.76rem !important;
        white-space: normal !important;
        word-break: normal !important;
        overflow-wrap: break-word !important;
    }
    .mobile-sheet-scale-host .stti-items-table th:nth-child(1),
    .mobile-sheet-scale-host .stti-items-table td:nth-child(1),
    .sheet-zoom-stage .stti-items-table th:nth-child(1),
    .sheet-zoom-stage .stti-items-table td:nth-child(1) { width: 5% !important; }
    .mobile-sheet-scale-host .stti-items-table th:nth-child(2),
    .mobile-sheet-scale-host .stti-items-table td:nth-child(2),
    .sheet-zoom-stage .stti-items-table th:nth-child(2),
    .sheet-zoom-stage .stti-items-table td:nth-child(2) { width: 26% !important; }
    .mobile-sheet-scale-host .stti-items-table th:nth-child(3),
    .mobile-sheet-scale-host .stti-items-table td:nth-child(3),
    .sheet-zoom-stage .stti-items-table th:nth-child(3),
    .sheet-zoom-stage .stti-items-table td:nth-child(3) { width: 9% !important; }
    .mobile-sheet-scale-host .stti-items-table th:nth-child(4),
    .mobile-sheet-scale-host .stti-items-table td:nth-child(4),
    .sheet-zoom-stage .stti-items-table th:nth-child(4),
    .sheet-zoom-stage .stti-items-table td:nth-child(4) { width: 9% !important; }
    .mobile-sheet-scale-host .stti-items-table th:nth-child(5),
    .mobile-sheet-scale-host .stti-items-table td:nth-child(5),
    .sheet-zoom-stage .stti-items-table th:nth-child(5),
    .sheet-zoom-stage .stti-items-table td:nth-child(5) { width: 14% !important; white-space: nowrap !important; }
    .mobile-sheet-scale-host .stti-items-table th:nth-child(6),
    .mobile-sheet-scale-host .stti-items-table td:nth-child(6),
    .sheet-zoom-stage .stti-items-table th:nth-child(6),
    .sheet-zoom-stage .stti-items-table td:nth-child(6) { width: 15% !important; white-space: nowrap !important; }
    .mobile-sheet-scale-host .stti-items-table th:nth-child(7),
    .mobile-sheet-scale-host .stti-items-table td:nth-child(7),
    .sheet-zoom-stage .stti-items-table th:nth-child(7),
    .sheet-zoom-stage .stti-items-table td:nth-child(7) { width: 22% !important; }
    /* ==================== PENGESAHAN TANDA TANGAN SEJAJAR LURUS (DESKTOP & PRINT) ==================== */
    .stti-signatures {
        display: grid !important;
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
        align-items: stretch !important;
        gap: 1rem !important;
        width: 100% !important;
        margin-top: 1.75rem !important;
        text-align: center !important;
    }
    .stti-sig-col {
        display: flex !important;
        flex-direction: column !important;
        justify-content: space-between !important;
        align-items: center !important;
        width: 100% !important;
        padding: 0 0.5rem !important;
    }
    .stti-sig-head {
        min-height: 1.6rem !important;
        line-height: 1.3 !important;
        margin-bottom: 0.25rem !important;
        word-break: normal !important;
        overflow-wrap: normal !important;
        white-space: nowrap !important;
    }
    .dig-sig-box {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        height: 74px !important;
        width: 100% !important;
        margin: 0 auto 0.25rem !important;
    }
    .dig-sig-img {
        max-height: 68px !important;
        max-width: 170px !important;
        object-fit: contain !important;
        display: block !important;
    }
    .stti-sig-name {
        margin-top: 0 !important;
        padding-bottom: 0.2rem !important;
        border-bottom: 1.5px solid #1e293b !important;
        display: inline-block !important;
        min-width: 150px !important;
        font-weight: 700 !important;
        word-break: normal !important;
        overflow-wrap: normal !important;
        white-space: nowrap !important;
    }
    @media print {
        .dig-sig-box {
            display: none !important;
        }
        .stti-sig-name {
            margin-top: 3.6rem !important;
            min-width: 135px !important;
        }
    }
</style>
@endpush

@section('content')
@php
    $statusClass = match ($assetRequest->status) {
        'Disetujui', 'Dana Cair', 'Dikonfirmasi', 'Diterima' => 'approved',
        'Diverifikasi', 'Ditangguhkan' => 'borrowed',
        'Ditolak' => 'rejected',
        default => 'pending',
    };

    $allItems = $assetRequest->items;
    $allServices = $assetRequest->serviceItems;

    // Deteksi jenis barang untuk checkbox
    $hasHabisPakai = $allItems->contains(fn ($i) => ($i->sifat_barang ?? '') === 'Habis Pakai');
    $hasTidakHabisPakai = $allItems->contains(fn ($i) => ($i->sifat_barang ?? 'Tidak Habis Pakai') === 'Tidak Habis Pakai');
    $hasJasa = $allServices->isNotEmpty();

    // Deteksi kategori barang untuk checkbox
    $catText = strtolower(
        ($assetRequest->kategori_barang ?? '') . ' ' .
        $allItems->map(fn ($i) => ($i->category ?? '') . ' ' . ($i->assetType->name ?? ''))->implode(' ')
    );
    $isAtk = str_contains($catText, 'atk') || str_contains($catText, 'tulis');
    $isKonsumsi = str_contains($catText, 'konsumsi');
    $isAlat = str_contains($catText, 'alat') || str_contains($catText, 'komputer') || str_contains($catText, 'elektronik') || str_contains($catText, 'periferal') || str_contains($catText, 'mesin');
    $isFurniture = str_contains($catText, 'furniture') || str_contains($catText, 'mebel') || str_contains($catText, 'kursi') || str_contains($catText, 'meja');
    $isLainnya = !$isAtk && !$isKonsumsi && !$isAlat && !$isFurniture && ($allItems->isNotEmpty() || $allServices->isNotEmpty());
    $lainnyaLabel = $isLainnya ? ($assetRequest->kategori_barang ?: ($allItems->first()?->assetType?->name ?? $allItems->first()?->category ?? '')) : '';

    // Deteksi alasan pengajuan untuk checkbox
    $reasonType = $assetRequest->alasan_pengajuan ?? 'Pengadaan Baru';
    $isBaru = str_contains(strtolower($reasonType), 'baru');
    $isPenggantian = str_contains(strtolower($reasonType), 'ganti');
    $isPengisianKembali = str_contains(strtolower($reasonType), 'kembali') || str_contains(strtolower($reasonType), 'ulang');

    // Deteksi prioritas
    $prio = $assetRequest->priority ?? 'Normal';
@endphp

<div class="req-toolbar-top no-print">
    <x-back-button :href="route('requests.index')" title="Kembali ke Daftar Pengajuan" />
    <button type="button" class="btn btn-primary" onclick="window.print()">🖨️ Cetak Form Pengajuan</button>
</div>

<div id="mobileSheetImageBox" class="mobile-sheet-image-box">
    <div class="mobile-sheet-image-header no-print">
        <span class="mobile-sheet-hint">Pratinjau Form Pengajuan (cubit / tap untuk perbesar)</span>
        <button type="button" class="btn btn-primary" style="padding: 0.35rem 0.7rem; font-size: 0.76rem; border-radius: 7px; white-space: nowrap;" onclick="openSheetZoomModal()">Perbesar Gambar</button>
    </div>
    <div class="mobile-sheet-preview-scroll" id="mobileSheetScrollBox" onclick="openSheetZoomModal()">
        <div id="mobileSheetScaleHost" class="mobile-sheet-scale-host">
            <article class="req-paper-sheet" aria-label="Form Pengajuan Kebutuhan Barang STTI">
    {{-- KOP SURAT RESMI (TANPA GARIS TAMBAHAN) --}}
    <header class="req-letterhead">
        <img src="{{ asset('assets/kop-surat-stti-asli.jpg') }}" alt="Kop Surat Resmi Sekolah Tinggi Teknologi Indonesia">
    </header>

    <div class="req-doc-title-block">
        <h2>FORM<br>PENGAJUAN KEBUTUHAN BARANG</h2>
        <div class="req-doc-meta-pill no-print">
            No. Pengajuan: <strong>{{ $assetRequest->request_id }}</strong>
             | 
            <span class="status-badge {{ $statusClass }}">{{ $assetRequest->status_label }}</span>
        </div>
    </div>

    {{-- TABEL IDENTITAS & CHECKLIST SESUAI TEMPLATE RESMI STTI --}}
    <table class="stti-info-table">
        <tr>
            <td>Unit/Departemen</td>
            <td>{{ $assetRequest->unit->name ?? '-' }}</td>
        </tr>
        <tr>
            <td>Nama Pengusul</td>
            <td>{{ optional($assetRequest->requester)->name ?? '-' }}</td>
        </tr>
        <tr>
            <td>Jabatan</td>
            <td>{{ optional($assetRequest->requester)->level ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tanggal Pengajuan</td>
            <td>{{ $assetRequest->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td>Estimasi Anggaran Total</td>
            <td>Rp {{ number_format($assetRequest->total_estimated_price, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Anggaran Disetujui</td>
            <td>
                @if (in_array($assetRequest->status, ['Pending', 'Diverifikasi'], true))
                    <span style="color: #64748b; font-style: italic;">Menunggu Persetujuan</span>
                @else
                    <strong style="color: #15803d;">Rp {{ number_format($assetRequest->approved_total, 0, ',', '.') }}</strong>
                @endif
            </td>
        </tr>
        <tr>
            <td>Jenis Barang</td>
            <td>
                <div class="stti-chk-group">
                    <span class="stti-chk-item"><span class="stti-chk-box">{{ $hasHabisPakai ? '✓' : '' }}</span> Habis Pakai</span>
                    <span class="stti-chk-item"><span class="stti-chk-box">{{ $hasTidakHabisPakai ? '✓' : '' }}</span> Tidak Habis Pakai</span>
                    <span class="stti-chk-item"><span class="stti-chk-box">{{ $hasJasa ? '✓' : '' }}</span> Jasa</span>
                </div>
            </td>
        </tr>
        <tr>
            <td>Kategori Barang</td>
            <td>
                <div class="stti-chk-group">
                    <span class="stti-chk-item"><span class="stti-chk-box">{{ $isAtk ? '✓' : '' }}</span> ATK</span>
                    <span class="stti-chk-item"><span class="stti-chk-box">{{ $isKonsumsi ? '✓' : '' }}</span> Konsumsi</span>
                    <span class="stti-chk-item"><span class="stti-chk-box">{{ $isAlat ? '✓' : '' }}</span> Alat</span>
                    <span class="stti-chk-item"><span class="stti-chk-box">{{ $isFurniture ? '✓' : '' }}</span> Furniture</span>
                    <span class="stti-chk-item"><span class="stti-chk-box">{{ $isLainnya ? '✓' : '' }}</span> Lainnya : {{ $lainnyaLabel ?: '...........' }}</span>
                </div>
            </td>
        </tr>
        <tr>
            <td>Alasan Pengajuan</td>
            <td>
                <div class="stti-chk-group">
                    <span class="stti-chk-item"><span class="stti-chk-box">{{ $isBaru ? '✓' : '' }}</span> Pengadaan Baru</span>
                    <span class="stti-chk-item"><span class="stti-chk-box">{{ $isPenggantian ? '✓' : '' }}</span> Penggantian</span>
                    <span class="stti-chk-item"><span class="stti-chk-box">{{ $isPengisianKembali ? '✓' : '' }}</span> Pengisian Kembali</span>
                </div>
            </td>
        </tr>
        <tr>
            <td>Prioritas Kebutuhan</td>
            <td>
                <div class="stti-chk-group">
                    <span class="stti-chk-item"><span class="stti-chk-box">{{ str_contains(strtolower($prio), 'sangat') || str_contains(strtolower($prio), 'tinggi') ? '✓' : '' }}</span> Sangat Mendesak</span>
                    <span class="stti-chk-item"><span class="stti-chk-box">{{ strtolower($prio) === 'mendesak' || strtolower($prio) === 'sedang' ? '✓' : '' }}</span> Mendesak</span>
                    <span class="stti-chk-item"><span class="stti-chk-box">{{ strtolower($prio) === 'normal' || strtolower($prio) === 'rendah' ? '✓' : '' }}</span> Normal</span>
                </div>
            </td>
        </tr>
    </table>

    {{-- TABEL RINCIAN BARANG YANG DIBUTUHKAN --}}
    <div class="stti-section-label">RINCIAN BARANG YANG DIBUTUHKAN</div>
    <div class="table-wrapper" style="overflow-x:auto; -webkit-overflow-scrolling:touch; margin-bottom:1.5rem;">
    <table class="stti-items-table" style="margin-bottom:0;">
        <thead>
            <tr>
                <th style="width: 38px;">No.</th>
                <th>Nama Barang</th>
                <th style="width: 78px;">Kuantitas</th>
                <th style="width: 72px;">Satuan</th>
                <th style="width: 112px;">Harga</th>
                <th style="width: 118px;">Jumlah</th>
                <th style="width: 165px;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @php $rowNo = 1; @endphp
            @foreach ($allItems as $item)
                <tr>
                    <td class="center">{{ $rowNo++ }}</td>
                    <td>
                        {{ $item->item_name }}
                        @if ($item->specification)
                            <div style="font-size: 0.8rem;">({{ $item->specification }})</div>
                        @endif
                    </td>
                    <td class="center">{{ $item->quantity }}</td>
                    <td class="center">{{ $item->unit }}</td>
                    <td class="num">{{ $item->estimated_price_per_unit ? 'Rp ' . number_format($item->estimated_price_per_unit, 0, ',', '.') : '-' }}</td>
                    <td class="num">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    <td>
                        {{ $item->reason ?: $assetRequest->reason }}
                                                @php
                            $stPlain = match (strtolower(trim((string) ($item->approval_status ?? 'pending')))) {
                                'approved' => 'Disetujui',
                                'rejected' => 'Ditolak',
                                'deferred' => 'Ditangguhkan',
                                default => '',
                            };
                        @endphp
                        @if ($stPlain !== '')
                            <div style="font-size: 0.78rem; font-weight: 700;">({{ $stPlain }})</div>
                        @endif
                    </td>
                </tr>
            @endforeach
            @foreach ($allServices as $srv)
                <tr>
                    <td class="center">{{ $rowNo++ }}</td>
                    <td>
                        @php
    $catSlug = $srv->service_category ?? $assetRequest->service_category ?? null;
    $catText = $catSlug ? (\App\Models\ServiceRequestItem::CATEGORIES[$catSlug] ?? $catSlug) : 'Jasa';
@endphp
<strong>{{ $srv->item_name }}</strong> <em>({{ $catText }})</em>
                        @php
                            $sd = is_array($srv->service_data) ? $srv->service_data : [];
                            $detailLines = [];
                            if ($srv->specification) {
                                $detailLines[] = 'Spesifikasi: ' . $srv->specification;
                            }
                            if (!empty($sd['asset_id'])) {
                                $relAsset = $srv->relatedAsset ?? \App\Models\Asset::find($sd['asset_id']);
                                if ($relAsset) {
                                    $detailLines[] = 'Kode Aset: ' . $relAsset->asset_id;
                                }
                            }
                            if (!empty($sd['maintenance_type'])) $detailLines[] = 'Jenis: ' . $sd['maintenance_type'];
                            if (!empty($sd['location'])) $detailLines[] = 'Lokasi: ' . $sd['location'];
                            if (!empty($sd['participant_count'])) $detailLines[] = 'Peserta: ' . $sd['participant_count'] . ' orang';
                            if (!empty($sd['certification_target'])) $detailLines[] = 'Target: ' . $sd['certification_target'];
                            if (!empty($sd['duration']) && !empty($sd['duration_unit'])) $detailLines[] = 'Durasi: ' . $sd['duration'] . ' ' . $sd['duration_unit'];
                            if (!empty($sd['topic'])) $detailLines[] = 'Topik: ' . $sd['topic'];
                            if (!empty($sd['duration_days'])) $detailLines[] = 'Durasi: ' . $sd['duration_days'] . ' hari';
                            if (!empty($sd['start_date']) && !empty($sd['end_date'])) {
                                $detailLines[] = 'Jadwal: ' . \Carbon\Carbon::parse($sd['start_date'])->format('d/m/Y') . ' s/d ' . \Carbon\Carbon::parse($sd['end_date'])->format('d/m/Y');
                            }
                            if (!empty($sd['schedule_start']) && !empty($sd['schedule_end'])) {
                                $detailLines[] = 'Jadwal: ' . \Carbon\Carbon::parse($sd['schedule_start'])->format('d/m/Y') . ' s/d ' . \Carbon\Carbon::parse($sd['schedule_end'])->format('d/m/Y');
                            }
                            if (!empty($sd['target_date'])) {
                                $detailLines[] = 'Target Selesai: ' . \Carbon\Carbon::parse($sd['target_date'])->format('d/m/Y');
                            }
                        @endphp
                        @if (!empty($detailLines))
                            <ul style="margin: 0.25rem 0 0; padding-left: 1rem; font-size: 0.78rem; color: #111827 !important; line-height: 1.4;">
                                @foreach ($detailLines as $line)
                                    <li>{{ $line }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </td>
                    <td class="center">{{ $srv->quantity }}</td>
                    <td class="center">{{ $srv->unit }}</td>
                    <td class="num">{{ $srv->estimated_price_per_unit ? 'Rp ' . number_format($srv->estimated_price_per_unit, 0, ',', '.') : '-' }}</td>
                    <td class="num">Rp {{ number_format($srv->subtotal, 0, ',', '.') }}</td>
                    <td>{{ $srv->reason ?: $assetRequest->reason }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="5" class="center">TOTAL</td>
                <td class="num">Rp {{ number_format($assetRequest->total_estimated_price, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tbody>
    </table>
    </div>

    {{-- PENGESAHAN TANDA TANGAN SESUAI TEMPLATE RESMI STTI --}}
    @php
        $requesterUser = $assetRequest->requester;
        $verifierUser = $assetRequest->verifier
            ?? \App\Models\User::where('level', 'Sarpras')->whereHas('unit', fn ($q) => $q->where('name', 'LIKE', '%Pengadaan%'))->whereNotNull('signature_path')->first()
            ?? \App\Models\User::where('level', 'Sarpras')->whereHas('unit', fn ($q) => $q->where('name', 'LIKE', '%Pengadaan%'))->first();
        $approverUser = $assetRequest->approver
            ?? \App\Models\User::where('level', 'Rektor')->whereNotNull('signature_path')->first()
            ?? \App\Models\User::where('level', 'Rektor')->first();

        $requesterName = optional($requesterUser)->name ?? '-';
        $verifierName = optional($verifierUser)->name ?? '';
        $approverName = optional($approverUser)->name ?? 'Muhammad Sugiarto, M.M';

        $requesterSigUrl = optional($requesterUser)->signature_url;
        $verifierSigUrl = optional($verifierUser)->signature_url;
        $approverSigUrl = optional($approverUser)->signature_url;

        $isApprovedFinal = in_array($assetRequest->status, ['Disetujui', 'Dana Cair', 'Dikonfirmasi', 'Diterima', 'Selesai'], true) || !is_null($assetRequest->approved_at);
    @endphp
    <div class="stti-signatures">
        <div class="stti-sig-col">
            <div class="stti-sig-head">Dibuat :</div>
            <div class="dig-sig-box no-print">
                @if ($requesterSigUrl)
                    <img src="{{ $requesterSigUrl }}" alt="TTD {{ $requesterName }}" class="dig-sig-img">
                @endif
            </div>
            <div class="stti-sig-name">{{ $requesterName }}</div>
        </div>
        <div class="stti-sig-col">
            <div class="stti-sig-head">Penanggung Jawab</div>
            <div class="dig-sig-box no-print">
                @if (($assetRequest->verified_at || in_array($assetRequest->status, ['Diverifikasi', 'Disetujui', 'Dana Cair', 'Dikonfirmasi', 'Diterima', 'Selesai'], true)) && $verifierSigUrl)
                    <img src="{{ $verifierSigUrl }}" alt="TTD {{ $verifierName }}" class="dig-sig-img">
                @endif
            </div>
            <div class="stti-sig-name">{{ $verifierName !== '' ? $verifierName : "\u{00A0}" }}</div>
        </div>
        <div class="stti-sig-col">
            <div class="stti-sig-head">Disetujui : Ketua STTI</div>
            <div class="dig-sig-box no-print">
                @if ($isApprovedFinal && $approverSigUrl)
                    <img src="{{ $approverSigUrl }}" alt="TTD {{ $approverName }}" class="dig-sig-img">
                @endif
            </div>
            <div class="stti-sig-name solid-under">{{ $approverName }}</div>
        </div>
    </div>
</article>
        </div>
    </div>
</div>

<div id="sheetZoomModal" class="sheet-zoom-modal no-print" role="dialog" aria-modal="true">
    <div class="sheet-zoom-toolbar">
        <span style="font-size: 0.8rem; font-weight: 700; white-space: nowrap;">{{ $assetRequest->request_id }}</span>
        <div class="sheet-zoom-controls">
            <button type="button" class="sheet-zoom-btn" data-zoom="100" onclick="setSheetZoom(100)">100%</button>
            <button type="button" class="sheet-zoom-btn is-active" data-zoom="160" onclick="setSheetZoom(160)">160%</button>
            <button type="button" class="sheet-zoom-btn" data-zoom="220" onclick="setSheetZoom(220)">220%</button>
            <button type="button" class="sheet-zoom-btn" style="background: #dc2626; border-color: #ef4444;" onclick="closeSheetZoomModal()">Tutup</button>
        </div>
    </div>
    <div class="sheet-zoom-viewport" id="sheetZoomViewport">
        <div id="sheetZoomStage" class="sheet-zoom-stage"></div>
    </div>
</div>

{{-- PANEL WORKFLOW, ARSIP FPB & TOMBOL AKSI (NON-CETAK) --}}
<div class="req-action-panel no-print">
    @php
        $approvedAssetItems = $assetRequest->items->where('approval_status', 'approved');
        $hasPartialProgress = in_array($assetRequest->status, ['Dikonfirmasi', 'Diterima', 'Selesai'], true) && $approvedAssetItems->isNotEmpty();
        $totalApprovedUnits = $approvedAssetItems->sum('quantity');
        $totalReceivedUnits = $approvedAssetItems->sum(fn ($it) => min((int) $it->quantity, (int) ($it->received_quantity ?? 0)));
        $remainingUnits = max(0, $totalApprovedUnits - $totalReceivedUnits);
    @endphp

    @if ($hasPartialProgress && $remainingUnits > 0)
        <div style="margin-bottom: 1.25rem; padding: 1rem 1.2rem; background: rgba(245, 158, 11, 0.08); border: 1px solid rgba(245, 158, 11, 0.4); border-radius: 12px;">
            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 0.5rem;">
                <strong style="font-size: 0.92rem; color: #b45309;">Status Penerimaan Bertahap: {{ $totalReceivedUnits }} dari {{ $totalApprovedUnits }} Unit Diterima</strong>
                <span class="status-badge borrowed" style="font-size: 0.72rem;">Sisa {{ $remainingUnits }} Unit Menunggu Pengiriman</span>
            </div>
            <p style="margin: 0 0 0.65rem; font-size: 0.82rem; color: var(--text-secondary); line-height: 1.45;">
                Barang yang sudah tiba telah tercatat dan memiliki Form Penerimaan Barang (FPB) tersendiri. Apabila barang susulan telah tiba, klik tombol <strong>Registrasi Aset</strong> di bawah untuk mencatat sisa unit yang belum diterima.
            </p>
            <div style="display: grid; gap: 0.35rem; font-size: 0.8rem;">
                @foreach ($approvedAssetItems as $it)
                    @php
                        $recQty = min((int) $it->quantity, (int) ($it->received_quantity ?? 0));
                        $remQty = max(0, (int) $it->quantity - $recQty);
                    @endphp
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.38rem 0.65rem; background: var(--card-bg, #ffffff); border: 1px solid var(--border-color, #e2e8f0); border-radius: 7px;">
                        <span><strong>{{ $it->item_name }}</strong></span>
                        <span style="font-variant-numeric: tabular-nums; font-weight: 600; color: {{ $remQty === 0 ? '#15803d' : '#b45309' }};">
                            {{ $recQty }}/{{ $it->quantity }} {{ $it->unit }} {{ $remQty === 0 ? '(Lengkap)' : "(Sisa {$remQty} {$it->unit})" }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
    @if ($assetRequest->decisionEvents->isNotEmpty())
        <div class="data-table-container workflow-history-card" style="margin-bottom: 1.5rem;">
            <div class="table-header">
                <h3 class="table-title">Riwayat Workflow</h3>
            </div>
            <div class="wf-mobile-timeline">
                @foreach ($assetRequest->decisionEvents->reject(fn($e) => in_array($e->action, ['item_rolled_over', 'service_item_rolled_over'], true)) as $event)
                    @php
                        $eventItem = $event->assetRequestItem ?? $event->serviceRequestItem;
                        $itemName = $eventItem?->item_name;
                        $act = (string) $event->action;
                        $eventSentence = match ($act) {
                            'item_approved', 'service_item_approved' => $itemName ? "Item {$itemName} telah disetujui" : "Item telah disetujui",
                            'item_rejected', 'service_item_rejected' => $itemName ? "Item {$itemName} belum dapat disetujui" : "Item belum dapat disetujui",
                            'item_deferred', 'service_item_deferred' => $itemName ? "Item {$itemName} ditangguhkan sementara" : "Item ditangguhkan sementara",
                            'item_rolled_over', 'service_item_rolled_over' => $itemName ? "Item {$itemName} dialihkan ke periode berikutnya" : "Item dialihkan ke periode berikutnya",
                            'verified' => "Pengajuan sudah diperiksa dan diverifikasi",
                            'rejected' => "Pengajuan belum dapat disetujui",
                            'disbursed' => "Dana pengajuan telah dicairkan",
                            'confirmed', 'physically_confirmed' => "Penerimaan fisik barang telah dikonfirmasi",
                            'assets_received', 'received' => "Barang dan aset telah diterima serta didaftarkan ke inventaris",
                            'request_decisions_completed' => "Seluruh item pada pengajuan telah selesai ditinjau",
                            default => str($act)->replace('_', ' ')->title(),
                        };
                        $tone = match (true) {
                            str_contains($act, 'approved') || $act === 'disbursed' || $act === 'confirmed' || $act === 'request_decisions_completed' => 'ok',
                            str_contains($act, 'rejected') => 'no',
                            str_contains($act, 'deferred') || str_contains($act, 'rolled_over') => 'hold',
                            default => 'info',
                        };
                        $symbol = match ($tone) {
                            'ok' => '✓',
                            'no' => '✗',
                            'hold' => '⏸',
                            default => '•',
                        };
                        $actorName = optional($event->actor)->name ?? 'Sistem';
                        $actorInitial = mb_strtoupper(mb_substr(trim($actorName), 0, 1)) ?: 'S';
                    @endphp
                    <div class="wf-step tone-{{ $tone }}">
                        <div class="wf-step-rail">
                            <span class="wf-step-node">{{ $symbol }}</span>
                            @if (!$loop->last)
                                <span class="wf-step-line"></span>
                            @endif
                        </div>
                        <div class="wf-step-content">
                            <div class="wf-step-header">
                                <span class="wf-step-date">{{ $event->created_at?->format('d M Y, H:i') ?? '-' }}</span>
                                <span class="wf-step-user">
                                    <span class="wf-step-avatar">{{ $actorInitial }}</span>
                                    {{ $actorName }}
                                </span>
                            </div>
                            <div class="wf-step-heading">{{ $eventSentence }}</div>
                            @if ($event->notes && trim($event->notes) !== '-')
                                <div class="wf-step-quote">“{{ $event->notes }}”</div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="table-wrapper wf-desktop-table">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Tindakan</th>
                            <th>Aktor</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($assetRequest->decisionEvents->reject(fn($e) => in_array($e->action, ['item_rolled_over', 'service_item_rolled_over'], true)) as $event)
                            <tr>
                                <td>{{ $event->created_at?->format('d F Y H:i') ?? '-' }}</td>
                                                                <td>
                                    @php
                                        $rowItem = $event->assetRequestItem ?? $event->serviceRequestItem;
                                        $rowItemName = $rowItem ? $rowItem->item_name : null;
                                        $rowAction = (string) $event->action;
                                        $rowText = match ($rowAction) {
                                            'item_approved', 'service_item_approved' => $rowItemName ? "Item {$rowItemName} telah disetujui" : "Item telah disetujui",
                                            'item_rejected', 'service_item_rejected' => $rowItemName ? "Item {$rowItemName} belum dapat disetujui" : "Item belum dapat disetujui",
                                            'item_deferred', 'service_item_deferred' => $rowItemName ? "Item {$rowItemName} ditangguhkan sementara" : "Item ditangguhkan sementara",
                                            'item_rolled_over', 'service_item_rolled_over' => $rowItemName ? "Item {$rowItemName} dialihkan ke periode berikutnya" : "Item dialihkan ke periode berikutnya",
                                            'verified' => "Pengajuan sudah diperiksa dan diverifikasi",
                                            'rejected' => "Pengajuan belum dapat disetujui",
                                            'disbursed' => "Dana pengajuan telah dicairkan",
                                            'confirmed', 'physically_confirmed' => "Penerimaan fisik barang telah dikonfirmasi",
                            'assets_received', 'received' => "Barang dan aset telah diterima serta didaftarkan ke inventaris",
                                            'request_decisions_completed' => "Seluruh item pada pengajuan telah selesai ditinjau",
                                            default => str($rowAction)->replace('_', ' ')->title(),
                                        };
                                    @endphp
                                    {{ $rowText }}
                                </td>
                                <td>{{ optional($event->actor)->name ?? 'Pengguna dihapus' }}</td>
                                <td>{{ $event->notes ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if ($assetRequest->receipts && $assetRequest->receipts->count() > 0)
        <div class="data-table-container" style="margin-bottom: 1.5rem; padding: 1.25rem;">
            <h4 style="margin: 0 0 0.85rem;">📄 Dokumen Form Penerimaan Barang (FPB — STTI)</h4>
            <div style="display: flex; flex-direction: column; gap: 0.65rem;">
                @foreach ($assetRequest->receipts as $rcp)
                    <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem; padding: 0.75rem 1rem; border: 1px solid var(--border-color); border-radius: 8px;">
                        <div>
                            <strong>{{ $rcp->receipt_number }}</strong>
                            <span style="color: var(--text-secondary); font-size: 0.85rem;"> - {{ $rcp->received_date->format('d M Y') }} - Penerima: {{ $rcp->receiver_name }}</span>
                        </div>
                        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: center;">
                            <a href="{{ route('asset-receipts.pdf', $rcp) }}" class="btn btn-secondary" style="padding: 0.35rem 0.7rem; font-size: 0.82rem;">🖨️ Cetak Form PDF</a>
                            @if ($rcp->signed_file_path)
                                <a href="{{ route('receipts.download', $rcp) }}" class="btn btn-primary" style="padding: 0.35rem 0.7rem; font-size: 0.82rem;">⬇️ Unduh Scan</a>
                            @endif
                            @can('receive', $assetRequest)
                                <form method="POST" action="{{ route('receipts.upload', $rcp) }}" enctype="multipart/form-data" style="display: inline-flex; gap: 0.35rem; align-items: center;">
                                    @csrf
                                    <input type="file" name="signed_file" accept=".pdf,.jpg,.jpeg,.png" required style="font-size: 0.78rem; max-width: 175px;">
                                    <button type="submit" class="btn btn-secondary" style="padding: 0.35rem 0.65rem; font-size: 0.8rem;">📤 {{ $rcp->signed_file_path ? 'Ganti' : 'Unggah' }}</button>
                                </form>
                            @endcan
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div style="display: flex; gap: 0.75rem; flex-wrap: wrap; margin-top: 1.25rem; align-items: center;">
            @if (in_array($assetRequest->status, ['Disetujui', 'Dana Cair']))
            @can('show-procurement-offer-management-link')
                @can('viewAny', [App\Models\ProcurementOffer::class, $assetRequest])
                    <a href="{{ route('procurement.index', $assetRequest) }}" class="btn btn-secondary">Kelola Penawaran Vendor</a>
                @endcan
            @endcan
        @endif

        @can('verify', $assetRequest)
            <form action="{{ route('requests.verify', $assetRequest) }}" method="POST"
                style="width: 100%; max-width: 640px; background: var(--card-bg, #ffffff); border: 1px solid var(--border-color, #cbd5e1); border-radius: 10px; padding: 1.25rem; text-align: left; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);">
                @csrf
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label for="verification_notes" style="display: block; font-weight: 600; margin-bottom: 0.4rem;">
                        Catatan Verifikasi <span style="font-weight: 400; color: var(--text-secondary);">(Opsional, tampil pada Riwayat Workflow)</span>
                    </label>
                    <textarea id="verification_notes" name="verification_notes" class="form-control" rows="3"
                        placeholder="Tuliskan catatan pemeriksaan spesifikasi, kelengkapan, atau estimasi harga...">{{ old('verification_notes') }}</textarea>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                    <button type="submit" class="btn btn-success" onclick="return confirm('Simpan catatan dan verifikasi pengajuan ini?')">✓ Verifikasi Pengajuan</button>
                </div>
            </form>
        @endcan

        <div class="workflow-actions-bar" style="display: flex; flex-wrap: wrap; gap: 0.65rem; margin-top: 1rem; align-items: center;">
        @can('approve', $assetRequest)
            <a href="{{ route('requests.approval', $assetRequest) }}" class="btn btn-secondary">Tinjau Item</a>
            <form method="POST" action="{{ route('requests.approve', $assetRequest) }}">
                @csrf
                <button type="submit" class="btn btn-primary">✓ Setujui Semua Item Pending</button>
            </form>
        @endcan

        @can('reject', $assetRequest)
            <button type="button" class="btn btn-danger" onclick="showRejectModal()">✗ Tolak</button>
        @endcan

        @can('disburse', $assetRequest)
            <form method="POST" action="{{ route('requests.disburse', $assetRequest) }}">
                @csrf
                <button type="submit" class="btn btn-primary">✓ Konfirmasi Dana Cair</button>
            </form>
        @endcan

        </div></div>

        @can('confirmPhysical', $assetRequest)
            <form method="POST" action="{{ route('requests.confirm', $assetRequest) }}">
                @csrf
                <button type="submit" class="btn btn-success" onclick="return confirm('Konfirmasi seluruh barang yang disetujui telah diterima secara fisik?')">✓ Konfirmasi Fisik</button>
            </form>
        @endcan

        @can('receive', $assetRequest)
            <a href="{{ route('requests.receive.form', $assetRequest) }}" class="btn btn-primary">Registrasi Aset</a>
        @endcan
    </div>
</div>

{{-- MODAL REJECT --}}
<div id="rejectModal" class="modal no-print">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Tolak Pengajuan</h3>
            <button type="button" class="modal-close" onclick="closeRejectModal()">&times;</button>
        </div>
        <form method="POST" action="{{ route('requests.reject', $assetRequest) }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Alasan penolakan *</label>
                <textarea name="notes" class="form-control" rows="3" required></textarea>
            </div>
            <div class="form-actions">
                <button type="button" class="btn btn-secondary" onclick="closeRejectModal()">Batal</button>
                <button type="submit" class="btn btn-danger">Tolak semua item pending</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function showRejectModal() {
    document.getElementById('rejectModal').classList.add('active');
}
function closeRejectModal() {
    document.getElementById('rejectModal').classList.remove('active');
}
</script>
@endpush

<script>
    window.fitMobileSheetPreview = function () {
        const host = document.getElementById('mobileSheetScaleHost');
        const scrollBox = document.getElementById('mobileSheetScrollBox');
        if (!host || !scrollBox) return;
        const sheet = host.querySelector('.req-paper-sheet');
        if (!sheet) return;

        if (window.innerWidth > 768) {
            host.style.width = '';
            host.style.height = '';
            sheet.style.transform = '';
            return;
        }

        const paperWidth = 820;
        const availableWidth = Math.max(260, scrollBox.clientWidth - 10);
        const scale = availableWidth / paperWidth;
        const paperHeight = Math.max(980, sheet.scrollHeight);

        host.style.width = Math.round(paperWidth * scale) + 'px';
        host.style.height = Math.round(paperHeight * scale) + 'px';
        sheet.style.transform = 'scale(' + scale + ')';
    };

    window.setSheetZoom = function (percent) {
        const stage = document.getElementById('sheetZoomStage');
        const viewport = document.getElementById('sheetZoomViewport');
        if (!stage || !viewport) return;
        const sheet = stage.querySelector('.req-paper-sheet');
        if (!sheet) return;

        document.querySelectorAll('.sheet-zoom-btn[data-zoom]').forEach(btn => {
            btn.classList.toggle('is-active', Number(btn.dataset.zoom) === percent);
        });

        const paperWidth = 820;
        const baseScale = Math.max(280, viewport.clientWidth - 24) / paperWidth;
        const finalScale = baseScale * (percent / 100);
        const paperHeight = Math.max(980, sheet.scrollHeight);

        stage.style.width = Math.round(paperWidth * finalScale) + 'px';
        stage.style.height = Math.round(paperHeight * finalScale) + 'px';
        sheet.style.transformOrigin = 'top left';
        sheet.style.transform = 'scale(' + finalScale + ')';
    };

    window.openSheetZoomModal = function () {
        if (window.innerWidth > 768) return;
        const modal = document.getElementById('sheetZoomModal');
        const stage = document.getElementById('sheetZoomStage');
        const sourceSheet = document.querySelector('#mobileSheetScaleHost .req-paper-sheet');
        if (!modal || !stage || !sourceSheet) return;

        stage.innerHTML = '';
        const clone = sourceSheet.cloneNode(true);
        clone.style.position = 'static';
        stage.appendChild(clone);

        modal.style.display = 'flex';
        window.setSheetZoom(160);
    };

    window.closeSheetZoomModal = function () {
        const modal = document.getElementById('sheetZoomModal');
        if (modal) modal.style.display = 'none';
    };

    window.addEventListener('load', window.fitMobileSheetPreview);
    window.addEventListener('resize', window.fitMobileSheetPreview);
    document.addEventListener('DOMContentLoaded', () => {
        window.fitMobileSheetPreview();
        setTimeout(window.fitMobileSheetPreview, 150);
    });
</script>

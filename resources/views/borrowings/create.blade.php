@extends('layouts.app')

@section('title', 'Permohonan Peminjaman Aset')
@section('page-title', 'Permohonan Peminjaman')

@section('content')
<style>
    .brw-form-card {
        max-width: 1000px;
        margin: auto;
        padding: 1.5rem 1.75rem;
    }
    .brw-form-header {
        padding: 0 0 1rem !important;
        margin-bottom: 1.25rem !important;
        border-bottom: 1px solid var(--border-color, #e2e8f0) !important;
        background: transparent !important;
        box-shadow: none !important;
    }
    .brw-category-tabs {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.55rem;
    }
    @media (max-width: 640px) {
        .brw-category-tabs {
            grid-template-columns: 1fr;
            gap: 0.45rem;
        }
    }
    .brw-cross-unit-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
        padding: 0.85rem 1rem;
        margin: 0.65rem 0 0.9rem;
        background: rgba(37, 99, 235, 0.05);
        border: 1px solid rgba(37, 99, 235, 0.22);
        border-radius: 10px;
    }
    .brw-cross-unit-info {
        font-size: 0.82rem;
        color: var(--text-primary);
        line-height: 1.4;
        max-width: 520px;
    }
    .brw-unit-filter-box {
        min-width: 240px;
        flex: 1;
        max-width: 320px;
    }
    .brw-item-card {
        border: 1px solid var(--border-color, #cbd5e1);
        border-radius: 10px;
        padding: 1rem;
        margin: 0.75rem 0;
        background: var(--card-bg, #ffffff);
    }
    .brw-item-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.65rem;
    }
    .brw-item-badge {
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--primary-color, #2563eb);
    }
    .brw-remove-btn {
        padding: 0.25rem 0.65rem;
        font-size: 0.76rem;
        border-radius: 6px;
    }

    /* Searchable Cross-Unit Asset Picker */
    .brw-asset-picker {
        position: relative;
        width: 100%;
    }
    .brw-picker-trigger {
        width: 100%;
        min-height: 42px;
        padding: 0.52rem 2.25rem 0.52rem 0.8rem;
        background: var(--card-bg, #ffffff);
        color: var(--text-primary, #0f172a);
        border: 1px solid var(--border-color, #cbd5e1);
        border-radius: 8px;
        font-family: inherit;
        font-size: 0.86rem;
        line-height: 1.38;
        text-align: left;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
    }
    .brw-picker-trigger.is-placeholder {
        color: var(--text-secondary, #64748b);
    }
    .brw-picker-backdrop {
        display: none;
    }
    .brw-picker-panel {
        position: absolute;
        left: 0;
        right: 0;
        top: calc(100% + 5px);
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #cbd5e1);
        border-radius: 11px;
        box-shadow: 0 16px 36px rgba(15, 23, 42, 0.2);
        z-index: 10060;
        display: none;
        overflow: hidden;
    }
    .brw-asset-picker.is-open .brw-picker-panel {
        display: block;
    }
    .brw-asset-picker.is-open.open-upward .brw-picker-panel {
        top: auto;
        bottom: calc(100% + 5px);
    }
    .brw-picker-sheet-head {
        display: none;
    }
    .brw-picker-search-wrap {
        padding: 0.55rem 0.65rem;
        background: var(--light-bg, #f8fafc);
        border-bottom: 1px solid var(--border-color, #e2e8f0);
    }
    .brw-picker-search {
        width: 100%;
        padding: 0.45rem 0.7rem;
        border: 1px solid var(--border-color, #cbd5e1);
        border-radius: 7px;
        font-size: 0.84rem;
        background: var(--card-bg, #ffffff);
        color: var(--text-primary);
    }
    .brw-picker-meta {
        padding: 0.35rem 0.7rem;
        font-size: 0.71rem;
        font-weight: 600;
        color: var(--text-secondary);
        background: var(--light-bg, #f8fafc);
        border-bottom: 1px solid var(--border-color, #e2e8f0);
    }
    .brw-picker-list {
        max-height: 265px;
        overflow-y: auto;
        padding: 0.3rem;
    }
    .brw-picker-opt {
        padding: 0.55rem 0.7rem;
        border-radius: 7px;
        cursor: pointer;
        border-bottom: 1px solid rgba(148, 163, 184, 0.14);
    }
    .brw-picker-opt:last-child {
        border-bottom: none;
    }
    .brw-picker-opt:hover {
        background: rgba(37, 99, 235, 0.08);
    }
    .brw-picker-opt.is-selected {
        background: rgba(37, 99, 235, 0.14);
    }
    .brw-picker-opt.is-duplicate {
        opacity: 0.48;
        cursor: not-allowed;
        pointer-events: none;
    }
    .brw-opt-title {
        font-size: 0.84rem;
        font-weight: 700;
        color: var(--text-primary);
        line-height: 1.35;
    }
    .brw-opt-sub {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.35rem;
        margin-top: 0.2rem;
        font-size: 0.73rem;
        color: var(--text-secondary);
    }
    .brw-unit-tag {
        display: inline-block;
        padding: 0.12rem 0.48rem;
        border-radius: 999px;
        font-size: 0.69rem;
        font-weight: 700;
        background: rgba(37, 99, 235, 0.11);
        color: var(--primary-color, #2563eb);
    }

    body.dark-mode .brw-picker-trigger,
    body.dark-mode .brw-picker-panel,
    body.dark-mode .brw-picker-search {
        background: #1e293b;
        color: #f1f5f9;
        border-color: #334155;
    }
    body.dark-mode .brw-picker-search-wrap,
    body.dark-mode .brw-picker-meta {
        background: #0f172a;
        border-bottom-color: #334155;
    }

    @media (max-width: 768px) {
        .brw-form-card {
            padding: 1rem 1rem 4.25rem;
        }
        div.table-header.brw-form-header {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 0.5rem !important;
        }
        div.table-header.brw-form-header h3 {
            margin: 0 !important;
            font-size: 0.96rem !important;
            line-height: 1.25 !important;
        }
        div.table-header.brw-form-header a.btn {
            width: auto !important;
            min-width: 0 !important;
            padding: 0.35rem 0.72rem !important;
            font-size: 0.76rem !important;
            white-space: nowrap !important;
            flex-shrink: 0 !important;
        }
        .brw-form-header h3 {
            font-size: 0.98rem !important;
        }
        .brw-form-header .btn {
            width: auto !important;
            padding: 0.36rem 0.75rem !important;
            font-size: 0.78rem !important;
            white-space: nowrap !important;
            flex-shrink: 0 !important;
        }
        .brw-unit-filter-box {
            max-width: 100%;
            width: 100%;
        }
        .brw-asset-picker.is-open .brw-picker-backdrop {
            display: block;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(2px);
            z-index: 10058;
        }
        .brw-asset-picker.is-open .brw-picker-panel,
        .brw-asset-picker.is-open.open-upward .brw-picker-panel {
            position: fixed;
            left: 0;
            right: 0;
            top: auto;
            bottom: 0;
            border-radius: 18px 18px 0 0;
            border: none;
            z-index: 10060;
        }
        .brw-picker-sheet-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.85rem 1rem 0.65rem;
            border-bottom: 1px solid var(--border-color);
            font-weight: 700;
            font-size: 0.9rem;
        }
        .brw-picker-close {
            background: var(--light-bg, #f1f5f9);
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            font-size: 1.1rem;
            color: var(--text-secondary);
            cursor: pointer;
        }
        .brw-picker-list {
            max-height: 55vh;
        }
    }

    textarea.wa-autogrow {
        font-family: inherit !important;
        resize: none !important;
        overflow-y: hidden !important;
        min-height: 40px !important;
        max-height: 220px !important;
        height: auto;
        line-height: 1.45 !important;
        padding-top: 0.52rem !important;
        padding-bottom: 0.52rem !important;
        white-space: pre-wrap !important;
        word-break: break-word !important;
        transition: height 0.08s ease;
    }

    .brw-dp-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.85rem 0.9rem;
        align-items: end;
    }
    .brw-dp-grid .form-group {
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        margin: 0 !important;
        min-width: 0;
    }
    .brw-dp-grid label {
        font-size: 0.82rem;
        font-weight: 700;
        margin-bottom: 0.32rem;
        line-height: 1.25;
        display: block;
    }
    .brw-dp-grid .form-control,
    .brw-dp-grid .ss-wrapper,
    .brw-dp-grid .ss-trigger,
    #brwUnifiedApplicantCard textarea.wa-autogrow {
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        margin: 0 !important;
    }
    .brw-dp-grid input.form-control,
    .brw-dp-grid select.form-control,
    .brw-dp-grid .ss-trigger {
        height: 40px !important;
        min-height: 40px !important;
    }
    @media screen and (max-width: 1024px) {
        .brw-dp-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
        }
    }
    .brw-dp-grid .ss-wrapper {
        display: block !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    @media screen and (max-width: 600px) {
        #brwUnifiedApplicantCard {
            padding: 0.8rem 0.85rem !important;
        }
        .brw-dp-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 0.6rem 0.55rem !important;
        }
        .brw-dp-grid .brw-dp-span2-mobile {
            grid-column: 1 / -1 !important;
        }
    }

    #brwUnifiedApplicantCard .form-control,
    #brwUnifiedApplicantCard input.form-control,
    #brwUnifiedApplicantCard select.form-control,
    #brwUnifiedApplicantCard textarea.form-control,
    #brwUnifiedApplicantCard .ss-trigger,
    #brwRoomSection .form-control,
    #brwRoomSection .ss-trigger {
        font-size: 0.85rem !important;
        line-height: 1.4 !important;
    }
    #brwUnifiedApplicantCard .form-control::placeholder,
    #brwUnifiedApplicantCard textarea::placeholder,
    #brwRoomSection .form-control::placeholder {
        font-size: 0.82rem !important;
        opacity: 0.72 !important;
    }
    @media screen and (max-width: 600px) {
        #brwUnifiedApplicantCard {
            margin-top: 0.95rem !important;
            padding: 0.95rem 0 0 !important;
            border: none !important;
            border-top: 1px solid var(--border-color) !important;
            border-radius: 0 !important;
            background: transparent !important;
        }
        .brw-dp-grid {
            align-items: end !important;
        }
        .brw-dp-grid label {
            font-size: 0.78rem !important;
        }
    }

        /* Tata Letak Dokumen Resmi E-04_Form_Permohonan_Penggunaan_Lab_STTI.docx (100% Identik) */
    .e04-sheet {
        margin-top: 1rem;
        padding: 1.35rem 1.5rem;
        border: 1.5px solid var(--border-color);
        border-radius: 12px;
        background: var(--card-background);
        font-family: "Times New Roman", Georgia, serif;
    }
    .e04-kop-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 1rem;
    }
    .e04-kop-table td {
        border: 1.5px solid var(--text-primary);
        padding: 0.45rem 0.65rem;
        text-align: center;
        vertical-align: middle;
    }
    .e04-kop-logo {
        width: 24%;
    }
    .e04-kop-logo img {
        max-height: 84px;
        width: auto;
        display: inline-block;
    }
    .e04-kop-title {
        font-weight: 700;
        font-size: 0.98rem;
        line-height: 1.3;
        text-transform: uppercase;
        color: var(--text-primary);
    }
    .e04-kop-subtitle {
        font-weight: 700;
        font-size: 0.88rem;
        text-transform: none;
        margin-top: 0.15rem;
    }
    .e04-kop-meta {
        font-size: 0.78rem;
        line-height: 1.3;
    }
    .e04-kop-meta strong {
        display: block;
        text-decoration: underline;
        margin-bottom: 0.1rem;
    }
    .e04-sec-title {
        font-weight: 700;
        font-size: 0.92rem;
        text-transform: uppercase;
        color: var(--text-primary);
        margin: 0.95rem 0 0.35rem;
    }
    .e04-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 0.5rem;
        font-family: inherit;
    }
    .e04-table td {
        border: 1px solid var(--text-primary);
        padding: 0.2rem 0.45rem;
        vertical-align: middle;
        font-size: 0.88rem;
        line-height: 1.25;
    }
    .e04-table td.e04-lbl {
        width: 30%;
        font-weight: 400;
    }
    .e04-table td.e04-sep {
        width: 3%;
        text-align: center;
        font-weight: 700;
    }
    .e04-table td.e04-val {
        width: 67%;
    }
    .e04-table .form-control,
    .e04-table textarea.wa-autogrow {
        width: 100% !important;
        border: 1px dashed transparent !important;
        background: transparent !important;
        padding: 0.12rem 0.3rem !important;
        min-height: 24px !important;
        height: 24px;
        box-shadow: none !important;
        border-radius: 3px !important;
        font-family: "Times New Roman", Georgia, serif !important;
        font-size: 0.9rem !important;
        line-height: 1.25 !important;
    }
    .e04-table .form-control:hover,
    .e04-table .form-control:focus,
    .e04-table textarea.wa-autogrow:hover,
    .e04-table textarea.wa-autogrow:focus {
        border-color: var(--border-color) !important;
        background: var(--light-bg) !important;
    }
    .e04-inline-pair {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.35rem;
    }
    .e04-strike-group {
        display: inline-flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.25rem;
        padding: 0.05rem 0.25rem;
    }
    .e04-strike-opt {
        position: relative;
        display: inline-block;
        cursor: pointer;
        padding: 0.05rem 0.18rem;
        border-radius: 3px;
        font-weight: 500;
        color: var(--text-primary);
        background: transparent !important;
        border: none !important;
        user-select: none;
        transition: color 0.22s ease, opacity 0.22s ease, background-color 0.18s ease;
    }
    .e04-strike-opt::after {
        content: "";
        position: absolute;
        left: 0;
        top: 52%;
        width: 0%;
        height: 1.8px;
        background-color: currentColor;
        transform: translateY(-50%);
        transition: width 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        pointer-events: none;
    }
    .e04-strike-opt:hover {
        background-color: rgba(148, 163, 184, 0.14) !important;
    }
    .e04-strike-opt.is-struck {
        color: var(--text-secondary);
        opacity: 0.72;
    }
    .e04-strike-opt.is-struck::after {
        width: 100%;
    }
    .e04-strike-opt.is-final-choice {
        font-weight: 700;
        color: var(--text-primary);
        opacity: 1;
    }
    .e04-strike-hint {
        display: inline-block;
        margin-left: 0.5rem;
        font-size: 0.74rem;
        font-style: italic;
        color: var(--text-secondary);
    }
    .e04-strike-opt:hover {
        opacity: 1;
    }
    .e04-bg-box {
        border: 1px solid var(--text-primary);
        min-height: 68px;
        padding: 0.45rem 0.6rem;
        background: var(--card-background);
    }
    .e04-bg-box textarea {
        width: 100% !important;
        border: none !important;
        background: transparent !important;
        padding: 0.15rem !important;
        box-shadow: none !important;
        font-family: "Times New Roman", Georgia, serif !important;
        font-size: 0.92rem !important;
    }
    .e04-status-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 2.25rem;
        padding: 0.35rem 0.15rem;
        font-size: 0.92rem;
        color: var(--text-primary);
    }
    .e04-sign-open-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.75rem;
        text-align: center;
        margin-top: 0.45rem;
        font-size: 0.9rem;
        color: var(--text-primary);
    }
    .e04-sign-open-col {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .e04-sign-open-space {
        height: 54px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-secondary);
        font-style: italic;
        font-size: 0.76rem;
    }
    .e04-footnote {
        margin-top: 0.85rem;
        font-size: 0.82rem;
        color: var(--text-primary);
        line-height: 1.45;
    }
    @media screen and (max-width: 680px) {
        .e04-sheet {
            padding: 0.85rem 0.75rem;
        }
        .e04-kop-table td {
            padding: 0.35rem 0.35rem;
            font-size: 0.74rem;
        }
        .e04-kop-title {
            font-size: 0.82rem;
        }
        .e04-table td.e04-lbl {
            width: 36%;
            font-size: 0.8rem;
        }
        .e04-table td.e04-val {
            width: 61%;
        }
        .e04-inline-pair {
            grid-template-columns: 1fr;
        }
        .e04-sign-open-grid {
            font-size: 0.78rem;
            gap: 0.4rem;
        }
    }

    .e04-table textarea.wa-autogrow {
        min-height: 24px !important;
        height: 24px !important;
        padding-top: 0.1rem !important;
        padding-bottom: 0.1rem !important;
    }

    /* Denah Arsitektural Interaktif 20 PC Lab Komputer */
    .lab-map-wrap {
        margin: 0.75rem 0 0.95rem;
        padding: 0.95rem 1rem;
        border: 1.5px solid #94a3b8;
        border-radius: 12px;
        background-color: #f4f8fc;
        background-image:
            linear-gradient(to right, rgba(59, 130, 246, 0.09) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(59, 130, 246, 0.09) 1px, transparent 1px);
        background-size: 16px 16px;
        font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;
    }
    html.dark-mode .lab-map-wrap,
    body.dark-mode .lab-map-wrap {
        background-color: #0b1324;
        border-color: #334155;
        background-image:
            linear-gradient(to right, rgba(96, 165, 250, 0.08) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(96, 165, 250, 0.08) 1px, transparent 1px);
    }
    .lab-map-topbar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 0.65rem;
        margin-bottom: 0.6rem;
        padding-bottom: 0.55rem;
        border-bottom: 1px dashed rgba(59, 130, 246, 0.3);
    }
    .lab-map-legend {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 0.85rem;
        font-size: 0.75rem;
        color: var(--text-secondary);
        margin-bottom: 0.65rem;
    }
    .lab-map-legend span {
        display: inline-flex;
        align-items: center;
        gap: 0.32rem;
    }
    .lab-dot { width: 12px; height: 12px; border-radius: 3px; display: inline-block; }
    .lab-blueprint-title {
        text-align: center;
        font-weight: 800;
        font-size: 0.92rem;
        color: #1e3a5f;
        margin-bottom: 0.55rem;
    }
    html.dark-mode .lab-blueprint-title,
    body.dark-mode .lab-blueprint-title { color: #cbd5e1; }
    .lab-room-scroll { overflow-x: auto; padding-bottom: 0.25rem; }
    .lab-room-wall {
        position: relative;
        min-width: 560px;
        max-width: 680px;
        margin: 0 auto;
        padding: 10px;
        border: 2px solid #2b4c7e;
        background: repeating-linear-gradient(
            -45deg,
            rgba(43, 76, 126, 0.14),
            rgba(43, 76, 126, 0.14) 3px,
            rgba(255, 255, 255, 0.85) 3px,
            rgba(255, 255, 255, 0.85) 6px
        );
    }
    html.dark-mode .lab-room-wall,
    body.dark-mode .lab-room-wall {
        border-color: #60a5fa;
        background: repeating-linear-gradient(
            -45deg,
            rgba(96, 165, 250, 0.18),
            rgba(96, 165, 250, 0.18) 3px,
            rgba(15, 23, 42, 0.9) 3px,
            rgba(15, 23, 42, 0.9) 6px
        );
    }
    .lab-room-interior {
        position: relative;
        border: 2px solid #2b4c7e;
        background-color: rgba(255, 255, 255, 0.92);
        background-image:
            linear-gradient(to right, rgba(59, 130, 246, 0.07) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(59, 130, 246, 0.07) 1px, transparent 1px);
        background-size: 14px 14px;
        padding: 0 1.25rem 1.15rem;
    }
    html.dark-mode .lab-room-interior,
    body.dark-mode .lab-room-interior {
        border-color: #60a5fa;
        background-color: rgba(15, 23, 42, 0.94);
    }
    .lab-whiteboard-bar {
        width: 46%;
        margin: -2px auto 0;
        border: 2px solid #2b4c7e;
        border-top: 4px solid #2b4c7e;
        background: #ffffff;
        color: #1e3a5f;
        text-align: center;
        font-size: 0.74rem;
        font-weight: 700;
        padding: 0.2rem 0.5rem;
    }
    html.dark-mode .lab-whiteboard-bar,
    body.dark-mode .lab-whiteboard-bar {
        border-color: #60a5fa;
        background: #1e293b;
        color: #e2e8f0;
    }
    .lab-front-area {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-top: 0.35rem;
        margin-bottom: 1.05rem;
    }
    .lab-lecturer-unit {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-left: 0.5rem;
    }
    .lab-lecturer-desk {
        width: 96px;
        height: 36px;
        border: 1.8px solid #2b4c7e;
        background: repeating-linear-gradient(
            -45deg,
            rgba(43, 76, 126, 0.12),
            rgba(43, 76, 126, 0.12) 3px,
            #ffffff 3px,
            #ffffff 6px
        );
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.64rem;
        font-weight: 700;
        color: #1e3a5f;
    }
    html.dark-mode .lab-lecturer-desk,
    body.dark-mode .lab-lecturer-desk {
        border-color: #60a5fa;
        background: #1e293b;
        color: #cbd5e1;
    }
    .lab-door-wrap {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        margin-right: -1.25rem;
    }
    .lab-door-label {
        font-size: 0.72rem;
        font-weight: 700;
        color: #1e3a5f;
        text-align: right;
        line-height: 1.15;
    }
    html.dark-mode .lab-door-label,
    body.dark-mode .lab-door-label { color: #cbd5e1; }
    .lab-door-swing {
        width: 38px;
        height: 38px;
        border-top: 2px solid #2b4c7e;
        border-left: 1.5px dashed #2b4c7e;
        border-bottom-left-radius: 38px;
        background: rgba(59, 130, 246, 0.06);
    }
    html.dark-mode .lab-door-swing,
    body.dark-mode .lab-door-swing {
        border-top-color: #60a5fa;
        border-left-color: #60a5fa;
    }
    .lab-grid-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1.5rem;
        margin-bottom: 0.9rem;
    }
    .lab-desk-unit {
        display: inline-flex;
        border: 1.8px solid #2b4c7e;
        background: #ffffff;
    }
    html.dark-mode .lab-desk-unit,
    body.dark-mode .lab-desk-unit {
        border-color: #60a5fa;
        background: #0f172a;
    }
    .lab-pc-slot {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .lab-pc-btn {
        width: 76px;
        padding: 0.35rem 0.25rem 0.28rem;
        border: none;
        border-right: 1.5px solid #2b4c7e;
        background: rgba(16, 185, 129, 0.1);
        color: #1e3a5f;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        transition: all 0.14s ease;
    }
    .lab-pc-slot:last-child .lab-pc-btn { border-right: none; }
    html.dark-mode .lab-pc-btn,
    body.dark-mode .lab-pc-btn {
        border-right-color: #60a5fa;
        color: #e2e8f0;
        background: rgba(16, 185, 129, 0.14);
    }
    .lab-pc-btn:hover:not(:disabled) { background: rgba(37, 99, 235, 0.18); }
    .lab-pc-btn.is-selected { background: #2563eb !important; color: #ffffff !important; }
    .lab-pc-btn.is-occupied { background: #e2e8f0 !important; color: #64748b !important; cursor: not-allowed; }
    html.dark-mode .lab-pc-btn.is-occupied,
    body.dark-mode .lab-pc-btn.is-occupied { background: #1e293b !important; color: #64748b !important; }
    .lab-pc-btn.is-maintenance { background: #fef3c7 !important; color: #b45309 !important; cursor: not-allowed; }
    .lab-pc-btn.is-blocked { opacity: 0.45; cursor: not-allowed; }
    .lab-pc-num { font-weight: 800; font-size: 0.74rem; margin-top: 0.15rem; line-height: 1.1; }
    .lab-pc-sub { font-size: 0.6rem; opacity: 0.85; line-height: 1.1; margin-top: 1px; }
    .lab-chair-glyph {
        width: 24px;
        height: 15px;
        margin-top: 3px;
        border: 1.6px solid #2b4c7e;
        border-radius: 4px 4px 8px 8px;
        background: #ffffff;
        position: relative;
    }
    .lab-chair-glyph::after {
        content: "";
        position: absolute;
        left: -2px;
        right: -2px;
        bottom: -4px;
        height: 4px;
        border: 1.5px solid #2b4c7e;
        border-radius: 4px;
        background: #ffffff;
    }
    html.dark-mode .lab-chair-glyph,
    html.dark-mode .lab-chair-glyph::after,
    body.dark-mode .lab-chair-glyph,
    body.dark-mode .lab-chair-glyph::after {
        border-color: #60a5fa;
        background: #0f172a;
    }
    .lab-pc-slot.has-selected .lab-chair-glyph,
    .lab-pc-slot.has-selected .lab-chair-glyph::after {
        background: #2563eb;
        border-color: #1d4ed8;
    }
    .lab-empty-cell {
        width: 76px;
        height: 42px;
        border-right: 1.5px solid #2b4c7e;
        background: rgba(148, 163, 184, 0.08);
    }
    .lab-pc-slot:last-child .lab-empty-cell { border-right: none; }
    html.dark-mode .lab-empty-cell,
    body.dark-mode .lab-empty-cell { border-right-color: #60a5fa; }

    .e04-sign-open-col {
        display: grid;
        grid-template-rows: minmax(2.2em, auto) 50px minmax(2.2em, auto) auto;
        align-items: center;
        justify-items: center;
    }
    @media screen and (max-width: 680px) {
        .e04-sheet {
            padding: 0.7rem 0.65rem !important;
            border-radius: 10px !important;
        }
        .e04-kop-logo {
            width: 20% !important;
            padding: 0.2rem !important;
        }
        .e04-kop-logo img {
            height: 46px !important;
            width: auto !important;
            max-width: 100% !important;
        }
        .e04-kop-title {
            font-size: 0.74rem !important;
            line-height: 1.25 !important;
            padding: 0.3rem 0.35rem !important;
        }
        .e04-kop-subtitle {
            font-size: 0.68rem !important;
            margin-top: 0.1rem !important;
        }
        .e04-kop-meta {
            font-size: 0.66rem !important;
            padding: 0.2rem 0.25rem !important;
            white-space: nowrap !important;
        }
        .e04-sec-title {
            font-size: 0.8rem !important;
            margin: 0.75rem 0 0.3rem !important;
        }
        .e04-table td {
            padding: 0.25rem 0.4rem !important;
            font-size: 0.8rem !important;
        }
        .e04-table td.e04-lbl {
            width: 33% !important;
            font-size: 0.76rem !important;
        }
        .e04-table td.e04-sep {
            width: 3% !important;
            padding: 0.2rem 0.1rem !important;
        }
        .e04-table td.e04-val {
            width: 64% !important;
        }
        .e04-table .form-control,
        .e04-table textarea.wa-autogrow {
            height: auto !important;
            min-height: 28px !important;
            font-size: 0.82rem !important;
            padding: 0.18rem 0.28rem !important;
        }
        .e04-strike-hint {
            display: block !important;
            margin-left: 0 !important;
            margin-top: 0.15rem !important;
            font-size: 0.68rem !important;
        }
        /* Denah 20 PC Muat Utuh 1 Layar Ponsel (Kiri + Lorong + Kanan tanpa terpotong) */
        .lab-map-wrap {
            padding: 0.65rem 0.55rem !important;
        }
        .lab-map-topbar {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 0.45rem !important;
        }
        .lab-map-topbar > div:last-child {
            display: grid !important;
            grid-template-columns: 1fr 1fr !important;
            gap: 0.35rem !important;
        }
        .lab-map-topbar > div:last-child input,
        .lab-map-topbar > div:last-child select {
            width: 100% !important;
        }
        .lab-map-topbar > div:last-child button {
            grid-column: 1 / -1 !important;
            width: 100% !important;
        }
        .lab-map-legend {
            gap: 0.45rem 0.65rem !important;
            font-size: 0.68rem !important;
        }
        .lab-blueprint-title {
            font-size: 0.8rem !important;
        }
        .lab-room-wall {
            min-width: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            padding: 5px !important;
        }
        .lab-room-interior {
            padding: 0 0.45rem 0.65rem !important;
        }
        .lab-whiteboard-bar {
            width: 54% !important;
            font-size: 0.64rem !important;
            padding: 0.14rem 0.3rem !important;
        }
        .lab-front-area {
            margin-top: 0.25rem !important;
            margin-bottom: 0.65rem !important;
        }
        .lab-lecturer-unit {
            margin-left: 0.15rem !important;
        }
        .lab-lecturer-desk {
            width: 68px !important;
            height: 26px !important;
            font-size: 0.56rem !important;
        }
        .lab-door-wrap {
            margin-right: -0.45rem !important;
            gap: 0.2rem !important;
        }
        .lab-door-label {
            font-size: 0.6rem !important;
        }
        .lab-door-swing {
            width: 24px !important;
            height: 24px !important;
        }
        .lab-grid-row {
            gap: 0.65rem !important;
            margin-bottom: 0.55rem !important;
        }
        .lab-pc-btn {
            width: 44px !important;
            padding: 0.22rem 0.1rem 0.2rem !important;
        }
        .lab-pc-btn svg {
            width: 16px !important;
            height: 14px !important;
        }
        .lab-pc-num {
            font-size: 0.6rem !important;
            margin-top: 0.1rem !important;
        }
        .lab-pc-sub {
            font-size: 0.5rem !important;
        }
        .lab-chair-glyph {
            width: 16px !important;
            height: 10px !important;
            margin-top: 2px !important;
        }
        .lab-empty-cell {
            width: 44px !important;
            height: 28px !important;
        }
        /* Bagian E Tanda Tangan Sejajar di Mobile */
        .e04-sign-open-grid {
            gap: 0.25rem !important;
            font-size: 0.7rem !important;
        }
        .e04-sign-open-space {
            height: 40px !important;
        }
        .e04-sign-open-space img {
            max-height: 36px !important;
            max-width: 85px !important;
        }
        .e04-footnote {
            font-size: 0.72rem !important;
        }
    }

    @media screen and (max-width: 680px) {
        /* Padatkan header kartu & banner draft */
        .brw-form-card .table-header {
            padding: 0.7rem 0.85rem !important;
        }
        .brw-form-card .brw-form-body,
        .brw-form-card form {
            padding: 0.75rem 0.85rem !important;
        }
        #brwDraftStatusBar {
            padding: 0.35rem 0.6rem !important;
            margin-bottom: 0.65rem !important;
            font-size: 0.75rem !important;
        }
        #brwDraftStatusBar button {
            padding: 0.2rem 0.5rem !important;
            font-size: 0.72rem !important;
        }

        /* Padatkan 3 radio Jenis Objek Peminjaman menjadi 1 baris 3 kolom sejajar */
        .brw-cat-grid {
            display: grid !important;
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            gap: 0.38rem !important;
        }
        .brw-cat-option {
            padding: 0.42rem 0.35rem !important;
            font-size: 0.73rem !important;
            gap: 0.28rem !important;
            justify-content: center !important;
            text-align: center !important;
            line-height: 1.2 !important;
        }
        .brw-cat-option input[type="radio"] {
            width: 13px !important;
            height: 13px !important;
            margin: 0 !important;
            flex-shrink: 0 !important;
        }

        /* Padatkan Unit Pengampu Ruangan & Nama Ruangan menjadi 1 baris 2 kolom berdampingan */
        #brwRoomSection {
            margin-top: 0.6rem !important;
            padding-top: 0.6rem !important;
        }
        #brwRoomSection .form-row {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 0.45rem !important;
        }
        #brwRoomSection .form-group {
            margin-bottom: 0 !important;
            min-width: 0 !important;
        }
        #brwRoomSection label {
            font-size: 0.74rem !important;
            margin-bottom: 0.22rem !important;
        }
        #brwRoomSection .form-control,
        #brwRoomSection .ss-trigger {
            height: 35px !important;
            min-height: 35px !important;
            font-size: 0.76rem !important;
            padding: 0.25rem 0.45rem !important;
        }

        /* Kalibrasi presisi lebar 6 slot PC (3 kiri + lorong + 3 kanan) agar 100% utuh di layar 393px */
        .lab-room-interior {
            padding: 0 0.32rem 0.55rem !important;
        }
        .lab-grid-row {
            gap: 0.35rem !important;
            margin-bottom: 0.48rem !important;
        }
        .lab-pc-btn {
            width: 39px !important;
            padding: 0.2rem 0.05rem 0.18rem !important;
        }
        .lab-pc-num {
            font-size: 0.56rem !important;
        }
        .lab-pc-sub {
            font-size: 0.48rem !important;
        }
        .lab-empty-cell {
            width: 39px !important;
            height: 26px !important;
        }

        /* Sejajarkan 3 kolom Tanda Tangan Bagian E */
        .e04-sign-open-grid {
            display: grid !important;
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            gap: 0.2rem !important;
            font-size: 0.68rem !important;
            align-items: start !important;
        }
        .e04-sign-open-col {
            display: grid !important;
            grid-template-rows: 2.3em 38px 2.4em auto !important;
            align-items: center !important;
            justify-items: center !important;
            line-height: 1.2 !important;
        }
        .e04-sign-open-col > div:last-child {
            white-space: nowrap !important;
            font-size: 0.62rem !important;
        }
    }

    @media screen and (max-width: 680px) {
        /* 1. Jadikan wadah 3 radio Jenis Objek Peminjaman sejajar 1 baris 3 kolom */
        div:has(> label input[name="borrowing_category"]),
        div:has(> .brw-cat-option) {
            display: grid !important;
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            gap: 0.35rem !important;
        }
        div:has(> label input[name="borrowing_category"]) > label {
            padding: 0.42rem 0.25rem !important;
            font-size: 0.72rem !important;
            gap: 0.25rem !important;
            justify-content: center !important;
            text-align: center !important;
            white-space: nowrap !important;
            margin: 0 !important;
        }

        /* 2. Rapi 1 baris dengan ellipsis pada dropdown Unit Pengampu & Nama Ruangan */
        #brwRoomSection .ss-trigger,
        #brwRoomSection .ss-trigger span,
        #brwRoomSection .form-control {
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            word-break: normal !important;
            height: 36px !important;
            min-height: 36px !important;
            line-height: 1.3 !important;
        }

        /* 3. Kalibrasi final lebar slot PC (35px) agar PC 9 dan PC 20 masuk 100% utuh di layar 393px */
        .lab-room-interior {
            padding: 0 0.25rem 0.5rem !important;
        }
        .lab-grid-row {
            gap: 0.28rem !important;
            margin-bottom: 0.45rem !important;
        }
        .lab-pc-btn {
            width: 35px !important;
            padding: 0.18rem 0.02rem 0.16rem !important;
        }
        .lab-pc-num {
            font-size: 0.53rem !important;
        }
        .lab-pc-sub {
            font-size: 0.45rem !important;
        }
        .lab-empty-cell {
            width: 35px !important;
            height: 24px !important;
        }
    }

    /* Kesejajaran presisi lebar blok meja kiri & kanan (isi 2 PC == lebar isi 3 PC) */
    .lab-desk-unit {
        width: 230px !important;
        display: grid !important;
        grid-auto-flow: column !important;
        grid-auto-columns: 1fr !important;
    }
    .lab-pc-btn,
    .lab-empty-cell {
        width: 100% !important;
    }
    .lab-map-topbar {
        background: var(--card-background);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 0.5rem 0.65rem !important;
        margin-bottom: 0.55rem !important;
    }
    #labSessionStatusBanner {
        font-size: 0.76rem !important;
        line-height: 1.35 !important;
        text-transform: none !important;
    }

    @media screen and (max-width: 680px) {
        .lab-map-wrap {
            padding: 0.55rem 0.45rem !important;
        }
        .lab-map-topbar {
            padding: 0.45rem 0.5rem !important;
            gap: 0.4rem !important;
        }
        #labSessionStatusBanner {
            font-size: 0.72rem !important;
            text-align: center !important;
        }
        /* Rombel + Gender + Tombol Otomatis dalam 1 baris kompak */
        .lab-map-topbar > div:last-child {
            display: grid !important;
            grid-template-columns: 0.9fr 1.15fr 1.15fr !important;
            gap: 0.3rem !important;
            width: 100% !important;
        }
        .lab-map-topbar > div:last-child input,
        .lab-map-topbar > div:last-child select,
        .lab-map-topbar > div:last-child button {
            width: 100% !important;
            height: 30px !important;
            font-size: 0.68rem !important;
            padding: 0.15rem 0.35rem !important;
            grid-column: auto !important;
        }
        /* Legenda simetris 2x2 di mobile */
        .lab-map-legend {
            display: grid !important;
            grid-template-columns: repeat(2, max-content) !important;
            justify-content: center !important;
            gap: 0.25rem 0.95rem !important;
            font-size: 0.68rem !important;
            margin-bottom: 0.45rem !important;
        }
        .lab-blueprint-title {
            font-size: 0.76rem !important;
            margin-bottom: 0.4rem !important;
        }
        /* Lebar blok meja kiri & kanan identik (108px masing-masing) sehingga lurus vertikal dari Baris 1 ke Baris 5 */
        .lab-desk-unit {
            width: 108px !important;
        }
        .lab-grid-row {
            gap: 0.32rem !important;
            margin-bottom: 0.42rem !important;
        }
    }

    /* Ukuran slot PC 1-8 identik dengan PC 9-20 & menyisakan ruang lorong di tengah */
    .lab-desk-unit {
        width: auto !important;
        display: inline-flex !important;
    }
    .lab-pc-btn,
    .lab-empty-cell {
        width: 76px !important;
    }
    @media screen and (max-width: 680px) {
        .lab-map-topbar > div:last-child {
            grid-template-columns: 0.85fr 1.1fr 1.05fr !important;
        }
        .lab-map-topbar > div:last-child button {
            white-space: nowrap !important;
            font-size: 0.68rem !important;
        }
        .lab-whiteboard-bar {
            width: 38% !important;
            font-size: 0.58rem !important;
            padding: 0.1rem 0.25rem !important;
        }
        .lab-desk-unit {
            width: auto !important;
            display: inline-flex !important;
        }
        .lab-pc-btn,
        .lab-empty-cell {
            width: 35px !important;
        }
        .lab-grid-row {
            justify-content: space-between !important;
            gap: 0.45rem !important;
        }
    }
    @media screen and (max-width: 680px) {
        .lab-map-topbar > div:last-child {
            display: grid !important;
            grid-template-columns: 1fr 1.35fr !important;
            gap: 0.38rem !important;
            width: 100% !important;
        }
        .lab-map-topbar > div:last-child input,
        .lab-map-topbar > div:last-child select {
            width: 100% !important;
            min-width: 0 !important;
            height: 33px !important;
            font-size: 0.75rem !important;
            padding: 0.2rem 0.5rem !important;
        }
        .lab-map-topbar > div:last-child button {
            grid-column: 1 / -1 !important;
            width: 100% !important;
            height: 33px !important;
            font-size: 0.74rem !important;
        }
        .lab-room-interior {
            padding: 0 0.42rem 0.55rem !important;
        }
        .lab-pc-btn,
        .lab-empty-cell {
            width: 31px !important;
        }
        .lab-pc-num {
            font-size: 0.49rem !important;
        }
        .lab-pc-sub {
            font-size: 0.42rem !important;
        }
        .lab-grid-row {
            justify-content: space-between !important;
            gap: 0.3rem !important;
        }
    }

    @media screen and (max-width: 680px) {
        .lab-map-topbar > div:last-child {
            display: grid !important;
            grid-template-columns: 1fr 1.15fr !important;
            gap: 0.4rem !important;
            width: 100% !important;
        }
        .lab-map-topbar > div:last-child input,
        .lab-map-topbar > div:last-child select {
            width: 100% !important;
            min-width: 0 !important;
            height: 34px !important;
            font-size: 0.76rem !important;
            padding: 0.2rem 0.55rem !important;
        }
        .lab-map-legend {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 0.3rem 0.5rem !important;
            padding: 0 0.25rem !important;
            font-size: 0.69rem !important;
        }
        .lab-map-legend span {
            justify-content: flex-start !important;
            white-space: nowrap !important;
        }
        .lab-blueprint-title {
            font-size: 0.74rem !important;
            line-height: 1.35 !important;
            padding: 0 0.25rem !important;
        }
    }

    @media screen and (max-width: 680px) {
        .lab-map-legend {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            column-gap: 0.85rem !important;
            row-gap: 0.32rem !important;
            padding: 0 0.35rem !important;
            font-size: 0.68rem !important;
        }
        .lab-map-legend span {
            display: flex !important;
            align-items: center !important;
            gap: 0.3rem !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
    }

    .lab-dot {
        width: 11px !important;
        height: 11px !important;
        flex-shrink: 0 !important;
    }
    @media screen and (max-width: 680px) {
        .lab-map-legend {
            display: grid !important;
            grid-template-columns: repeat(2, max-content) !important;
            justify-content: center !important;
            column-gap: 1.15rem !important;
            row-gap: 0.32rem !important;
            font-size: 0.68rem !important;
        }
        .lab-map-legend span {
            overflow: visible !important;
            text-overflow: clip !important;
            white-space: nowrap !important;
        }
    }
    @media screen and (max-width: 680px) {
        #brwRoomSection .form-row {
            align-items: end !important;
        }
        #brwRoomSection .ss-wrapper,
        #brwRoomSection .ss-trigger {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            width: 100% !important;
            max-width: 100% !important;
            height: 36px !important;
            min-height: 36px !important;
            padding: 0 0.5rem !important;
            overflow: hidden !important;
        }
        #brwRoomSection .ss-trigger span,
        #brwRoomSection .ss-value,
        #brwRoomSection .ss-label {
            display: block !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            word-break: normal !important;
            overflow-wrap: normal !important;
            max-width: calc(100% - 16px) !important;
            font-size: 0.76rem !important;
        }
    }
    @media screen and (max-width: 680px) {
        #brwRoomSection .ss-trigger {
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
            height: 36px !important;
            min-height: 36px !important;
            line-height: 34px !important;
            padding: 0 1.45rem 0 0.55rem !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            word-break: normal !important;
            overflow-wrap: normal !important;
            text-align: left !important;
            font-size: 0.76rem !important;
        }
    }

    @media screen and (max-width: 680px) {
        #brwRoomSection .form-row {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 0.45rem !important;
            align-items: end !important;
        }
        #brwRoomSection .form-group {
            min-width: 0 !important;
            overflow: hidden !important;
        }
        #brwRoomSection .ss-wrapper,
        #brwRoomSection .ss-trigger,
        #brwRoomSection select.form-control {
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
            height: 36px !important;
            min-height: 36px !important;
            line-height: 34px !important;
            padding: 0 1.5rem 0 0.5rem !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            word-break: normal !important;
            overflow-wrap: normal !important;
            text-align: left !important;
            font-size: 0.75rem !important;
        }
        #brwRoomSection .ss-trigger * {
            display: inline !important;
            white-space: nowrap !important;
            word-break: normal !important;
            overflow-wrap: normal !important;
        }
    }

    @media screen and (max-width: 768px) {
        html body #brwRoomSection .ss-wrapper,
        html body #brwRoomSection .ss-trigger {
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
            height: 36px !important;
            min-height: 36px !important;
            max-height: 36px !important;
            line-height: 34px !important;
            padding: 0 1.45rem 0 0.5rem !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            word-break: normal !important;
            overflow-wrap: normal !important;
            text-align: left !important;
            font-size: 0.74rem !important;
        }
        html body div:has(> label input[name="borrowing_category"]) > label {
            font-size: 0.68rem !important;
            padding: 0.4rem 0.15rem !important;
            gap: 0.2rem !important;
        }
    }

    @media screen and (min-width: 769px) {
        .brw-mobile-only-e04-bar {
            display: none !important;
        }
    }
    @media screen and (max-width: 768px) {
        body.is-mobile-labkom-mode #brwE04OfficialSheet .e04-kop-table,
        body.is-mobile-labkom-mode #brwE04OfficialSheet .e04-sec-title,
        body.is-mobile-labkom-mode #brwE04OfficialSheet .e04-table,
        body.is-mobile-labkom-mode #brwE04OfficialSheet .e04-sign-table,
        body.is-mobile-labkom-mode #brwE04OfficialSheet .e04-purpose-box,
        body.is-mobile-labkom-mode #brwE04OfficialSheet .e04-decision-block,
        body.is-mobile-labkom-mode #brwE04OfficialSheet > div:not(#labPcSelectorSection),
        body.is-mobile-labkom-mode #brwE04OfficialSheet .e04-footnote {
            display: none !important;
        }
        body.is-mobile-labkom-mode #brwE04OfficialSheet {
            border: none !important;
            padding: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
        }
        #brwMobileE04ModalBody {
            padding: 0.55rem !important;
            overflow-x: hidden !important;
        }
        #brwMobileE04ModalBody .e04-sheet {
            display: block !important;
            width: 720px !important;
            min-width: 720px !important;
            max-width: 720px !important;
            border: 1.5px solid #0f172a !important;
            padding: 1rem 1.15rem !important;
            background: #ffffff !important;
            color: #0f172a !important;
            box-sizing: border-box !important;
            transform-origin: top left !important;
        }
        #brwMobileE04ModalBody .e04-kop-table,
        #brwMobileE04ModalBody .e04-table,
        #brwMobileE04ModalBody .e04-sign-table {
            display: table !important;
            width: 100% !important;
        }
        #brwMobileE04ModalBody .e04-kop-table tr,
        #brwMobileE04ModalBody .e04-table tr,
        #brwMobileE04ModalBody .e04-sign-table tr {
            display: table-row !important;
        }
        #brwMobileE04ModalBody .e04-kop-table td,
        #brwMobileE04ModalBody .e04-table td,
        #brwMobileE04ModalBody .e04-sign-table td {
            display: table-cell !important;
        }
        #brwMobileE04ModalBody .e04-sign-table td {
            width: 33.33% !important;
            vertical-align: top !important;
            text-align: center !important;
        }
        #brwMobileE04ModalBody .e04-sec-title,
        #brwMobileE04ModalBody .e04-purpose-box,
        #brwMobileE04ModalBody .e04-decision-block,
        #brwMobileE04ModalBody .e04-sheet > div,
        #brwMobileE04ModalBody .e04-footnote {
            display: block !important;
        }
        #brwMobileE04ModalBody textarea {
            display: block !important;
            width: 100% !important;
            min-height: 58px !important;
            border: 1px solid #0f172a !important;
            padding: 0.45rem 0.6rem !important;
            box-sizing: border-box !important;
            color: #0f172a !important;
            background: #ffffff !important;
        }
    }
</style>

@php
    // Ekstrak kode unit dari ID Aset Master Data (format: PREFIX/TAHUN/KODE_UNIT/URUT, misal EQU/2026/TE/0001 -> TE)
    $extractIdUnitCode = static function (?string $assetCode): string {
        $parts = explode('/', strtoupper(trim((string) $assetCode)));
        return $parts[2] ?? '';
    };

    $assetCatalogJson = $availableAssets->map(function ($a) use ($extractIdUnitCode) {
        $code = (string) ($a->asset_id ?? '');
        $prefix = strtoupper(strtok($code, '/') ?: '');
        return [
            'id' => (string) $a->id,
            'code' => $code,
            'prefix' => $prefix,
            'idUnitCode' => $extractIdUnitCode($code),
            'typeName' => (string) ($a->batch?->assetType?->name ?? '-'),
            'name' => (string) ($a->batch?->name ?? $a->name ?? '-'),
            'unit' => (string) ($a->unit?->name ?? 'Tanpa unit'),
            'location' => (string) ($a->location_detail ?? $a->location ?? '-'),
        ];
    })->values();

    $distinctAssetUnits = $availableAssets
        ->map(fn ($a) => (string) ($a->unit?->name ?? 'Tanpa unit'))
        ->unique()
        ->sort()
        ->values();
@endphp

<div class="data-table-container brw-form-card">
    <div class="table-header brw-form-header">
        <div class="sinadas-title-with-back">
            <x-back-button :href="route('borrowings.index')" title="Kembali" />
            <h3 style="margin: 0;">Data Pemohon &amp; Kegiatan</h3>
        </div>
        
    </div>

    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem; padding: 0.6rem 0.9rem; margin-bottom: 1rem; background: rgba(16, 185, 129, 0.06); border: 1px solid rgba(16, 185, 129, 0.25); border-radius: 8px; font-size: 0.8rem;">
        <span id="brwDraftStatus" style="color: #15803d; font-weight: 600;">Draft otomatis aktif</span>
        <button type="button" id="brwClearDraftBtn" class="btn btn-secondary" style="padding: 0.22rem 0.6rem; font-size: 0.74rem; display: none;" onclick="clearBorrowingDraft()">Reset Draft</button>
    </div>

    <form method="POST" action="{{ route('borrowings.store') }}">
        @csrf

        @if ($errors->any())
            <div style="background: #fee2e2; border: 1px solid #f87171; border-radius: 8px; padding: 0.85rem 1rem; margin-bottom: 1rem; color: #991b1b; font-size: 0.85rem;">
                <strong>Cek lagi beberapa isian di bawah ini ya:</strong>
                <ul style="margin: 0.4rem 0 0; padding-left: 1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

                {{-- Pilihan Jenis Objek Peminjaman: Barang, Ruangan, atau Terkait Pengajuan Jasa --}}
        <div style="margin-bottom: 1rem; padding: 0;">
            <label style="display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 0.55rem;">Jenis Objek Peminjaman <span style="color: #dc2626;">*</span></label>
            <div class="brw-category-tabs" id="brwCategoryTabs">
                <label style="display: flex; align-items: center; gap: 0.45rem; padding: 0.55rem 0.75rem; border: 1.5px solid var(--primary-color); background: rgba(37,99,235,0.08); border-radius: 8px; cursor: pointer; font-size: 0.82rem; font-weight: 700;">
                    <input type="radio" name="borrowing_category" value="barang" checked onchange="switchBorrowingCategory('barang')">
                    <span>Barang / Alat</span>
                </label>
                <label style="display: flex; align-items: center; gap: 0.45rem; padding: 0.55rem 0.75rem; border: 1px solid var(--border-color); background: var(--card-bg); border-radius: 8px; cursor: pointer; font-size: 0.82rem; font-weight: 600;">
                    <input type="radio" name="borrowing_category" value="ruangan" onchange="switchBorrowingCategory('ruangan')">
                    <span>Ruangan</span>
                </label>
                <label style="display: flex; align-items: center; gap: 0.45rem; padding: 0.55rem 0.75rem; border: 1px solid var(--border-color); background: var(--card-bg); border-radius: 8px; cursor: pointer; font-size: 0.82rem; font-weight: 600;">
                    <input type="radio" name="borrowing_category" value="jasa" onchange="switchBorrowingCategory('jasa')">
                    <span>Terkait Jasa</span>
                </label>
            </div>

            <div id="brwRoomSection" style="display: none; margin-top: 0.85rem; padding-top: 0.85rem; border-top: 1px dashed var(--border-color);">
                <div class="form-row">
                    <div class="form-group">
                        <label>Unit Pengampu Ruangan <span style="color: #dc2626;">*</span></label>
                        <select name="owner_unit_id" id="brwOwnerUnitSelect" class="form-control">
                            <option value="" {{ old('owner_unit_id') ? '' : 'selected' }}>Pilih Unit Pengampu (misal: Lab Komputer / Elektro)</option>
                            @foreach ($units as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="brwRoomNameInput">Nama Ruangan <span style="color: #dc2626;">*</span></label>
                        @php
                            $uniqueRooms = collect($labLocations ?? [])
                                ->filter(fn ($loc) => filled($loc->name))
                                ->unique(fn ($loc) => mb_strtolower(trim($loc->name)) . '|' . (int) ($loc->unit_id ?? 0))
                                ->sortBy('name')
                                ->values();
                        @endphp
                        @php
                            $unitMap = collect($units ?? [])->pluck('name', 'id');
                        @endphp
                        <select name="room_name" id="brwRoomNameInput" class="form-control">
                            <option value="">-- Pilih Unit Pengampu terlebih dahulu --</option>
                            @foreach ($uniqueRooms as $loc)
                                <option value="{{ $loc->name }}" data-unit-id="{{ $loc->unit_id ?? '' }}" {{ old('room_name') === $loc->name ? 'selected' : '' }}>
                                    {{ $loc->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                            </div>

            </div>

                                                <style>
                @media screen and (max-width: 768px) {
                    html body #brwRoomSection .form-row {
                        display: grid !important;
                        grid-template-columns: 1fr !important;
                        gap: 0.45rem !important;
                    }
                    html body #brwRoomSection .form-group {
                        width: 100% !important;
                        min-width: 0 !important;
                    }
                    html body #brwRoomSection label {
                        font-size: 0.74rem !important;
                        margin-bottom: 0.22rem !important;
                    }
                    html body #brwRoomSection .ss-wrapper,
                    html body #brwRoomSection .ss-trigger {
                        width: 100% !important;
                        min-height: 36px !important;
                        padding: 0.35rem 0.65rem !important;
                        font-size: 0.8rem !important;
                    }
                }
            
    @media screen and (max-width: 680px) {
        .e04-sign-open-grid {
            display: grid !important;
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            gap: 0.35rem !important;
            align-items: stretch !important;
            font-size: 0.66rem !important;
        }
        .e04-sign-open-col {
            display: grid !important;
            grid-template-rows: 2.4em 38px 1fr auto !important;
            align-items: start !important;
            justify-items: center !important;
            text-align: center !important;
            line-height: 1.22 !important;
        }
        .e04-sign-open-space {
            height: 38px !important;
            align-self: center !important;
        }
        .e04-sign-person {
            padding: 0 0.1rem !important;
            word-break: break-word !important;
        }
        .e04-sign-date,
        .e04-sign-open-col > div:last-child {
            margin-top: 0.28rem !important;
            white-space: nowrap !important;
            font-size: 0.58rem !important;
            color: var(--text-secondary) !important;
        }
    }

    /* Warna Kontras Tinggi untuk Setiap Status Kursi PC di Denah LABKOM */
    html body #labPcSelectorSection .lab-pc-btn {
        background: #dcfce7 !important;
        color: #166534 !important;
        font-weight: 600 !important;
    }
    html body #labPcSelectorSection .lab-pc-btn:hover:not(:disabled) {
        background: #bbf7d0 !important;
    }
    html body #labPcSelectorSection .lab-pc-btn.is-selected {
        background: #2563eb !important;
        color: #ffffff !important;
    }
    html body #labPcSelectorSection .lab-pc-btn.is-occupied {
        background: #fee2e2 !important;
        color: #991b1b !important;
        opacity: 1 !important;
    }
    html body #labPcSelectorSection .lab-pc-btn.is-maintenance {
        background: #fef3c7 !important;
        color: #92400e !important;
        opacity: 1 !important;
    }
    html body #labPcSelectorSection .lab-pc-btn.is-blocked {
        background: #f1f5f9 !important;
        color: #64748b !important;
        opacity: 0.72 !important;
    }

    html.dark-mode body #labPcSelectorSection .lab-pc-btn,
    body.dark-mode #labPcSelectorSection .lab-pc-btn {
        background: rgba(16, 185, 129, 0.24) !important;
        color: #6ee7b7 !important;
    }
    html.dark-mode body #labPcSelectorSection .lab-pc-btn.is-selected,
    body.dark-mode #labPcSelectorSection .lab-pc-btn.is-selected {
        background: #2563eb !important;
        color: #ffffff !important;
    }
    html.dark-mode body #labPcSelectorSection .lab-pc-btn.is-occupied,
    body.dark-mode #labPcSelectorSection .lab-pc-btn.is-occupied {
        background: rgba(239, 68, 68, 0.28) !important;
        color: #fca5a5 !important;
    }
    html.dark-mode body #labPcSelectorSection .lab-pc-btn.is-maintenance,
    body.dark-mode #labPcSelectorSection .lab-pc-btn.is-maintenance {
        background: rgba(245, 158, 11, 0.28) !important;
        color: #fcd34d !important;
    }

    #brwRoomSection .ss-wrapper,
    #brwRoomSection .ss-trigger {
        pointer-events: auto !important;
        opacity: 1 !important;
    }
</style>
            <div id="brwServiceSection" style="display: none; margin-top: 0.85rem; padding-top: 0.85rem; border-top: 1px dashed var(--border-color);">
                <div class="form-row">
                    <div class="form-group">
                        <label>Referensi Pengajuan Jasa (Opsional)</label>
                        <select name="service_request_id" class="form-control">
                            <option value="">-- Pilih Nomor Pengajuan Jasa Terkait --</option>
                            @foreach ($serviceRequests as $sr)
                                <option value="{{ $sr->id }}">{{ $sr->request_id }} - {{ $sr->serviceItems->first()?->item_name ?? 'Pengajuan Jasa' }} ({{ $sr->status }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Unit Pemilik Fasilitas / Ruang Terkait</label>
                        <select name="owner_unit_id" id="brwServiceOwnerUnitSelect" class="form-control" disabled>
                            <option value="">Pilih Unit Pemilik Fasilitas</option>
                            @foreach ($units as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        

        @php
            $authUser = auth()->user();
            $uUnitName = $authUser?->unit?->name;
            $uRombel = $authUser?->rombel;
            $defaultOrgName = $uUnitName
                ? ($uRombel ? "Prodi {$uUnitName} — Rombel {$uRombel}" : $uUnitName)
                : ($authUser?->level ?: '');

            $userLevel = $authUser?->level ?? '';
            $defaultBorrowerCategory = match ($userLevel) {
                'Mahasiswa', 'Aslab' => 'Mahasiswa',
                'Dosen', 'Kaprodi', 'Kalab', 'Rektor' => 'Dosen',
                'Karyawan' => 'Karyawan',
                default => 'Staff',
            };

            $defStatus = old('borrower_status_label', match ($userLevel) {
                'Mahasiswa', 'Aslab' => 'Mahasiswa',
                'Dosen', 'Kaprodi', 'Kalab', 'Rektor' => 'Dosen',
                default => 'Lainnya',
            });

            $rawUsername = trim((string) ($authUser?->username ?? ''));
            $defaultIdentifier = preg_match('/^\d{5,}$/', $rawUsername) ? $rawUsername : '';

            $initIsoBorrowDate = old('borrow_date', now('Asia/Jakarta')->toDateString());
            $initDisplayBorrowDate = \Carbon\Carbon::parse($initIsoBorrowDate)->format('d/m/Y');
        @endphp

        <div id="brwUnifiedApplicantCard" style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border-color);">
            <div style="font-size: 0.88rem; font-weight: 800; color: var(--primary-color); margin-bottom: 0.8rem; text-transform: uppercase; letter-spacing: 0.04em; border-bottom: 1px solid var(--border-color); padding-bottom: 0.45rem;">
                DATA PEMOHON
            </div>

            <div class="brw-dp-grid">
                <div class="form-group brw-dp-span2-mobile" style="margin: 0;">
                    <label>Program Studi atau Unit <span style="color: #dc2626;">*</span></label>
                    <textarea rows="1" class="form-control wa-autogrow" name="organization_name" placeholder="Contoh: Program Studi Teknik Informatika / BEM STTI" required>{{ old('organization_name', $defaultOrgName) }}</textarea>
                    @error('organization_name')<small class="error-message">{{ $message }}</small>@enderror
                </div>

                <div class="form-group brw-dp-span2-mobile" style="margin: 0;">
                    <label>Nama Peminjam <span style="color: #dc2626;">*</span></label>
                    <textarea rows="1" class="form-control wa-autogrow" name="borrower_name" placeholder="Nama lengkap peminjam" required>{{ old('borrower_name', $authUser?->name) }}</textarea>
                </div>

                <div class="form-group brw-room-only-field brw-dp-span2-mobile" style="margin: 0;">
                    <label for="brwIdentifierInput">NIM / NIP / NIDN <span style="color: #dc2626;">*</span></label>
                    <textarea name="borrower_identifier" id="brwIdentifierInput" rows="1" class="form-control wa-autogrow" placeholder="Masukkan NIM / NIP / NIDN">{{ old('borrower_identifier', $authUser?->identity_number ?? $defaultIdentifier) }}</textarea>
                </div>

                <div class="form-group brw-room-only-field" style="margin: 0;">
                    <label for="brwStatusLabelInput">Status Pemohon <span style="color: #dc2626;">*</span></label>
                    <select name="borrower_status_label" id="brwStatusLabelInput" class="form-control" onchange="const rSel=document.getElementById('brwBorrowerRoleSelect'); if(rSel && ['Mahasiswa','Dosen','Karyawan'].includes(this.value)){ rSel.value=this.value; }">
                        <option value="Mahasiswa" {{ $defStatus === 'Mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                        <option value="Dosen" {{ $defStatus === 'Dosen' ? 'selected' : '' }}>Dosen</option>
                        <option value="Peneliti" {{ $defStatus === 'Peneliti' ? 'selected' : '' }}>Peneliti</option>
                        <option value="Lainnya" {{ $defStatus === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <div class="form-group" id="brwNonRoomRoleGroup" style="margin: 0;">
                    <label>Kategori Peminjam <span style="color: #dc2626;">*</span></label>
                    <select class="form-control" name="borrower_role" id="brwBorrowerRoleSelect" required>
                        <option value="">Pilih Kategori</option>
                        @foreach(['Dosen', 'Mahasiswa', 'Staff', 'Karyawan'] as $role)
                            <option value="{{ $role }}" @selected(old('borrower_role', $defaultBorrowerCategory) === $role)>{{ $role }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group" style="margin: 0;">
                    <label>No. HP / WhatsApp <span style="color: #dc2626;">*</span></label>
                    <input type="tel" class="form-control" name="borrower_phone" placeholder="Contoh: 081234567890" required value="{{ old('borrower_phone', $authUser->phone) }}">
                </div>

                <div class="form-group brw-room-only-field brw-dp-span2-mobile" style="margin: 0;">
                    <label for="brwEmailInput">Email Pemohon <span style="color: #dc2626;">*</span></label>
                    <input type="email" name="borrower_email" id="brwEmailInput" class="form-control" value="{{ old('borrower_email', $authUser?->email) }}" placeholder="email@stti.ac.id">
                </div>

                <div class="form-group brw-room-only-field brw-dp-span2-mobile" style="margin: 0;">
                    <label for="brwActivityTypeInput">Tujuan / Kegiatan <span style="color: #dc2626;">*</span></label>
                    <select name="activity_type" id="brwActivityTypeInput" class="form-control">
                        <option value="Praktikum mandiri" {{ old('activity_type') === 'Praktikum mandiri' ? 'selected' : '' }}>Praktikum mandiri</option>
                        <option value="Penelitian" {{ old('activity_type') === 'Penelitian' ? 'selected' : '' }}>Penelitian</option>
                        <option value="Lainnya" {{ old('activity_type') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <div class="form-group" id="brwUsageLocationGroup" style="margin: 0;">
                    <label>Lokasi Penggunaan <span style="color: #dc2626;">*</span></label>
                    <textarea rows="1" class="form-control wa-autogrow" name="usage_location" placeholder="Contoh: Aula STTI / Lab Komputer 1" required>{{ old('usage_location') }}</textarea>
                </div>

                <div class="form-group" style="margin: 0;">
                    <label for="brw_borrow_date_display">Tanggal Pinjam (dd/mm/yyyy) <span style="color: #dc2626;">*</span></label>
                    <input type="text" id="brw_borrow_date_display" class="form-control" inputmode="numeric" maxlength="10" placeholder="dd/mm/yyyy" value="{{ $initDisplayBorrowDate }}" required>
                    <input type="hidden" id="brw_borrow_date" name="borrow_date" value="{{ $initIsoBorrowDate }}">
                </div>

                <div class="form-group" id="brwReturnDateGroup" style="margin: 0;">
                    <label>Tanggal Kembali <span style="color: #dc2626;">*</span></label>
                    <input type="date" id="brw_return_date" min="2020-01-01" max="2099-12-31" class="form-control" name="return_date" required value="{{ old('return_date', now('Asia/Jakarta')->addWeek()->toDateString()) }}">
                </div>

                <div class="form-group brw-room-only-field" style="margin: 0;">
                    <label for="brwStartTimeInput">Waktu Mulai <span style="color: #dc2626;">*</span></label>
                    <input type="time" name="start_time" id="brwStartTimeInput" class="form-control" value="{{ old('start_time', '08:00') }}">
                </div>

                <div class="form-group brw-room-only-field" style="margin: 0;">
                    <label for="brwEndTimeInput">Waktu Selesai <span style="color: #dc2626;">*</span></label>
                    <input type="time" name="end_time" id="brwEndTimeInput" class="form-control" value="{{ old('end_time', '12:00') }}">
                </div>

                <div class="form-group brw-room-only-field" style="margin: 0;">
                    <label for="brwParticipantCountInput">Jumlah Peserta <span style="color: #dc2626;">*</span></label>
                    <input type="number" name="participant_count" id="brwParticipantCountInput" class="form-control" min="1" max="500" value="{{ old('participant_count', 1) }}">
                </div>

                <div class="form-group brw-room-only-field brw-dp-span2-mobile" style="margin: 0;">
                    <label for="brwSupervisorInput">Dosen Pendamping</label>
                    <textarea name="supervisor_lecturer" id="brwSupervisorInput" rows="1" class="form-control wa-autogrow" placeholder="Nama dosen (opsional)">{{ old('supervisor_lecturer') }}</textarea>
                </div>
            </div>

            <div class="form-group brw-room-only-field" style="margin: 0.8rem 0 0;">
                <label for="brwRequiredDevicesInput">Perangkat Diperlukan <span style="color: #dc2626;">*</span></label>
                <textarea name="required_devices" id="brwRequiredDevicesInput" rows="1" class="form-control wa-autogrow" placeholder="Contoh: 20 Unit PC Lab Komputer, Proyektor, Switch Mikrotik">{{ old('required_devices') }}</textarea>
            </div>

            <div class="form-group" style="margin: 0.8rem 0 0;">
                <label id="brwPurposeLabel">Keperluan / Kegiatan <span style="color: #dc2626;">*</span></label>
                <textarea class="form-control wa-autogrow" name="purpose" rows="2" required placeholder="Jelaskan keperluan atau latar belakang kegiatan...">{{ old('purpose') }}</textarea>
            </div>

            <small class="brw-room-only-field" style="display: block; margin-top: 0.65rem; color: var(--text-secondary); font-size: 0.78rem;">
                Catatan: Formulir cetak resmi permohonan penggunaan ruangan laboratorium diterbitkan langsung kepada <strong>Asisten Laboratorium</strong> dan <strong>Kepala Laboratorium</strong> untuk persetujuan (tidak perlu dicetak oleh pemohon).
            </small>
        </div>

                        <div id="brwNoRoomSopNotice" style="display: none; margin-top: 1rem; padding: 1.15rem 1.25rem; border-radius: 12px; border: 1.5px dashed var(--border-color); background: var(--light-bg); text-align: center;">
            <div style="font-weight: 800; font-size: 0.94rem; color: var(--text-primary); margin-bottom: 0.3rem;">
                SOP &amp; Formulir Peminjaman Ruangan Belum Tersedia
            </div>
            <div style="font-size: 0.84rem; color: var(--text-secondary); max-width: 560px; margin: 0 auto; line-height: 1.45;">
                Saat ini formulir permohonan penggunaan ruangan baru tersedia untuk unit pengampu <strong>Laboratorium Komputer</strong> (<span style="font-family: monospace;">STTI/TI-LAB/E-04</span>). Untuk unit pengampu ruangan ini, SOP dan format formulirnya belum ditetapkan.
            </div>
        </div>

        <div id="brwMobileE04PreviewBar" class="brw-mobile-only-e04-bar" style="display: none; margin: 0.9rem 0 0.65rem; padding: 0.7rem 0.85rem; border-radius: 10px; border: 1px solid var(--border-color); background: var(--light-bg); align-items: center; justify-content: space-between; gap: 0.6rem;">
            <div style="font-size: 0.8rem; color: var(--text-secondary); line-height: 1.35;">
                <strong style="color: var(--text-primary);">Dokumen STTI/TI-LAB/E-04</strong>
            </div>
            <button type="button" class="btn btn-secondary" onclick="openMobileE04PreviewModal()" style="display: inline-flex; align-items: center; gap: 0.4rem; font-weight: 600; flex-shrink: 0;">
                <span>Preview E-04</span>
            </button>
        </div>

        <div id="brwMobileE04ModalBackdrop" onclick="if(event.target===this) closeMobileE04PreviewModal()" style="display: none; position: fixed; inset: 0; z-index: 1050; background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(2px); padding: 0.75rem; overflow-y: auto; align-items: flex-start; justify-content: center;">
            <div style="width: 100%; max-width: 820px; margin: 0.5rem auto; background: var(--card-bg, #ffffff); border-radius: 12px; border: 1px solid var(--border-color); box-shadow: 0 20px 45px rgba(0,0,0,0.3); overflow: hidden;">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.65rem; padding: 0.75rem 0.95rem; border-bottom: 1px solid var(--border-color); background: var(--light-bg);">
                    <div style="min-width: 0;">
                        <div style="font-weight: 700; font-size: 0.76rem; color: var(--text-primary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">E-04_Form_Permohonan_Penggunaan_Lab_STTI</div>
                        <div style="font-size: 0.72rem; color: var(--text-secondary);">Live Preview dokumen resmi (terbarui otomatis)</div>
                    </div>
                    <button type="button" class="btn btn-secondary" onclick="closeMobileE04PreviewModal()" style="padding: 0.35rem 0.75rem; font-size: 0.8rem; flex-shrink: 0;">Tutup</button>
                </div>
                <div id="brwMobileE04ModalBody" style="padding: 0.75rem; overflow-x: auto;"></div>
            </div>
        </div>

        <div id="brwE04OfficialSheet" class="e04-sheet" style="display: none;">
            @php
                $brwIdLabel = match (strtoupper((string) ($authUser?->level ?? ''))) {
                    'MAHASISWA' => 'NIM',
                    'DOSEN', 'KAPRODI', 'KALAB', 'REKTOR' => 'NIP / NIDN',
                    default => 'NIM / NIP / NIDN',
                };
                $defActivity = old('activity_type', 'Praktikum mandiri');
                $docYear = now('Asia/Jakarta')->format('Y');
            @endphp

                        <table class="e04-kop-table">
                <tr>
                    <td class="e04-kop-logo" style="width: 22%; overflow: hidden; padding: 0.25rem;">
                        <img src="{{ asset('assets/logo-stti-tight.png') }}" alt="Logo STTI" style="height: 66px; width: auto; max-width: 100%; display: block; margin: 0 auto;">
                    </td>
                    <td colspan="4" class="e04-kop-title">
                        DOKUMEN OPERASIONAL HARIAN<br>
                        <span id="e04DynamicTitle">FORM PERMOHONAN PENGGUNAAN LAB</span>
                        <div class="e04-kop-subtitle">Penggunaan Lab di Luar Jadwal Resmi / Keperluan Penelitian</div>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" class="e04-kop-meta" style="width: 68%; font-weight: 700; padding: 0.25rem 0.5rem;">No. Dokumen</td>
                    <td class="e04-kop-meta" style="width: 10%; font-weight: 700; padding: 0.25rem 0.5rem;">Revisi</td>
                    <td class="e04-kop-meta" style="width: 12%; font-weight: 700; padding: 0.25rem 0.5rem;">Berlaku</td>
                    <td class="e04-kop-meta" style="width: 10%; font-weight: 700; padding: 0.25rem 0.5rem;">Hal.</td>
                </tr>
                <tr>
                    <td colspan="2" class="e04-kop-meta" style="padding: 0.25rem 0.5rem;">STTI/TI-LAB/E-04/{{ $docYear }}</td>
                    <td class="e04-kop-meta" style="padding: 0.25rem 0.5rem;">00</td>
                    <td class="e04-kop-meta" style="padding: 0.25rem 0.5rem;">Juli {{ $docYear }}</td>
                    <td class="e04-kop-meta" style="padding: 0.25rem 0.5rem;">1 dari 1</td>
                </tr>
            </table>

            <div class="e04-sec-title">A. DATA PEMOHON</div>
            <table class="e04-table">
                <tr>
                    <td class="e04-lbl">Nama Pemohon</td>
                    <td class="e04-sep">:</td>
                    <td class="e04-val">
                        <textarea rows="1" class="form-control wa-autogrow" id="e04NameInput" placeholder="Nama lengkap pemohon" oninput="syncE04ToMainForm()">{{ old('borrower_name', $authUser?->name) }}</textarea>
                    </td>
                </tr>
                <tr>
                    <td class="e04-lbl"><span id="e04IdLabelText">{{ $brwIdLabel }}</span></td>
                    <td class="e04-sep">:</td>
                    <td class="e04-val">
                        <textarea rows="1" class="form-control wa-autogrow" id="e04IdentifierInput" placeholder="Masukkan {{ $brwIdLabel }}" oninput="syncE04ToMainForm()">{{ old('borrower_identifier', auth()->user()?->identity_number ?? $defaultIdentifier) }}</textarea>
                    </td>
                </tr>
                <tr>
                    <td class="e04-lbl">Status</td>
                    <td class="e04-sep">:</td>
                    <td class="e04-val">
                        <div class="e04-strike-group" id="e04StatusStrikeGroup" role="group" aria-label="Status Pemohon">
                            @foreach (['Mahasiswa', 'Dosen', 'Peneliti', 'Lainnya'] as $idx => $stOpt)
                                @if ($idx > 0)<span>/</span>@endif
                                <span class="e04-strike-opt"
                                      data-value="{{ $stOpt }}"
                                      title="Klik untuk mencoret atau membatalkan coretan"
                                      onclick="toggleE04StrikeItem('status', this)">{{ $stOpt }}</span>
                            @endforeach
                            <span>*</span>
                            <span class="e04-strike-hint">(klik opsi yang tidak perlu untuk mencoret)</span>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="e04-lbl">Program Studi / Unit</td>
                    <td class="e04-sep">:</td>
                    <td class="e04-val">
                        <textarea rows="1" class="form-control wa-autogrow" id="e04OrgInput" placeholder="Program Studi / Unit" oninput="syncE04ToMainForm()">{{ old('organization_name', $defaultOrgName) }}</textarea>
                    </td>
                </tr>
                <tr>
                    <td class="e04-lbl">No. HP / Email</td>
                    <td class="e04-sep">:</td>
                    <td class="e04-val">
                        <div class="e04-inline-pair">
                            <input type="tel" class="form-control" id="e04PhoneInput" value="{{ old('borrower_phone', $authUser?->phone) }}" placeholder="No. HP / WhatsApp" oninput="syncE04ToMainForm()">
                            <input type="email" class="form-control" id="e04EmailInput" value="{{ old('borrower_email', $authUser?->email) }}" placeholder="Email aktif" oninput="syncE04ToMainForm()">
                        </div>
                    </td>
                </tr>
            </table>

            <div class="e04-sec-title">B. RINCIAN PERMOHONAN</div>
            <table class="e04-table">
                <tr>
                    <td class="e04-lbl">Tujuan / Kegiatan</td>
                    <td class="e04-sep">:</td>
                    <td class="e04-val">
                        <div class="e04-strike-group" id="e04ActivityStrikeGroup" role="group" aria-label="Tujuan atau Kegiatan">
                            @foreach (['Praktikum mandiri', 'Penelitian', 'Lainnya'] as $idx => $actOpt)
                                @if ($idx > 0)<span>/</span>@endif
                                <span class="e04-strike-opt"
                                      data-value="{{ $actOpt }}"
                                      title="Klik untuk mencoret atau membatalkan coretan"
                                      onclick="toggleE04StrikeItem('activity', this)">{{ $actOpt }}</span>
                            @endforeach
                            <span>*</span>
                            <span class="e04-strike-hint">(klik opsi yang tidak perlu untuk mencoret)</span>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="e04-lbl">Tanggal Penggunaan</td>
                    <td class="e04-sep">:</td>
                    <td class="e04-val">
                        <input type="text" class="form-control" id="e04DateInput" inputmode="numeric" maxlength="10" placeholder="dd/mm/yyyy" value="{{ $initDisplayBorrowDate }}" oninput="syncE04Date(this)">
                    </td>
                </tr>
                <tr>
                    <td class="e04-lbl">Waktu Mulai</td>
                    <td class="e04-sep">:</td>
                    <td class="e04-val">
                        <input type="time" class="form-control" id="e04StartTimeInput" value="{{ old('start_time', '08:00') }}" oninput="syncE04ToMainForm()">
                    </td>
                </tr>
                <tr>
                    <td class="e04-lbl">Waktu Selesai</td>
                    <td class="e04-sep">:</td>
                    <td class="e04-val">
                        <input type="time" class="form-control" id="e04EndTimeInput" value="{{ old('end_time', '12:00') }}" oninput="syncE04ToMainForm()">
                    </td>
                </tr>
                <tr>
                    <td class="e04-lbl">Jumlah Peserta</td>
                    <td class="e04-sep">:</td>
                    <td class="e04-val">
                        <input type="number" class="form-control" id="e04ParticipantInput" min="1" max="500" value="{{ old('participant_count', 1) }}" oninput="syncE04ToMainForm()">
                    </td>
                </tr>
                <tr>
                    <td class="e04-lbl">Perangkat Diperlukan</td>
                    <td class="e04-sep">:</td>
                    <td class="e04-val">
                        <textarea rows="1" class="form-control wa-autogrow" id="e04DevicesInput" placeholder="Contoh: 20 Unit PC Lab Komputer, Proyektor" oninput="syncE04ToMainForm()">{{ old('required_devices') }}</textarea>
                    </td>
                </tr>
                <tr>
                    <td class="e04-lbl">Dosen Pendamping</td>
                    <td class="e04-sep">:</td>
                    <td class="e04-val">
                        <input type="text" class="form-control" id="e04SupervisorInput" value="{{ old('supervisor_lecturer') }}" placeholder="Nama dosen (opsional)" oninput="syncE04ToMainForm()">
                    </td>
                </tr>
            </table>

            <div class="e04-sec-title"><div id="labPcSelectorSection" class="lab-map-wrap">
    <input type="hidden" name="selected_pcs" id="brwSelectedPcsInput" value="{{ old('selected_pcs', '[]') }}">
    <div class="lab-map-topbar">
        <div id="labSessionStatusBanner">Memeriksa ketersediaan sesi &amp; aturan Join Session...</div>
        <div style="display:flex;gap:0.45rem;flex-wrap:wrap;align-items:center;">
            @php
                $rawRombelUpper = strtoupper(str_replace([' ', '-'], '', (string) ($authUser?->rombel ?? '')));
                $initGender = old('session_gender', str_ends_with($rawRombelUpper, 'B') ? 'P' : (str_ends_with($rawRombelUpper, 'A') ? 'L' : ''));
            @endphp
            <input type="text" name="rombel_code" id="brwRombelCodeInput" value="{{ old('rombel_code', $authUser?->rombel ?? '') }}" placeholder="Rombel (cth: TI24B)" onchange="refreshLabPcAvailability()" style="width:130px;padding:0.35rem 0.55rem;border-radius:6px;border:1px solid var(--border-color);">
            <select name="session_gender" id="brwSessionGenderSelect" data-no-custom-select="1" onchange="refreshLabPcAvailability()" style="padding:0.35rem 0.55rem;border-radius:6px;border:1px solid var(--border-color);">
                <option value="">Gender: Otomatis</option>
                <option value="L" {{ $initGender === 'L' ? 'selected' : '' }}>Laki-laki (A)</option>
                <option value="P" {{ $initGender === 'P' ? 'selected' : '' }}>Perempuan (B)</option>
            </select>
            <button type="button" onclick="autoSelectLabCluster()" style="padding:0.38rem 0.7rem;border-radius:6px;border:none;background:#2563eb;color:#fff;font-weight:600;cursor:pointer;">Pilih Otomatis 1 Blok Meja</button>
        </div>
    </div>
    <div class="lab-map-legend">
        <span><i class="lab-dot" style="background:#10b981;"></i> Tersedia</span>
        <span><i class="lab-dot" style="background:#2563eb;"></i> Dipilih (<span id="labSelectedCounter">0</span>/<span id="labTargetCounter">1</span> PC)</span>
        <span><i class="lab-dot" style="background:#94a3b8;"></i> Dipakai Rombel Lain</span>
        <span><i class="lab-dot" style="background:#f59e0b;"></i> Rusak / Maintenance</span>
    </div>
    <div class="lab-blueprint-title">Denah Tata Letak Meja &amp; Nomor PC 1–20</div>
    <div class="lab-room-scroll">
        <div class="lab-room-wall">
            <div class="lab-window-strip" title="Jendela"></div>
            <div class="lab-room-interior">
                <div class="lab-whiteboard-bar">Whiteboard</div>
                <div class="lab-front-area">
                    <div class="lab-lecturer-unit">
                        <div class="lab-lecturer-desk">Meja Dosen</div>
                        <div class="lab-chair-glyph"></div>
                    </div>
                    <div class="lab-door-wrap">
                        <div class="lab-door-label">Pintu<br>Masuk</div>
                        <div class="lab-door-swing"></div>
                    </div>
                </div>
                @php
                    $denahRows = [
                        ['left' => [4, 3], 'right' => [2, 1]],
                        ['left' => [5, 6], 'right' => [8, 7]],
                        ['left' => [14, 13, 12], 'right' => [11, 10, 9]],
                        ['left' => [15, 16, 17], 'right' => [18, 19, 20]],
                    ];
                @endphp
                @foreach ($denahRows as $row)
                    <div class="lab-grid-row">
                        <div class="lab-desk-unit">
                            @foreach ($row['left'] as $pcNum)
                                <div class="lab-pc-slot">
                                    <button type="button" class="lab-pc-btn" data-pc="{{ $pcNum }}" onclick="toggleLabPcSeat({{ $pcNum }})">
                                        <svg width="20" height="15" viewBox="0 0 24 18" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="12" rx="1.5"/><line x1="8" y1="16" x2="16" y2="16"/></svg>
                                        <span class="lab-pc-num">PC {{ $pcNum }}</span>
                                        <span class="lab-pc-sub">Kosong</span>
                                    </button>
                                    <div class="lab-chair-glyph"></div>
                                </div>
                            @endforeach
                        </div>
                        <div class="lab-desk-unit">
                            @foreach ($row['right'] as $pcNum)
                                <div class="lab-pc-slot">
                                    <button type="button" class="lab-pc-btn" data-pc="{{ $pcNum }}" onclick="toggleLabPcSeat({{ $pcNum }})">
                                        <svg width="20" height="15" viewBox="0 0 24 18" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="12" rx="1.5"/><line x1="8" y1="16" x2="16" y2="16"/></svg>
                                        <span class="lab-pc-num">PC {{ $pcNum }}</span>
                                        <span class="lab-pc-sub">Kosong</span>
                                    </button>
                                    <div class="lab-chair-glyph"></div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                <div class="lab-grid-row" style="margin-bottom:0;">
                    <div class="lab-desk-unit">
                        @for ($k = 0; $k < 3; $k++)
                            <div class="lab-pc-slot">
                                <div class="lab-empty-cell"></div>
                                <div class="lab-chair-glyph"></div>
                            </div>
                        @endfor
                    </div>
                    <div class="lab-desk-unit">
                        @for ($k = 0; $k < 3; $k++)
                            <div class="lab-pc-slot">
                                <div class="lab-empty-cell"></div>
                                <div class="lab-chair-glyph"></div>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>





C. LATAR BELAKANG KEGIATAN</div>
            <div class="e04-bg-box">
                <textarea rows="3" class="form-control wa-autogrow" id="e04PurposeInput" placeholder="Jelaskan latar belakang kegiatan..." oninput="syncE04ToMainForm()">{{ old('purpose') }}</textarea>
            </div>

            <div class="e04-sec-title">D. STATUS PERMOHONAN</div>
            <div class="e04-status-row">
                <span>[ &nbsp;&nbsp; ] Disetujui**</span>
                <span>[ &nbsp;&nbsp; ] Ditolak**</span>
            </div>

            <div class="e04-sec-title">E. KEPUTUSAN PERSETUJUAN</div>
            <div class="e04-sign-open-grid">
                <div class="e04-sign-open-col">
                    <div>Pemohon</div>
                    <div class="e04-sign-open-space">
    @if (!empty(auth()->user()?->signature_path))
        <img src="{{ Storage::url(auth()->user()->signature_path) }}" alt="Tanda Tangan Pemohon" style="max-height: 48px; max-width: 140px; object-fit: contain;">
    @else
        <span>Tanda tangan digital pemohon</span>
    @endif
</div>
                    <div>(<span id="e04SignBorrowerName">{{ old('borrower_name', $authUser?->name) }}</span>)</div>
                    <div>Tgl: {{ now('Asia/Jakarta')->format('d / m / Y') }}</div>
                </div>
                <div class="e04-sign-open-col">
                    <div>Asisten Laboratorium</div>
                    <div class="e04-sign-open-space"></div>
                    <div>Galuh Rokhmannudin</div>
                    <div>Tgl: __/__/{{ $docYear }}</div>
                </div>
                <div class="e04-sign-open-col">
                    <div>Kepala Laboratorium</div>
                    <div class="e04-sign-open-space"></div>
                    <div>Siswo Teguh Adinugraha, S.Kom.</div>
                    <div>Tgl: __/__/{{ $docYear }}</div>
                </div>
            </div>

            <div class="e04-footnote">
                Keterangan:<br>
                * Coret yang tidak perlu<br>
                ** Pilih salah satu dengan memberi tanda (&checkmark;)
            </div>
        </div>

        <div id="brwAssetsWrapper"><div id="brwItemsWrapper"><h3 style="margin-top: 1.25rem; margin-bottom: 0.35rem;">Daftar Aset yang Dipinjam</h3>

        {{-- Filter Unit Pemilik Aset untuk memudahkan peminjaman lintas Prodi/Unit --}}
        <div class="brw-cross-unit-bar">
            <div class="brw-cross-unit-info">
                <strong>Pinjam Lintas Prodi / Unit:</strong> Kamu bebas pilih aset dari unit mana aja di kampus, atau saring dulu berdasarkan unit pemiliknya.
            </div>
            <div class="brw-unit-filter-box">
                <select id="brwGlobalUnitFilter" class="form-control" aria-label="Saring Unit Pemilik Aset">
                    <option value="">Semua Prodi / Unit Pemilik ({{ $availableAssets->count() }} aset)</option>
                    @foreach ($distinctAssetUnits as $uName)
                        <option value="{{ $uName }}">{{ $uName }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div id="items">
            <div class="borrowing-item brw-item-card">
                <div class="brw-item-top">
                    <span class="brw-item-badge">Aset #1</span>
                    <button type="button" class="btn btn-danger remove-item brw-remove-btn" style="display: none;" aria-label="Hapus item">Hapus</button>
                </div>
                                <div class="form-row">
                    <div class="form-group" style="flex: 3;">
                        <label>Nama Aset / Kode / Unit Pemilik <span style="color: #dc2626;">*</span></label>
                        <div class="brw-asset-picker" data-brw-picker>
                            <input type="hidden" class="brw-asset-id-input" name="items[0][asset_id]" value="{{ old('items.0.asset_id') }}" required>
                            <button type="button" class="brw-picker-trigger is-placeholder">
                                <span class="brw-picker-label">Pilih aset dari seluruh unit...</span>
                                <span>&#9662;</span>
                            </button>
                            <div class="brw-picker-backdrop"></div>
                            <div class="brw-picker-panel">
                                <div class="brw-picker-sheet-head">
                                    <span>Pilih Aset yang Dipinjam</span>
                                    <button type="button" class="brw-picker-close">&times;</button>
                                </div>
                                <div class="brw-picker-search-wrap">
                                    <input type="text" class="brw-picker-search" placeholder="Ketik nama aset, kode, unit, atau lokasi..." autocomplete="off">
                                </div>
                                <div class="brw-picker-meta"></div>
                                <div class="brw-picker-list"></div>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="items[0][quantity]" value="1">
                    <div class="form-group">
                        <label>Satuan</label>
                        <input type="text" class="form-control" name="items[0][unit]" value="{{ old('items.0.unit', 'unit') }}" required>
                    </div>
                    <div class="form-group" style="flex: 2;">
                        <label>Keterangan</label>
                        <textarea rows="1" class="form-control wa-autogrow" name="items[0][note]" placeholder="Kelengkapan tambahan / kondisi khusus (opsional)">{{ old('items.0.note') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <button type="button" id="add-item" class="btn btn-secondary" style="margin-top: 0.25rem;">+ Tambah Aset</button>
        </div></div>

        <div class="btn-group" style="margin-top: 1.5rem;">
            <a class="btn btn-secondary" href="{{ route('borrowings.index') }}">Batal</a>
            <button class="btn btn-primary" type="submit">Kirim Pengajuan</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
(() => {
window.filterRoomsBySelectedUnit = function () {
    const unitSel = document.getElementById('brwOwnerUnitSelect');
    const roomSel = document.getElementById('brwRoomNameInput');
    if (!unitSel || !roomSel || roomSel.tagName !== 'SELECT') return;

    if (!roomSel._allRooms) {
        roomSel._allRooms = Array.from(roomSel.options)
            .slice(1)
            .map(o => ({
                value: o.value,
                text: o.textContent.trim(),
                unitId: String(o.dataset.unitId || '').trim()
            }));
    }

    const selectedUnitId = String(unitSel.value || '').trim();
    const selectedUnitLabel = (unitSel.options[unitSel.selectedIndex]?.textContent || '').toLowerCase();
    const prevRoom = roomSel.value;

    const existingWrapper = roomSel.nextElementSibling;
    if (existingWrapper && existingWrapper.classList.contains('ss-wrapper')) {
        existingWrapper.remove();
        roomSel.style.display = '';
    }

    if (!selectedUnitId) {
        roomSel.innerHTML = '<option value="">-- Pilih Unit Pengampu terlebih dahulu --</option>';
        roomSel.value = '';
        roomSel.disabled = true;
        if (typeof window.initSearchableSelects === 'function') {
            window.initSearchableSelects(roomSel.parentElement);
        }
        return;
    }

    // Saring ketat berdasarkan unit_id (atau pencocokan kata kunci unit jika data lokasi belum punya unit_id)
    const unitKeywords = selectedUnitLabel
        .replace(/laboratorium/g, 'lab')
        .split(/[\s\-:()]+/)
        .filter(w => w.length >= 4 && !['unit', 'prodi', 'teknik', 'bagian'].includes(w));

    const matched = roomSel._allRooms.filter(r => {
        if (r.unitId !== '') {
            return r.unitId === selectedUnitId;
        }
        const roomLower = r.value.toLowerCase();
        return unitKeywords.length > 0 && unitKeywords.some(kw => roomLower.includes(kw));
    });

    roomSel.innerHTML = matched.length > 0
        ? '<option value="">-- Pilih Ruangan (' + matched.length + ' tersedia) --</option>'
        : '<option value="">-- Tidak ada ruangan pada unit ini --</option>';

    const seen = new Set();
    let stillValid = false;
    matched.forEach(r => {
        const key = r.value.toLowerCase();
        if (seen.has(key)) return;
        seen.add(key);
        const opt = document.createElement('option');
        opt.value = r.value;
        opt.textContent = r.text;
        opt.dataset.unitId = r.unitId;
        if (r.value === prevRoom) {
            opt.selected = true;
            stillValid = true;
        }
        roomSel.appendChild(opt);
    });

    if (!stillValid) {
        roomSel.value = matched.length === 1 ? matched[0].value : '';
    }
    roomSel.disabled = matched.length === 0;
    const locInput = document.querySelector('[name="usage_location"]');
    const activeCat = document.querySelector('input[name="borrowing_category"]:checked')?.value || 'barang';
    if (activeCat === 'ruangan' && locInput) locInput.value = roomSel.value;

    if (typeof window.initSearchableSelects === 'function') {
        window.initSearchableSelects(roomSel.parentElement);
    }
};

document.addEventListener('DOMContentLoaded', () => {
    const unitSel = document.getElementById('brwOwnerUnitSelect');
    const roomSel = document.getElementById('brwRoomNameInput');
    if (unitSel && roomSel) {
        unitSel.addEventListener('change', () => {
            window.filterRoomsBySelectedUnit();
            const activeCat = document.querySelector('input[name="borrowing_category"]:checked')?.value || 'barang';
            if (typeof window.toggleE04OfficialSheet === 'function') window.toggleE04OfficialSheet(activeCat);
        });
        roomSel.addEventListener('change', () => {
            const titleEl = document.getElementById('e04DynamicTitle');
            if (titleEl && roomSel.value) titleEl.textContent = 'FORMULIR PERMOHONAN PENGGUNAAN ' + roomSel.value.toUpperCase();
            const locInput = document.querySelector('[name="usage_location"]');
            const activeCat = document.querySelector('input[name="borrowing_category"]:checked')?.value || 'barang';
            if (activeCat === 'ruangan' && locInput) {
                locInput.value = roomSel.value;
            }
        });
        window.filterRoomsBySelectedUnit();
        const initCat2 = document.querySelector('input[name="borrowing_category"]:checked')?.value || 'barang';
        if (typeof window.toggleE04OfficialSheet === 'function') window.toggleE04OfficialSheet(initCat2);
    }
});

window.isLabKomputerRoomSelected = function () {
    const unitSel = document.getElementById('brwOwnerUnitSelect');
    if (!unitSel) return false;
    const unitVal = String(unitSel.value || '').trim();
    if (!unitVal) return false;
    const selectedOpt = unitSel.options[unitSel.selectedIndex];
    const unitText = (selectedOpt ? selectedOpt.textContent : '').toLowerCase();
    return unitText.includes('komputer');
};

window.toggleE04OfficialSheet = function (cat) {
    const unifiedCard = document.getElementById('brwUnifiedApplicantCard');
    const e04Sheet = document.getElementById('brwE04OfficialSheet');
    const noSopBox = document.getElementById('brwNoRoomSopNotice');
    const unitSel = document.getElementById('brwOwnerUnitSelect');
    const submitBtn = document.querySelector('#borrowingCreateForm button[type="submit"], form button[type="submit"]');
    if (!unifiedCard || !e04Sheet) return;

    if (cat !== 'ruangan') {
        document.body.classList.remove('is-mobile-labkom-mode');
        const mb = document.getElementById('brwMobileE04PreviewBar');
        if (mb) mb.style.display = 'none';
        unifiedCard.style.display = '';
        if (typeof window.syncHiddenCardRequiredState === 'function') window.syncHiddenCardRequiredState(false);
        e04Sheet.style.display = 'none';
        if (noSopBox) noSopBox.style.display = 'none';
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.style.opacity = '1';
            submitBtn.style.cursor = 'pointer';
        }
        return;
    }

    const isMobileViewport = window.innerWidth <= 768;
    const hasUnitChosen = Boolean(String(unitSel?.value || '').trim());
    const isKomputer = window.isLabKomputerRoomSelected();
    const mobileBar = document.getElementById('brwMobileE04PreviewBar');

    if (isKomputer && isMobileViewport) {
        document.body.classList.add('is-mobile-labkom-mode');
        unifiedCard.style.display = '';
        if (typeof window.syncHiddenCardRequiredState === 'function') window.syncHiddenCardRequiredState(false);
        if (mobileBar) mobileBar.style.display = 'flex';
    } else {
        document.body.classList.remove('is-mobile-labkom-mode');
        unifiedCard.style.display = 'none';
        if (typeof window.syncHiddenCardRequiredState === 'function') window.syncHiddenCardRequiredState(true);
        if (mobileBar) mobileBar.style.display = 'none';
    }

    if (isKomputer) {
        e04Sheet.style.display = 'block';
        if (typeof window.syncMainFormToE04LivePreview === 'function') window.syncMainFormToE04LivePreview();
        if (typeof window.refreshLabPcAvailability === 'function') setTimeout(() => window.refreshLabPcAvailability(), 40);
        if (noSopBox) noSopBox.style.display = 'none';
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.style.opacity = '1';
            submitBtn.style.cursor = 'pointer';
        }
        const roomNameVal = document.getElementById('brwRoomNameInput')?.value || 'LABORATORIUM KOMPUTER';
        const titleEl = document.getElementById('e04DynamicTitle');
        if (titleEl) {
            titleEl.textContent = 'FORM PERMOHONAN PENGGUNAAN ' + roomNameVal.toUpperCase();
        }
        if (typeof window.syncE04ToMainForm === 'function') {
            window.syncE04ToMainForm();
        }
        if (typeof initBrwAutoGrow === 'function') {
            setTimeout(() => initBrwAutoGrow(e04Sheet), 25);
        }
    } else if (hasUnitChosen) {
        // Unit selain Laboratorium Komputer dipilih -> tampilkan pesan SOP belum tersedia
        e04Sheet.style.display = 'none';
        if (noSopBox) noSopBox.style.display = 'block';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.55';
            submitBtn.style.cursor = 'not-allowed';
        }
    } else {
        // Belum memilih unit pengampu -> kosongkan area form di bawahnya
        e04Sheet.style.display = 'none';
        if (noSopBox) noSopBox.style.display = 'none';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.55';
            submitBtn.style.cursor = 'not-allowed';
        }
    }
};

window.toggleE04StrikeItem = function (groupType, clickedEl) {
    const groupId = groupType === 'status' ? 'e04StatusStrikeGroup' : 'e04ActivityStrikeGroup';
    const groupEl = document.getElementById(groupId);
    if (!groupEl || !clickedEl) return;

    const allOpts = Array.from(groupEl.querySelectorAll('.e04-strike-opt'));
    const willStrike = !clickedEl.classList.contains('is-struck');
    const currentlyStruckCount = allOpts.filter(o => o.classList.contains('is-struck')).length;

    if (willStrike && currentlyStruckCount >= allOpts.length - 1) {
        return;
    }

    clickedEl.classList.toggle('is-struck', willStrike);

    const remainingOpts = allOpts.filter(o => !o.classList.contains('is-struck'));
    allOpts.forEach(o => o.classList.remove('is-final-choice'));
    if (remainingOpts.length === 1) {
        remainingOpts[0].classList.add('is-final-choice');
    }

    const chosenVal = remainingOpts.length === 1 ? remainingOpts[0].dataset.value : '';
    if (groupType === 'status' && chosenVal) {
        const statusSel = document.getElementById('brwStatusLabelInput');
        const roleSel = document.getElementById('brwBorrowerRoleSelect');
        const idLbl = document.getElementById('e04IdLabelText');
        if (statusSel) statusSel.value = chosenVal;
        if (roleSel && ['Mahasiswa', 'Dosen', 'Karyawan'].includes(chosenVal)) {
            roleSel.value = chosenVal;
        }
        if (idLbl) {
            idLbl.textContent = chosenVal === 'Mahasiswa' ? 'NIM' : (chosenVal === 'Dosen' ? 'NIP / NIDN' : 'NIM / NIP / NIDN');
        }
    } else if (groupType === 'activity' && chosenVal) {
        const actSel = document.getElementById('brwActivityTypeInput');
        if (actSel) actSel.value = chosenVal;
    }
};

window._labSelectedPcs = [];
window._labAvailabilityState = {
    locked_gender: null,
    gender_blocked: false,
    occupied_pcs: {},
    maintenance_pcs: [],
    available_count: 20,
    active_sessions: []
};
window.updateLabPcCounters = function () {
    const target = Math.min(20, Math.max(1, parseInt(document.getElementById('e04ParticipantInput')?.value || '1', 10) || 1));
    if (window._labSelectedPcs.length > target) {
        window._labSelectedPcs = window._labSelectedPcs.slice(0, target);
        if (typeof window.renderLabPcGrid === 'function') {
            window.renderLabPcGrid();
            return;
        }
    }
    const selEl = document.getElementById('labSelectedCounter');
    const tgtEl = document.getElementById('labTargetCounter');
    if (selEl) selEl.textContent = String(window._labSelectedPcs.length);
    if (tgtEl) tgtEl.textContent = String(target);
    const hiddenPcs = document.getElementById('brwSelectedPcsInput');
    if (hiddenPcs) hiddenPcs.value = JSON.stringify(window._labSelectedPcs);
    const devInp = document.getElementById('e04DevicesInput');
    if (devInp && window._labSelectedPcs.length > 0) {
        const sorted = [...window._labSelectedPcs].sort((a, b) => a - b);
        devInp.value = `${sorted.length} Unit PC (${sorted.map(n => 'PC ' + n).join(', ')})`;
        const dInp = document.getElementById('e04DateInput');
            if (dInp && typeof window.syncE04Date === 'function') window.syncE04Date(dInp);
            if (window.innerWidth > 768 && typeof window.syncE04ToMainForm === 'function') window.syncE04ToMainForm();
        if (typeof autoGrowNoteField === 'function') autoGrowNoteField(devInp);
    }
};
window.renderLabPcGrid = function () {
    const state = window._labAvailabilityState;
    const banner = document.getElementById('labSessionStatusBanner');
    const submitBtn = document.querySelector('#borrowingCreateForm button[type="submit"], form button[type="submit"]');
    const isKomputer = typeof window.isLabKomputerRoomSelected === 'function' && window.isLabKomputerRoomSelected();
    const activeCat = document.querySelector('input[name="borrowing_category"]:checked')?.value || 'barang';
    if (banner) {
        if (state.gender_blocked) {
            const gLabel = state.locked_gender === 'P' ? 'Perempuan' : 'Laki-laki';
            banner.innerHTML = `<span style="color:#dc2626;font-weight:700;">Mohon maaf, jadwal ini sudah digunakan oleh rombel ${gLabel}, silakan pilih jam lain.</span>`;
        } else if (state.locked_gender) {
            const gLabel = state.locked_gender === 'P' ? 'Perempuan' : 'Laki-laki';
            const users = (state.active_sessions || []).map(s => `${s.rombel} (${(s.pcs || []).length} PC)`).join(', ');
            banner.innerHTML = `<span style="color:#0284c7;font-weight:700;">Sesi terbuka untuk rombel ${gLabel} dengan sisa <strong>${state.available_count} PC</strong> yang masih tersedia.`;
        } else {
            banner.innerHTML = `<span style="color:#059669;font-weight:700;">Sesi masih kosong dengan ${state.available_count} PC tersedia</span>, silakan pilih kursi PC yang dibutuhkan.`;
        }
    }
    if (activeCat === 'ruangan' && isKomputer && submitBtn) {
        submitBtn.disabled = Boolean(state.gender_blocked);
        submitBtn.style.opacity = state.gender_blocked ? '0.55' : '1';
        submitBtn.style.cursor = state.gender_blocked ? 'not-allowed' : 'pointer';
    }
    document.querySelectorAll('#labPcSelectorSection .lab-pc-btn').forEach(btn => {
        const pcNum = Number(btn.dataset.pc);
        const sub = btn.querySelector('.lab-pc-sub');
        btn.classList.remove('is-selected', 'is-occupied', 'is-maintenance', 'is-blocked');
        btn.disabled = false;
        if (state.maintenance_pcs.includes(pcNum)) {
            btn.classList.add('is-maintenance');
            btn.disabled = true;
            if (sub) sub.textContent = 'Rusak';
            window._labSelectedPcs = window._labSelectedPcs.filter(n => n !== pcNum);
            return;
        }
        if (state.occupied_pcs && state.occupied_pcs[pcNum]) {
            btn.classList.add('is-occupied');
            btn.disabled = true;
            if (sub) sub.textContent = state.occupied_pcs[pcNum];
            window._labSelectedPcs = window._labSelectedPcs.filter(n => n !== pcNum);
            return;
        }
        if (state.gender_blocked) {
            btn.classList.add('is-blocked');
            btn.disabled = true;
            if (sub) sub.textContent = 'Terkunci';
            window._labSelectedPcs = [];
            return;
        }
        const slotEl = btn.closest('.lab-pc-slot');
        if (window._labSelectedPcs.includes(pcNum)) {
            btn.classList.add('is-selected');
            if (slotEl) slotEl.classList.add('has-selected');
            if (sub) sub.textContent = 'Dipilih';
        } else {
            if (slotEl) slotEl.classList.remove('has-selected');
            if (sub) sub.textContent = 'Kosong';
        }
    });
    window.updateLabPcCounters();
};
window.toggleLabPcSeat = function (pcNum) {
    const target = Math.min(20, Math.max(1, parseInt(document.getElementById('e04ParticipantInput')?.value || '1', 10) || 1));
    if (window._labSelectedPcs.includes(pcNum)) {
        window._labSelectedPcs = window._labSelectedPcs.filter(n => n !== pcNum);
    } else {
        if (window._labSelectedPcs.length >= target) {
            window._labSelectedPcs.shift();
        }
        window._labSelectedPcs.push(pcNum);
    }
    window.renderLabPcGrid();
};
window.autoSelectLabCluster = function () {
    if (window._labAvailabilityState.gender_blocked) return;
    const needed = Math.min(20, Math.max(1, parseInt(document.getElementById('e04ParticipantInput')?.value || '1', 10) || 1));
    const clusters = [[4, 3], [2, 1], [5, 6], [7, 8], [14, 13, 12], [11, 10, 9], [15, 16, 17], [18, 19, 20]];
    const isFree = (pc) => !window._labAvailabilityState.maintenance_pcs.includes(pc)
        && !(window._labAvailabilityState.occupied_pcs && window._labAvailabilityState.occupied_pcs[pc]);
    const freeClusters = clusters.map(c => c.filter(isFree)).filter(c => c.length > 0);
    const totalFree = freeClusters.reduce((s, c) => s + c.length, 0);
    if (totalFree < needed) {
        alert(`Sisa kapasitas hanya ${totalFree} PC, tidak mencukupi untuk ${needed} peserta.`);
        return;
    }
    const singleFit = freeClusters.find(c => c.length >= needed);
    if (singleFit) {
        window._labSelectedPcs = singleFit.slice(0, needed);
        window.renderLabPcGrid();
        return;
    }
    const picked = [];
    const sortedClusters = [...freeClusters].sort((a, b) => b.length - a.length);
    for (const c of sortedClusters) {
        for (const pc of c) {
            if (picked.length < needed) picked.push(pc);
        }
        if (picked.length >= needed) break;
    }
    window._labSelectedPcs = picked;
    window.renderLabPcGrid();
};
window.refreshLabPcAvailability = async function () {
    let isoDate = document.getElementById('brw_borrow_date')?.value || '';
    const rawDisp = (document.getElementById('e04DateInput')?.value || '').trim();
    if (/^\d{2}\/\d{2}\/\d{4}$/.test(rawDisp)) {
        const [dd, mm, yyyy] = rawDisp.split('/');
        isoDate = `${yyyy}-${mm}-${dd}`;
        const isoEl = document.getElementById('brw_borrow_date');
        const retEl = document.getElementById('brw_return_date');
        if (isoEl) isoEl.value = isoDate;
        if (retEl) retEl.value = isoDate;
    }
    const startTime = document.getElementById('e04StartTimeInput')?.value || '08:00';
    const endTime = document.getElementById('e04EndTimeInput')?.value || '12:00';
    const rombel = document.getElementById('brwRombelCodeInput')?.value || '';
    const gender = document.getElementById('brwSessionGenderSelect')?.value || '';
    if (!isoDate) return;
    try {
        const params = new URLSearchParams({ date: isoDate, start_time: startTime, end_time: endTime, rombel, gender });
        const res = await fetch(`{{ route("borrowings.lab-availability") }}?${params.toString()}`, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (res.ok) {
            window._labAvailabilityState = await res.json();
            window.renderLabPcGrid();
        }
    } catch (e) {}
};

window.syncE04ToMainForm = function () {
    const mapPairs = [
        ['e04NameInput', '[name="borrower_name"]'],
        ['e04IdentifierInput', '[name="borrower_identifier"]'],
        ['e04OrgInput', '[name="organization_name"]'],
        ['e04PhoneInput', '[name="borrower_phone"]'],
        ['e04EmailInput', '[name="borrower_email"]'],
        ['e04StartTimeInput', '[name="start_time"]'],
        ['e04EndTimeInput', '[name="end_time"]'],
        ['e04ParticipantInput', '[name="participant_count"]'],
        ['e04DevicesInput', '[name="required_devices"]'],
        ['e04SupervisorInput', '[name="supervisor_lecturer"]'],
        ['e04PurposeInput', '[name="purpose"]'],
    ];
    mapPairs.forEach(([srcId, targetSel]) => {
        const src = document.getElementById(srcId);
        const dst = document.querySelector(targetSel);
        if (src && dst) {
            dst.value = src.value;
        }
    });

    const signName = document.getElementById('e04SignBorrowerName');
    const nameVal = document.getElementById('e04NameInput')?.value?.trim();
    if (signName && nameVal) {
        signName.textContent = nameVal;
    }

    const rombelHidden = document.getElementById('brwRombelCodeInput');
    const rombelVis = document.getElementById('brwRombelVisibleInput');
    if (rombelHidden && rombelVis) {
        rombelHidden.value = rombelVis.value.trim();
    }
};

window.syncHiddenCardRequiredState = function (isHidden) {
    const unifiedCard = document.getElementById('brwUnifiedApplicantCard');
    if (!unifiedCard) return;
    unifiedCard.querySelectorAll('input, select, textarea').forEach(el => {
        if (isHidden) {
            if (el.hasAttribute('required')) {
                el.dataset.wasRequired = '1';
                el.removeAttribute('required');
            }
        } else if (el.dataset.wasRequired === '1') {
            el.setAttribute('required', 'required');
        }
    });
};

window.switchBorrowingCategory = function (cat) {
    if (typeof window.toggleE04OfficialSheet === 'function') window.toggleE04OfficialSheet(cat);
    const roomSec = document.getElementById('brwRoomSection');
    const srvSec = document.getElementById('brwServiceSection');
    const assetsWrap = document.getElementById('brwAssetsWrapper');
    const roomInp = document.getElementById('brwRoomNameInput');
    const ownerRoomSel = document.getElementById('brwOwnerUnitSelect');
    const ownerSrvSel = document.getElementById('brwServiceOwnerUnitSelect');

    document.querySelectorAll('#brwCategoryTabs label').forEach(lbl => {
        const radio = lbl.querySelector('input[type="radio"]');
        const active = radio && radio.value === cat;
        lbl.style.border = active ? '1.5px solid var(--primary-color)' : '1px solid var(--border-color)';
        lbl.style.background = active ? 'rgba(37,99,235,0.08)' : 'var(--card-bg)';
        lbl.style.fontWeight = active ? '700' : '600';
    });

    if (roomSec) roomSec.style.display = cat === 'ruangan' ? 'block' : 'none';
    if (ownerRoomSel) {
        ownerRoomSel.disabled = false;
        ownerRoomSel.removeAttribute('disabled');
        const unitWrap = ownerRoomSel.nextElementSibling;
        if (unitWrap && unitWrap.classList.contains('ss-wrapper')) {
            unitWrap.classList.toggle('is-disabled', ownerRoomSel.disabled);
            const trig = unitWrap.querySelector('.ss-trigger');
            if (trig) {
                trig.disabled = ownerRoomSel.disabled;
                trig.style.pointerEvents = ownerRoomSel.disabled ? 'none' : 'auto';
                trig.style.opacity = ownerRoomSel.disabled ? '0.65' : '1';
            }
        }
    }

    const locGroup = document.getElementById('brwUsageLocationGroup');
    const locInput = document.querySelector('[name="usage_location"]');
    if (locGroup && locInput) {
        if (cat === 'ruangan') {
            locGroup.style.display = 'none';
            locInput.removeAttribute('required');
            if (roomInp && roomInp.value) locInput.value = roomInp.value;
        } else {
            locGroup.style.display = '';
            locInput.setAttribute('required', 'required');
        }
    }
    const itemsCard = document.getElementById('brwItemsWrapper') || document.getElementById('brwItemsCardSection');
    const purposeLbl = document.getElementById('brwPurposeLabel');
    const reqDevices = document.getElementById('brwRequiredDevicesInput');
    if (itemsCard) {
        itemsCard.style.display = cat === 'ruangan' ? 'none' : '';
    }
    if (typeof window.toggleE04OfficialSheet === 'function') window.toggleE04OfficialSheet(cat);
    const returnGroup = document.getElementById('brwReturnDateGroup');
    const returnInput = document.getElementById('brw_return_date');
    const borrowIsoInput = document.getElementById('brw_borrow_date');
    const nonRoomRoleGroup = document.getElementById('brwNonRoomRoleGroup');
    document.querySelectorAll('.brw-room-only-field').forEach(el => {
        el.style.display = cat === 'ruangan' ? '' : 'none';
    });
    if (nonRoomRoleGroup) {
        nonRoomRoleGroup.style.display = cat === 'ruangan' ? 'none' : '';
    }
    if (returnGroup && returnInput) {
        if (cat === 'ruangan') {
            returnGroup.style.display = 'none';
            returnInput.removeAttribute('required');
            if (borrowIsoInput && borrowIsoInput.value) {
                returnInput.value = borrowIsoInput.value;
            }
        } else {
            returnGroup.style.display = '';
            returnInput.setAttribute('required', 'required');
        }
    }
    if (purposeLbl) {
        purposeLbl.innerHTML = cat === 'ruangan'
            ? 'Latar Belakang Kegiatan <span style="color: #dc2626;">*</span>'
            : 'Keperluan / Kegiatan <span style="color: #dc2626;">*</span>';
    }
    if (typeof initBrwAutoGrow === 'function') {
        setTimeout(() => initBrwAutoGrow(), 20);
    }
    if (cat === 'ruangan' && typeof window.filterRoomsBySelectedUnit === 'function') {
        window.filterRoomsBySelectedUnit();
        const initCat2 = document.querySelector('input[name="borrowing_category"]:checked')?.value || 'barang';
        if (typeof window.toggleE04OfficialSheet === 'function') window.toggleE04OfficialSheet(initCat2);
    }
    if (srvSec) srvSec.style.display = cat === 'jasa' ? 'block' : 'none';
    if (roomInp) roomInp.required = cat === 'ruangan';
    if (ownerRoomSel) ownerRoomSel.disabled = false;
        ownerRoomSel.removeAttribute('disabled');
    if (ownerSrvSel) ownerSrvSel.disabled = cat !== 'jasa';

    if (assetsWrap) {
        assetsWrap.querySelectorAll('.brw-asset-id-input').forEach(inp => {
            inp.required = cat === 'barang';
        });
    }
};
    const ASSET_CATALOG = @json($assetCatalogJson).map(a => ({
        ...a,
        codeLower: a.code.toLowerCase(),
        nameLower: a.name.toLowerCase(),
        unitLower: a.unit.toLowerCase(),
        haystack: `${a.code} ${a.name} ${a.unit} ${a.location}`.toLowerCase()
    }));

    let n = 1;
    const root = document.getElementById('items');
    const unitFilterEl = document.getElementById('brwGlobalUnitFilter');
    const borrowDate = document.getElementById('brw_borrow_date');
    const returnDate = document.getElementById('brw_return_date');

    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]));
    }

    function getSelectedAssetIds(excludeHiddenInput = null) {
        const ids = new Set();
        root.querySelectorAll('.brw-asset-id-input').forEach(inp => {
            if (inp !== excludeHiddenInput && inp.value) ids.add(String(inp.value));
        });
        return ids;
    }

    function searchBorrowableAssets(query, unitFilter, limit = 35) {
        const q = String(query || '').trim().toLowerCase();
        const tokens = q ? q.split(/\s+/).filter(Boolean) : [];
        const scored = [];

        for (let i = 0; i < ASSET_CATALOG.length; i++) {
            const it = ASSET_CATALOG[i];
            if (unitFilter && it.unit !== unitFilter) continue;
            if (tokens.length > 0 && !tokens.every(t => it.haystack.includes(t))) continue;
            let score = 10;
            if (q) {
                if (it.codeLower.startsWith(q)) score += 100;
                else if (it.codeLower.includes(q)) score += 80;
                if (it.nameLower.startsWith(q)) score += 60;
                else if (it.nameLower.includes(q)) score += 40;
                if (it.unitLower.includes(q)) score += 25;
            }
            scored.push({ it, score });
        }

        if (q) {
            scored.sort((a, b) => b.score - a.score || a.it.nameLower.localeCompare(b.it.nameLower));
        }
        return {
            total: scored.length,
            results: scored.slice(0, limit).map(s => s.it)
        };
    }

    function syncPickerDisplay(picker) {
        const hidden = picker.querySelector('.brw-asset-id-input');
        const label = picker.querySelector('.brw-picker-label');
        const trigger = picker.querySelector('.brw-picker-trigger');
        const found = ASSET_CATALOG.find(a => a.id === String(hidden.value));
        if (found) {
            label.textContent = `${found.name} - ${found.code} (${found.unit})`;
            trigger.classList.remove('is-placeholder');
        } else {
            label.textContent = 'Pilih aset dari seluruh unit...';
            trigger.classList.add('is-placeholder');
        }
    }

    function renderPickerList(picker) {
        const searchInp = picker.querySelector('.brw-picker-search');
        const metaEl = picker.querySelector('.brw-picker-meta');
        const listEl = picker.querySelector('.brw-picker-list');
        const hidden = picker.querySelector('.brw-asset-id-input');
        const unitFilter = unitFilterEl ? unitFilterEl.value : '';
        const q = searchInp ? searchInp.value : '';
        const { total, results } = searchBorrowableAssets(q, unitFilter, 35);
        const takenIds = getSelectedAssetIds(hidden);

        metaEl.textContent = unitFilter
            ? `Unit ${unitFilter}: menampilkan ${results.length} dari ${total} aset`
            : `Lintas semua unit: menampilkan ${results.length} dari ${total} aset tersedia`;

        if (results.length === 0) {
            listEl.innerHTML = `<div style="padding: 1rem; text-align: center; font-size: 0.82rem; color: var(--text-secondary);">Tidak ada aset tersedia yang cocok dengan pencarian Anda.</div>`;
            return;
        }

        listEl.innerHTML = results.map(it => {
            const isSelected = it.id === String(hidden.value);
            const isDup = takenIds.has(it.id);
            return `
                <div class="brw-picker-opt ${isSelected ? 'is-selected' : ''} ${isDup ? 'is-duplicate' : ''}" data-asset-id="${esc(it.id)}">
                    <div class="brw-opt-title">${esc(it.name)} <span style="color: var(--primary-color); font-weight: 600;">(${esc(it.code)})</span></div>
                    <div class="brw-opt-sub">
                        <span class="brw-unit-tag">${esc(it.unit)}</span>
                        <span>Lokasi: ${esc(it.location)}</span>
                        ${isDup ? '<span style="color:#dc2626;font-weight:700;">(Sudah dipilih)</span>' : ''}
                    </div>
                </div>
            `;
        }).join('');
    }

    function openPicker(picker) {
        document.querySelectorAll('[data-brw-picker].is-open').forEach(p => { if (p !== picker) p.classList.remove('is-open', 'open-upward'); });
        const rect = picker.getBoundingClientRect();
        const spaceBelow = window.innerHeight - rect.bottom;
        picker.classList.toggle('open-upward', window.innerWidth > 768 && spaceBelow < 340);
        const searchInp = picker.querySelector('.brw-picker-search');
        if (searchInp) searchInp.value = '';
        renderPickerList(picker);
        picker.classList.add('is-open');
        if (searchInp && window.innerWidth > 768) {
            setTimeout(() => searchInp.focus(), 25);
        }
    }

    function syncItemBadges() {
        const cards = root.querySelectorAll('.borrowing-item');
        cards.forEach((card, idx) => {
            const badge = card.querySelector('.brw-item-badge');
            if (badge) badge.textContent = `Aset #${idx + 1}`;
            const rmBtn = card.querySelector('.remove-item');
            if (rmBtn) rmBtn.style.display = cards.length > 1 ? 'inline-flex' : 'none';
        });
    }

    if (borrowDate && returnDate) {
        const syncDates = () => {
            if (borrowDate.value) {
                returnDate.min = borrowDate.value;
                if (returnDate.value && returnDate.value < borrowDate.value) {
                    returnDate.value = borrowDate.value;
                }
            }
        };
        borrowDate.addEventListener('change', syncDates);
        syncDates();
    }

    document.addEventListener('click', (e) => {
        const trigger = e.target.closest('.brw-picker-trigger');
        if (trigger) {
            const picker = trigger.closest('[data-brw-picker]');
            picker.classList.contains('is-open') ? picker.classList.remove('is-open', 'open-upward') : openPicker(picker);
            return;
        }
        const opt = e.target.closest('.brw-picker-opt');
        if (opt && !opt.classList.contains('is-duplicate')) {
            const picker = opt.closest('[data-brw-picker]');
            const hidden = picker.querySelector('.brw-asset-id-input');
            hidden.value = opt.dataset.assetId;
            syncPickerDisplay(picker);
            picker.classList.remove('is-open', 'open-upward');
            return;
        }
        if (e.target.closest('.brw-picker-backdrop') || e.target.closest('.brw-picker-close')) {
            document.querySelectorAll('[data-brw-picker].is-open').forEach(p => p.classList.remove('is-open', 'open-upward'));
            return;
        }
        if (!e.target.closest('[data-brw-picker]')) {
            document.querySelectorAll('[data-brw-picker].is-open').forEach(p => p.classList.remove('is-open', 'open-upward'));
        }
    });

    document.addEventListener('input', (e) => {
        const searchInp = e.target.closest('.brw-picker-search');
        if (searchInp) {
            renderPickerList(searchInp.closest('[data-brw-picker]'));
        }
    });

    function autoGrowNoteField(el) {
        if (!el) return;
        const baseH = el.closest('.e04-table') ? 24 : 40;
        el.style.setProperty('height', baseH + 'px', 'important');
        const scrollH = el.scrollHeight;
        const nextH = Math.min(Math.max(baseH, scrollH), 220);
        el.style.setProperty('height', nextH + 'px', 'important');
        el.style.overflowY = scrollH > 220 ? 'auto' : 'hidden';
    }

    function initBrwAutoGrow(root = document) {
        root.querySelectorAll('textarea.wa-autogrow').forEach(el => {
            autoGrowNoteField(el);
            if (!el.dataset.waBound) {
                el.dataset.waBound = '1';
                el.addEventListener('input', () => autoGrowNoteField(el));
                el.addEventListener('change', () => autoGrowNoteField(el));
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => initBrwAutoGrow());

    document.getElementById('add-item').addEventListener('click', () => {
        const idx = n++;
        const card = document.createElement('div');
        card.className = 'borrowing-item brw-item-card';
        card.innerHTML = `
            <div class="brw-item-top">
                <span class="brw-item-badge">Aset #${idx + 1}</span>
                <button type="button" class="btn btn-danger remove-item brw-remove-btn" aria-label="Hapus item">Hapus</button>
            </div>
        </div>
        <div class="form-row">
                <div class="form-group" style="flex: 3;">
                    <label>Nama Aset / Kode / Unit Pemilik <span style="color: #dc2626;">*</span></label>
                    <div class="brw-asset-picker" data-brw-picker>
                        <input type="hidden" class="brw-asset-id-input" name="items[${idx}][asset_id]" required>
                        <button type="button" class="brw-picker-trigger is-placeholder">
                            <span class="brw-picker-label">Pilih aset dari seluruh unit...</span>
                            <span>&#9662;</span>
                        </button>
                        <div class="brw-picker-backdrop"></div>
                        <div class="brw-picker-panel">
                            <div class="brw-picker-sheet-head">
                                <span>Pilih Aset yang Dipinjam</span>
                                <button type="button" class="brw-picker-close">&times;</button>
                            </div>
                            <div class="brw-picker-search-wrap">
                                <input type="text" class="brw-picker-search" placeholder="Ketik nama aset, kode, unit, atau lokasi..." autocomplete="off">
                            </div>
                            <div class="brw-picker-meta"></div>
                            <div class="brw-picker-list"></div>
                        </div>
                    </div>
                </div>
                <input type="hidden" name="items[${idx}][quantity]" value="1">
                <div class="form-group">
                    <label>Satuan</label>
                    <input type="text" class="form-control" name="items[${idx}][unit]" value="unit" required>
                </div>
                <div class="form-group" style="flex: 2;">
                    <label>Keterangan</label>
                    <textarea rows="1" class="form-control wa-autogrow" name="items[${idx}][note]" placeholder="Kelengkapan tambahan / kondisi khusus (opsional)"></textarea>
                </div>
            </div>
        `;
        root.appendChild(card);
        initBrwAutoGrow(card);
        syncItemBadges();
    });

    root.addEventListener('click', (e) => {
        const rm = e.target.closest('.remove-item');
        if (rm && root.querySelectorAll('.borrowing-item').length > 1) {
            rm.closest('.borrowing-item').remove();
            syncItemBadges();
        }
    });

    root.querySelectorAll('[data-brw-picker]').forEach(syncPickerDisplay);
    syncItemBadges();

    // ==================== AUTO-SAVE DRAFT FORM PEMINJAMAN ====================
    const BRW_DRAFT_KEY = @json('sinadas_borrowing_draft_v2__u' . auth()->id() . '_' . \Illuminate\Support\Str::slug((string) auth()->user()->level));
    const formEl = document.querySelector('form[action*="borrowings"]');
    const statusEl = document.getElementById('brwDraftStatus');
    const clearBtn = document.getElementById('brwClearDraftBtn');
    const hasServerOld = {{ $errors->any() ? 'true' : 'false' }};
    let saveTimer = null;

    function saveBorrowingDraft() {
        if (!formEl) return;
        const category = formEl.querySelector('input[name="borrowing_category"]:checked')?.value || 'barang';
        const mainFields = {};
        ['organization_name', 'borrower_name', 'borrower_phone', 'usage_location', 'borrow_date', 'return_date', 'borrower_role', 'purpose', 'room_name', 'service_request_id'].forEach(name => {
            const el = formEl.querySelector(`[name="${name}"]`);
            if (el) mainFields[name] = el.value;
        });
        mainFields.owner_unit_id = category === 'ruangan'
            ? (document.getElementById('brwOwnerUnitSelect')?.value || '')
            : (document.getElementById('brwServiceOwnerUnitSelect')?.value || '');

        const items = Array.from(root.querySelectorAll('.borrowing-item')).map(card => ({
            asset_id: card.querySelector('.brw-asset-id-input')?.value || '',
            unit: card.querySelector('input[name$="[unit]"]')?.value || 'unit',
            note: card.querySelector('[name$="[note]"]')?.value || ''
        }));

        const hasData = (mainFields.borrower_phone || '').trim() !== ''
            || (mainFields.usage_location || '').trim() !== ''
            || (mainFields.purpose || '').trim() !== ''
            || (mainFields.room_name || '').trim() !== ''
            || items.some(it => it.asset_id !== '' || (it.note || '').trim() !== '');

        if (!hasData) return;

        try {
            localStorage.setItem(BRW_DRAFT_KEY, JSON.stringify({ category, mainFields, items }));
            const now = new Date();
            const hh = String(now.getHours()).padStart(2, '0');
            const mm = String(now.getMinutes()).padStart(2, '0');
            if (statusEl) statusEl.textContent = `Draft tersimpan otomatis (${hh}:${mm})`;
            if (clearBtn) clearBtn.style.display = 'inline-flex';
        } catch (e) {}
    }

    function restoreBorrowingDraft() {
        if (hasServerOld || !formEl) return;
        try {
            const raw = localStorage.getItem(BRW_DRAFT_KEY);
            if (!raw) return;
            const parsed = JSON.parse(raw);
            if (!parsed || typeof parsed !== 'object') return;

            if (parsed.category) {
                const radio = formEl.querySelector(`input[name="borrowing_category"][value="${parsed.category}"]`);
                if (radio) {
                    radio.checked = true;
                    window.switchBorrowingCategory(parsed.category);
                }
            }

            if (parsed.mainFields) {
                Object.entries(parsed.mainFields).forEach(([name, val]) => {
                    if (name === 'owner_unit_id') {
                        const targetOwner = parsed.category === 'ruangan'
                            ? document.getElementById('brwOwnerUnitSelect')
                            : document.getElementById('brwServiceOwnerUnitSelect');
                        if (targetOwner && val !== undefined) { targetOwner.value = val; if (parsed.category === 'ruangan' && typeof window.filterRoomsBySelectedUnit === 'function') window.filterRoomsBySelectedUnit(); }
                        return;
                    }
                    const el = formEl.querySelector(`[name="${name}"]`);
                    if (el && val !== undefined && val !== null) {
                        el.value = val;
                        if (el.tagName === 'TEXTAREA') el.dispatchEvent(new Event('input', { bubbles: true }));
                    }
                });
            }

            if (Array.isArray(parsed.items) && parsed.items.length > 0) {
                while (root.querySelectorAll('.borrowing-item').length < parsed.items.length) {
                    document.getElementById('add-item').click();
                }
                const cards = root.querySelectorAll('.borrowing-item');
                parsed.items.forEach((it, idx) => {
                    const card = cards[idx];
                    if (!card) return;
                    const hidden = card.querySelector('.brw-asset-id-input');
                    const unitInp = card.querySelector('input[name$="[unit]"]');
                    const noteInp = card.querySelector('[name$="[note]"]');
                    const picker = card.querySelector('[data-brw-picker]');
                    if (hidden) hidden.value = it.asset_id || '';
                    if (unitInp && it.unit) unitInp.value = it.unit;
                    if (noteInp) { noteInp.value = it.note || ''; autoGrowNoteField(noteInp); }
                    if (picker) syncPickerDisplay(picker);
                });
            }

            if (statusEl) statusEl.textContent = 'Draft sebelumnya dipulihkan';
            if (clearBtn) clearBtn.style.display = 'inline-flex';
        } catch (e) {}
    }

    window.clearBorrowingDraft = function () {
        if (!confirm('Yakin mau hapus draft peminjaman yang tersimpan dan mulai isi dari awal?')) return;
        localStorage.removeItem(BRW_DRAFT_KEY);
        localStorage.removeItem('sinadas_e04_draft_v3__' + (window.__SINADAS_AUTH_SCOPE__ || 'guest'));
        localStorage.removeItem('sinadas_e04_draft_v3__' + (window.__SINADAS_AUTH_SCOPE__ || 'guest'));
        window.location.reload();
    };

    function queueSaveDraft() {
        clearTimeout(saveTimer);
        saveTimer = setTimeout(saveBorrowingDraft, 450);
    }

    formEl?.addEventListener('input', queueSaveDraft);
    formEl?.addEventListener('change', queueSaveDraft);
    document.addEventListener('click', (e) => {
        if (e.target.closest('.brw-picker-opt') || e.target.closest('.remove-item')) {
            queueSaveDraft();
        }
    });
    formEl?.addEventListener('submit', () => {
        localStorage.removeItem(BRW_DRAFT_KEY);
        localStorage.removeItem('sinadas_e04_draft_v3__' + (window.__SINADAS_AUTH_SCOPE__ || 'guest'));
        localStorage.removeItem('sinadas_e04_draft_v3__' + (window.__SINADAS_AUTH_SCOPE__ || 'guest'));
    });

    restoreBorrowingDraft();
})();

document.addEventListener('DOMContentLoaded', function syncInitialBorrowingCategoryState() {
    const activeCat = document.querySelector('input[name="borrowing_category"]:checked')?.value || 'barang';
    if (typeof window.switchBorrowingCategory === 'function') {
        window.switchBorrowingCategory(activeCat);
    if (typeof window.toggleE04OfficialSheet === 'function') window.toggleE04OfficialSheet(activeCat);
    }
});

document.addEventListener('change', (ev) => {
    if (ev.target && (ev.target.id === 'brwOwnerUnitSelect' || ev.target.id === 'brwRoomNameInput')) {
        const activeCat = document.querySelector('input[name="borrowing_category"]:checked')?.value || 'barang';
        if (typeof window.toggleE04OfficialSheet === 'function') {
            window.toggleE04OfficialSheet(activeCat);
        }
    }
}, true);

document.addEventListener('DOMContentLoaded', () => {
    const bindLiveE04Inputs = () => {
        ['e04DateInput', 'e04StartTimeInput', 'e04EndTimeInput'].forEach(id => {
            const el = document.getElementById(id);
            if (el && !el._boundLiveLab) {
                el._boundLiveLab = true;
                el.addEventListener('input', () => window.refreshLabPcAvailability());
                el.addEventListener('change', () => window.refreshLabPcAvailability());
            }
        });
        const partEl = document.getElementById('e04ParticipantInput');
        if (partEl && !partEl._boundLivePart) {
            partEl._boundLivePart = true;
            partEl.addEventListener('input', () => window.updateLabPcCounters());
            partEl.addEventListener('change', () => window.updateLabPcCounters());
        }
        window.refreshLabPcAvailability();
        window.updateLabPcCounters();
    };
    setTimeout(bindLiveE04Inputs, 120);
});

document.addEventListener('input', (e) => {
    if (e.target && ['e04DateInput', 'e04StartTimeInput', 'e04EndTimeInput', 'brwRombelVisibleInput'].includes(e.target.id)) {
        if (typeof window.refreshLabPcAvailability === 'function') window.refreshLabPcAvailability();
    }
    if (e.target && e.target.id === 'e04ParticipantInput') {
        if (typeof window.updateLabPcCounters === 'function') window.updateLabPcCounters();
    }
}, true);
document.addEventListener('change', (e) => {
    if (e.target && ['e04DateInput', 'e04StartTimeInput', 'e04EndTimeInput', 'brwSessionGenderSelect', 'brwRombelVisibleInput'].includes(e.target.id)) {
        if (typeof window.refreshLabPcAvailability === 'function') window.refreshLabPcAvailability();
    }
    if (e.target && e.target.id === 'e04ParticipantInput') {
        if (typeof window.updateLabPcCounters === 'function') window.updateLabPcCounters();
    }
}, true);

(() => {
    const getE04DraftKey = () => 'sinadas_e04_draft_v3__' + (window.__SINADAS_AUTH_SCOPE__ || 'guest');
    let isRestoringE04 = false;

    window.saveE04ExtraDraft = function () {
        if (isRestoringE04) return;
        if (window.innerWidth <= 768 && typeof window.syncMainFormToE04LivePreview === 'function') {
            window.syncMainFormToE04LivePreview();
        }
        try {
            const activeCat = document.querySelector('input[name="borrowing_category"]:checked')?.value || 'barang';
            const statusStruck = Array.from(document.querySelectorAll('#e04StatusStrikeGroup .e04-strike-opt.is-struck')).map(el => el.dataset.value);
            const actStruck = Array.from(document.querySelectorAll('#e04ActivityStrikeGroup .e04-strike-opt.is-struck')).map(el => el.dataset.value);
            const state = {
                category: activeCat,
                owner_unit_id: document.getElementById('brwOwnerUnitSelect')?.value || '',
                room_name: document.getElementById('brwRoomNameInput')?.value || '',
                e04_name: document.getElementById('e04NameInput')?.value || '',
                e04_id: document.getElementById('e04IdentifierInput')?.value || '',
                e04_org: document.getElementById('e04OrgInput')?.value || '',
                e04_phone: document.getElementById('e04PhoneInput')?.value || '',
                e04_email: document.getElementById('e04EmailInput')?.value || '',
                e04_date: document.getElementById('e04DateInput')?.value || '',
                e04_start: document.getElementById('e04StartTimeInput')?.value || '',
                e04_end: document.getElementById('e04EndTimeInput')?.value || '',
                e04_part: document.getElementById('e04ParticipantInput')?.value || '',
                e04_dev: document.getElementById('e04DevicesInput')?.value || '',
                e04_sup: document.getElementById('e04SupervisorInput')?.value || '',
                e04_purpose: document.getElementById('e04PurposeInput')?.value || '',
                rombel: document.getElementById('brwRombelVisibleInput')?.value || '',
                gender: document.getElementById('brwSessionGenderSelect')?.value || '',
                selected_pcs: Array.isArray(window._labSelectedPcs) ? window._labSelectedPcs : [],
                status_struck: statusStruck,
                act_struck: actStruck,
            };
            localStorage.setItem(getE04DraftKey(), JSON.stringify(state));

            const statusBar = document.getElementById('brwDraftStatusBar');
            const statusText = document.getElementById('brwDraftStatusText');
            if (statusBar && statusText) {
                const now = new Date();
                const hh = String(now.getHours()).padStart(2, '0');
                const mm = String(now.getMinutes()).padStart(2, '0');
                statusBar.style.display = 'flex';
                statusText.textContent = `Draft tersimpan otomatis (${hh}:${mm})`;
            }
        } catch (e) {}
    };

    window.restoreE04ExtraDraft = function () {
        try {
            const raw = localStorage.getItem(getE04DraftKey());
            if (!raw) return;
            const s = JSON.parse(raw);
            if (!s || typeof s !== 'object') return;

            isRestoringE04 = true;

            if (s.category) {
                const rad = document.querySelector(`input[name="borrowing_category"][value="${s.category}"]`);
                if (rad) rad.checked = true;
                if (typeof window.switchBorrowingCategory === 'function') window.switchBorrowingCategory(s.category);
            }
            if (s.owner_unit_id) {
                const uSel = document.getElementById('brwOwnerUnitSelect');
                if (uSel) {
                    uSel.value = s.owner_unit_id;
                    if (typeof window.filterRoomsBySelectedUnit === 'function') window.filterRoomsBySelectedUnit();
                }
            }
            if (s.room_name) {
                const rSel = document.getElementById('brwRoomNameInput');
                if (rSel) {
                    rSel.value = s.room_name;
                    const locMain = document.querySelector('[name="usage_location"]');
                    if (locMain) locMain.value = s.room_name;
                }
            }

            const e04MainFormMap = {
                borrower_name: s.e04_name,
                borrower_identifier: s.e04_id,
                organization_name: s.e04_org,
                borrower_phone: s.e04_phone,
                borrower_email: s.e04_email,
                start_time: s.e04_start,
                end_time: s.e04_end,
                participant_count: s.e04_part,
                required_devices: s.e04_dev,
                supervisor_lecturer: s.e04_sup,
                purpose: s.e04_purpose,
            };
            Object.entries(e04MainFormMap).forEach(([fname, fval]) => {
                const mel = document.querySelector(`form[action*="borrowings"] [name="${fname}"]`);
                if (mel && fval !== undefined && fval !== null && fval !== '') {
                    mel.value = fval;
                    if (mel.tagName === 'TEXTAREA') mel.dispatchEvent(new Event('input', { bubbles: true }));
                }
            });
            if (s.e04_date) {
                const dDisp = document.getElementById('brw_borrow_date_display');
                if (dDisp) {
                    dDisp.value = s.e04_date;
                    dDisp.dispatchEvent(new Event('input', { bubbles: true }));
                }
            }
            if (Array.isArray(s.status_struck)) {
                const chosenSt = ['Mahasiswa', 'Dosen', 'Peneliti', 'Lainnya'].find(x => !s.status_struck.includes(x));
                const stSel = document.getElementById('brwStatusLabelInput');
                if (stSel && chosenSt) stSel.value = chosenSt;
            }
            if (Array.isArray(s.act_struck)) {
                const chosenAct = ['Praktikum mandiri', 'Penelitian', 'Lainnya'].find(x => !s.act_struck.includes(x));
                const actSel = document.getElementById('brwActivityTypeInput');
                if (actSel && chosenAct) actSel.value = chosenAct;
            }

            const e04MainFormMap_2 = {
                borrower_name: s.e04_name,
                borrower_identifier: s.e04_id,
                organization_name: s.e04_org,
                borrower_phone: s.e04_phone,
                borrower_email: s.e04_email,
                start_time: s.e04_start,
                end_time: s.e04_end,
                participant_count: s.e04_part,
                required_devices: s.e04_dev,
                supervisor_lecturer: s.e04_sup,
                purpose: s.e04_purpose,
            };
            Object.entries(e04MainFormMap_2).forEach(([fname, fval]) => {
                const mel = document.querySelector(`form[action*="borrowings"] [name="${fname}"]`);
                if (mel && fval !== undefined && fval !== null && fval !== '') {
                    mel.value = fval;
                    if (mel.tagName === 'TEXTAREA') mel.dispatchEvent(new Event('input', { bubbles: true }));
                }
            });
            if (s.e04_date) {
                const dDisp = document.getElementById('brw_borrow_date_display');
                if (dDisp) {
                    dDisp.value = s.e04_date;
                    dDisp.dispatchEvent(new Event('input', { bubbles: true }));
                }
            }
            if (Array.isArray(s.status_struck)) {
                const chosenSt = ['Mahasiswa', 'Dosen', 'Peneliti', 'Lainnya'].find(x => !s.status_struck.includes(x));
                const stSel = document.getElementById('brwStatusLabelInput');
                if (stSel && chosenSt) stSel.value = chosenSt;
            }
            if (Array.isArray(s.act_struck)) {
                const chosenAct = ['Praktikum mandiri', 'Penelitian', 'Lainnya'].find(x => !s.act_struck.includes(x));
                const actSel = document.getElementById('brwActivityTypeInput');
                if (actSel && chosenAct) actSel.value = chosenAct;
            }

            const fieldMap = {
                e04NameInput: s.e04_name,
                e04IdentifierInput: s.e04_id,
                e04OrgInput: s.e04_org,
                e04PhoneInput: s.e04_phone,
                e04EmailInput: s.e04_email,
                e04DateInput: s.e04_date,
                e04StartTimeInput: s.e04_start,
                e04EndTimeInput: s.e04_end,
                e04ParticipantInput: s.e04_part,
                e04DevicesInput: s.e04_dev,
                e04SupervisorInput: s.e04_sup,
                e04PurposeInput: s.e04_purpose,
                brwRombelVisibleInput: s.rombel,
                brwSessionGenderSelect: s.gender,
            };
            Object.entries(fieldMap).forEach(([id, val]) => {
                const el = document.getElementById(id);
                if (el && val !== undefined && val !== '') el.value = val;
            });

            if (Array.isArray(s.status_struck)) {
                document.querySelectorAll('#e04StatusStrikeGroup .e04-strike-opt').forEach(opt => {
                    opt.classList.toggle('is-struck', s.status_struck.includes(opt.dataset.value));
                });
            }
            if (Array.isArray(s.act_struck)) {
                document.querySelectorAll('#e04ActivityStrikeGroup .e04-strike-opt').forEach(opt => {
                    opt.classList.toggle('is-struck', s.act_struck.includes(opt.dataset.value));
                });
            }

            if (Array.isArray(s.selected_pcs) && s.selected_pcs.length > 0) {
                window._labSelectedPcs = s.selected_pcs.map(Number);
            }

            if (typeof window.toggleE04OfficialSheet === 'function' && s.category) {
                window.toggleE04OfficialSheet(s.category);
            }
            const dInp = document.getElementById('e04DateInput');
            if (dInp && typeof window.syncE04Date === 'function') window.syncE04Date(dInp);
            if (window.innerWidth > 768 && typeof window.syncE04ToMainForm === 'function') window.syncE04ToMainForm();

            const statusBar = document.getElementById('brwDraftStatusBar');
            const statusText = document.getElementById('brwDraftStatusText');
            if (statusBar && statusText) {
                statusBar.style.display = 'flex';
                statusText.textContent = 'Draft sebelumnya dipulihkan';
            }

            isRestoringE04 = false;

            if (typeof window.refreshLabPcAvailability === 'function') {
                window.refreshLabPcAvailability();
            }
        } catch (e) {
            isRestoringE04 = false;
        }
    };

    document.addEventListener('input', () => window.saveE04ExtraDraft(), true);
    document.addEventListener('change', () => window.saveE04ExtraDraft(), true);
    document.addEventListener('click', (ev) => {
        if (!ev.target) return;
        if (ev.target.closest('#brwDraftStatusBar button')) {
            try { localStorage.removeItem(getE04DraftKey()); } catch (e) {}
            return;
        }
        if (ev.target.closest('.lab-pc-btn, .e04-strike-opt, #labPcSelectorSection button, .ss-option, input[name="borrowing_category"]')) {
            setTimeout(() => window.saveE04ExtraDraft(), 60);
        }
    }, true);

    document.addEventListener('submit', (ev) => {
        if (ev.target && ev.target.querySelector('input[name="borrowing_category"]')) {
            try { localStorage.removeItem(getE04DraftKey()); } catch (e) {}
        }
    }, true);

    window.addEventListener('load', () => {
        setTimeout(() => window.restoreE04ExtraDraft(), 180);
    });
})();

document.addEventListener('click', (ev) => {
    const btn = ev.target && ev.target.closest('button[type="submit"]');
    if (!btn) return;
    const activeCat = document.querySelector('input[name="borrowing_category"]:checked')?.value || 'barang';
    if (activeCat === 'ruangan' && typeof window.isLabKomputerRoomSelected === 'function' && window.isLabKomputerRoomSelected()) {
        const dInp = document.getElementById('e04DateInput');
            if (dInp && typeof window.syncE04Date === 'function') window.syncE04Date(dInp);
            if (window.innerWidth > 768 && typeof window.syncE04ToMainForm === 'function') window.syncE04ToMainForm();
        if (typeof window.updateLabPcCounters === 'function') window.updateLabPcCounters();
    }
}, true);

    window.syncMainFormToE04LivePreview = function () {
        const sheet = document.getElementById('brwE04OfficialSheet');
        const form = document.querySelector('form[action*="borrowings"]');
        if (!sheet || !form) return;

        const valOf = (name) => {
            const el = form.querySelector(`[name="${name}"]`);
            return el ? String(el.value || '').trim() : '';
        };

        const setFieldVal = (el, val) => {
            if (!el) return;
            el.value = val;
            el.setAttribute('value', val);
            if (el.tagName === 'TEXTAREA') {
                el.textContent = val;
            }
        };

        const idMap = {
            e04NameInput: valOf('borrower_name'),
            e04IdentifierInput: valOf('borrower_identifier'),
            e04OrgInput: valOf('organization_name'),
            e04PhoneInput: valOf('borrower_phone'),
            e04EmailInput: valOf('borrower_email'),
            e04DateInput: document.getElementById('brw_borrow_date_display')?.value || '',
            e04StartTimeInput: valOf('start_time'),
            e04EndTimeInput: valOf('end_time'),
            e04ParticipantInput: valOf('participant_count'),
            e04DevicesInput: valOf('required_devices'),
            e04SupervisorInput: valOf('supervisor_lecturer'),
            e04PurposeInput: valOf('purpose'),
        };

        Object.entries(idMap).forEach(([id, val]) => {
            setFieldVal(document.getElementById(id), val);
        });

        // Sinkronisasi cadangan berdasarkan label baris tabel E-04 bila ID berbeda
        const labelToVal = {
            'tanggal penggunaan': document.getElementById('brw_borrow_date_display')?.value || '',
            'waktu mulai': valOf('start_time'),
            'waktu selesai': valOf('end_time'),
            'jumlah peserta': valOf('participant_count'),
            'perangkat diperlukan': valOf('required_devices'),
            'dosen pendamping': valOf('supervisor_lecturer'),
        };
        sheet.querySelectorAll('.e04-table tr').forEach(tr => {
            const lbl = (tr.querySelector('.e04-lbl')?.textContent || '').trim().toLowerCase();
            if (Object.prototype.hasOwnProperty.call(labelToVal, lbl)) {
                const inp = tr.querySelector('input, textarea');
                if (inp) setFieldVal(inp, labelToVal[lbl]);
            }
        });

        // Sinkronisasi C. LATAR BELAKANG KEGIATAN
        const purposeVal = valOf('purpose');
        const purposeTa = sheet.querySelector('textarea[placeholder*="latar belakang"], #e04PurposeInput');
        if (purposeTa) setFieldVal(purposeTa, purposeVal);

        // Sinkronisasi coretan Status Pemohon & Tujuan / Kegiatan
        const activeStatus = valOf('borrower_status_label') || 'Mahasiswa';
        document.querySelectorAll('#e04StatusStrikeGroup .e04-strike-opt').forEach(opt => {
            opt.classList.toggle('is-struck', opt.dataset.value !== activeStatus);
        });

        const activeAct = valOf('activity_type') || 'Praktikum mandiri';
        document.querySelectorAll('#e04ActivityStrikeGroup .e04-strike-opt').forEach(opt => {
            opt.classList.toggle('is-struck', opt.dataset.value !== activeAct);
        });
    };

    window.openMobileE04PreviewModal = function () {
        window.syncMainFormToE04LivePreview();
        const sheet = document.getElementById('brwE04OfficialSheet');
        const modalBody = document.getElementById('brwMobileE04ModalBody');
        const backdrop = document.getElementById('brwMobileE04ModalBackdrop');
        if (!sheet || !modalBody || !backdrop) return;

        modalBody.innerHTML = '';
        const clone = sheet.cloneNode(true);
        clone.id = 'brwE04OfficialSheetClone';
        const clonedPcSec = clone.querySelector('#labPcSelectorSection');
        if (clonedPcSec) clonedPcSec.remove();

        // Salin properti .value aktual dari seluruh input/textarea asli ke elemen hasil clone
        const origFields = sheet.querySelectorAll('input, textarea');
        const cloneFields = clone.querySelectorAll('input, textarea');
        origFields.forEach((origEl, idx) => {
            if (cloneFields[idx]) {
                cloneFields[idx].value = origEl.value;
                if (cloneFields[idx].tagName === 'TEXTAREA') {
                    cloneFields[idx].textContent = origEl.value;
                }
            }
        });

        clone.style.pointerEvents = 'none';
        const scaleWrap = document.createElement('div');
        scaleWrap.style.width = '100%';
        scaleWrap.style.overflow = 'hidden';
        scaleWrap.appendChild(clone);
        modalBody.appendChild(scaleWrap);

        backdrop.style.display = 'flex';
        backdrop.scrollTop = 0;
        document.body.style.overflow = 'hidden';

        requestAnimationFrame(() => {
            const availW = Math.max(260, modalBody.clientWidth - 2);
            const sheetW = 720;
            const scale = Math.min(1, availW / sheetW);
            clone.style.transform = `scale(${scale})`;
            scaleWrap.style.height = Math.ceil(clone.offsetHeight * scale) + 'px';
        });
    };

    window.closeMobileE04PreviewModal = function () {
        const backdrop = document.getElementById('brwMobileE04ModalBackdrop');
        if (backdrop) {
            backdrop.style.display = 'none';
            document.body.style.overflow = '';
        }
    };

    document.addEventListener('DOMContentLoaded', function () {
        const form = document.querySelector('form[action*="borrowings"]');
        if (form) {
            const handleMobileDraftAndSync = () => {
                window.syncMainFormToE04LivePreview();
                if (typeof window.saveE04ExtraDraft === 'function') window.saveE04ExtraDraft();
            };
            form.addEventListener('input', handleMobileDraftAndSync);
            form.addEventListener('change', handleMobileDraftAndSync);
        }
        window.addEventListener('resize', function () {
            const activeCat = document.querySelector('input[name="borrowing_category"]:checked')?.value || 'barang';
            if (typeof window.toggleE04OfficialSheet === 'function') {
                window.toggleE04OfficialSheet(activeCat);
            }
        });
    });
</script>
@endpush
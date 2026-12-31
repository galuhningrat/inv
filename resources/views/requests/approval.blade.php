@extends('layouts.app')

@section('title', 'Approval Surat Pengajuan')
@section('page-title', 'Approval Surat Pengajuan')

@push('styles')
<style>
    /* ==================== DESKTOP PLATFORM ERGONOMICS ==================== */
    .desk-workspace {
        max-width: 1020px;
        margin: 0 auto;
        padding: 0 0 1.75rem;
    }
    .desk-top-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.65rem;
        margin-bottom: 0.9rem;
    }
    .desk-status-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 0.45rem;
    }
    .desk-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.32rem 0.72rem;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 700;
        border: 1px solid transparent;
        font-variant-numeric: tabular-nums;
    }
    .dp-wait { background: #fef3c7; color: #92400e; border-color: #fde68a; }
    .dp-ok   { background: #dcfce7; color: #166534; border-color: #bbf7d0; }
    .dp-no   { background: #fee2e2; color: #991b1b; border-color: #fecaca; }
    .dp-hold { background: #ffedd5; color: #9a3412; border-color: #fed7aa; }

    .desk-top-bar .btn {
        padding: 0.42rem 0.85rem;
        font-size: 0.8rem;
        border-radius: 8px;
    }

    /* Lembar Surat Resmi */
    .official-letter-sheet {
        position: relative;
        background: #ffffff;
        color: #1e293b;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        box-shadow:
            0 1px 3px rgba(15, 23, 42, 0.05),
            0 12px 28px -10px rgba(15, 23, 42, 0.1),
            5px 5px 0 -1px #f8fafc,
            5px 5px 0 0 #cbd5e1;
        padding: 1.75rem 2rem;
        overflow: hidden;
    }
    body.dark-mode .official-letter-sheet {
        background: #1e293b;
        color: #f1f5f9;
        border-color: #475569;
        box-shadow: 0 12px 28px -10px rgba(0, 0, 0, 0.45);
    }

    .letter-doc-heading {
        text-align: center;
        margin-bottom: 1.15rem;
    }
    .letter-doc-heading h2 {
        font-family: 'Times New Roman', Georgia, serif;
        font-size: 1.05rem;
        font-weight: 800;
        text-transform: uppercase;
        text-decoration: underline;
        letter-spacing: 0.04em;
        margin: 0 0 0.25rem;
    }
    .letter-doc-heading span {
        display: inline-block;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 0.8rem;
        font-weight: 700;
        color: #2563eb;
        background: rgba(37, 99, 235, 0.08);
        padding: 0.15rem 0.6rem;
        border-radius: 6px;
    }

    /* Grid Identitas Surat (Platform-Adaptive: 2 Pasang di Desktop, 1 Kolom Bersih di Mobile) */
    .letter-meta-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.45rem 2rem;
        padding: 0.85rem 1rem;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        margin-bottom: 1.25rem;
        font-size: 0.85rem;
    }
    body.dark-mode .letter-meta-grid {
        background: #0f172a;
        border-color: #334155;
    }
    .letter-meta-pair {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.2rem 0;
        border-bottom: 1px dashed rgba(148, 163, 184, 0.35);
    }
    .letter-meta-pair:nth-last-child(-n+2) {
        border-bottom: none;
    }
    .letter-meta-label {
        color: #64748b;
        font-weight: 600;
        font-size: 0.8rem;
    }
    .letter-meta-val {
        font-weight: 700;
        text-align: right;
    }

    /* Header Unit & Tabel Item */
    .letter-unit-divider {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.4rem;
        padding: 0.55rem 0.9rem;
        background: rgba(30, 64, 175, 0.06);
        border: 1px solid rgba(30, 64, 175, 0.2);
        border-bottom: none;
        border-radius: 8px 8px 0 0;
        font-weight: 700;
        font-size: 0.86rem;
    }
    .letter-items-paper {
        border: 1px solid #cbd5e1;
        border-radius: 0 0 8px 8px;
        margin-bottom: 1.25rem;
        overflow: hidden;
    }
    body.dark-mode .letter-items-paper {
        border-color: #475569;
    }

    .paper-row-item {
        position: relative;
        display: grid;
        grid-template-columns: 30px minmax(0, 1fr) 136px;
        gap: 0.75rem 1rem;
        padding: 0.85rem 1rem;
        border-bottom: 1px solid #e2e8f0;
        align-items: center;
        transition: background-color 0.22s ease, opacity 0.22s ease;
        overflow: hidden;
    }
    .paper-row-item:last-child {
        border-bottom: none;
    }
    body.dark-mode .paper-row-item {
        border-bottom-color: #334155;
    }

    .paper-row-item.is-approved { background: rgba(22, 163, 74, 0.07); }
    .paper-row-item.is-deferred { background: rgba(245, 158, 11, 0.09); }
    .paper-row-item.is-rejected { background: rgba(220, 38, 38, 0.05); opacity: 0.84; }
    .paper-row-item.is-rejected .row-item-title {
        text-decoration: line-through;
        text-decoration-color: #dc2626;
        text-decoration-thickness: 2px;
        color: #64748b;
    }

    /* 3 Animasi Keputusan Kertas */
    @keyframes stampSlam {
        0% { transform: scale(2.3) rotate(-14deg); opacity: 0; }
        55% { transform: scale(0.92) rotate(-3deg); opacity: 1; }
        100% { transform: scale(1) rotate(-2deg); opacity: 1; }
    }
    @keyframes approveGlow {
        0% { background-color: rgba(22, 163, 74, 0.28); }
        100% { background-color: rgba(22, 163, 74, 0.07); }
    }
    .paper-row-item.anim-approve { animation: approveGlow 0.7s ease-out forwards; }
    .live-approve-stamp {
        position: absolute;
        right: 155px;
        top: 50%;
        margin-top: -16px;
        padding: 0.25rem 0.75rem;
        border: 2px solid #15803d;
        border-radius: 5px;
        color: #15803d;
        background: rgba(220, 252, 231, 0.94);
        font-family: 'Times New Roman', serif;
        font-weight: 900;
        font-size: 0.8rem;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        pointer-events: none;
        z-index: 10;
        animation: stampSlam 0.4s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
    .red-pen-slash {
        position: absolute;
        top: 48%;
        left: 2%;
        width: 0%;
        height: 3px;
        background: #dc2626;
        box-shadow: 0 0 8px rgba(220, 38, 38, 0.55);
        transform: rotate(-1.2deg);
        z-index: 8;
        pointer-events: none;
        transition: width 0.24s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .paper-row-item.anim-strike .red-pen-slash { width: 96%; }
    @keyframes paperCrumpleTossRight {
        0% { transform: scale(1) rotate(0deg) translateX(0); opacity: 1; }
        35% { transform: scale(0.84, 0.72) rotate(3.5deg) translateX(20px); border-radius: 36% 64% 42% 58% / 55% 35% 65% 45%; box-shadow: inset 0 0 24px rgba(15, 23, 42, 0.25); background: #f1f5f9; }
        70% { transform: scale(0.5, 0.46) rotate(15deg) translateX(150px); border-radius: 60% 40% 64% 36% / 42% 58% 42% 58%; opacity: 0.8; }
        100% { transform: scale(0.22, 0.2) rotate(28deg) translateX(420px); border-radius: 50%; opacity: 0.05; }
    }
    .paper-row-item.anim-crumple-right {
        animation: paperCrumpleTossRight 0.56s cubic-bezier(0.32, 0, 0.67, 0) forwards;
        pointer-events: none;
    }
    .paper-dog-ear {
        position: absolute;
        top: 0;
        right: 0;
        width: 0;
        height: 0;
        border-style: solid;
        border-width: 0 0 0 0;
        border-color: transparent #d97706 transparent transparent;
        box-shadow: -2px 2px 5px rgba(180, 83, 9, 0.22);
        z-index: 9;
        pointer-events: none;
        transition: border-width 0.32s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .paper-row-item.anim-fold .paper-dog-ear,
    .paper-row-item.is-deferred .paper-dog-ear {
        border-width: 0 28px 28px 0;
    }
    .paper-row-item.anim-fold { background-color: rgba(245, 158, 11, 0.2); }

    @media (prefers-reduced-motion: reduce) {
        .paper-row-item.anim-crumple-right { animation: none !important; opacity: 0.5; }
        .live-approve-stamp { animation: none !important; }
    }

    .row-no {
        font-weight: 700;
        font-size: 0.84rem;
        text-align: center;
        color: #64748b;
    }
    .row-item-title {
        font-size: 0.95rem;
        font-weight: 700;
        margin: 0;
    }
    .row-item-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.35rem 1.15rem;
        font-size: 0.8rem;
        margin-top: 0.35rem;
        color: #475569;
        font-variant-numeric: tabular-nums;
    }
    body.dark-mode .row-item-meta { color: #cbd5e1; }
    .row-item-meta strong { color: var(--text-primary); }

    .ink-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.28rem;
        padding: 0.18rem 0.52rem;
        border-radius: 5px;
        font-size: 0.68rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border: 1.5px solid currentColor;
    }
    .ink-ok { color: #15803d; background: #dcfce7; }
    .ink-no { color: #b91c1c; background: #fee2e2; }
    .ink-hold { color: #b45309; background: #fef3c7; }

    /* Tombol Aksi Berprofil Ramping & Proporsional di Desktop */
    .row-actions {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
        width: 100%;
    }
    .row-actions form,
    .row-actions .btn {
        width: 100%;
        margin: 0;
    }
    .row-actions .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.3rem;
        padding: 0.32rem 0.6rem;
        font-size: 0.76rem;
        font-weight: 600;
        border-radius: 6px;
        min-height: 30px;
        line-height: 1.2;
        white-space: nowrap;
    }
    .btn-warning { background: #f59e0b; color: #fff; }
    .btn-warning:hover { background: #d97706; }

    /* Footer Total & Pengesahan */
    .letter-bottom-grid {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-top: 1.15rem;
        padding-top: 0.95rem;
        border-top: 2px solid #cbd5e1;
    }
    .letter-bottom-grid .btn {
        padding: 0.42rem 0.85rem;
        font-size: 0.8rem;
        border-radius: 8px;
    }
    .letter-totals-box {
        display: flex;
        gap: 1.75rem;
        flex-wrap: wrap;
        font-variant-numeric: tabular-nums;
    }
    body.dark-mode .letter-doc-heading span {
        color: #93c5fd;
        background: rgba(59, 130, 246, 0.2);
    }
    .letter-totals-box > div div:last-child {
        white-space: nowrap;
    }
    .letter-sig-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        align-items: stretch;
        gap: 0.75rem;
        margin-top: 1.5rem;
        padding-top: 1.15rem;
        border-top: 1px dashed #cbd5e1;
        text-align: center;
        font-family: 'Times New Roman', Georgia, serif;
        font-size: 0.88rem;
    }
    .letter-sig-col {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        align-items: center;
    }
    .letter-sig-head {
        min-height: 1.5rem;
        line-height: 1.25;
        white-space: nowrap;
    }
    .letter-sig-img-box {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 68px;
        width: 100%;
        margin: 0.2rem auto;
    }
    .letter-sig-img-box img {
        max-height: 62px;
        max-width: 155px;
        object-fit: contain;
        background: rgba(255, 255, 255, 0.92);
        padding: 3px 6px;
        border-radius: 6px;
    }
    .letter-sig-name {
        font-weight: 700;
        padding-bottom: 0.15rem;
        border-bottom: 1.5px solid currentColor;
        display: inline-block;
        min-width: 130px;
        white-space: nowrap;
    }

    /* Modal */
    .modal {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(3px);
        justify-content: center;
        align-items: center;
        z-index: 100005;
        padding: 1rem;
    }
    .modal-content {
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        width: 100%;
        max-width: 450px;
        box-shadow: 0 24px 48px -12px rgba(15, 23, 42, 0.25);
        overflow: hidden;
    }
    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.95rem 1.2rem;
        border-bottom: 1px solid var(--border-color);
    }
    .modal-body { padding: 1.15rem 1.2rem; }
    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 0.5rem;
        padding: 0.85rem 1.2rem;
        border-top: 1px solid var(--border-color);
    }
    .close-modal {
        background: none;
        border: none;
        font-size: 1.4rem;
        cursor: pointer;
        color: var(--text-secondary);
        line-height: 1;
    }

    /* ==================== MOBILE TOUCH ERGONOMICS (<= 768px) ==================== */
    @media (max-width: 768px) {
        .official-letter-sheet {
            padding: 1rem 0.9rem;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.08);
        }
        .req-letterhead img {
            max-height: 82px !important;
        }
        .letter-doc-heading h2 {
            font-size: 0.92rem;
            line-height: 1.35;
        }
        .desk-status-pills {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.4rem;
            width: 100%;
        }
        .desk-pill {
            justify-content: center;
            font-size: 0.74rem;
            padding: 0.32rem 0.5rem;
        }
        .desk-top-bar > a.btn {
            width: 100%;
            justify-content: center;
            min-height: 36px;
            font-size: 0.78rem;
        }
        /* Identitas Surat 1 Kolom Bersih di Mobile */
        .letter-meta-grid {
            grid-template-columns: 1fr;
            gap: 0.25rem;
            padding: 0.7rem 0.85rem;
            font-size: 0.8rem;
        }
        .letter-meta-pair:nth-last-child(-n+2) {
            border-bottom: 1px dashed rgba(148, 163, 184, 0.35);
        }
        .letter-meta-pair:last-child {
            border-bottom: none;
        }
        .letter-unit-divider {
            font-size: 0.8rem;
            padding: 0.5rem 0.75rem;
        }
        .paper-row-item {
            grid-template-columns: 1fr;
            padding: 0.85rem 0.8rem;
            gap: 0.65rem;
        }
        .row-no {
            display: none;
        }
        .row-item-title {
            font-size: 0.9rem;
        }
        .row-item-meta {
            flex-direction: column;
            gap: 0.2rem;
            font-size: 0.78rem;
        }
        /* Segmented 3-Column Touch Bar (Setujui | Tolak | Tunda sejajar 1 baris proporsional) */
        .row-actions {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.4rem;
            padding-top: 0.6rem;
            border-top: 1px dashed #cbd5e1;
        }
        .row-actions .btn {
            min-height: 36px;
            padding: 0.35rem 0.3rem;
            font-size: 0.74rem;
            border-radius: 7px;
        }
        .letter-bottom-grid {
            flex-direction: column-reverse;
            align-items: stretch;
            gap: 0.85rem;
        }
        .letter-bottom-grid > a.btn {
            width: 100%;
            justify-content: center;
            min-height: 38px;
        }
        .letter-totals-box {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
        }
        .letter-totals-box > div {
            text-align: left !important;
            background: #f8fafc;
            padding: 0.6rem 0.75rem;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        body.dark-mode .letter-totals-box > div {
            background: #0f172a;
            border-color: #334155;
        }
        .letter-sig-grid {
            font-size: 0.72rem;
            gap: 0.35rem;
        }
        .letter-sig-head {
            white-space: normal !important;
            min-height: 2.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1.2;
        }
        .letter-sig-img-box {
            height: 54px;
        }
        .letter-sig-img-box img {
            max-height: 48px;
            max-width: 92%;
        }
        .letter-sig-name {
            min-width: 0 !important;
            width: 92%;
            font-size: 0.72rem;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .live-approve-stamp {
            right: 0.75rem;
            top: 0.75rem;
            margin-top: 0;
            font-size: 0.72rem;
        }
    }
</style>
@endpush

@section('content')
@php
    $allItems = $assetRequest->items->concat($assetRequest->serviceItems);
    $pendingCount  = $allItems->filter(fn($i) => in_array($i->approval_status, [null, '', 'pending'], true))->count();
    $approvedCount = $allItems->where('approval_status', 'approved')->count();
    $rejectedCount = $allItems->where('approval_status', 'rejected')->count();
    $deferredCount = $allItems->where('approval_status', 'deferred')->count();
@endphp

<div class="desk-workspace">
    @if ($errors->any())
        <div style="margin-bottom: 1rem; padding: 0.85rem 1.1rem; background: #fee2e2; color: #991b1b; border-left: 4px solid #dc2626; border-radius: 8px; font-size: 0.88rem; font-weight: 600;">
            {{ $errors->first() }}
        </div>
    @endif
    <div class="desk-top-bar">
        <div class="desk-status-pills">
            <span class="desk-pill dp-wait">&#9203; Menunggu: {{ $pendingCount }}</span>
            <span class="desk-pill dp-ok">&#10003; Disetujui: {{ $approvedCount }}</span>
            <span class="desk-pill dp-no">&#10007; Ditolak: {{ $rejectedCount }}</span>
            <span class="desk-pill dp-hold">&#9208; Ditangguhkan: {{ $deferredCount }}</span>
        </div>
        
    </div>

    <div class="official-letter-sheet">
        <header class="req-letterhead" style="margin-bottom: 1.1rem; text-align: center;">
            <img src="{{ asset('assets/kop-surat-stti-asli.jpg') }}" alt="Kop Surat Resmi Sekolah Tinggi Teknologi Indonesia" style="width: 100%; max-height: 145px; object-fit: contain; display: block; margin: 0 auto;">
        </header>

        <div class="letter-doc-heading">
            <h2>Lembar Persetujuan Pengajuan Kebutuhan Barang &amp; Jasa</h2>
            <span>Nomor Dokumen: {{ $assetRequest->request_id }}</span>
        </div>

        <div class="letter-meta-grid">
            <div class="letter-meta-pair">
                <span class="letter-meta-label">Nama Pengaju</span>
                <span class="letter-meta-val">{{ $assetRequest->requester->name }}</span>
            </div>
            <div class="letter-meta-pair">
                <span class="letter-meta-label">Periode Ajuan</span>
                <span class="letter-meta-val">{{ $assetRequest->period_month ?? now()->month }}/{{ $assetRequest->period_year ?? now()->year }}</span>
            </div>
            <div class="letter-meta-pair">
                <span class="letter-meta-label">Unit / Bagian</span>
                <span class="letter-meta-val">{{ $assetRequest->unit->name ?? '-' }}</span>
            </div>
            <div class="letter-meta-pair">
                <span class="letter-meta-label">Status Dokumen</span>
                <span class="letter-meta-val">{{ $assetRequest->status }}</span>
            </div>
        </div>

        @php
            $itemsByUnit = $assetRequest->items
                ->groupBy(fn($item) => $item->unit_id ?? ($assetRequest->unit_id ?? 0))
                ->sortKeys();
        @endphp

        @forelse ($itemsByUnit as $unitId => $items)
            @php
                $unitName = $units[$unitId] ?? ($assetRequest->unit->name ?? 'Unit Pengusul');
                $unitTotal = $items->sum(fn($i) => $i->subtotal);
            @endphp
            <div class="letter-unit-divider">
                <span>Unit: {{ $unitName }} ({{ $items->count() }} Item)</span>
                <span>Subtotal Unit: Rp {{ number_format($unitTotal, 0, ',', '.') }}</span>
            </div>

            <div class="letter-items-paper">
                @foreach ($items as $item)
                    @php
                        $st = strtolower(trim((string) ($item->approval_status ?? 'pending'))) ?: 'pending';
                            $isPending = ($st === 'pending');
                        $rowClass = match ($st) {
                            'approved' => 'is-approved',
                            'rejected' => 'is-rejected',
                            'deferred' => 'is-deferred',
                            default => '',
                        };
                    @endphp
                    <div class="paper-row-item {{ $rowClass }}" id="paper-row-asset-{{ $item->id }}">
                        <div class="red-pen-slash" aria-hidden="true"></div>
                        <div class="paper-dog-ear" aria-hidden="true"></div>

                        <div class="row-no">{{ $loop->iteration }}.</div>

                        <div>
                            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem;">
                                <span class="row-item-title">{{ $item->item_name }}</span>
                                <span class="status-badge borrowed">{{ $item->item_type }}</span>
                                <span class="status-badge available">{{ $item->priority ?? 'Normal' }}</span>
                                @if ($st === 'approved')
                                    <span class="ink-badge ink-ok">&#10003; Disetujui</span>
                                @elseif ($st === 'deferred')
                                    <span class="ink-badge ink-hold">&#9208; Ditangguhkan</span>
                                @elseif ($st === 'rejected')
                                    <span class="ink-badge ink-no">&#10007; Ditolak</span>
                                @endif
                            </div>

                            @if ($item->specification)
                                <div style="font-size: 0.84rem; color: #475569; margin-top: 0.15rem;">{{ $item->specification }}</div>
                            @endif

                            @if ($item->reason)
                                <div style="font-size: 0.82rem; color: #475569; font-style: italic; margin-top: 0.2rem;">
                                    Keperluan: {{ $item->reason }}
                                </div>
                            @endif

                            <div class="row-item-meta">
                                <span>Kuantitas: <strong>{{ $item->quantity }} {{ $item->unit }}</strong></span>
                                <span>Harga Satuan: <strong>Rp {{ number_format($item->estimated_price_per_unit ?? 0, 0, ',', '.') }}</strong></span>
                                <span>Jumlah: <strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></span>
                            </div>

                            @if ($item->approval_notes)
                                <div style="margin-top: 0.35rem; font-size: 0.82rem; font-weight: 600; color: {{ $item->approval_status === 'rejected' ? '#b91c1c' : '#b45309' }};">
                                    Catatan: {{ $item->approval_notes }}
                                </div>
                            @endif
                        </div>

                        <div class="row-actions">
                            @can('approveItem', [$assetRequest, $item])
                                @if ($isPending)
                                    <form method="POST" action="{{ route('requests.approve-item', [$assetRequest, $item]) }}" onsubmit="return animatePaperApprove(event, this, {{ $item->id }}, 'asset')">
                                        @csrf
                                        <input type="hidden" name="action" value="approved">
                                        <button type="submit" class="btn btn-success">&#10003; Setujui</button>
                                    </form>
                                    <button type="button" class="btn btn-danger" data-url="{{ route('requests.approve-item', [$assetRequest, $item]) }}" onclick="animatePaperReject({{ $item->id }}, 'asset', this.dataset.url)">&#10007; Tolak</button>
                                    <button type="button" class="btn btn-warning" data-url="{{ route('requests.approve-item', [$assetRequest, $item]) }}" onclick="animatePaperDefer({{ $item->id }}, 'asset', this.dataset.url)">&#9208; Tangguhkan</button>
                                @else
                                    <span style="text-align: center; font-size: 0.78rem; font-weight: 600; color: #64748b;">Tercatat di Surat</span>
                                @endif
                            @endcan
                        </div>
                    </div>
                @endforeach
            </div>
        @empty
            @if ($assetRequest->serviceItems->isEmpty())
                <div style="padding: 1rem; text-align: center; color: #64748b;">
                    Tidak ada item barang maupun jasa pada surat pengajuan ini.
                </div>
            @endif
        @endforelse

        @if ($assetRequest->serviceItems->isNotEmpty())
            @php
                $serviceItemsByUnit = $assetRequest->serviceItems
                    ->groupBy(fn($item) => $item->unit_id ?? ($assetRequest->unit_id ?? 0))
                    ->sortKeys();
            @endphp
            @foreach ($serviceItemsByUnit as $unitId => $items)
                @php
                    $unitName = $units[$unitId] ?? ($assetRequest->unit->name ?? 'Unit Pengusul');
                    $unitTotal = $items->sum(fn($i) => $i->subtotal);
                @endphp
                <div class="letter-unit-divider" style="background: rgba(124, 58, 237, 0.08); border-color: rgba(124, 58, 237, 0.25);">
                    <span>Usulan Jasa &mdash; {{ $unitName }} ({{ $items->count() }} Jasa)</span>
                    <span>Subtotal Jasa: Rp {{ number_format($unitTotal, 0, ',', '.') }}</span>
                </div>

                <div class="letter-items-paper">
                    @foreach ($items as $item)
                        @php
                            $st = strtolower(trim((string) ($item->approval_status ?? 'pending'))) ?: 'pending';
                            $isPending = ($st === 'pending');
                            $rowClass = match ($st) {
                                'approved' => 'is-approved',
                                'rejected' => 'is-rejected',
                                'deferred' => 'is-deferred',
                                default => '',
                            };
                        @endphp
                        <div class="paper-row-item {{ $rowClass }}" id="paper-row-service-{{ $item->id }}">
                            <div class="red-pen-slash" aria-hidden="true"></div>
                            <div class="paper-dog-ear" aria-hidden="true"></div>

                            <div class="row-no">{{ $loop->iteration }}.</div>

                            <div>
                                <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem;">
                                    <span class="row-item-title">{{ $item->item_name }}</span>
                                    <span class="status-badge borrowed">{{ \App\Models\ServiceRequestItem::CATEGORIES[$item->service_category] ?? $item->service_category }}</span>
                                    @if ($st === 'approved')
                                        <span class="ink-badge ink-ok">&#10003; Disetujui</span>
                                    @elseif ($st === 'deferred')
                                        <span class="ink-badge ink-hold">&#9208; Ditangguhkan</span>
                                    @elseif ($st === 'rejected')
                                        <span class="ink-badge ink-no">&#10007; Ditolak</span>
                                    @endif
                                </div>

                                @if ($item->specification)
                                    <div style="font-size: 0.84rem; color: #475569; margin-top: 0.15rem;">{{ $item->specification }}</div>
                                @endif

                                @php
                                    $sd = is_array($item->service_data) ? $item->service_data : [];
                                    $sdDetails = [];
                                    if (!empty($sd['asset_id'])) {
                                        $relAsset = $item->relatedAsset ?? \App\Models\Asset::find($sd['asset_id']);
                                        if ($relAsset) $sdDetails[] = 'Kode Aset: ' . $relAsset->asset_id;
                                    }
                                    if (!empty($sd['maintenance_type'])) $sdDetails[] = 'Jenis: ' . $sd['maintenance_type'];
                                    if (!empty($sd['location'])) $sdDetails[] = 'Lokasi: ' . $sd['location'];
                                    if (!empty($sd['participant_count'])) $sdDetails[] = 'Peserta: ' . $sd['participant_count'] . ' orang';
                                    if (!empty($sd['certification_target'])) $sdDetails[] = 'Target: ' . $sd['certification_target'];
                                    if (!empty($sd['duration']) && !empty($sd['duration_unit'])) $sdDetails[] = 'Durasi: ' . $sd['duration'] . ' ' . $sd['duration_unit'];
                                    if (!empty($sd['topic'])) $sdDetails[] = 'Topik: ' . $sd['topic'];
                                    if (!empty($sd['duration_days'])) $sdDetails[] = 'Durasi: ' . $sd['duration_days'] . ' hari';
                                    if (!empty($sd['start_date']) && !empty($sd['end_date'])) {
                                        $sdDetails[] = 'Jadwal: ' . \Carbon\Carbon::parse($sd['start_date'])->format('d/m/Y') . ' s/d ' . \Carbon\Carbon::parse($sd['end_date'])->format('d/m/Y');
                                    }
                                    if (!empty($sd['schedule_start']) && !empty($sd['schedule_end'])) {
                                        $sdDetails[] = 'Jadwal: ' . \Carbon\Carbon::parse($sd['schedule_start'])->format('d/m/Y') . ' s/d ' . \Carbon\Carbon::parse($sd['schedule_end'])->format('d/m/Y');
                                    }
                                    if (!empty($sd['target_date'])) {
                                        $sdDetails[] = 'Target Selesai: ' . \Carbon\Carbon::parse($sd['target_date'])->format('d/m/Y');
                                    }
                                @endphp
                                @if (!empty($sdDetails))
                                    <div style="font-size: 0.8rem; margin-top: 0.25rem; line-height: 1.4;">
                                        {{ implode(' | ', $sdDetails) }}
                                    </div>
                                @endif

                                @if ($item->reason)
                                    <div style="font-size: 0.82rem; color: #475569; font-style: italic; margin-top: 0.2rem;">
                                        Keperluan: {{ $item->reason }}
                                    </div>
                                @endif

                                <div class="row-item-meta">
                                    <span>Kuantitas: <strong>{{ $item->quantity }} {{ $item->unit }}</strong></span>
                                    <span>Harga Satuan: <strong>Rp {{ number_format($item->estimated_price_per_unit ?? 0, 0, ',', '.') }}</strong></span>
                                    <span>Jumlah: <strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></span>
                                </div>

                                @if ($item->approval_notes)
                                    <div style="margin-top: 0.35rem; font-size: 0.82rem; font-weight: 600; color: {{ $item->approval_status === 'rejected' ? '#b91c1c' : '#b45309' }};">
                                        Catatan: {{ $item->approval_notes }}
                                    </div>
                                @endif
                            </div>

                            <div class="row-actions">
                                @can('approveServiceItem', [$assetRequest, $item])
                                    @if ($isPending)
                                        <form method="POST" action="{{ route('requests.approve-service-item', [$assetRequest, $item]) }}" onsubmit="return animatePaperApprove(event, this, {{ $item->id }}, 'service')">
                                            @csrf
                                            <input type="hidden" name="action" value="approved">
                                            <button type="submit" class="btn btn-success">&#10003; Setujui</button>
                                        </form>
                                        <button type="button" class="btn btn-danger" data-url="{{ route('requests.approve-service-item', [$assetRequest, $item]) }}" onclick="animatePaperReject({{ $item->id }}, 'service', this.dataset.url)">&#10007; Tolak</button>
                                        <button type="button" class="btn btn-warning" data-url="{{ route('requests.approve-service-item', [$assetRequest, $item]) }}" onclick="animatePaperDefer({{ $item->id }}, 'service', this.dataset.url)">&#9208; Tangguhkan</button>
                                    @else
                                        <span style="text-align: center; font-size: 0.78rem; font-weight: 600; color: #64748b;">Tercatat di Surat</span>
                                    @endif
                                @endcan
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        @endif

        <div class="letter-bottom-grid">
            <x-back-button :href="route('requests.show', $assetRequest)" title="Kembali ke Detail Pengajuan" />
            <div class="letter-totals-box">
                <div>
                    <div style="font-size: 0.74rem; text-transform: uppercase; color: #64748b; font-weight: 700;">Total Estimasi Ajuan</div>
                    <div style="font-size: 1.15rem; font-weight: 800;">Rp {{ number_format($assetRequest->total_estimated_price, 0, ',', '.') }}</div>
                </div>
                <div>
                    <div style="font-size: 0.74rem; text-transform: uppercase; color: #64748b; font-weight: 700;">Total Dana Disetujui</div>
                    <div style="font-size: 1.15rem; font-weight: 800; color: #15803d;">Rp {{ number_format($assetRequest->approved_total, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        @php
            $reqUser = $assetRequest->requester;
            $verUser = $assetRequest->verifier
                ?? \App\Models\User::where('level', 'Sarpras')->whereHas('unit', fn ($q) => $q->where('name', 'LIKE', '%Pengadaan%'))->whereNotNull('signature_path')->first()
                ?? \App\Models\User::where('level', 'Sarpras')->whereHas('unit', fn ($q) => $q->where('name', 'LIKE', '%Pengadaan%'))->first();
            $appUser = $assetRequest->approver
                ?? \App\Models\User::where('level', 'Rektor')->whereNotNull('signature_path')->first()
                ?? \App\Models\User::where('level', 'Rektor')->first();

            $isApprovedState = in_array($assetRequest->status, ['Disetujui', 'Dana Cair', 'Dikonfirmasi', 'Diterima', 'Selesai'], true) || !is_null($assetRequest->approved_at);
            $isVerifiedState = !is_null($assetRequest->verified_at) || in_array($assetRequest->status, ['Diverifikasi', 'Disetujui', 'Dana Cair', 'Dikonfirmasi', 'Diterima', 'Selesai'], true);
        @endphp
        <div class="letter-sig-grid">
            <div class="letter-sig-col">
                <div class="letter-sig-head">Dibuat :</div>
                <div class="letter-sig-img-box">
                    @if (optional($reqUser)->signature_url)
                        <img src="{{ $reqUser->signature_url }}" alt="TTD {{ $reqUser->name }}">
                    @endif
                </div>
                <div class="letter-sig-name">{{ optional($reqUser)->name ?? '-' }}</div>
            </div>
            <div class="letter-sig-col">
                <div class="letter-sig-head">Penanggung Jawab :</div>
                <div class="letter-sig-img-box">
                    @if ($isVerifiedState && optional($verUser)->signature_url)
                        <img src="{{ $verUser->signature_url }}" alt="TTD {{ $verUser->name }}">
                    @endif
                </div>
                <div class="letter-sig-name">{{ optional($verUser)->name ?? 'Pak Rizal' }}</div>
            </div>
            <div class="letter-sig-col">
                <div class="letter-sig-head">Disetujui : Ketua STTI</div>
                <div class="letter-sig-img-box">
                    @if ($isApprovedState && optional($appUser)->signature_url)
                        <img src="{{ $appUser->signature_url }}" alt="TTD {{ $appUser->name }}">
                    @endif
                </div>
                <div class="letter-sig-name">{{ optional($appUser)->name ?? auth()->user()->name }}</div>
            </div>
        </div>
    </div>
</div>

<div id="actionModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="actionModalTitle" style="margin: 0; font-size: 1rem;">Konfirmasi Keputusan Surat</h3>
            <button type="button" class="close-modal" onclick="closeActionModal()">&times;</button>
        </div>
        <form id="actionForm" method="POST">
            @csrf
            <input type="hidden" id="actionType" name="action" value="rejected">
            <div class="modal-body">
                <div class="form-group" style="margin: 0;">
                    <label class="form-label">Catatan / Alasan Keputusan *</label>
                    <textarea id="approval_notes_modal" name="approval_notes" class="form-control" rows="3" minlength="3" placeholder="Tuliskan catatan alasan keputusan (minimal 3 karakter)..." required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeActionModal()">Batal</button>
                <button id="actionSubmitBtn" type="submit" class="btn btn-danger">Simpan Keputusan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
let activePaperRow = null;

// 1. Animasi Stempel Tinta Basah saat Disetujui
function animatePaperApprove(event, formEl, itemId, itemType) {
    if (formEl.dataset.submitted === '1') return true;
    event.preventDefault();
    const row = document.getElementById(`paper-row-${itemType}-${itemId}`);
    if (row) {
        row.classList.add('anim-approve');
        const stamp = document.createElement('div');
        stamp.className = 'live-approve-stamp';
        stamp.textContent = 'DISETUJUI';
        row.appendChild(stamp);
    }
    formEl.dataset.submitted = '1';
    setTimeout(() => formEl.submit(), 480);
    return false;
}

// 2. Animasi Coret Pena Merah + Kertas Diremas & Terbuang ke Kanan saat Ditolak
function animatePaperReject(itemId, itemType = 'asset') {
    const row = document.getElementById(`paper-row-${itemType}-${itemId}`);
    if (!row) {
        openDecisionModal(itemId, 'rejected', itemType);
        return;
    }
    activePaperRow = row;
    row.classList.add('anim-strike');
    setTimeout(() => row.classList.add('anim-crumple-right'), 230);
    setTimeout(() => openDecisionModal(itemId, 'rejected', itemType), 620);
}

// 3. Animasi Lipat Sudut Kertas (Dog-Ear) saat Ditangguhkan
function animatePaperDefer(itemId, itemType = 'asset') {
    const row = document.getElementById(`paper-row-${itemType}-${itemId}`);
    if (!row) {
        openDecisionModal(itemId, 'deferred', itemType);
        return;
    }
    activePaperRow = row;
    row.classList.add('anim-fold');
    setTimeout(() => openDecisionModal(itemId, 'deferred', itemType), 360);
}

function openDecisionModal(itemId, action, itemType = 'asset') {
    const modal = document.getElementById('actionModal');
    const title = document.getElementById('actionModalTitle');
    const submitBtn = document.getElementById('actionSubmitBtn');
    const form = document.getElementById('actionForm');
    const actionInput = document.getElementById('actionType');

    if (action === 'deferred') {
        title.textContent = 'Tangguhkan Item pada Surat Pengajuan';
        submitBtn.textContent = 'Simpan Penangguhan';
        submitBtn.className = 'btn btn-warning';
    } else {
        title.textContent = 'Coret & Tolak Item pada Surat Pengajuan';
        submitBtn.textContent = '✗ Konfirmasi Tolak';
        submitBtn.className = 'btn btn-danger';
    }
    actionInput.value = action;

    const assetRequestId = {{ $assetRequest->id }};
    form.action = itemType === 'service'
        ? `/requests/${assetRequestId}/service-items/${itemId}/approve`
        : `/requests/${assetRequestId}/items/${itemId}/approve`;

    modal.style.display = 'flex';
    document.getElementById('approval_notes_modal').value = '';
    setTimeout(() => document.getElementById('approval_notes_modal')?.focus(), 50);
}

function closeActionModal() {
    document.getElementById('actionModal').style.display = 'none';
    if (activePaperRow) {
        activePaperRow.classList.remove('anim-strike', 'anim-crumple-right', 'anim-fold');
        activePaperRow = null;
    }
}
</script>
@endpush
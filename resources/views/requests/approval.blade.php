@extends('layouts.app')

@section('title', 'Approval Pengajuan')
@section('page-title', 'Approval Pengajuan')

@push('styles')
<style>
    /* ==================== MODERN EDITORIAL PAPER SHEET ==================== */
    .modern-sheet-stage {
        max-width: 1040px;
        margin: 0 auto;
        padding-bottom: 1.5rem;
    }
    .modern-paper {
        position: relative;
        background: var(--card-bg, #ffffff);
        border: 1px solid rgba(148, 163, 184, 0.32);
        border-radius: 18px;
        box-shadow:
            0 1px 2px rgba(15, 23, 42, 0.04),
            0 12px 32px -8px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }
    .modern-paper-accent {
        height: 5px;
        background: linear-gradient(90deg, #2563eb 0%, #3b82f6 50%, #06b6d4 100%);
    }

    /* Header Dokumen */
    .mp-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        padding: 1.5rem 1.75rem 1.25rem;
        border-bottom: 1px solid var(--border-color, #e2e8f0);
    }
    .mp-doc-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #2563eb;
        margin-bottom: 0.3rem;
    }
    .mp-doc-title {
        margin: 0;
        font-size: 1.45rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--text-primary);
        line-height: 1.2;
    }
    .mp-header-right {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        flex-wrap: wrap;
    }
    .mp-pill-counter {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.42rem 0.85rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
        background: rgba(245, 158, 11, 0.12);
        color: #b45309;
        border: 1px solid rgba(245, 158, 11, 0.28);
    }

    .mp-body {
        padding: 1.5rem 1.75rem;
    }

    /* Bento Metadata Grid */
    .mp-bento-grid {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 1rem;
        margin-bottom: 1.25rem;
    }
    .mp-bento-card {
        background: var(--light-bg, #f8fafc);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 14px;
        padding: 1rem 1.25rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 0.55rem;
    }
    .mp-kv-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        font-size: 0.88rem;
    }
    .mp-kv-label {
        color: var(--text-secondary, #64748b);
        font-weight: 500;
    }
    .mp-kv-val {
        font-weight: 700;
        color: var(--text-primary);
        text-align: right;
        font-variant-numeric: tabular-nums;
    }

    /* 4 KPI Status Strip */
    .mp-kpi-strip {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.75rem;
        margin-bottom: 1.75rem;
    }
    .mp-kpi-tile {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding: 0.75rem 0.95rem;
        border-radius: 12px;
        border: 1px solid var(--border-color, #e2e8f0);
        background: var(--card-bg, #ffffff);
    }
    .mp-kpi-left {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--text-secondary);
        white-space: nowrap;
    }
    .mp-kpi-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        flex-shrink: 0;
    }
    .mp-kpi-num {
        font-size: 1.05rem;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }
    .kpi-pending .mp-kpi-dot { background: #f59e0b; }
    .kpi-pending .mp-kpi-num { color: #b45309; }
    .kpi-approved .mp-kpi-dot { background: #10b981; }
    .kpi-approved .mp-kpi-num { color: #047857; }
    .kpi-rejected .mp-kpi-dot { background: #ef4444; }
    .kpi-rejected .mp-kpi-num { color: #b91c1c; }
    .kpi-deferred .mp-kpi-dot { background: #f97316; }
    .kpi-deferred .mp-kpi-num { color: #c2410c; }

    /* Unit Group Header */
    .mp-unit-group {
        margin-bottom: 1.75rem;
    }
    .mp-unit-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.5rem;
        padding: 0.75rem 1rem;
        border-radius: 12px;
        background: rgba(37, 99, 235, 0.05);
        border: 1px solid rgba(37, 99, 235, 0.16);
        margin-bottom: 0.85rem;
    }
    .mp-unit-bar.is-service {
        background: rgba(124, 58, 237, 0.06);
        border-color: rgba(124, 58, 237, 0.2);
    }
    .mp-unit-title {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.45rem;
        margin: 0;
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--text-primary);
    }

    /* ==================== KARTU ITEM AJUAN MODERN ==================== */
    .mp-items-list {
        display: flex;
        flex-direction: column;
        gap: 0.9rem;
    }
    .ajuan-item-card {
        position: relative;
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 14px;
        padding: 1.15rem 1.25rem;
        display: grid;
        grid-template-columns: minmax(0, 1fr) 168px;
        gap: 1rem 1.25rem;
        align-items: center;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        overflow: hidden;
    }
    .ajuan-item-card:hover {
        border-color: rgba(37, 99, 235, 0.35);
        box-shadow: 0 8px 20px -6px rgba(15, 23, 42, 0.08);
    }

    /* Status Visual States */
    .ajuan-item-card.state-approved {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.07) 0%, var(--card-bg, #ffffff) 60%);
        border-color: rgba(16, 185, 129, 0.45);
        box-shadow: inset 4px 0 0 #10b981;
    }
    .ajuan-item-card.state-deferred {
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.09) 0%, var(--card-bg, #ffffff) 60%);
        border-color: rgba(245, 158, 11, 0.45);
        box-shadow: inset 4px 0 0 #f59e0b;
    }
    .ajuan-item-card.state-rejected {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.06) 0%, var(--card-bg, #ffffff) 60%);
        border-color: rgba(239, 68, 68, 0.4);
        box-shadow: inset 4px 0 0 #ef4444;
        opacity: 0.85;
    }
    .ajuan-item-card.state-rejected .ajuan-item-title {
        text-decoration: line-through;
        text-decoration-color: #ef4444;
        text-decoration-thickness: 2.5px;
        color: var(--text-secondary);
    }

    /* Efek Coret Merah & Kertas Diremas ke Kanan */
    .strike-slash-line {
        position: absolute;
        top: 50%;
        left: 2%;
        width: 0%;
        height: 3px;
        border-radius: 999px;
        background: linear-gradient(90deg, #dc2626, #ef4444);
        box-shadow: 0 0 10px rgba(239, 68, 68, 0.55);
        transform: rotate(-1.2deg);
        z-index: 5;
        pointer-events: none;
        transition: width 0.26s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .ajuan-item-card.is-striking .strike-slash-line {
        width: 96%;
    }
    @keyframes crumpleTossRight {
        0% {
            transform: scale(1) rotate(0deg) translateX(0);
            border-radius: 14px;
            opacity: 1;
        }
        35% {
            transform: scale(0.85, 0.76) rotate(3.5deg) translateX(16px);
            border-radius: 36% 64% 40% 60% / 55% 35% 65% 45%;
            box-shadow: inset 0 0 26px rgba(15, 23, 42, 0.2), 0 12px 24px rgba(15, 23, 42, 0.14);
        }
        68% {
            transform: scale(0.55, 0.5) rotate(13deg) translateX(120px);
            border-radius: 58% 42% 65% 35% / 40% 60% 40% 60%;
            opacity: 0.82;
        }
        100% {
            transform: scale(0.28, 0.26) rotate(26deg) translateX(360px);
            border-radius: 50%;
            opacity: 0.1;
        }
    }
    .ajuan-item-card.is-crumpling-right {
        animation: crumpleTossRight 0.56s cubic-bezier(0.32, 0, 0.67, 0) forwards;
        pointer-events: none;
    }
    @media (prefers-reduced-motion: reduce) {
        .ajuan-item-card.is-crumpling-right {
            animation: none !important;
            opacity: 0.5;
        }
        .strike-slash-line {
            transition: none !important;
        }
    }

    /* Stempel Keputusan Modern */
    .decision-stamp {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.28rem 0.65rem;
        border-radius: 7px;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        border: 1.5px solid currentColor;
    }
    .stamp-approved { color: #047857; background: #d1fae5; transform: rotate(-1deg); }
    .stamp-deferred { color: #b45309; background: #fef3c7; }
    .stamp-rejected { color: #b91c1c; background: #fee2e2; transform: rotate(-1deg); }

    .ajuan-item-main {
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
    }
    .ajuan-item-top {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.45rem;
    }
    .ajuan-item-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        border-radius: 7px;
        background: rgba(37, 99, 235, 0.1);
        color: #1d4ed8;
        font-size: 0.78rem;
        font-weight: 800;
        flex-shrink: 0;
    }
    .ajuan-item-title {
        font-size: 1.02rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }
    .ajuan-item-spec {
        font-size: 0.85rem;
        color: var(--text-secondary);
        line-height: 1.45;
    }
    .ajuan-item-reason {
        font-size: 0.82rem;
        color: var(--text-secondary);
        background: var(--light-bg, #f8fafc);
        padding: 0.45rem 0.75rem;
        border-radius: 8px;
        border-left: 3px solid #94a3b8;
        line-height: 1.4;
    }
    .ajuan-item-pricing {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.45rem 1.25rem;
        margin-top: 0.2rem;
        font-size: 0.85rem;
        font-variant-numeric: tabular-nums;
    }
    .ajuan-subtotal-chip {
        font-weight: 800;
        font-size: 0.95rem;
        color: var(--text-primary);
    }
    .ajuan-notes-callout {
        margin-top: 0.25rem;
        padding: 0.45rem 0.75rem;
        border-radius: 8px;
        font-size: 0.82rem;
    }
    .notes-deferred { background: #fef3c7; color: #92400e; border-left: 3px solid #f59e0b; }
    .notes-rejected { background: #fee2e2; color: #991b1b; border-left: 3px solid #ef4444; }

    /* Kolom Tombol Keputusan */
    .ajuan-item-actions {
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
        width: 100%;
    }
    .ajuan-item-actions form,
    .ajuan-item-actions .btn {
        width: 100%;
        margin: 0;
    }
    .ajuan-item-actions .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        padding: 0.48rem 0.75rem;
        font-size: 0.82rem;
        font-weight: 600;
        border-radius: 9px;
        min-height: 38px;
        white-space: nowrap;
    }
    .btn-warning { background: #f59e0b; color: #ffffff; }
    .btn-warning:hover { background: #d97706; }

    /* Footer Ringkasan Anggaran */
    .mp-footer-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem 2rem;
        margin-top: 1.5rem;
        padding: 1.15rem 1.35rem;
        background: var(--light-bg, #f8fafc);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 14px;
    }
    .mp-totals-pair {
        display: flex;
        flex-wrap: wrap;
        gap: 1.5rem 2.25rem;
        margin-left: auto;
    }
    .mp-total-block {
        text-align: right;
        font-variant-numeric: tabular-nums;
    }
    .mp-total-label {
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--text-secondary);
    }
    .mp-total-amount {
        font-size: 1.25rem;
        font-weight: 800;
        margin-top: 0.15rem;
    }

    /* Modal Alasan */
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
        border-radius: 16px;
        width: 100%;
        max-width: 460px;
        box-shadow: 0 24px 48px -12px rgba(15, 23, 42, 0.25);
        overflow: hidden;
    }
    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid var(--border-color);
    }
    .modal-body { padding: 1.25rem; }
    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 0.55rem;
        padding: 0.9rem 1.25rem;
        border-top: 1px solid var(--border-color);
    }
    .close-modal {
        background: none;
        border: none;
        font-size: 1.45rem;
        cursor: pointer;
        color: var(--text-secondary);
        line-height: 1;
    }

    /* Dark Mode */
    body.dark-mode .modern-paper,
    body.dark-mode .mp-kpi-tile,
    body.dark-mode .ajuan-item-card,
    body.dark-mode .modal-content {
        background: #1e293b;
        border-color: #334155;
    }
    body.dark-mode .mp-bento-card,
    body.dark-mode .ajuan-item-reason,
    body.dark-mode .mp-footer-summary {
        background: #0f172a;
        border-color: #334155;
    }

    /* ==================== RESPONSIF MOBILE (<= 768px) ==================== */
    @media (max-width: 768px) {
        .mp-header { padding: 1rem 1.1rem; }
        .mp-doc-title { font-size: 1.25rem; }
        .mp-header-right { width: 100%; justify-content: space-between; }
        .mp-body { padding: 1rem 1.1rem; }
        .mp-bento-grid { grid-template-columns: 1fr; gap: 0.7rem; }
        .mp-kpi-strip { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.55rem; }
        .mp-kpi-tile { padding: 0.65rem 0.75rem; }
        .ajuan-item-card { grid-template-columns: 1fr; padding: 1rem; gap: 0.85rem; }
        .ajuan-item-actions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.5rem;
            padding-top: 0.75rem;
            border-top: 1px dashed var(--border-color, #cbd5e1);
        }
        .ajuan-item-actions > form { grid-column: 1 / -1; }
        .ajuan-item-actions .btn { min-height: 42px; font-size: 0.84rem; }
        .mp-footer-summary { flex-direction: column-reverse; align-items: stretch; }
        .mp-totals-pair { margin-left: 0; justify-content: space-between; width: 100%; }
        .mp-total-block { text-align: left; }
        .mp-footer-summary > a.btn { width: 100%; justify-content: center; min-height: 42px; }
    }
</style>
@endpush

@section('content')
<div class="modern-sheet-stage">
    <div class="modern-paper">
        <div class="modern-paper-accent"></div>

        {{-- Kop Lembar Ajuan --}}
        <div class="mp-header">
            <div>
                <div class="mp-doc-eyebrow">Lembar Tinjauan & Persetujuan Pengajuan</div>
                <h3 class="mp-doc-title">{{ $assetRequest->request_id }}</h3>
            </div>
            <div class="mp-header-right">
                <span class="mp-pill-counter">{{ $assetRequest->approval_summary['pending'] }} item menunggu</span>
                <a href="{{ route('requests.show', $assetRequest) }}" class="btn btn-secondary">← Kembali</a>
            </div>
        </div>

        <div class="mp-body">
            {{-- Bento Identitas & Ringkasan Dana --}}
            <div class="mp-bento-grid">
                <div class="mp-bento-card">
                    <div class="mp-kv-row">
                        <span class="mp-kv-label">Pengaju</span>
                        <span class="mp-kv-val">{{ $assetRequest->requester->name }}</span>
                    </div>
                    <div class="mp-kv-row">
                        <span class="mp-kv-label">Unit Pengusul</span>
                        <span class="mp-kv-val">{{ $assetRequest->unit->name ?? '-' }}</span>
                    </div>
                    <div class="mp-kv-row">
                        <span class="mp-kv-label">Periode Ajuan</span>
                        <span class="mp-kv-val">{{ $assetRequest->period_month ?? now()->month }}/{{ $assetRequest->period_year ?? now()->year }}</span>
                    </div>
                </div>
                <div class="mp-bento-card">
                    <div class="mp-kv-row">
                        <span class="mp-kv-label">Total Estimasi Ajuan</span>
                        <span class="mp-kv-val">Rp {{ number_format($assetRequest->total_estimated_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="mp-kv-row">
                        <span class="mp-kv-label">Total Dana Disetujui</span>
                        <span class="mp-kv-val" style="color: #059669;">Rp {{ number_format($assetRequest->approved_total, 0, ',', '.') }}</span>
                    </div>
                    <div class="mp-kv-row">
                        <span class="mp-kv-label">Status Dokumen</span>
                        <span class="mp-kv-val">{{ $assetRequest->status }}</span>
                    </div>
                </div>
            </div>

            {{-- Strip 4 KPI Keputusan --}}
            @php $summary = $assetRequest->approval_summary; @endphp
            <div class="mp-kpi-strip">
                <div class="mp-kpi-tile kpi-pending">
                    <div class="mp-kpi-left"><span class="mp-kpi-dot"></span>Menunggu</div>
                    <div class="mp-kpi-num">{{ $summary['pending'] }}</div>
                </div>
                <div class="mp-kpi-tile kpi-approved">
                    <div class="mp-kpi-left"><span class="mp-kpi-dot"></span>Disetujui</div>
                    <div class="mp-kpi-num">{{ $summary['approved'] }}</div>
                </div>
                <div class="mp-kpi-tile kpi-rejected">
                    <div class="mp-kpi-left"><span class="mp-kpi-dot"></span>Ditolak</div>
                    <div class="mp-kpi-num">{{ $summary['rejected'] }}</div>
                </div>
                <div class="mp-kpi-tile kpi-deferred">
                    <div class="mp-kpi-left"><span class="mp-kpi-dot"></span>Ditangguhkan</div>
                    <div class="mp-kpi-num">{{ $summary['deferred'] }}</div>
                </div>
            </div>

            {{-- ===== Daftar Item Ajuan per Unit ===== --}}
            @php
                $itemsByUnit = $assetRequest->items
                    ->groupBy(function ($item) use ($assetRequest) {
                        return $item->unit_id ?? ($assetRequest->unit_id ?? 0);
                    })
                    ->sortKeys();
            @endphp

            @forelse ($itemsByUnit as $unitId => $items)
                @php
                    $unitName = $units[$unitId] ?? ($assetRequest->unit->name ?? 'Unit Tidak Diketahui');
                    $unitTotal = $items->sum(fn($i) => $i->subtotal);
                    $unitApproved = $items->where('approval_status', 'approved')->sum(fn($i) => $i->subtotal);
                @endphp

                <section class="mp-unit-group">
                    <div class="mp-unit-bar">
                        <h4 class="mp-unit-title">
                            <span>{{ $unitName }}</span>
                            <span style="font-weight: 500; color: var(--text-secondary); font-size: 0.84rem;">({{ $items->count() }} item · Est. Rp {{ number_format($unitTotal, 0, ',', '.') }})</span>
                        </h4>
                        @if ($unitApproved > 0)
                            <span class="status-badge available">Disetujui: Rp {{ number_format($unitApproved, 0, ',', '.') }}</span>
                        @endif
                    </div>

                    <div class="mp-items-list">
                        @foreach ($items as $item)
                            @php
                                $stateClass = match ($item->approval_status) {
                                    'approved' => 'state-approved',
                                    'rejected' => 'state-rejected',
                                    'deferred' => 'state-deferred',
                                    default => 'state-pending',
                                };
                                $prioClass = match ($item->priority ?? 'Normal') {
                                    'Sangat Mendesak' => 'maintenance',
                                    'Mendesak' => 'borrowed',
                                    default => 'available',
                                };
                            @endphp
                            <article class="ajuan-item-card {{ $stateClass }}" id="ajuan-card-asset-{{ $item->id }}">
                                <div class="strike-slash-line" aria-hidden="true"></div>

                                <div class="ajuan-item-main">
                                    <div class="ajuan-item-top">
                                        <span class="ajuan-item-num">{{ $loop->iteration }}</span>
                                        <h4 class="ajuan-item-title">{{ $item->item_name }}</h4>
                                        <span class="status-badge {{ $prioClass }}">{{ $item->priority ?? 'Normal' }}</span>
                                        <span class="status-badge borrowed">{{ $item->item_type }}</span>
                                        @if ($item->approval_status === 'approved')
                                            <span class="decision-stamp stamp-approved">✓ Disetujui</span>
                                        @elseif ($item->approval_status === 'deferred')
                                            <span class="decision-stamp stamp-deferred">⏸ Ditangguhkan</span>
                                        @elseif ($item->approval_status === 'rejected')
                                            <span class="decision-stamp stamp-rejected">✗ Ditolak</span>
                                        @endif
                                    </div>

                                    @if ($item->specification)
                                        <div class="ajuan-item-spec">{{ $item->specification }}</div>
                                    @endif

                                    @if ($item->reason)
                                        <div class="ajuan-item-reason">Alasan: {{ $item->reason }}</div>
                                    @endif

                                    @if ($item->rolled_from_item_id)
                                        <div style="font-size: 0.8rem; color: var(--text-secondary);">
                                            Rollover dari periode sebelumnya
                                            @if ($item->rolledFrom && $item->rolledFrom->approval_notes)
                                                — Catatan: {{ $item->rolledFrom->approval_notes }}
                                            @endif
                                        </div>
                                    @endif

                                    <div class="ajuan-item-pricing">
                                        <span>Jumlah: <strong>{{ $item->quantity }} {{ $item->unit }}</strong></span>
                                        <span>Harga Satuan: <strong>Rp {{ number_format($item->estimated_price_per_unit ?? 0, 0, ',', '.') }}</strong></span>
                                        <span class="ajuan-subtotal-chip">Subtotal: Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                    </div>

                                    @if ($item->approval_notes)
                                        <div class="ajuan-notes-callout {{ $item->approval_status === 'rejected' ? 'notes-rejected' : 'notes-deferred' }}">
                                            Catatan Pimpinan: {{ $item->approval_notes }}
                                        </div>
                                    @endif
                                </div>

                                <div class="ajuan-item-actions">
                                    @can('approveItem', [$assetRequest, $item])
                                        @if ($item->approval_status === 'pending')
                                            <form method="POST" action="{{ route('requests.items.approve', [$assetRequest, $item]) }}">
                                                @csrf
                                                <input type="hidden" name="action" value="approved">
                                                <button type="submit" class="btn btn-success">✓ Setujui</button>
                                            </form>
                                            <button type="button" class="btn btn-danger" onclick="triggerCrumpleReject({{ $item->id }}, 'asset')">✗ Tolak</button>
                                            <button type="button" class="btn btn-warning" onclick="showActionModal({{ $item->id }}, 'deferred', 'asset')">⏸ Tangguhkan</button>
                                        @else
                                            <div style="text-align: center; font-size: 0.8rem; font-weight: 600; color: var(--text-secondary);">Keputusan Tercatat</div>
                                        @endif
                                    @endcan
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @empty
                <div class="mp-bento-card" style="text-align: center; color: var(--text-secondary);">
                    Tidak ada item barang pada pengajuan ini.
                </div>
            @endforelse

            {{-- ===== Daftar Item Jasa (Jika Ada) ===== --}}
            @if ($assetRequest->serviceItems->isNotEmpty())
                <h4 style="margin: 1.5rem 0 0.85rem;">Usulan Jasa & Layanan</h4>
                @php
                    $serviceItemsByUnit = $assetRequest->serviceItems
                        ->groupBy(function ($item) use ($assetRequest) {
                            return $item->unit_id ?? ($assetRequest->unit_id ?? 0);
                        })
                        ->sortKeys();
                @endphp
                @foreach ($serviceItemsByUnit as $unitId => $items)
                    @php
                        $unitName = $units[$unitId] ?? ($assetRequest->unit->name ?? 'Unit Tidak Diketahui');
                        $unitTotal = $items->sum(fn($i) => $i->subtotal);
                    @endphp
                    <section class="mp-unit-group">
                        <div class="mp-unit-bar is-service">
                            <h5 class="mp-unit-title">
                                <span>{{ $unitName }}</span>
                                <span style="font-weight: 500; color: var(--text-secondary); font-size: 0.84rem;">({{ $items->count() }} jasa · Est. Rp {{ number_format($unitTotal, 0, ',', '.') }})</span>
                            </h5>
                        </div>

                        <div class="mp-items-list">
                            @foreach ($items as $item)
                                @php
                                    $stateClass = match ($item->approval_status) {
                                        'approved' => 'state-approved',
                                        'rejected' => 'state-rejected',
                                        'deferred' => 'state-deferred',
                                        default => 'state-pending',
                                    };
                                @endphp
                                <article class="ajuan-item-card {{ $stateClass }}" id="ajuan-card-service-{{ $item->id }}">
                                    <div class="strike-slash-line" aria-hidden="true"></div>

                                    <div class="ajuan-item-main">
                                        <div class="ajuan-item-top">
                                            <span class="ajuan-item-num">{{ $loop->iteration }}</span>
                                            <h4 class="ajuan-item-title">{{ $item->item_name }}</h4>
                                            <span class="status-badge borrowed">{{ \App\Models\ServiceRequestItem::CATEGORIES[$item->service_category] ?? $item->service_category }}</span>
                                            @if ($item->approval_status === 'approved')
                                                <span class="decision-stamp stamp-approved">✓ Disetujui</span>
                                            @elseif ($item->approval_status === 'deferred')
                                                <span class="decision-stamp stamp-deferred">⏸ Ditangguhkan</span>
                                            @elseif ($item->approval_status === 'rejected')
                                                <span class="decision-stamp stamp-rejected">✗ Ditolak</span>
                                            @endif
                                        </div>

                                        @if ($item->specification)
                                            <div class="ajuan-item-spec">{{ $item->specification }}</div>
                                        @endif

                                        @if ($item->reason)
                                            <div class="ajuan-item-reason">Alasan: {{ $item->reason }}</div>
                                        @endif

                                        <div class="ajuan-item-pricing">
                                            <span>Jumlah: <strong>{{ $item->quantity }} {{ $item->unit }}</strong></span>
                                            <span class="ajuan-subtotal-chip">Subtotal: Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                        </div>

                                        @if ($item->approval_notes)
                                            <div class="ajuan-notes-callout {{ $item->approval_status === 'rejected' ? 'notes-rejected' : 'notes-deferred' }}">
                                                Catatan Pimpinan: {{ $item->approval_notes }}
                                            </div>
                                        @endif
                                    </div>

                                    <div class="ajuan-item-actions">
                                        @can('approveServiceItem', [$assetRequest, $item])
                                            @if ($item->approval_status === 'pending')
                                                <form method="POST" action="{{ route('requests.service-items.approve', [$assetRequest, $item]) }}">
                                                    @csrf
                                                    <input type="hidden" name="action" value="approved">
                                                    <button type="submit" class="btn btn-success">✓ Setujui</button>
                                                </form>
                                                <button type="button" class="btn btn-danger" onclick="triggerCrumpleReject({{ $item->id }}, 'service')">✗ Tolak</button>
                                                <button type="button" class="btn btn-warning" onclick="showActionModal({{ $item->id }}, 'deferred', 'service')">⏸ Tangguhkan</button>
                                            @else
                                                <div style="text-align: center; font-size: 0.8rem; font-weight: 600; color: var(--text-secondary);">Keputusan Tercatat</div>
                                            @endif
                                        @endcan
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            @endif

            {{-- Footer Total & Navigasi Kembali --}}
            <div class="mp-footer-summary">
                <a href="{{ route('requests.show', $assetRequest) }}" class="btn btn-secondary">← Kembali ke Detail Pengajuan</a>
                <div class="mp-totals-pair">
                    <div class="mp-total-block">
                        <div class="mp-total-label">Total Estimasi Keseluruhan</div>
                        <div class="mp-total-amount">Rp {{ number_format($assetRequest->total_estimated_price, 0, ',', '.') }}</div>
                    </div>
                    <div class="mp-total-block">
                        <div class="mp-total-label">Total Dana Disetujui</div>
                        <div class="mp-total-amount" style="color: #059669;">Rp {{ number_format($assetRequest->approved_total, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Alasan Penolakan / Penangguhan --}}
<div id="actionModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="actionModalTitle" style="margin: 0; font-size: 1rem;">Konfirmasi Tindakan</h3>
            <button type="button" class="close-modal" onclick="closeActionModal()">&times;</button>
        </div>
        <form id="actionForm" method="POST">
            @csrf
            <input type="hidden" id="actionType" name="action" value="rejected">
            <div class="modal-body">
                <div class="form-group" style="margin: 0;">
                    <label class="form-label">Alasan penolakan / penangguhan *</label>
                    <textarea id="approval_notes_modal" name="notes" class="form-control" rows="3" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeActionModal()">Batal</button>
                <button id="actionSubmitBtn" type="submit" class="btn btn-danger">Konfirmasi</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
let activeCardEl = null;

function triggerCrumpleReject(itemId, itemType = 'asset') {
    const card = document.getElementById(`ajuan-card-${itemType}-${itemId}`);
    if (!card) {
        showActionModal(itemId, 'rejected', itemType);
        return;
    }
    activeCardEl = card;
    card.classList.add('is-striking');
    setTimeout(() => {
        card.classList.add('is-crumpling-right');
    }, 220);
    setTimeout(() => {
        showActionModal(itemId, 'rejected', itemType);
    }, 620);
}

function showActionModal(itemId, action, itemType = 'asset') {
    const modal = document.getElementById('actionModal');
    const title = document.getElementById('actionModalTitle');
    const submitBtn = document.getElementById('actionSubmitBtn');
    const form = document.getElementById('actionForm');
    const actionInput = document.getElementById('actionType');

    const labels = {
        rejected: {
            title: itemType === 'service' ? 'Coret & Tolak Item Jasa' : 'Coret & Tolak Item Ajuan',
            btn: '✗ Konfirmasi Tolak',
            color: 'btn-danger'
        },
        deferred: {
            title: itemType === 'service' ? 'Tangguhkan Item Jasa' : 'Tangguhkan Item Ajuan',
            btn: '⏸ Simpan Penangguhan',
            color: 'btn-warning'
        }
    };

    const label = labels[action] || labels.rejected;
    title.textContent = label.title;
    submitBtn.textContent = label.btn;
    submitBtn.className = 'btn ' + label.color;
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
    if (activeCardEl) {
        activeCardEl.classList.remove('is-crumpling-right', 'is-striking');
        activeCardEl = null;
    }
}
</script>
@endpush
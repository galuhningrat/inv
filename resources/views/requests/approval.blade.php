@extends('layouts.app')

@section('title', 'Approval Pengajuan')
@section('page-title', 'Approval Pengajuan')

@push('styles')
<style>
    .editorial-stage {
        max-width: 1020px;
        margin: 0 auto;
        padding: 0.25rem 0 2rem;
    }
    .paper-stack-outer {
        position: relative;
        z-index: 1;
    }
    .paper-stack-outer::after {
        content: "";
        position: absolute;
        inset: 8px -6px -7px 6px;
        background: var(--card-bg, #ffffff);
        border: 1px solid rgba(148, 163, 184, 0.35);
        border-radius: 18px;
        z-index: -1;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
    }
    .paper-document {
        background: var(--card-bg, #ffffff);
        border: 1px solid rgba(148, 163, 184, 0.38);
        border-radius: 18px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 16px 36px -12px rgba(15, 23, 42, 0.1);
        overflow: hidden;
    }
    .paper-top-rule {
        height: 5px;
        background: linear-gradient(90deg, #1e40af 0%, #2563eb 55%, #0284c7 100%);
    }

    /* Kop Dokumen */
    .doc-masthead {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        padding: 1.5rem 1.85rem 1.3rem;
        border-bottom: 1px dashed rgba(148, 163, 184, 0.45);
    }
    .doc-kicker {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #2563eb;
        margin-bottom: 0.25rem;
    }
    .doc-heading {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 800;
        letter-spacing: -0.025em;
        color: var(--text-primary);
        line-height: 1.15;
    }
    .doc-toolbar {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        flex-wrap: wrap;
    }
    .doc-pending-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.42rem 0.9rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
        background: rgba(245, 158, 11, 0.12);
        color: #b45309;
        border: 1px solid rgba(245, 158, 11, 0.3);
    }
    .doc-pending-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #f59e0b;
    }

    .doc-sheet-body {
        padding: 1.5rem 1.85rem 1.75rem;
    }

    /* Bento Ringkasan Pengaju & Anggaran */
    .bento-overview {
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 1rem;
        margin-bottom: 1.25rem;
    }
    .bento-panel {
        background: var(--light-bg, #f8fafc);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 14px;
        padding: 1rem 1.25rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 0.55rem;
    }
    .bento-line {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 1rem;
        font-size: 0.88rem;
    }
    .bento-key {
        color: var(--text-secondary, #64748b);
        font-weight: 500;
    }
    .bento-val {
        font-weight: 700;
        color: var(--text-primary);
        text-align: right;
        font-variant-numeric: tabular-nums;
    }

    /* 4 Indikator Status Item */
    .kpi-ribbon {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.75rem;
        margin-bottom: 1.75rem;
    }
    .kpi-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding: 0.75rem 1rem;
        border-radius: 12px;
        border: 1px solid var(--border-color, #e2e8f0);
        background: var(--card-bg, #ffffff);
    }
    .kpi-label {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--text-secondary);
        white-space: nowrap;
    }
    .kpi-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        flex-shrink: 0;
    }
    .kpi-count {
        font-size: 1.08rem;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }
    .kpi-wait .kpi-dot { background: #f59e0b; }
    .kpi-wait .kpi-count { color: #b45309; }
    .kpi-ok .kpi-dot { background: #10b981; }
    .kpi-ok .kpi-count { color: #047857; }
    .kpi-no .kpi-dot { background: #ef4444; }
    .kpi-no .kpi-count { color: #b91c1c; }
    .kpi-hold .kpi-dot { background: #f97316; }
    .kpi-hold .kpi-count { color: #c2410c; }

    /* Header Kelompok Unit */
    .unit-block {
        margin-bottom: 1.75rem;
    }
    .unit-ribbon {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.5rem;
        padding: 0.75rem 1.05rem;
        border-radius: 12px;
        background: rgba(37, 99, 235, 0.05);
        border: 1px solid rgba(37, 99, 235, 0.16);
        margin-bottom: 0.9rem;
    }
    .unit-ribbon.is-service {
        background: rgba(124, 58, 237, 0.06);
        border-color: rgba(124, 58, 237, 0.2);
    }
    .unit-ribbon-title {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.45rem;
        margin: 0;
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--text-primary);
    }

    /* ==================== KARTU ITEM AJUAN ==================== */
    .ajuan-list {
        display: flex;
        flex-direction: column;
        gap: 0.9rem;
    }
    .ajuan-card {
        position: relative;
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 14px;
        padding: 1.15rem 1.3rem;
        display: grid;
        grid-template-columns: minmax(0, 1fr) 172px;
        gap: 1rem 1.35rem;
        align-items: center;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        transition: transform 0.24s ease, box-shadow 0.24s ease, border-color 0.24s ease;
        overflow: hidden;
    }
    .ajuan-card:hover {
        border-color: rgba(37, 99, 235, 0.36);
        box-shadow: 0 10px 24px -8px rgba(15, 23, 42, 0.09);
    }

    /* Representasi 3 Status */
    .ajuan-card.is-approved {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.08) 0%, var(--card-bg, #ffffff) 62%);
        border-color: rgba(16, 185, 129, 0.45);
        box-shadow: inset 4px 0 0 #10b981;
    }
    .ajuan-card.is-deferred {
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.1) 0%, var(--card-bg, #ffffff) 62%);
        border-color: rgba(245, 158, 11, 0.48);
        box-shadow: inset 4px 0 0 #f59e0b;
    }
    .ajuan-card.is-rejected {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.07) 0%, var(--card-bg, #ffffff) 62%);
        border-color: rgba(239, 68, 68, 0.42);
        box-shadow: inset 4px 0 0 #ef4444;
        opacity: 0.86;
    }
    .ajuan-card.is-rejected .ajuan-name {
        text-decoration: line-through;
        text-decoration-color: #ef4444;
        text-decoration-thickness: 2.5px;
        color: var(--text-secondary);
    }

    /* Garis Coret Merah & Animasi Remas Kertas ke Kanan */
    .ink-strike {
        position: absolute;
        top: 48%;
        left: 2%;
        width: 0%;
        height: 3.5px;
        border-radius: 999px;
        background: linear-gradient(90deg, #b91c1c, #ef4444);
        box-shadow: 0 0 12px rgba(239, 68, 68, 0.6);
        transform: rotate(-1.3deg);
        z-index: 6;
        pointer-events: none;
        transition: width 0.26s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .ajuan-card.anim-strike .ink-strike {
        width: 96%;
    }
    @keyframes paperCrumpleRight {
        0% {
            transform: scale(1) rotate(0deg) translateX(0);
            border-radius: 14px;
            opacity: 1;
        }
        32% {
            transform: scale(0.84, 0.74) rotate(3.5deg) translateX(18px);
            border-radius: 38% 62% 42% 58% / 56% 34% 66% 44%;
            box-shadow: inset 0 0 28px rgba(15, 23, 42, 0.24), 0 14px 26px rgba(15, 23, 42, 0.16);
        }
        68% {
            transform: scale(0.52, 0.48) rotate(14deg) translateX(140px);
            border-radius: 60% 40% 64% 36% / 42% 58% 42% 58%;
            opacity: 0.8;
        }
        100% {
            transform: scale(0.24, 0.22) rotate(28deg) translateX(400px);
            border-radius: 50%;
            opacity: 0.08;
        }
    }
    .ajuan-card.anim-crumple {
        animation: paperCrumpleRight 0.58s cubic-bezier(0.32, 0, 0.67, 0) forwards;
        pointer-events: none;
    }
    @media (prefers-reduced-motion: reduce) {
        .ajuan-card.anim-crumple { animation: none !important; opacity: 0.5; }
        .ink-strike { transition: none !important; }
    }

    /* Stempel Resmi */
    .ink-stamp {
        display: inline-flex;
        align-items: center;
        gap: 0.32rem;
        padding: 0.26rem 0.65rem;
        border-radius: 6px;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        border: 1.5px solid currentColor;
    }
    .stamp-ok { color: #047857; background: #d1fae5; transform: rotate(-1.5deg); }
    .stamp-hold { color: #b45309; background: #fef3c7; }
    .stamp-no { color: #b91c1c; background: #fee2e2; transform: rotate(-1.5deg); }

    .ajuan-info {
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
    }
    .ajuan-title-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.45rem;
    }
    .ajuan-index {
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
    .ajuan-name {
        margin: 0;
        font-size: 1.04rem;
        font-weight: 700;
        color: var(--text-primary);
    }
    .ajuan-spec {
        font-size: 0.85rem;
        color: var(--text-secondary);
        line-height: 1.45;
    }
    .ajuan-reason {
        font-size: 0.82rem;
        color: var(--text-secondary);
        background: var(--light-bg, #f8fafc);
        padding: 0.45rem 0.75rem;
        border-radius: 8px;
        border-left: 3px solid #94a3b8;
        line-height: 1.4;
    }
    .ajuan-math {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.45rem 1.25rem;
        margin-top: 0.2rem;
        font-size: 0.85rem;
        font-variant-numeric: tabular-nums;
    }
    .ajuan-subtotal {
        font-weight: 800;
        font-size: 0.96rem;
        color: var(--text-primary);
    }
    .ajuan-note-box {
        margin-top: 0.25rem;
        padding: 0.45rem 0.75rem;
        border-radius: 8px;
        font-size: 0.82rem;
    }
    .note-hold { background: #fef3c7; color: #92400e; border-left: 3px solid #f59e0b; }
    .note-no { background: #fee2e2; color: #991b1b; border-left: 3px solid #ef4444; }

    /* Kolom Tombol Keputusan */
    .ajuan-controls {
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
        width: 100%;
    }
    .ajuan-controls form,
    .ajuan-controls .btn {
        width: 100%;
        margin: 0;
    }
    .ajuan-controls .btn {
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

    /* Footer Total */
    .doc-footer-bar {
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
    .doc-totals {
        display: flex;
        flex-wrap: wrap;
        gap: 1.5rem 2.25rem;
        margin-left: auto;
    }
    .doc-total-col {
        text-align: right;
        font-variant-numeric: tabular-nums;
    }
    .doc-total-cap {
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--text-secondary);
    }
    .doc-total-val {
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
    body.dark-mode .paper-stack-outer::after,
    body.dark-mode .paper-document,
    body.dark-mode .kpi-card,
    body.dark-mode .ajuan-card,
    body.dark-mode .modal-content {
        background: #1e293b;
        border-color: #334155;
    }
    body.dark-mode .bento-panel,
    body.dark-mode .ajuan-reason,
    body.dark-mode .doc-footer-bar {
        background: #0f172a;
        border-color: #334155;
    }

    /* Mobile <= 768px */
    @media (max-width: 768px) {
        .paper-stack-outer::after { display: none; }
        .doc-masthead { padding: 1rem 1.1rem; }
        .doc-heading { font-size: 1.25rem; }
        .doc-toolbar { width: 100%; justify-content: space-between; }
        .doc-sheet-body { padding: 1rem 1.1rem; }
        .bento-overview { grid-template-columns: 1fr; gap: 0.7rem; }
        .kpi-ribbon { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.55rem; }
        .kpi-card { padding: 0.65rem 0.75rem; }
        .ajuan-card { grid-template-columns: 1fr; padding: 1rem; gap: 0.85rem; }
        .ajuan-controls {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.5rem;
            padding-top: 0.75rem;
            border-top: 1px dashed var(--border-color, #cbd5e1);
        }
        .ajuan-controls > form { grid-column: 1 / -1; }
        .ajuan-controls .btn { min-height: 42px; font-size: 0.84rem; }
        .doc-footer-bar { flex-direction: column-reverse; align-items: stretch; }
        .doc-totals { margin-left: 0; justify-content: space-between; width: 100%; }
        .doc-total-col { text-align: left; }
        .doc-footer-bar > a.btn { width: 100%; justify-content: center; min-height: 42px; }
    }
</style>
@endpush

@section('content')
<div class="editorial-stage">
    <div class="paper-stack-outer">
        <div class="paper-document">
            <div class="paper-top-rule"></div>

            <div class="doc-masthead">
                <div>
                    <div class="doc-kicker">Lembar Tinjauan & Persetujuan Pengajuan</div>
                    <h3 class="doc-heading">{{ $assetRequest->request_id }}</h3>
                </div>
                <div class="doc-toolbar">
                    <span class="doc-pending-chip">
                        <span class="doc-pending-dot"></span>
                        {{ $assetRequest->approval_summary['pending'] }} item menunggu
                    </span>
                    <a href="{{ route('requests.show', $assetRequest) }}" class="btn btn-secondary">&larr; Kembali</a>
                </div>
            </div>

            <div class="doc-sheet-body">
                <div class="bento-overview">
                    <div class="bento-panel">
                        <div class="bento-line">
                            <span class="bento-key">Pengaju</span>
                            <span class="bento-val">{{ $assetRequest->requester->name }}</span>
                        </div>
                        <div class="bento-line">
                            <span class="bento-key">Unit Pengusul</span>
                            <span class="bento-val">{{ $assetRequest->unit->name ?? '-' }}</span>
                        </div>
                        <div class="bento-line">
                            <span class="bento-key">Periode Ajuan</span>
                            <span class="bento-val">{{ $assetRequest->period_month ?? now()->month }}/{{ $assetRequest->period_year ?? now()->year }}</span>
                        </div>
                    </div>
                    <div class="bento-panel">
                        <div class="bento-line">
                            <span class="bento-key">Total Estimasi Ajuan</span>
                            <span class="bento-val">Rp {{ number_format($assetRequest->total_estimated_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="bento-line">
                            <span class="bento-key">Total Dana Disetujui</span>
                            <span class="bento-val" style="color: #059669;">Rp {{ number_format($assetRequest->approved_total, 0, ',', '.') }}</span>
                        </div>
                        <div class="bento-line">
                            <span class="bento-key">Status Dokumen</span>
                            <span class="bento-val">{{ $assetRequest->status }}</span>
                        </div>
                    </div>
                </div>

                @php $summary = $assetRequest->approval_summary; @endphp
                <div class="kpi-ribbon">
                    <div class="kpi-card kpi-wait">
                        <div class="kpi-label"><span class="kpi-dot"></span>Menunggu</div>
                        <div class="kpi-count">{{ $summary['pending'] }}</div>
                    </div>
                    <div class="kpi-card kpi-ok">
                        <div class="kpi-label"><span class="kpi-dot"></span>Disetujui</div>
                        <div class="kpi-count">{{ $summary['approved'] }}</div>
                    </div>
                    <div class="kpi-card kpi-no">
                        <div class="kpi-label"><span class="kpi-dot"></span>Ditolak</div>
                        <div class="kpi-count">{{ $summary['rejected'] }}</div>
                    </div>
                    <div class="kpi-card kpi-hold">
                        <div class="kpi-label"><span class="kpi-dot"></span>Ditangguhkan</div>
                        <div class="kpi-count">{{ $summary['deferred'] }}</div>
                    </div>
                </div>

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

                    <section class="unit-block">
                        <div class="unit-ribbon">
                            <h4 class="unit-ribbon-title">
                                <span>{{ $unitName }}</span>
                                <span style="font-weight: 500; color: var(--text-secondary); font-size: 0.84rem;">({{ $items->count() }} item &middot; Est. Rp {{ number_format($unitTotal, 0, ',', '.') }})</span>
                            </h4>
                            @if ($unitApproved > 0)
                                <span class="status-badge available">Disetujui: Rp {{ number_format($unitApproved, 0, ',', '.') }}</span>
                            @endif
                        </div>

                        <div class="ajuan-list">
                            @foreach ($items as $item)
                                @php
                                    $stateClass = match ($item->approval_status) {
                                        'approved' => 'is-approved',
                                        'rejected' => 'is-rejected',
                                        'deferred' => 'is-deferred',
                                        default => 'is-pending',
                                    };
                                    $prioClass = match ($item->priority ?? 'Normal') {
                                        'Sangat Mendesak' => 'maintenance',
                                        'Mendesak' => 'borrowed',
                                        default => 'available',
                                    };
                                @endphp
                                <article class="ajuan-card {{ $stateClass }}" id="ajuan-card-asset-{{ $item->id }}">
                                    <div class="ink-strike" aria-hidden="true"></div>

                                    <div class="ajuan-info">
                                        <div class="ajuan-title-row">
                                            <span class="ajuan-index">{{ $loop->iteration }}</span>
                                            <h4 class="ajuan-name">{{ $item->item_name }}</h4>
                                            <span class="status-badge {{ $prioClass }}">{{ $item->priority ?? 'Normal' }}</span>
                                            <span class="status-badge borrowed">{{ $item->item_type }}</span>
                                            @if ($item->approval_status === 'approved')
                                                <span class="ink-stamp stamp-ok">&#10003; Disetujui</span>
                                            @elseif ($item->approval_status === 'deferred')
                                                <span class="ink-stamp stamp-hold">&#9208; Ditangguhkan</span>
                                            @elseif ($item->approval_status === 'rejected')
                                                <span class="ink-stamp stamp-no">&#10007; Ditolak</span>
                                            @endif
                                        </div>

                                        @if ($item->specification)
                                            <div class="ajuan-spec">{{ $item->specification }}</div>
                                        @endif

                                        @if ($item->reason)
                                            <div class="ajuan-reason">Alasan: {{ $item->reason }}</div>
                                        @endif

                                        @if ($item->rolled_from_item_id)
                                            <div style="font-size: 0.8rem; color: var(--text-secondary);">
                                                Rollover dari periode sebelumnya
                                                @if ($item->rolledFrom && $item->rolledFrom->approval_notes)
                                                    &mdash; Catatan: {{ $item->rolledFrom->approval_notes }}
                                                @endif
                                            </div>
                                        @endif

                                        <div class="ajuan-math">
                                            <span>Jumlah: <strong>{{ $item->quantity }} {{ $item->unit }}</strong></span>
                                            <span>Harga Satuan: <strong>Rp {{ number_format($item->estimated_price_per_unit ?? 0, 0, ',', '.') }}</strong></span>
                                            <span class="ajuan-subtotal">Subtotal: Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                        </div>

                                        @if ($item->approval_notes)
                                            <div class="ajuan-note-box {{ $item->approval_status === 'rejected' ? 'note-no' : 'note-hold' }}">
                                                Catatan Pimpinan: {{ $item->approval_notes }}
                                            </div>
                                        @endif
                                    </div>

                                    <div class="ajuan-controls">
                                        @can('approveItem', [$assetRequest, $item])
                                            @if ($item->approval_status === 'pending')
                                                <form method="POST" action="{{ route('requests.approve-item', [$assetRequest, $item]) }}">
                                                    @csrf
                                                    <input type="hidden" name="action" value="approved">
                                                    <button type="submit" class="btn btn-success">&#10003; Setujui</button>
                                                </form>
                                                <button type="button" class="btn btn-danger" onclick="triggerCrumpleReject({{ $item->id }}, 'asset')">&#10007; Tolak</button>
                                                <button type="button" class="btn btn-warning" onclick="showActionModal({{ $item->id }}, 'deferred', 'asset')">&#9208; Tangguhkan</button>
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
                    <div class="bento-panel" style="text-align: center; color: var(--text-secondary);">
                        Tidak ada item barang pada pengajuan ini.
                    </div>
                @endforelse

                @if ($assetRequest->serviceItems->isNotEmpty())
                    <h4 style="margin: 1.5rem 0 0.85rem;">Usulan Jasa &amp; Layanan</h4>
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
                        <section class="unit-block">
                            <div class="unit-ribbon is-service">
                                <h5 class="unit-ribbon-title">
                                    <span>{{ $unitName }}</span>
                                    <span style="font-weight: 500; color: var(--text-secondary); font-size: 0.84rem;">({{ $items->count() }} jasa &middot; Est. Rp {{ number_format($unitTotal, 0, ',', '.') }})</span>
                                </h5>
                            </div>

                            <div class="ajuan-list">
                                @foreach ($items as $item)
                                    @php
                                        $stateClass = match ($item->approval_status) {
                                            'approved' => 'is-approved',
                                            'rejected' => 'is-rejected',
                                            'deferred' => 'is-deferred',
                                            default => 'is-pending',
                                        };
                                    @endphp
                                    <article class="ajuan-card {{ $stateClass }}" id="ajuan-card-service-{{ $item->id }}">
                                        <div class="ink-strike" aria-hidden="true"></div>

                                        <div class="ajuan-info">
                                            <div class="ajuan-title-row">
                                                <span class="ajuan-index">{{ $loop->iteration }}</span>
                                                <h4 class="ajuan-name">{{ $item->item_name }}</h4>
                                                <span class="status-badge borrowed">{{ \App\Models\ServiceRequestItem::CATEGORIES[$item->service_category] ?? $item->service_category }}</span>
                                                @if ($item->approval_status === 'approved')
                                                    <span class="ink-stamp stamp-ok">&#10003; Disetujui</span>
                                                @elseif ($item->approval_status === 'deferred')
                                                    <span class="ink-stamp stamp-hold">&#9208; Ditangguhkan</span>
                                                @elseif ($item->approval_status === 'rejected')
                                                    <span class="ink-stamp stamp-no">&#10007; Ditolak</span>
                                                @endif
                                            </div>

                                            @if ($item->specification)
                                                <div class="ajuan-spec">{{ $item->specification }}</div>
                                            @endif

                                            @if ($item->reason)
                                                <div class="ajuan-reason">Alasan: {{ $item->reason }}</div>
                                            @endif

                                            <div class="ajuan-math">
                                                <span>Jumlah: <strong>{{ $item->quantity }} {{ $item->unit }}</strong></span>
                                                <span class="ajuan-subtotal">Subtotal: Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                            </div>

                                            @if ($item->approval_notes)
                                                <div class="ajuan-note-box {{ $item->approval_status === 'rejected' ? 'note-no' : 'note-hold' }}">
                                                    Catatan Pimpinan: {{ $item->approval_notes }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="ajuan-controls">
                                            @can('approveServiceItem', [$assetRequest, $item])
                                                @if ($item->approval_status === 'pending')
                                                    <form method="POST" action="{{ route('requests.approve-service-item', [$assetRequest, $item]) }}">
                                                        @csrf
                                                        <input type="hidden" name="action" value="approved">
                                                        <button type="submit" class="btn btn-success">&#10003; Setujui</button>
                                                    </form>
                                                    <button type="button" class="btn btn-danger" onclick="triggerCrumpleReject({{ $item->id }}, 'service')">&#10007; Tolak</button>
                                                    <button type="button" class="btn btn-warning" onclick="showActionModal({{ $item->id }}, 'deferred', 'service')">&#9208; Tangguhkan</button>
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

                <div class="doc-footer-bar">
                    <a href="{{ route('requests.show', $assetRequest) }}" class="btn btn-secondary">&larr; Kembali ke Detail Pengajuan</a>
                    <div class="doc-totals">
                        <div class="doc-total-col">
                            <div class="doc-total-cap">Total Estimasi Keseluruhan</div>
                            <div class="doc-total-val">Rp {{ number_format($assetRequest->total_estimated_price, 0, ',', '.') }}</div>
                        </div>
                        <div class="doc-total-col">
                            <div class="doc-total-cap">Total Dana Disetujui</div>
                            <div class="doc-total-val" style="color: #059669;">Rp {{ number_format($assetRequest->approved_total, 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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
    card.classList.add('anim-strike');
    setTimeout(() => card.classList.add('anim-crumple'), 220);
    setTimeout(() => showActionModal(itemId, 'rejected', itemType), 600);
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
            btn: 'Konfirmasi Tolak',
            color: 'btn-danger'
        },
        deferred: {
            title: itemType === 'service' ? 'Tangguhkan Item Jasa' : 'Tangguhkan Item Ajuan',
            btn: 'Simpan Penangguhan',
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
        activeCardEl.classList.remove('anim-crumple', 'anim-strike');
        activeCardEl = null;
    }
}
</script>
@endpush
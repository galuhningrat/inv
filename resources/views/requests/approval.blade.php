@extends('layouts.app')

@section('title', 'Approval Pengajuan')
@section('page-title', 'Approval Pengajuan')

@push('styles')
<style>
    /* ==================== KANVAS LEMBAR KERTAS AJUAN ==================== */
    .paper-sheet-wrap {
        max-width: 1060px;
        margin: 0 auto;
        position: relative;
    }
    .paper-sheet {
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #cbd5e1);
        border-radius: 14px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.07), 0 1px 3px rgba(15, 23, 42, 0.05);
        overflow: hidden;
        position: relative;
    }
    .paper-sheet::before {
        content: "";
        display: block;
        height: 6px;
        background: linear-gradient(90deg, #1d4ed8 0%, #2563eb 55%, #0ea5e9 100%);
    }
    .paper-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem 1rem;
        padding: 1.25rem 1.75rem;
        border-bottom: 1px dashed var(--border-color, #cbd5e1);
        background: var(--card-bg, #ffffff);
    }
    .paper-head-title {
        display: flex;
        flex-direction: column;
        gap: 0.2rem;
    }
    .paper-doc-tag {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #2563eb;
    }
    .paper-head-title h3 {
        margin: 0;
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .paper-head-actions {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        flex-wrap: wrap;
    }
    .paper-body {
        padding: 1.5rem 1.75rem;
    }

    /* Blok Identitas & Ringkasan Anggaran Lembar Ajuan */
    .paper-meta-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
        margin-bottom: 1.25rem;
    }
    .paper-meta-box {
        background: var(--light-bg, #f8fafc);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 10px;
        padding: 0.95rem 1.15rem;
        display: grid;
        gap: 0.4rem;
        font-size: 0.9rem;
    }
    .paper-meta-row {
        display: flex;
        justify-content: space-between;
        gap: 0.75rem;
    }
    .paper-meta-label {
        color: var(--text-secondary, #64748b);
        font-weight: 500;
    }
    .paper-meta-value {
        font-weight: 700;
        color: var(--text-primary);
        text-align: right;
    }

    /* Ringkasan 4 Status Keputusan */
    .paper-status-strip {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.65rem;
        margin-bottom: 1.5rem;
    }
    .paper-stat-pill {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        padding: 0.55rem 0.75rem;
        border-radius: 9px;
        font-size: 0.82rem;
        font-weight: 700;
        border: 1px solid transparent;
    }
    .pill-pending { background: #fef3c7; color: #92400e; border-color: #fde68a; }
    .pill-approved { background: #dcfce7; color: #166534; border-color: #bbf7d0; }
    .pill-rejected { background: #fee2e2; color: #991b1b; border-color: #fecaca; }
    .pill-deferred { background: #ffedd5; color: #9a3412; border-color: #fed7aa; }

    /* Seksi Unit Pengaju */
    .unit-sheet-section {
        margin-bottom: 1.75rem;
    }
    .unit-sheet-banner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.5rem;
        padding: 0.7rem 1rem;
        background: var(--light-bg, #f1f5f9);
        border: 1px solid var(--border-color, #cbd5e1);
        border-left: 4px solid #2563eb;
        border-radius: 9px;
        margin-bottom: 0.85rem;
    }
    .unit-sheet-banner.is-service {
        border-left-color: #7c3aed;
        background: rgba(124, 58, 237, 0.06);
    }

    /* ==================== KARTU ITEM AJUAN (BEBAS TERPOTONG DI DESKTOP & MOBILE) ==================== */
    .ajuan-items-stack {
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }
    .ajuan-item-card {
        position: relative;
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #cbd5e1);
        border-left: 4px solid #94a3b8;
        border-radius: 12px;
        padding: 1rem 1.2rem;
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 1rem 1.25rem;
        align-items: center;
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        overflow: hidden;
    }
    .ajuan-item-card:hover {
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06);
    }

    /* Representasi Visual Status: DISETUJUI */
    .ajuan-item-card.state-approved {
        background: linear-gradient(135deg, rgba(22, 163, 74, 0.06) 0%, var(--card-bg, #ffffff) 65%);
        border-color: #86efac;
        border-left: 5px solid #16a34a;
    }
    /* Representasi Visual Status: DITANGGUHKAN */
    .ajuan-item-card.state-deferred {
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.09) 0%, var(--card-bg, #ffffff) 65%);
        border-color: #fcd34d;
        border-left: 5px solid #d97706;
    }
    /* Representasi Visual Status: DITOLAK / DICORET */
    .ajuan-item-card.state-rejected {
        background: linear-gradient(135deg, rgba(220, 38, 38, 0.06) 0%, var(--card-bg, #ffffff) 65%);
        border-color: #fca5a5;
        border-left: 5px solid #dc2626;
        opacity: 0.86;
    }
    .ajuan-item-card.state-rejected .ajuan-item-title {
        text-decoration: line-through;
        text-decoration-color: #dc2626;
        text-decoration-thickness: 2.5px;
        color: var(--text-secondary, #64748b);
    }

    /* Garis Coret Merah Dinamis Saat Diklik Tolak */
    .strike-slash-line {
        position: absolute;
        top: 50%;
        left: 3%;
        width: 0%;
        height: 3px;
        background: #dc2626;
        box-shadow: 0 0 8px rgba(220, 38, 38, 0.55);
        transform: rotate(-1.5deg);
        z-index: 5;
        pointer-events: none;
        transition: width 0.28s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .ajuan-item-card.is-striking .strike-slash-line {
        width: 94%;
    }

    /* Animasi Kertas Diremas Tangan & Terlempar ke Kanan */
    @keyframes crumpleTossRight {
        0% {
            transform: scale(1) rotate(0deg) translateX(0);
            border-radius: 12px;
            opacity: 1;
            filter: contrast(1);
        }
        35% {
            transform: scale(0.84, 0.76) rotate(4deg) translateX(18px);
            border-radius: 34% 66% 42% 58% / 55% 35% 65% 45%;
            box-shadow: inset 0 0 24px rgba(15, 23, 42, 0.22), 0 10px 20px rgba(15, 23, 42, 0.15);
            filter: contrast(1.08);
        }
        65% {
            transform: scale(0.56, 0.52) rotate(14deg) translateX(110px);
            border-radius: 58% 42% 65% 35% / 40% 60% 40% 60%;
            opacity: 0.85;
        }
        100% {
            transform: scale(0.32, 0.3) rotate(28deg) translateX(340px);
            border-radius: 50%;
            opacity: 0.15;
        }
    }
    .ajuan-item-card.is-crumpling-right {
        animation: crumpleTossRight 0.58s cubic-bezier(0.32, 0, 0.67, 0) forwards;
        pointer-events: none;
    }

    @media (prefers-reduced-motion: reduce) {
        .ajuan-item-card.is-crumpling-right {
            animation: none !important;
            opacity: 0.55;
        }
        .strike-slash-line {
            transition: none !important;
        }
    }

    /* Stempel Visual Status */
    .decision-stamp {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.32rem 0.75rem;
        border-radius: 6px;
        font-size: 0.76rem;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        border: 2px solid currentColor;
    }
    .stamp-approved {
        color: #15803d;
        background: #dcfce7;
        transform: rotate(-1.5deg);
    }
    .stamp-deferred {
        color: #b45309;
        background: #fef3c7;
    }
    .stamp-rejected {
        color: #b91c1c;
        background: #fee2e2;
        transform: rotate(-1.5deg);
    }

    .ajuan-item-main {
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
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
        border-radius: 6px;
        background: var(--light-bg, #e2e8f0);
        color: var(--text-primary);
        font-size: 0.78rem;
        font-weight: 800;
        flex-shrink: 0;
    }
    .ajuan-item-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }
    .ajuan-item-spec {
        font-size: 0.84rem;
        color: var(--text-secondary);
        line-height: 1.4;
    }
    .ajuan-item-reason {
        font-size: 0.82rem;
        color: var(--text-secondary);
        font-style: italic;
        background: var(--light-bg, #f8fafc);
        padding: 0.4rem 0.65rem;
        border-radius: 6px;
        border-left: 2px solid #cbd5e1;
    }
    .ajuan-item-pricing {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.5rem 1.25rem;
        margin-top: 0.25rem;
        font-size: 0.85rem;
    }
    .ajuan-subtotal-chip {
        font-weight: 800;
        font-size: 0.95rem;
        color: var(--text-primary);
    }
    .ajuan-notes-callout {
        margin-top: 0.35rem;
        padding: 0.45rem 0.7rem;
        border-radius: 7px;
        font-size: 0.82rem;
        font-weight: 500;
    }
    .notes-deferred {
        background: #fef3c7;
        color: #92400e;
        border-left: 3px solid #f59e0b;
    }
    .notes-rejected {
        background: #fee2e2;
        color: #991b1b;
        border-left: 3px solid #dc2626;
    }

    /* Kolom Tombol Keputusan Item */
    .ajuan-item-actions {
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
        min-width: 148px;
        flex-shrink: 0;
    }
    .ajuan-item-actions form,
    .ajuan-item-actions .btn {
        width: 100%;
    }
    .ajuan-item-actions .btn {
        justify-content: center;
        padding: 0.45rem 0.8rem;
        font-size: 0.82rem;
        font-weight: 600;
        border-radius: 8px;
        min-height: 36px;
    }
    .btn-warning {
        background: #f59e0b;
        color: #ffffff;
    }
    .btn-warning:hover {
        background: #d97706;
    }

    /* Ringkasan Total Bawah Kertas Ajuan */
    .paper-total-bar {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 1.5rem 2.5rem;
        margin-top: 1.25rem;
        padding: 1.1rem 1.35rem;
        background: var(--light-bg, #f8fafc);
        border: 1px solid var(--border-color, #cbd5e1);
        border-radius: 10px;
    }
    .paper-total-item {
        text-align: right;
    }
    .paper-total-label {
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }
    .paper-total-num {
        font-size: 1.2rem;
        font-weight: 800;
        margin-top: 0.15rem;
    }

    /* Modal Alasan Penolakan / Penangguhan */
    .modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(15, 23, 42, 0.55);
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
        max-width: 460px;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.2);
        overflow: hidden;
    }
    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid var(--border-color);
    }
    .modal-body {
        padding: 1.25rem;
    }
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

    body.dark-mode .paper-sheet,
    body.dark-mode .paper-head,
    body.dark-mode .ajuan-item-card {
        background: #1e293b;
        border-color: #334155;
    }
    body.dark-mode .paper-meta-box,
    body.dark-mode .unit-sheet-banner,
    body.dark-mode .ajuan-item-reason,
    body.dark-mode .paper-total-bar {
        background: #0f172a;
        border-color: #334155;
    }
    body.dark-mode .ajuan-item-card.state-approved {
        background: linear-gradient(135deg, rgba(22, 163, 74, 0.16) 0%, #1e293b 70%);
        border-color: #15803d;
    }
    body.dark-mode .ajuan-item-card.state-deferred {
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.16) 0%, #1e293b 70%);
        border-color: #b45309;
    }
    body.dark-mode .ajuan-item-card.state-rejected {
        background: linear-gradient(135deg, rgba(220, 38, 38, 0.16) 0%, #1e293b 70%);
        border-color: #b91c1c;
    }

    /* ==================== RESPONSIF MOBILE (<= 768px) ==================== */
    @media (max-width: 768px) {
        .paper-head {
            padding: 1rem;
        }
        .paper-head-actions {
            width: 100%;
            justify-content: space-between;
        }
        .paper-body {
            padding: 1rem;
        }
        .paper-meta-grid {
            grid-template-columns: 1fr;
            gap: 0.65rem;
        }
        .paper-status-strip {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.5rem;
        }
        .ajuan-item-card {
            grid-template-columns: 1fr;
            padding: 0.9rem 1rem;
            gap: 0.85rem;
        }
        .ajuan-item-actions {
            width: 100%;
            min-width: 0;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.45rem;
            padding-top: 0.65rem;
            border-top: 1px dashed var(--border-color, #cbd5e1);
        }
        .ajuan-item-actions .btn {
            min-height: 40px;
            padding: 0.4rem 0.35rem;
            font-size: 0.78rem;
        }
        .paper-total-bar {
            justify-content: space-between;
            gap: 1rem;
        }
        .paper-total-item {
            text-align: left;
        }
    }
</style>
@endpush

@section('content')
<div class="paper-sheet-wrap">
    <div class="paper-sheet">
        {{-- Kop Lembar Kertas Ajuan --}}
        <div class="paper-head">
            <div class="paper-head-title">
                <span class="paper-doc-tag">Lembar Tinjauan & Persetujuan Pengajuan</span>
                <h3>{{ $assetRequest->request_id }}</h3>
            </div>
            <div class="paper-head-actions">
                <span class="status-badge borrowed">{{ $assetRequest->approval_summary['pending'] }} item menunggu tinjauan</span>
                <a href="{{ route('requests.show', $assetRequest) }}" class="btn btn-secondary">← Kembali</a>
            </div>
        </div>

        <div class="paper-body">
            {{-- Informasi Pengaju & Ringkasan Anggaran --}}
            <div class="paper-meta-grid">
                <div class="paper-meta-box">
                    <div class="paper-meta-row">
                        <span class="paper-meta-label">Pengaju</span>
                        <span class="paper-meta-value">{{ $assetRequest->requester->name }}</span>
                    </div>
                    <div class="paper-meta-row">
                        <span class="paper-meta-label">Unit Pengusul</span>
                        <span class="paper-meta-value">{{ $assetRequest->unit->name ?? '-' }}</span>
                    </div>
                    <div class="paper-meta-row">
                        <span class="paper-meta-label">Periode Ajuan</span>
                        <span class="paper-meta-value">{{ $assetRequest->period_month ?? now()->month }}/{{ $assetRequest->period_year ?? now()->year }}</span>
                    </div>
                </div>
                <div class="paper-meta-box">
                    <div class="paper-meta-row">
                        <span class="paper-meta-label">Total Estimasi Ajuan</span>
                        <span class="paper-meta-value">Rp {{ number_format($assetRequest->total_estimated_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="paper-meta-row">
                        <span class="paper-meta-label">Total Dana Disetujui</span>
                        <span class="paper-meta-value" style="color: #16a34a;">Rp {{ number_format($assetRequest->approved_total, 0, ',', '.') }}</span>
                    </div>
                    <div class="paper-meta-row">
                        <span class="paper-meta-label">Status Dokumen</span>
                        <span class="paper-meta-value">{{ $assetRequest->status }}</span>
                    </div>
                </div>
            </div>

            {{-- Strip 4 Indikator Status Item --}}
            @php $summary = $assetRequest->approval_summary; @endphp
            <div class="paper-status-strip">
                <div class="paper-stat-pill pill-pending">⏳ Menunggu: {{ $summary['pending'] }}</div>
                <div class="paper-stat-pill pill-approved">✓ Disetujui: {{ $summary['approved'] }}</div>
                <div class="paper-stat-pill pill-rejected">✗ Ditolak: {{ $summary['rejected'] }}</div>
                <div class="paper-stat-pill pill-deferred">⏸ Ditangguhkan: {{ $summary['deferred'] }}</div>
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

                <section class="unit-sheet-section">
                    <div class="unit-sheet-banner">
                        <div>
                            <strong>🏢 {{ $unitName }}</strong>
                            <span style="color: var(--text-secondary); font-size: 0.85rem;"> ({{ $items->count() }} item — Est. Rp {{ number_format($unitTotal, 0, ',', '.') }})</span>
                        </div>
                        @if ($unitApproved > 0)
                            <span class="status-badge available">Disetujui: Rp {{ number_format($unitApproved, 0, ',', '.') }}</span>
                        @endif
                    </div>

                    <div class="ajuan-items-stack">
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
                                            🔄 Rollover dari periode sebelumnya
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
                <div class="paper-meta-box" style="text-align: center; color: var(--text-secondary);">
                    Tidak ada item barang pada pengajuan ini.
                </div>
            @endforelse

            {{-- ===== Daftar Item Jasa (Jika Ada) ===== --}}
            @if ($assetRequest->serviceItems->isNotEmpty())
                <h4 style="margin: 1.5rem 0 0.85rem;">🛠️ Usulan Jasa & Layanan</h4>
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
                    <section class="unit-sheet-section">
                        <div class="unit-sheet-banner is-service">
                            <div>
                                <strong>🏢 {{ $unitName }}</strong>
                                <span style="color: var(--text-secondary); font-size: 0.85rem;"> ({{ $items->count() }} jasa — Est. Rp {{ number_format($unitTotal, 0, ',', '.') }})</span>
                            </div>
                        </div>

                        <div class="ajuan-items-stack">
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

            {{-- Footer Ringkasan Total Lembar Ajuan --}}
            <div class="paper-total-bar">
                <div class="paper-total-item">
                    <div class="paper-total-label">Total Estimasi Keseluruhan</div>
                    <div class="paper-total-num">Rp {{ number_format($assetRequest->total_estimated_price, 0, ',', '.') }}</div>
                </div>
                <div class="paper-total-item">
                    <div class="paper-total-label">Total Dana Disetujui</div>
                    <div class="paper-total-num" style="color: #16a34a;">Rp {{ number_format($assetRequest->approved_total, 0, ',', '.') }}</div>
                </div>
            </div>

            <div style="margin-top: 1.25rem;">
                <a href="{{ route('requests.show', $assetRequest) }}" class="btn btn-secondary">← Kembali ke Detail Pengajuan</a>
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
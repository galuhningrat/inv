@extends('layouts.app')

@section('title', 'Detail Pengajuan ' . $assetRequest->request_id)
@section('page-title', 'Detail Pengajuan')

@push('styles')
<style>
    .req-toolbar-top {
        max-width: 960px;
        margin: 0 auto 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    .req-paper-sheet {
        max-width: 960px;
        margin: 0 auto 2rem;
        background: #ffffff;
        color: #0f172a;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        padding: 2.25rem 2.5rem;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }
    /* Pertahankan tampilan lembaran kertas putih bersih agar mudah dibaca & dicetak meski tema gelap aktif */
    body.dark-mode .main-content .req-paper-sheet {
        background-color: #ffffff !important;
        color: #0f172a !important;
        border-color: #475569 !important;
    }
    body.dark-mode .main-content .req-paper-sheet h1,
    body.dark-mode .main-content .req-paper-sheet h2,
    body.dark-mode .main-content .req-paper-sheet h3,
    body.dark-mode .main-content .req-paper-sheet h4,
    body.dark-mode .main-content .req-paper-sheet strong,
    body.dark-mode .main-content .req-paper-sheet td,
    body.dark-mode .main-content .req-paper-sheet p,
    body.dark-mode .main-content .req-paper-sheet span:not(.status-badge) {
        color: #0f172a !important;
    }
    body.dark-mode .main-content .req-paper-sheet .req-muted {
        color: #475569 !important;
    }
    body.dark-mode .main-content .req-paper-sheet table thead th {
        background: #f1f5f9 !important;
        color: #0f172a !important;
        border-color: #94a3b8 !important;
    }
    body.dark-mode .main-content .req-paper-sheet table tbody td {
        background: #ffffff !important;
        color: #0f172a !important;
        border-color: #cbd5e1 !important;
    }
    body.dark-mode .main-content .req-paper-sheet .req-box-soft {
        background: #f8fafc !important;
        border-color: #cbd5e1 !important;
    }

    .req-letterhead {
        border-bottom: 3px double #0f172a;
        padding-bottom: 1rem;
        margin-bottom: 1.5rem;
        text-align: center;
    }
    .req-letterhead img {
        width: 100%;
        max-height: 135px;
        object-fit: contain;
        display: block;
        margin: 0 auto;
    }
    .req-doc-title-block {
        text-align: center;
        margin-bottom: 1.75rem;
    }
    .req-doc-title-block h2 {
        margin: 0;
        font-size: 1.18rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        text-decoration: underline;
        color: #0f172a;
    }
    .req-doc-title-block .req-doc-number {
        margin-top: 0.35rem;
        font-size: 0.92rem;
        font-weight: 600;
        color: #334155;
    }

    .req-meta-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 1.75rem;
        padding: 1rem 1.25rem;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #f8fafc;
    }
    .req-meta-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.88rem;
    }
    .req-meta-table td {
        padding: 0.28rem 0.2rem;
        vertical-align: top;
    }
    .req-meta-table td {
        padding: 0.3rem 0.25rem;
        vertical-align: top;
        line-height: 1.4;
    }
    .req-meta-table td:first-child {
        width: 155px;
        min-width: 155px;
        white-space: nowrap;
        color: #475569;
        font-weight: 600;
    }
    .req-meta-table td:nth-child(2) {
        width: 14px;
        text-align: center;
        color: #475569;
    }

    .req-section-heading {
        font-size: 0.95rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #0f172a;
        margin: 0 0 0.75rem;
        padding-bottom: 0.4rem;
        border-bottom: 1.5px solid #0f172a;
    }
    .req-unit-caption {
        background: #f1f5f9;
        border: 1px solid #94a3b8;
        border-bottom: none;
        padding: 0.5rem 0.85rem;
        font-size: 0.88rem;
        font-weight: 700;
        color: #0f172a;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    .req-doc-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.84rem;
        margin-bottom: 0;
    }
    .req-doc-table th,
    .req-doc-table td {
        border: 1px solid #94a3b8;
        padding: 0.55rem 0.65rem;
        vertical-align: top;
        text-align: left;
    }
    .req-doc-table th {
        background: #f1f5f9;
        font-weight: 700;
        color: #0f172a;
        font-size: 0.8rem;
        text-transform: uppercase;
    }
    .req-doc-table td.num,
    .req-doc-table th.num {
        text-align: right;
        white-space: nowrap;
    }
    .req-doc-table td.center,
    .req-doc-table th.center {
        text-align: center;
    }

    .req-totals-bar {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 2rem;
        flex-wrap: wrap;
        padding: 0.75rem 1rem;
        border: 1px solid #94a3b8;
        border-top: none;
        background: #f1f5f9;
        font-size: 0.88rem;
        margin-bottom: 1.75rem;
    }
    .req-reason-box {
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        padding: 0.9rem 1.1rem;
        border-radius: 4px;
        font-size: 0.88rem;
        line-height: 1.6;
        margin-bottom: 1.75rem;
    }

    .req-signatures {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
        margin-top: 2.5rem;
        padding-top: 0.5rem;
        text-align: center;
        font-size: 0.84rem;
        align-items: end;
    }
    .req-sig-box {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .req-sig-role {
        min-height: 2.6em;
        line-height: 1.35;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
    }
    .req-sig-line {
        width: 85%;
        margin-top: 3.6rem;
        border-top: 1px solid #0f172a;
        padding-top: 0.35rem;
        font-weight: 700;
        min-height: 1.6em;
    }

    .req-action-panel {
        max-width: 960px;
        margin: 0 auto 2rem;
    }

    @media (max-width: 768px) {
        .req-paper-sheet {
            padding: 1.25rem 1rem;
        }
        .req-meta-grid {
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }
        .req-signatures {
            grid-template-columns: 1fr;
            gap: 1.25rem;
        }
    }

    @media print {
        body * {
            visibility: hidden;
        }
        .req-paper-sheet,
        .req-paper-sheet * {
            visibility: visible;
        }
        .req-paper-sheet {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 0.5cm 0.8cm;
            border: none !important;
            box-shadow: none !important;
        }
        .no-print {
            display: none !important;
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
    $itemsByUnit = $assetRequest->items
        ->groupBy(fn ($item) => $item->unit_id ?? ($assetRequest->unit_id ?? 0))
        ->sortKeys();
    $approvedTotal = $assetRequest->items->where('approval_status', 'approved')->sum(fn ($item) => $item->subtotal)
        + $assetRequest->serviceItems->where('approval_status', 'approved')->sum(fn ($item) => $item->subtotal);
    $rolledOverItems = $assetRequest->items->whereNotNull('rolled_from_item_id');
@endphp

<div class="req-toolbar-top no-print">
    <a href="{{ route('requests.index') }}" class="btn btn-secondary">← Kembali ke Daftar Pengajuan</a>
    <button type="button" class="btn btn-primary" onclick="window.print()">🖨️ Cetak Lembar Pengajuan</button>
</div>

<article class="req-paper-sheet" aria-label="Lembar Pengajuan Resmi STTI Cirebon">
    {{-- KOP SURAT RESMI STTI CIREBON --}}
    <header class="req-letterhead">
        <img src="{{ asset('assets/kop-surat-stti-asli.jpg') }}" alt="Kop Surat Resmi Sekolah Tinggi Teknologi Indonesia Cirebon">
    </header>

    <div class="req-doc-title-block">
        <h2>Lembar Pengajuan Pengadaan Barang / Jasa</h2>
        <div class="req-doc-number">
            Nomor Dokumen: <strong>{{ $assetRequest->request_id }}</strong>
            &nbsp;·&nbsp;
            <span class="status-badge {{ $statusClass }}">{{ $assetRequest->status_label }}</span>
        </div>
    </div>

    {{-- METADATA PENGAJUAN --}}
    <div class="req-meta-grid req-box-soft">
        <table class="req-meta-table">
            <tr>
                <td>Nama Pemohon</td>
                <td>:</td>
                <td><strong>{{ optional($assetRequest->requester)->name ?? '-' }}</strong></td>
            </tr>
            <tr>
                <td>Jabatan / Peran</td>
                <td>:</td>
                <td>{{ optional($assetRequest->requester)->level ?? '-' }}</td>
            </tr>
            <tr>
                <td>Unit Pengaju</td>
                <td>:</td>
                <td>{{ $assetRequest->unit->name ?? '-' }}</td>
            </tr>
            <tr>
                <td>Tanggal Pengajuan</td>
                <td>:</td>
                <td>{{ $assetRequest->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') }} WIB</td>
            </tr>
        </table>

        <table class="req-meta-table">
            <tr>
                <td>Jenis Pengajuan</td>
                <td>:</td>
                <td>{{ $assetRequest->alasan_pengajuan }}</td>
            </tr>
            @if ($assetRequest->jenis_barang)
            <tr>
                <td>Jenis Barang</td>
                <td>:</td>
                <td>{{ $assetRequest->jenis_barang }}</td>
            </tr>
            @endif
            @if ($assetRequest->kategori_barang)
            <tr>
                <td>Kategori</td>
                <td>:</td>
                <td>{{ $assetRequest->kategori_barang }}</td>
            </tr>
            @endif
            @if ($assetRequest->relatedAsset)
            <tr>
                <td>Aset Terkait</td>
                <td>:</td>
                <td>{{ $assetRequest->relatedAsset->asset_id }} — {{ $assetRequest->relatedAsset->name }}</td>
            </tr>
            @endif
            <tr>
                <td>Tingkat Prioritas</td>
                <td>:</td>
                <td><strong>{{ $assetRequest->priority }}</strong></td>
            </tr>
        </table>
    </div>

    {{-- BANNER ROLLOVER (JIKA ADA) --}}
    @if ($rolledOverItems->isNotEmpty())
        <div class="req-reason-box" style="border-left: 4px solid #f59e0b; background: #fffbeb;">
            <strong>📋 Riwayat Penangguhan Sebelumnya</strong>
            <ul style="margin: 0.4rem 0 0; padding-left: 1.2rem;">
                @foreach ($rolledOverItems as $item)
                    @php $original = $item->rolledFrom; @endphp
                    @if ($original)
                        <li>
                            <strong>{{ $item->item_name }}</strong> — Ditangguhkan oleh {{ optional($original->approver)->name ?? '-' }} ({{ $original->approved_at ? $original->approved_at->format('d M Y') : '-' }}): {{ $original->approval_notes ?? '-' }}
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RINCIAN BARANG YANG DIAJUKAN --}}
    <h3 class="req-section-heading">I. Rincian Barang yang Diajukan</h3>
    @forelse ($itemsByUnit as $unitId => $items)
        @php
            $unitName = $units[$unitId] ?? ($assetRequest->unit->name ?? 'Unit Tidak Diketahui');
        @endphp
        <div class="req-unit-caption">
            <span>Unit Tujuan: {{ $unitName }}</span>
            <span>{{ $items->count() }} item</span>
        </div>
        <div class="table-wrapper">
            <table class="req-doc-table">
                <thead>
                    <tr>
                        <th class="center" style="width: 36px;">No</th>
                        <th>Nama Barang &amp; Spesifikasi</th>
                        <th style="width: 150px;">Kategori / Sifat</th>
                        <th class="center" style="width: 85px;">Volume</th>
                        <th class="num" style="width: 115px;">Harga Satuan</th>
                        <th class="num" style="width: 120px;">Subtotal</th>
                        <th class="center" style="width: 105px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td class="center">{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $item->item_name }}</strong>
                                @if ($item->specification)
                                    <div class="req-muted" style="font-size: 0.78rem; margin-top: 2px;">Spek: {{ $item->specification }}</div>
                                @endif
                                @if ($item->reason)
                                    <div class="req-muted" style="font-size: 0.78rem;">Keperluan: {{ $item->reason }}</div>
                                @endif
                                @if ($item->alasan_pengajuan && $item->alasan_pengajuan !== 'Pengadaan Baru')
                                    <div class="req-muted" style="font-size: 0.76rem;">Alasan: {{ $item->alasan_pengajuan }}</div>
                                @endif
                                @if ($item->relatedAsset)
                                    <div class="req-muted" style="font-size: 0.76rem;">Aset terkait: {{ $item->relatedAsset->asset_id }}</div>
                                @endif
                            </td>
                            <td>
                                <div>{{ $item->item_type }} · {{ $item->sifat_barang ?? 'Tetap' }}</div>
                                <div class="req-muted" style="font-size: 0.76rem;">
                                    @if ($item->item_type === 'Fisik' && $item->sifat_barang === 'Habis Pakai')
                                        {{ \App\Models\AssetRequestItem::HABIS_PAKAI_CATEGORIES[$item->category] ?? ($item->category ?? '-') }}
                                    @elseif ($item->item_type === 'Fisik')
                                        {{ $item->assetType->name ?? '-' }}
                                    @else
                                        {{ \App\Models\IntangibleAsset::CATEGORIES[$item->category] ?? ($item->category ?? '-') }}
                                    @endif
                                </div>
                                @if (!is_null($item->received_quantity))
                                    <div style="font-size: 0.75rem; font-weight: 600;">Diterima: {{ $item->received_quantity }}/{{ $item->quantity }}</div>
                                @endif
                            </td>
                            <td class="center">{{ $item->quantity }} {{ $item->unit }}</td>
                            <td class="num">{{ $item->estimated_price_per_unit ? 'Rp ' . number_format($item->estimated_price_per_unit, 0, ',', '.') : '-' }}</td>
                            <td class="num"><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
                            <td class="center">
                                <span class="status-badge {{ $item->approval_status === 'approved' ? 'approved' : ($item->approval_status === 'rejected' ? 'rejected' : 'pending') }}">
                                    {{ $item->approval_status_label }}
                                </span>
                                @if ($item->approval_notes)
                                    <div class="req-muted" style="font-size: 0.72rem; margin-top: 3px;">{{ $item->approval_notes }}</div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @empty
        <p class="req-muted">Tidak ada item barang.</p>
    @endforelse

    {{-- RINCIAN JASA JIKA ADA --}}
    @if ($assetRequest->serviceItems->isNotEmpty())
        <h3 class="req-section-heading" style="margin-top: 1.5rem;">Rincian Jasa yang Diajukan</h3>
        @php
            $serviceItemsByUnit = $assetRequest->serviceItems
                ->groupBy(fn ($item) => $item->unit_id ?? ($assetRequest->unit_id ?? 0))
                ->sortKeys();
        @endphp
        @foreach ($serviceItemsByUnit as $unitId => $items)
            @php $unitName = $units[$unitId] ?? ($assetRequest->unit->name ?? 'Unit Tidak Diketahui'); @endphp
            <div class="req-unit-caption">
                <span>Unit Tujuan: {{ $unitName }}</span>
                <span>{{ $items->count() }} jasa</span>
            </div>
            <div class="table-wrapper">
                <table class="req-doc-table">
                    <thead>
                        <tr>
                            <th class="center" style="width: 36px;">No</th>
                            <th>Uraian Jasa &amp; Detail</th>
                            <th class="center" style="width: 90px;">Volume</th>
                            <th class="num" style="width: 120px;">Est. Harga</th>
                            <th class="num" style="width: 125px;">Subtotal</th>
                            <th class="center" style="width: 105px;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td class="center">{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $item->item_name }}</strong>
                                    @if ($item->reason)
                                        <div class="req-muted" style="font-size: 0.78rem;">{{ $item->reason }}</div>
                                    @endif
                                </td>
                                <td class="center">{{ $item->quantity }} {{ $item->unit }}</td>
                                <td class="num">{{ $item->estimated_price_per_unit ? 'Rp ' . number_format($item->estimated_price_per_unit, 0, ',', '.') : '-' }}</td>
                                <td class="num"><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
                                <td class="center">
                                    <span class="status-badge {{ $item->approval_status === 'approved' ? 'approved' : ($item->approval_status === 'rejected' ? 'rejected' : 'pending') }}">
                                        {{ $item->approval_status_label }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach
    @endif

    {{-- REKAP TOTAL ANGGARAN --}}
    <div class="req-totals-bar req-box-soft">
        <div>
            <span class="req-muted">Total Estimasi Pengajuan:</span>
            <strong style="font-size: 1rem; margin-left: 0.35rem;">Rp {{ number_format($assetRequest->total_estimated_price, 0, ',', '.') }}</strong>
        </div>
        <div>
            <span class="req-muted">Total Disetujui:</span>
            <strong style="font-size: 1rem; margin-left: 0.35rem;">Rp {{ number_format($approvedTotal, 0, ',', '.') }}</strong>
        </div>
    </div>

    {{-- ALASAN / LATAR BELAKANG --}}
    <h3 class="req-section-heading">II. Alasan / Latar Belakang Kebutuhan</h3>
    <div class="req-reason-box req-box-soft">
        {{ $assetRequest->reason }}
    </div>

    {{-- PENGESAHAN & TANDA TANGAN DOKUMEN --}}
    <div class="req-signatures">
        <div class="req-sig-box">
            <div class="req-sig-role">
                <span>Diajukan oleh,</span>
                <strong>{{ optional($assetRequest->requester)->level ?? 'Pemohon' }}</strong>
            </div>
            <div class="req-sig-line">{{ optional($assetRequest->requester)->name ?? '________________________' }}</div>
        </div>
        <div class="req-sig-box">
            <div class="req-sig-role">
                <span>Diverifikasi oleh,</span>
                <strong>PJ Pengadaan / Sarpras</strong>
            </div>
            <div class="req-sig-line">{{ optional($assetRequest->verifier)->name ?? "\u{00A0}" }}</div>
        </div>
        <div class="req-sig-box">
            <div class="req-sig-role">
                <span>Mengetahui / Menyetujui,</span>
                <strong>Ketua STTI Cirebon</strong>
            </div>
            <div class="req-sig-line">{{ optional($assetRequest->approver)->name ?? "\u{00A0}" }}</div>
        </div>
    </div>
</article>

{{-- PANEL WORKFLOW, RIWAYAT & TOMBOL AKSI (NON-CETAK) --}}
<div class="req-action-panel no-print">
    @if ($assetRequest->decisionEvents->isNotEmpty())
        <div class="data-table-container" style="margin-bottom: 1.5rem;">
            <div class="table-header">
                <h3 class="table-title">Riwayat Workflow</h3>
            </div>
            <div class="table-wrapper">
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
                        @foreach ($assetRequest->decisionEvents as $event)
                            <tr>
                                <td>{{ $event->created_at?->format('d F Y H:i') ?? '-' }}</td>
                                <td>
                                    @php
                                        $eventItem = $event->assetRequestItem ?? $event->serviceRequestItem;
                                        $eventAction = match ($event->action) {
                                            'item_approved' => 'Item Disetujui',
                                            'item_rejected' => 'Item Ditolak',
                                            'item_deferred' => 'Item Ditangguhkan',
                                            'service_item_approved' => 'Jasa Disetujui',
                                            'service_item_rejected' => 'Jasa Ditolak',
                                            'service_item_deferred' => 'Jasa Ditangguhkan',
                                            default => str($event->action)->replace('_', ' ')->title(),
                                        };
                                    @endphp
                                    {{ $eventItem ? $eventAction . ' — ' . $eventItem->item_name : $eventAction }}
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

    @if ($assetRequest->disbursed_by || $assetRequest->confirmed_by)
        <div class="data-table-container" style="margin-bottom: 1.5rem; padding: 1.25rem;">
            @if ($assetRequest->disbursed_by)
                <p style="margin: 0 0 0.4rem;"><strong>Pencairan Dana:</strong> {{ optional($assetRequest->disburser)->name ?? '-' }} ({{ $assetRequest->disbursed_at?->format('d F Y H:i') ?? '-' }})</p>
            @endif
            @if ($assetRequest->confirmed_by)
                <p style="margin: 0;"><strong>Konfirmasi Penerimaan Fisik:</strong> {{ optional($assetRequest->confirmer)->name ?? '-' }} ({{ $assetRequest->confirmed_at?->format('d F Y H:i') ?? '-' }})</p>
            @endif
        </div>
    @endif

    {{-- DOKUMEN FORM PENERIMAAN BARANG (FPB) --}}
    @if ($assetRequest->receipts && $assetRequest->receipts->count() > 0)
        <div class="data-table-container" style="margin-bottom: 1.5rem; padding: 1.25rem;">
            <h4 style="margin: 0 0 0.85rem;">📄 Dokumen Form Penerimaan Barang (FPB — STTI)</h4>
            <div style="display: flex; flex-direction: column; gap: 0.65rem;">
                @foreach ($assetRequest->receipts as $rcp)
                    <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem; padding: 0.75rem 1rem; border: 1px solid var(--border-color); border-radius: 8px;">
                        <div>
                            <strong>{{ $rcp->receipt_number }}</strong>
                            <span style="color: var(--text-secondary); font-size: 0.85rem;"> · {{ $rcp->received_date->format('d M Y') }} · Penerima: {{ $rcp->receiver_name }}</span>
                        </div>
                        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: center;">
                            <a href="{{ route('receipts.pdf', $rcp) }}" class="btn btn-secondary" style="padding: 0.35rem 0.7rem; font-size: 0.82rem;">🖨️ Cetak Form PDF</a>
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

    {{-- TOMBOL AKSI WORKFLOW --}}
    <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
        @if (in_array($assetRequest->status, ['Disetujui', 'Dana Cair']))
            @can('show-procurement-offer-management-link')
                @can('viewAny', [App\Models\ProcurementOffer::class, $assetRequest])
                    <a href="{{ route('requests.offers.index', $assetRequest) }}" class="btn btn-primary">💰 Kelola Penawaran Vendor</a>
                @endcan
            @endcan
        @endif

        
        @can('verify', $assetRequest)
            <form method="POST" action="{{ route('requests.verify', $assetRequest) }}">
                @csrf
                <button type="submit" class="btn btn-primary">✓ Verifikasi</button>
            </form>
        @endcan

        @can('approve', $assetRequest)
            <a href="{{ route('requests.review', $assetRequest) }}" class="btn btn-secondary">Tinjau item</a>
            <form method="POST" action="{{ route('requests.approve', $assetRequest) }}">
                @csrf
                <button type="submit" class="btn btn-primary">✓ Setujui semua item pending</button>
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

        @can('confirmPhysical', $assetRequest)
            <form method="POST" action="{{ route('requests.confirm-physical', $assetRequest) }}">
                @csrf
                <button type="submit" class="btn btn-primary">✓ Konfirmasi Fisik</button>
            </form>
        @endcan

        @can('receive', $assetRequest)
            <a href="{{ route('requests.receive.create', $assetRequest) }}" class="btn btn-primary">Registrasi Aset</a>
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
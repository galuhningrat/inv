@extends('layouts.app')

@section('title', 'Perbandingan Penawaran')
@section('page-title', 'Perbandingan Penawaran')

@push('styles')
<style>
    .proc-body {
        padding: 1.5rem 1.75rem;
    }
    .proc-summary-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .proc-summary-card {
        background: var(--light-bg, #f8fafc);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 12px;
        padding: 1rem 1.2rem;
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
        font-size: 0.88rem;
    }
    .proc-kv {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }
    .proc-kv-label {
        color: var(--text-secondary, #64748b);
        font-weight: 500;
    }
    .proc-kv-val {
        font-weight: 700;
        color: var(--text-primary);
        text-align: right;
        font-variant-numeric: tabular-nums;
    }

    /* Empty State */
    .proc-empty-state {
        text-align: center;
        padding: 2.75rem 1.5rem;
        background: var(--light-bg, #f8fafc);
        border: 1.5px dashed var(--border-color, #cbd5e1);
        border-radius: 14px;
    }
    .proc-empty-icon {
        width: 52px;
        height: 52px;
        margin: 0 auto 0.85rem;
        border-radius: 14px;
        background: rgba(37, 99, 235, 0.1);
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Desktop Matrix Table */
    .proc-mobile-cards {
        display: none;
    }
    .proc-matrix-table th,
    .proc-matrix-table td {
        padding: 0.75rem 0.9rem;
        font-size: 0.85rem;
        vertical-align: middle;
        font-variant-numeric: tabular-nums;
    }
    .proc-row-muted {
        background: var(--light-bg, #f8fafc);
    }
    .proc-row-total {
        background: rgba(37, 99, 235, 0.08);
    }
    .proc-winner-banner {
        background: rgba(16, 185, 129, 0.08);
        border: 1px solid rgba(16, 185, 129, 0.4);
        border-radius: 12px;
        padding: 1.15rem 1.35rem;
        margin-top: 1.5rem;
        color: #065f46;
    }
    body.dark-mode .proc-winner-banner {
        color: #a7f3d0;
    }

    /* Modal */
    .modal {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(2px);
        justify-content: center;
        align-items: center;
        z-index: 10005;
        padding: 1rem;
    }
    .modal-content {
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        width: 100%;
        max-width: 480px;
        box-shadow: var(--shadow);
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
        gap: 0.5rem;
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

    /* ==================== MOBILE ADAPTIVE (<= 768px) ==================== */
    @media (max-width: 768px) {
        .proc-header {
            flex-direction: column;
            align-items: stretch !important;
            gap: 0.75rem;
            padding: 1rem !important;
        }
        .proc-header-actions {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0.45rem;
            width: 100%;
        }
        .proc-header-actions .btn {
            width: 100%;
            justify-content: center;
            min-height: 38px;
            font-size: 0.82rem;
        }
        .proc-body {
            padding: 1rem;
        }
        .proc-summary-grid {
            grid-template-columns: 1fr;
            gap: 0.65rem;
        }
        .proc-desktop-matrix {
            display: none !important;
        }
        .proc-mobile-cards {
            display: flex !important;
            flex-direction: column;
            gap: 0.9rem;
        }
        .proc-vendor-card {
            background: var(--card-bg, #ffffff);
            border: 1px solid var(--border-color, #e2e8f0);
            border-radius: 12px;
            padding: 1rem;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }
        .proc-vendor-card.is-winner {
            border: 2px solid #10b981;
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.06) 0%, var(--card-bg, #ffffff) 60%);
        }
        .proc-vc-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.5rem;
            padding-bottom: 0.65rem;
            border-bottom: 1px dashed var(--border-color, #cbd5e1);
            margin-bottom: 0.65rem;
        }
        .proc-vc-items {
            display: flex;
            flex-direction: column;
            gap: 0.45rem;
            margin-bottom: 0.75rem;
            font-size: 0.82rem;
        }
        .proc-vc-item-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.45rem 0.65rem;
            background: var(--light-bg, #f8fafc);
            border-radius: 8px;
            font-variant-numeric: tabular-nums;
        }
        .proc-vc-totals {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
            padding: 0.65rem 0.75rem;
            background: rgba(37, 99, 235, 0.06);
            border-radius: 9px;
            font-size: 0.82rem;
            font-variant-numeric: tabular-nums;
            margin-bottom: 0.75rem;
        }
        .proc-vc-actions {
            display: flex;
            flex-direction: column;
            gap: 0.45rem;
        }
        .proc-vc-actions .btn {
            width: 100%;
            justify-content: center;
            min-height: 38px;
            font-size: 0.82rem;
        }
    }
</style>
@endpush

@section('content')
<div class="data-table-container">
    <div class="table-header proc-header">
        <div class="sinadas-title-with-back">
            <x-back-button :href="route('requests.show', $assetRequest)" title="Kembali ke Pengajuan" />
            <div>
            <h3 class="table-title" style="margin: 0;">Perbandingan Penawaran Vendor</h3>
        </div>
            <p style="margin: 0.2rem 0 0; font-size: 0.8rem; color: var(--text-secondary);">
                Evaluasi harga dan penawaran vendor untuk {{ $assetRequest->request_id }}
            </p>
        </div>
        <div class="proc-header-actions" style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            @if(!$offers->contains('is_selected', true))
                @can('create', [App\Models\ProcurementOffer::class, $assetRequest])
                <a href="{{ route('procurement.create', $assetRequest) }}" class="btn btn-primary">+ Tambah Penawaran</a>
                @endcan
            @endif
            @can('view', $assetRequest)
            
            @endcan
        </div>
    </div>

    <div class="proc-body">
        {{-- Kartu Ringkasan Pengajuan --}}
        <div class="proc-summary-grid">
            <div class="proc-summary-card">
                <div class="proc-kv">
                    <span class="proc-kv-label">Pengajuan ID</span>
                    <span class="proc-kv-val">{{ $assetRequest->request_id }}</span>
                </div>
                <div class="proc-kv">
                    <span class="proc-kv-label">Pengaju</span>
                    <span class="proc-kv-val">{{ $assetRequest->requester->name }}</span>
                </div>
            </div>
            <div class="proc-summary-card">
                <div class="proc-kv">
                    <span class="proc-kv-label">Total Estimasi</span>
                    <span class="proc-kv-val">Rp {{ number_format($assetRequest->total_estimated_price, 0, ',', '.') }}</span>
                </div>
                <div class="proc-kv">
                    <span class="proc-kv-label">Total Vendor</span>
                    <span class="proc-kv-val">{{ $offers->count() }} Penawaran Masuk</span>
                </div>
            </div>
        </div>

        @if($offers->isEmpty())
        <div class="proc-empty-state">
            <div class="proc-empty-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
            </div>
            <h4 style="margin: 0 0 0.35rem; font-size: 1rem; color: var(--text-primary);">Belum ada penawaran vendor</h4>
            <p style="margin: 0 auto 1.15rem; max-width: 420px; font-size: 0.85rem; color: var(--text-secondary); line-height: 1.45;">
                Belum ada penawaran vendor yang tercatat untuk pengajuan ini. Silakan masukkan minimal satu penawaran untuk mulai membandingkan harga.
            </p>
            @can('create', [App\Models\ProcurementOffer::class, $assetRequest])
            <a href="{{ route('procurement.create', $assetRequest) }}" class="btn btn-primary">+ Tambah Penawaran Vendor</a>
            @endcan
        </div>
        @else

        {{-- ==================== DESKTOP: MATRIKS PERBANDINGAN VENDOR ==================== --}}
        <div class="table-wrapper proc-desktop-matrix">
            <table class="data-table proc-matrix-table">
                <thead>
                    <tr>
                        <th style="min-width: 220px;">Komponen</th>
                        @foreach($offers as $offer)
                        <th style="min-width: 195px; {{ $offer->is_selected ? 'background: rgba(16, 185, 129, 0.14);' : '' }}">
                            <div style="font-weight: 800; color: var(--text-primary);">{{ $offer->vendor_name }}</div>
                            <div style="font-size: 0.74rem; font-weight: 500; color: var(--text-secondary); margin-top: 0.15rem;">
                                {{ $offer->offer_number ?: 'Tanpa No. Surat' }} &middot; {{ $offer->offer_date->format('d/m/Y') }}
                            </div>
                            @if($offer->is_selected)
                            <div style="margin-top: 0.35rem;">
                                <span class="status-badge available" style="font-size: 0.68rem;">TERPILIH</span>
                            </div>
                            @endif
                        </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($assetRequest->items->where('approval_status', 'approved') as $reqItem)
                    <tr>
                        <td>
                            <div style="font-weight: 700;">{{ $reqItem->item_name }}</div>
                            <div style="font-size: 0.76rem; color: var(--text-secondary);">{{ $reqItem->quantity }} {{ $reqItem->unit }}</div>
                        </td>
                        @foreach($offers as $offer)
                        @php
                            $offerItem = $offer->items->where('asset_request_item_id', $reqItem->id)->first();
                        @endphp
                        <td>
                            @if($offerItem)
                                <div style="font-weight: 700;">Rp {{ number_format($offerItem->subtotal, 0, ',', '.') }}</div>
                                <div style="font-size: 0.74rem; color: var(--text-secondary);">@ Rp {{ number_format($offerItem->unit_price, 0, ',', '.') }} / unit</div>
                            @else
                                <span style="color: var(--text-secondary);">-</span>
                            @endif
                        </td>
                        @endforeach
                    </tr>
                    @endforeach

                    <tr class="proc-row-muted">
                        <td><strong>Pajak Keseluruhan</strong></td>
                        @foreach($offers as $offer)
                        <td><strong>Rp {{ number_format($offer->tax_amount, 0, ',', '.') }}</strong></td>
                        @endforeach
                    </tr>
                    <tr class="proc-row-muted">
                        <td><strong>Ongkos Kirim</strong></td>
                        @foreach($offers as $offer)
                        <td><strong>Rp {{ number_format($offer->shipping_cost, 0, ',', '.') }}</strong></td>
                        @endforeach
                    </tr>
                    <tr class="proc-row-total">
                        <td><strong style="color: #1d4ed8;">TOTAL PENAWARAN</strong></td>
                        @foreach($offers as $offer)
                        <td>
                            <strong style="font-size: 0.96rem; color: {{ $offer->is_selected ? '#059669' : '#1d4ed8' }};">
                                Rp {{ number_format($offer->total_price, 0, ',', '.') }}
                            </strong>
                        </td>
                        @endforeach
                    </tr>
                    <tr>
                        <td><strong>Dokumen Penawaran</strong></td>
                        @foreach($offers as $offer)
                        <td>
                            @if($offer->quotation_file)
                                @can('download', $offer)
                                <a href="{{ route('procurement.download', $offer) }}" class="btn btn-secondary" style="padding: 0.3rem 0.65rem; font-size: 0.76rem;">Unduh Dokumen</a>
                                @else
                                <span style="font-size: 0.78rem; color: var(--text-secondary);">Tersedia</span>
                                @endcan
                            @else
                                <span style="font-size: 0.78rem; color: var(--text-secondary);">Tidak ada file</span>
                            @endif
                        </td>
                        @endforeach
                    </tr>
                    @if(!$offers->contains('is_selected', true))
                    <tr>
                        <td><strong>Keputusan</strong></td>
                        @foreach($offers as $offer)
                        <td>
                            @can('select', $offer)
                            <button type="button" class="btn btn-success" style="padding: 0.35rem 0.7rem; font-size: 0.78rem;" onclick="showSelectModal({{ $offer->id }}, '{{ addslashes($offer->vendor_name) }}')">
                                Pilih Vendor Ini
                            </button>
                            @else
                            <span style="font-size: 0.78rem; color: var(--text-secondary);">Menunggu penetapan</span>
                            @endcan
                        </td>
                        @endforeach
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>

        {{-- ==================== MOBILE: KARTU PERBANDINGAN PER VENDOR ==================== --}}
        <div class="proc-mobile-cards">
            @foreach($offers as $offer)
            <div class="proc-vendor-card {{ $offer->is_selected ? 'is-winner' : '' }}">
                <div class="proc-vc-head">
                    <div>
                        <div style="font-weight: 800; font-size: 0.95rem; color: var(--text-primary);">{{ $offer->vendor_name }}</div>
                        <div style="font-size: 0.74rem; color: var(--text-secondary); margin-top: 0.15rem;">
                            {{ $offer->offer_number ?: 'Tanpa No. Surat' }} &middot; {{ $offer->offer_date->format('d/m/Y') }}
                        </div>
                    </div>
                    @if($offer->is_selected)
                    <span class="status-badge available" style="font-size: 0.68rem;">TERPILIH</span>
                    @endif
                </div>

                <div class="proc-vc-items">
                    @foreach($assetRequest->items->where('approval_status', 'approved') as $reqItem)
                    @php
                        $offerItem = $offer->items->where('asset_request_item_id', $reqItem->id)->first();
                    @endphp
                    <div class="proc-vc-item-row">
                        <div>
                            <div style="font-weight: 700;">{{ $reqItem->item_name }}</div>
                            <div style="font-size: 0.73rem; color: var(--text-secondary);">{{ $reqItem->quantity }} {{ $reqItem->unit }}</div>
                        </div>
                        <div style="text-align: right;">
                            @if($offerItem)
                                <div style="font-weight: 700;">Rp {{ number_format($offerItem->subtotal, 0, ',', '.') }}</div>
                                <div style="font-size: 0.72rem; color: var(--text-secondary);">@ Rp {{ number_format($offerItem->unit_price, 0, ',', '.') }}</div>
                            @else
                                <span>-</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="proc-vc-totals">
                    <div class="proc-kv">
                        <span class="proc-kv-label">Pajak</span>
                        <span class="proc-kv-val">Rp {{ number_format($offer->tax_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="proc-kv">
                        <span class="proc-kv-label">Ongkos Kirim</span>
                        <span class="proc-kv-val">Rp {{ number_format($offer->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                    <div class="proc-kv" style="padding-top: 0.3rem; border-top: 1px dashed rgba(37, 99, 235, 0.25);">
                        <strong style="color: #1d4ed8;">Total Penawaran</strong>
                        <strong style="font-size: 0.94rem; color: {{ $offer->is_selected ? '#059669' : '#1d4ed8' }};">
                            Rp {{ number_format($offer->total_price, 0, ',', '.') }}
                        </strong>
                    </div>
                </div>

                <div class="proc-vc-actions">
                    @if($offer->quotation_file)
                        @can('download', $offer)
                        <a href="{{ route('procurement.download', $offer) }}" class="btn btn-secondary">Unduh Dokumen Penawaran</a>
                        @endcan
                    @endif
                    @if(!$offers->contains('is_selected', true))
                        @can('select', $offer)
                        <button type="button" class="btn btn-success" onclick="showSelectModal({{ $offer->id }}, '{{ addslashes($offer->vendor_name) }}')">
                            Pilih Vendor Ini
                        </button>
                        @endcan
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        {{-- Banner Vendor Terpilih --}}
        @php $selected = $offers->where('is_selected', true)->first(); @endphp
        @if($selected)
        <div class="proc-winner-banner">
            <div style="font-weight: 800; font-size: 0.95rem; margin-bottom: 0.35rem;">
                Vendor Terpilih: {{ $selected->vendor_name }}
            </div>
            <div style="font-size: 0.85rem; margin-bottom: 0.3rem;">
                <strong>Alasan Pemilihan:</strong> {{ $selected->selection_reason }}
            </div>
            <div style="font-size: 0.78rem; opacity: 0.85;">
                Ditetapkan oleh {{ $selected->selector->name ?? '-' }} pada {{ $selected->selected_at->format('d F Y H:i') }}
            </div>
        </div>
        @endif
        @endif
    </div>
</div>

{{-- Modal Penetapan Vendor --}}
<div id="selectModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3 style="margin: 0; font-size: 1rem;">Tetapkan Vendor</h3>
            <button type="button" class="close-modal" onclick="closeSelectModal()">&times;</button>
        </div>
        <form id="selectForm" method="POST">
            @csrf
            <div class="modal-body">
                <p style="margin: 0 0 0.85rem; font-size: 0.88rem;">
                    Anda akan menetapkan <strong id="vendorNameDisplay"></strong> sebagai vendor pemenang.
                </p>
                <div class="form-group" style="margin: 0;">
                    <label class="form-label">Alasan Pemilihan *</label>
                    <textarea name="selection_reason" class="form-control" rows="3" required></textarea>
                    <small style="color: var(--text-secondary); display: block; margin-top: 0.3rem;">
                        Wajib diisi sebagai dasar pertanggungjawaban pengadaan.
                    </small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeSelectModal()">Batal</button>
                <button type="submit" class="btn btn-success">Tetapkan Vendor</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function showSelectModal(offerId, vendorName) {
    document.getElementById('selectForm').action = `/procurement/${offerId}/select`;
    document.getElementById('vendorNameDisplay').innerText = vendorName;
    document.getElementById('selectModal').style.display = 'flex';
}
function closeSelectModal() {
    document.getElementById('selectModal').style.display = 'none';
}
</script>
@endpush
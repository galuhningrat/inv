@extends('layouts.app')

@section('title', 'Input Penawaran Vendor')
@section('page-title', 'Input Penawaran Vendor')

@push('styles')
<style>
    .proc-form-body {
        padding: 1.5rem 1.75rem;
    }
    .proc-draft-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.65rem;
        padding: 0.85rem 1.1rem;
        background: rgba(37, 99, 235, 0.06);
        border: 1px solid rgba(37, 99, 235, 0.2);
        border-radius: 10px;
        margin-bottom: 1.5rem;
        font-size: 0.86rem;
    }
    .proc-draft-status {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        font-size: 0.78rem;
        font-weight: 600;
        color: #15803d;
    }
    .proc-section-heading {
        font-size: 0.96rem;
        font-weight: 700;
        margin: 0 0 1rem;
        padding-bottom: 0.45rem;
        border-bottom: 2px solid var(--border-color, #e2e8f0);
    }
    .proc-grand-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        padding: 1rem 1.25rem;
        background: var(--light-bg, #f8fafc);
        border: 1px solid var(--border-color, #cbd5e1);
        border-radius: 12px;
        margin-top: 1.25rem;
        font-variant-numeric: tabular-nums;
    }
    .proc-mobile-item-inputs {
        display: none;
    }

    @media (max-width: 768px) {
        .proc-create-header {
            flex-direction: column;
            align-items: stretch !important;
            gap: 0.65rem;
            padding: 1rem !important;
        }
        .proc-create-header .btn {
            width: 100%;
            justify-content: center;
            min-height: 38px;
        }
        .proc-form-body {
            padding: 1rem;
        }
        .proc-desktop-items-table {
            display: none !important;
        }
        .proc-mobile-item-inputs {
            display: flex !important;
            flex-direction: column;
            gap: 0.85rem;
        }
        .proc-m-input-card {
            background: var(--light-bg, #f8fafc);
            border: 1px solid var(--border-color, #e2e8f0);
            border-radius: 10px;
            padding: 0.85rem;
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
        }
        .proc-m-input-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.55rem;
        }
        .proc-m-input-grid .full {
            grid-column: 1 / -1;
        }
    }
</style>
@endpush

@section('content')
<div class="data-table-container">
    <div class="table-header proc-create-header">
        <div class="sinadas-title-with-back">
            <x-back-button :href="route('procurement.index', $assetRequest)" title="Kembali" />
            <div>
            <h3 class="table-title" style="margin: 0;">Input Penawaran Vendor</h3>
        </div>
            <p style="margin: 0.2rem 0 0; font-size: 0.8rem; color: var(--text-secondary);">
                Lengkapi rincian harga penawaran dari supplier untuk {{ $assetRequest->request_id }}
            </p>
        </div>
        
    </div>

    <div class="proc-form-body">
        <div class="proc-draft-bar">
            <div>
                <strong>Pengajuan:</strong> {{ $assetRequest->request_id }} ({{ $assetRequest->requester->name }})
            </div>
            <div style="display: flex; align-items: center; gap: 0.65rem;">
                <span id="draftStatusText" class="proc-draft-status">Draft otomatis aktif</span>
                <button type="button" id="clearDraftBtn" class="btn btn-secondary" style="padding: 0.25rem 0.6rem; font-size: 0.74rem; display: none;" onclick="clearProcurementDraft()">Reset Draft</button>
            </div>
        </div>

        <form id="procurementOfferForm" action="{{ route('procurement.store', $assetRequest) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <h4 class="proc-section-heading">Informasi Vendor</h4>
            <div class="form-row">
                <div class="form-group">
                    <label>Nama Vendor / Supplier <span style="color: #dc2626;">*</span></label>
                    <input type="text" name="vendor_name" class="form-control draft-field" required value="{{ old('vendor_name') }}">
                </div>
                <div class="form-group">
                    <label>Nama Kontak (PIC)</label>
                    <input type="text" name="vendor_contact" class="form-control draft-field" value="{{ old('vendor_contact') }}">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Email Vendor</label>
                    <input type="email" name="vendor_email" class="form-control draft-field" value="{{ old('vendor_email') }}">
                </div>
                <div class="form-group">
                    <label>Telepon Vendor</label>
                    <input type="text" name="vendor_phone" class="form-control draft-field" value="{{ old('vendor_phone') }}">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Nomor Surat Penawaran</label>
                    <input type="text" name="offer_number" class="form-control draft-field" value="{{ old('offer_number') }}">
                </div>
                <div class="form-group">
                    <label>Tanggal Penawaran <span style="color: #dc2626;">*</span></label>
                    <input type="date" name="offer_date" class="form-control draft-field" required value="{{ old('offer_date', date('Y-m-d')) }}">
                </div>
                <div class="form-group">
                    <label>Berlaku Sampai</label>
                    <input type="date" name="valid_until" class="form-control draft-field" value="{{ old('valid_until') }}">
                </div>
            </div>

            <h4 class="proc-section-heading" style="margin-top: 1.5rem;">Rincian Harga Barang Disetujui</h4>
            <div class="table-wrapper proc-desktop-items-table">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama Barang</th>
                            <th style="width: 110px;">Qty</th>
                            <th>Harga Satuan (Rp) <span style="color: #dc2626;">*</span></th>
                            <th>Diskon (Rp)</th>
                            <th>Pajak (Rp)</th>
                            <th style="width: 150px;">Subtotal (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($assetRequest->items->where('approval_status', 'approved') as $item)
                        <tr>
                            <td><strong>{{ $item->item_name }}</strong></td>
                            <td>{{ $item->quantity }} {{ $item->unit }}</td>
                            <td>
                                <input type="number" name="items[{{ $item->id }}][unit_price]" class="form-control calc-price draft-field" data-qty="{{ $item->quantity }}" data-id="{{ $item->id }}" required min="0">
                            </td>
                            <td>
                                <input type="number" name="items[{{ $item->id }}][discount]" class="form-control calc-price draft-field" data-qty="{{ $item->quantity }}" data-id="{{ $item->id }}" min="0" value="0">
                            </td>
                            <td>
                                <input type="number" name="items[{{ $item->id }}][tax]" class="form-control calc-price draft-field" data-qty="{{ $item->quantity }}" data-id="{{ $item->id }}" min="0" value="0">
                            </td>
                            <td>
                                <strong id="subtotal-{{ $item->id }}">Rp 0</strong>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Tampilan Input Rincian Harga di Mobile --}}
            <div class="proc-mobile-item-inputs">
                @foreach($assetRequest->items->where('approval_status', 'approved') as $item)
                <div class="proc-m-input-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.5rem;">
                        <strong style="font-size: 0.88rem;">{{ $item->item_name }}</strong>
                        <span style="font-size: 0.76rem; font-weight: 700; color: var(--text-secondary);">{{ $item->quantity }} {{ $item->unit }}</span>
                    </div>
                    <div class="proc-m-input-grid">
                        <div class="full">
                            <label style="font-size: 0.75rem;">Harga Satuan (Rp) *</label>
                            <input type="number" class="form-control mobile-sync-input" data-target="items[{{ $item->id }}][unit_price]" min="0" placeholder="0">
                        </div>
                        <div>
                            <label style="font-size: 0.75rem;">Diskon (Rp)</label>
                            <input type="number" class="form-control mobile-sync-input" data-target="items[{{ $item->id }}][discount]" min="0" value="0">
                        </div>
                        <div>
                            <label style="font-size: 0.75rem;">Pajak (Rp)</label>
                            <input type="number" class="form-control mobile-sync-input" data-target="items[{{ $item->id }}][tax]" min="0" value="0">
                        </div>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 0.4rem; border-top: 1px dashed var(--border-color, #cbd5e1); font-size: 0.82rem;">
                        <span style="color: var(--text-secondary);">Subtotal Item:</span>
                        <strong id="m-subtotal-{{ $item->id }}">Rp 0</strong>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="form-row" style="margin-top: 1.25rem;">
                <div class="form-group">
                    <label>Pajak Keseluruhan (Rp)</label>
                    <input type="number" id="globalTaxInput" name="tax_amount" class="form-control draft-field" min="0" value="{{ old('tax_amount', 0) }}">
                </div>
                <div class="form-group">
                    <label>Ongkos Kirim (Rp)</label>
                    <input type="number" id="globalShipInput" name="shipping_cost" class="form-control draft-field" min="0" value="{{ old('shipping_cost', 0) }}">
                </div>
            </div>

            <div class="proc-grand-box">
                <span style="font-weight: 700; font-size: 0.88rem; color: #1d4ed8;">ESTIMASI TOTAL PENAWARAN VENDOR</span>
                <strong id="grandOfferTotal" style="font-size: 1.15rem; color: #1d4ed8;">Rp 0</strong>
            </div>

            <div class="form-group" style="margin-top: 1.25rem;">
                <label>Upload Dokumen Penawaran (PDF/Gambar)</label>
                <input type="file" name="quotation_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
            </div>

            <div class="form-group">
                <label>Catatan Tambahan</label>
                <textarea name="notes" class="form-control draft-field" rows="3">{{ old('notes') }}</textarea>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.65rem; margin-top: 1.5rem;">
                <a href="{{ route('procurement.index', $assetRequest) }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Penawaran</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const DRAFT_KEY = @json('sinadas_procurement_draft_v2_' . $assetRequest->id . '__u' . auth()->id() . '_' . \Illuminate\Support\Str::slug((string) auth()->user()->level));
const formEl = document.getElementById('procurementOfferForm');
const statusTextEl = document.getElementById('draftStatusText');
const clearBtnEl = document.getElementById('clearDraftBtn');
let saveTimer = null;

function recalculateOfferTotals() {
    let itemsSum = 0;
    const itemIds = new Set();
    document.querySelectorAll('.calc-price').forEach(inp => itemIds.add(inp.dataset.id));

    itemIds.forEach(id => {
        const unitInp = document.querySelector(`input[name="items[${id}][unit_price]"]`);
        const discInp = document.querySelector(`input[name="items[${id}][discount]"]`);
        const taxInp = document.querySelector(`input[name="items[${id}][tax]"]`);
        if (!unitInp) return;

        const qty = parseInt(unitInp.dataset.qty, 10) || 0;
        const unitPrice = parseFloat(unitInp.value) || 0;
        const discount = parseFloat(discInp?.value) || 0;
        const tax = parseFloat(taxInp?.value) || 0;
        const subtotal = Math.max(0, (unitPrice * qty) - discount + tax);
        itemsSum += subtotal;

        const formatted = 'Rp ' + subtotal.toLocaleString('id-ID');
        const deskSub = document.getElementById(`subtotal-${id}`);
        const mobSub = document.getElementById(`m-subtotal-${id}`);
        if (deskSub) deskSub.innerText = formatted;
        if (mobSub) mobSub.innerText = formatted;
    });

    const globalTax = parseFloat(document.getElementById('globalTaxInput')?.value) || 0;
    const globalShip = parseFloat(document.getElementById('globalShipInput')?.value) || 0;
    const grand = itemsSum + globalTax + globalShip;
    const grandEl = document.getElementById('grandOfferTotal');
    if (grandEl) grandEl.innerText = 'Rp ' + grand.toLocaleString('id-ID');
}

function syncMobileInputsFromDesktop() {
    document.querySelectorAll('.mobile-sync-input').forEach(mInp => {
        const target = document.querySelector(`input[name="${mInp.dataset.target}"]`);
        if (target) mInp.value = target.value;
    });
}

function saveProcurementDraft() {
    const data = {};
    document.querySelectorAll('.draft-field').forEach(el => {
        if (el.name) data[el.name] = el.value;
    });
    try {
        localStorage.setItem(DRAFT_KEY, JSON.stringify(data));
        const now = new Date();
        const hh = String(now.getHours()).padStart(2, '0');
        const mm = String(now.getMinutes()).padStart(2, '0');
        if (statusTextEl) statusTextEl.textContent = `Draft tersimpan otomatis (${hh}:${mm})`;
        if (clearBtnEl) clearBtnEl.style.display = 'inline-flex';
    } catch (e) {}
}

function restoreProcurementDraft() {
    try {
        const raw = localStorage.getItem(DRAFT_KEY);
        if (!raw) return;
        const data = JSON.parse(raw);
        let restored = false;
        Object.entries(data).forEach(([name, val]) => {
            const el = document.querySelector(`[name="${name}"]`);
            if (el && val !== null && val !== undefined && val !== '') {
                el.value = val;
                restored = true;
            }
        });
        if (restored) {
            syncMobileInputsFromDesktop();
            recalculateOfferTotals();
            if (statusTextEl) statusTextEl.textContent = 'Draft sebelumnya dipulihkan';
            if (clearBtnEl) clearBtnEl.style.display = 'inline-flex';
        }
    } catch (e) {}
}

window.clearProcurementDraft = function () {
    if (!confirm('Hapus draft yang tersimpan dan kosongkan form?')) return;
    localStorage.removeItem(DRAFT_KEY);
    formEl.reset();
    syncMobileInputsFromDesktop();
    recalculateOfferTotals();
    if (statusTextEl) statusTextEl.textContent = 'Draft dihapus';
    if (clearBtnEl) clearBtnEl.style.display = 'none';
};

document.querySelectorAll('.draft-field').forEach(el => {
    el.addEventListener('input', () => {
        syncMobileInputsFromDesktop();
        recalculateOfferTotals();
        clearTimeout(saveTimer);
        saveTimer = setTimeout(saveProcurementDraft, 400);
    });
});

document.querySelectorAll('.mobile-sync-input').forEach(mInp => {
    mInp.addEventListener('input', () => {
        const target = document.querySelector(`input[name="${mInp.dataset.target}"]`);
        if (target) {
            target.value = mInp.value;
            recalculateOfferTotals();
            clearTimeout(saveTimer);
            saveTimer = setTimeout(saveProcurementDraft, 400);
        }
    });
});

formEl.addEventListener('submit', () => {
    localStorage.removeItem(DRAFT_KEY);
});

document.addEventListener('DOMContentLoaded', () => {
    restoreProcurementDraft();
    recalculateOfferTotals();
});
</script>
@endpush
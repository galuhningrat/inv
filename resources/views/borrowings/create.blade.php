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
    @media (max-width: 768px) {
        .brw-form-card {
            padding: 1rem 1rem 4.25rem;
        }
        .brw-form-header {
            flex-direction: column;
            align-items: stretch !important;
            gap: 0.6rem;
        }
        .brw-form-header .btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="data-table-container brw-form-card">
    <div class="table-header brw-form-header">
        <h3>Data Pemohon &amp; Kegiatan</h3>
        <a class="btn btn-secondary" href="{{ route('borrowings.index') }}">&larr; Kembali</a>
    </div>

    <form method="POST" action="{{ route('borrowings.store') }}">
        @csrf

        @if ($errors->any())
            <div style="background: #fee2e2; border: 1px solid #f87171; border-radius: 8px; padding: 0.85rem 1rem; margin-bottom: 1rem; color: #991b1b; font-size: 0.85rem;">
                <strong>Mohon periksa kembali isian form:</strong>
                <ul style="margin: 0.4rem 0 0; padding-left: 1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-row">
            <div class="form-group">
                <label>Nama Unit / Organisasi <span style="color: #dc2626;">*</span></label>
                <input type="text" class="form-control" name="organization_name" placeholder="Contoh: Program Studi Teknik Informatika / BEM STTI" required value="{{ old('organization_name', auth()->user()->unit?->name) }}">
                @error('organization_name')<small class="error-message">{{ $message }}</small>@enderror
            </div>
            <div class="form-group">
                <label>Nama Peminjam <span style="color: #dc2626;">*</span></label>
                <input type="text" class="form-control" name="borrower_name" placeholder="Nama lengkap peminjam" required value="{{ old('borrower_name', auth()->user()->name) }}">
            </div>
            <div class="form-group">
                <label>No. HP / WhatsApp <span style="color: #dc2626;">*</span></label>
                <input type="tel" class="form-control" name="borrower_phone" placeholder="Contoh: 081234567890" required value="{{ old('borrower_phone') }}">
            </div>
            <div class="form-group">
                <label>Lokasi Penggunaan <span style="color: #dc2626;">*</span></label>
                <input type="text" class="form-control" name="usage_location" placeholder="Contoh: Aula STTI / Lab Komputer 1" required value="{{ old('usage_location') }}">
            </div>
            <div class="form-group">
                <label>Tanggal Pinjam <span style="color: #dc2626;">*</span></label>
                <input type="date" id="brw_borrow_date" min="2020-01-01" max="2099-12-31" class="form-control" name="borrow_date" required value="{{ old('borrow_date', now('Asia/Jakarta')->toDateString()) }}">
            </div>
            <div class="form-group">
                <label>Tanggal Kembali <span style="color: #dc2626;">*</span></label>
                <input type="date" id="brw_return_date" min="2020-01-01" max="2099-12-31" class="form-control" name="return_date" required value="{{ old('return_date', now('Asia/Jakarta')->addWeek()->toDateString()) }}">
            </div>
            <div class="form-group">
                <label>Kategori Peminjam <span style="color: #dc2626;">*</span></label>
                <select class="form-control" name="borrower_role" required>
                    <option value="">Pilih Kategori</option>
                    @foreach(['Dosen', 'Mahasiswa', 'Staff', 'Karyawan'] as $role)
                        <option value="{{ $role }}" @selected(old('borrower_role', auth()->user()->level) === $role)>{{ $role }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Keperluan / Kegiatan <span style="color: #dc2626;">*</span></label>
            <textarea class="form-control" name="purpose" rows="2" placeholder="Jelaskan kegiatan atau keperluan peminjaman aset ini..." required>{{ old('purpose') }}</textarea>
        </div>

        <h3 style="margin-top: 1.25rem; margin-bottom: 0.5rem;">Daftar Aset yang Dipinjam</h3>

        <template id="brwAssetOptionsTemplate">
            <option value="">Pilih aset yang tersedia...</option>
            @foreach($availableAssets as $asset)
                <option value="{{ $asset->id }}">{{ $asset->batch?->name ?? $asset->name }} - {{ $asset->asset_id }} ({{ $asset->unit?->name ?? 'Tanpa unit' }})</option>
            @endforeach
        </template>

        <div id="items">
            <div class="borrowing-item brw-item-card">
                <div class="brw-item-top">
                    <span class="brw-item-badge">Aset #1</span>
                    <button type="button" class="btn btn-danger remove-item brw-remove-btn" style="display: none;" aria-label="Hapus item">Hapus</button>
                </div>
                <div class="form-row">
                    <div class="form-group" style="flex: 3;">
                        <label>Nama Aset / Kode / Unit <span style="color: #dc2626;">*</span></label>
                        <select class="form-control" name="items[0][asset_id]" required>
                            <option value="">Pilih aset yang tersedia...</option>
                            @foreach($availableAssets as $asset)
                                <option value="{{ $asset->id }}" @selected(old('items.0.asset_id') == $asset->id)>
                                    {{ $asset->batch?->name ?? $asset->name }} - {{ $asset->asset_id }} ({{ $asset->unit?->name ?? 'Tanpa unit' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <input type="hidden" name="items[0][quantity]" value="1">
                    <div class="form-group">
                        <label>Satuan</label>
                        <input type="text" class="form-control" name="items[0][unit]" value="{{ old('items.0.unit', 'unit') }}" required>
                    </div>
                    <div class="form-group" style="flex: 2;">
                        <label>Keterangan</label>
                        <input type="text" class="form-control" name="items[0][note]" value="{{ old('items.0.note') }}" placeholder="Kelengkapan tambahan / kondisi khusus (opsional)">
                    </div>
                </div>
            </div>
        </div>

        <button type="button" id="add-item" class="btn btn-secondary" style="margin-top: 0.25rem;">+ Tambah Aset</button>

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
    let n = 1;
    const root = document.getElementById('items');
    const optionsHtml = document.getElementById('brwAssetOptionsTemplate').innerHTML;
    const borrowDate = document.getElementById('brw_borrow_date');
    const returnDate = document.getElementById('brw_return_date');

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

    document.getElementById('add-item').addEventListener('click', () => {
        const idx = n;
        const card = document.createElement('div');
        card.className = 'borrowing-item brw-item-card';
        card.innerHTML = `
            <div class="brw-item-top">
                <span class="brw-item-badge">Aset #${idx + 1}</span>
                <button type="button" class="btn btn-danger remove-item brw-remove-btn" aria-label="Hapus item">Hapus</button>
            </div>
            <div class="form-row">
                <div class="form-group" style="flex: 3;">
                    <label>Nama Aset / Kode / Unit <span style="color: #dc2626;">*</span></label>
                    <select class="form-control" name="items[${idx}][asset_id]" required>
                        ${optionsHtml}
                    </select>
                </div>
                <input type="hidden" name="items[${idx}][quantity]" value="1">
                <div class="form-group">
                    <label>Satuan</label>
                    <input type="text" class="form-control" name="items[${idx}][unit]" value="unit" required>
                </div>
                <div class="form-group" style="flex: 2;">
                    <label>Keterangan</label>
                    <input type="text" class="form-control" name="items[${idx}][note]" placeholder="Kelengkapan tambahan / kondisi khusus (opsional)">
                </div>
            </div>
        `;
        root.appendChild(card);
        n++;
        syncItemBadges();
    });

    root.addEventListener('click', (e) => {
        const rm = e.target.closest('.remove-item');
        if (rm && root.querySelectorAll('.borrowing-item').length > 1) {
            rm.closest('.borrowing-item').remove();
            syncItemBadges();
        }
    });
    syncItemBadges();
})();
</script>
@endpush
@extends('layouts.app')

@section('title', 'Catat Pemeliharaan')
@section('page-title', 'Catat Pemeliharaan')

@push('styles')
<style>
    .mnt-form-body {
        padding: 1.5rem 1.75rem;
    }
    .mnt-guide-box {
        background: rgba(37, 99, 235, 0.06);
        border: 1px solid rgba(37, 99, 235, 0.24);
        border-radius: 12px;
        padding: 1rem 1.2rem;
        margin-bottom: 1.35rem;
        font-size: 0.85rem;
        line-height: 1.5;
        color: var(--text-primary);
    }
    .mnt-guide-grid {
        display: grid;
        grid-template-columns: 1.35fr 1fr;
        gap: 0.85rem;
        margin-top: 0.7rem;
        padding-top: 0.7rem;
        border-top: 1px dashed rgba(37, 99, 235, 0.25);
        font-size: 0.81rem;
    }
    .mnt-guide-pill {
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #cbd5e1);
        border-radius: 9px;
        padding: 0.75rem 0.9rem;
        line-height: 1.45;
    }
    .mnt-guide-btn {
        padding: 0.34rem 0.75rem;
        font-size: 0.78rem;
        border-radius: 7px;
    }
    .mnt-form-body .form-group label {
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 0.35rem;
    }
    .mnt-form-body .form-control {
        font-size: 0.88rem;
        min-height: 40px;
    }
    .mnt-helper-text {
        display: block;
        margin-top: 0.3rem;
        color: var(--text-secondary);
        font-size: 0.76rem;
        line-height: 1.35;
    }
    .mnt-footer-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.65rem;
        margin-top: 1.25rem;
        padding-top: 1rem;
        border-top: 1px solid var(--border-color);
    }
    .mnt-asset-combo {
        position: relative;
        width: 100%;
    }
    .mnt-combo-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .mnt-combo-input {
        padding-right: 2.3rem !important;
    }
    .mnt-combo-clear {
        position: absolute;
        right: 0.55rem;
        top: 50%;
        transform: translateY(-50%);
        width: 24px;
        height: 24px;
        border: none;
        border-radius: 50%;
        background: var(--light-bg, #e2e8f0);
        color: var(--text-secondary, #475569);
        font-size: 0.9rem;
        font-weight: 700;
        cursor: pointer;
        display: none;
        align-items: center;
        justify-content: center;
    }
    .mnt-combo-clear.is-visible {
        display: inline-flex;
    }
    .mnt-combo-dropdown {
        position: absolute;
        left: 0;
        right: 0;
        top: calc(100% + 4px);
        max-height: 280px;
        overflow-y: auto;
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #cbd5e1);
        border-radius: 10px;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.16);
        z-index: 9995;
        display: none;
    }
    .mnt-combo-dropdown.is-open {
        display: block;
    }
    .mnt-combo-meta {
        padding: 0.42rem 0.75rem;
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--text-secondary, #64748b);
        background: var(--light-bg, #f8fafc);
        border-bottom: 1px solid var(--border-color, #e2e8f0);
        position: sticky;
        top: 0;
    }
    .mnt-combo-opt {
        padding: 0.58rem 0.8rem;
        cursor: pointer;
        border-bottom: 1px solid var(--border-color, #f1f5f9);
    }
    .mnt-combo-opt:last-child {
        border-bottom: none;
    }
    .mnt-combo-opt:hover,
    .mnt-combo-opt.is-highlighted {
        background: rgba(37, 99, 235, 0.09);
    }
    .mnt-combo-opt.is-selected {
        background: rgba(37, 99, 235, 0.14);
    }
    .mnt-combo-opt-title {
        font-size: 0.84rem;
        font-weight: 700;
        color: var(--text-primary);
    }
    .mnt-combo-opt-code {
        color: var(--primary-color, #2563eb);
        font-variant-numeric: tabular-nums;
    }
    .mnt-combo-opt-sub {
        font-size: 0.74rem;
        color: var(--text-secondary, #64748b);
        margin-top: 0.15rem;
    }

    @media (max-width: 768px) {
        .mnt-create-header {
            flex-direction: column;
            align-items: stretch !important;
            gap: 0.6rem;
            padding: 0.9rem 1rem !important;
        }
        .mnt-create-header .table-title {
            display: none;
        }
        .mnt-create-header .btn {
            width: 100%;
            justify-content: center;
            min-height: 38px;
            font-size: 0.82rem;
        }
        .mnt-form-body {
            padding: 0.95rem 1rem 4.25rem;
        }
        .mnt-guide-box {
            padding: 0.85rem 0.95rem;
            font-size: 0.8rem;
            margin-bottom: 1.1rem;
        }
        .mnt-guide-grid {
            grid-template-columns: 1fr;
            gap: 0.65rem;
        }
        .mnt-guide-pill {
            padding: 0.65rem 0.8rem;
            font-size: 0.78rem;
        }
        .mnt-guide-btn {
            width: 100%;
            justify-content: center;
            min-height: 36px;
        }
        .mnt-form-body .form-group {
            margin-bottom: 0.8rem;
        }
        .mnt-form-body .form-group label {
            font-size: 0.82rem;
        }
        .mnt-form-body .form-control {
            font-size: 0.85rem;
            min-height: 40px;
        }
        .mnt-helper-text {
            font-size: 0.73rem;
        }
        .mnt-footer-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.55rem;
        }
        .mnt-footer-actions .btn {
            width: 100%;
            justify-content: center;
            min-height: 40px;
            font-size: 0.84rem;
        }
    }
</style>
@endpush

@section('content')
<div class="data-table-container">
    <div class="table-header mnt-create-header">
        <div class="sinadas-title-with-back">
            <x-back-button :href="route('maintenances.index')" title="Kembali" />
            <h3 class="table-title">Catat Pemeliharaan</h3>
        </div>
        
    </div>
    <div class="mnt-form-body">

        {{-- Panduan Perbedaan Tiket Pemeliharaan vs Pengajuan Jasa --}}
        <div class="mnt-guide-box">
            <div>
                <strong>Info Alur Laporan:</strong> Setelah dikirim, laporanmu masuk dengan status <strong>"Menunggu Verifikasi"</strong> dan akan dicek dulu oleh Kalab, PJ Sarpras, atau Admin sebelum ditangani Tim Pemeliharaan.
            </div>
            <div class="mnt-guide-grid">
                <div class="mnt-guide-pill">
                    <strong style="color: var(--primary-color);">Kapan pakai form ini?</strong><br>
                    Pakai form ini kalau mau lapor aset rusak, minta pengecekan teknisi kampus, perawatan rutin, atau lapor insiden darurat.
                </div>
                <div class="mnt-guide-pill" style="display: flex; flex-direction: column; justify-content: space-between; gap: 0.5rem;">
                    <div>
                        <strong style="color: #7c3aed;">Butuh persetujuan anggaran vendor?</strong><br>
                        Kalau perbaikannya butuh anggaran vendor dan persetujuan Rektor dulu, pakainya menu Pengajuan Jasa ya.
                    </div>
                    @can('create', App\Models\AssetRequest::class)
                        <div>
                            <a href="{{ route('requests.create-service', ['category' => 'pemeliharaan']) }}" class="btn btn-secondary mnt-guide-btn">
                                Buka Pengajuan Jasa Pemeliharaan
                            </a>
                        </div>
                    @endcan
                </div>
            </div>
        </div>

        <form action="{{ route('maintenances.store') }}" method="POST">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label for="mnt_asset_search">Pilih Aset <span style="color: #dc2626;">*</span></label>

                    <div class="mnt-asset-combo" id="mntAssetCombo">
                        <div class="mnt-combo-wrap">
                            <input
                                id="mnt_asset_search"
                                type="text"
                                class="form-control mnt-combo-input @error('asset_id') error @enderror"
                                placeholder="Ketik kode aset, nama barang, tipe, atau lokasi..."
                                autocomplete="off"
                            >
                            <button type="button" class="mnt-combo-clear" id="mntComboClear" title="Hapus pilihan">&times;</button>
                        </div>
                        <div class="mnt-combo-dropdown" id="mntComboDropdown"></div>

                        <select id="asset_id" name="asset_id" required tabindex="-1" aria-hidden="true"
                            style="position: absolute; width: 1px; height: 1px; opacity: 0; pointer-events: none;">
                            <option value="">Pilih Aset</option>
                            @foreach($assets as $typeName => $assetList)
                            <optgroup label="{{ $typeName }}">
                                @foreach($assetList as $asset)
                                <option value="{{ $asset->id }}"
                                    data-code="{{ $asset->asset_id }}"
                                    data-name="{{ $asset->batch->name ?? $asset->name ?? '-' }}"
                                    data-type="{{ $typeName }}"
                                    data-location="{{ $asset->location_detail ?? $asset->location ?? '-' }}"
                                    {{ (string) (old('asset_id') ?? $preselectedAssetId) === (string) $asset->id ? 'selected' : '' }}>
                                    {{ $asset->batch->name ?? '-' }} (ID: {{ $asset->asset_id }})
                                </option>
                                @endforeach
                            </optgroup>
                            @endforeach
                        </select>
                    </div>
                    <small class="mnt-helper-text">Ketik kode atau nama asetnya (bebas urutan, misal: TI 0849 atau Laptop), lalu pilih dari daftar.</small>
                    @error('asset_id')
                    <div class="error-message" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="type">Jenis Pemeliharaan <span style="color: #dc2626;">*</span></label>
                    <select id="type" name="type" class="form-control @error('type') error @enderror" required>
                        <option value="">Pilih Jenis</option>
                        @foreach($maintenanceTypes as $mType)
                        <option value="{{ $mType }}" {{ old('type') === $mType ? 'selected' : '' }}>{{ $mType }}</option>
                        @endforeach
                    </select>
                    @error('type')
                    <div class="error-message" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="maintenance_date">Tanggal Laporan <span style="color: #dc2626;">*</span></label>
                    <input type="date" id="maintenance_date" name="maintenance_date"
                        min="2020-01-01" max="2099-12-31"
                        class="form-control @error('maintenance_date') error @enderror"
                        value="{{ old('maintenance_date', date('Y-m-d')) }}" required>
                    @error('maintenance_date')
                    <div class="error-message" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="technician">Nama Pelapor</label>
                    <input type="text" id="technician" name="technician" class="form-control @error('technician') error @enderror"
                        value="{{ old('technician', auth()->user()->name ?? '') }}">
                    @error('technician')
                    <div class="error-message" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi Kerusakan / Keluhan <span style="color: #dc2626;">*</span></label>
                <textarea id="description" name="description" class="form-control @error('description') error @enderror" rows="4" required>{{ old('description') }}</textarea>
                @error('description')
                <div class="error-message" style="display: block;">{{ $message }}</div>
                @enderror
            </div>

            <div id="emergency-fields" style="display: none; border: 1px solid var(--border-color); border-radius: 10px; padding: 1rem 1.25rem; margin-bottom: 1.25rem; background: var(--light-bg);">
                <h4 style="margin: 0 0 0.85rem;">Data Insiden Emergency</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label for="incident_detected_at">Waktu Deteksi <span style="color: #dc2626;">*</span></label>
                        <input type="datetime-local" id="incident_detected_at" name="incident[detected_at]" class="form-control" value="{{ old('incident.detected_at') }}">
                    </div>
                    <div class="form-group">
                        <label for="incident_location">Lokasi Kejadian</label>
                        <input type="text" id="incident_location" name="incident[location]" class="form-control" value="{{ old('incident.location') }}">
                    </div>
                    <div class="form-group">
                        <label for="incident_urgency">Urgensi <span style="color: #dc2626;">*</span></label>
                        <select id="incident_urgency" name="incident[urgency]" class="form-control">
                            <option value="Sedang" {{ old('incident.urgency') === 'Sedang' ? 'selected' : '' }}>Sedang</option>
                            <option value="Rendah" {{ old('incident.urgency') === 'Rendah' ? 'selected' : '' }}>Rendah</option>
                            <option value="Tinggi" {{ old('incident.urgency') === 'Tinggi' ? 'selected' : '' }}>Tinggi</option>
                            <option value="Kritis" {{ old('incident.urgency') === 'Kritis' ? 'selected' : '' }}>Kritis</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="incident_chronology">Kronologi Insiden <span style="color: #dc2626;">*</span></label>
                    <textarea id="incident_chronology" name="incident[chronology]" class="form-control" rows="3">{{ old('incident.chronology') }}</textarea>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="incident_operational_impact">Kondisi dan Dampak Operasional</label>
                    <textarea id="incident_operational_impact" name="incident[operational_impact]" class="form-control" rows="2">{{ old('incident.operational_impact') }}</textarea>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.65rem;">
                <a href="{{ route('maintenances.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Kirim Laporan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const maintenanceType = document.getElementById('type');
const emergencyFields = document.getElementById('emergency-fields');
const updateEmergencyFields = () => {
    const isEmergency = maintenanceType.value === 'Emergensi';
    emergencyFields.style.display = isEmergency ? 'block' : 'none';
    emergencyFields.querySelectorAll('input,textarea,select').forEach(field => {
        field.required = isEmergency && ['incident[detected_at]','incident[chronology]','incident[urgency]'].includes(field.name);
    });
};
maintenanceType.addEventListener('change', updateEmergencyFields);
updateEmergencyFields();

// ==================== SEARCHABLE ASSET COMBOBOX ====================
(function () {
    const combo = document.getElementById('mntAssetCombo');
    const selectEl = document.getElementById('asset_id');
    const searchInp = document.getElementById('mnt_asset_search');
    const dropdown = document.getElementById('mntComboDropdown');
    const clearBtn = document.getElementById('mntComboClear');
    if (!combo || !selectEl || !searchInp || !dropdown) return;

    let highlighted = -1;
    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]));
    }

    const allAssets = Array.from(selectEl.options)
        .filter(o => o.value !== '')
        .map(o => ({
            id: o.value,
            code: o.dataset.code || '',
            name: o.dataset.name || o.textContent.trim(),
            type: o.dataset.type || '-',
            location: o.dataset.location || '-',
            codeLower: (o.dataset.code || '').toLowerCase(),
            nameLower: (o.dataset.name || '').toLowerCase(),
            haystack: `${o.dataset.code || ''} ${o.dataset.name || ''} ${o.dataset.type || ''} ${o.dataset.location || ''}`.toLowerCase()
        }));

    function rankAssets(qRaw, limit = 30) {
        const q = String(qRaw || '').trim().toLowerCase();
        if (!q) return { total: allAssets.length, list: allAssets.slice(0, limit) };
        const tokens = q.split(/\s+/).filter(Boolean);
        const scored = [];
        for (const it of allAssets) {
            if (!tokens.every(t => it.haystack.includes(t))) continue;
            let score = 10;
            if (it.codeLower.startsWith(q)) score += 100;
            else if (it.codeLower.includes(q)) score += 80;
            if (it.nameLower.startsWith(q)) score += 60;
            else if (it.nameLower.includes(q)) score += 40;
            scored.push({ it, score });
        }
        scored.sort((a, b) => b.score - a.score || a.it.codeLower.localeCompare(b.it.codeLower));
        return { total: scored.length, list: scored.slice(0, limit).map(s => s.it) };
    }

    function renderList(q = '') {
        const { total, list } = rankAssets(q, 30);
        highlighted = list.length > 0 ? 0 : -1;
        if (list.length === 0) {
            dropdown.innerHTML = `<div style="padding: 0.9rem; text-align: center; font-size: 0.82rem; color: var(--text-secondary);">Tidak ada aset yang cocok dengan "${esc(q)}".</div>`;
        } else {
            const meta = q.trim()
                ? `Menampilkan ${list.length} dari ${total} aset cocok`
                : `Menampilkan ${list.length} dari ${total} total aset`;
            dropdown.innerHTML = `<div class="mnt-combo-meta">${meta}</div>` + list.map((it, idx) => `
                <div class="mnt-combo-opt ${it.id === selectEl.value ? 'is-selected' : ''} ${idx === 0 ? 'is-highlighted' : ''}" data-id="${esc(it.id)}">
                    <div class="mnt-combo-opt-title"><span class="mnt-combo-opt-code">${esc(it.code)}</span> - ${esc(it.name)}</div>
                    <div class="mnt-combo-opt-sub">Tipe: ${esc(it.type)} | Lokasi: ${esc(it.location)}</div>
                </div>
            `).join('');
        }
        dropdown.classList.add('is-open');
    }

    function pickAsset(id) {
        selectEl.value = id;
        const found = allAssets.find(a => a.id === String(id));
        if (found) {
            searchInp.value = `${found.code} - ${found.name}`;
            clearBtn.classList.add('is-visible');
        } else {
            searchInp.value = '';
            clearBtn.classList.remove('is-visible');
        }
        dropdown.classList.remove('is-open');
    }

    searchInp.addEventListener('focus', () => renderList(selectEl.value ? '' : searchInp.value));
    searchInp.addEventListener('input', () => {
        if (selectEl.value) selectEl.value = '';
        clearBtn.classList.toggle('is-visible', searchInp.value.trim().length > 0);
        renderList(searchInp.value);
    });
    searchInp.addEventListener('keydown', (e) => {
        if (!dropdown.classList.contains('is-open')) return;
        const opts = Array.from(dropdown.querySelectorAll('.mnt-combo-opt'));
        if (e.key === 'Escape') { dropdown.classList.remove('is-open'); return; }
        if (!opts.length) return;
        if (e.key === 'ArrowDown') { e.preventDefault(); highlighted = (highlighted + 1) % opts.length; }
        else if (e.key === 'ArrowUp') { e.preventDefault(); highlighted = (highlighted - 1 + opts.length) % opts.length; }
        else if (e.key === 'Enter') { e.preventDefault(); pickAsset((opts[highlighted] || opts[0]).dataset.id); return; }
        else return;
        opts.forEach((el, i) => el.classList.toggle('is-highlighted', i === highlighted));
        opts[highlighted]?.scrollIntoView({ block: 'nearest' });
    });
    dropdown.addEventListener('click', (e) => {
        const opt = e.target.closest('.mnt-combo-opt');
        if (opt) pickAsset(opt.dataset.id);
    });
    clearBtn.addEventListener('click', () => {
        pickAsset('');
        searchInp.focus();
    });
    document.addEventListener('click', (e) => {
        if (!combo.contains(e.target)) dropdown.classList.remove('is-open');
    });
    if (selectEl.value) pickAsset(selectEl.value);
})();
</script>
@endpush
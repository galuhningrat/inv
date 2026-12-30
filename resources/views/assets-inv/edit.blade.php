@extends('layouts.app')

@section('title', 'Edit Unit Aset')
@section('page-title', 'Edit Unit Aset')

@push('styles')
<style>
    .ae-shell {
        max-width: 960px;
        margin: 0 auto;
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }
    body.dark-mode .ae-shell {
        background: #1e293b;
        border-color: #334155;
    }
    .ae-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid var(--border-color, #e2e8f0);
        background: var(--card-bg, #ffffff);
    }
    body.dark-mode .ae-topbar {
        background: #1e293b;
        border-bottom-color: #334155;
    }
    .ae-topbar-title {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .ae-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        min-height: 36px;
        padding: 0.4rem 0.85rem;
        border-radius: 9px;
        font-size: 0.82rem;
        font-weight: 600;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .ae-body {
        padding: 1.5rem;
    }
    .ae-batch-box {
        background: rgba(37, 99, 235, 0.06);
        border: 1px solid rgba(37, 99, 235, 0.22);
        border-left: 4px solid var(--primary-color, #2563eb);
        padding: 1.05rem 1.25rem;
        border-radius: 12px;
        margin-bottom: 1.4rem;
    }
    .ae-batch-box h4 {
        margin: 0 0 0.65rem;
        font-size: 0.92rem;
        font-weight: 800;
        color: var(--primary-color, #2563eb);
    }
    .ae-batch-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.55rem 1rem;
        font-size: 0.86rem;
    }
    .ae-section-title {
        margin: 1.5rem 0 0.9rem;
        padding-bottom: 0.45rem;
        border-bottom: 1px solid var(--border-color, #e2e8f0);
        font-size: 0.98rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    body.dark-mode .ae-section-title {
        border-bottom-color: #334155;
    }
    .ae-body .form-control {
        min-height: 44px;
        padding: 0.58rem 0.88rem;
        border-radius: 10px;
        font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, sans-serif;
        font-size: 0.88rem;
    }
    .ae-file-picker {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        min-height: 46px;
        padding: 0.45rem 0.8rem;
        border: 1.5px dashed var(--border-color, #cbd5e1);
        border-radius: 10px;
        background: var(--light-bg, #f8fafc);
        cursor: pointer;
    }
    body.dark-mode .ae-file-picker {
        background: #0f172a;
        border-color: #334155;
    }
    .ae-file-btn {
        display: inline-flex;
        align-items: center;
        padding: 0.35rem 0.72rem;
        border-radius: 7px;
        background: rgba(37, 99, 235, 0.12);
        color: var(--primary-color, #2563eb);
        font-size: 0.78rem;
        font-weight: 700;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .ae-file-name {
        font-size: 0.82rem;
        color: var(--text-secondary);
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .ae-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.65rem;
        margin-top: 1.65rem;
        padding-top: 1.15rem;
        border-top: 1px solid var(--border-color, #e2e8f0);
    }
    body.dark-mode .ae-actions {
        border-top-color: #334155;
    }
    .ae-actions .btn {
        min-height: 44px;
        padding: 0.55rem 1.25rem;
        border-radius: 10px;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .ae-shell {
            border-radius: 12px;
        }
        .ae-topbar {
            padding: 0.85rem 1rem !important;
            flex-direction: row !important;
            align-items: center !important;
        }
        .ae-topbar-title {
            display: block !important;
            font-size: 0.96rem !important;
        }
        .ae-back-btn {
            width: auto !important;
            padding: 0.34rem 0.7rem !important;
            font-size: 0.76rem !important;
            min-height: 34px !important;
        }
        .ae-body {
            padding: 1rem;
        }
        .ae-batch-grid,
        .ae-body .form-row {
            grid-template-columns: 1fr !important;
        }
        .ae-dynamic-field {
            width: 100% !important;
            padding-right: 0 !important;
        }
        .ae-actions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.55rem;
        }
        .ae-actions .btn {
            width: 100%;
            justify-content: center;
        }
    }
    .ae-dynamic-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.95rem 1.15rem;
        width: 100%;
        box-sizing: border-box;
    }
    .ae-dynamic-field,
    .ae-dynamic-field .form-control,
    .ae-dynamic-field input,
    .ae-dynamic-field select {
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
    }
    @media (max-width: 768px) {
        .ae-dynamic-grid {
            grid-template-columns: 1fr !important;
            gap: 0.85rem !important;
        }
    }
    textarea.auto-grow-input {
        min-height: 44px !important;
        max-height: 180px;
        resize: none;
        overflow-y: hidden;
        line-height: 1.45;
        field-sizing: content;
    }
</style>
@endpush

@section('content')
@php
    $backUrl = route('assets-inv.show', $asset);
@endphp

<div class="ae-shell">
    <div class="ae-topbar">
        <div class="sinadas-title-with-back">
            <x-back-button :href="$backUrl" title="Kembali" />
            <h3 class="ae-topbar-title">Formulir Edit Unit Aset</h3>
        </div>
        
    </div>

    @if ($errors->any())
        <div class="alert alert-error" style="margin: 1rem 1.25rem 0;">
            <ul style="margin: 0; padding-left: 1.25rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="ae-body">
        <form action="{{ route('assets-inv.update', $asset) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Informasi Batch / Model Aset (Hanya Baca) --}}
            <div class="ae-batch-box">
                <h4>Informasi Batch / Model Aset (Hanya Baca)</h4>
                <div class="ae-batch-grid">
                    <div><span style="color: var(--text-secondary); font-size: 0.76rem;">Nama Model</span><br><strong>{{ $asset->batch->name }}</strong></div>
                    <div><span style="color: var(--text-secondary); font-size: 0.76rem;">Merek / Tipe</span><br><strong>{{ trim(($asset->batch->brand ?? '') . ' ' . ($asset->batch->model ?? '')) ?: '-' }}</strong></div>
                    <div><span style="color: var(--text-secondary); font-size: 0.76rem;">Harga Satuan</span><br><strong>{{ $asset->batch->price === null ? 'Terbatas' : 'Rp ' . number_format($asset->batch->price, 0, ',', '.') }}</strong></div>
                    <div><span style="color: var(--text-secondary); font-size: 0.76rem;">Tanggal Pembelian</span><br><strong>{{ $asset->batch->purchase_date ? $asset->batch->purchase_date->format('d F Y') : '-' }}</strong></div>
                </div>
            </div>

            <div class="form-group">
                <label>Label Aset Kampus</label>
                <input type="text" class="form-control" value="{{ $asset->asset_id }}" disabled style="font-weight: 700; background: var(--light-bg);">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="legacy_code">Kode Inventaris Lama / Referensi <small style="font-weight: normal; color: var(--text-secondary);">(opsional)</small></label>
                    <input type="text" id="legacy_code" name="legacy_code" class="form-control"
                        placeholder="Contoh: 2024/TI/DESKTOP/001"
                        value="{{ old('legacy_code', $asset->legacy_code) }}">
                </div>
                <div class="form-group" id="serialNumberGroup">
                    <label for="serial_number">Nomor Seri Pabrik (S/N) <small style="font-weight: normal; color: var(--text-secondary);">(opsional)</small></label>
                    <input type="text" id="serial_number" name="serial_number" class="form-control"
                        placeholder="Kosongkan jika tidak memiliki S/N"
                        value="{{ old('serial_number', $asset->serial_number) }}">
                </div>
                <div class="form-group">
                    <label for="condition">Kondisi <span style="color: #dc2626;">*</span></label>
                    <select id="condition" name="condition" class="form-control" required>
                        <option value="Baik" {{ old('condition', $asset->condition) === 'Baik' ? 'selected' : '' }}>Baik</option>
                        <option value="Rusak Ringan" {{ old('condition', $asset->condition) === 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                        <option value="Rusak Berat" {{ old('condition', $asset->condition) === 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                    </select>
                </div>
            </div>

            {{-- Wadah Field Dinamis Unit --}}
            <div id="dynamicUnitFields" class="ae-dynamic-grid"
                style="display: none; background: var(--light-bg, #f8fafc); border: 1px dashed var(--border-color, #cbd5e1); padding: 1.1rem; border-radius: 12px; margin-bottom: 1.35rem;">
                <h4 style="grid-column: 1 / -1; margin: 0 0 0.35rem; font-size: 0.94rem; font-weight: 800; color: var(--text-primary);">Spesifikasi Tambahan</h4>
            </div>

            <div class="form-group">
                <label for="penanggung_jawab_id">Penanggung Jawab Aset / PIC</label>
                <select id="penanggung_jawab_id" name="penanggung_jawab_id" class="form-control">
                    <option value="">-- Tidak ditentukan --</option>
                    @foreach ($usersByLevel as $level => $usersInLevel)
                        <optgroup label="{{ $level }}">
                            @foreach ($usersInLevel as $u)
                                <option value="{{ $u->id }}" {{ old('penanggung_jawab_id', $asset->penanggung_jawab_id) == $u->id ? 'selected' : '' }}>
                                    {{ $u->name }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>

            <h4 class="ae-section-title">Lokasi Penempatan</h4>
            <div class="form-row">
                <div class="form-group">
                    <label for="kategori">Kategori <span style="color: #dc2626;">*</span></label>
                    <select id="kategori" class="form-control" onchange="updateUnitOptions()" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($units->pluck('category')->unique() as $cat)
                            <option value="{{ $cat }}" {{ $asset->unit && $asset->unit->category === $cat ? 'selected' : '' }}>
                                {{ $cat }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="unit_id">Unit <span style="color: #dc2626;">*</span></label>
                    <select id="unit_id" name="unit_id" class="form-control" onchange="updateLocationOptions()" disabled required>
                        <option value="">-- Pilih Kategori dulu --</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="location_id">Lokasi Spesifik</label>
                    <select id="location_id" name="location_id" class="form-control" disabled>
                        <option value="">-- Pilih Unit dulu --</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="location_detail" id="location_detail_label">Detail Penempatan</label>
                <input type="text" id="location_detail" name="location_detail" class="form-control"
                    value="{{ old('location_detail', $asset->location_detail) }}">
                <small id="location_detail_hint" style="color: var(--text-secondary);">(opsional, mis. "di dalam lemari")</small>
            </div>

            <div class="form-group">
                <label for="image">Gambar Fisik Unit</label>
                <label for="image" class="ae-file-picker">
                    <span class="ae-file-btn">Pilih Foto</span>
                    <span id="aeImageFileName" class="ae-file-name">Belum ada foto baru dipilih</span>
                </label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*" onchange="previewImage(this)" style="display:none;">
                @if ($asset->image)
                    <div style="margin-top: 0.65rem;">
                        <img src="{{ Storage::url($asset->image) }}" alt="Gambar fisik saat ini" style="max-width: 180px; border-radius: 10px; border: 1px solid var(--border-color);">
                        <div style="font-size: 0.76rem; color: var(--text-secondary); margin-top: 0.25rem;">Gambar fisik saat ini</div>
                    </div>
                @endif
                <div id="imagePreview"></div>
            </div>

            <div class="ae-actions">
                <a href="{{ $backUrl }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Update Data Unit</button>
            </div>
        </form>
    </div>
</div>

<script type="application/json" id="unitsData">@json($unitsForJs)</script>
<script>
    window.assetSchemas = @json($schemas ?? []);
    window.currentAssetTypeId = @json($asset->batch->asset_type_id ?? null);
    window.currentUnitData = @json($asset->unit_data ?? (object) []);
</script>
@endsection

@push('scripts')
<script>
const allUnits = JSON.parse(document.getElementById('unitsData')?.textContent || '[]');
const initialUnitId = @json($asset->unit_id);
const initialLocationId = @json($asset->location_id);
    const initialLocationName = @json($asset->location);
const initialCategory = @json($asset->unit->category ?? '');

function updateUnitOptions() {
    const kategori = document.getElementById('kategori').value;
    const unitSelect = document.getElementById('unit_id');
    const locationSelect = document.getElementById('location_id');
    unitSelect.innerHTML = '<option value="">-- Pilih Unit --</option>';
    locationSelect.innerHTML = '<option value="">-- Pilih Unit dulu --</option>';
    locationSelect.disabled = true;

    if (!kategori) {
        unitSelect.disabled = true;
        unitSelect.innerHTML = '<option value="">-- Pilih Kategori dulu --</option>';
        return;
    }

    allUnits.filter(u => u.category === kategori).forEach(u => {
        const opt = document.createElement('option');
        opt.value = u.id;
        opt.textContent = u.name;
        unitSelect.appendChild(opt);
    });
    unitSelect.disabled = false;

    if (initialUnitId) {
        const matchingUnit = allUnits.find(u => u.id === initialUnitId && u.category === kategori);
        if (matchingUnit) {
            unitSelect.value = initialUnitId;
            updateLocationOptions();
        }
    }
}

function updateLocationOptions() {
    const unitId = parseInt(document.getElementById('unit_id').value, 10);
    const locationSelect = document.getElementById('location_id');
    const locationDetail = document.getElementById('location_detail');
    const detailLabel = document.getElementById('location_detail_label');
    const hint = document.getElementById('location_detail_hint');
    locationSelect.innerHTML = '<option value="">-- Pilih Lokasi --</option>';

    if (!unitId) {
        locationSelect.disabled = true;
        locationSelect.required = false;
        return;
    }

    const unit = allUnits.find(u => u.id === unitId);
    if (!unit || !Array.isArray(unit.locations) || unit.locations.length === 0) {
        locationSelect.innerHTML = '<option value="">-- Tidak ada lokasi spesifik --</option>';
        locationSelect.disabled = true;
        locationDetail.required = true;
        detailLabel.innerHTML = 'Detail Penempatan *';
        hint.textContent = '(wajib, unit ini belum punya daftar lokasi spesifik)';
    } else {
        unit.locations.forEach(loc => {
            const opt = document.createElement('option');
            opt.value = loc.id;
            opt.textContent = loc.name;
            locationSelect.appendChild(opt);
        });
        locationSelect.disabled = false;
        locationSelect.required = true;
        locationDetail.required = false;
        detailLabel.innerHTML = 'Detail Penempatan';
        hint.textContent = '(opsional, mis. "di dalam lemari")';
        if (initialLocationId) {
            const exists = unit.locations.some(l => l.id === initialLocationId);
            if (exists) {
                locationSelect.value = initialLocationId;
            }
        }
    }
}

function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    const nameLabel = document.getElementById('aeImageFileName');
    if (input.files && input.files[0]) {
        if (nameLabel) nameLabel.textContent = input.files[0].name;
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" style="max-width: 180px; border-radius: 10px; margin-top: 0.75rem; border: 1px solid var(--border-color);">`;
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        if (nameLabel) nameLabel.textContent = 'Belum ada foto baru dipilih';
        preview.innerHTML = '';
    }
}

function renderDynamicUnitFields() {
    const schemas = window.assetSchemas || {};
    const schema = schemas[window.currentAssetTypeId] || {};
    const container = document.getElementById('dynamicUnitFields');
    const serialGroup = document.getElementById('serialNumberGroup');
    const hideSerial = schema.hide_serial_number ?? schema.hide_general ?? false;

    if (hideSerial) {
        serialGroup.style.display = 'none';
        document.getElementById('serial_number').removeAttribute('required');
    } else {
        serialGroup.style.display = 'block';
        document.getElementById('serial_number').removeAttribute('required');
    }

    let hasUnitFields = false;
    for (const [key, field] of Object.entries(schema)) {
        if (!field || typeof field !== 'object' || !field.in_unit) continue;
        hasUnitFields = true;
        const val = (window.currentUnitData && window.currentUnitData[key]) ? window.currentUnitData[key] : '';
        let inputHtml = '';

        if (field.type === 'select' && field.options) {
            let options = '<option value="">-- Pilih --</option>';
            for (const [optVal, optLabel] of Object.entries(field.options)) {
                options += `<option value="${optVal}" ${val == optVal ? 'selected' : ''}>${optLabel}</option>`;
            }
            inputHtml = `<select name="unit_data[${key}]" class="form-control" ${field.required ? 'required' : ''}>${options}</select>`;
        } else if (field.type === 'file') {
            let existingFilesHtml = '';
            if (val) {
                existingFilesHtml += '<div style="margin-bottom: 0.35rem; font-size: 0.78rem;">File saat ini: ';
                if (Array.isArray(val)) {
                    val.forEach((filePath, idx) => {
                        existingFilesHtml += `<a href="/storage/${filePath}" target="_blank" style="color: #0ea5e9; text-decoration: underline; display: inline-block; margin-right: 10px;">File ${idx + 1}</a>`;
                    });
                } else {
                    existingFilesHtml += `<a href="/storage/${val}" target="_blank" style="color: #0ea5e9; text-decoration: underline;">Lihat File</a>`;
                }
                existingFilesHtml += '</div>';
            }
            const requiredAttr = (field.required && !val) ? 'required' : '';
            inputHtml = `${existingFilesHtml}<input type="file" name="unit_data[${key}]" class="form-control" accept=".pdf,.jpg,.jpeg,.png" ${requiredAttr}>`;
        } else if (!field.type || field.type === 'text' || field.type === 'textarea') {
            const safeText = String(val).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
            inputHtml = `<textarea rows="1" name="unit_data[${key}]" class="form-control auto-grow-input" ${field.required ? 'required' : ''}>${safeText}</textarea>`;
        } else {
            const safeVal = String(val).replace(/"/g, '&quot;');
            inputHtml = `<input type="${field.type}" name="unit_data[${key}]" class="form-control" value="${safeVal}" ${field.required ? 'required' : ''}>`;
        }

        const reqMark = (field.required && !val) ? ' <span style="color: #dc2626;">*</span>' : '';
        container.innerHTML += `
            <div class="form-group ae-dynamic-field" style="margin-bottom: 0; width: 100%;">
                <label>${field.label || key}${reqMark}</label>
                ${inputHtml}
            </div>
        `;
    }
    if (hasUnitFields) container.style.display = 'grid';
}

document.addEventListener('DOMContentLoaded', function() {
    const kategoriSelect = document.getElementById('kategori');
    if (initialCategory) kategoriSelect.value = initialCategory;
    updateUnitOptions();
    renderDynamicUnitFields();
    function autoResizeTextareas(root = document) {
        root.querySelectorAll('textarea.auto-grow-input').forEach(el => {
            const resize = () => {
                el.style.height = 'auto';
                el.style.height = Math.max(44, el.scrollHeight) + 'px';
            };
            el.addEventListener('input', resize);
            resize();
        });
    }
    autoResizeTextareas();
    const editForm = document.querySelector('.ae-body form');
    if (editForm) {
        editForm.addEventListener('invalid', function (e) {
            const target = e.target;
            if (target && target.tagName === 'SELECT' && target.dataset.sinadasEnhanced === '1') {
                e.preventDefault();
                const wrap = target.closest('.sinadas-select-wrap') || target.parentElement;
                if (wrap) {
                    wrap.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    const trigger = wrap.querySelector('.sinadas-select-trigger');
                    if (trigger) setTimeout(() => trigger.click(), 220);
                }
            }
        }, true);
    }
});
</script>
@endpush
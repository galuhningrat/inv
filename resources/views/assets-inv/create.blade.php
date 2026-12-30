@extends('layouts.app')

@section('title', 'Tambah Aset Fisik')
@section('page-title', 'Tambah Aset Fisik Baru')

@section('content')
<div class="asset-type-selector">
    <div class="asset-type-selector__inner">
        <div class="asset-type-selector__top" style="justify-content: flex-start; gap: 0.85rem;">
            
            <div>
                <h2 class="asset-type-selector__title">Pilih Jenis Aset</h2>
                <p class="asset-type-selector__subtitle">Tentukan kategori aset sebelum mengisi formulir di bawah.</p>
            </div>
        </div>

        <div class="asset-type-cards">
            <a href="{{ route('assets-inv.create') }}"
                class="asset-type-card {{ request()->routeIs('assets-inv.create') ? 'active' : '' }}">
                <div class="asset-type-card__icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                </div>
                <div class="asset-type-card__body">
                    <h5>Aset Fisik</h5>
                    <p>Komputer, furnitur, alat lab, &amp; barang berwujud</p>
                </div>
                @if (request()->routeIs('assets-inv.create'))
                <span class="asset-type-card__check">&check;</span>
                @endif
            </a>

            @can('create', App\Models\IntangibleAsset::class)
            <a href="{{ route('intangible-assets.create') }}"
                class="asset-type-card {{ request()->routeIs('intangible-assets.create') ? 'active' : '' }}">
                <div class="asset-type-card__icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                </div>
                <div class="asset-type-card__body">
                    <h5>Aset Non-Fisik</h5>
                    <p>Lisensi software, HAKI, jurnal, &amp; domain/hosting</p>
                </div>
                @if (request()->routeIs('intangible-assets.create'))
                <span class="asset-type-card__check">&check;</span>
                @endif
            </a>
            @endcan
        </div>
    </div>
</div>

{{-- ============================================================ --}}
{{-- FORM TAMBAH ASET FISIK --}}
{{-- ============================================================ --}}
<div class="data-table-container af-form-card" style="margin-top: 1rem;">
    <div class="table-header">
        <div class="sinadas-title-with-back">
            <x-back-button :href="route('assets-inv.index')" title="Kembali ke Manajemen Aset" />
            <h3 class="table-title">Formulir Aset Fisik</h3>
        </div>
        <x-back-button :href="route('assets-inv.index')" title="Kembali ke Daftar" />
    </div>

    <div class="af-form-body">
        <form action="{{ route('assets-inv.store') }}" method="POST" enctype="multipart/form-data" id="assetForm">
            @csrf

            @if ($errors->any())
            <div
                style="background: #fee2e2; border: 1px solid #ef4444; border-radius: 8px; padding: 1rem; margin-bottom: 1.5rem; color: #991b1b;">
                <h4 style="margin-top: 0; margin-bottom: 0.5rem; font-size: 1rem;">Gagal Menyimpan Data:</h4>
                <ul style="margin: 0; padding-left: 1.5rem;">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="form-row">
                <div class="form-group">
                    <label for="name">Nama Aset / Model <span style="color: red;">*</span></label>
                    <textarea id="name" name="name" rows="1"
                        class="form-control wa-autogrow @error('name') error @enderror"
                        placeholder="Ketik nama aset atau model lengkap..." required>{{ old('name') }}</textarea>
                    <small style="display:block;margin-top:0.35rem;color:var(--text-secondary);font-size:0.78rem;line-height:1.45;">Tulis nama barang/model saja tanpa nomor urut unit (mis. <strong>Laptop Praktikum ASUS</strong>). Nomor inventaris &amp; QR Code diterbitkan otomatis untuk setiap unit.</small>
                    @error('name')
                    <div class="error-message" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="asset_category_id">Kategori Utama <span style="color: red;">*</span></label>
                    <select id="asset_category_id" data-autosave-key="asset_category_id" class="form-control" required onchange="updateAssetTypes()">
                        <option value="">Pilih Kategori Utama</option>
                        @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="asset_type_id">Subkategori / Jenis Aset <span style="color: red;">*</span></label>
                    <select id="asset_type_id" name="asset_type_id" class="form-control @error('asset_type_id') error @enderror" required onchange="handleCategoryChange()">
                        <option value="">-- Pilih Kategori Utama dulu --</option>
                        @foreach ($categories as $cat)
                            @foreach ($cat->types as $type)
                                <option value="{{ $type->id }}" data-category="{{ $cat->id }}" {{ old('asset_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }} ({{ $type->code }})
                                </option>
                            @endforeach
                        @endforeach
                    </select>
                    @error('asset_type_id')
                    <div class="error-message" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- FIELD UMUM (Merek, Model, Harga) --}}
            <div class="form-row af-mobile-2col">
                <div class="form-group general-brand-group">
                    <label for="brand">Merek <span style="color: red;">*</span></label>
                    <textarea id="brand" name="brand" rows="1"
                        class="form-control wa-autogrow @error('brand') error @enderror"
                        placeholder="mis. ASUS / Epson">{{ old('brand') }}</textarea>
                    @error('brand')
                    <div class="error-message" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group general-model-group">
                    <label for="model">Tipe / Model <small style="font-weight: normal;">(opsional)</small></label>
                    <textarea id="model" name="model" rows="1"
                        class="form-control wa-autogrow"
                        placeholder="mis. ExpertCenter D700">{{ old('model') }}</textarea>
                </div>
                <div class="form-group">
                    <label for="price">Harga Pembelian (Satuan) <span style="color: red;">*</span></label>
                    <input type="number" id="price" name="price"
                        class="form-control @error('price') error @enderror" value="{{ old('price') }}" min="0"
                        step="any" onwheel="this.blur()" required>
                    @error('price')
                    <div class="error-message" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="purchase_date">Tanggal Pembelian <span style="color: red;">*</span></label>
                    <input type="date" id="purchase_date" name="purchase_date"
                        class="form-control @error('purchase_date') error @enderror"
                        value="{{ old('purchase_date', date('Y-m-d')) }}" required>
                    @error('purchase_date')
                    <div class="error-message" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- 🔥 WADAH UNTUK FIELD DINAMIS BATCH 🔥 --}}
            <div id="dynamicBatchFields"
                style="background: var(--light-bg); border: 1px dashed var(--border-color); padding: 0.95rem 1.05rem; border-radius: 10px; margin-bottom: 1rem; display: none;">
                <h4
                    style="margin-top: 0; margin-bottom: 0.75rem; font-size: 0.92rem; color: var(--text-primary); border-bottom: 1px solid var(--border-color); padding-bottom: 0.45rem;">
                    Spesifikasi Khusus Kategori
                </h4>
                <div class="form-row" id="batchFieldsContainer" style="flex-wrap: wrap;"></div>
            </div>

            {{-- 🔥 BUNGKUS DENGAN ID ACCOUNTING SECTION 🔥 --}}
            <div id="accountingSection">
                <hr style="margin: 1.5rem 0;">
                <h4 style="margin-bottom: 1rem;">Data Akuntansi <small
                        style="font-weight: normal; color: var(--text-secondary);">(opsional)</small></h4>
                <div class="form-row">
                    <div class="form-group">
                        <label for="funding_source">Sumber Pendanaan</label>
                        <select id="funding_source" name="funding_source" class="form-control">
                            <option value="">-- Tidak ditentukan --</option>
                            @foreach ($fundingSources as $fs)
                            <option value="{{ $fs }}"
                                {{ old('funding_source') === $fs ? 'selected' : '' }}>
                                {{ $fs }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="economic_life_years">Umur Ekonomis (Tahun)</label>
                        <input type="number" id="economic_life_years" name="economic_life_years"
                            class="form-control" value="{{ old('economic_life_years') }}" min="1"
                            max="100" placeholder="mis. 5">
                    </div>
                    <div class="form-group">
                        <label for="residual_value">Nilai Residu (Rp)</label>
                        <input type="number" id="residual_value" name="residual_value" class="form-control"
                            value="{{ old('residual_value') }}" min="0" step="any"
                            onwheel="this.blur()">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <div class="form-group">
                    <label for="penanggung_jawab_id">Penanggung Jawab Aset / PIC</label>
                    <select id="penanggung_jawab_id" name="penanggung_jawab_id" class="form-control">
                        <option value="">-- Tidak ditentukan --</option>
                        @foreach ($usersByLevel as $level => $usersInLevel)
                        <optgroup label="{{ $level }}">
                            @foreach ($usersInLevel as $u)
                            <option value="{{ $u->id }}"
                                {{ old('penanggung_jawab_id') == $u->id ? 'selected' : '' }}>
                                {{ $u->name }}
                            </option>
                            @endforeach
                        </optgroup>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- 🔥 BUNGKUS DENGAN ID LOCATION SECTION 🔥 --}}
            <div id="locationSection">
                <hr style="margin: 1.5rem 0;">
                <h4 style="margin-bottom: 1rem;">Lokasi Penempatan</h4>

                <div class="form-row">
                    <div class="form-group">
                        <label for="kategori">Kategori <span style="color: red;">*</span></label>
                        <select id="kategori" data-autosave-key="placement_category" class="form-control" required onchange="updateUnitOptions()">
                            <option value="">Pilih Kategori</option>
                            @foreach ($units->pluck('category')->unique() as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="unit_id">Unit <span style="color: red;">*</span></label>
                        <select id="unit_id" name="unit_id" class="form-control @error('unit_id') error @enderror"
                            required disabled onchange="updateLocationOptions()">
                            <option value="">-- Pilih Kategori dulu --</option>
                        </select>
                        @error('unit_id')
                        <div class="error-message" style="display: block;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="location_id">Lokasi Spesifik <span style="color: red;">*</span></label>
                    <select id="location_id" name="location_id"
                        class="form-control @error('location_id') error @enderror" required disabled>
                        <option value="">-- Pilih Unit dulu --</option>
                    </select>
                    @error('location_id')
                    <div class="error-message" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label id="location_detail_label" for="location_detail">Detail Penempatan
                        <small style="font-weight: normal;">(opsional, mis. "di dalam lemari")</small>
                    </label>
                    <textarea id="location_detail" name="location_detail" rows="1"
                        class="form-control wa-autogrow"
                        placeholder="mis. Lemari besi rak ke-2 sisi timur">{{ old('location_detail') }}</textarea>
                    @error('location_detail')
                    <div class="error-message" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- 🔥 UNIT DETAILS SECTION (SELALU TAMPIL) 🔥 --}}
            <div id="unitDetailsSection">
                <hr style="margin: 1.5rem 0;">
                <h4 style="margin-bottom: 1rem;">Kuantitas &amp; Detail Per Unit</h4>

                <div class="form-group">
                    <label for="quantity">Kuantitas <span style="color: red;">*</span></label>
                    <input type="number" id="quantity" name="quantity" class="form-control" value="1"
                        min="1" max="100" onchange="renderUnitBlocks()" required>
                </div>

                {{-- 🔥 TAMBAHKAN CLASS unit-table-wrapper UNTUK DISEMBUNYIKAN 🔥 --}}
                <div class="unit-table-wrapper">
                    <table class="unit-table" id="unitTable">
                        <thead>
                            <tr id="tableHeaderRow">
                                <th style="width: 4rem;">Unit Ke</th>
                                <th class="general-serial-header">Nomor Seri Pabrik (S/N) <small style="font-weight: normal; color: var(--text-secondary);">(opsional)</small></th>
                                <th id="kondisiHeader" style="width: 10rem;">Kondisi <span
                                        style="color: red;">*</span>
                                </th>
                                <th id="fotoHeader" style="width: 14rem;">Foto Unit</th>
                            </tr>
                        </thead>
                        <tbody id="unitBlocksContainer"></tbody>
                    </table>
                </div>
            </div>

            <div class="btn-group" style="margin-top: 1.5rem;">
                <a href="{{ route('assets-inv.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-success">Simpan Aset Fisik</button>
            </div>
        </form>
    </div>
</div>

<script id="unitsData" type="application/json">
    @json($unitsForJs)
</script>

<script>
    window.assetSchemas = {!! json_encode($schemas) !!};
    window.oldInput = {!! json_encode(old()) !!};
</script>
@endsection

@push('styles')
<style>
    .asset-type-selector {
        background: var(--card-background);
        border-radius: 14px;
        box-shadow: var(--shadow);
        padding: 1.15rem 1.35rem;
        margin-bottom: 1rem;
        border: 1px solid var(--border-color);
    }
    .asset-type-selector__inner {
        max-width: 100%;
    }
    .asset-type-selector__top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.95rem;
        flex-wrap: wrap;
    }
    .asset-type-selector__title {
        font-size: 1.15rem;
        font-weight: 800;
        margin: 0 0 0.15rem;
        color: var(--text-primary);
    }
    .asset-type-selector__subtitle {
        font-size: 0.83rem;
        color: var(--text-secondary);
        margin: 0;
    }
    .btn-sm-back {
        min-height: 36px;
        padding: 0.35rem 0.8rem;
        font-size: 0.8rem;
    }
    .asset-type-cards {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.85rem;
    }
    .asset-type-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 0.85rem;
        padding: 0.9rem 1.05rem;
        border: 2px solid var(--border-color);
        border-radius: 12px;
        text-decoration: none;
        color: var(--text-primary);
        background: var(--light-bg);
        transition: all 0.2s ease;
    }
    .asset-type-card:hover {
        border-color: var(--primary-color);
        transform: translateY(-2px);
    }
    .asset-type-card.active {
        border-color: var(--primary-color);
        background: color-mix(in srgb, var(--primary-color) 8%, var(--card-background));
    }
    .asset-type-card__icon {
        flex-shrink: 0;
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--card-background);
        color: var(--primary-color);
        border-radius: 10px;
        border: 1px solid var(--border-color);
    }
    .asset-type-card__body {
        flex: 1;
        min-width: 0;
    }
    .asset-type-card__body h5 {
        margin: 0 0 0.18rem;
        font-size: 0.95rem;
        font-weight: 700;
    }
    .asset-type-card__body p {
        margin: 0;
        font-size: 0.78rem;
        color: var(--text-secondary);
        line-height: 1.38;
    }
    .asset-type-card__check {
        position: absolute;
        top: 0.55rem;
        right: 0.55rem;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: var(--primary-color);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        font-weight: 700;
    }

    .af-form-body {
        padding: 1.35rem 1.5rem;
    }
    .af-form-body .form-row {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.9rem;
        align-items: end;
        margin-bottom: 0.85rem;
    }
    .af-form-body .form-group {
        margin-bottom: 0.75rem;
    }
    .af-form-body .form-row .form-group {
        margin-bottom: 0;
    }
    .af-form-body label {
        font-size: 0.82rem;
        font-weight: 700;
        margin-bottom: 0.32rem;
        display: block;
    }
    .af-form-body hr {
        margin: 1.1rem 0 !important;
    }
    .af-form-body h4 {
        font-size: 0.96rem;
        font-weight: 800;
        margin-bottom: 0.75rem !important;
    }

    textarea.wa-autogrow {
        font-family: inherit !important;
        resize: none !important;
        height: auto;
        white-space: pre-wrap !important;
        word-break: break-word !important;
        overflow-y: hidden !important;
        min-height: 40px !important;
        max-height: 220px !important;
        line-height: 1.45 !important;
        padding-top: 0.52rem !important;
        padding-bottom: 0.52rem !important;
        transition: height 0.08s ease;
    }
    .unit-table-wrapper {
        overflow-x: auto;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        margin-bottom: 1.1rem;
    }
    .unit-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }
    .unit-table th,
    .unit-table td {
        padding: 0.48rem 0.65rem;
        text-align: left;
        border-bottom: 1px solid var(--border-color);
        vertical-align: middle;
        font-size: 0.82rem;
    }
    .unit-table thead th {
        background: var(--light-bg);
        font-size: 0.78rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .unit-table tbody tr:last-child td {
        border-bottom: none;
    }
    .unit-table .form-control {
        margin: 0;
        min-height: 36px;
        padding: 0.35rem 0.55rem;
        font-size: 0.82rem;
    }

    @media screen and (max-width: 768px) {
        .asset-type-selector {
            padding: 0.85rem 0.95rem;
        }
        .asset-type-cards {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.55rem;
        }
        .asset-type-card {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.45rem;
            padding: 0.7rem 0.75rem;
        }
        .asset-type-card__icon {
            width: 34px;
            height: 34px;
        }
        .asset-type-card__body h5 {
            font-size: 0.84rem;
        }
        .asset-type-card__body p {
            font-size: 0.72rem;
            line-height: 1.3;
        }
        .af-form-card .table-header {
            padding: 0.65rem 0.95rem !important;
        }
        .af-form-body {
            padding: 0.9rem 0.95rem;
        }
        .af-form-body .form-row {
            grid-template-columns: 1fr;
            gap: 0.65rem;
            margin-bottom: 0.65rem;
        }
        .af-form-body .form-row.af-mobile-2col {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.55rem;
        }
        .af-form-body .form-group {
            margin-bottom: 0.65rem;
        }
        .af-form-body .btn-group {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 0.55rem !important;
            width: 100% !important;
        }
        .af-form-body .btn-group .btn {
            width: 100% !important;
            min-height: 42px !important;
            justify-content: center !important;
            margin: 0 !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    const allUnits = JSON.parse(document.getElementById('unitsData').textContent);
    let currentSchema = {};

    function updateUnitOptions() {
        const kategori = document.getElementById('kategori').value;
        const unitSelect = document.getElementById('unit_id');
        const locationSelect = document.getElementById('location_id');

        unitSelect.innerHTML = '<option value="">Pilih Unit</option>';
        locationSelect.innerHTML = '<option value="">-- Pilih Unit dulu --</option>';
        locationSelect.value = '';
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

        // Restore old unit if exists
        if (window.oldInput && window.oldInput.unit_id) {
            if (allUnits.find(u => u.id == window.oldInput.unit_id && u.category === kategori)) {
                unitSelect.value = window.oldInput.unit_id;
                updateLocationOptions();
            }
        }
    }

    function updateLocationOptions() {
        const unitId = parseInt(document.getElementById('unit_id').value);
        const locationSelect = document.getElementById('location_id');
        const locationDetail = document.getElementById('location_detail');
        const detailLabel = document.getElementById('location_detail_label');

        locationSelect.innerHTML = '<option value="">Pilih Lokasi</option>';
        locationSelect.value = '';

        if (!unitId) {
            locationSelect.disabled = true;
            locationSelect.required = false;
            return;
        }

        const unit = allUnits.find(u => u.id === unitId);

        if (!unit || unit.locations.length === 0) {
            locationSelect.innerHTML = '<option value="">-- Tidak ada lokasi spesifik untuk unit ini --</option>';
            locationSelect.disabled = true;
            locationSelect.required = false;
            locationDetail.required = true;
            detailLabel.innerHTML =
                'Detail Penempatan <span style="color:red;">*</span> <small style="font-weight: normal;">(wajib, unit ini belum punya daftar lokasi spesifik)</small>';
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
            detailLabel.innerHTML =
                'Detail Penempatan <small style="font-weight: normal;">(opsional, mis. "di dalam lemari")</small>';

            // Restore old location
            if (window.oldInput && window.oldInput.location_id) {
                if (unit.locations.some(l => l.id == window.oldInput.location_id)) {
                    locationSelect.value = window.oldInput.location_id;
                }
            }
        }
    }

    function handleCategoryChange() {
        const typeId = document.getElementById('asset_type_id').value;
        const dynamicBatchContainer = document.getElementById('dynamicBatchFields');
        const generalBrand = document.querySelector('.general-brand-group');
        const generalModel = document.querySelector('.general-model-group');
        const generalSerialHeader = document.querySelector('.general-serial-header');
        const qtyInput = document.getElementById('quantity');
        const locationSection = document.getElementById('locationSection');
        const accountingSection = document.getElementById('accountingSection');
        const unitTableWrapper = document.querySelector('.unit-table-wrapper');

        document.getElementById('batchFieldsContainer').innerHTML = '';
        dynamicBatchContainer.style.display = 'none';

        if (generalBrand) generalBrand.style.display = 'block';
        if (generalModel) generalModel.style.display = 'block';
        if (generalSerialHeader) generalSerialHeader.style.display = 'table-cell';

        if (qtyInput) {
            qtyInput.readOnly = false;
            qtyInput.max = 100;
        }

        if (locationSection) locationSection.style.display = 'block';
        if (accountingSection) accountingSection.style.display = 'block';
        if (unitTableWrapper) unitTableWrapper.style.display = 'block';

        const schemas = window.assetSchemas || {};
        if (!typeId || !schemas[typeId]) {
            currentSchema = {};
            renderUnitBlocks();
            return;
        }

        currentSchema = schemas[typeId];
        const isStaticAsset = currentSchema.is_static_asset || false;

        // 🔥 dekomposisi hide_general
        const hideBrand = currentSchema.hide_brand ?? currentSchema.hide_general ?? false;
        const hideModel = currentSchema.hide_model ?? currentSchema.hide_general ?? false;
        const hideSerial = currentSchema.hide_serial_number ?? currentSchema.hide_general ?? false;
        const brandRequired = currentSchema.brand_required ?? !hideBrand;

        if (generalBrand) generalBrand.style.display = hideBrand ? 'none' : 'block';
        if (generalModel) generalModel.style.display = hideModel ? 'none' : 'block';
        if (generalSerialHeader) generalSerialHeader.style.display = hideSerial ? 'none' : 'table-cell';

        const brandInput = document.getElementById('brand');
        if (brandInput) {
            if (!hideBrand && brandRequired) {
                brandInput.setAttribute('required', 'required');
            } else {
                brandInput.removeAttribute('required');
            }
        }

        if (currentSchema.max_qty) {
            qtyInput.value = currentSchema.max_qty;
            qtyInput.max = currentSchema.max_qty;
            qtyInput.readOnly = true;
        }

        if (isStaticAsset) {
            if (locationSection) locationSection.style.display = 'none';
            if (accountingSection) accountingSection.style.display = 'none';
            if (unitTableWrapper) unitTableWrapper.style.display = 'none';

            const unitSelect = document.getElementById('unit_id');
            const locSelect = document.getElementById('location_id');
            if (unitSelect) unitSelect.removeAttribute('required');
            if (locSelect) locSelect.removeAttribute('required');
        }

        renderBatchFields();
    }

    function renderBatchFields() {
        const container = document.getElementById('batchFieldsContainer');
        const dynamicBatchContainer = document.getElementById('dynamicBatchFields');
        const headerRow = document.getElementById('tableHeaderRow');
        const kondisiHeader = document.getElementById('kondisiHeader');
        const fotoHeader = document.getElementById('fotoHeader');

        if (kondisiHeader) {
            kondisiHeader.style.display = currentSchema.hide_condition ? 'none' : 'table-cell';
        }
        if (fotoHeader) {
            fotoHeader.style.display = currentSchema.hide_image ? 'none' : 'table-cell';
        }

        container.innerHTML = '';
        let hasBatchFields = false;

        if (headerRow) {
            const existingDynamicHeaders = headerRow.querySelectorAll('.dynamic-header');
            existingDynamicHeaders.forEach(header => header.remove());
        }

        // Ambil data lama dari batch (jika ada)
        const oldBatchData = window.oldInput.category_data || {};

        for (const [key, field] of Object.entries(currentSchema)) {
            if (field.in_batch) {
                hasBatchFields = true;
                let inputHtml = '';
                let oldVal = oldBatchData[key] || '';

                if (field.type === 'select') {
                    let options = `<option value="">-- Pilih --</option>`;
                    for (const [val, label] of Object.entries(field.options)) {
                        const selected = (oldVal == val) ? 'selected' : '';
                        options += `<option value="${val}" ${selected}>${label}</option>`;
                    }
                    inputHtml =
                        `<select name="category_data[${key}]" id="batch_input_${key}" class="form-control" onchange="handleDependencies()" ${field.required ? 'required' : ''}>${options}</select>`;
                } else if (field.type === 'textarea') {
                    inputHtml =
                        `<textarea name="category_data[${key}]" id="batch_input_${key}" class="form-control wa-autogrow" rows="1" ${field.required ? 'required' : ''}>${oldVal}</textarea>`;
                } else if (field.type === 'file') {
                    const isMultiple = field.multiple ? 'multiple' : '';
                    const nameAttr = field.multiple ? `category_data[${key}][]` : `category_data[${key}]`;
                    inputHtml =
                        `<input type="file" name="${nameAttr}" class="form-control" accept=".pdf,.jpg,.jpeg,.png" ${isMultiple} ${field.required ? 'required' : ''}>`;
                } else {
                    inputHtml =
                        `<input type="${field.type}" name="category_data[${key}]" id="batch_input_${key}" class="form-control" value="${oldVal}" ${field.required ? 'required' : ''}>`;
                }

                const colStyle = field.type === 'textarea' ? 'flex: 1 1 100%;' :
                    'flex: 1 1 calc(33.333% - 1rem); min-width: 250px;';
                const initialDisplay = field.show_if ? 'none' : 'block';

                container.innerHTML += `
                        <div class="form-group conditional-field" data-field="${key}" style="padding-right: 1rem; box-sizing: border-box; display: ${initialDisplay}; ${colStyle}">
                            <label>${field.label} ${field.required ? '<span style="color:red;">*</span>' : ''}</label>
                            ${inputHtml}
                        </div>
                    `;
            }
        }

        if (hasBatchFields) {
            dynamicBatchContainer.style.display = 'block';
        }

        if (headerRow && kondisiHeader) {
            for (const [key, field] of Object.entries(currentSchema)) {
                if (field.in_unit) {
                    const th = document.createElement('th');
                    th.className = `conditional-header dynamic-header`;
                    th.dataset.field = key;
                    th.style.display = field.show_if ? 'none' : 'table-cell';
                    th.innerHTML = `${field.label} ${field.required ? '<span style="color:red;">*</span>' : ''}`;
                    headerRow.insertBefore(th, kondisiHeader);
                }
            }
        }

        handleDependencies();
        initWaAutoGrow(document.getElementById('batchFieldsContainer') || document);
    }

    function handleDependencies() {
        for (const [key, field] of Object.entries(currentSchema)) {
            let isConditionMet = true;

            if (field.show_if) {
                for (const [depKey, allowedValues] of Object.entries(field.show_if)) {
                    const depInput = document.getElementById(`batch_input_${depKey}`);
                    const currentValue = depInput ? depInput.value : '';
                    if (!allowedValues.includes(currentValue)) {
                        isConditionMet = false;
                        break;
                    }
                }
            }

            const batchField = document.querySelector(`.conditional-field[data-field="${key}"]`);
            if (batchField) {
                batchField.style.display = isConditionMet ? 'block' : 'none';
            }

            const headerToToggle = document.querySelector(`.conditional-header[data-field="${key}"]`);
            if (headerToToggle) {
                headerToToggle.style.display = isConditionMet ? 'table-cell' : 'none';
            }

            const inputEl = document.getElementById(`batch_input_${key}`);
            if (inputEl) {
                if (isConditionMet && field.required) {
                    inputEl.setAttribute('required', 'required');
                } else {
                    inputEl.removeAttribute('required');
                }
            }
        }

        renderUnitBlocks();
    }

    function renderUnitBlocks() {
        const qtyInput = document.getElementById('quantity');
        const container = document.getElementById('unitBlocksContainer');

        const schema = currentSchema || {};
        const hideSerial = schema.hide_serial_number ?? schema.hide_general ?? false;
        const serialRequired = schema.serial_number_required ?? !hideSerial;
        const hideCondition = schema.hide_condition || false;
        const hideImage = schema.hide_image || false;

        let qty = parseInt(qtyInput.value);
        if (isNaN(qty) || qty < 1) qty = 1;

        container.innerHTML = '';

        const oldInput = window.oldInput || {};
        const oldUnitData = oldInput.unit_data || {};
        const oldSerialNumbers = oldInput.serial_numbers || [];
        const oldConditions = oldInput.conditions || [];

        for (let i = 0; i < qty; i++) {
            let rowHtml = `<td style="font-weight: 600; text-align: center;">#${i + 1}</td>`;

            if (!hideSerial) {
                const oldSerial = oldSerialNumbers[i] ? oldSerialNumbers[i] : '';
                const reqAttr = '';
                rowHtml += `<td><input type="text" name="serial_numbers[]" class="form-control" placeholder="Opsional (kosongkan jika tanpa S/N)" value="${oldSerial}"></td>`;
            }

            for (const [key, field] of Object.entries(currentSchema)) {
                if (field.in_unit) {
                    let inputHtml = '';
                    let displayStyle = 'table-cell';

                    let oldVal = (oldUnitData[i] && oldUnitData[i][key]) ? oldUnitData[i][key] : '';

                    if (field.show_if) {
                        let isConditionMet = true;
                        for (const [depKey, allowedValues] of Object.entries(field.show_if)) {
                            const depInput = document.getElementById(`batch_input_${depKey}`);
                            const currentValue = depInput ? depInput.value : '';
                            if (!allowedValues.includes(currentValue)) {
                                isConditionMet = false;
                                break;
                            }
                        }
                        if (!isConditionMet) displayStyle = 'none';
                    }

                    if (field.type === 'select') {
                        let options = `<option value="">-- Pilih --</option>`;
                        for (const [val, label] of Object.entries(field.options)) {
                            const selected = (oldVal == val) ? 'selected' : '';
                            options += `<option value="${val}" ${selected}>${label}</option>`;
                        }
                        inputHtml =
                            `<select name="unit_data[${i}][${key}]" class="form-control" ${field.required ? 'required' : ''}>${options}</select>`;
                    } else if (field.type === 'file') {
                        inputHtml =
                            `<input type="file" name="unit_data[${i}][${key}]" class="form-control" accept=".pdf,.jpg,.jpeg,.png" ${field.required ? 'required' : ''}>`;
                    } else {
                        inputHtml =
                            `<input type="${field.type}" name="unit_data[${i}][${key}]" class="form-control" value="${oldVal}" ${field.required ? 'required' : ''}>`;
                    }

                    rowHtml += `<td style="display: ${displayStyle};">${inputHtml}</td>`;
                }
            }

            let conditionHtml = '';
            if (hideCondition) {
                conditionHtml = `<input type="hidden" name="conditions[]" value="Baik">`;
            } else {
                const oldCond = oldConditions[i] ? oldConditions[i] : 'Baik';
                conditionHtml = `
                        <select name="conditions[]" class="form-control" required>
                            <option value="Baik" ${oldCond === 'Baik' ? 'selected' : ''}>Baik</option>
                            <option value="Rusak Ringan" ${oldCond === 'Rusak Ringan' ? 'selected' : ''}>Rusak Ringan</option>
                            <option value="Rusak Berat" ${oldCond === 'Rusak Berat' ? 'selected' : ''}>Rusak Berat</option>
                        </select>
                    `;
            }

            rowHtml += `
                    <td style="display: ${hideCondition ? 'none' : 'table-cell'};">
                        ${conditionHtml}
                    </td>
                    <td style="display: ${hideImage ? 'none' : 'table-cell'};">
                        <input type="file" name="images[${i}]" class="form-control" accept="image/*">
                    </td>
                `;

            const tr = document.createElement('tr');
            tr.innerHTML = rowHtml;
            container.appendChild(tr);
        }
    }

function autoGrowField(el) {
    if (!el) return;
    el.style.setProperty('height', '40px', 'important');
    const scrollH = el.scrollHeight;
    const nextHeight = Math.min(Math.max(40, scrollH), 240);
    el.style.setProperty('height', nextHeight + 'px', 'important');
    el.style.overflowY = scrollH > 240 ? 'auto' : 'hidden';
}
function initWaAutoGrow(root = document) {
    root.querySelectorAll('textarea.wa-autogrow').forEach(el => {
        autoGrowField(el);
        if (!el.dataset.waBound) {
            el.dataset.waBound = '1';
            el.addEventListener('input', () => autoGrowField(el));
            el.addEventListener('change', () => autoGrowField(el));
        }
    });
}
document.addEventListener('DOMContentLoaded', () => initWaAutoGrow());

    document.addEventListener('DOMContentLoaded', function() {
        // 🔥 JIKA ADA ERROR VALIDASI, KEMBALIKAN PILIHAN KATEGORI & DATA UMUM 🔥
        if (window.oldInput) {
            if (window.oldInput.asset_type_id) document.getElementById('asset_type_id').value = window.oldInput
                .asset_type_id;
            if (window.oldInput.name) document.getElementById('name').value = window.oldInput.name;
            if (window.oldInput.brand) document.getElementById('brand').value = window.oldInput.brand;
            if (window.oldInput.model) document.getElementById('model').value = window.oldInput.model;
            if (window.oldInput.price) document.getElementById('price').value = window.oldInput.price;
            if (window.oldInput.quantity) document.getElementById('quantity').value = window.oldInput.quantity;
            if (window.oldInput.purchase_date) document.getElementById('purchase_date').value = window.oldInput
                .purchase_date;
            if (window.oldInput.penanggung_jawab_id) document.getElementById('penanggung_jawab_id').value =
                window.oldInput.penanggung_jawab_id;
            if (window.oldInput.funding_source) document.getElementById('funding_source').value = window
                .oldInput.funding_source;
        }

        handleCategoryChange(); // Gambar form pertama kali
    });
</script>

<script>
    window.allCategories = @json($categories);
    const selectedTypeId = @json(old('asset_type_id'));

            window.updateAssetTypes = function() {
        const catSelect = document.getElementById('asset_category_id');
        const typeSelect = document.getElementById('asset_type_id');
        if (!catSelect || !typeSelect) return;

        if (!typeSelect._allTypeOptions && typeSelect.options.length > 1) {
            typeSelect._allTypeOptions = Array.from(typeSelect.options)
                .slice(1)
                .map(o => ({
                    value: o.value,
                    text: o.textContent.trim(),
                    category: String(o.dataset.category || '')
                }));
        }

        const catId = String(catSelect.value || '').trim();
        const prevVal = typeSelect.value;

        // Hapus wrapper searchable select lama jika ada agar dirender ulang dengan opsi terbaru
        const existingWrapper = typeSelect.nextElementSibling;
        if (existingWrapper && existingWrapper.classList.contains('ss-wrapper')) {
            existingWrapper.remove();
            typeSelect.style.display = '';
        }

        if (!catId) {
            typeSelect.innerHTML = '<option value="">-- Pilih Kategori Utama dulu --</option>';
            typeSelect.value = '';
            typeSelect.disabled = true;
            if (typeof window.initSearchableSelects === 'function') {
                window.initSearchableSelects(typeSelect.parentElement);
            }
            if (typeof handleCategoryChange === 'function') handleCategoryChange();
            return;
        }

        let currentValid = false;
        typeSelect.innerHTML = '<option value="">Pilih Subkategori</option>';
        (typeSelect._allTypeOptions || [])
            .filter(item => item.category === catId)
            .forEach(item => {
                const opt = document.createElement('option');
                opt.value = item.value;
                opt.textContent = item.text;
                opt.dataset.category = item.category;
                if (item.value === prevVal) {
                    opt.selected = true;
                    currentValid = true;
                }
                typeSelect.appendChild(opt);
            });

        if (!currentValid) {
            typeSelect.value = '';
        }

        typeSelect.disabled = false;
        typeSelect.removeAttribute('disabled');
        typeSelect.style.pointerEvents = 'auto';

        if (typeof window.initSearchableSelects === 'function') {
            window.initSearchableSelects(typeSelect.parentElement);
        }

        if (typeof handleCategoryChange === 'function') {
            handleCategoryChange();
        }
    };

    const syncCategoryDropdownState = () => {
        const catSelect = document.getElementById('asset_category_id');
        if (!catSelect) return;

        if (!catSelect.dataset.subcatBound) {
            catSelect.dataset.subcatBound = '1';
            catSelect.addEventListener('change', window.updateAssetTypes);
            catSelect.addEventListener('input', window.updateAssetTypes);
        }

        if (selectedTypeId && !catSelect.value) {
            const catArray = Array.isArray(window.allCategories)
                ? window.allCategories
                : Object.values(window.allCategories || {});
            const allTypes = catArray.flatMap(c => {
                const rt = c.types ?? c.asset_types ?? [];
                return Array.isArray(rt) ? rt : Object.values(rt || {});
            });
            const typeObj = allTypes.find(t => String(t.id) === String(selectedTypeId));
            if (typeObj) {
                catSelect.value = typeObj.asset_category_id;
            }
        }

        window.updateAssetTypes();
    };

    syncCategoryDropdownState();
    document.addEventListener('DOMContentLoaded', () => {
        syncCategoryDropdownState();
        setTimeout(syncCategoryDropdownState, 100);
    });
    window.addEventListener('pageshow', syncCategoryDropdownState);

    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('assetForm');
        if (!form) return;
        window.SinadasAutoSaveDraft?.init(form, {
            formType: 'asset-physical',
            documentId: 'new',
            schemaVersion: 2,
            successPath: @json(route('assets-inv.index')),
            captureStructure: () => ({ quantity: Number(document.getElementById('quantity')?.value || 0) }),
            prepareRestore: (snapshot) => {
                const fields = snapshot?.fields || [];
                const valueFor = (name) => fields.find(field => field.name === name)?.value;
                const category = document.getElementById('asset_category_id');
                const type = document.getElementById('asset_type_id');
                const placementCategory = document.getElementById('kategori');
                const unit = document.getElementById('unit_id');
                const location = document.getElementById('location_id');
                const quantity = document.getElementById('quantity');

                const restoredCatId = valueFor('asset_category_id');
                const restoredTypeId = valueFor('asset_type_id');
                if (category && restoredCatId) {
                    category.value = restoredCatId;
                    updateAssetTypes();
                } else if (category && restoredTypeId) {
                    const foundType = allCategories.flatMap(c => c.types || c.asset_types || []).find(t => String(t.id) === String(restoredTypeId));
                    if (foundType) {
                        category.value = foundType.asset_category_id;
                        updateAssetTypes();
                    }
                }
                if (type && restoredTypeId) {
                    type.disabled = false;
                    type.value = restoredTypeId;
                    handleCategoryChange();
                }
                if (quantity && valueFor('quantity')) {
                    quantity.value = valueFor('quantity');
                    renderUnitBlocks();
                }
                if (placementCategory && valueFor('placement_category')) {
                    placementCategory.value = valueFor('placement_category');
                    updateUnitOptions();
                }
                if (unit && valueFor('unit_id')) {
                    unit.value = valueFor('unit_id');
                    updateLocationOptions();
                }
                if (location && valueFor('location_id')) location.value = valueFor('location_id');
                return { skipNames: ['asset_category_id', 'asset_type_id', 'quantity', 'placement_category', 'unit_id', 'location_id'] };
            },
        });
    });
</script>
@endpush

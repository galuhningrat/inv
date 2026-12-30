@extends('layouts.app')

@section('title', 'Tambah Aset Non-Fisik')
@section('page-title', 'Tambah Aset Non-Fisik')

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
        </div>
    </div>
</div>

<div class="data-table-container af-form-card" style="margin-top: 1rem;">
    <div class="table-header">
        <div class="sinadas-title-with-back">
            <x-back-button :href="route('intangible-assets.index')" title="Kembali ke Aset Non-Fisik" />
            <h3 class="table-title">Formulir Aset Non-Fisik</h3>
        </div>
        <x-back-button :href="route('intangible-assets.index')" title="Kembali ke Daftar" />
    </div>

    <div class="af-form-body">
        <form action="{{ route('intangible-assets.store') }}" method="POST" enctype="multipart/form-data" id="assetForm">
            @csrf

            @if ($errors->any())
                <div style="background: #fee2e2; border: 1px solid #ef4444; border-radius: 8px; padding: 0.85rem 1rem; margin-bottom: 1rem; color: #991b1b;">
                    <h4 style="margin-top: 0; margin-bottom: 0.4rem; font-size: 0.95rem;">Gagal Menyimpan Data:</h4>
                    <ul style="margin: 0; padding-left: 1.35rem; font-size: 0.85rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <h4>Informasi Utama</h4>
            <div class="form-row">
                <div class="form-group">
                    <label for="category">Kategori <span style="color:red;">*</span></label>
                    <select id="category" name="category" class="form-control" required onchange="handleCategoryChange()">
                        <option value="">Pilih Kategori</option>
                        @foreach ($categories as $val => $label)
                            <option value="{{ $val }}" {{ old('category') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="name">Nama Aset <span style="color:red;">*</span></label>
                    <textarea id="name" name="name" rows="1" class="form-control wa-autogrow"
                        placeholder="Ketik nama lisensi, software, HAKI, atau domain..." required>{{ old('name') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="status">Status Administratif <span style="color:red;">*</span></label>
                    <select id="status" name="status" class="form-control" required>
                        <option value="Aktif" {{ old('status', 'Aktif') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Belum Aktif" {{ old('status') === 'Belum Aktif' ? 'selected' : '' }}>Belum Aktif</option>
                        <option value="Ditangguhkan" {{ old('status') === 'Ditangguhkan' ? 'selected' : '' }}>Ditangguhkan</option>
                        <option value="Dihentikan" {{ old('status') === 'Dihentikan' ? 'selected' : '' }}>Dihentikan</option>
                        <option value="Kadaluarsa" {{ old('status') === 'Kadaluarsa' ? 'selected' : '' }}>Kadaluarsa</option>
                    </select>
                </div>
            </div>

            <div class="form-row af-row-2">
                <div class="form-group" id="vendorGroup">
                    <label for="vendor">Vendor / Penyedia <span style="color:red;">*</span></label>
                    <textarea id="vendor" name="vendor" rows="1" class="form-control wa-autogrow"
                        placeholder="Nama vendor, penerbit, atau penyedia layanan">{{ old('vendor') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="product_key">Product / Activation Key <small style="font-weight:normal;color:var(--text-secondary);">(dienkripsi)</small></label>
                    <input type="password" id="product_key" name="product_key" class="form-control" autocomplete="new-password" placeholder="Opsional — disimpan terenkripsi">
                </div>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi Aset <small style="font-weight: normal; color: var(--text-secondary);">(Opsional)</small></label>
                <textarea id="description" name="description" class="form-control wa-autogrow" rows="1"
                    placeholder="Penjelasan singkat mengenai aset non-fisik ini...">{{ old('description') }}</textarea>
            </div>

            {{-- ATRIBUT DINAMIS PER KATEGORI --}}
            <div id="dynamicAttributesSection" class="af-dashed-box" style="display: none;">
                <h4 class="af-dashed-box__title">Spesifikasi Khusus Kategori</h4>
                <div class="form-row" id="dynamicAttributesContainer"></div>
            </div>

            <hr>
            <h4>Aspek Finansial &amp; Legalitas</h4>
            <div class="form-row af-mobile-2col">
                <div class="form-group">
                    <label for="price">Harga / Nilai Perolehan (Rp) <span style="color:red;">*</span></label>
                    <input type="number" id="price" name="price" class="form-control" value="{{ old('price') }}" min="0" step="any" onwheel="this.blur()" required>
                </div>

                <div class="form-group">
                    <label for="acquisition_method">Metode Perolehan</label>
                    <select id="acquisition_method" name="acquisition_method" class="form-control">
                        <option value="">-- Tidak ditentukan --</option>
                        <option value="Pembelian" {{ old('acquisition_method') === 'Pembelian' ? 'selected' : '' }}>Pembelian</option>
                        <option value="Hibah" {{ old('acquisition_method') === 'Hibah' ? 'selected' : '' }}>Hibah / Bantuan</option>
                        <option value="Pengembangan Internal" {{ old('acquisition_method') === 'Pengembangan Internal' ? 'selected' : '' }}>Pengembangan Internal</option>
                        <option value="Kerja Sama" {{ old('acquisition_method') === 'Kerja Sama' ? 'selected' : '' }}>Kerja Sama / MoU</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="activation_date">Tanggal Perolehan / Aktivasi <span style="color:red;">*</span></label>
                    <input type="date" id="activation_date" name="activation_date" class="form-control" value="{{ old('activation_date', date('Y-m-d')) }}" required>
                </div>
            </div>

            <div class="form-row af-row-2 af-mobile-2col">
                <div class="form-group">
                    <label for="funding_source">Sumber Pendanaan</label>
                    <select id="funding_source" name="funding_source" class="form-control">
                        <option value="">-- Tidak ditentukan --</option>
                        @foreach ($fundingSources as $fs)
                            <option value="{{ $fs }}" {{ old('funding_source') === $fs ? 'selected' : '' }}>{{ $fs }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="contract_number">Nomor Kontrak / Sertifikat / SK</label>
                    <textarea id="contract_number" name="contract_number" rows="1" class="form-control wa-autogrow"
                        placeholder="Nomor kontrak, sertifikat HAKI, atau SK">{{ old('contract_number') }}</textarea>
                </div>
            </div>

            <hr>
            <h4>Masa Berlaku &amp; Hak Penggunaan</h4>
            <div class="form-row af-mobile-2col">
                <div class="form-group">
                    <label for="license_type">Jenis Hak / Lisensi <span style="color:red;">*</span></label>
                    <select id="license_type" name="license_type" class="form-control" required onchange="handleLicenseChange()">
                        <option value="">Pilih Kategori Terlebih Dahulu</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="billing_model">Model Pembayaran</label>
                    <select id="billing_model" name="billing_model" class="form-control">
                        <option value="">Pilih Kategori Terlebih Dahulu</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="reminder_days">Ingatkan Sebelum Habis</label>
                    <select id="reminder_days" name="reminder_days" class="form-control">
                        <option value="">Tidak ada pengingat</option>
                        <option value="30" {{ old('reminder_days') == '30' ? 'selected' : '' }}>30 hari</option>
                        <option value="14" {{ old('reminder_days') == '14' ? 'selected' : '' }}>14 hari</option>
                        <option value="7" {{ old('reminder_days') == '7' ? 'selected' : '' }}>7 hari</option>
                    </select>
                </div>
            </div>

            <div class="form-row af-row-2" id="expiryGroup" style="display: none;">
                <div class="form-group">
                    <label for="expiry_date">Tanggal Kedaluwarsa <span style="color:red;">*</span></label>
                    <input type="date" id="expiry_date" name="expiry_date" class="form-control" value="{{ old('expiry_date') }}">
                </div>
            </div>

            <hr>
            <h4>Penempatan &amp; Pengelolaan</h4>
            <div class="form-row af-mobile-2col">
                <div class="form-group">
                    <label for="unit_id">Unit Pengelola <span style="color:red;">*</span></label>
                    <select id="unit_id" name="unit_id" class="form-control" required>
                        <option value="">Pilih Unit</option>
                        @foreach ($units as $unit)
                            <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                                {{ $unit->category }}: {{ $unit->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="pic_id">PIC / Penanggung Jawab Harian</label>
                    <select id="pic_id" name="pic_id" class="form-control">
                        <option value="">-- Tidak ditentukan --</option>
                        @foreach ($usersByLevel as $level => $usersInLevel)
                            <optgroup label="{{ $level }}">
                                @foreach ($usersInLevel as $u)
                                    <option value="{{ $u->id }}" {{ old('pic_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="quota">Kapasitas / Kuota Pengguna</label>
                    <textarea id="quota" name="quota" rows="1" class="form-control wa-autogrow"
                        placeholder="mis. 50 seat / unlimited">{{ old('quota') }}</textarea>
                </div>
            </div>

            <div class="form-row af-row-2">
                <div class="form-group">
                    <label for="access_url">URL Akses / Dasbor Admin</label>
                    <textarea id="access_url" name="access_url" rows="1" class="form-control wa-autogrow"
                        placeholder="https://...">{{ old('access_url') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="document_file">Dokumen Pendukung / Bukti Kepemilikan</label>
                    <input type="file" id="document_file" name="document_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    <small class="af-helper-text">Format: PDF, JPG, JPEG, PNG (Maks. 5MB). File disimpan privat untuk kebutuhan audit.</small>
                </div>
            </div>

            @if (isset($availableRequests) && $availableRequests->count() > 0)
                <div class="af-link-box" style="margin-top: 0.75rem;">
                    <label for="asset_request_id">Tautkan ke Permintaan Pengadaan (Opsional)</label>
                    <select id="asset_request_id" name="asset_request_id" class="form-control">
                        <option value="">-- Tidak ditautkan (Aset berdiri sendiri) --</option>
                        @foreach ($availableRequests as $req)
                            <option value="{{ $req->id }}" {{ old('asset_request_id') == $req->id ? 'selected' : '' }}>
                                {{ $req->request_number }} — {{ $req->items->where('item_type', 'non-fisik')->first()->name ?? 'N/A' }} ({{ $req->created_at->format('d M Y') }})
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="btn-group" style="margin-top: 1.35rem; display: flex; gap: 0.75rem; justify-content: flex-end;">
                <a href="{{ route('intangible-assets.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Aset Non-Fisik</button>
            </div>
        </form>
    </div>
</div>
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
    .af-form-body .form-row.af-row-2 {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .af-form-body .form-group {
        margin-bottom: 0.75rem;
        min-width: 0;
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
        margin-top: 0;
        margin-bottom: 0.75rem !important;
    }
    .af-dashed-box {
        background: var(--light-bg);
        border: 1px dashed var(--border-color);
        padding: 0.95rem 1.05rem;
        border-radius: 10px;
        margin-bottom: 1rem;
    }
    .af-dashed-box__title {
        margin: 0 0 0.75rem !important;
        font-size: 0.92rem;
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 0.45rem;
    }
    .af-link-box {
        background: color-mix(in srgb, var(--primary-color) 7%, var(--card-background));
        border: 1px dashed var(--primary-color);
        padding: 0.95rem 1.05rem;
        border-radius: 10px;
    }
    .af-helper-text {
        display: block;
        margin-top: 0.4rem;
        color: var(--text-secondary);
        font-size: 0.78rem;
        line-height: 1.45;
    }

    textarea.wa-autogrow {
        font-family: inherit !important;
        resize: none !important;
        overflow-y: hidden !important;
        min-height: 40px !important;
        max-height: 240px !important;
        height: auto;
        line-height: 1.45 !important;
        padding-top: 0.52rem !important;
        padding-bottom: 0.52rem !important;
        white-space: pre-wrap !important;
        word-break: break-word !important;
        transition: height 0.08s ease;
    }

    @media screen and (max-width: 1024px) and (min-width: 769px) {
        .af-form-body {
            padding: 1.15rem 1.25rem;
        }
        .af-form-body .form-row {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.8rem;
        }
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
        .af-form-body .form-row,
        .af-form-body .form-row.af-row-2 {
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
window.intangibleSchemas = {!! json_encode($schemas) !!};
let currentSchema = {};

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

function handleCategoryChange() {
    const category = document.getElementById('category').value;
    const vendorGroup = document.getElementById('vendorGroup');
    const vendorInput = document.getElementById('vendor');
    const dynamicSection = document.getElementById('dynamicAttributesSection');
    const container = document.getElementById('dynamicAttributesContainer');
    const licenseSelect = document.getElementById('license_type');
    const billingSelect = document.getElementById('billing_model');

    container.innerHTML = '';
    dynamicSection.style.display = 'none';

    if (!category || !window.intangibleSchemas[category]) {
        vendorGroup.style.display = 'block';
        vendorInput.setAttribute('required', 'required');
        licenseSelect.innerHTML = '<option value="">Pilih Kategori Terlebih Dahulu</option>';
        billingSelect.innerHTML = '<option value="">Pilih Kategori Terlebih Dahulu</option>';
        return;
    }

    currentSchema = window.intangibleSchemas[category];
    if (currentSchema.hide_vendor) {
        vendorGroup.style.display = 'none';
        vendorInput.removeAttribute('required');
    } else {
        vendorGroup.style.display = 'block';
        vendorInput.setAttribute('required', 'required');
    }

    const oldLicenseType = "{{ old('license_type') }}";
    const oldBillingModel = "{{ old('billing_model') }}";

    licenseSelect.innerHTML = '<option value="">Pilih Jenis Hak</option>';
    billingSelect.innerHTML = '<option value="">Pilih Model Pembayaran</option>';

    if (currentSchema.license_types) {
        for (const [val, label] of Object.entries(currentSchema.license_types)) {
            const selected = (oldLicenseType === val) ? 'selected' : '';
            licenseSelect.innerHTML += `<option value="${val}" ${selected}>${label}</option>`;
        }
    }
    if (currentSchema.billing_models) {
        for (const [val, label] of Object.entries(currentSchema.billing_models)) {
            const selected = (oldBillingModel === val) ? 'selected' : '';
            billingSelect.innerHTML += `<option value="${val}" ${selected}>${label}</option>`;
        }
    }

    let hasFields = false;
    for (const [key, field] of Object.entries(currentSchema)) {
        if (key === 'product_key') continue;
        if (typeof field === 'object' && field !== null && field.in_batch) {
            hasFields = true;
            const inputId = `cd_${key}`;
            let inputHtml = '';

            if (field.type === 'select') {
                let options = '<option value="">-- Pilih --</option>';
                for (const [val, label] of Object.entries(field.options || {})) {
                    options += `<option value="${val}">${label}</option>`;
                }
                inputHtml = `<select id="${inputId}" name="category_data[${key}]" class="form-control" ${field.required ? 'required' : ''}>${options}</select>`;
            } else if (['textarea', 'text', 'url'].includes(field.type)) {
                const ph = field.type === 'url' ? 'placeholder="https://..."' : '';
                inputHtml = `<textarea id="${inputId}" name="category_data[${key}]" rows="1" class="form-control wa-autogrow" ${ph} ${field.required ? 'required' : ''}></textarea>`;
            } else {
                let placeholder = '';
                let extraAttrs = '';
                if (field.type === 'email') placeholder = 'placeholder="nama@email.com"';
                if (field.type === 'number') extraAttrs = 'min="0" step="any"';
                inputHtml = `<input id="${inputId}" type="${field.type}" name="category_data[${key}]" class="form-control" ${placeholder} ${extraAttrs} ${field.required ? 'required' : ''}>`;
            }

            container.innerHTML += `
                <div class="form-group">
                    <label for="${inputId}">${field.label}${field.required ? ' *' : ''}</label>
                    ${inputHtml}
                </div>
            `;
        }
    }

    if (hasFields) {
        dynamicSection.style.display = 'block';
        initWaAutoGrow(container);
    }
    handleLicenseChange();
}

function handleLicenseChange() {
    const licenseType = document.getElementById('license_type').value;
    const expiryGroup = document.getElementById('expiryGroup');
    const expiryDateInput = document.getElementById('expiry_date');
    const reminderInput = document.getElementById('reminder_days');

    if (licenseType === 'Subscription' || licenseType === 'Registered Right') {
        expiryGroup.style.display = 'grid';
        expiryDateInput.setAttribute('required', 'required');
    } else {
        expiryGroup.style.display = 'none';
        expiryDateInput.removeAttribute('required');
        expiryDateInput.value = '';
        if (reminderInput) reminderInput.value = '';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    initWaAutoGrow();
    handleCategoryChange();
    handleLicenseChange();

    const form = document.getElementById('assetForm');
    if (!form) return;

    window.SinadasAutoSaveDraft?.init(form, {
        formType: 'asset-intangible',
        documentId: 'new',
        schemaVersion: 2,
        successPath: @json(route('intangible-assets.index')),
        prepareRestore: (snapshot) => {
            const fields = snapshot?.fields || [];
            const valueFor = (name) => fields.find(field => field.name === name)?.value;
            const category = document.getElementById('category');
            const license = document.getElementById('license_type');
            if (category && valueFor('category')) {
                category.value = valueFor('category');
                handleCategoryChange();
            }
            if (license && valueFor('license_type')) {
                license.value = valueFor('license_type');
                handleLicenseChange();
            }
            setTimeout(() => initWaAutoGrow(form), 40);
            return { skipNames: ['category', 'license_type'] };
        },
    });
});
</script>
@endpush
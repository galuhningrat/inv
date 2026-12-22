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
    .brw-form-header {
        padding: 0 0 1rem !important;
        margin-bottom: 1.25rem !important;
        border-bottom: 1px solid var(--border-color, #e2e8f0) !important;
        background: transparent !important;
        box-shadow: none !important;
    }
    .brw-cross-unit-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
        padding: 0.85rem 1rem;
        margin: 0.65rem 0 0.9rem;
        background: rgba(37, 99, 235, 0.05);
        border: 1px solid rgba(37, 99, 235, 0.22);
        border-radius: 10px;
    }
    .brw-cross-unit-info {
        font-size: 0.82rem;
        color: var(--text-primary);
        line-height: 1.4;
        max-width: 520px;
    }
    .brw-unit-filter-box {
        min-width: 240px;
        flex: 1;
        max-width: 320px;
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

    /* Searchable Cross-Unit Asset Picker */
    .brw-asset-picker {
        position: relative;
        width: 100%;
    }
    .brw-picker-trigger {
        width: 100%;
        min-height: 42px;
        padding: 0.52rem 2.25rem 0.52rem 0.8rem;
        background: var(--card-bg, #ffffff);
        color: var(--text-primary, #0f172a);
        border: 1px solid var(--border-color, #cbd5e1);
        border-radius: 8px;
        font-family: inherit;
        font-size: 0.86rem;
        line-height: 1.38;
        text-align: left;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
    }
    .brw-picker-trigger.is-placeholder {
        color: var(--text-secondary, #64748b);
    }
    .brw-picker-backdrop {
        display: none;
    }
    .brw-picker-panel {
        position: absolute;
        left: 0;
        right: 0;
        top: calc(100% + 5px);
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #cbd5e1);
        border-radius: 11px;
        box-shadow: 0 16px 36px rgba(15, 23, 42, 0.2);
        z-index: 10060;
        display: none;
        overflow: hidden;
    }
    .brw-asset-picker.is-open .brw-picker-panel {
        display: block;
    }
    .brw-asset-picker.is-open.open-upward .brw-picker-panel {
        top: auto;
        bottom: calc(100% + 5px);
    }
    .brw-picker-sheet-head {
        display: none;
    }
    .brw-picker-search-wrap {
        padding: 0.55rem 0.65rem;
        background: var(--light-bg, #f8fafc);
        border-bottom: 1px solid var(--border-color, #e2e8f0);
    }
    .brw-picker-search {
        width: 100%;
        padding: 0.45rem 0.7rem;
        border: 1px solid var(--border-color, #cbd5e1);
        border-radius: 7px;
        font-size: 0.84rem;
        background: var(--card-bg, #ffffff);
        color: var(--text-primary);
    }
    .brw-picker-meta {
        padding: 0.35rem 0.7rem;
        font-size: 0.71rem;
        font-weight: 600;
        color: var(--text-secondary);
        background: var(--light-bg, #f8fafc);
        border-bottom: 1px solid var(--border-color, #e2e8f0);
    }
    .brw-picker-list {
        max-height: 265px;
        overflow-y: auto;
        padding: 0.3rem;
    }
    .brw-picker-opt {
        padding: 0.55rem 0.7rem;
        border-radius: 7px;
        cursor: pointer;
        border-bottom: 1px solid rgba(148, 163, 184, 0.14);
    }
    .brw-picker-opt:last-child {
        border-bottom: none;
    }
    .brw-picker-opt:hover {
        background: rgba(37, 99, 235, 0.08);
    }
    .brw-picker-opt.is-selected {
        background: rgba(37, 99, 235, 0.14);
    }
    .brw-picker-opt.is-duplicate {
        opacity: 0.48;
        cursor: not-allowed;
        pointer-events: none;
    }
    .brw-opt-title {
        font-size: 0.84rem;
        font-weight: 700;
        color: var(--text-primary);
        line-height: 1.35;
    }
    .brw-opt-sub {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.35rem;
        margin-top: 0.2rem;
        font-size: 0.73rem;
        color: var(--text-secondary);
    }
    .brw-unit-tag {
        display: inline-block;
        padding: 0.12rem 0.48rem;
        border-radius: 999px;
        font-size: 0.69rem;
        font-weight: 700;
        background: rgba(37, 99, 235, 0.11);
        color: var(--primary-color, #2563eb);
    }

    body.dark-mode .brw-picker-trigger,
    body.dark-mode .brw-picker-panel,
    body.dark-mode .brw-picker-search {
        background: #1e293b;
        color: #f1f5f9;
        border-color: #334155;
    }
    body.dark-mode .brw-picker-search-wrap,
    body.dark-mode .brw-picker-meta {
        background: #0f172a;
        border-bottom-color: #334155;
    }

    @media (max-width: 768px) {
        .brw-form-card {
            padding: 1rem 1rem 4.25rem;
        }
        div.table-header.brw-form-header {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 0.5rem !important;
        }
        div.table-header.brw-form-header h3 {
            margin: 0 !important;
            font-size: 0.96rem !important;
            line-height: 1.25 !important;
        }
        div.table-header.brw-form-header a.btn {
            width: auto !important;
            min-width: 0 !important;
            padding: 0.35rem 0.72rem !important;
            font-size: 0.76rem !important;
            white-space: nowrap !important;
            flex-shrink: 0 !important;
        }
        .brw-form-header h3 {
            font-size: 0.98rem !important;
        }
        .brw-form-header .btn {
            width: auto !important;
            padding: 0.36rem 0.75rem !important;
            font-size: 0.78rem !important;
            white-space: nowrap !important;
            flex-shrink: 0 !important;
        }
        .brw-unit-filter-box {
            max-width: 100%;
            width: 100%;
        }
        .brw-asset-picker.is-open .brw-picker-backdrop {
            display: block;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(2px);
            z-index: 10058;
        }
        .brw-asset-picker.is-open .brw-picker-panel,
        .brw-asset-picker.is-open.open-upward .brw-picker-panel {
            position: fixed;
            left: 0;
            right: 0;
            top: auto;
            bottom: 0;
            border-radius: 18px 18px 0 0;
            border: none;
            z-index: 10060;
        }
        .brw-picker-sheet-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.85rem 1rem 0.65rem;
            border-bottom: 1px solid var(--border-color);
            font-weight: 700;
            font-size: 0.9rem;
        }
        .brw-picker-close {
            background: var(--light-bg, #f1f5f9);
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            font-size: 1.1rem;
            color: var(--text-secondary);
            cursor: pointer;
        }
        .brw-picker-list {
            max-height: 55vh;
        }
    }
</style>

@php
    $assetCatalogJson = $availableAssets->map(function ($a) {
        return [
            'id' => (string) $a->id,
            'code' => (string) ($a->asset_id ?? ''),
            'name' => (string) ($a->batch?->name ?? $a->name ?? '-'),
            'unit' => (string) ($a->unit?->name ?? 'Tanpa unit'),
            'location' => (string) ($a->location_detail ?? $a->location ?? '-'),
        ];
    })->values();

    $distinctAssetUnits = $availableAssets
        ->map(fn ($a) => (string) ($a->unit?->name ?? 'Tanpa unit'))
        ->unique()
        ->sort()
        ->values();
@endphp

<div class="data-table-container brw-form-card">
    <div class="table-header brw-form-header">
        <h3 style="margin: 0;">Data Pemohon &amp; Kegiatan</h3>
        <a class="btn btn-secondary" href="{{ route('borrowings.index') }}">&larr; Kembali</a>
    </div>

    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem; padding: 0.6rem 0.9rem; margin-bottom: 1rem; background: rgba(16, 185, 129, 0.06); border: 1px solid rgba(16, 185, 129, 0.25); border-radius: 8px; font-size: 0.8rem;">
        <span id="brwDraftStatus" style="color: #15803d; font-weight: 600;">Draft otomatis aktif</span>
        <button type="button" id="brwClearDraftBtn" class="btn btn-secondary" style="padding: 0.22rem 0.6rem; font-size: 0.74rem; display: none;" onclick="clearBorrowingDraft()">Reset Draft</button>
    </div>

    <form method="POST" action="{{ route('borrowings.store') }}">
        @csrf

        @if ($errors->any())
            <div style="background: #fee2e2; border: 1px solid #f87171; border-radius: 8px; padding: 0.85rem 1rem; margin-bottom: 1rem; color: #991b1b; font-size: 0.85rem;">
                <strong>Cek lagi beberapa isian di bawah ini ya:</strong>
                <ul style="margin: 0.4rem 0 0; padding-left: 1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

                {{-- Pilihan Jenis Objek Peminjaman: Barang, Ruangan Lab, atau Terkait Pengajuan Jasa --}}
        <div style="margin-bottom: 1.15rem; padding: 0.9rem 1rem; background: var(--light-bg, #f8fafc); border: 1px solid var(--border-color, #cbd5e1); border-radius: 10px;">
            <label style="display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 0.55rem;">Jenis Objek Peminjaman <span style="color: #dc2626;">*</span></label>
            <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 0.55rem;" id="brwCategoryTabs">
                <label style="display: flex; align-items: center; gap: 0.45rem; padding: 0.55rem 0.75rem; border: 1.5px solid var(--primary-color); background: rgba(37,99,235,0.08); border-radius: 8px; cursor: pointer; font-size: 0.82rem; font-weight: 700;">
                    <input type="radio" name="borrowing_category" value="barang" checked onchange="switchBorrowingCategory('barang')">
                    <span>Barang / Alat</span>
                </label>
                <label style="display: flex; align-items: center; gap: 0.45rem; padding: 0.55rem 0.75rem; border: 1px solid var(--border-color); background: var(--card-bg); border-radius: 8px; cursor: pointer; font-size: 0.82rem; font-weight: 600;">
                    <input type="radio" name="borrowing_category" value="ruangan" onchange="switchBorrowingCategory('ruangan')">
                    <span>Ruangan Lab</span>
                </label>
                <label style="display: flex; align-items: center; gap: 0.45rem; padding: 0.55rem 0.75rem; border: 1px solid var(--border-color); background: var(--card-bg); border-radius: 8px; cursor: pointer; font-size: 0.82rem; font-weight: 600;">
                    <input type="radio" name="borrowing_category" value="jasa" onchange="switchBorrowingCategory('jasa')">
                    <span>Terkait Jasa</span>
                </label>
            </div>

            <div id="brwRoomSection" style="display: none; margin-top: 0.85rem; padding-top: 0.85rem; border-top: 1px dashed var(--border-color);">
                <div class="form-row">
                    <div class="form-group">
                        <label>Unit / Laboratorium Pengampu Ruangan <span style="color: #dc2626;">*</span></label>
                        <select name="owner_unit_id" id="brwOwnerUnitSelect" class="form-control">
                            <option value="">Pilih Unit Pengampu (misal: Lab Komputer / Elektro)</option>
                            @foreach ($units as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nama Ruangan Laboratorium <span style="color: #dc2626;">*</span></label>
                        <input type="text" name="room_name" id="brwRoomNameInput" class="form-control" list="brwLabRoomsList" placeholder="Contoh: Laboratorium Komputer 1 / Lab Elektro">
                        <datalist id="brwLabRoomsList">
                            @foreach ($labLocations as $loc)
                                <option value="{{ $loc->name }}">
                            @endforeach
                        </datalist>
                    </div>
                </div>
            </div>

            <div id="brwServiceSection" style="display: none; margin-top: 0.85rem; padding-top: 0.85rem; border-top: 1px dashed var(--border-color);">
                <div class="form-row">
                    <div class="form-group">
                        <label>Referensi Pengajuan Jasa (Opsional)</label>
                        <select name="service_request_id" class="form-control">
                            <option value="">-- Pilih Nomor Pengajuan Jasa Terkait --</option>
                            @foreach ($serviceRequests as $sr)
                                <option value="{{ $sr->id }}">{{ $sr->request_id }} - {{ $sr->serviceItems->first()?->item_name ?? 'Pengajuan Jasa' }} ({{ $sr->status }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Unit Pemilik Fasilitas / Ruang Terkait</label>
                        <select name="owner_unit_id" id="brwServiceOwnerUnitSelect" class="form-control" disabled>
                            <option value="">Pilih Unit Pemilik Fasilitas</option>
                            @foreach ($units as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Nama Unit / Organisasi Pemohon <span style="color: #dc2626;">*</span></label>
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
            @php
                $userLevel = auth()->user()->level ?? '';
                $defaultBorrowerCategory = match ($userLevel) {
                    'Mahasiswa', 'Aslab' => 'Mahasiswa',
                    'Dosen', 'Kaprodi', 'Kalab', 'Rektor' => 'Dosen',
                    'Karyawan' => 'Karyawan',
                    default => 'Staff',
                };
            @endphp
            <div class="form-group">
                <label>Kategori Peminjam <span style="color: #dc2626;">*</span></label>
                <select class="form-control" name="borrower_role" required>
                    <option value="">Pilih Kategori</option>
                    @foreach(['Dosen', 'Mahasiswa', 'Staff', 'Karyawan'] as $role)
                        <option value="{{ $role }}" @selected(old('borrower_role', $defaultBorrowerCategory) === $role)>{{ $role }}</option>
                    @endforeach
                </select>
                <small style="display: block; margin-top: 0.25rem; color: var(--text-secondary); font-size: 0.74rem;">
                    Pilih status kamu di kampus ya (buat menentukan alur pertanggungjawaban kalau ada kerusakan atau kehilangan).
                </small>
            </div>
        </div>

        <div class="form-group">
            <label>Keperluan / Kegiatan <span style="color: #dc2626;">*</span></label>
            <textarea class="form-control" name="purpose" rows="2" placeholder="Jelaskan kegiatan atau keperluan peminjaman aset ini..." required>{{ old('purpose') }}</textarea>
        </div>

        <div id="brwAssetsWrapper"><h3 style="margin-top: 1.25rem; margin-bottom: 0.35rem;">Daftar Aset yang Dipinjam</h3>

        {{-- Filter Unit Pemilik Aset untuk memudahkan peminjaman lintas Prodi/Unit --}}
        <div class="brw-cross-unit-bar">
            <div class="brw-cross-unit-info">
                <strong>Pinjam Lintas Prodi / Unit:</strong> Kamu bebas pilih aset dari unit mana aja di kampus, atau saring dulu berdasarkan unit pemiliknya.
            </div>
            <div class="brw-unit-filter-box">
                <select id="brwGlobalUnitFilter" class="form-control" data-no-custom-select="1">
                    <option value="">Semua Prodi / Unit Pemilik ({{ $availableAssets->count() }} aset)</option>
                    @foreach ($distinctAssetUnits as $uName)
                        <option value="{{ $uName }}">{{ $uName }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div id="items">
            <div class="borrowing-item brw-item-card">
                <div class="brw-item-top">
                    <span class="brw-item-badge">Aset #1</span>
                    <button type="button" class="btn btn-danger remove-item brw-remove-btn" style="display: none;" aria-label="Hapus item">Hapus</button>
                </div>
                        {{-- Pilihan Jenis Objek Peminjaman: Barang, Ruangan Lab, atau Terkait Pengajuan Jasa --}}
        <div style="margin-bottom: 1.15rem; padding: 0.9rem 1rem; background: var(--light-bg, #f8fafc); border: 1px solid var(--border-color, #cbd5e1); border-radius: 10px;">
            <label style="display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 0.55rem;">Jenis Objek Peminjaman <span style="color: #dc2626;">*</span></label>
            <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 0.55rem;" id="brwCategoryTabs">
                <label style="display: flex; align-items: center; gap: 0.45rem; padding: 0.55rem 0.75rem; border: 1.5px solid var(--primary-color); background: rgba(37,99,235,0.08); border-radius: 8px; cursor: pointer; font-size: 0.82rem; font-weight: 700;">
                    <input type="radio" name="borrowing_category" value="barang" checked onchange="switchBorrowingCategory('barang')">
                    <span>Barang / Alat</span>
                </label>
                <label style="display: flex; align-items: center; gap: 0.45rem; padding: 0.55rem 0.75rem; border: 1px solid var(--border-color); background: var(--card-bg); border-radius: 8px; cursor: pointer; font-size: 0.82rem; font-weight: 600;">
                    <input type="radio" name="borrowing_category" value="ruangan" onchange="switchBorrowingCategory('ruangan')">
                    <span>Ruangan Lab</span>
                </label>
                <label style="display: flex; align-items: center; gap: 0.45rem; padding: 0.55rem 0.75rem; border: 1px solid var(--border-color); background: var(--card-bg); border-radius: 8px; cursor: pointer; font-size: 0.82rem; font-weight: 600;">
                    <input type="radio" name="borrowing_category" value="jasa" onchange="switchBorrowingCategory('jasa')">
                    <span>Terkait Jasa</span>
                </label>
            </div>

            <div id="brwRoomSection" style="display: none; margin-top: 0.85rem; padding-top: 0.85rem; border-top: 1px dashed var(--border-color);">
                <div class="form-row">
                    <div class="form-group">
                        <label>Unit / Laboratorium Pengampu Ruangan <span style="color: #dc2626;">*</span></label>
                        <select name="owner_unit_id" id="brwOwnerUnitSelect" class="form-control">
                            <option value="">Pilih Unit Pengampu (misal: Lab Komputer / Elektro)</option>
                            @foreach ($units as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nama Ruangan Laboratorium <span style="color: #dc2626;">*</span></label>
                        <input type="text" name="room_name" id="brwRoomNameInput" class="form-control" list="brwLabRoomsList" placeholder="Contoh: Laboratorium Komputer 1 / Lab Elektro">
                        <datalist id="brwLabRoomsList">
                            @foreach ($labLocations as $loc)
                                <option value="{{ $loc->name }}">
                            @endforeach
                        </datalist>
                    </div>
                </div>
            </div>

            <div id="brwServiceSection" style="display: none; margin-top: 0.85rem; padding-top: 0.85rem; border-top: 1px dashed var(--border-color);">
                <div class="form-row">
                    <div class="form-group">
                        <label>Referensi Pengajuan Jasa (Opsional)</label>
                        <select name="service_request_id" class="form-control">
                            <option value="">-- Pilih Nomor Pengajuan Jasa Terkait --</option>
                            @foreach ($serviceRequests as $sr)
                                <option value="{{ $sr->id }}">{{ $sr->request_id }} - {{ $sr->serviceItems->first()?->item_name ?? 'Pengajuan Jasa' }} ({{ $sr->status }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Unit Pemilik Fasilitas / Ruang Terkait</label>
                        <select name="owner_unit_id" id="brwServiceOwnerUnitSelect" class="form-control" disabled>
                            <option value="">Pilih Unit Pemilik Fasilitas</option>
                            @foreach ($units as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-row">
                    <div class="form-group" style="flex: 3;">
                        <label>Nama Aset / Kode / Unit Pemilik <span style="color: #dc2626;">*</span></label>
                        <div class="brw-asset-picker" data-brw-picker>
                            <input type="hidden" class="brw-asset-id-input" name="items[0][asset_id]" value="{{ old('items.0.asset_id') }}" required>
                            <button type="button" class="brw-picker-trigger is-placeholder">
                                <span class="brw-picker-label">Pilih aset dari seluruh unit...</span>
                                <span>&#9662;</span>
                            </button>
                            <div class="brw-picker-backdrop"></div>
                            <div class="brw-picker-panel">
                                <div class="brw-picker-sheet-head">
                                    <span>Pilih Aset yang Dipinjam</span>
                                    <button type="button" class="brw-picker-close">&times;</button>
                                </div>
                                <div class="brw-picker-search-wrap">
                                    <input type="text" class="brw-picker-search" placeholder="Ketik nama aset, kode, unit, atau lokasi..." autocomplete="off">
                                </div>
                                <div class="brw-picker-meta"></div>
                                <div class="brw-picker-list"></div>
                            </div>
                        </div>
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

        <button type="button" id="add-item" class="btn btn-secondary" style="margin-top: 0.25rem;">+ Tambah Aset</button></div>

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
window.switchBorrowingCategory = function (cat) {
    const roomSec = document.getElementById('brwRoomSection');
    const srvSec = document.getElementById('brwServiceSection');
    const assetsWrap = document.getElementById('brwAssetsWrapper');
    const roomInp = document.getElementById('brwRoomNameInput');
    const ownerRoomSel = document.getElementById('brwOwnerUnitSelect');
    const ownerSrvSel = document.getElementById('brwServiceOwnerUnitSelect');

    document.querySelectorAll('#brwCategoryTabs label').forEach(lbl => {
        const radio = lbl.querySelector('input[type="radio"]');
        const active = radio && radio.value === cat;
        lbl.style.border = active ? '1.5px solid var(--primary-color)' : '1px solid var(--border-color)';
        lbl.style.background = active ? 'rgba(37,99,235,0.08)' : 'var(--card-bg)';
        lbl.style.fontWeight = active ? '700' : '600';
    });

    if (roomSec) roomSec.style.display = cat === 'ruangan' ? 'block' : 'none';
    if (srvSec) srvSec.style.display = cat === 'jasa' ? 'block' : 'none';
    if (roomInp) roomInp.required = cat === 'ruangan';
    if (ownerRoomSel) ownerRoomSel.disabled = cat !== 'ruangan';
    if (ownerSrvSel) ownerSrvSel.disabled = cat !== 'jasa';

    if (assetsWrap) {
        assetsWrap.querySelectorAll('.brw-asset-id-input').forEach(inp => {
            inp.required = cat === 'barang';
        });
    }
};
    const ASSET_CATALOG = @json($assetCatalogJson).map(a => ({
        ...a,
        codeLower: a.code.toLowerCase(),
        nameLower: a.name.toLowerCase(),
        unitLower: a.unit.toLowerCase(),
        haystack: `${a.code} ${a.name} ${a.unit} ${a.location}`.toLowerCase()
    }));

    let n = 1;
    const root = document.getElementById('items');
    const unitFilterEl = document.getElementById('brwGlobalUnitFilter');
    const borrowDate = document.getElementById('brw_borrow_date');
    const returnDate = document.getElementById('brw_return_date');

    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]));
    }

    function getSelectedAssetIds(excludeHiddenInput = null) {
        const ids = new Set();
        root.querySelectorAll('.brw-asset-id-input').forEach(inp => {
            if (inp !== excludeHiddenInput && inp.value) ids.add(String(inp.value));
        });
        return ids;
    }

    function searchBorrowableAssets(query, unitFilter, limit = 35) {
        const q = String(query || '').trim().toLowerCase();
        const tokens = q ? q.split(/\s+/).filter(Boolean) : [];
        const scored = [];

        for (let i = 0; i < ASSET_CATALOG.length; i++) {
            const it = ASSET_CATALOG[i];
            if (unitFilter && it.unit !== unitFilter) continue;
            if (tokens.length > 0 && !tokens.every(t => it.haystack.includes(t))) continue;
            let score = 10;
            if (q) {
                if (it.codeLower.startsWith(q)) score += 100;
                else if (it.codeLower.includes(q)) score += 80;
                if (it.nameLower.startsWith(q)) score += 60;
                else if (it.nameLower.includes(q)) score += 40;
                if (it.unitLower.includes(q)) score += 25;
            }
            scored.push({ it, score });
        }

        if (q) {
            scored.sort((a, b) => b.score - a.score || a.it.nameLower.localeCompare(b.it.nameLower));
        }
        return {
            total: scored.length,
            results: scored.slice(0, limit).map(s => s.it)
        };
    }

    function syncPickerDisplay(picker) {
        const hidden = picker.querySelector('.brw-asset-id-input');
        const label = picker.querySelector('.brw-picker-label');
        const trigger = picker.querySelector('.brw-picker-trigger');
        const found = ASSET_CATALOG.find(a => a.id === String(hidden.value));
        if (found) {
            label.textContent = `${found.name} - ${found.code} (${found.unit})`;
            trigger.classList.remove('is-placeholder');
        } else {
            label.textContent = 'Pilih aset dari seluruh unit...';
            trigger.classList.add('is-placeholder');
        }
    }

    function renderPickerList(picker) {
        const searchInp = picker.querySelector('.brw-picker-search');
        const metaEl = picker.querySelector('.brw-picker-meta');
        const listEl = picker.querySelector('.brw-picker-list');
        const hidden = picker.querySelector('.brw-asset-id-input');
        const unitFilter = unitFilterEl ? unitFilterEl.value : '';
        const q = searchInp ? searchInp.value : '';
        const { total, results } = searchBorrowableAssets(q, unitFilter, 35);
        const takenIds = getSelectedAssetIds(hidden);

        metaEl.textContent = unitFilter
            ? `Unit ${unitFilter}: menampilkan ${results.length} dari ${total} aset`
            : `Lintas semua unit: menampilkan ${results.length} dari ${total} aset tersedia`;

        if (results.length === 0) {
            listEl.innerHTML = `<div style="padding: 1rem; text-align: center; font-size: 0.82rem; color: var(--text-secondary);">Tidak ada aset tersedia yang cocok dengan pencarian Anda.</div>`;
            return;
        }

        listEl.innerHTML = results.map(it => {
            const isSelected = it.id === String(hidden.value);
            const isDup = takenIds.has(it.id);
            return `
                <div class="brw-picker-opt ${isSelected ? 'is-selected' : ''} ${isDup ? 'is-duplicate' : ''}" data-asset-id="${esc(it.id)}">
                    <div class="brw-opt-title">${esc(it.name)} <span style="color: var(--primary-color); font-weight: 600;">(${esc(it.code)})</span></div>
                    <div class="brw-opt-sub">
                        <span class="brw-unit-tag">${esc(it.unit)}</span>
                        <span>Lokasi: ${esc(it.location)}</span>
                        ${isDup ? '<span style="color:#dc2626;font-weight:700;">(Sudah dipilih)</span>' : ''}
                    </div>
                </div>
            `;
        }).join('');
    }

    function openPicker(picker) {
        document.querySelectorAll('[data-brw-picker].is-open').forEach(p => { if (p !== picker) p.classList.remove('is-open', 'open-upward'); });
        const rect = picker.getBoundingClientRect();
        const spaceBelow = window.innerHeight - rect.bottom;
        picker.classList.toggle('open-upward', window.innerWidth > 768 && spaceBelow < 340);
        const searchInp = picker.querySelector('.brw-picker-search');
        if (searchInp) searchInp.value = '';
        renderPickerList(picker);
        picker.classList.add('is-open');
        if (searchInp && window.innerWidth > 768) {
            setTimeout(() => searchInp.focus(), 25);
        }
    }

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

    document.addEventListener('click', (e) => {
        const trigger = e.target.closest('.brw-picker-trigger');
        if (trigger) {
            const picker = trigger.closest('[data-brw-picker]');
            picker.classList.contains('is-open') ? picker.classList.remove('is-open', 'open-upward') : openPicker(picker);
            return;
        }
        const opt = e.target.closest('.brw-picker-opt');
        if (opt && !opt.classList.contains('is-duplicate')) {
            const picker = opt.closest('[data-brw-picker]');
            const hidden = picker.querySelector('.brw-asset-id-input');
            hidden.value = opt.dataset.assetId;
            syncPickerDisplay(picker);
            picker.classList.remove('is-open', 'open-upward');
            return;
        }
        if (e.target.closest('.brw-picker-backdrop') || e.target.closest('.brw-picker-close')) {
            document.querySelectorAll('[data-brw-picker].is-open').forEach(p => p.classList.remove('is-open', 'open-upward'));
            return;
        }
        if (!e.target.closest('[data-brw-picker]')) {
            document.querySelectorAll('[data-brw-picker].is-open').forEach(p => p.classList.remove('is-open', 'open-upward'));
        }
    });

    document.addEventListener('input', (e) => {
        const searchInp = e.target.closest('.brw-picker-search');
        if (searchInp) {
            renderPickerList(searchInp.closest('[data-brw-picker]'));
        }
    });

    document.getElementById('add-item').addEventListener('click', () => {
        const idx = n++;
        const card = document.createElement('div');
        card.className = 'borrowing-item brw-item-card';
        card.innerHTML = `
            <div class="brw-item-top">
                <span class="brw-item-badge">Aset #${idx + 1}</span>
                <button type="button" class="btn btn-danger remove-item brw-remove-btn" aria-label="Hapus item">Hapus</button>
            </div>
                    {{-- Pilihan Jenis Objek Peminjaman: Barang, Ruangan Lab, atau Terkait Pengajuan Jasa --}}
        <div style="margin-bottom: 1.15rem; padding: 0.9rem 1rem; background: var(--light-bg, #f8fafc); border: 1px solid var(--border-color, #cbd5e1); border-radius: 10px;">
            <label style="display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 0.55rem;">Jenis Objek Peminjaman <span style="color: #dc2626;">*</span></label>
            <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 0.55rem;" id="brwCategoryTabs">
                <label style="display: flex; align-items: center; gap: 0.45rem; padding: 0.55rem 0.75rem; border: 1.5px solid var(--primary-color); background: rgba(37,99,235,0.08); border-radius: 8px; cursor: pointer; font-size: 0.82rem; font-weight: 700;">
                    <input type="radio" name="borrowing_category" value="barang" checked onchange="switchBorrowingCategory('barang')">
                    <span>Barang / Alat</span>
                </label>
                <label style="display: flex; align-items: center; gap: 0.45rem; padding: 0.55rem 0.75rem; border: 1px solid var(--border-color); background: var(--card-bg); border-radius: 8px; cursor: pointer; font-size: 0.82rem; font-weight: 600;">
                    <input type="radio" name="borrowing_category" value="ruangan" onchange="switchBorrowingCategory('ruangan')">
                    <span>Ruangan Lab</span>
                </label>
                <label style="display: flex; align-items: center; gap: 0.45rem; padding: 0.55rem 0.75rem; border: 1px solid var(--border-color); background: var(--card-bg); border-radius: 8px; cursor: pointer; font-size: 0.82rem; font-weight: 600;">
                    <input type="radio" name="borrowing_category" value="jasa" onchange="switchBorrowingCategory('jasa')">
                    <span>Terkait Jasa</span>
                </label>
            </div>

            <div id="brwRoomSection" style="display: none; margin-top: 0.85rem; padding-top: 0.85rem; border-top: 1px dashed var(--border-color);">
                <div class="form-row">
                    <div class="form-group">
                        <label>Unit / Laboratorium Pengampu Ruangan <span style="color: #dc2626;">*</span></label>
                        <select name="owner_unit_id" id="brwOwnerUnitSelect" class="form-control">
                            <option value="">Pilih Unit Pengampu (misal: Lab Komputer / Elektro)</option>
                            @foreach ($units as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nama Ruangan Laboratorium <span style="color: #dc2626;">*</span></label>
                        <input type="text" name="room_name" id="brwRoomNameInput" class="form-control" list="brwLabRoomsList" placeholder="Contoh: Laboratorium Komputer 1 / Lab Elektro">
                        <datalist id="brwLabRoomsList">
                            @foreach ($labLocations as $loc)
                                <option value="{{ $loc->name }}">
                            @endforeach
                        </datalist>
                    </div>
                </div>
            </div>

            <div id="brwServiceSection" style="display: none; margin-top: 0.85rem; padding-top: 0.85rem; border-top: 1px dashed var(--border-color);">
                <div class="form-row">
                    <div class="form-group">
                        <label>Referensi Pengajuan Jasa (Opsional)</label>
                        <select name="service_request_id" class="form-control">
                            <option value="">-- Pilih Nomor Pengajuan Jasa Terkait --</option>
                            @foreach ($serviceRequests as $sr)
                                <option value="{{ $sr->id }}">{{ $sr->request_id }} - {{ $sr->serviceItems->first()?->item_name ?? 'Pengajuan Jasa' }} ({{ $sr->status }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Unit Pemilik Fasilitas / Ruang Terkait</label>
                        <select name="owner_unit_id" id="brwServiceOwnerUnitSelect" class="form-control" disabled>
                            <option value="">Pilih Unit Pemilik Fasilitas</option>
                            @foreach ($units as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-row">
                <div class="form-group" style="flex: 3;">
                    <label>Nama Aset / Kode / Unit Pemilik <span style="color: #dc2626;">*</span></label>
                    <div class="brw-asset-picker" data-brw-picker>
                        <input type="hidden" class="brw-asset-id-input" name="items[${idx}][asset_id]" required>
                        <button type="button" class="brw-picker-trigger is-placeholder">
                            <span class="brw-picker-label">Pilih aset dari seluruh unit...</span>
                            <span>&#9662;</span>
                        </button>
                        <div class="brw-picker-backdrop"></div>
                        <div class="brw-picker-panel">
                            <div class="brw-picker-sheet-head">
                                <span>Pilih Aset yang Dipinjam</span>
                                <button type="button" class="brw-picker-close">&times;</button>
                            </div>
                            <div class="brw-picker-search-wrap">
                                <input type="text" class="brw-picker-search" placeholder="Ketik nama aset, kode, unit, atau lokasi..." autocomplete="off">
                            </div>
                            <div class="brw-picker-meta"></div>
                            <div class="brw-picker-list"></div>
                        </div>
                    </div>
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
        syncItemBadges();
    });

    root.addEventListener('click', (e) => {
        const rm = e.target.closest('.remove-item');
        if (rm && root.querySelectorAll('.borrowing-item').length > 1) {
            rm.closest('.borrowing-item').remove();
            syncItemBadges();
        }
    });

    root.querySelectorAll('[data-brw-picker]').forEach(syncPickerDisplay);
    syncItemBadges();

    // ==================== AUTO-SAVE DRAFT FORM PEMINJAMAN ====================
    const BRW_DRAFT_KEY = 'sinadas_borrowing_create_draft_v1';
    const formEl = document.querySelector('form[action*="borrowings"]');
    const statusEl = document.getElementById('brwDraftStatus');
    const clearBtn = document.getElementById('brwClearDraftBtn');
    const hasServerOld = {{ $errors->any() ? 'true' : 'false' }};
    let saveTimer = null;

    function saveBorrowingDraft() {
        if (!formEl) return;
        const category = formEl.querySelector('input[name="borrowing_category"]:checked')?.value || 'barang';
        const mainFields = {};
        ['organization_name', 'borrower_name', 'borrower_phone', 'usage_location', 'borrow_date', 'return_date', 'borrower_role', 'purpose', 'room_name', 'service_request_id'].forEach(name => {
            const el = formEl.querySelector(`[name="${name}"]`);
            if (el) mainFields[name] = el.value;
        });
        mainFields.owner_unit_id = category === 'ruangan'
            ? (document.getElementById('brwOwnerUnitSelect')?.value || '')
            : (document.getElementById('brwServiceOwnerUnitSelect')?.value || '');

        const items = Array.from(root.querySelectorAll('.borrowing-item')).map(card => ({
            asset_id: card.querySelector('.brw-asset-id-input')?.value || '',
            unit: card.querySelector('input[name$="[unit]"]')?.value || 'unit',
            note: card.querySelector('input[name$="[note]"]')?.value || ''
        }));

        const hasData = (mainFields.borrower_phone || '').trim() !== ''
            || (mainFields.usage_location || '').trim() !== ''
            || (mainFields.purpose || '').trim() !== ''
            || (mainFields.room_name || '').trim() !== ''
            || items.some(it => it.asset_id !== '' || (it.note || '').trim() !== '');

        if (!hasData) return;

        try {
            localStorage.setItem(BRW_DRAFT_KEY, JSON.stringify({ category, mainFields, items }));
            const now = new Date();
            const hh = String(now.getHours()).padStart(2, '0');
            const mm = String(now.getMinutes()).padStart(2, '0');
            if (statusEl) statusEl.textContent = `Draft tersimpan otomatis (${hh}:${mm})`;
            if (clearBtn) clearBtn.style.display = 'inline-flex';
        } catch (e) {}
    }

    function restoreBorrowingDraft() {
        if (hasServerOld || !formEl) return;
        try {
            const raw = localStorage.getItem(BRW_DRAFT_KEY);
            if (!raw) return;
            const parsed = JSON.parse(raw);
            if (!parsed || typeof parsed !== 'object') return;

            if (parsed.category) {
                const radio = formEl.querySelector(`input[name="borrowing_category"][value="${parsed.category}"]`);
                if (radio) {
                    radio.checked = true;
                    window.switchBorrowingCategory(parsed.category);
                }
            }

            if (parsed.mainFields) {
                Object.entries(parsed.mainFields).forEach(([name, val]) => {
                    if (name === 'owner_unit_id') {
                        const targetOwner = parsed.category === 'ruangan'
                            ? document.getElementById('brwOwnerUnitSelect')
                            : document.getElementById('brwServiceOwnerUnitSelect');
                        if (targetOwner && val !== undefined) targetOwner.value = val;
                        return;
                    }
                    const el = formEl.querySelector(`[name="${name}"]`);
                    if (el && val !== undefined && val !== null) {
                        el.value = val;
                        if (el.tagName === 'TEXTAREA') el.dispatchEvent(new Event('input', { bubbles: true }));
                    }
                });
            }

            if (Array.isArray(parsed.items) && parsed.items.length > 0) {
                while (root.querySelectorAll('.borrowing-item').length < parsed.items.length) {
                    document.getElementById('add-item').click();
                }
                const cards = root.querySelectorAll('.borrowing-item');
                parsed.items.forEach((it, idx) => {
                    const card = cards[idx];
                    if (!card) return;
                    const hidden = card.querySelector('.brw-asset-id-input');
                    const unitInp = card.querySelector('input[name$="[unit]"]');
                    const noteInp = card.querySelector('input[name$="[note]"]');
                    const picker = card.querySelector('[data-brw-picker]');
                    if (hidden) hidden.value = it.asset_id || '';
                    if (unitInp && it.unit) unitInp.value = it.unit;
                    if (noteInp) noteInp.value = it.note || '';
                    if (picker) syncPickerDisplay(picker);
                });
            }

            if (statusEl) statusEl.textContent = 'Draft sebelumnya dipulihkan';
            if (clearBtn) clearBtn.style.display = 'inline-flex';
        } catch (e) {}
    }

    window.clearBorrowingDraft = function () {
        if (!confirm('Yakin mau hapus draft peminjaman yang tersimpan dan mulai isi dari awal?')) return;
        localStorage.removeItem(BRW_DRAFT_KEY);
        window.location.reload();
    };

    function queueSaveDraft() {
        clearTimeout(saveTimer);
        saveTimer = setTimeout(saveBorrowingDraft, 450);
    }

    formEl?.addEventListener('input', queueSaveDraft);
    formEl?.addEventListener('change', queueSaveDraft);
    document.addEventListener('click', (e) => {
        if (e.target.closest('.brw-picker-opt') || e.target.closest('.remove-item')) {
            queueSaveDraft();
        }
    });
    formEl?.addEventListener('submit', () => {
        localStorage.removeItem(BRW_DRAFT_KEY);
    });

    restoreBorrowingDraft();
})();
</script>
@endpush
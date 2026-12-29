@extends('layouts.app')

@section('title', 'Manajemen Aset')
@section('page-title', 'Manajemen Aset')

@section('content')
<style>
    .view-toggle-wrapper {
        position: relative;
        z-index: 1;
        padding: 1rem 1.5rem 0.75rem;
        margin: 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
        background: var(--card-bg, #ffffff);
        border-bottom: 1px solid var(--border-color, #e2e8f0);
    }
    body.dark-mode .view-toggle-wrapper {
        background: #1e293b;
        border-bottom-color: #334155;
    }
    .view-toggle {
        display: inline-flex;
        flex-direction: row;
        align-items: center;
        background: var(--light-bg, #f1f5f9);
        border: 1px solid var(--border-color, #cbd5e1);
        border-radius: 13px;
        padding: 4px;
        gap: 4px;
    }
    .view-toggle-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.48rem;
        min-height: 40px;
        padding: 0.52rem 1rem;
        border-radius: 10px;
        text-decoration: none;
        font-size: 0.84rem;
        font-weight: 600;
        color: var(--text-secondary, #475569);
        background: transparent;
        border: 1px solid transparent;
        cursor: pointer;
        white-space: nowrap;
        transition: all 0.18s ease;
    }
    .view-toggle-btn .view-toggle-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: currentColor;
    }
    .view-toggle-btn .view-toggle-label {
        display: inline-block !important;
        font-weight: 700;
        letter-spacing: -0.01em;
    }
    .view-toggle-btn:hover {
        color: var(--primary-color, #2563eb);
        background: rgba(37, 99, 235, 0.07);
    }
    .view-toggle-btn.active {
        background: #ffffff;
        color: #2563eb;
        border-color: rgba(37, 99, 235, 0.25);
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.08);
    }
    .view-toggle-btn.active .view-toggle-label {
        color: #2563eb;
    }
    .view-toggle-hint {
        font-size: 0.78rem;
        color: var(--text-secondary, #64748b);
    }

    body.dark-mode .view-toggle {
        background: #0f172a;
        border-color: #334155;
    }
    body.dark-mode .view-toggle-btn {
        color: #94a3b8;
    }
    body.dark-mode .view-toggle-btn:hover {
        color: #93c5fd;
        background: rgba(59, 130, 246, 0.12);
    }
    body.dark-mode .view-toggle-btn.active {
        background: #1e293b;
        color: #60a5fa;
        border-color: rgba(96, 165, 250, 0.35);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.32);
    }
    body.dark-mode .view-toggle-btn.active .view-toggle-label {
        color: #60a5fa;
    }

    @media screen and (max-width: 768px) {
        .view-toggle-wrapper {
            padding: 0.85rem 1rem 0.75rem;
        }
        .view-toggle-hint {
            display: none;
        }
        .view-toggle {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(0, 1fr));
            gap: 4px;
        }
        .view-toggle-btn {
            flex-direction: column;
            gap: 0.25rem;
            min-height: 54px;
            padding: 0.45rem 0.3rem;
            font-size: 0.73rem;
            white-space: normal;
            text-align: center;
            line-height: 1.15;
        }
        .view-toggle-btn .view-toggle-label {
            display: block !important;
            font-size: 0.72rem;
        }
        .data-table-container .table-header {
            position: static !important;
            padding: 0.75rem 1rem !important;
            background: var(--card-bg, #ffffff) !important;
        }
        body.dark-mode .data-table-container .table-header {
            background: #1e293b !important;
        }
        .data-table-container .table-header > div {
            width: 100% !important;
            margin-left: 0 !important;
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 0.5rem !important;
        }
        .data-table-container .table-header > div > .btn {
            width: 100% !important;
            min-height: 40px !important;
            padding: 0.45rem 0.6rem !important;
            font-size: 0.8rem !important;
            justify-content: center !important;
            margin: 0 !important;
        }
        .data-table-container .table-header > div > .btn:only-child {
            grid-column: 1 / -1 !important;
        }
    }

    /* Sorot baris aktif saat disentuh/diklik (sangat membantu saat scroll horizontal di mobile) */
    .data-table-container table tbody tr {
        transition: background-color 0.16s ease, box-shadow 0.16s ease;
    }
    .data-table-container table tbody tr.is-row-highlighted,
    .data-table-container table tbody tr.is-row-highlighted > td {
        background-color: rgba(37, 99, 235, 0.12) !important;
    }
    .data-table-container table tbody tr.is-row-highlighted > td:first-child {
        box-shadow: inset 3.5px 0 0 #2563eb;
    }
    body.dark-mode .data-table-container table tbody tr.is-row-highlighted,
    body.dark-mode .data-table-container table tbody tr.is-row-highlighted > td {
        background-color: rgba(59, 130, 246, 0.22) !important;
    }
    body.dark-mode .data-table-container table tbody tr.is-row-highlighted > td:first-child {
        box-shadow: inset 3.5px 0 0 #60a5fa;
    }

    @media screen and (max-width: 768px) {
        .data-table-container .view-toggle-wrapper {
            padding: 0.65rem 0.85rem 0.5rem !important;
            gap: 0.45rem !important;
        }
        .data-table-container .table-header {
            padding: 0.55rem 0.85rem !important;
        }
        .data-table-container .table-header > div {
            width: 100% !important;
            margin-left: 0 !important;
            display: flex !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            gap: 0.4rem !important;
        }
        .data-table-container .table-header > div > .btn {
            flex: 1 1 0 !important;
            min-width: 0 !important;
            width: auto !important;
            min-height: 38px !important;
            padding: 0.4rem 0.5rem !important;
            font-size: 0.76rem !important;
            white-space: nowrap !important;
            justify-content: center !important;
            margin: 0 !important;
        }
        .data-table-container .table-header > div > a.btn[href*="assets-inv"]:not([href*="create"]) {
            flex: 0 0 auto !important;
            padding: 0.4rem 0.65rem !important;
        }
        .data-table-container table th,
        .data-table-container table td {
            padding: 0.48rem 0.6rem !important;
            font-size: 0.8rem !important;
        }
        .data-table-container table td img {
            width: 38px !important;
            height: 38px !important;
            border-radius: 7px !important;
        }
    }

    #bulkActionsBar,
    .bulk-actions-bar,
    .bulk-actions {
        display: none !important;
    }
    #bulkActionsBar.active,
    #bulkActionsBar.show,
    .bulk-actions-bar.active,
    .bulk-actions-bar.show,
    .bulk-actions.active,
    .bulk-actions.show {
        display: flex !important;
    }
    /* Tata letak rapi Tab Navigasi + Filter + Tombol Aksi Master Data Aset di Desktop */
    @media (min-width: 1024px) {
        .data-table-container .view-toggle-wrapper {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            padding: 0.85rem 1.25rem 0.65rem !important;
            background: var(--card-bg, #ffffff) !important;
            border-bottom: 1px solid var(--border-color, #e2e8f0) !important;
            position: relative !important;
            z-index: 2 !important;
        }
        .data-table-container .table-header {
            padding: 0.75rem 1.25rem !important;
            gap: 0.65rem !important;
            align-items: center !important;
            justify-content: space-between !important;
        }
        .data-table-container .table-header .table-title {
            display: none !important;
        }
        .data-table-container .table-header > div:last-child {
            width: 100% !important;
            display: flex !important;
            flex-wrap: wrap !important;
            align-items: center !important;
            gap: 0.55rem !important;
        }
        .data-table-container .table-header .search-box {
            flex: 1 1 180px !important;
            min-width: 165px !important;
            max-width: 230px !important;
        }
        .data-table-container .table-header .sinadas-select-wrap,
        .data-table-container .table-header select.form-control {
            width: auto !important;
            flex: 0 1 175px !important;
            min-width: 145px !important;
            max-width: 195px !important;
        }
        .data-table-container .table-header > div:last-child > a.btn:first-of-type {
            margin-left: auto !important;
        }
        .data-table-container .table-wrapper {
            margin-top: 0 !important;
            padding-top: 0 !important;
        }
    }
</style>

@if ($view === 'fisik')
<div class="bulk-action-bar" id="bulkActionBar">
    <p><span id="selectedCount">0</span> aset terpilih</p>
    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
        <button type="button" class="btn btn-secondary" id="btnToggleSelectAll" onclick="toggleSelectAllButton()">Pilih Semua</button>
        <button class="btn btn-secondary" onclick="exportSelected('pdf')">Export PDF</button>
        <button class="btn btn-success" onclick="exportSelected('excel')">Export Excel</button>
        <button class="btn" onclick="toggleBulkMode()">Batal</button>
        <button class="btn btn-danger" onclick="bulkDelete()">Hapus Terpilih</button>
    </div>
</div>
@endif

<div class="data-table-container">
        @php
        $scopeParam = !empty($isCrossUnitDirectory) ? ['scope' => 'all'] : [];
    @endphp
        @php
        $unitQuery = (!empty($isForeignUnit) && !empty($activeUnitId)) ? ['unit_id' => $activeUnitId] : [];
    @endphp
    <div class="view-toggle-wrapper">
        <div class="view-toggle" role="tablist" aria-label="Pilih Kategori Inventaris Aset">
            <a href="{{ route('assets-inv.index', $unitQuery) }}" class="view-toggle-btn {{ $view === 'semua' ? 'active' : '' }}" data-view="semua" role="tab" aria-selected="{{ $view === 'semua' ? 'true' : 'false' }}">
                <span class="view-toggle-label">Semua Aset</span>
            </a>
            <a href="{{ route('assets-inv.index', array_merge(['view' => 'fisik'], $unitQuery)) }}" class="view-toggle-btn {{ $view === 'fisik' ? 'active' : '' }}" data-view="fisik" role="tab" aria-selected="{{ $view === 'fisik' ? 'true' : 'false' }}">
                <span class="view-toggle-label">Aset Fisik</span>
            </a>
            @can('viewAny', App\Models\IntangibleAsset::class)
            <a href="{{ route('assets-inv.index', array_merge(['view' => 'non-fisik'], $unitQuery)) }}" class="view-toggle-btn {{ $view === 'non-fisik' ? 'active' : '' }}" data-view="non-fisik" role="tab" aria-selected="{{ $view === 'non-fisik' ? 'true' : 'false' }}">
                <span class="view-toggle-label">Aset Non-Fisik</span>
            </a>
            @endcan
        </div>

        <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
            @if (!empty($isForeignUnit))
                <span style="font-size: 0.78rem; font-weight: 700; color: #b45309; background: #fef3c7; padding: 0.35rem 0.7rem; border-radius: 8px; border: 1px solid #fcd34d;">
                    Mode Lihat Unit Lain (Baca Saja)
                </span>
                <a href="{{ route('assets-inv.index', array_filter(['view' => $view !== 'semua' ? $view : null])) }}" class="btn btn-primary" style="min-height: 34px; padding: 0.3rem 0.75rem; font-size: 0.78rem;">
                    &larr; Kembali ke Unit Saya
                </a>
            @else
                <span class="view-toggle-hint">Pilih tampilan daftar aset yang ingin dikelola</span>
            @endif
        </div>
    </div>

    @if ($view !== 'non-fisik')
    <div class="table-header">
        <h3 class="table-title">Manajemen Data Aset</h3>
        <div style="display: flex; gap: 0.55rem; align-items: center; flex-wrap: wrap; width: 100%;">
            <div class="search-box">
                <input type="text" class="search-input" id="assetSearch" placeholder="Cari aset..." value="{{ request('search') }}">
            </div>
            <select class="form-control" id="filterUnit" name="unit_id" style="width: auto; min-width: 210px;">
                @if (!empty($isGlobalRole))
                    <option value="">Semua Unit</option>
                @endif
                @foreach ($units as $unit)
                    @php
                        $isOwnUnit = auth()->user()?->unit_id && (int) $unit->id === (int) auth()->user()->unit_id;
                    @endphp
                    <option value="{{ $unit->id }}" {{ (int) ($activeUnitId ?? 0) === (int) $unit->id ? 'selected' : '' }}>
                        {{ $isOwnUnit ? 'Unit Saya: ' . $unit->name : 'Unit Lain: ' . $unit->name }}
                    </option>
                @endforeach
            </select>
            <select class="form-control" id="filterStatus" style="width: auto; min-width: 150px;">
                <option value="">Semua Status</option>
                <option value="Tersedia" {{ request('status') == 'Tersedia' ? 'selected' : '' }}>Tersedia / Aktif</option>
                <option value="Dipinjam" {{ request('status') == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                <option value="Maintenance" {{ request('status') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                @if ($view === 'semua')
                    <option value="Kadaluarsa" {{ request('status') == 'Kadaluarsa' ? 'selected' : '' }}>Kedaluwarsa</option>
                @endif
            </select>
            <select class="form-control" id="filterType" style="width: auto; min-width: 150px;">
                <option value="">Semua Jenis</option>
                @foreach ($assetTypes as $type)
                    <option value="{{ $type->code }}" {{ request('type') == $type->code ? 'selected' : '' }}>
                        {{ $type->name }}
                    </option>
                @endforeach
            </select>
            @if (request()->hasAny(['search', 'status', 'type']) || !empty($isForeignUnit) || (!empty($isGlobalRole) && request()->filled('unit_id')))
                <a href="{{ route('assets-inv.index', array_filter(['view' => $view !== 'semua' ? $view : null])) }}" class="btn btn-secondary">Reset</a>
            @endif
            <div style="margin-left: auto; display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
                <a href="{{ route('guides.flowchart', ['tab' => 'lifecycle']) }}" class="btn btn-secondary">Flowchart Aset</a>
                @if (empty($isForeignUnit))
                    @can('create', App\Models\Asset::class)
                        <a href="{{ route('assets-inv.create') }}" class="btn btn-primary">+ Tambah Aset</a>
                    @endcan
                @endif
            </div>
        </div>
    </div>
    @endif

    @if ($view === 'non-fisik')
        @include('intangible-assets.partials.listing', [
            'items' => $nonFisikItems ?? collect(),
            'categories' => \App\Models\IntangibleAsset::CATEGORIES,
            'formAction' => route('assets-inv.index'),
            'resetUrl' => route('assets-inv.index', ['view' => 'non-fisik']),
            'keepViewParam' => true,
        ])
    @else
    <div class="table-wrapper">
        <table class="data-table" id="assetsTable">
            <thead>
                @if ($view === 'fisik')
                <tr>
                    <th class="col-checkbox" style="width: 40px;"><input type="checkbox" id="selectAll" onchange="toggleSelectAll(this)"></th>
                    <th>Gambar</th>
                    <th>Nama Aset</th>
                    <th>Jenis</th>
                    <th>Merek</th>
                    <th>Lokasi</th>
                    <th>{{ $isGrouped ? 'Kuantitas' : 'Kondisi' }}</th>
                    <th>{{ $isGrouped ? 'Ringkasan Status' : 'Status' }}</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
                @elseif($view === 'non-fisik')
                <tr>
                    <th>Kode Aset</th>
                    <th>Nama Aset</th>
                    <th>Kategori</th>
                    <th>Vendor / Penyedia</th>
                    <th>Hak / Lisensi</th>
                    <th>Masa Berlaku</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
                @else
                <tr>
                    <th>Tipe</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Unit</th>
                    <th>Kuantitas</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
                @endif
            </thead>
            <tbody>
                @if ($view === 'semua')
                @forelse($combined as $row)
                <tr>
                    <td><span class="status-badge {{ $row->type === 'Fisik' ? 'available' : 'borrowed' }}">{{ $row->type }}</span></td>
                    <td title="{{ $row->name }}">{{ \Illuminate\Support\Str::limit($row->name, 40, '...') }}</td>
                    <td>{{ $row->category_label }}</td>
                    <td title="{{ $row->unit_label }}">{{ \Illuminate\Support\Str::limit($row->unit_label, 35, '...') }}</td>
                    <td><span class="status-badge available">{{ $row->quantity }} unit</span></td>
                    <td>{{ $row->status_label }}</td>
                    <td><a href="{{ $row->detail_route }}" class="btn btn-secondary">Detail</a></td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center; padding:2rem;">Tidak ada data aset.</td>
                </tr>
                @endforelse
                @elseif($view === 'non-fisik')
                @forelse($nonFisikItems ?? [] as $item)
                <tr>
                    <td><strong>{{ $item->asset_code }}</strong></td>
                    <td title="{{ $item->name }}">{{ \Illuminate\Support\Str::limit($item->name, 40, '...') }}</td>
                    <td>
                        <span style="font-size: 0.85rem; background: var(--light-bg); padding: 0.2rem 0.5rem; border-radius: 4px; border: 1px solid var(--border-color);">
                            {{ \App\Models\IntangibleAsset::CATEGORIES[$item->category] ?? $item->category }}
                        </span>
                    </td>
                    <td title="{{ $item->vendor ?? '-' }}">{{ \Illuminate\Support\Str::limit($item->vendor ?? '-', 28, '...') }}</td>
                    <td>{{ $item->license_type ?? '-' }}</td>
                    <td>
                        @if ($item->expiry_date)
                            <div>{{ $item->expiry_date->format('d M Y') }}</div>
                            @if ($item->expiry_status_badge)
                                <span style="display: inline-block; margin-top: 0.25rem; padding: 0.15rem 0.5rem; font-size: 0.7rem; font-weight: 600; border-radius: 4px; background: {{ $item->expiry_status_badge['color'] }}20; color: {{ $item->expiry_status_badge['color'] }}; border: 1px solid {{ $item->expiry_status_badge['color'] }}40;">
                                    {{ $item->expiry_status_badge['label'] }}
                                </span>
                            @endif
                        @else
                            <span style="color: var(--text-secondary); font-style: italic;">Selamanya</span>
                        @endif
                    </td>
                    <td>
                        @php
                            $statusColor = match ($item->status) {
                                'Aktif' => '#10b981',
                                'Kadaluarsa' => '#ef4444',
                                'Ditangguhkan' => '#f59e0b',
                                'Dihentikan' => '#6b7280',
                                'Belum Aktif' => '#3b82f6',
                                default => '#6b7280',
                            };
                        @endphp
                        <span style="background: {{ $statusColor }}; color: white; padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.75rem; font-weight: 600; white-space: nowrap;">
                            {{ $item->status }}
                        </span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.25rem;">
                            @can('view', $item)
                                <a href="{{ route('intangible-assets.show', $item) }}" class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.85rem;">Detail</a>
                            @endcan
                            @can('delete', $item)
                                <form action="{{ route('intangible-assets.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus aset {{ $item->name }}?');" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 0.4rem 0.8rem; font-size: 0.85rem; background-color: #ef4444; color: white; border: none; border-radius: 4px; cursor: pointer;">Hapus</button>
                                </form>
                            @endcan
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center; padding:2rem;">Tidak ada data aset non-fisik.</td>
                </tr>
                @endforelse
                @else
                @if ($isGrouped)
                @forelse($grouped as $batch)
                <tr>
                    <td class="col-checkbox">
                        <input type="checkbox" class="asset-checkbox" value="{{ $batch->id }}" data-type="batch" onchange="updateSelectedCount()">
                    </td>
                    <td>
                        <img src="{{ $batch->assets->first()->image_url ?? asset('assets/default-asset-physical.png') }}" alt="{{ $batch->name }}" class="asset-image-preview" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                    </td>
                    <td>
                        <strong title="{{ $batch->name }}">{{ \Illuminate\Support\Str::limit($batch->name, 38, '...') }}</strong><br>
                        <small style="color: var(--text-secondary);" title="{{ $batch->model }}">{{ \Illuminate\Support\Str::limit($batch->model, 36, '...') }}</small>
                    </td>
                    <td>{{ $batch->assetType->name ?? '-' }}</td>
                    <td title="{{ $batch->brand }}">{{ \Illuminate\Support\Str::limit($batch->brand, 28, '...') }}</td>
                    @php
    $batchLocations = $batch->assets->map(fn ($u) => $u->locationModel?->name ?? $u->location)->filter()->unique()->values();
    $firstLoc = $batchLocations->first() ?? '-';
    $extraLocCount = max(0, $batchLocations->count() - 1);
@endphp
<td title="{{ $batchLocations->implode(', ') ?: '-' }}">
    <span>{{ \Illuminate\Support\Str::limit($firstLoc, 28, '...') }}</span>
    @if ($extraLocCount > 0)
        <small style="display:block;color:var(--text-secondary);font-size:0.74rem;">+{{ $extraLocCount }} lokasi lainnya</small>
    @endif
</td>
                    <td><span class="status-badge available">{{ $batch->assets_count }} unit</span></td>
                    <td style="font-size: 0.8rem; line-height: 1.6;">
                        {{ $batch->tersedia_count }} Tersedia
                        @if ($batch->dipinjam_count > 0)<br>{{ $batch->dipinjam_count }} Dipinjam @endif
                        @if ($batch->maintenance_count > 0)<br>{{ $batch->maintenance_count }} Maintenance @endif
                        @if ($batch->diganti_count > 0)<br><span style="color: #dc2626;">{{ $batch->diganti_count }} Diganti</span> @endif
                    </td>
                    <td><span class="price-display">{{ $batch->price === null ? 'Terbatas' : 'Rp ' . number_format($batch->price, 0, ',', '.') }}</span></td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('assets-inv.group-detail', ['batch_id' => $batch->id]) }}" class="btn btn-secondary">Detail ({{ $batch->assets_count }})</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" style="text-align: center; padding: 2rem;">
                        <div style="color: var(--text-secondary);">
                            <p style="font-size: 3rem; margin-bottom: 1rem;">📦</p>
                            <p>Tidak ada data aset.</p>
                            @can('create', App\Models\Asset::class)
                            <a href="{{ route('assets-inv.create') }}" class="btn btn-primary" style="margin-top: 1rem;">+ Tambah Aset Pertama</a>
                            @endcan
                        </div>
                    </td>
                </tr>
                @endforelse
                @else
                @forelse($assets as $asset)
                <tr>
                    <td class="col-checkbox">
                        <input type="checkbox" class="asset-checkbox" value="{{ $asset->id }}" data-type="asset" onchange="updateSelectedCount()">
                    </td>
                    <td><strong>{{ $asset->asset_id }}</strong></td>
                    <td>
                        <img src="{{ $asset->image_url }}" alt="{{ $asset->batch->name ?? 'Aset' }}" class="asset-image-preview" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                    </td>
                    <td title="{{ $asset->batch->name ?? '-' }}">{{ \Illuminate\Support\Str::limit($asset->batch->name ?? '-', 38, '...') }}</td>
                    <td>{{ $asset->batch->assetType->name ?? '-' }}</td>
                    <td title="{{ $asset->batch->brand ?? '-' }}">{{ \Illuminate\Support\Str::limit($asset->batch->brand ?? '-', 28, '...') }}</td>
                    <td>
                        @if ($asset->location_id)
                        {{ $asset->location_ref->name ?? '' }}
                        @if ($asset->location_detail) - {{ $asset->location_detail }} @endif
                        @else
                        {{ $asset->location }}
                        @endif
                    </td>
                    <td>
                        @php
                        $conditionClass = match ($asset->condition) {
                        'Baik' => 'available',
                        'Rusak Ringan' => 'borrowed',
                        'Rusak Berat' => 'maintenance',
                        default => 'pending',
                        };
                        @endphp
                        <span class="status-badge {{ $conditionClass }}">{{ $asset->condition }}</span>
                    </td>
                    <td>
                        @php
                        $statusClass = match ($asset->status) {
                        'Tersedia' => 'available',
                        'Dipinjam' => 'borrowed',
                        'Maintenance' => 'maintenance',
                        'Diganti' => 'rejected',
                        default => 'pending',
                        };
                        @endphp
                        <span class="status-badge {{ $statusClass }}">{{ $asset->status }}</span>
                    </td>
                    <td><span class="price-display">{{ $asset->batch->price === null ? 'Terbatas' : 'Rp ' . number_format($asset->batch->price, 0, ',', '.') }}</span></td>
                    <td>
                        <div class="action-buttons">
                            <button onclick="showAssetDetail({{ $asset->id }})" class="btn btn-secondary">Detail</button>
                            @can('update', $asset)
                            <a href="{{ route('assets-inv.edit', $asset) }}" class="btn btn-primary">Edit</a>
                            @endcan
                            @can('delete', $asset)
                            <form action="{{ route('assets-inv.destroy', $asset) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus aset ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                            @endcan
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" style="text-align: center; padding: 2rem;">
                        <div style="color: var(--text-secondary);">
                            <p style="font-size: 3rem; margin-bottom: 1rem;">📦</p>
                            <p>Tidak ada data aset.</p>
                            @can('create', App\Models\Asset::class)
                            <a href="{{ route('assets-inv.create') }}" class="btn btn-primary" style="margin-top: 1rem;">+ Tambah Aset Pertama</a>
                            @endcan
                        </div>
                    </td>
                </tr>
                @endforelse
                @endif
                @endif
            </tbody>
        </table>
    </div>

    @endif

    <div style="padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center;">
        <div style="color: var(--text-secondary); font-size: 0.875rem;">
            @if ($view === 'semua')
            Total: <strong>{{ $combined->count() }}</strong> grup aset (fisik + non-fisik)
            @elseif($view === 'non-fisik')
            Total: <strong>{{ $groupedNonFisik->count() }}</strong> grup aset non-fisik
            @else
            @if ($isGrouped)
            Total: <strong>{{ $grouped->sum('assets_count') }}</strong> unit aset ({{ $grouped->count() }} jenis barang)
            @else
            Total: <strong>{{ $assets->count() }}</strong> aset
            @endif
            @endif
        </div>
    </div>
</div>

{{-- 🔥 FIX #1: onclick DIHAPUS DARI TOMBOL (dulu bentrok dengan pointerup) --}}
<div class="easy-touch-button snap-right" id="easyTouchBtn">
    <img src="{{ asset('assets/logo-stti.png') }}" alt="Quick Menu">
</div>

<div class="easy-touch-menu" id="easyTouchMenu">
    @if ($view === 'fisik')
    <button type="button" class="menu-item" onclick="toggleBulkMode()" aria-label="Mode Pilih Banyak">
        <span class="et-label">Pilih Banyak</span>
        <span class="icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg></span>
    </button>
    @endif
    @can('create', App\Models\Asset::class)
    <button type="button" class="menu-item" onclick="window.location.href='{{ route('assets-inv.create') }}'" aria-label="Tambah Aset Baru">
        <span class="et-label">Tambah Aset</span>
        <span class="icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg></span>
    </button>
    @endcan
    <button type="button" class="menu-item" onclick="exportAssets()" aria-label="Ekspor Data Aset">
        <span class="et-label">Ekspor Data</span>
        <span class="icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg></span>
    </button>
</div>

<div id="assetDetailModal" class="modal" style="display: none;">
    <div class="modal-content" style="max-width: 800px;">
        <div class="modal-header">
            <h3 class="modal-title">Detail Aset</h3>
            <button class="close-modal" onclick="closeAssetModal()">×</button>
        </div>
        <div class="modal-body" id="assetDetailContent">
            <p style="text-align: center; padding: 2rem;">Loading...</p>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const tableContainers = document.querySelectorAll('.data-table-container table tbody');
    tableContainers.forEach(tbody => {
        tbody.addEventListener('click', (e) => {
            // Abaikan jika user menekan tombol, link, atau checkbox aksi di dalam sel
            if (e.target.closest('a, button, input, select, label')) return;
            const row = e.target.closest('tr');
            if (!row) return;

            const wasHighlighted = row.classList.contains('is-row-highlighted');
            tbody.querySelectorAll('tr.is-row-highlighted').forEach(r => r.classList.remove('is-row-highlighted'));
            if (!wasHighlighted) {
                row.classList.add('is-row-highlighted');
            }
        });
    });
});
</script>
@endsection

@push('styles')
<style>
    /* CSS Bulk Action */
    .bulk-action-bar {
        display: none;
        padding: 1rem 2rem;
        background-color: var(--primary-color);
        color: white;
        align-items: center;
        justify-content: space-between;
        animation: fadeIn 0.3s;
        margin: 0 2rem 1rem 2rem;
        border-radius: 8px;
    }

    .bulk-action-bar.active {
        display: flex;
    }

    .bulk-action-bar p {
        margin: 0;
        font-weight: 600;
    }

    .bulk-action-bar .btn {
        background-color: white;
        color: var(--primary-color);
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
    }

    .bulk-action-bar .btn-danger {
        background-color: #ef4444;
        color: white;
    }

    .bulk-action-bar .btn-success {
        background-color: #10b981;
        color: white;
    }

    .bulk-action-bar .btn-secondary {
        background-color: #64748b;
        color: white;
    }

    .bulk-action-bar .btn:hover {
        opacity: 0.8;
    }

    .data-table .col-checkbox {
        width: 40px;
        display: none;
    }

    .data-table.bulk-mode-active .col-checkbox {
        display: table-cell;
    }

    .page-container {
        width: 100%;
        max-width: 100%;
        overflow-x: hidden;
    }

    .table-actions {
        display: flex;
        gap: 1rem;
        align-items: center;
        flex-wrap: wrap;
    }

    @media screen and (max-width: 1024px) {
        .table-actions {
            flex-direction: column;
            width: 100%;
        }

        .table-actions .search-box,
        .table-actions .filter-select,
        .table-actions .btn {
            width: 100%;
        }
    }

    @media screen and (max-width: 768px) {
        .table-header {
            flex-direction: column;
            gap: 1rem;
        }

        .table-title {
            text-align: center;
        }
    }

    .table-wrapper {
        display: block !important;
        width: 100% !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
    }

    .data-table {
        min-width: 900px !important;
    }

    .content-area,
    .data-table-container {
        padding-bottom: 100px !important;
    }

        .easy-touch-button {
        position: fixed !important;
        width: 56px !important;
        height: 56px !important;
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;
        border: 2px solid rgba(255, 255, 255, 0.85) !important;
        border-radius: 50% !important;
        box-shadow: 0 10px 25px rgba(37, 99, 235, 0.35) !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        cursor: grab !important;
        z-index: 99999 !important;
        touch-action: none !important;
        user-select: none !important;
        transition: opacity 0.25s ease, transform 0.2s ease !important;
    }

    .easy-touch-button.faded {
        opacity: 0.55 !important;
    }

    .easy-touch-button:hover,
    .easy-touch-button:active {
        opacity: 1 !important;
        transform: scale(1.04);
    }

    .easy-touch-button img {
        width: 34px !important;
        height: 34px !important;
        padding: 4px !important;
        background: #ffffff !important;
        border-radius: 50% !important;
        object-fit: contain !important;
        pointer-events: none !important;
    }

    .easy-touch-button.snap-left {
        left: 20px !important;
        right: auto !important;
    }

    .easy-touch-button.snap-right {
        right: 20px !important;
        left: auto !important;
    }

    .easy-touch-menu {
        position: fixed !important;
        bottom: 158px !important;
        right: 20px !important;
        display: none !important;
        flex-direction: column !important;
        align-items: flex-end !important;
        gap: 10px !important;
        z-index: 99998 !important;
    }

    .easy-touch-menu.active {
        display: flex !important;
        animation: fadeInUp 0.2s ease-out !important;
    }

    .easy-touch-menu.snap-left {
        left: 20px !important;
        right: auto !important;
        align-items: flex-start !important;
    }

    .easy-touch-menu.snap-left .menu-item {
        flex-direction: row-reverse !important;
        padding: 6px 14px 6px 6px !important;
    }

    .easy-touch-menu .menu-item {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 10px !important;
        width: auto !important;
        min-width: max-content !important;
        height: 44px !important;
        padding: 6px 6px 6px 14px !important;
        background: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 999px !important;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.16) !important;
        color: #0f172a !important;
        font-family: 'Inter', sans-serif !important;
        font-size: 0.84rem !important;
        font-weight: 600 !important;
        white-space: nowrap !important;
        cursor: pointer !important;
    }

    .easy-touch-menu .menu-item .et-label {
        white-space: nowrap !important;
        line-height: 1 !important;
    }

    .easy-touch-menu .menu-item .icon {
        width: 32px !important;
        height: 32px !important;
        border-radius: 50% !important;
        background: #eff6ff !important;
        color: #2563eb !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex-shrink: 0 !important;
    }

    .easy-touch-menu .menu-item:hover,
    .easy-touch-menu .menu-item:active {
        background: #f8fafc !important;
        border-color: #2563eb !important;
        transform: translateY(-1px) !important;
    }

    body.dark-mode .easy-touch-menu .menu-item {
        background: #1e293b !important;
        border-color: #475569 !important;
        color: #f8fafc !important;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.5) !important;
    }

    body.dark-mode .easy-touch-menu .menu-item .icon {
        background: rgba(59, 130, 246, 0.25) !important;
        color: #93c5fd !important;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    /* Sorot baris aktif saat disentuh/diklik (sangat membantu saat scroll horizontal di mobile) */
    .data-table-container table tbody tr {
        transition: background-color 0.16s ease, box-shadow 0.16s ease;
    }
    .data-table-container table tbody tr.is-row-highlighted,
    .data-table-container table tbody tr.is-row-highlighted > td {
        background-color: rgba(37, 99, 235, 0.12) !important;
    }
    .data-table-container table tbody tr.is-row-highlighted > td:first-child {
        box-shadow: inset 3.5px 0 0 #2563eb;
    }
    body.dark-mode .data-table-container table tbody tr.is-row-highlighted,
    body.dark-mode .data-table-container table tbody tr.is-row-highlighted > td {
        background-color: rgba(59, 130, 246, 0.22) !important;
    }
    body.dark-mode .data-table-container table tbody tr.is-row-highlighted > td:first-child {
        box-shadow: inset 3.5px 0 0 #60a5fa;
    }

    @media screen and (max-width: 768px) {
        .data-table-container .view-toggle-wrapper {
            padding: 0.65rem 0.85rem 0.5rem !important;
            gap: 0.45rem !important;
        }
        .data-table-container .table-header {
            padding: 0.55rem 0.85rem !important;
        }
        .data-table-container .table-header > div {
            width: 100% !important;
            margin-left: 0 !important;
            display: flex !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            gap: 0.4rem !important;
        }
        .data-table-container .table-header > div > .btn {
            flex: 1 1 0 !important;
            min-width: 0 !important;
            width: auto !important;
            min-height: 38px !important;
            padding: 0.4rem 0.5rem !important;
            font-size: 0.76rem !important;
            white-space: nowrap !important;
            justify-content: center !important;
            margin: 0 !important;
        }
        .data-table-container .table-header > div > a.btn[href*="assets-inv"]:not([href*="create"]) {
            flex: 0 0 auto !important;
            padding: 0.4rem 0.65rem !important;
        }
        .data-table-container table th,
        .data-table-container table td {
            padding: 0.48rem 0.6rem !important;
            font-size: 0.8rem !important;
        }
        .data-table-container table td img {
            width: 38px !important;
            height: 38px !important;
            border-radius: 7px !important;
        }
    }

    #bulkActionsBar,
    .bulk-actions-bar,
    .bulk-actions {
        display: none !important;
    }
    #bulkActionsBar.active,
    #bulkActionsBar.show,
    .bulk-actions-bar.active,
    .bulk-actions-bar.show,
    .bulk-actions.active,
    .bulk-actions.show {
        display: flex !important;
    }
</style>
@endpush

@push('scripts')
<script>
    // Route disimpan di variabel — anti formatter-break
    const urlIndex = "{{ route('assets-inv.index') }}";
    const urlBulkDelete = "{{ route('assets.bulk-delete') }}";
    const urlExportPdf = "{{ route('reports.export.pdf') }}";
    const urlExportExcel = "{{ route('reports.export.excel') }}";

    let bulkModeActive = false;
    let selectedAssets = [];
    let isDragging = false;
    let hasDragged = false;
    let startX, startY, initialLeft, initialTop;
    let fadeTimeout;

    document.addEventListener('DOMContentLoaded', function() {
        const easyTouchBtn = document.getElementById('easyTouchBtn');
        const easyTouchMenu = document.getElementById('easyTouchMenu');

        if (easyTouchBtn) {
            easyTouchBtn.addEventListener('pointerdown', (e) => {
                isDragging = true;
                hasDragged = false;
                easyTouchBtn.style.cursor = 'grabbing';
                easyTouchBtn.classList.remove('faded');
                clearTimeout(fadeTimeout);

                const rect = easyTouchBtn.getBoundingClientRect();
                startX = e.clientX;
                startY = e.clientY;
                initialLeft = rect.left;
                initialTop = rect.top;

                easyTouchBtn.classList.remove('snap-left', 'snap-right');
                easyTouchBtn.style.right = 'auto';
                easyTouchBtn.style.bottom = 'auto';
                easyTouchBtn.style.left = `${initialLeft}px`;
                easyTouchBtn.style.top = `${initialTop}px`;

                easyTouchBtn.setPointerCapture(e.pointerId);
            });

            easyTouchBtn.addEventListener('pointermove', (e) => {
                if (!isDragging) return;

                const dx = e.clientX - startX;
                const dy = e.clientY - startY;

                if (Math.abs(dx) > 5 || Math.abs(dy) > 5) hasDragged = true;
                if (!hasDragged) return;

                let newLeft = initialLeft + dx;
                let newTop = initialTop + dy;

                const maxLeft = window.innerWidth - easyTouchBtn.offsetWidth;
                const maxTop = window.innerHeight - easyTouchBtn.offsetHeight;
                newLeft = Math.max(0, Math.min(newLeft, maxLeft));
                newTop = Math.max(0, Math.min(newTop, maxTop));

                easyTouchBtn.style.left = `${newLeft}px`;
                easyTouchBtn.style.top = `${newTop}px`;
            });

            easyTouchBtn.addEventListener('pointerup', (e) => {
                if (!isDragging) return;
                isDragging = false;
                easyTouchBtn.style.cursor = 'grab';
                try {
                    easyTouchBtn.releasePointerCapture(e.pointerId);
                } catch (err) {}

                // 🔥 FIX #3: Kalau bukan drag → berarti KLIK → toggle menu DI SINI
                if (!hasDragged) {
                    if (easyTouchMenu) easyTouchMenu.classList.toggle('active');
                    return;
                }

                // Snapping
                const btnCenter = easyTouchBtn.getBoundingClientRect().left + (easyTouchBtn.offsetWidth / 2);
                const screenCenter = window.innerWidth / 2;

                if (btnCenter < screenCenter) {
                    easyTouchBtn.style.left = '20px';
                    easyTouchBtn.style.right = 'auto';
                    easyTouchBtn.classList.add('snap-left');
                    easyTouchBtn.classList.remove('snap-right');
                    if (easyTouchMenu) easyTouchMenu.classList.add('snap-left');
                } else {
                    easyTouchBtn.style.left = 'auto';
                    easyTouchBtn.style.right = '20px';
                    easyTouchBtn.classList.add('snap-right');
                    easyTouchBtn.classList.remove('snap-left');
                    if (easyTouchMenu) easyTouchMenu.classList.remove('snap-left');
                }

                fadeTimeout = setTimeout(() => {
                    easyTouchBtn.classList.add('faded');
                }, 3000);
            });

            // Safety: reset kalau pointer dibatalkan browser
            easyTouchBtn.addEventListener('pointercancel', () => {
                isDragging = false;
                easyTouchBtn.style.cursor = 'grab';
            });
        }

        // Filter
        const searchInput = document.getElementById('assetSearch');
        if (searchInput) {
            searchInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    applyFilters();
                }
            });
        }
        if (document.getElementById('filterUnit')) document.getElementById('filterUnit').addEventListener('change', applyFilters);
        if (document.getElementById('filterStatus')) document.getElementById('filterStatus').addEventListener('change', applyFilters);
        if (document.getElementById('filterType')) document.getElementById('filterType').addEventListener('change', applyFilters);
    });

    // Tutup menu kalau klik di luar
    document.addEventListener('click', function(e) {
        const menu = document.getElementById('easyTouchMenu');
        const btn = document.getElementById('easyTouchBtn');
        if (menu && menu.classList.contains('active')) {
            if (!menu.contains(e.target) && !btn.contains(e.target)) {
                menu.classList.remove('active');
            } else if (e.target.closest('.menu-item')) {
                menu.classList.remove('active');
            }
        }
    });

    function applyFilters() {
        const search = document.getElementById('assetSearch').value;
        const status = document.getElementById('filterStatus').value;
        const type = document.getElementById('filterType').value;
        const unitId = document.getElementById('filterUnit').value;
        const params = new URLSearchParams();
        if (search) params.append('search', search);
        if (status) params.append('status', status);
        if (type) params.append('type', type);
        if (unitId) params.append('unit_id', unitId);
        const view = '{{ $view }}';
        if (view) params.append('view', view);
        window.location.href = urlIndex + '?' + params.toString();
    }

    function toggleBulkMode() {
        bulkModeActive = !bulkModeActive;
        const table = document.getElementById('assetsTable');
        const bulkBar = document.getElementById('bulkActionBar');
        if (!table || !bulkBar) return;

        if (bulkModeActive) {
            table.classList.add('bulk-mode-active');
            bulkBar.classList.add('active');
        } else {
            table.classList.remove('bulk-mode-active');
            bulkBar.classList.remove('active');
            document.querySelectorAll('.asset-checkbox').forEach(cb => cb.checked = false);
            const selectAll = document.getElementById('selectAll');
            if (selectAll) selectAll.checked = false;
            updateSelectedCount();
        }
    }

    function toggleSelectAllButton() {
        const allBoxes = Array.from(document.querySelectorAll('.asset-checkbox'));
        if (allBoxes.length === 0) return;
        const allCurrentlyChecked = allBoxes.every(cb => cb.checked);
        const nextState = !allCurrentlyChecked;
        allBoxes.forEach(cb => cb.checked = nextState);
        const selectAll = document.getElementById('selectAll');
        if (selectAll) selectAll.checked = nextState;
        updateSelectedCount();
    }

    function toggleSelectAll(selectAllCheckbox) {
        document.querySelectorAll('.asset-checkbox').forEach(cb => cb.checked = selectAllCheckbox.checked);
        updateSelectedCount();
    }

    function updateSelectedCount() {
        const allBoxes = Array.from(document.querySelectorAll('.asset-checkbox'));
        const checkboxes = allBoxes.filter(cb => cb.checked);
        selectedAssets = checkboxes.map(cb => cb.value);
        const countElement = document.getElementById('selectedCount');
        if (countElement) countElement.textContent = selectedAssets.length;

        const allChecked = allBoxes.length > 0 && checkboxes.length === allBoxes.length;
        const selectAll = document.getElementById('selectAll');
        if (selectAll) selectAll.checked = allChecked;

        const btnToggleAll = document.getElementById('btnToggleSelectAll');
        if (btnToggleAll) {
            btnToggleAll.textContent = allChecked ? 'Batal Pilih Semua' : 'Pilih Semua';
        }
    }

    function bulkDelete() {
        const checkboxes = document.querySelectorAll('.asset-checkbox:checked');
        const ids = [];
        const types = [];
        checkboxes.forEach(cb => {
            ids.push(cb.value);
            types.push(cb.dataset.type || 'asset');
        });

        if (ids.length === 0) {
            showToast('Pilih minimal satu aset terlebih dahulu', 'error');
            return;
        }
        if (!confirm(`Apakah Anda yakin ingin menghapus ${ids.length} aset/grup terpilih?`)) return;

        showLoading();
        fetch(urlBulkDelete, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    ids: ids,
                    types: types
                })
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.success) {
                    showToast(data.message, 'success');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    showToast(data.message || 'Gagal menghapus aset', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                showToast('Terjadi kesalahan pada server', 'error');
                console.error(error);
            });
    }

    function exportSelected(format) {
        const checkboxes = document.querySelectorAll('.asset-checkbox:checked');
        const ids = [];
        const types = [];
        checkboxes.forEach(cb => {
            ids.push(cb.value);
            types.push(cb.dataset.type || 'asset');
        });

        if (ids.length === 0) {
            showToast('Pilih minimal satu aset terlebih dahulu', 'error');
            return;
        }

        const idsParam = ids.join(',');
        const typesParam = types.join(',');
        let baseUrl = format === 'pdf' ? urlExportPdf : urlExportExcel;

        window.location.href = `${baseUrl}?type=assets&ids=${idsParam}&types=${typesParam}`;
        showToast(`Menyiapkan file ${format.toUpperCase()}...`, 'info');
    }

    function exportAssets() {
        window.location.href = urlExportExcel + '?type=assets';
    }

    function scrollToTop() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }
</script>
@endpush

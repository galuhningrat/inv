@extends('layouts.app')

@section('title', 'Detail Grup Aset')
@section('page-title', 'Detail Grup Aset')

@push('styles')
<style>
    .gd-title-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem 1.25rem;
    }
    .gd-title-bar .table-title {
        display: block !important;
        font-size: 1.05rem !important;
        line-height: 1.35 !important;
        margin: 0 !important;
        flex: 1 1 320px;
    }
    .gd-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        align-items: center;
    }
    .batch-meta-grid {
        display: grid !important;
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
        gap: 0.75rem 1.5rem !important;
    }
    .batch-meta-grid p {
        margin: 0 0 0.35rem !important;
        font-size: 0.88rem;
    }
    @media (max-width: 768px) {
        .gd-title-bar {
            padding: 0.9rem 1rem !important;
        }
        .gd-title-bar .table-title {
            flex: 1 1 100%;
            font-size: 0.98rem !important;
        }
        .gd-actions {
            width: 100%;
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 0.5rem !important;
        }
        .gd-actions .btn {
            width: 100% !important;
            min-height: 40px !important;
            font-size: 0.8rem !important;
            padding: 0.45rem 0.5rem !important;
            justify-content: center !important;
        }
        .batch-meta-card {
            margin: 0.75rem 1rem !important;
            padding: 0.85rem 1rem !important;
        }
        .batch-meta-grid {
            grid-template-columns: 1fr !important;
            gap: 0.45rem !important;
        }
        .batch-meta-grid p {
            display: flex;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.3rem 0;
            border-bottom: 1px dashed var(--border-color, #e2e8f0);
        }
        .data-table-container .table-wrapper {
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch !important;
        }
        .data-table-container .data-table {
            min-width: 680px !important;
        }
    }
</style>
@endpush

@section('content')
<div class="data-table-container">
    <div class="table-header gd-title-bar">
        <div class="sinadas-title-with-back">
            <x-back-button :href="route('assets-inv.index')" title="Kembali" />
            <h3 class="table-title">{{ $batch->name }} ({{ $batch->brand ?? $batch->assetType->name }}) —
            {{ $batch->assets->count() }} Unit
        </h3>
        </div>
        <div class="gd-actions">
            {{-- Tombol Cetak via Browser --}}
            @can('manage-qr-codes')
                <a href="{{ route('qrcodes.print-batch', ['batch_id' => $batch->id]) }}" target="_blank" class="btn btn-success">
                    🖨️ Cetak Semua QR
                </a>
                <a href="{{ route('qrcodes.pdf-batch', ['batch_id' => $batch->id]) }}" class="btn btn-danger">
                    📄 Export PDF Semua QR
                </a>
            @endcan

            @can('manage-asset-batches')
            <a href="{{ route('assets-inv.edit-batch', $batch->id) }}" class="btn btn-primary">✏️ Edit Info Batch</a>
            @endcan
            
        </div>
    </div>

    <div class="batch-meta-card" style="padding: 1.15rem 1.5rem; background: var(--light-bg); margin: 1rem 1.5rem; border-radius: 10px; border: 1px solid var(--border-color);">
        <div class="batch-meta-grid">
            <div>
                {{-- 🔥 SEMBUNYIKAN MEREK/TIPE JIKA KOSONG 🔥 --}}
                @if ($batch->brand || $batch->model)
                <p><strong>Merek / Tipe:</strong> {{ $batch->brand }} {{ $batch->model }}</p>
                @endif

                <p><strong>Jenis Aset:</strong> {{ $batch->assetType->name ?? '-' }}</p>

                {{-- 🔥 TAMPILKAN DATA SPESIFIK KATEGORI (JSON) DI SINI 🔥 --}}
                @php
                $schema = \App\Models\AssetType::getSchema($batch->assetType->code ?? '');
                $documentAsset = $batch->assets->first(fn ($asset) => \App\Support\AssetSensitiveData::canView(auth()->user(), $asset));
                $batchData = $batch->category_data ?? [];
                @endphp

                @foreach ($batchData as $key => $value)
                    @if (isset($schema[$key]) && !empty($value))
                <p style="margin-bottom: 0.25rem;">
                    <strong>{{ $schema[$key]['label'] ?? ucfirst($key) }}:</strong>
                    @if (($schema[$key]['type'] ?? '') === 'file' && $documentAsset)
                    @if(is_array($value))
                    @foreach ($value as $filePath)
                    <a href="{{ route('assets-inv.document.download', [$documentAsset, 'batch', $key, $loop->index]) }}">File {{ $loop->iteration }}</a>
                    @endforeach
                    @else
                    <a href="{{ route('assets-inv.document.download', [$documentAsset, 'batch', $key]) }}">Lihat Dokumen</a>
                    @endif
                    @elseif (($schema[$key]['type'] ?? '') === 'file')
                    Informasi terbatas
                    @elseif(is_array($value))
                    {{ implode(', ', $value) }}
                    @else
                    {{ $value }}
                    @endif
                </p>
                @endif
                @endforeach
            </div>
            <div>
                <p><strong>Harga Satuan:</strong> {{ $batch->price === null ? 'Terbatas' : 'Rp ' . number_format($batch->price, 0, ',', '.') }}</p>
                <p><strong>Tanggal Beli:</strong>
                    {{ $batch->purchase_date ? $batch->purchase_date->format('d M Y') : ($batch->price === null ? 'Terbatas' : '-') }}
                </p>
                @if ($batch->funding_source)
                <p><strong>Sumber Dana:</strong> {{ $batch->funding_source }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID Aset</th>
                    <th>Gambar</th>
                    <th>Nomor Identitas</th>
                    <th>Lokasi</th>
                    <th>Kondisi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($batch->assets as $unit)
                <tr>
                    <td><strong>{{ $unit->asset_id }}</strong></td>
                    <td>
                        <img src="{{ $unit->image_url }}" alt="{{ $batch->name }}"
                            style="width: 36px; height: 36px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border-color);">
                    </td>
                    <td>
                        {{-- 🔥 TAMPILKAN S/N ATAU IDENTITAS KHUSUS (Seperti No. Aksesion) 🔥 --}}
                        @if ($unit->serial_number)
                            <span>{{ $unit->serial_number }}</span>
                            @if ($unit->legacy_code)
                                <br><small style="color: var(--text-secondary);">Ref: {{ $unit->legacy_code }}</small>
                            @endif
                        @elseif ($unit->legacy_code)
                            <span style="color: var(--text-secondary);">{{ $unit->legacy_code }}</span>
                        @elseif(isset($unit->unit_data['nomor_aksesion']))
                            {{ $unit->unit_data['nomor_aksesion'] }}
                        @else
                            <span style="color: var(--text-secondary);">{{ \App\Support\AssetSensitiveData::canView(auth()->user(), $unit) ? '-' : 'Terbatas' }}</span>
                        @endif
                    </td>
                    <td>
                        @if ($unit->location_id)
                        {{ $unit->location_ref->name ?? '' }}
                        @if ($unit->location_detail)
                        - {{ $unit->location_detail }}
                        @endif
                        @else
                        {{ $unit->location ?? 'Tanpa Lokasi' }}
                        @endif
                    </td>
                    <td>
                        @php
                        $conditionClass = match ($unit->condition) {
                        'Baik' => 'available',
                        'Rusak Ringan' => 'borrowed',
                        'Rusak Berat' => 'maintenance',
                        default => 'pending',
                        };
                        @endphp
                        <span class="status-badge {{ $conditionClass }}">{{ $unit->condition }}</span>
                    </td>
                    <td>
                        @php
                        $statusClass = match ($unit->status) {
                        'Tersedia' => 'available',
                        'Dipinjam' => 'borrowed',
                        'Maintenance' => 'maintenance',
                        'Diganti' => 'rejected',
                        default => 'pending',
                        };
                        @endphp
                        <span class="status-badge {{ $statusClass }}">{{ $unit->status }}</span>
                    </td>
                    <td>
                        <div class="action-buttons" style="display: flex; gap: 0.4rem; flex-wrap: wrap;">
                            <a href="{{ route('assets-inv.show', $unit->id) }}" class="btn btn-secondary btn-sm"
                                title="Lihat Detail">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                Detail
                            </a>

                            <a href="{{ route('assets-inv.edit', $unit->id) }}" class="btn btn-primary btn-sm"
                                title="Edit Aset">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                </svg>
                                Edit
                            </a>

                            @can('delete', $unit)
                            <form action="{{ route('assets-inv.destroy', $unit) }}" method="POST"
                                style="display: inline;"
                                onsubmit="return confirm('Hapus 1 unit ({{ $unit->asset_id }}) dari total {{ $batch->assets->count() }} unit pada grup ini?\n\nUnit lain pada grup ini tidak akan terpengaruh.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus Aset">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <polyline points="3 6 5 6 21 6" />
                                        <path
                                            d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                        <line x1="10" y1="11" x2="10" y2="17" />
                                        <line x1="14" y1="11" x2="14" y2="17" />
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                            @endcan
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('styles')
<style>
    .btn-sm {
        padding: 0.3rem 0.7rem;
        font-size: 0.8rem;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        transition: all 0.2s ease;
        text-decoration: none;
        border: none;
        cursor: pointer;
        line-height: 1.4;
    }

    .btn-sm svg {
        flex-shrink: 0;
    }

    .btn-sm:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .btn-secondary {
        background: #6b7280;
        color: #fff;
    }

    .btn-secondary:hover {
        background: #4b5563;
        color: #fff;
    }

    .btn-primary {
        background: #2563eb;
        color: #fff;
    }

    .btn-primary:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .btn-danger {
        background: #dc2626;
        color: #fff;
    }

    .btn-danger:hover {
        background: #b91c1c;
        color: #fff;
    }

    .action-buttons {
        display: flex;
        gap: 0.4rem;
        flex-wrap: wrap;
    }

    @media (max-width: 480px) {
        .btn-sm {
            font-size: 0.7rem;
            padding: 0.2rem 0.5rem;
        }

        .btn-sm svg {
            width: 14px;
            height: 14px;
        }
    }
</style>
@endpush

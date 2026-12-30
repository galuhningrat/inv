@extends('layouts.app')

@section('title', 'Detail Aset')
@section('page-title', 'Detail Aset')

@push('styles')
<style>
    .ad-shell {
        max-width: 1120px;
        margin: 0 auto;
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }
    body.dark-mode .ad-shell {
        background: #1e293b;
        border-color: #334155;
    }
    .ad-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid var(--border-color, #e2e8f0);
        background: var(--card-bg, #ffffff);
    }
    body.dark-mode .ad-topbar {
        background: #1e293b;
        border-bottom-color: #334155;
    }
    .ad-topbar-title {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .ad-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        min-height: 38px;
        padding: 0.42rem 0.9rem;
        border-radius: 9px;
        font-size: 0.82rem;
        font-weight: 600;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .ad-grid {
        display: grid;
        grid-template-columns: 270px minmax(0, 1fr);
        gap: 1.75rem;
        padding: 1.5rem;
        align-items: start;
    }
    .ad-sidebar-col {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .ad-media-box,
    .ad-qr-box {
        background: var(--light-bg, #f8fafc);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 14px;
        padding: 1rem;
        text-align: center;
    }
    body.dark-mode .ad-media-box,
    body.dark-mode .ad-qr-box {
        background: #0f172a;
        border-color: #334155;
    }
    .ad-media-box img {
        width: 100%;
        height: 195px;
        object-fit: contain;
        border-radius: 8px;
        display: block;
    }
    .ad-qr-caption {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        color: var(--text-secondary);
        text-transform: uppercase;
        margin: 0 0 0.75rem;
    }
    .ad-qr-canvas-holder {
        display: inline-flex;
        padding: 10px;
        background: #ffffff;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
    }
    .ad-qr-token-text {
        margin: 0.65rem 0 0;
        font-family: monospace;
        font-size: 0.76rem;
        color: var(--text-secondary);
        word-break: break-all;
    }

    .ad-main-col {
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }
    .ad-hero-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.85rem;
        padding-bottom: 1.1rem;
        border-bottom: 1px solid var(--border-color, #e2e8f0);
    }
    body.dark-mode .ad-hero-header {
        border-bottom-color: #334155;
    }
    .ad-asset-name {
        margin: 0 0 0.45rem;
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--text-primary);
        line-height: 1.25;
        overflow-wrap: anywhere;
    }
    .ad-badges-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.45rem;
    }
    .ad-primary-actions {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .ad-primary-actions .btn,
    .ad-primary-actions form {
        margin: 0;
    }
    .ad-primary-actions .btn {
        min-height: 40px;
        padding: 0.45rem 0.95rem;
        border-radius: 9px;
        font-size: 0.84rem;
        font-weight: 600;
    }

    .ad-section-card {
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 14px;
        padding: 1.25rem;
    }
    body.dark-mode .ad-section-card {
        background: #0f172a;
        border-color: #334155;
    }
    .ad-section-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        margin-bottom: 1rem;
        padding-bottom: 0.6rem;
        border-bottom: 1px solid var(--border-color, #e2e8f0);
    }
    body.dark-mode .ad-section-head {
        border-bottom-color: #1e293b;
    }
    .ad-section-title {
        margin: 0;
        font-size: 0.96rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .ad-kv-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.85rem 1.25rem;
    }
    .ad-kv-item {
        min-width: 0;
    }
    .ad-kv-label {
        display: block;
        font-size: 0.73rem;
        font-weight: 600;
        color: var(--text-secondary);
        margin-bottom: 0.2rem;
    }
    .ad-kv-val {
        font-size: 0.9rem;
        font-weight: 700;
        color: var(--text-primary);
        overflow-wrap: anywhere;
    }

    .ad-qr-tiles {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.75rem;
    }
    .ad-qr-tile {
        background: var(--light-bg, #f8fafc);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 10px;
        padding: 0.72rem 0.9rem;
        min-width: 0;
    }
    body.dark-mode .ad-qr-tile {
        background: #1e293b;
        border-color: #334155;
    }
    .ad-qr-tile-label {
        display: block;
        font-size: 0.69rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: var(--text-secondary);
        margin-bottom: 0.22rem;
    }
    .ad-qr-tile-val {
        font-size: 0.86rem;
        font-weight: 700;
        color: var(--text-primary);
        overflow-wrap: anywhere;
    }

    .ad-qr-controls {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.55rem;
        margin-top: 1.05rem;
        padding-top: 0.95rem;
        border-top: 1px dashed var(--border-color, #cbd5e1);
    }
    body.dark-mode .ad-qr-controls {
        border-top-color: #334155;
    }
    .ad-qr-btn-group {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.45rem;
    }
    .ad-qr-btn-group form {
        margin: 0;
    }
    .ad-qr-controls .btn {
        min-height: 38px;
        padding: 0.4rem 0.82rem;
        font-size: 0.8rem;
        font-weight: 600;
        border-radius: 8px;
    }

    @media (max-width: 768px) {
        .ad-shell {
            border-radius: 12px;
        }
        .ad-topbar {
            padding: 0.85rem 1rem !important;
            flex-direction: row !important;
            align-items: center !important;
        }
        .ad-topbar-title {
            display: block !important;
            font-size: 0.96rem !important;
        }
        .ad-back-btn {
            width: auto !important;
            padding: 0.36rem 0.72rem !important;
            font-size: 0.76rem !important;
            min-height: 34px !important;
        }
        .ad-grid {
            grid-template-columns: minmax(0, 1fr);
            padding: 1rem;
            gap: 1.15rem;
        }
        .ad-sidebar-col {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.65rem;
        }
        .ad-media-box,
        .ad-qr-box {
            padding: 0.75rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .ad-media-box img {
            height: 108px;
        }
        .ad-qr-canvas-holder {
            padding: 6px;
        }
        .ad-qr-canvas-holder canvas,
        .ad-qr-canvas-holder img {
            width: 96px !important;
            height: 96px !important;
        }
        .ad-asset-name {
            font-size: 1.25rem;
        }
        .ad-primary-actions {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.5rem;
        }
        .ad-primary-actions .btn,
        .ad-primary-actions form,
        .ad-primary-actions form .btn {
            width: 100%;
            min-height: 42px;
            justify-content: center;
        }
        .ad-kv-grid,
        .ad-qr-tiles {
            grid-template-columns: minmax(0, 1fr);
            gap: 0.65rem;
        }
        .ad-qr-controls {
            flex-direction: column;
            align-items: stretch;
        }
        .ad-sidebar-col {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 0.65rem !important;
        }
        .ad-media-box.is-placeholder {
            display: flex !important;
        }
        .ad-hero-header {
            flex-direction: row !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 0.65rem !important;
        }
        .ad-primary-actions {
            width: auto !important;
            flex-shrink: 0 !important;
        }
        .ad-primary-actions .btn {
            width: auto !important;
            padding: 0.48rem 0.85rem !important;
            font-size: 0.8rem !important;
            min-height: 38px !important;
        }
        .ad-qr-btn-group {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.45rem;
            width: 100%;
        }
        .ad-qr-btn-group > *:last-child:nth-child(odd) {
            grid-column: 1 / -1;
        }
        .ad-qr-btn-group .btn,
        .ad-qr-btn-group form,
        .ad-qr-btn-group form .btn {
            width: 100%;
            min-height: 42px;
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')
@php
    $backUrl = route('assets-inv.group-detail', ['batch_id' => $asset->asset_batch_id]);
    $schema = \App\Models\AssetType::getSchema($asset->batch->assetType->code ?? '');
    $hideGeneral = $schema['hide_general'] ?? false;
    $batchData = $asset->batch->category_data ?? [];
    $unitData = $asset->unit_data ?? [];
    $activeQr = $asset->qrCodes->firstWhere('status', 'Aktif') ?? $asset->qrCodes->sortByDesc('id')->first();
@endphp

<div class="ad-shell">
    <div class="ad-topbar">
        <div class="sinadas-title-with-back">
            <x-back-button :href="$backUrl" title="Kembali ke Grup" />
            <h3 class="ad-topbar-title">Detail Informasi Aset</h3>
        </div>
        
    </div>

    <div class="ad-grid">
        <div class="ad-sidebar-col">
            <div class="ad-media-box {{ $asset->image ? '' : 'is-placeholder' }}">
                <img src="{{ $asset->image_url }}" alt="{{ $asset->batch->name ?? 'Aset' }}">
            </div>

            @can('viewScan', $asset)
            <div class="ad-qr-box">
                <p class="ad-qr-caption">QR Code Aset</p>
                @if ($activeQr && $activeQr->scan_token_ciphertext)
                    <div class="ad-qr-canvas-holder">
                        <div id="qrCodeContainer"></div>
                    </div>
                @else
                    <div class="ad-qr-canvas-holder">
                        <span style="font-size: 0.78rem; color: var(--text-secondary);">Belum ada QR aktif</span>
                    </div>
                @endif
                <p class="ad-qr-token-text">{{ $activeQr?->code_content ?? $asset->qr_code ?? '-' }}</p>
            </div>
            @endcan
        </div>

        <div class="ad-main-col">
            <div class="ad-hero-header">
                <div>
                    <h2 class="ad-asset-name">{{ $asset->batch->name ?? '-' }}</h2>
                    <div class="ad-badges-row">
                        <span class="status-badge {{ $asset->status === 'Tersedia' ? 'available' : ($asset->status === 'Dipinjam' ? 'borrowed' : 'maintenance') }}">
                            {{ $asset->status }}
                        </span>
                        <span class="status-badge {{ $asset->condition === 'Baik' ? 'available' : ($asset->condition === 'Rusak Ringan' ? 'borrowed' : 'maintenance') }}">
                            Kondisi: {{ $asset->condition }}
                        </span>
                    </div>
                </div>

                <div class="ad-primary-actions">
                    @can('update', $asset)
                        <a href="{{ route('assets-inv.edit', $asset) }}" class="btn btn-primary">Edit Unit</a>
                    @endcan
                    @can('delete', $asset)
                        <form method="POST" action="{{ route('assets-inv.destroy', $asset) }}" onsubmit="return confirm('Hapus unit aset ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus Unit</button>
                        </form>
                    @endcan
                </div>
            </div>

            <div class="ad-section-card">
                <div class="ad-section-head">
                    <h4 class="ad-section-title">Informasi Umum</h4>
                </div>
                <div class="ad-kv-grid">
                    <div class="ad-kv-item">
                        <span class="ad-kv-label">Label Aset</span>
                        <span class="ad-kv-val">{{ $asset->asset_id }}</span>
                    </div>
                    <div class="ad-kv-item">
                        <span class="ad-kv-label">Unit Pemilik</span>
                        <span class="ad-kv-val">{{ $asset->unit->name ?? '-' }}</span>
                    </div>
                    <div class="ad-kv-item">
                        <span class="ad-kv-label">Jenis Kategori</span>
                        <span class="ad-kv-val">{{ $asset->batch->assetType->name ?? '-' }}</span>
                    </div>
                    @if (!$hideGeneral)
                        <div class="ad-kv-item">
                            <span class="ad-kv-label">Merek</span>
                            <span class="ad-kv-val">{{ $asset->batch->brand ?? '-' }}</span>
                        </div>
                        @if ($asset->legacy_code)
                            <div class="ad-kv-item">
                                <span class="ad-kv-label">Kode Inventaris Lama</span>
                                <span class="ad-kv-val">{{ $asset->legacy_code }}</span>
                            </div>
                        @endif
                        <div class="ad-kv-item">
                            <span class="ad-kv-label">Nomor Seri Pabrik (S/N)</span>
                            <span class="ad-kv-val">{{ $asset->serial_number ?: '-' }}</span>
                        </div>
                    @endif
                    <div class="ad-kv-item">
                        <span class="ad-kv-label">Lokasi Penempatan</span>
                        <span class="ad-kv-val">
                            @if ($asset->location_id)
                                {{ $asset->location_ref->name ?? '' }}
                                {{ $asset->location_detail ? '- ' . $asset->location_detail : '' }}
                            @else
                                {{ $asset->location ?? '-' }}
                            @endif
                        </span>
                    </div>
                    <div class="ad-kv-item">
                        <span class="ad-kv-label">Tanggal Pembelian</span>
                        <span class="ad-kv-val">{{ $asset->batch->purchase_date ? $asset->batch->purchase_date->format('d F Y') : ($asset->batch->price === null ? 'Terbatas' : '-') }}</span>
                    </div>
                    <div class="ad-kv-item">
                        <span class="ad-kv-label">Harga Satuan</span>
                        <span class="ad-kv-val">{{ $asset->batch->price === null ? 'Terbatas' : 'Rp ' . number_format($asset->batch->price, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            @if (count($batchData) > 0 || count($unitData) > 0)
            <div class="ad-section-card">
                <div class="ad-section-head">
                    <h4 class="ad-section-title">Spesifikasi Khusus Kategori</h4>
                </div>
                <div class="ad-kv-grid">
                    @foreach ($batchData as $key => $value)
                        @if (isset($schema[$key]) && !empty($value))
                        <div class="ad-kv-item">
                            <span class="ad-kv-label">{{ $schema[$key]['label'] ?? $key }}</span>
                            <span class="ad-kv-val">
                                @if (($schema[$key]['type'] ?? '') === 'file')
                                    @if (is_array($value))
                                        @foreach ($value as $filePath)
                                            <a href="{{ route('assets-inv.document.download', [$asset, 'batch', $key, $loop->index]) }}">File {{ $loop->iteration }}</a>
                                        @endforeach
                                    @else
                                        <a href="{{ route('assets-inv.document.download', [$asset, 'batch', $key]) }}">Lihat Dokumen</a>
                                    @endif
                                @else
                                    {{ is_array($value) ? implode(', ', $value) : $value }}
                                @endif
                            </span>
                        </div>
                        @endif
                    @endforeach

                    @foreach ($unitData as $key => $value)
                        @if (isset($schema[$key]) && !empty($value))
                        <div class="ad-kv-item">
                            <span class="ad-kv-label">{{ $schema[$key]['label'] ?? $key }}</span>
                            <span class="ad-kv-val">
                                @if (($schema[$key]['type'] ?? '') === 'file')
                                    @if (is_array($value))
                                        @foreach ($value as $filePath)
                                            <a href="{{ route('assets-inv.document.download', [$asset, 'unit', $key, $loop->index]) }}">File {{ $loop->iteration }}</a>
                                        @endforeach
                                    @else
                                        <a href="{{ route('assets-inv.document.download', [$asset, 'unit', $key]) }}">Lihat Dokumen</a>
                                    @endif
                                @else
                                    {{ is_array($value) ? implode(', ', $value) : $value }}
                                @endif
                            </span>
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>
            @endif

            @can('viewScan', $asset)
            <div class="ad-section-card">
                <div class="ad-section-head">
                    <h4 class="ad-section-title">Informasi &amp; Kontrol QR Code</h4>
                    @if ($activeQr)
                        <span class="status-badge {{ $activeQr->status === 'Aktif' ? 'available' : 'maintenance' }}">{{ $activeQr->status }}</span>
                    @endif
                </div>

                @if ($activeQr)
                    <div class="ad-qr-tiles">
                        <div class="ad-qr-tile">
                            <span class="ad-qr-tile-label">ID QR Code</span>
                            <span class="ad-qr-tile-val">{{ $activeQr->qr_code_id }}</span>
                        </div>
                        <div class="ad-qr-tile">
                            <span class="ad-qr-tile-label">Kode Konten</span>
                            <span class="ad-qr-tile-val">{{ $activeQr->code_content }}</span>
                        </div>
                        <div class="ad-qr-tile">
                            <span class="ad-qr-tile-label">Status QR</span>
                            <span class="ad-qr-tile-val">{{ $activeQr->status }}</span>
                        </div>
                        <div class="ad-qr-tile">
                            <span class="ad-qr-tile-label">Dibuat Pada</span>
                            <span class="ad-qr-tile-val">{{ $activeQr->created_at?->locale('id')->translatedFormat('d F Y H:i') ?? '-' }}</span>
                        </div>
                    </div>

                    @can('manage-qr-codes', $asset)
                    <div class="ad-qr-controls">
                        <div class="ad-qr-btn-group">
                            <a href="{{ route('qrcodes.print', $activeQr) }}" target="_blank" class="btn btn-secondary">Cetak QR Code</a>
                            <a href="{{ route('qrcodes.export-pdf', $activeQr) }}" class="btn btn-secondary">Export PDF</a>
                            <form method="POST" action="{{ route('qrcodes.toggle-status', $activeQr) }}">
                                @csrf
                                <button type="submit" class="btn btn-secondary">
                                    {{ $activeQr->status === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                            @if ($activeQr->status === 'Aktif')
                                <form method="POST" action="{{ route('qrcodes.regenerate-token', $activeQr) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary">Regenerasi Token</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('qrcodes.destroy', $activeQr) }}" onsubmit="return confirm('Hapus QR Code ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus QR</button>
                            </form>
                        </div>
                    </div>
                    @endcan
                @else
                    <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Aset ini belum memiliki QR Code aktif.</p>
                    @can('manage-qr-codes', $asset)
                    <div class="ad-qr-controls">
                        <div class="ad-qr-btn-group">
                            <form method="POST" action="{{ route('assets.generate-qrcode') }}">
                                @csrf
                                <button type="submit" class="btn btn-primary">+ Buat QR Code Sekarang</button>
                            </form>
                        </div>
                    </div>
                    @endcan
                @endif
            </div>
            @endcan
        </div>
    </div>
</div>
@endsection

@push('scripts')
@can('viewScan', $asset)
<script>
document.addEventListener('DOMContentLoaded', function() {
    const qrContainer = document.getElementById('qrCodeContainer');
    const qrUrl = @json($activeQr && $activeQr->scan_token_ciphertext ? \App\Support\QrScanToken::url($activeQr) : null);
    if (qrContainer && qrUrl && typeof QRCode !== 'undefined') {
        new QRCode(qrContainer, {
            text: qrUrl,
            width: 148,
            height: 148,
            correctLevel: QRCode.CorrectLevel.H
        });
    }
});
</script>
@endcan
@endpush
@extends('layouts.app')

@section('title', 'Detail Aset')
@section('page-title', 'Detail Aset')

@push('styles')
<style>
    .asset-detail-main * {
        overflow-wrap: anywhere;
    }
    @media (max-width: 768px) {
        .asset-detail-layout {
            padding: 0.9rem 1rem !important;
            gap: 1rem !important;
        }
        /* Foto Aset & QR Code sejajar 2 kolom ringkas di Mobile agar hemat ruang vertikal */
        .asset-detail-media {
            width: 100% !important;
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 0.65rem !important;
        }
        .asset-detail-media > div {
            padding: 0.75rem !important;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .asset-detail-media img {
            height: 110px !important;
        }
        .asset-detail-media #qrCodeContainer canvas,
        .asset-detail-media #qrCodeContainer img {
            width: 105px !important;
            height: 105px !important;
        }
        .asset-detail-main {
            min-width: 0 !important;
            width: 100% !important;
        }
        .asset-detail-main h2 {
            font-size: 1.2rem !important;
            line-height: 1.3 !important;
        }
        /* 3 Tombol Aksi Utama (Edit Unit, Cetak QR, Export PDF QR) sejajar 1 baris 3 kolom */
        .asset-detail-actions {
            width: 100% !important;
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 0.45rem !important;
        }
        .asset-detail-actions > a.btn,
        .asset-detail-actions > button.btn {
            width: 100% !important;
            min-height: 40px !important;
            padding: 0.4rem 0.35rem !important;
            font-size: 0.82rem !important;
            justify-content: center !important;
            margin: 0 !important;
        }
        .asset-detail-actions > .asset-delete-form {
            grid-column: 1 / -1 !important;
            margin-top: 0.5rem !important;
            padding-top: 0.55rem !important;
            border-top: 1px dashed var(--border-color, #cbd5e1) !important;
            width: 100% !important;
        }
        .asset-detail-actions > .asset-delete-form button {
            width: 100% !important;
            min-height: 40px !important;
            font-size: 0.82rem !important;
            justify-content: center !important;
        }
        .asset-detail-main [style*="grid-template-columns: 1fr 1fr"],
        .asset-detail-main [style*="grid-template-columns: repeat(2"] {
            grid-template-columns: 1fr !important;
            gap: 0.65rem !important;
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

<div class="data-table-container" style="max-width: 1100px; margin: 0 auto;">
    <div class="table-header">
        <h3 class="table-title">Detail Informasi Aset</h3>
        <a href="{{ $backUrl }}" class="btn btn-secondary">← Kembali ke Grup</a>
    </div>

    <div class="asset-detail-layout" style="padding: 2rem; display: flex; gap: 2rem; align-items: flex-start; flex-wrap: wrap;">

        {{-- 🔥 KOLOM KIRI: FOTO & QR CODE 🔥 --}}
        <div class="asset-detail-media" style="width: 280px; flex-shrink: 0; display: flex; flex-direction: column; gap: 1.5rem;">

            {{-- Foto Aset --}}
            <div
                style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1rem; text-align: center;">
                <img src="{{ $asset->image_url }}" alt="{{ $asset->batch->name ?? 'Aset' }}"
                    style="width: 100%; height: 220px; object-fit: contain; border-radius: 8px;">
            </div>

            {{-- QR Code --}}
            <div
                style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.5rem; text-align: center; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                <h5 style="margin-top: 0; margin-bottom: 1rem; font-size: 0.9rem; color: #64748b;">QR CODE ASET</h5>
                <div id="qrCodeContainer" style="display: flex; justify-content: center;"></div>
                <p style="margin-top: 1rem; font-family: monospace; font-size: 0.8rem; color: #94a3b8;">
                    {{ $asset->qr_code }}
                </p>
            </div>

        </div>

        {{-- 🔥 KOLOM KANAN: INFORMASI 🔥 --}}
        <div class="asset-detail-main" style="flex: 1; min-width: 300px;">

            {{-- Header & Tombol Aksi --}}
            <div
                style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <h2 style="margin: 0 0 0.5rem; font-size: 1.75rem; color: var(--text-primary);">
                        {{ $asset->batch->name ?? '-' }}
                    </h2>
                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                        <span
                            class="status-badge {{ $asset->status === 'Tersedia' ? 'available' : 'borrowed' }}">{{ $asset->status }}</span>
                        <span
                            class="status-badge {{ $asset->condition === 'Baik' ? 'available' : 'maintenance' }}">Kondisi:
                            {{ $asset->condition }}</span>
                    </div>
                </div>

                <div class="btn-group asset-detail-actions" style="margin: 0; flex-wrap: wrap; gap: 0.5rem;">
                    @can('update', $asset)
                    <a href="{{ route('assets-inv.edit', $asset->id) }}" class="btn btn-primary">✏️ Edit Unit</a>
                    @endcan

                    {{-- 🔥 TOMBOL CETAK & EXPORT PDF SINGLE 🔥 --}}
                    @can('manage-qr-codes')
                    @if ($asset->qrCodes->firstWhere('status', 'Aktif'))
                    {{-- Cetak via Browser --}}
                    <a href="{{ route('qrcodes.print', $asset->qrCodes->firstWhere('status', 'Aktif')) }}" class="btn btn-secondary" target="_blank">🖨️ Cetak QR</a>

                    {{-- Export PDF --}}
                    <a href="{{ route('qrcodes.pdf', $asset->qrCodes->firstWhere('status', 'Aktif')) }}" class="btn btn-danger">📄 Export PDF QR</a>
                    @else
                    <button class="btn btn-secondary" disabled>QR Belum Tersedia</button>
                    @endif
                    @endcan

                    @can('delete', $asset)
                    <form class="asset-delete-form" action="{{ route('assets-inv.destroy', $asset) }}" method="POST" style="display: inline;"
                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus aset ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">🗑️ Hapus</button>
                    </form>
                    @endcan
                </div>
            </div>

            {{-- Blok Informasi Umum --}}
            <div
                style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                <h4
                    style="margin-top: 0; margin-bottom: 1.25rem; font-size: 1rem; color: #1e293b; border-bottom: 2px solid #f1f5f9; padding-bottom: 0.5rem;">
                    📋 Informasi Umum</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; font-size: 0.9rem;">
                    <p><span style="color: #64748b;">Label Aset:</span><br><strong>{{ $asset->asset_id }}</strong></p>
                    <p><span style="color: #64748b;">Jenis
                            Kategori:</span><br><strong>{{ $asset->batch->assetType->name ?? '-' }}</strong></p>

                    @if (!$hideGeneral)
                    <p><span
                            style="color: #64748b;">Merek:</span><br><strong>{{ $asset->batch->brand ?? '-' }}</strong>
                    </p>
                    @if ($asset->legacy_code)
                    <p><span style="color: #64748b;">Kode Inventaris Lama:</span><br><strong>{{ $asset->legacy_code }}</strong></p>
                    @endif
                    <p><span style="color: #64748b;">Nomor Seri Pabrik (S/N):</span><br><strong>{{ $asset->serial_number ?: '-' }}</strong></p>
                    @endif

                    <p><span style="color: #64748b;">Lokasi:</span><br>
                        <strong>
                            @if ($asset->location_id)
                            {{ $asset->location_ref->name ?? '' }}
                            {{ $asset->location_detail ? '- ' . $asset->location_detail : '' }}
                            @else
                            {{ $asset->location ?? '-' }}
                            @endif
                        </strong>
                    </p>
                    <p><span style="color: #64748b;">Tanggal
                            Pembelian:</span><br><strong>{{ $asset->batch->purchase_date ? $asset->batch->purchase_date->format('d F Y') : ($asset->batch->price === null ? 'Terbatas' : '-') }}</strong>
                    </p>
                    <p><span style="color: #64748b;">Harga Satuan:</span><br><strong
                            style="color: var(--primary-color);">{{ $asset->batch->price === null ? 'Terbatas' : 'Rp ' . number_format($asset->batch->price, 0, ',', '.') }}</strong></p>
                </div>
            </div>

            {{-- Blok Informasi & Kontrol QR Code --}}
            @can('viewScan', $asset)
            <div class="asset-qr-detail-card" style="background: var(--card-bg, #fff); border: 1px solid var(--border-color, #e2e8f0); border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1.15rem; border-bottom: 2px solid var(--border-color, #f1f5f9); padding-bottom: 0.55rem;">
                    <h4 style="margin: 0; font-size: 1rem; color: var(--text-primary, #1e293b);">Informasi &amp; Kontrol QR Code</h4>
                    @if ($activeQr)
                        <span class="status-badge {{ $activeQr->status === 'Aktif' ? 'available' : 'maintenance' }}">{{ $activeQr->status }}</span>
                    @endif
                </div>

                @if ($activeQr)
                    <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.85rem; font-size: 0.9rem;">
                        <div style="background: var(--light-bg, #f8fafc); border: 1px solid var(--border-color, #e2e8f0); border-radius: 9px; padding: 0.75rem 0.9rem;">
                            <span style="display: block; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; color: var(--text-secondary, #64748b); margin-bottom: 0.2rem;">ID QR Code</span>
                            <strong style="color: var(--text-primary);">{{ $activeQr->qr_code_id }}</strong>
                        </div>
                        <div style="background: var(--light-bg, #f8fafc); border: 1px solid var(--border-color, #e2e8f0); border-radius: 9px; padding: 0.75rem 0.9rem;">
                            <span style="display: block; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; color: var(--text-secondary, #64748b); margin-bottom: 0.2rem;">Kode Konten</span>
                            <strong style="font-family: monospace; color: var(--text-primary); word-break: break-all;">{{ $activeQr->code_content }}</strong>
                        </div>
                        <div style="background: var(--light-bg, #f8fafc); border: 1px solid var(--border-color, #e2e8f0); border-radius: 9px; padding: 0.75rem 0.9rem;">
                            <span style="display: block; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; color: var(--text-secondary, #64748b); margin-bottom: 0.2rem;">Status QR</span>
                            <span class="status-badge {{ $activeQr->status === 'Aktif' ? 'available' : 'maintenance' }}">{{ $activeQr->status }}</span>
                        </div>
                        <div style="background: var(--light-bg, #f8fafc); border: 1px solid var(--border-color, #e2e8f0); border-radius: 9px; padding: 0.75rem 0.9rem;">
                            <span style="display: block; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; color: var(--text-secondary, #64748b); margin-bottom: 0.2rem;">Dibuat Pada</span>
                            <strong style="color: var(--text-primary);">{{ $activeQr->created_at?->locale('id')->translatedFormat('d F Y H:i') ?? '-' }}</strong>
                        </div>
                    </div>

                    @can('manage-qr-codes')
                    <div style="display: flex; flex-wrap: wrap; gap: 0.55rem; margin-top: 1.15rem; padding-top: 1rem; border-top: 1px dashed var(--border-color, #cbd5e1);">
                        <form action="{{ route('qrcodes.toggle-status', $activeQr) }}" method="POST" style="margin: 0;">
                            @csrf
                            <button type="submit" class="btn {{ $activeQr->status === 'Aktif' ? 'btn-warning' : 'btn-success' }}">
                                {{ $activeQr->status === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>

                        @if ($activeQr->status === 'Aktif')
                        <form action="{{ route('qrcodes.regenerate-token', $activeQr) }}" method="POST" style="margin: 0;"
                            onsubmit="return confirm('Token lama akan langsung tidak berlaku. Lanjutkan regenerasi?')">
                            @csrf
                            <button type="submit" class="btn btn-warning">Regenerasi Token</button>
                        </form>
                        @endif

                        <a href="{{ route('qrcodes.print', $activeQr) }}" class="btn btn-primary" target="_blank">Cetak QR Code</a>
                        <a href="{{ route('qrcodes.pdf', $activeQr) }}" class="btn btn-secondary">Export PDF</a>

                        <form action="{{ route('qrcodes.destroy', $activeQr) }}" method="POST" style="margin: 0;"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus QR Code ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus QR</button>
                        </form>
                    </div>
                    @endcan
                @else
                    <p style="margin: 0; color: var(--text-secondary); font-size: 0.9rem;">Aset ini belum memiliki QR Code aktif.</p>
                    @can('manage-qr-codes')
                    <div style="margin-top: 0.9rem;">
                        <form action="{{ route('assets.generate-qrcode') }}" method="POST" style="margin: 0;">
                            @csrf
                            <input type="hidden" name="asset_id" value="{{ $asset->id }}">
                            <button type="submit" class="btn btn-primary">+ Buat QR Code Sekarang</button>
                        </form>
                    </div>
                    @endcan
                @endif
            </div>
            @endcan

            {{-- Blok Spesifikasi Dinamis --}}
            @if (count($batchData) > 0 || count($unitData) > 0)
            <div
                style="background: #f0f9ff; border: 1px solid #bae6fd; border-left: 4px solid #0ea5e9; border-radius: 8px; padding: 1.5rem; margin-bottom: 1.5rem;">
                <h4 style="margin-top: 0; margin-bottom: 1.25rem; font-size: 1rem; color: #0369a1;">⚙️ Spesifikasi
                    Khusus Kategori</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; font-size: 0.9rem;">

                    @foreach ($batchData as $key => $value)
                    @if (isset($schema[$key]) && !empty($value))
                    <p><span style="color: #0369a1;">{{ $schema[$key]['label'] ?? $key }}:</span><br>
                        @if (($schema[$key]['type'] ?? '') === 'file')
                        @if (is_array($value))
                        @foreach ($value as $filePath)
                        <a href="{{ route('assets-inv.document.download', [$asset, 'batch', $key, $loop->index]) }}" target="_blank"
                            style="display: inline-block; margin: 2px 4px 2px 0; padding: 0.25rem 0.5rem; background: #0ea5e9; color: white; border-radius: 4px; font-size: 0.75rem; text-decoration: none;">📄
                            File {{ $loop->iteration }}</a>
                        @endforeach
                        @else
                        <a href="{{ route('assets-inv.document.download', [$asset, 'batch', $key]) }}" target="_blank"
                            style="display: inline-block; margin-top: 0.25rem; padding: 0.25rem 0.5rem; background: #0ea5e9; color: white; border-radius: 4px; font-size: 0.75rem; text-decoration: none;">📄
                            Lihat Dokumen</a>
                        @endif
                        @else
                        <strong>{{ $value }}</strong>
                        @endif
                    </p>
                    @endif
                    @endforeach

                    @foreach ($unitData as $key => $value)
                    @if (isset($schema[$key]) && !empty($value))
                    <p><span style="color: #0369a1;">{{ $schema[$key]['label'] ?? $key }}:</span><br>
                        @if (($schema[$key]['type'] ?? '') === 'file')
                        <a href="{{ route('assets-inv.document.download', [$asset, 'unit', $key]) }}" target="_blank"
                            style="display: inline-block; margin-top: 0.25rem; padding: 0.25rem 0.5rem; background: #0ea5e9; color: white; border-radius: 4px; font-size: 0.75rem; text-decoration: none;">📄
                            Lihat Dokumen</a>
                        @else
                        <strong>{{ $value }}</strong>
                        @endif
                    </p>
                    @endif
                    @endforeach

                </div>
            </div>
            @endif

        </div>
    </div>
</div>
@endsection

@push('scripts')
@can('viewScan', $asset)
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const qrContainer = document.getElementById('qrCodeContainer');
        const qrUrl = @json($asset->qrCodes->firstWhere('status', 'Aktif') ? \App\Support\QrScanToken::url($asset->qrCodes->firstWhere('status', 'Aktif')) : null);

        if (qrContainer && qrUrl && typeof QRCode !== 'undefined') {
            new QRCode(qrContainer, {
                text: qrUrl,
                width: 150,
                height: 150,
                correctLevel: QRCode.CorrectLevel.H
            });
        }
    });

</script>
@endcan
@endpush

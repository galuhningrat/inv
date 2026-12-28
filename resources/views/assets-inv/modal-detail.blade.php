<div class="asset-detail-modal-content">
    @php
        $schema = \App\Models\AssetType::getSchema($asset->batch->assetType->code ?? '');
        $batchData = $asset->batch->category_data ?? [];
        $unitData = $asset->unit_data ?? [];
        $activeQr = $asset->qrCodes->firstWhere('status', 'Aktif') ?? $asset->qrCodes->sortByDesc('id')->first();
    @endphp

    <style>
        .asset-modal-hero {
            display: grid;
            grid-template-columns: 185px minmax(0, 1fr);
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .asset-modal-specs {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
        }
        .asset-qr-panel {
            margin: 1.5rem 0;
            padding: 1.25rem;
            background: var(--light-bg, #f8fafc);
            border: 1px solid var(--border-color, #cbd5e1);
            border-radius: 14px;
        }
        body.dark-mode .asset-qr-panel {
            background: #0f172a;
            border-color: #334155;
        }
        .asset-qr-grid {
            display: grid;
            grid-template-columns: 190px minmax(0, 1fr);
            gap: 1.25rem;
            align-items: center;
        }
        .asset-qr-box {
            text-align: center;
            padding: 0.9rem;
            background: #ffffff;
            border: 1px solid var(--border-color, #e2e8f0);
            border-radius: 12px;
        }
        .asset-qr-meta {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.65rem;
        }
        .asset-qr-meta-item {
            padding: 0.65rem 0.8rem;
            background: var(--card-bg, #ffffff);
            border: 1px solid var(--border-color, #e2e8f0);
            border-radius: 9px;
            min-width: 0;
        }
        body.dark-mode .asset-qr-meta-item {
            background: #1e293b;
            border-color: #334155;
        }
        .asset-qr-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
            margin-top: 1rem;
            padding-top: 0.9rem;
            border-top: 1px dashed var(--border-color, #cbd5e1);
        }
        .asset-qr-actions form {
            margin: 0;
            display: inline-flex;
        }
        .asset-qr-actions .btn {
            min-height: 36px;
            padding: 0.38rem 0.78rem;
            font-size: 0.78rem;
            border-radius: 8px;
        }
        @media (max-width: 768px) {
            .asset-modal-hero,
            .asset-modal-specs,
            .asset-qr-grid,
            .asset-qr-meta {
                grid-template-columns: 1fr;
                gap: 0.75rem;
            }
            .asset-qr-actions .btn,
            .asset-qr-actions form {
                width: 100%;
                justify-content: center;
            }
        }
    </style>

    <div class="asset-modal-hero">
        <div>
            <img src="{{ $asset->image ? Storage::url($asset->image) : asset('assets/logo-stti.png') }}"
                alt="{{ $asset->batch->name ?? 'Aset' }}"
                style="width: 100%; max-height: 185px; object-fit: cover; border-radius: 12px; box-shadow: var(--shadow);">
        </div>
        <div>
            <h3 style="margin-bottom: 0.85rem; color: var(--text-primary);">{{ $asset->batch->name ?? '-' }}</h3>

            <div class="asset-modal-specs">
                <div>
                    <p style="font-size: 0.75rem; color: var(--text-secondary); margin-bottom: 0.2rem;">ID Aset</p>
                    <p style="font-weight: 700;">{{ $asset->asset_id }}</p>
                </div>
                <div>
                    <p style="font-size: 0.75rem; color: var(--text-secondary); margin-bottom: 0.2rem;">Jenis</p>
                    <p style="font-weight: 600;">{{ $asset->batch->assetType->name ?? '-' }}</p>
                </div>
                <div>
                    <p style="font-size: 0.75rem; color: var(--text-secondary); margin-bottom: 0.2rem;">Merek</p>
                    <p style="font-weight: 600;">{{ $asset->batch->brand ?? '-' }}</p>
                </div>
                <div>
                    <p style="font-size: 0.75rem; color: var(--text-secondary); margin-bottom: 0.2rem;">Nomor Seri Pabrik</p>
                    <p style="font-weight: 600; font-size: 0.875rem;">{{ $asset->serial_number ?? 'Terbatas' }}</p>
                </div>
                <div>
                    <p style="font-size: 0.75rem; color: var(--text-secondary); margin-bottom: 0.2rem;">Lokasi</p>
                    <p style="font-weight: 600;">{{ $asset->location ?? '-' }}</p>
                </div>
                <div>
                    <p style="font-size: 0.75rem; color: var(--text-secondary); margin-bottom: 0.2rem;">Harga</p>
                    <p style="font-weight: 600; color: var(--success-color);">
                        {{ $asset->batch->price === null ? 'Terbatas' : 'Rp ' . number_format($asset->batch->price, 0, ',', '.') }}
                    </p>
                </div>
                <div>
                    <p style="font-size: 0.75rem; color: var(--text-secondary); margin-bottom: 0.2rem;">Status</p>
                    <span class="status-badge {{ $asset->status === 'Tersedia' ? 'available' : ($asset->status === 'Dipinjam' ? 'borrowed' : 'maintenance') }}">
                        {{ $asset->status }}
                    </span>
                </div>
                <div>
                    <p style="font-size: 0.75rem; color: var(--text-secondary); margin-bottom: 0.2rem;">Kondisi</p>
                    <span class="status-badge {{ $asset->condition === 'Baik' ? 'available' : ($asset->condition === 'Rusak Ringan' ? 'borrowed' : 'maintenance') }}">
                        {{ $asset->condition }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Spesifikasi Dinamis --}}
    @if (count($batchData) > 0 || count($unitData) > 0)
    <div style="background: rgba(14, 165, 233, 0.08); border: 1px solid rgba(14, 165, 233, 0.3); border-left: 4px solid #0ea5e9; border-radius: 10px; padding: 1.15rem 1.25rem; margin-bottom: 1.5rem;">
        <h4 style="margin-top: 0; margin-bottom: 0.85rem; font-size: 0.92rem; color: #0284c7;">Spesifikasi Khusus</h4>
        <div class="asset-modal-specs" style="font-size: 0.85rem;">
            @foreach ($batchData as $key => $value)
                @if (isset($schema[$key]) && !empty($value))
                <div>
                    <span style="color: var(--text-secondary); font-size: 0.75rem;">{{ $schema[$key]['label'] ?? $key }}</span><br>
                    @if (($schema[$key]['type'] ?? '') === 'file')
                        @if (is_array($value))
                            @foreach ($value as $filePath)
                                <a href="{{ route('assets-inv.document.download', [$asset, 'batch', $key, $loop->index]) }}">File {{ $loop->iteration }}</a>
                            @endforeach
                        @else
                            <a href="{{ route('assets-inv.document.download', [$asset, 'batch', $key]) }}">Lihat Dokumen</a>
                        @endif
                    @else
                        <strong>{{ is_array($value) ? implode(', ', $value) : $value }}</strong>
                    @endif
                </div>
                @endif
            @endforeach

            @foreach ($unitData as $key => $value)
                @if (isset($schema[$key]) && !empty($value))
                <div>
                    <span style="color: var(--text-secondary); font-size: 0.75rem;">{{ $schema[$key]['label'] ?? $key }}</span><br>
                    @if (($schema[$key]['type'] ?? '') === 'file')
                        @if (is_array($value))
                            @foreach ($value as $filePath)
                                <a href="{{ route('assets-inv.document.download', [$asset, 'unit', $key, $loop->index]) }}">File {{ $loop->iteration }}</a>
                            @endforeach
                        @else
                            <a href="{{ route('assets-inv.document.download', [$asset, 'unit', $key]) }}">Lihat Dokumen</a>
                        @endif
                    @else
                        <strong>{{ is_array($value) ? implode(', ', $value) : $value }}</strong>
                    @endif
                </div>
                @endif
            @endforeach
        </div>
    </div>
    @endif

    {{-- Bagian Terpadu: Informasi & Manajemen QR Code Aset --}}
    @can('viewScan', $asset)
    <div class="asset-qr-panel">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.9rem;">
            <h4 style="margin: 0; font-size: 0.96rem; color: var(--text-primary);">Informasi &amp; Kontrol QR Code</h4>
            @if ($activeQr)
                <span class="status-badge {{ $activeQr->status === 'Aktif' ? 'available' : 'maintenance' }}">
                    {{ $activeQr->status }}
                </span>
            @endif
        </div>

        @if ($activeQr)
            <div class="asset-qr-grid">
                <div class="asset-qr-box">
                    <div id="qr-detail-{{ $asset->id }}" style="display: inline-block;"></div>
                    <div style="margin-top: 0.45rem; font-size: 0.78rem; font-weight: 700; color: #0f172a;">
                        {{ $activeQr->qr_code_id }}
                    </div>
                </div>
                <div class="asset-qr-meta">
                    <div class="asset-qr-meta-item">
                        <p style="font-size: 0.72rem; color: var(--text-secondary); margin-bottom: 0.2rem;">ID QR Code</p>
                        <p style="font-weight: 700; margin: 0;">{{ $activeQr->qr_code_id }}</p>
                    </div>
                    <div class="asset-qr-meta-item">
                        <p style="font-size: 0.72rem; color: var(--text-secondary); margin-bottom: 0.2rem;">Kode Konten</p>
                        <p style="font-weight: 600; margin: 0; word-break: break-all;">{{ $activeQr->code_content }}</p>
                    </div>
                    <div class="asset-qr-meta-item">
                        <p style="font-size: 0.72rem; color: var(--text-secondary); margin-bottom: 0.2rem;">Status QR</p>
                        <p style="font-weight: 600; margin: 0;">{{ $activeQr->status }}</p>
                    </div>
                    <div class="asset-qr-meta-item">
                        <p style="font-size: 0.72rem; color: var(--text-secondary); margin-bottom: 0.2rem;">Dibuat Pada</p>
                        <p style="font-weight: 600; margin: 0;">{{ $activeQr->created_at?->locale('id')->translatedFormat('d M Y H:i') ?? '-' }}</p>
                    </div>
                </div>
            </div>

            @can('manage-qr-codes')
            <div class="asset-qr-actions">
                <a href="{{ route('qrcodes.print', $activeQr) }}" target="_blank" class="btn btn-secondary">Cetak QR Code</a>
                <a href="{{ route('qrcodes.pdf', $activeQr) }}" class="btn btn-secondary">Export PDF</a>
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
            @endcan
        @else
            <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Aset ini belum memiliki QR Code aktif.</p>
            @can('manage-qr-codes')
            <div class="asset-qr-actions">
                <form method="POST" action="{{ route('assets.generate-qrcode') }}"><input type="hidden" name="asset_id" value="{{ $asset->id }}">
                    @csrf
                    <button type="submit" class="btn btn-primary">+ Buat QR Code Sekarang</button>
                </form>
            </div>
            @endcan
        @endif
    </div>
    @endcan

    <div style="display: flex; justify-content: flex-end; gap: 0.6rem; margin-top: 1.25rem;">
        <button type="button" class="btn btn-secondary" onclick="closeAssetModal()">Tutup</button>
        @can('update', $asset)
        <a href="{{ route('assets-inv.edit', $asset) }}" class="btn btn-primary">Edit Aset</a>
        @endcan
    </div>
</div>

<script>
(function () {
    @can('viewScan', $asset)
    @if ($activeQr && $activeQr->scan_token_ciphertext)
    function renderModalQr() {
        const box = document.getElementById("qr-detail-{{ $asset->id }}");
        if (!box || box.dataset.rendered === '1') return;
        if (typeof QRCode !== 'undefined') {
            box.innerHTML = '';
            box.dataset.rendered = '1';
            new QRCode(box, {
                text: @json(\App\Support\QrScanToken::url($activeQr)),
                width: 150,
                height: 150,
                correctLevel: QRCode.CorrectLevel.H
            });
        }
    }
    renderModalQr();
    setTimeout(renderModalQr, 120);
    @endif
    @endcan
})();
</script>
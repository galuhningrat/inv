@extends('layouts.app')

@section('title', 'Detail QR Code')
@section('page-title', 'Detail QR Code')

@push('styles')
<style>
    .qr-show-body {
        padding: 1.5rem 2rem;
    }
    .qr-show-grid {
        display: grid;
        grid-template-columns: 310px minmax(0, 1fr);
        gap: 2rem;
        align-items: start;
    }
    .qr-preview-card {
        text-align: center;
        padding: 1.5rem;
        background: var(--light-bg);
        border: 1px solid var(--border-color);
        border-radius: 14px;
    }
    .qr-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.85rem;
    }
    .qr-info-item {
        background: var(--light-bg);
        border: 1px solid var(--border-color);
        padding: 0.85rem 1rem;
        border-radius: 10px;
        min-width: 0;
    }
    .qr-info-label {
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .qr-info-value {
        font-weight: 600;
        margin-top: 0.25rem;
        color: var(--text-primary);
        overflow-wrap: anywhere;
    }
    .qr-asset-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 0.9rem 1rem;
        margin-bottom: 0.85rem;
        background: var(--light-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
    }
    .qr-show-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 0.65rem;
        margin-top: 1.75rem;
        padding-top: 1.25rem;
        border-top: 1px solid var(--border-color);
    }
    @media (max-width: 768px) {
        .qr-show-body {
            padding: 1rem 1rem 1.15rem !important;
            min-height: 0 !important;
        }
        .qr-show-grid {
            grid-template-columns: 1fr;
            gap: 1.25rem;
        }
        .qr-info-grid {
            grid-template-columns: 1fr;
            gap: 0.65rem;
        }
        .qr-show-actions {
            flex-direction: column !important;
            align-items: stretch;
        }
        .qr-show-actions .btn,
        .qr-show-actions form {
            width: 100%;
        }
        .qr-show-actions form .btn {
            width: 100%;
        }
        .qr-delete-form {
            margin-top: 0.9rem !important;
            padding-top: 1.1rem !important;
            border-top: 1px dashed var(--border-color);
        }
    }
    @media (max-width: 768px) {
        .main-content {
            min-height: 0 !important;
            height: auto !important;
            flex: 0 0 auto !important;
            padding-bottom: 1rem !important;
        }
        .data-table-container {
            min-height: 0 !important;
            height: auto !important;
            flex: 0 0 auto !important;
            margin-bottom: 0 !important;
            padding-bottom: 0 !important;
        }
        .qr-show-body {
            min-height: 0 !important;
            height: auto !important;
            padding: 1rem 1rem 1rem !important;
        }
        .qr-show-actions {
            margin-top: 1.25rem !important;
            margin-bottom: 0 !important;
            padding-top: 1rem !important;
            padding-bottom: 0 !important;
            gap: 0.6rem !important;
        }
        .qr-delete-form {
            margin-top: 0.65rem !important;
            margin-bottom: 0 !important;
            padding-top: 0.95rem !important;
            padding-bottom: 0 !important;
        }
    }
</style>
@endpush

@section('content')
    @can('manage-qr-codes')
<div class="data-table-container" style="min-height: 0 !important; height: auto !important; flex: 0 0 auto !important; padding-bottom: 0 !important;">
    <div class="table-header">
        <div class="sinadas-title-with-back">
            <x-back-button :href="route('qrcodes.index')" title="Kembali" />
            <h3 class="table-title">Detail QR Code: {{ $qrCode->qr_code_id }}</h3>
        </div>
        
    </div>
    <div class="qr-show-body">
        <div class="qr-show-grid">
            <!-- QR Code Display -->
            <div class="qr-preview-card">
                <h4 style="margin-bottom: 1rem; font-size: 0.95rem; color: var(--text-primary);">QR Code</h4>
                <div id="qrCodeContainer"
                    style="display: inline-block; padding: 16px; background: #ffffff; border-radius: 12px; box-shadow: var(--shadow);">
                </div>
                <p style="margin-top: 0.9rem; font-family: monospace; font-size: 0.82rem; color: var(--text-secondary); overflow-wrap: anywhere;">
                    {{ $qrCode->code_content }}
                </p>
                <div style="margin-top: 1rem;">
                    <span class="status-badge {{ $qrCode->status === 'Aktif' ? 'available' : 'maintenance' }}"
                        style="font-size: 0.85rem; padding: 0.4rem 1.25rem;">
                        {{ $qrCode->status }}
                    </span>
                </div>
            </div>

            <!-- QR Code Info -->
            <div style="min-width: 0;">
                <h4 style="margin-bottom: 0.85rem; font-size: 1rem; color: var(--text-primary); border-bottom: 2px solid var(--primary-color); padding-bottom: 0.45rem;">
                    Informasi QR Code
                </h4>
                <div class="qr-info-grid">
                    <div class="qr-info-item">
                        <div class="qr-info-label">ID QR Code</div>
                        <div class="qr-info-value">{{ $qrCode->qr_code_id }}</div>
                    </div>
                    <div class="qr-info-item">
                        <div class="qr-info-label">Kode Konten</div>
                        <div class="qr-info-value" style="font-family: monospace;">{{ $qrCode->code_content }}</div>
                    </div>
                    <div class="qr-info-item">
                        <div class="qr-info-label">Status</div>
                        <div style="margin-top: 0.3rem;">
                            <span class="status-badge {{ $qrCode->status === 'Aktif' ? 'available' : 'maintenance' }}">
                                {{ $qrCode->status }}
                            </span>
                        </div>
                    </div>
                    <div class="qr-info-item">
                        <div class="qr-info-label">Dibuat Pada</div>
                        <div class="qr-info-value">{{ $qrCode->created_at?->locale('id')->translatedFormat('d F Y H:i') ?? '-' }}</div>
                    </div>
                </div>

                @if ($qrCode->asset)
                <h4 style="margin: 1.5rem 0 0.85rem; font-size: 1rem; color: var(--text-primary); border-bottom: 2px solid var(--primary-color); padding-bottom: 0.45rem;">
                    Informasi Aset Terkait
                </h4>
                <div class="qr-asset-header">
                    <img src="{{ $qrCode->asset->image_url }}"
                        onerror="this.onerror=null;this.src='{{ asset('assets/logo-stti.png') }}';"
                        alt="{{ $qrCode->asset->name }}"
                        style="width: 64px; height: 64px; object-fit: cover; border-radius: 10px; background: #ffffff; padding: 4px; border: 1px solid var(--border-color); flex-shrink: 0;">
                    <div style="min-width: 0;">
                        <div style="font-weight: 700; font-size: 1rem; color: var(--text-primary); overflow-wrap: anywhere;">
                            {{ $qrCode->asset->name }}
                        </div>
                        <div style="font-size: 0.82rem; color: var(--text-secondary); margin-top: 0.2rem;">
                            {{ $qrCode->asset->asset_id }}
                            @if ($qrCode->asset->legacy_code)
                                &middot; Ref: {{ $qrCode->asset->legacy_code }}
                            @endif
                        </div>
                    </div>
                </div>
                <div class="qr-info-grid">
                    <div class="qr-info-item">
                        <div class="qr-info-label">ID Aset</div>
                        <div class="qr-info-value">{{ $qrCode->asset->asset_id }}</div>
                    </div>
                    <div class="qr-info-item">
                        <div class="qr-info-label">Status Aset</div>
                        <div style="margin-top: 0.3rem;">
                            <span
                                class="status-badge {{ $qrCode->asset->status === 'Tersedia' ? 'available' : ($qrCode->asset->status === 'Dipinjam' ? 'borrowed' : 'maintenance') }}">
                                {{ $qrCode->asset->status }}
                            </span>
                        </div>
                    </div>
                    <div class="qr-info-item" style="grid-column: 1 / -1;">
                        <div class="qr-info-label">Lokasi</div>
                        <div class="qr-info-value">
                            @if ($qrCode->asset->location_id)
                                {{ $qrCode->asset->location_ref->name ?? '' }}
                                @if ($qrCode->asset->location_detail) - {{ $qrCode->asset->location_detail }} @endif
                            @else
                                {{ $qrCode->asset->location ?: 'Belum ditentukan' }}
                            @endif
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="qr-show-actions">
            <x-back-button :href="route('qrcodes.index')" title="Kembali ke Daftar" />

            <form action="{{ route('qrcodes.toggle-status', $qrCode) }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn {{ $qrCode->status === 'Aktif' ? 'btn-warning' : 'btn-success' }}">
                    {{ $qrCode->status === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                </button>
            </form>

            @if($qrCode->status === 'Aktif')
            <form action="{{ route('qrcodes.regenerate-token', $qrCode) }}" method="POST" style="display: inline;"
                onsubmit="return confirm('Token lama akan langsung tidak berlaku. Lanjutkan regenerasi?')">
                @csrf
                <button type="submit" class="btn btn-warning">Regenerasi Token</button>
            </form>
            @endif

            <a href="{{ route('qrcodes.print', $qrCode->id) }}" class="btn btn-primary" target="_blank">🖨️ Cetak QR Code</a>

            <a href="{{ route('qrcodes.pdf', $qrCode->id) }}" class="btn btn-secondary">📄 Export PDF</a>

            <form class="qr-delete-form" action="{{ route('qrcodes.destroy', $qrCode) }}" method="POST" style="display: inline;"
                onsubmit="return confirm('Apakah Anda yakin ingin menghapus QR Code ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        </div>
    </div>
</div>
</div>
    @endcan
@endsection

@push('scripts')
@if($qrCode->status === 'Aktif' && $qrCode->scan_token_ciphertext)
<script>
document.addEventListener('DOMContentLoaded', function() {
    const qrContainer = document.getElementById('qrCodeContainer');
    const qrUrl = @json(\App\Support\QrScanToken::url($qrCode));
    if (qrContainer && typeof QRCode !== 'undefined') {
        new QRCode(qrContainer, {
            text: qrUrl,
            width: 160,
            height: 160,
            correctLevel: QRCode.CorrectLevel.H
        });
    }
});
</script>
@endif
@endpush
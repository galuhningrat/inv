@extends('layouts.app')

@section('title', 'Detail Aset Non-Fisik')
@section('page-title', 'Detail Aset Non-Fisik')

@section('content')
@php
$statusColor = match ($intangibleAsset->status) {
'Aktif' => '#10b981', // Hijau
'Kadaluarsa' => '#ef4444', // Merah
'Ditangguhkan' => '#f59e0b', // Kuning
'Dihentikan' => '#6b7280', // Abu-abu
'Belum Aktif' => '#3b82f6', // Biru
default => '#6b7280',
};
$categoryLabel = \App\Models\IntangibleAsset::CATEGORIES[$intangibleAsset->category] ?? $intangibleAsset->category;
$schema = \App\Models\IntangibleAsset::getSchema($intangibleAsset->category);
$hideVendor = $schema['hide_vendor'] ?? false;
@endphp

<div class="ia-detail-shell">
    {{-- ========================================== --}}
    {{-- HERO HEADER CARD --}}
    {{-- ========================================== --}}
    <div class="ia-hero-card">
        <div class="ia-hero-top">
            <div class="ia-hero-title-group">
                <div class="ia-hero-badges">
                    <span class="ia-code-chip" id="iaAssetCode">{{ $intangibleAsset->asset_code }}</span>
                    <button type="button" class="ia-copy-btn" onclick="copyIaCode(this)" title="Salin Kode Aset">ðŸ“‹ Salin Kode</button>
                    <span class="ia-category-chip">{{ $categoryLabel }}</span>
                    <span class="ia-status-pill" style="background: {{ $statusColor }};">{{ $intangibleAsset->status }}</span>
                </div>
                <h2 class="ia-hero-title">{{ $intangibleAsset->name }}</h2>
                @if ($intangibleAsset->description)
                <p class="ia-hero-desc">{{ $intangibleAsset->description }}</p>
                @endif
            </div>

            <div class="ia-hero-actions">
                <a href="{{ route('intangible-assets.index') }}" class="btn btn-secondary">â† Kembali</a>
                @can('update', $intangibleAsset)
                <a href="{{ route('intangible-assets.edit', $intangibleAsset) }}" class="btn btn-primary">âœï¸ Edit</a>
                @endcan
                @can('delete', $intangibleAsset)
                <form action="{{ route('intangible-assets.destroy', $intangibleAsset) }}" method="POST"
                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus aset ini? Data yang dihapus tidak dapat dikembalikan.');"
                    style="margin: 0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" style="background-color: #ef4444; color: white; border: none;">ðŸ—‘ï¸ Hapus</button>
                </form>
                @endcan
            </div>
        </div>

        {{-- 4 KARTU METRIK RINGKAS --}}
        <div class="ia-kpi-grid">
            <div class="ia-kpi-box">
                <span class="ia-kpi-label">Nilai Perolehan</span>
                <span class="ia-kpi-value" style="color: #1d4ed8;">Rp {{ number_format($intangibleAsset->price, 0, ',', '.') }}</span>
                <span class="ia-kpi-sub">{{ $intangibleAsset->funding_source ?? 'Sumber dana tidak dicatat' }}</span>
            </div>
            <div class="ia-kpi-box">
                <span class="ia-kpi-label">Jenis Hak / Lisensi</span>
                <span class="ia-kpi-value">{{ $intangibleAsset->license_type }}</span>
                <span class="ia-kpi-sub">{{ $intangibleAsset->billing_model ?? 'Sekali bayar / standar' }}</span>
            </div>
            <div class="ia-kpi-box">
                <span class="ia-kpi-label">Masa Berlaku</span>
                @if ($intangibleAsset->expiry_date)
                <span class="ia-kpi-value" style="color: {{ $intangibleAsset->expiry_date->isPast() ? '#dc2626' : '#0f172a' }};">
                    {{ $intangibleAsset->expiry_date->format('d M Y') }}
                </span>
                @if ($intangibleAsset->expiry_status_badge)
                <span class="ia-expiry-tag" style="background: {{ $intangibleAsset->expiry_status_badge['color'] }}18; color: {{ $intangibleAsset->expiry_status_badge['color'] }}; border-color: {{ $intangibleAsset->expiry_status_badge['color'] }}40;">
                    {{ $intangibleAsset->expiry_status_badge['label'] }}
                </span>
                @endif
                @elseif ($intangibleAsset->license_type === 'Perpetual')
                <span class="ia-kpi-value" style="color: #059669;">Selamanya</span>
                <span class="ia-kpi-sub">Lisensi Perpetual</span>
                @else
                <span class="ia-kpi-value">-</span>
                @endif
            </div>
            <div class="ia-kpi-box">
                <span class="ia-kpi-label">Unit Pengelola</span>
                <span class="ia-kpi-value">{{ $intangibleAsset->unit->name ?? '-' }}</span>
                <span class="ia-kpi-sub">PIC: {{ $intangibleAsset->pic->name ?? ($intangibleAsset->creator->name ?? '-') }}</span>
            </div>
        </div>
    </div>

    {{-- ========================================== --}}
    {{-- GRID UTAMA 2 KOLOM --}}
    {{-- ========================================== --}}
    <div class="ia-main-grid">
        {{-- KOLOM KIRI --}}
        <div class="ia-col-stack">
            <div class="ia-section-card">
                <div class="ia-section-head">
                    <h4>ðŸ“„ Informasi Umum & Administrasi</h4>
                </div>
                <div class="ia-field-grid">
                    <div class="ia-field-box">
                        <span class="ia-field-label">Kategori Aset</span>
                        <span class="ia-field-val">{{ $categoryLabel }}</span>
                    </div>
                    @if (!$hideVendor && $intangibleAsset->vendor)
                    <div class="ia-field-box">
                        <span class="ia-field-label">Vendor / Penyedia</span>
                        <span class="ia-field-val">{{ $intangibleAsset->vendor }}</span>
                    </div>
                    @endif
                    <div class="ia-field-box">
                        <span class="ia-field-label">Dibuat Oleh</span>
                        <span class="ia-field-val">{{ $intangibleAsset->creator->name ?? '-' }}</span>
                    </div>
                    <div class="ia-field-box">
                        <span class="ia-field-label">Tanggal Input Sistem</span>
                        <span class="ia-field-val">{{ $intangibleAsset->created_at->format('d M Y, H:i') }}</span>
                    </div>
                </div>
            </div>

            @if ($intangibleAsset->category_data && count($intangibleAsset->category_data) > 0)
            <div class="ia-section-card">
                <div class="ia-section-head">
                    <h4>âš™ï¸ Spesifikasi Khusus {{ $intangibleAsset->category }}</h4>
                </div>
                <div class="ia-field-grid">
                    @foreach ($schema as $key => $field)
                    @if (is_array($field) && isset($field['in_batch']) && $field['in_batch'])
                    @php $value = $intangibleAsset->category_data[$key] ?? null; @endphp
                    @if ($value !== null && $value !== '')
                    <div class="ia-field-box">
                        <span class="ia-field-label">{{ $field['label'] }}</span>
                        <span class="ia-field-val">
                            @if ($key === 'product_key')
                            <span title="Data Sensitif" style="font-family: monospace; background: #fef3c7; color: #92400e; padding: 0.2rem 0.55rem; border-radius: 6px; border: 1px solid #fcd34d;">
                                ****-****-{{ substr($value, -4) }}
                            </span>
                            @elseif(isset($field['options']) && isset($field['options'][$value]))
                            {{ $field['options'][$value] }}
                            @else
                            {{ $value }}
                            @endif
                        </span>
                    </div>
                    @endif
                    @endif
                    @endforeach
                </div>
            </div>
            @endif

            <div class="ia-section-card">
                <div class="ia-section-head">
                    <h4>ðŸ’° Aspek Finansial & Legalitas</h4>
                </div>
                <div class="ia-field-grid">
                    <div class="ia-field-box">
                        <span class="ia-field-label">Harga Pembelian / Nilai Perolehan</span>
                        <span class="ia-field-val" style="color: #1d4ed8;">Rp {{ number_format($intangibleAsset->price, 0, ',', '.') }}</span>
                    </div>
                    <div class="ia-field-box">
                        <span class="ia-field-label">Metode Perolehan</span>
                        <span class="ia-field-val">{{ $intangibleAsset->acquisition_method ?? '-' }}</span>
                    </div>
                    <div class="ia-field-box">
                        <span class="ia-field-label">Tanggal Perolehan / Aktivasi</span>
                        <span class="ia-field-val">{{ $intangibleAsset->activation_date->format('d M Y') }}</span>
                    </div>
                    <div class="ia-field-box">
                        <span class="ia-field-label">Sumber Pendanaan</span>
                        <span class="ia-field-val">{{ $intangibleAsset->funding_source ?? '-' }}</span>
                    </div>
                    <div class="ia-field-box">
                        <span class="ia-field-label">Nomor Kontrak / Sertifikat / SK</span>
                        <span class="ia-field-val">{{ $intangibleAsset->contract_number ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN --}}
        <div class="ia-col-stack">
            <div class="ia-section-card">
                <div class="ia-section-head">
                    <h4>ðŸ›¡ï¸ Masa Berlaku & Pengelolaan</h4>
                </div>
                <div class="ia-field-grid">
                    <div class="ia-field-box">
                        <span class="ia-field-label">Jenis Hak / Lisensi</span>
                        <span class="ia-field-val">{{ $intangibleAsset->license_type }}</span>
                    </div>
                    <div class="ia-field-box">
                        <span class="ia-field-label">Model Pembayaran</span>
                        <span class="ia-field-val">{{ $intangibleAsset->billing_model ?? '-' }}</span>
                    </div>
                    <div class="ia-field-box">
                        <span class="ia-field-label">Pengingat Sebelum Habis</span>
                        <span class="ia-field-val">{{ $intangibleAsset->reminder_days ? $intangibleAsset->reminder_days . ' hari sebelum habis' : '-' }}</span>
                    </div>
                    <div class="ia-field-box">
                        <span class="ia-field-label">Unit Pengelola</span>
                        <span class="ia-field-val">{{ $intangibleAsset->unit->name ?? '-' }}</span>
                    </div>
                    <div class="ia-field-box">
                        <span class="ia-field-label">PIC / Penanggung Jawab</span>
                        <span class="ia-field-val">{{ $intangibleAsset->pic->name ?? '-' }}</span>
                    </div>
                    <div class="ia-field-box">
                        <span class="ia-field-label">Kapasitas / Kuota</span>
                        <span class="ia-field-val">{{ $intangibleAsset->quota ?? '-' }}</span>
                    </div>

                    {{-- Field tambahan dari skema (misal email pengguna) --}}
                    @if(isset($intangibleAsset->assigned_user_email) && $intangibleAsset->assigned_user_email)
                    <div class="ia-field-box">
                        <span class="ia-field-label">Email Pengguna Terdaftar</span>
                        <span class="ia-field-val">{{ $intangibleAsset->assigned_user_email }}</span>
                    </div>
                    @endif

                    <div class="ia-field-box" style="grid-column: 1 / -1;">
                        <span class="ia-field-label">URL Akses / Dasbor</span>
                        <span class="ia-field-val">
                            @if ($intangibleAsset->access_url)
                            <a href="{{ $intangibleAsset->access_url }}" target="_blank" style="color: var(--primary-color); text-decoration: underline;">
                                {{ $intangibleAsset->access_url }} â†—
                            </a>
                            @else
                            -
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            @if ($intangibleAsset->request)
            <div class="ia-section-card">
                <div class="ia-section-head">
                    <h4>ðŸ”— Permintaan Pengadaan Terkait</h4>
                </div>
                <div class="ia-field-grid">
                    <div class="ia-field-box">
                        <span class="ia-field-label">Nomor Pengajuan</span>
                        <span class="ia-field-val">
                            <a href="{{ route('requests.show', $intangibleAsset->request) }}" style="color: var(--primary-color); text-decoration: underline;">
                                {{ $intangibleAsset->request->request_id ?? 'N/A' }}
                            </a>
                        </span>
                    </div>
                    <div class="ia-field-box">
                        <span class="ia-field-label">Status Pengajuan</span>
                        <span class="ia-field-val">{{ $intangibleAsset->request->status_label ?? ($intangibleAsset->request->status ?? '-') }}</span>
                    </div>
                    <div class="ia-field-box">
                        <span class="ia-field-label">Tanggal Pengajuan</span>
                        <span class="ia-field-val">{{ optional($intangibleAsset->request->created_at)->format('d M Y') ?? '-' }}</span>
                    </div>
                    <div class="ia-field-box">
                        <span class="ia-field-label">Pengaju</span>
                        <span class="ia-field-val">{{ $intangibleAsset->request->requester->name ?? '-' }}</span>
                    </div>
                </div>
            </div>
            @endif

            @if ($intangibleAsset->certificate_file)
            <div class="ia-section-card">
                <div class="ia-section-head">
                    <h4>ðŸ“ Dokumen Sertifikat / Bukti Kepemilikan</h4>
                </div>
                <div class="ia-field-grid">
                    <div class="ia-field-box" style="grid-column: 1 / -1; align-items: center; justify-content: center; text-align: center; padding: 1.5rem;">
                        <span class="ia-field-label" style="margin-bottom: 0.5rem;">File disimpan di penyimpanan privat terotorisasi.</span>
                        @can('downloadCertificate', $intangibleAsset)
                        <a href="{{ route('intangible-assets.download-certificate', $intangibleAsset) }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                            â¬‡ï¸ Unduh Dokumen
                        </a>
                        @endcan
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- ========================================== --}}
    {{-- TIMELINE RIWAYAT PERUBAHAN --}}
    {{-- ========================================== --}}
    @if ($intangibleAsset->logs && $intangibleAsset->logs->count() > 0)
    <div class="ia-section-card">
        <div class="ia-section-head">
            <h4>ðŸ“‹ Riwayat Perubahan <span class="ia-count-pill">{{ $intangibleAsset->logs->count() }}</span></h4>
        </div>
        <div class="ia-timeline">
            @foreach ($intangibleAsset->logs as $log)
            <div class="ia-timeline-item">
                <div class="ia-timeline-dot" style="background: {{ $log->action_color }};"></div>
                <div class="ia-timeline-body">
                    <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 0.25rem;">
                        <span style="background: {{ $log->action_color }}; color: #fff; padding: 0.1rem 0.4rem; border-radius: 4px; font-size: 0.7rem; font-weight: 600; text-transform: uppercase;">
                            {{ $log->action }}
                        </span>
                        <span style="font-weight: 600; font-size: 0.95rem; color: #1e293b;">{{ $log->description }}</span>
                    </div>
                    <div style="font-size: 0.82rem; color: #64748b; margin-bottom: 0.5rem;">
                        oleh <strong style="color: #0f172a;">{{ $log->user->name ?? 'Sistem' }}</strong> â€¢ {{ $log->created_at->format('d M Y, H:i') }}
                    </div>

                    @if ($log->changes && count($log->changes) > 0)
                    <div style="background: #f8fafc; padding: 0.75rem; border-radius: 6px; border-left: 3px solid {{ $log->action_color }}; font-size: 0.82rem;">
                        @foreach ($log->changes as $field => $change)
                        <div style="display: flex; gap: 0.5rem; margin-bottom: 0.25rem; flex-wrap: wrap;">
                            <span style="font-weight: 600; color: #475569; min-width: 120px;">{{ $change['label'] ?? $field }}:</span>
                            <span style="color: #ef4444; text-decoration: line-through;">{{ $change['old'] ?? '-' }}</span>
                            <span style="color: #94a3b8;">â†’</span>
                            <span style="color: #10b981; font-weight: 600;">{{ $change['new'] ?? '-' }}</span>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>

<script>
    function copyIaCode(btn) {
        const code = document.getElementById('iaAssetCode')?.innerText?.trim();
        if (!code || !navigator.clipboard) return;
        navigator.clipboard.writeText(code).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = 'âœ… Tersalin';
            setTimeout(() => {
                btn.innerHTML = orig;
            }, 1600);
        });
    }
</script>
@endsection

@push('styles')
<style>
    .ia-detail-shell {
        max-width: 1280px;
        margin: 1.5rem auto 2.5rem;
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .ia-hero-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 1.75rem 2rem;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }

    .ia-hero-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1.5rem;
        flex-wrap: wrap;
    }

    .ia-hero-badges {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
        margin-bottom: 0.75rem;
    }

    .ia-code-chip {
        font-family: monospace;
        font-size: 0.9rem;
        font-weight: 700;
        color: #1e293b;
        background: #e2e8f0;
        padding: 0.25rem 0.65rem;
        border-radius: 6px;
    }

    .ia-copy-btn {
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        color: #475569;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.25rem 0.6rem;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .ia-copy-btn:hover {
        background: #e2e8f0;
    }

    .ia-category-chip {
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 0.25rem 0.65rem;
        border-radius: 6px;
    }

    .ia-status-pill {
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 0.28rem 0.85rem;
        border-radius: 999px;
    }

    .ia-hero-title {
        margin: 0;
        font-size: 1.55rem;
        font-weight: 700;
        color: #0f172a;
    }

    .ia-hero-desc {
        margin: 0.5rem 0 0;
        color: #475569;
        font-size: 0.95rem;
        line-height: 1.6;
        max-width: 760px;
    }

    .ia-hero-actions {
        display: flex;
        gap: 0.5rem;
        align-items: center;
        flex-wrap: wrap;
    }

    .ia-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 1rem;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1px solid #e2e8f0;
    }

    .ia-kpi-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.95rem 1.15rem;
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .ia-kpi-label {
        font-size: 0.78rem;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .ia-kpi-value {
        font-size: 1.1rem;
        font-weight: 700;
        color: #0f172a;
    }

    .ia-kpi-sub {
        font-size: 0.8rem;
        color: #64748b;
    }

    .ia-expiry-tag {
        display: inline-block;
        width: fit-content;
        padding: 0.15rem 0.5rem;
        font-size: 0.72rem;
        font-weight: 600;
        border-radius: 4px;
        border: 1px solid transparent;
    }

    .ia-main-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(460px, 1fr));
        gap: 1.5rem;
        align-items: start;
    }

    @media (max-width: 640px) {
        .ia-main-grid {
            grid-template-columns: 1fr;
        }
    }

    .ia-col-stack {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .ia-section-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 1.5rem 1.75rem;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    }

    .ia-section-head {
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 0.85rem;
        margin-bottom: 1.15rem;
    }

    .ia-section-head h4 {
        margin: 0;
        font-size: 1.02rem;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .ia-count-pill {
        background: #e2e8f0;
        color: #334155;
        font-size: 0.75rem;
        padding: 0.1rem 0.55rem;
        border-radius: 999px;
    }

    .ia-field-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            column-gap: 2rem;
            row-gap: 0.25rem;
        }

    .ia-field-box {
            padding: 0.65rem 0;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
        }

    .ia-field-label {
        font-size: 0.78rem;
        color: #64748b;
        font-weight: 500;
    }

    .ia-field-val {
        font-size: 0.95rem;
        color: #0f172a;
        font-weight: 600;
        word-break: break-word;
    }

    .ia-timeline {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
        padding-left: 0.5rem;
        position: relative;
    }

    .ia-timeline::before {
        content: '';
        position: absolute;
        left: 5px;
        top: 5px;
        bottom: 5px;
        width: 2px;
        background: #e2e8f0;
    }

    .ia-timeline-item {
        display: flex;
        gap: 1rem;
        align-items: flex-start;
        position: relative;
        z-index: 1;
    }

    .ia-timeline-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        margin-top: 0.35rem;
        flex-shrink: 0;
        box-shadow: 0 0 0 3px #fff;
    }

    .ia-timeline-body {
        flex: 1;
        min-width: 0;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 1rem;
        border-radius: 10px;
    }

    /* Dark Mode Overrides */
    body.dark-mode .ia-hero-card,
    body.dark-mode .ia-kpi-box,
    body.dark-mode .ia-section-card,
    body.dark-mode .ia-field-box,
    body.dark-mode .ia-timeline-body {
        background: #1e293b;
        border-color: #334155;
    }

    body.dark-mode .ia-hero-title,
    body.dark-mode .ia-kpi-value,
    body.dark-mode .ia-field-val,
    body.dark-mode .ia-section-head h4,
    body.dark-mode .ia-timeline-body .font-bold {
        color: #f8fafc;
    }

    body.dark-mode .ia-hero-desc,
    body.dark-mode .ia-kpi-label,
    body.dark-mode .ia-kpi-sub,
    body.dark-mode .ia-field-label,
    body.dark-mode .ia-timeline-body .text-gray-500 {
        color: #94a3b8;
    }

    body.dark-mode .ia-code-chip {
        background: #0f172a;
        color: #cbd5e1;
    }

    body.dark-mode .ia-copy-btn {
        background: #334155;
        border-color: #475569;
        color: #cbd5e1;
    }

    body.dark-mode .ia-timeline::before {
        background: #334155;
    }

    body.dark-mode .ia-timeline-dot {
        box-shadow: 0 0 0 3px #1e293b;
    }
</style>
@endpush
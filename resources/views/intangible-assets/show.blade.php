@extends('layouts.app')

@section('title', 'Detail Aset Non-Fisik')
@section('page-title', 'Detail Aset Non-Fisik')

@section('content')
@php
$statusColor = match ($intangibleAsset->status) {
'Aktif' => '#10b981',
'Kadaluarsa' => '#ef4444',
'Ditangguhkan' => '#f59e0b',
'Dihentikan' => '#6b7280',
'Belum Aktif' => '#3b82f6',
default => '#6b7280',
};
$categoryLabel = \App\Models\IntangibleAsset::CATEGORIES[$intangibleAsset->category] ?? $intangibleAsset->category;
$schema = \App\Models\IntangibleAsset::getSchema($intangibleAsset->category);
$hideVendor = $schema['hide_vendor'] ?? false;
@endphp

<div style="max-width: 800px; margin: 2rem auto 4rem; padding: 0 1rem;">

    {{-- HEADER --}}
    <div style="margin-bottom: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <a href="{{ route('intangible-assets.index') }}" style="color: #64748b; text-decoration: none; font-size: 0.9rem;">← Kembali</a>
            <div style="display: flex; gap: 0.5rem;">
                @can('update', $intangibleAsset)
                <a href="{{ route('intangible-assets.edit', $intangibleAsset) }}" style="color: #2563eb; text-decoration: none; font-size: 0.9rem;">✏️ Edit</a>
                @endcan
                @can('delete', $intangibleAsset)
                <form action="{{ route('intangible-assets.destroy', $intangibleAsset) }}" method="POST" style="display: inline;" onsubmit="return confirm('Hapus aset ini?');">
                    @csrf @method('DELETE')
                    <button type="submit" style="background: none; border: none; color: #ef4444; cursor: pointer; font-size: 0.9rem;">🗑️ Hapus</button>
                </form>
                @endcan
            </div>
        </div>

        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem;">
            <span style="font-family: monospace; font-size: 0.85rem; color: #64748b;">{{ $intangibleAsset->asset_code }}</span>
            <span style="font-size: 0.85rem; color: #94a3b8;">•</span>
            <span style="font-size: 0.85rem; color: #64748b;">{{ $categoryLabel }}</span>
            <span style="font-size: 0.85rem; color: #94a3b8;">•</span>
            <span style="font-size: 0.85rem; font-weight: 600; color: {{ $statusColor }};">{{ $intangibleAsset->status }}</span>
        </div>

        <h1 style="margin: 0; font-size: 1.8rem; font-weight: 700; color: #0f172a; line-height: 1.2;">
            {{ $intangibleAsset->name }}
        </h1>

        @if ($intangibleAsset->description)
        <p style="margin: 0.75rem 0 0; color: #475569; font-size: 0.95rem; line-height: 1.6;">
            {{ $intangibleAsset->description }}
        </p>
        @endif
    </div>

    {{-- DATA PENTING (RINGKASAN) --}}
    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 1.25rem; margin-bottom: 2.5rem; display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
        <div>
            <div style="font-size: 0.75rem; color: #64748b; text-transform: uppercase;">Nilai Perolehan</div>
            <div style="font-size: 1rem; font-weight: 700; color: #1d4ed8;">Rp {{ number_format($intangibleAsset->price, 0, ',', '.') }}</div>
        </div>
        <div>
            <div style="font-size: 0.75rem; color: #64748b; text-transform: uppercase;">Jenis Lisensi</div>
            <div style="font-size: 1rem; font-weight: 600; color: #0f172a;">{{ $intangibleAsset->license_type }}</div>
        </div>
        <div>
            <div style="font-size: 0.75rem; color: #64748b; text-transform: uppercase;">Masa Berlaku</div>
            <div style="font-size: 1rem; font-weight: 600; color: #0f172a;">
                @if ($intangibleAsset->expiry_date)
                {{ $intangibleAsset->expiry_date->format('d M Y') }}
                @elseif ($intangibleAsset->license_type === 'Perpetual')
                Selamanya
                @else
                -
                @endif
            </div>
        </div>
        <div>
            <div style="font-size: 0.75rem; color: #64748b; text-transform: uppercase;">Unit Pengelola</div>
            <div style="font-size: 1rem; font-weight: 600; color: #0f172a;">{{ $intangibleAsset->unit->name ?? '-' }}</div>
        </div>
    </div>

    {{-- TABEL DATA (DENGAN GARIS) --}}
    <div style="margin-bottom: 2.5rem;">
        <h3 style="font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; margin: 0 0 0.75rem;">Informasi Umum</h3>

        <div style="border-top: 1px solid #e2e8f0;">
            <div style="display: grid; grid-template-columns: 220px 1fr; gap: 1rem; padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0;">
                <span style="color: #64748b; font-size: 0.9rem;">Vendor / Penyedia</span>
                <span style="color: #0f172a; font-size: 0.95rem; font-weight: 500;">{{ $intangibleAsset->vendor ?? '-' }}</span>
            </div>
            <div style="display: grid; grid-template-columns: 220px 1fr; gap: 1rem; padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0;">
                <span style="color: #64748b; font-size: 0.9rem;">Metode Perolehan</span>
                <span style="color: #0f172a; font-size: 0.95rem; font-weight: 500;">{{ $intangibleAsset->acquisition_method ?? '-' }}</span>
            </div>
            <div style="display: grid; grid-template-columns: 220px 1fr; gap: 1rem; padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0;">
                <span style="color: #64748b; font-size: 0.9rem;">Tanggal Aktivasi</span>
                <span style="color: #0f172a; font-size: 0.95rem; font-weight: 500;">{{ $intangibleAsset->activation_date->format('d M Y') }}</span>
            </div>
            <div style="display: grid; grid-template-columns: 220px 1fr; gap: 1rem; padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0;">
                <span style="color: #64748b; font-size: 0.9rem;">Sumber Pendanaan</span>
                <span style="color: #0f172a; font-size: 0.95rem; font-weight: 500;">{{ $intangibleAsset->funding_source ?? '-' }}</span>
            </div>
            <div style="display: grid; grid-template-columns: 220px 1fr; gap: 1rem; padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0;">
                <span style="color: #64748b; font-size: 0.9rem;">No. Kontrak / SK</span>
                <span style="color: #0f172a; font-size: 0.95rem; font-weight: 500;">{{ $intangibleAsset->contract_number ?? '-' }}</span>
            </div>
            <div style="display: grid; grid-template-columns: 220px 1fr; gap: 1rem; padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0;">
                <span style="color: #64748b; font-size: 0.9rem;">PIC / Penanggung Jawab</span>
                <span style="color: #0f172a; font-size: 0.95rem; font-weight: 500;">{{ $intangibleAsset->pic->name ?? '-' }}</span>
            </div>
            <div style="display: grid; grid-template-columns: 220px 1fr; gap: 1rem; padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0;">
                <span style="color: #64748b; font-size: 0.9rem;">Kapasitas / Kuota</span>
                <span style="color: #0f172a; font-size: 0.95rem; font-weight: 500;">{{ $intangibleAsset->quota ?? '-' }}</span>
            </div>
            @if(isset($intangibleAsset->assigned_user_email) && $intangibleAsset->assigned_user_email)
            <div style="display: grid; grid-template-columns: 220px 1fr; gap: 1rem; padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0;">
                <span style="color: #64748b; font-size: 0.9rem;">Email Pengguna</span>
                <span style="color: #0f172a; font-size: 0.95rem; font-weight: 500;">{{ $intangibleAsset->assigned_user_email }}</span>
            </div>
            @endif
            @if ($intangibleAsset->access_url)
            <div style="display: grid; grid-template-columns: 220px 1fr; gap: 1rem; padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0;">
                <span style="color: #64748b; font-size: 0.9rem;">URL Akses</span>
                <a href="{{ $intangibleAsset->access_url }}" target="_blank" style="color: #2563eb; text-decoration: underline; font-size: 0.95rem;">Kunjungi Tautan ↗</a>
            </div>
            @endif
        </div>
    </div>

    {{-- TABEL SPESIFIKASI --}}
    @if ($intangibleAsset->category_data && count($intangibleAsset->category_data) > 0)
    <div style="margin-bottom: 2.5rem;">
        <h3 style="font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; margin: 0 0 0.75rem;">Spesifikasi Khusus</h3>

        <div style="border-top: 1px solid #e2e8f0;">
            @foreach ($schema as $key => $field)
            @if (is_array($field) && isset($field['in_batch']) && $field['in_batch'])
            @php $value = $intangibleAsset->category_data[$key] ?? null; @endphp
            @if ($value !== null && $value !== '')
            <div style="display: grid; grid-template-columns: 220px 1fr; gap: 1rem; padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0;">
                <span style="color: #64748b; font-size: 0.9rem;">{{ $field['label'] }}</span>
                <span style="color: #0f172a; font-size: 0.95rem; font-weight: 500;">
                    @if ($key === 'product_key')
                    <span style="font-family: monospace;">****-****-{{ substr($value, -4) }}</span>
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

    {{-- TABEL PENGADAAN --}}
    @if ($intangibleAsset->request)
    <div style="margin-bottom: 2.5rem;">
        <h3 style="font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; margin: 0 0 0.75rem;">Pengadaan Terkait</h3>

        <div style="border-top: 1px solid #e2e8f0;">
            <div style="display: grid; grid-template-columns: 220px 1fr; gap: 1rem; padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0;">
                <span style="color: #64748b; font-size: 0.9rem;">Nomor Pengajuan</span>
                <a href="{{ route('requests.show', $intangibleAsset->request) }}" style="color: #2563eb; text-decoration: underline; font-size: 0.95rem;">{{ $intangibleAsset->request->request_id ?? 'N/A' }}</a>
            </div>
            <div style="display: grid; grid-template-columns: 220px 1fr; gap: 1rem; padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0;">
                <span style="color: #64748b; font-size: 0.9rem;">Status</span>
                <span style="color: #0f172a; font-size: 0.95rem; font-weight: 500;">{{ $intangibleAsset->request->status_label ?? ($intangibleAsset->request->status ?? '-') }}</span>
            </div>
            <div style="display: grid; grid-template-columns: 220px 1fr; gap: 1rem; padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0;">
                <span style="color: #64748b; font-size: 0.9rem;">Pengaju</span>
                <span style="color: #0f172a; font-size: 0.95rem; font-weight: 500;">{{ $intangibleAsset->request->requester->name ?? '-' }}</span>
            </div>
        </div>
    </div>
    @endif

    {{-- DOKUMEN --}}
    @if ($intangibleAsset->certificate_file)
    <div style="margin-bottom: 2.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
            <span style="color: #64748b; font-size: 0.9rem;">Dokumen Sertifikat / Bukti</span>
            @can('downloadCertificate', $intangibleAsset)
            <a href="{{ route('intangible-assets.download-certificate', $intangibleAsset) }}" style="color: #2563eb; text-decoration: underline; font-size: 0.9rem;">⬇️ Unduh Dokumen</a>
            @endcan
        </div>
    </div>
    @endif

    {{-- RIWAYAT --}}
    @if ($intangibleAsset->logs && $intangibleAsset->logs->count() > 0)
    <div>
        <h3 style="font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; margin: 0 0 0.75rem;">Riwayat Perubahan</h3>

        <div style="border-top: 1px solid #e2e8f0;">
            @foreach ($intangibleAsset->logs as $log)
            <div style="display: grid; grid-template-columns: 220px 1fr; gap: 1rem; padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0;">
                <span style="color: #64748b; font-size: 0.9rem;">{{ $log->created_at->format('d M Y, H:i') }}</span>
                <span style="color: #0f172a; font-size: 0.95rem;">
                    <strong>{{ $log->description }}</strong><br>
                    <span style="font-size: 0.85rem; color: #64748b;">oleh {{ $log->user->name ?? 'Sistem' }}</span>
                </span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection
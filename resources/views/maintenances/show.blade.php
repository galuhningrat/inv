@extends('layouts.app')

@section('title', 'Tiket Pemeliharaan - ' . $maintenance->maintenance_id)
@section('page-title', 'Tiket Pemeliharaan')

@push('styles')
<style>
    .mnt-shell {
        max-width: 1080px;
        margin: 0 auto;
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }
    body.dark-mode .mnt-shell {
        background: #1e293b;
        border-color: #334155;
    }
    .mnt-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid var(--border-color, #e2e8f0);
        background: var(--card-bg, #ffffff);
    }
    body.dark-mode .mnt-topbar {
        background: #1e293b;
        border-bottom-color: #334155;
    }
    .mnt-topbar-left {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
        min-width: 0;
    }
    .mnt-ticket-id {
        margin: 0;
        font-size: 1.12rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .mnt-type-pill {
        display: inline-flex;
        align-items: center;
        padding: 0.22rem 0.65rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.02em;
    }
    .mnt-type-emergency {
        background: rgba(239, 68, 68, 0.12);
        color: #dc2626;
        border: 1px solid rgba(239, 68, 68, 0.25);
    }
    .mnt-type-regular {
        background: rgba(37, 99, 235, 0.12);
        color: #2563eb;
        border: 1px solid rgba(37, 99, 235, 0.25);
    }
    body.dark-mode .mnt-type-emergency {
        background: rgba(239, 68, 68, 0.2);
        color: #fca5a5;
    }
    body.dark-mode .mnt-type-regular {
        background: rgba(59, 130, 246, 0.2);
        color: #93c5fd;
    }
    .mnt-back-btn {
        min-height: 36px;
        padding: 0.4rem 0.85rem;
        border-radius: 9px;
        font-size: 0.82rem;
        font-weight: 600;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .mnt-body {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }
    .mnt-card {
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 14px;
        padding: 1.25rem;
    }
    body.dark-mode .mnt-card {
        background: #0f172a;
        border-color: #334155;
    }
    .mnt-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1rem;
        padding-bottom: 0.6rem;
        border-bottom: 1px solid var(--border-color, #e2e8f0);
    }
    body.dark-mode .mnt-card-head {
        border-bottom-color: #1e293b;
    }
    .mnt-card-title {
        margin: 0;
        font-size: 0.96rem;
        font-weight: 800;
        color: var(--text-primary);
    }

    .mnt-asset-title {
        margin: 0 0 0.85rem;
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--text-primary);
        line-height: 1.3;
    }
    .mnt-asset-code {
        font-family: monospace;
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--primary-color, #2563eb);
    }
    .mnt-meta-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.75rem;
        margin-bottom: 1rem;
    }
    .mnt-meta-item {
        background: var(--light-bg, #f8fafc);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 10px;
        padding: 0.7rem 0.85rem;
        min-width: 0;
    }
    body.dark-mode .mnt-meta-item {
        background: #1e293b;
        border-color: #334155;
    }
    .mnt-meta-label {
        display: block;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: var(--text-secondary);
        margin-bottom: 0.22rem;
    }
    .mnt-meta-val {
        font-size: 0.86rem;
        font-weight: 700;
        color: var(--text-primary);
        overflow-wrap: anywhere;
    }
    .mnt-desc-box {
        background: var(--light-bg, #f8fafc);
        border-left: 3.5px solid var(--primary-color, #2563eb);
        border-radius: 8px;
        padding: 0.85rem 1rem;
        font-size: 0.88rem;
        line-height: 1.55;
        color: var(--text-primary);
    }
    body.dark-mode .mnt-desc-box {
        background: #1e293b;
    }

    .mnt-emergency-card {
        background: rgba(245, 158, 11, 0.06);
        border: 1px solid rgba(245, 158, 11, 0.3);
        border-left: 4px solid #f59e0b;
        border-radius: 14px;
        padding: 1.25rem;
    }
    body.dark-mode .mnt-emergency-card {
        background: rgba(245, 158, 11, 0.08);
        border-color: rgba(245, 158, 11, 0.35);
    }
    .mnt-emg-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.75rem;
        margin-bottom: 0.9rem;
    }
    .mnt-emg-narrative {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.75rem;
    }
    .mnt-emg-block {
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 10px;
        padding: 0.78rem 0.95rem;
        font-size: 0.85rem;
        line-height: 1.5;
    }
    body.dark-mode .mnt-emg-block {
        background: #0f172a;
        border-color: #334155;
    }
    .mnt-audit-note {
        margin-top: 0.85rem;
        padding: 0.65rem 0.9rem;
        border-radius: 8px;
        background: rgba(14, 165, 233, 0.08);
        border: 1px solid rgba(14, 165, 233, 0.22);
        font-size: 0.78rem;
        color: var(--text-secondary);
        line-height: 1.45;
    }

    .mnt-body .form-control {
        min-height: 42px;
        border-radius: 9px;
        font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, sans-serif;
        font-size: 0.86rem;
    }
    .mnt-file-picker {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        min-height: 42px;
        padding: 0.38rem 0.75rem;
        border: 1.5px dashed var(--border-color, #cbd5e1);
        border-radius: 9px;
        background: var(--light-bg, #f8fafc);
        cursor: pointer;
        min-width: 0;
    }
    body.dark-mode .mnt-file-picker {
        background: #1e293b;
        border-color: #334155;
    }
    .mnt-file-btn {
        padding: 0.28rem 0.65rem;
        border-radius: 6px;
        background: rgba(37, 99, 235, 0.12);
        color: var(--primary-color, #2563eb);
        font-size: 0.76rem;
        font-weight: 700;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .mnt-file-name {
        font-size: 0.8rem;
        color: var(--text-secondary);
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .mnt-attach-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.55rem;
        margin-top: 0.85rem;
    }
    .mnt-attach-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.6rem;
        padding: 0.65rem 0.85rem;
        border-radius: 9px;
        background: var(--light-bg, #f8fafc);
        border: 1px solid var(--border-color, #e2e8f0);
        font-size: 0.82rem;
    }
    body.dark-mode .mnt-attach-item {
        background: #1e293b;
        border-color: #334155;
    }

    .mnt-cost-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.86rem;
    }
    .mnt-cost-table th {
        text-align: left;
        padding: 0.6rem 0.75rem;
        font-size: 0.74rem;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: var(--text-secondary);
        background: var(--light-bg, #f8fafc);
        border-bottom: 1px solid var(--border-color, #e2e8f0);
    }
    body.dark-mode .mnt-cost-table th {
        background: #1e293b;
        border-bottom-color: #334155;
    }
    .mnt-cost-table td {
        padding: 0.68rem 0.75rem;
        border-bottom: 1px solid var(--border-color, #e2e8f0);
        color: var(--text-primary);
    }
    body.dark-mode .mnt-cost-table td {
        border-bottom-color: #1e293b;
    }
    .mnt-cost-total-row td {
        font-weight: 800;
        font-size: 0.94rem;
        border-bottom: none;
        background: rgba(37, 99, 235, 0.04);
    }

    .mnt-timeline {
        list-style: none;
        margin: 0;
        padding: 0 0 0 1.15rem;
        border-left: 2px solid var(--border-color, #cbd5e1);
        display: flex;
        flex-direction: column;
        gap: 0.9rem;
    }
    body.dark-mode .mnt-timeline {
        border-left-color: #334155;
    }
    .mnt-timeline-item {
        position: relative;
        font-size: 0.84rem;
    }
    .mnt-timeline-item::before {
        content: "";
        position: absolute;
        left: -1.5rem;
        top: 0.3rem;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: var(--primary-color, #2563eb);
        border: 2px solid var(--card-bg, #ffffff);
    }
    body.dark-mode .mnt-timeline-item::before {
        border-color: #0f172a;
    }
    .mnt-tl-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.35rem;
    }

    @media (max-width: 768px) {
        .mnt-shell {
            border-radius: 12px;
        }
        .mnt-topbar {
            padding: 0.85rem 1rem !important;
            flex-direction: row !important;
            align-items: center !important;
        }
        .mnt-body {
            padding: 1rem;
            gap: 1rem;
        }
        .mnt-meta-grid,
        .mnt-emg-grid,
        .mnt-emg-narrative,
        .mnt-attach-list {
            grid-template-columns: 1fr !important;
        }
        .mnt-body .form-row {
            grid-template-columns: 1fr !important;
        }
        .mnt-cost-table,
        .mnt-cost-table tbody {
            display: block !important;
            width: 100% !important;
        }
        .mnt-cost-table thead {
            display: none !important;
        }
        .mnt-cost-table tbody tr {
            display: flex !important;
            flex-direction: column !important;
            gap: 0.3rem !important;
            padding: 0.75rem !important;
            margin-bottom: 0.55rem !important;
            background: var(--light-bg, #f8fafc) !important;
            border: 1px solid var(--border-color, #e2e8f0) !important;
            border-radius: 10px !important;
        }
        body.dark-mode .mnt-cost-table tbody tr {
            background: #1e293b !important;
            border-color: #334155 !important;
        }
        .mnt-cost-table tbody td {
            display: block !important;
            width: 100% !important;
            padding: 0 !important;
            border: none !important;
            text-align: left !important;
            white-space: normal !important;
        }
        .mnt-cost-table tbody td:nth-child(1) {
            font-size: 0.76rem !important;
            text-transform: uppercase !important;
            letter-spacing: 0.03em !important;
            color: var(--primary-color, #2563eb) !important;
        }
        .mnt-cost-table tbody td:nth-child(3)::before {
            content: "Jumlah: ";
            color: var(--text-secondary);
            font-weight: 500;
        }
        .mnt-cost-table tbody td:nth-child(4) {
            font-weight: 700 !important;
            font-size: 0.92rem !important;
            margin-top: 0.2rem !important;
        }
        .mnt-cost-table tbody tr.mnt-cost-total-row {
            flex-direction: row !important;
            align-items: center !important;
            justify-content: space-between !important;
            background: rgba(37, 99, 235, 0.08) !important;
        }
        .mnt-cost-table tbody tr.mnt-cost-total-row td {
            width: auto !important;
            margin: 0 !important;
            color: var(--text-primary) !important;
        }
        .mnt-body .btn {
            width: 100%;
            min-height: 42px;
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')
<div class="mnt-shell">
    <div class="mnt-topbar">
        <div class="mnt-topbar-left">
            <h3 class="mnt-ticket-id">{{ $maintenance->maintenance_id }}</h3>
            <span class="mnt-type-pill {{ $maintenance->type === 'Emergensi' ? 'mnt-type-emergency' : 'mnt-type-regular' }}">
                {{ $maintenance->type }}
            </span>
        </div>
        <a href="{{ route('maintenances.index') }}" class="btn btn-secondary mnt-back-btn">&larr; Kembali</a>
    </div>

    <div class="mnt-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        {{-- Kartu 1: Ringkasan Perangkat & Keluhan --}}
        <div class="mnt-card">
            <div class="mnt-card-head">
                <h4 class="mnt-card-title">Informasi Perangkat &amp; Laporan</h4>
                <span class="status-badge {{ $maintenance->status === 'Selesai' ? 'available' : 'pending' }}">{{ $maintenance->status }}</span>
            </div>
            <h2 class="mnt-asset-title">
                {{ $maintenance->asset->name ?? '-' }}
                <span class="mnt-asset-code">({{ $maintenance->asset->asset_id ?? '-' }})</span>
            </h2>
            <div class="mnt-meta-grid">
                <div class="mnt-meta-item">
                    <span class="mnt-meta-label">Unit Pemilik</span>
                    <span class="mnt-meta-val">{{ $maintenance->asset->unit?->name ?? '-' }}</span>
                </div>
                <div class="mnt-meta-item">
                    <span class="mnt-meta-label">Lokasi Penempatan</span>
                    <span class="mnt-meta-val">{{ $maintenance->asset->location_detail ?? $maintenance->asset->location ?? '-' }}</span>
                </div>
                <div class="mnt-meta-item">
                    <span class="mnt-meta-label">Dilaporkan Oleh</span>
                    <span class="mnt-meta-val">{{ $maintenance->recorder?->name ?? '-' }}</span>
                </div>
                <div class="mnt-meta-item">
                    <span class="mnt-meta-label">Waktu Laporan</span>
                    <span class="mnt-meta-val">{{ $maintenance->created_at?->format('d/m/Y H:i') ?? '-' }}</span>
                </div>
            </div>
            <div class="mnt-desc-box">
                <strong>Deskripsi Kerusakan / Keluhan</strong><br>
                {{ $maintenance->description }}
            </div>
        </div>

        {{-- Kartu 2: Laporan Insiden Emergency --}}
        @php $incident = $maintenance->incident; @endphp
        @if($maintenance->type === 'Emergensi' && $incident)
            @php
                $detectedMinutes = ($incident->created_at && $incident->detected_at) ? $incident->detected_at->diffInMinutes($incident->created_at) : null;
                $activationMinutes = ($incident->detected_at && $incident->emergency_activated_at) ? $incident->detected_at->diffInMinutes($incident->emergency_activated_at) : null;
            @endphp
            <div class="mnt-emergency-card">
                <div class="mnt-card-head">
                    <h4 class="mnt-card-title">Laporan Insiden Emergency</h4>
                    <span class="status-badge maintenance">Urgensi: {{ $incident->urgency }}</span>
                </div>
                <div class="mnt-emg-grid">
                    <div class="mnt-meta-item">
                        <span class="mnt-meta-label">Waktu Deteksi</span>
                        <span class="mnt-meta-val">{{ $incident->detected_at?->format('d/m/Y H:i') ?? '-' }}</span>
                    </div>
                    <div class="mnt-meta-item">
                        <span class="mnt-meta-label">Lokasi Kejadian</span>
                        <span class="mnt-meta-val">{{ $incident->location ?? '-' }}</span>
                    </div>
                    <div class="mnt-meta-item">
                        <span class="mnt-meta-label">Pelaksana &amp; Kontak</span>
                        <span class="mnt-meta-val">
                            {{ $incident->technician_type ?? '-' }} &middot;
                            {{ $incident->technician?->name ?? $incident->technician_name ?? $incident->vendor_name ?? '-' }}
                            @if($incident->technician_contact ?? $incident->vendor_contact)
                                <br><small>{{ $incident->technician_contact ?? $incident->vendor_contact }}</small>
                            @endif
                        </span>
                    </div>
                    <div class="mnt-meta-item">
                        <span class="mnt-meta-label">Konfirmasi Unit</span>
                        <span class="mnt-meta-val">{{ $incident->unit_confirmed_at?->format('d/m/Y H:i') ?? 'Belum dikonfirmasi' }}</span>
                    </div>
                    <div class="mnt-meta-item">
                        <span class="mnt-meta-label">Aktivasi Sarpras</span>
                        <span class="mnt-meta-val">{{ $incident->emergency_activated_at?->format('d/m/Y H:i') ?? 'Belum diaktivasi' }}</span>
                    </div>
                    <div class="mnt-meta-item">
                        <span class="mnt-meta-label">Keputusan Ketua STTI</span>
                        <span class="mnt-meta-val">{{ $incident->rector_decision ?? 'Menunggu review' }}</span>
                    </div>
                </div>
                <div class="mnt-emg-narrative">
                    <div class="mnt-emg-block">
                        <strong>Kronologi Kejadian</strong><br>
                        {{ $incident->chronology ?? '-' }}
                    </div>
                    <div class="mnt-emg-block">
                        <strong>Kondisi &amp; Dampak Operasional</strong><br>
                        Kondisi: {{ $incident->incident_condition ?? '-' }}<br>
                        Dampak: {{ $incident->operational_impact ?? '-' }}
                    </div>
                    <div class="mnt-emg-block">
                        <strong>Tindakan Darurat</strong><br>
                        {{ $incident->emergency_actions ?? '-' }}
                    </div>
                    <div class="mnt-emg-block">
                        <strong>Rekomendasi Tindak Lanjut</strong><br>
                        {{ $incident->recommendation ?? '-' }}
                        @if($incident->rector_notes)
                            <br><small>Catatan Ketua: {{ $incident->rector_notes }}</small>
                        @endif
                    </div>
                </div>
                @if($incident->emergency_activated_at && $activationMinutes !== null)
                    <div class="mnt-audit-note">
                        Indikator Audit Waktu: Deteksi {{ $detectedMinutes !== null && $detectedMinutes < 15 ? 'di bawah 15 menit' : 'di atas/tepat 15 menit' }}; aktivasi {{ $activationMinutes < 30 ? 'di bawah 30 menit' : 'di atas/tepat 30 menit' }}. Indikator ini bersifat pencatatan audit dan tidak menjamin SLA otomatis.
                    </div>
                @endif
            </div>
        @endif

        {{-- Form Verifikasi Reguler --}}
        @if($maintenance->type !== 'Emergensi' && $maintenance->status === 'Menunggu Verifikasi')
            @can('verify', $maintenance)
                <div class="mnt-card">
                    <div class="mnt-card-head"><h4 class="mnt-card-title">Verifikasi Usulan Pemeliharaan</h4></div>
                    <form method="POST" action="{{ route('maintenances.verify', $maintenance) }}" class="form-row">
                        @csrf
                        <select name="decision" class="form-control" required>
                            <option value="Terima">Terima</option>
                            <option value="Tolak">Tolak</option>
                        </select>
                        <input type="text" name="notes" class="form-control" placeholder="Catatan verifikasi (opsional)">
                        <button type="submit" class="btn btn-primary">Simpan Keputusan</button>
                    </form>
                </div>
            @endcan
        @endif

        {{-- Form Konfirmasi Lapangan Unit --}}
        @if($maintenance->type === 'Emergensi' && $maintenance->status === 'Menunggu Konfirmasi Unit')
            @can('confirmEmergency', $maintenance)
                <div class="mnt-card">
                    <div class="mnt-card-head"><h4 class="mnt-card-title">Konfirmasi Lapangan Unit Pemilik</h4></div>
                    <form method="POST" action="{{ route('maintenances.confirm-emergency', $maintenance) }}" class="form-row">
                        @csrf
                        <input type="text" name="notes" class="form-control" placeholder="Catatan konfirmasi lapangan">
                        <button type="submit" class="btn btn-primary">Konfirmasi Insiden</button>
                    </form>
                </div>
            @endcan
        @endif

        {{-- Form Aktivasi Sarpras --}}
        @if($maintenance->type === 'Emergensi' && $maintenance->status === 'Terkonfirmasi')
            @can('activateEmergency', $maintenance)
                <div class="mnt-card">
                    <div class="mnt-card-head"><h4 class="mnt-card-title">Aktivasi Respons Darurat Sarpras</h4></div>
                    <form method="POST" action="{{ route('maintenances.activate-emergency', $maintenance) }}" class="form-row">
                        @csrf
                        <select name="urgency" class="form-control" required>
                            <option value="Rendah">Rendah</option>
                            <option value="Sedang">Sedang</option>
                            <option value="Tinggi">Tinggi</option>
                            <option value="Kritis">Kritis</option>
                        </select>
                        <input type="text" name="notes" class="form-control" placeholder="Catatan aktivasi">
                        <button type="submit" class="btn btn-primary">Aktifkan Respons Darurat</button>
                    </form>
                </div>
            @endcan
        @endif

        {{-- Form Pembaruan Penanganan / Progres --}}
        @can('update', $maintenance)
            <div class="mnt-card">
                <div class="mnt-card-head">
                    <h4 class="mnt-card-title">{{ $maintenance->type === 'Emergensi' ? 'Pembaruan Penanganan Darurat' : 'Pembaruan Progres Pemeliharaan' }}</h4>
                </div>
                <form method="POST" action="{{ route('maintenances.update', $maintenance) }}">
                    @csrf
                    @method('PUT')
                    <div class="form-row">
                        <div class="form-group">
                            <label>Status Penanganan</label>
                            <select name="status" class="form-control" required>
                                @foreach(($maintenance->type === 'Emergensi' ? ['Dalam Penanganan','Menunggu Komponen','Laporan Menunggu Review Ketua STTI'] : ['Diterima','Dalam Proses','Menunggu Komponen','Selesai']) as $status)
                                    <option value="{{ $status }}" @selected($maintenance->status === $status)>{{ $status }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Kondisi Akhir Aset</label>
                            <select name="asset_condition" class="form-control">
                                <option value="">-- Pertahankan --</option>
                                <option value="Baik">Baik</option>
                                <option value="Rusak Ringan">Rusak Ringan</option>
                                <option value="Rusak Berat">Rusak Berat</option>
                                <option value="Tidak Layak Pakai">Tidak Layak Pakai</option>
                            </select>
                        </div>
                    </div>

                    @if($maintenance->type !== 'Emergensi')
                        <h5 style="margin: 0.5rem 0;">Teknisi / Pelaksana</h5>
                        <div class="form-row">
                            <select name="technician_type" class="form-control">
                                <option value="">-- Pilih --</option>
                                <option value="Internal" @selected($maintenance->technician_type === 'Internal')>Internal</option>
                                <option value="Eksternal" @selected($maintenance->technician_type === 'Eksternal')>Eksternal</option>
                            </select>
                            <select name="technician_id" class="form-control">
                                <option value="">-- Pilih teknisi internal --</option>
                                @foreach($technicians as $technician)
                                    <option value="{{ $technician->id }}" @selected((string)$maintenance->technician_id === (string)$technician->id)>{{ $technician->name }}</option>
                                @endforeach
                            </select>
                            <input type="text" name="technician_name" class="form-control" placeholder="Nama Teknisi / Vendor" value="{{ $maintenance->technician_name }}">
                            <input type="text" name="technician_contact" class="form-control" placeholder="Kontak Pelaksana" value="{{ $maintenance->technician_contact }}">
                        </div>
                    @endif

                    <div class="form-group">
                        <label>Tindakan Darurat / Pekerjaan Teknis</label>
                        <textarea name="emergency_actions" class="form-control" rows="2">{{ $incident->emergency_actions ?? '' }}</textarea>
                    </div>

                    @if($maintenance->type === 'Emergensi')
                        <div class="form-group">
                            <label>Rekomendasi Tindak Lanjut (wajib saat mengajukan review Ketua)</label>
                            <select name="recommendation" class="form-control">
                                <option value="">-- Pilih rekomendasi --</option>
                                <option value="Kembali Beroperasi">Kembali Beroperasi</option>
                                <option value="Perlu Penggantian Aset Baru">Perlu Penggantian Aset Baru</option>
                                <option value="Rekomendasi Penghapusan Aset">Rekomendasi Penghapusan Aset</option>
                            </select>
                        </div>
                    @endif

                    <h5 style="margin: 0.75rem 0 0.4rem;">Tambah Rincian Biaya Suku Cadang / Jasa</h5>
                    <div id="cost-items" style="display:flex;flex-direction:column;gap:0.5rem;">
                        <div class="form-row cost-item" style="margin:0;">
                            <select name="cost_items[0][category]" class="form-control">
                                <option>Jasa</option>
                                <option>Komponen</option>
                                <option>Lainnya</option>
                            </select>
                            <input name="cost_items[0][description]" class="form-control" placeholder="Deskripsi item">
                            <input name="cost_items[0][quantity]" type="number" step="0.01" min="0.01" class="form-control" placeholder="Jumlah">
                            <input name="cost_items[0][unit_price]" type="number" step="0.01" min="0" class="form-control" placeholder="Harga satuan">
                        </div>
                    </div>
                    <div style="margin-top:0.5rem;display:flex;align-items:center;gap:0.75rem;flex-wrap:wrap;">
                        <button type="button" id="add-cost-item" class="btn btn-secondary btn-sm">+ Tambah Baris Biaya</button>
                        <small style="color:var(--text-secondary);">Total biaya dihitung otomatis oleh sistem dari rincian item.</small>
                    </div>

                    <div class="form-group" style="margin-top:0.85rem;">
                        <label>Catatan Penyelesaian / Tindakan</label>
                        <textarea name="resolution_notes" class="form-control" rows="2">{{ $maintenance->resolution_notes }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Progres</button>
                </form>
            </div>
        @endcan

        {{-- Form Keputusan Ketua STTI --}}
        @if($maintenance->status === 'Laporan Menunggu Review Ketua STTI')
            @can('decideEmergency', $maintenance)
                <div class="mnt-card">
                    <div class="mnt-card-head"><h4 class="mnt-card-title">Keputusan Ketua STTI</h4></div>
                    <form method="POST" action="{{ route('maintenances.emergency-decision', $maintenance) }}" class="form-row">
                        @csrf
                        <select name="decision" class="form-control" required>
                            <option value="Disetujui">Disetujui</option>
                            <option value="Perlu Tindak Lanjut">Perlu Tindak Lanjut</option>
                        </select>
                        <input type="text" name="notes" class="form-control" placeholder="Catatan keputusan">
                        <button type="submit" class="btn btn-primary">Catat Keputusan</button>
                    </form>
                </div>
            @endcan
        @endif

        {{-- Kartu 3: Lampiran Privat --}}
        <div class="mnt-card">
            <div class="mnt-card-head">
                <h4 class="mnt-card-title">Lampiran Privat</h4>
                <span>{{ $maintenance->attachments->count() }} berkas</span>
            </div>
            @can('attach', $maintenance)
                <form method="POST" action="{{ route('maintenances.attachments.store', $maintenance) }}" enctype="multipart/form-data" class="form-row">
                    @csrf
                    <select name="category" class="form-control" required>
                        <option value="Foto Insiden">Foto Insiden</option>
                        <option value="Foto Perbaikan">Foto Perbaikan</option>
                        <option value="Invoice">Invoice</option>
                        <option value="Bukti Transaksi">Bukti Transaksi</option>
                        <option value="Dokumen Lain">Dokumen Lain</option>
                    </select>
                    <label class="mnt-file-picker">
                        <span class="mnt-file-btn">Pilih Berkas</span>
                        <span class="mnt-file-name" id="mntAttachName">Belum ada berkas</span>
                        <input type="file" name="file" required style="display:none;" onchange="document.getElementById('mntAttachName').textContent = this.files[0]?.name || 'Belum ada berkas';">
                    </label>
                    <button type="submit" class="btn btn-secondary">Unggah</button>
                </form>
            @endcan
            @if($maintenance->attachments->isNotEmpty())
                <div class="mnt-attach-list">
                    @foreach($maintenance->attachments as $attachment)
                        <div class="mnt-attach-item">
                            <div>
                                <strong>{{ $attachment->category }}</strong><br>
                                <small>{{ $attachment->original_name }}</small>
                            </div>
                            <a href="{{ route('maintenances.attachments.download', [$maintenance, $attachment]) }}" class="btn btn-secondary btn-sm">Unduh</a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Kartu 4: Rincian Biaya --}}
        <div class="mnt-card">
            <div class="mnt-card-head"><h4 class="mnt-card-title">Rincian Biaya Pemeliharaan</h4></div>
            <table class="mnt-cost-table">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Deskripsi Pekerjaan / Suku Cadang</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($maintenance->costItems as $item)
                        <tr>
                            <td>{{ $item->category }}</td>
                            <td>{{ $item->description }}</td>
                            <td>{{ rtrim(rtrim(number_format((float)$item->quantity, 2, ',', '.'), '0'), ',') }}</td>
                            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center;color:var(--text-secondary);">Belum ada rincian biaya tercatat.</td>
                        </tr>
                    @endforelse
                    <tr class="mnt-cost-total-row">
                        <td colspan="3">Total Biaya</td>
                        <td>Rp {{ number_format($maintenance->cost, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Kartu 5: Riwayat & Dokumen Resmi --}}
        <div class="mnt-card">
            <div class="mnt-card-head">
                <h4 class="mnt-card-title">Riwayat Audit &amp; Dokumen Resmi</h4>
                <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                    @if($maintenance->status === 'Selesai')
                        <a href="{{ route('maintenances.documents.report', $maintenance) }}" target="_blank" class="btn btn-secondary btn-sm">Berita Acara PDF</a>
                    @endif
                    @if($maintenance->type === 'Emergensi' && $maintenance->incident?->rector_decided_at)
                        <a href="{{ route('maintenances.documents.incident', $maintenance) }}" target="_blank" class="btn btn-secondary btn-sm">Laporan Insiden PDF</a>
                    @endif
                </div>
            </div>
            <ul class="mnt-timeline">
                @forelse($maintenance->logs as $log)
                    <li class="mnt-timeline-item">
                        <div class="mnt-tl-head">
                            <strong>{{ $log->action ?? $log->status ?? 'Pembaruan' }}</strong>
                            <small style="color:var(--text-secondary);">{{ $log->created_at?->format('d/m/Y H:i') ?? '-' }}</small>
                        </div>
                        @if($log->notes)
                            <div style="margin-top:0.2rem;color:var(--text-secondary);">{{ $log->notes }}</div>
                        @endif
                    </li>
                @empty
                    <li class="mnt-timeline-item" style="color:var(--text-secondary);">Belum ada catatan riwayat.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('add-cost-item')?.addEventListener('click', () => {
    const container = document.getElementById('cost-items');
    const index = container.querySelectorAll('.cost-item').length;
    const row = document.createElement('div');
    row.className = 'form-row cost-item';
    row.style.margin = '0';
    row.innerHTML = `<select name="cost_items[${index}][category]" class="form-control"><option>Jasa</option><option>Komponen</option><option>Lainnya</option></select><input name="cost_items[${index}][description]" class="form-control" placeholder="Deskripsi item"><input name="cost_items[${index}][quantity]" type="number" step="0.01" min="0.01" class="form-control" placeholder="Jumlah"><input name="cost_items[${index}][unit_price]" type="number" step="0.01" min="0" class="form-control" placeholder="Harga satuan">`;
    container.appendChild(row);
});
</script>
@endpush
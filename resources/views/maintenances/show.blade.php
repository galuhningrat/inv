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
        margin: 0 0 0.75rem;
        font-size: 1.28rem;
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

    /* Kartu Laporan Insiden Emergency */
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

    /* Form Controls & File Upload */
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

    /* Tabel Rincian Biaya */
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

    /* Timeline Riwayat */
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
}

@endpush
@section('content')



{{ $maintenance->maintenance_id }}

{{ $maintenance->type }}


← Kembali
@if(session('success'))
{{ session('success') }}
@endif
@if($errors->any())
{{ $errors->first() }}
@endif
{{-- Kartu 1: Ringkasan Aset & Keluhan --}}


Informasi Perangkat & Laporan
{{ $maintenance->status }}
{{ $maintenance->asset->name }}
({{ $maintenance->asset->asset_id }})
Unit Pemilik
{{ $maintenance->asset->unit?->name ?? '-' }}


Lokasi Penempatan
{{ $maintenance->asset->location_detail ?? $maintenance->asset->location ?? '-' }}


Dilaporkan Oleh
{{ $maintenance->recorder?->name ?? '-' }}


Waktu Laporan
{{ $maintenance->created_at?->format('d/m/Y H:i') ?? '-' }}

Deskripsi Kerusakan / Keluhan
{{ $maintenance->description }}

{{-- Kartu 2: Laporan Insiden Emergency (jika tipe Emergensi) --}}
@php $incident = $maintenance->incident; @endphp
@if($maintenance->type === 'Emergensi' && $incident)
@php
$detectedMinutes = $incident->created_at ? $incident->detected_at->diffInMinutes($incident->created_at) : null;
$activationMinutes = $incident->detected_at && $incident->emergency_activated_at ? $incident->detected_at->diffInMinutes($incident->emergency_activated_at) : null;
@endphp
Laporan Insiden Emergency
Urgensi: {{ $incident->urgency }}
Waktu Deteksi
{{ $incident->detected_at?->format('d/m/Y H:i') ?? '-' }}


Lokasi Kejadian
{{ $incident->location ?? '-' }}


Pelaksana & Kontak

{{ $incident->technician_type ?? '-' }} ·
{{ $incident->technician?->name ?? $incident->technician_name ?? $incident->vendor_name ?? '-' }}
@if($incident->technician_contact ?? $incident->vendor_contact)

{{ $incident->technician_contact ?? $incident->vendor_contact }}
@endif



Konfirmasi Unit
{{ $incident->unit_confirmed_at?->format('d/m/Y H:i') ?? 'Belum dikonfirmasi' }}


Aktivasi Sarpras
{{ $incident->emergency_activated_at?->format('d/m/Y H:i') ?? 'Belum diaktivasi' }}


Keputusan Ketua STTI
{{ $incident->rector_decision ?? 'Menunggu review' }}

Kronologi Kejadian
{{ $incident->chronology ?? '-' }}


Kondisi & Dampak Operasional
Kondisi: {{ $incident->incident_condition ?? '-' }}
Dampak: {{ $incident->operational_impact ?? '-' }}


Tindakan Darurat
{{ $incident->emergency_actions ?? '-' }}


Rekomendasi Tindak Lanjut
{{ $incident->recommendation ?? '-' }}
@if($incident->rector_notes)
Catatan Ketua: {{ $incident->rector_notes }}
@endif

@if($incident->emergency_activated_at)

Indikator Audit Waktu: Deteksi {{ $detectedMinutes !== null && $detectedMinutes < 15 ? 'di bawah 15 menit' : 'di atas/tepat 15 menit' }}; aktivasi {{ $activationMinutes < 30 ? 'di bawah 30 menit' : 'di atas/tepat 30 menit' }}. Indikator ini bersifat pencatatan audit dan tidak menjamin SLA otomatis.

@endif
@endif
{{-- Kartu Aksi Tahapan Alur (Verifikasi / Konfirmasi / Aktivasi / Progres / Keputusan Ketua) --}}
@if($maintenance->type !== 'Emergensi' && $maintenance->status === 'Menunggu Verifikasi')
@can('verify', $maintenance)

Verifikasi Usulan Pemeliharaan
@csrf
KeputusanTerimaTolak
Catatan Pemeriksaan
Simpan Keputusan


@endcan
@endif
@if($maintenance->type === 'Emergensi' && $maintenance->status === 'Menunggu Konfirmasi Unit')
@can('confirmEmergency', $maintenance)

Konfirmasi Lapangan Unit Pemilik
@csrf
 Area kejadian telah ditinjau dan diamankan
Konfirmasi Insiden


@endcan
@endif
@if($maintenance->type === 'Emergensi' && $maintenance->status === 'Terkonfirmasi')
@can('activateEmergency', $maintenance)

Aktivasi Respons Darurat Sarpras
@csrf
PrioritasRendahSedangTinggiKritis
Vendor Eksternal
Kontak Vendor
Aktifkan Respons Darurat


@endcan
@endif
@can('update', $maintenance)


{{ $maintenance->type === 'Emergensi' ? 'Pembaruan Penanganan Darurat' : 'Pembaruan Progres Pemeliharaan' }}

@csrf @method('PUT')

Status Penanganan
@foreach(($maintenance->type === 'Emergensi' ? ['Dalam Penanganan','Menunggu Komponen','Laporan Menunggu Review Ketua STTI'] : ['Diterima','Dalam Proses','Menunggu Komponen','Selesai']) as $status)
<option value="{{ $status }}" @selected($maintenance->status === $status)>{{ $status }}
@endforeach


Kondisi Akhir Aset
BaikRusak RinganRusak BeratTidak Layak Pakai

@if($maintenance->type !== 'Emergensi')
Teknisi / Pelaksana
@endif
Jenis Pelaksana-- Pilih --InternalEksternal
Teknisi Internal-- Pilih teknisi internal --@foreach($technicians as $technician){{ $technician->name }}@endforeach
Nama Teknisi / Vendor
Kontak Pelaksana
Tindakan Darurat / Pekerjaan Teknis
@if($maintenance->type === 'Emergensi')
Rekomendasi Tindak Lanjut (wajib saat mengajukan review Ketua)
-- Pilih rekomendasi --
Kembali Beroperasi
Perlu Penggantian Aset Baru
Rekomendasi Penghapusan Aset


@endif
Tambah Rincian Biaya Suku Cadang / Jasa
JasaKomponenLainnya






+ Tambah Baris Biaya
Total biaya dihitung otomatis oleh sistem dari rincian item.

Catatan Penyelesaian / Tindakan
Simpan Progres



@endcan
@if($maintenance->status === 'Laporan Menunggu Review Ketua STTI')
@can('decideEmergency', $maintenance)

Keputusan Ketua STTI
@csrf
KeputusanDisetujuiPerlu Tindak Lanjut
Catatan Keputusan
Catat Keputusan


@endcan
@endif
{{-- Kartu 3: Lampiran Privat --}}
Lampiran Privat
{{ $maintenance->attachments->count() }} berkas
@can('attach', $maintenance)
@csrf

Foto Insiden
Foto Perbaikan
Invoice
Bukti Transaksi
Dokumen Lain
Unggah

@endcan
@if($maintenance->attachments->isNotEmpty())

@foreach($maintenance->attachments as $attachment)


{{ $attachment->category }}
{{ $attachment->original_name }}

Unduh

@endforeach

@endif
{{-- Kartu 4: Rincian Biaya --}}
Rincian Biaya Pemeliharaan
@forelse($maintenance->costItems as $item)
@empty
@endforelse

Kategori    Deskripsi Pekerjaan / Suku Cadang    Qty    Subtotal
{{ $item->category }}
    {{ $item->description }}    {{ rtrim(rtrim(number_format((float)$item->quantity, 2, ',', '.'), '0'), ',') }}    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
Belum ada rincian biaya tercatat.
Total Biaya
    Rp {{ number_format($maintenance->cost, 0, ',', '.') }}

Terapkan Redesign Tiket Pemeliharaan (resources/views/maintenances/show.blade.php)Ekspor ke Spreadsheet
{{-- Kartu 5: Riwayat & Dokumen Resmi --}}
Riwayat Audit & Dokumen Resmi

@if($maintenance->status === 'Selesai')
Berita Acara PDF
@endif
@if($maintenance->type === 'Emergensi' && $maintenance->incident?->rector_decided_at)
Laporan Insiden PDF
@endif

@forelse(\(maintenance->logs as \)log)• @if($log->notes)@endif
@empty• Belum ada catatan riwayat.
@endforelse
@endsection
@push('scripts')

document.getElementById('add-cost-item')?.addEventListener('click', () => {
const container = document.getElementById('cost-items');
const index = container.querySelectorAll('.cost-item').length;
const row = document.createElement('div');
row.className = 'form-row cost-item';
row.style.margin = '0';
row.innerHTML = <select name="cost_items[${index}][category]" class="form-control"><option>Jasa</option><option>Komponen</option><option>Lainnya</option></select><input name="cost_items[${index}][description]" class="form-control" placeholder="Deskripsi item"><input name="cost_items[${index}][quantity]" type="number" step="0.01" min="0.01" class="form-control" placeholder="Jumlah"><input name="cost_items[${index}][unit_price]" type="number" step="0.01" min="0" class="form-control" placeholder="Harga satuan">;
container.appendChild(row);
});

@endpush
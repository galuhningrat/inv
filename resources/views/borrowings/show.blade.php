@extends('layouts.app')

@section('title', 'Detail Peminjaman')
@section('page-title', 'Detail Peminjaman')

@push('styles')
<style>
    .brw-body {
        padding: 1.5rem 2rem;
    }
    .brw-meta-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.85rem;
        margin-bottom: 1.25rem;
    }
    .brw-meta-card {
        background: var(--light-bg);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        padding: 0.85rem 1rem;
        min-width: 0;
    }
    .brw-meta-label {
        font-size: 0.72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--text-secondary);
        margin-bottom: 0.25rem;
    }
    .brw-meta-val {
        font-size: 0.92rem;
        font-weight: 600;
        color: var(--text-primary);
        overflow-wrap: anywhere;
        line-height: 1.4;
    }
    .brw-section-title {
        font-size: 0.98rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 1.5rem 0 0.75rem;
        padding-bottom: 0.45rem;
        border-bottom: 2px solid var(--primary-color);
    }
    .brw-doc-panel {
        background: var(--light-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 1rem 1.25rem;
        margin: 1.25rem 0;
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }
    .brw-doc-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 0.55rem;
        align-items: center;
    }
    .brw-archive-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 0.45rem;
    }
    .brw-archive-list li a {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.45rem 0.75rem;
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 0.84rem;
        font-weight: 600;
        color: var(--primary-color);
        text-decoration: none;
    }
    .brw-archive-list li a:hover {
        border-color: var(--primary-color);
    }
    .brw-action-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-left: 4px solid var(--primary-color);
        border-radius: 12px;
        padding: 1.25rem;
        margin-top: 1.25rem;
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }
    .brw-action-card h3 {
        margin: 0 0 0.25rem;
        font-size: 1rem;
        font-weight: 700;
        color: var(--text-primary);
    }
    .brw-item-check-box {
        background: var(--light-bg);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        padding: 0.9rem 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
    }
    .brw-item-check-box label {
        font-weight: 700;
        font-size: 0.9rem;
        color: var(--text-primary);
        margin: 0;
    }
    .brw-fields-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.75rem;
    }
    .brw-field-group {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
    }
    .brw-field-group label {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--text-secondary);
        margin: 0;
    }
    .brw-form-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem;
        margin-top: 0.25rem;
    }
    .brw-timeline {
        list-style: none;
        padding: 0;
        margin: 0.75rem 0 0;
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
    }
    .brw-timeline-item {
        background: var(--light-bg);
        border: 1px solid var(--border-color);
        border-left: 3px solid var(--primary-color);
        border-radius: 8px;
        padding: 0.7rem 0.95rem;
        font-size: 0.85rem;
        line-height: 1.45;
    }
    .brw-timeline-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.4rem;
        margin-bottom: 0.2rem;
    }
    .brw-body textarea.form-control {
        font-family: inherit !important;
        font-size: 0.88rem !important;
    }
    @media (max-width: 768px) {
        .brw-show-header {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 0.5rem !important;
            padding: 0.85rem 1rem !important;
        }
        .brw-show-header .table-title {
            display: inline-block !important;
            font-size: 1rem !important;
        }
        .brw-show-header .btn {
            width: auto !important;
            padding: 0.35rem 0.72rem !important;
            font-size: 0.76rem !important;
            white-space: nowrap !important;
            flex-shrink: 0 !important;
        }
        .brw-body {
            padding: 1rem;
        }
        .brw-meta-grid,
        .brw-fields-grid {
            grid-template-columns: 1fr;
            gap: 0.65rem;
        }
        .brw-doc-buttons {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0.45rem;
        }
        .brw-doc-buttons .btn,
        .brw-form-actions .btn {
            width: 100%;
            min-height: 40px;
            justify-content: center;
        }
        .brw-body .table-wrapper {
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch !important;
        }
        .brw-body .data-table {
            min-width: 620px !important;
        }
    }
    @media (max-width: 768px) {
        .brw-show-header {
            display: flex !important;
            flex-direction: row !important;
            align-items: flex-start !important;
            justify-content: space-between !important;
            gap: 0.65rem !important;
            padding: 0.95rem 1rem !important;
        }
        .brw-show-header > div:first-child {
            display: flex !important;
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 0.35rem !important;
            min-width: 0 !important;
            flex: 1 !important;
        }
        .brw-show-header .table-title {
            display: block !important;
            font-size: 1.05rem !important;
            font-weight: 800 !important;
            color: var(--primary-color, #2563eb) !important;
            margin: 0 !important;
        }
        .brw-show-header .status-badge {
            white-space: normal !important;
            line-height: 1.25 !important;
            font-size: 0.72rem !important;
        }
        .brw-show-header a.btn {
            width: auto !important;
            min-height: 36px !important;
            padding: 0.38rem 0.75rem !important;
            font-size: 0.78rem !important;
            white-space: nowrap !important;
            flex-shrink: 0 !important;
        }
        /* Ubah tabel Daftar Barang Dipinjam menjadi kartu utuh di Mobile tanpa terpotong */
        .brw-body .table-wrapper {
            overflow-x: visible !important;
        }
        .brw-body .data-table,
        .brw-body .data-table tbody {
            display: block !important;
            width: 100% !important;
            min-width: 0 !important;
        }
        .brw-body .data-table thead {
            display: none !important;
        }
        .brw-body .data-table tbody tr {
            display: flex !important;
            flex-direction: column !important;
            gap: 0.35rem !important;
            padding: 0.85rem !important;
            margin-bottom: 0.65rem !important;
            background: var(--light-bg, #f8fafc) !important;
            border: 1px solid var(--border-color, #cbd5e1) !important;
            border-radius: 10px !important;
        }
        .brw-body .data-table tbody td {
            display: flex !important;
            justify-content: space-between !important;
            align-items: flex-start !important;
            gap: 0.5rem !important;
            width: 100% !important;
            padding: 0.15rem 0 !important;
            border: none !important;
            font-size: 0.82rem !important;
            text-align: right !important;
        }
        .brw-body .data-table tbody td:first-child {
            font-weight: 700 !important;
            font-size: 0.9rem !important;
            color: var(--text-primary) !important;
            text-align: left !important;
            padding-bottom: 0.35rem !important;
            border-bottom: 1px dashed var(--border-color, #cbd5e1) !important;
        }
        .brw-body .data-table tbody td:nth-child(2)::before { content: "Kode Aset"; font-weight: 600; color: var(--text-secondary); }
        .brw-body .data-table tbody td:nth-child(3)::before { content: "Unit Pemilik"; font-weight: 600; color: var(--text-secondary); }
        .brw-body .data-table tbody td:nth-child(4)::before { content: "Jumlah"; font-weight: 600; color: var(--text-secondary); }
        .brw-body .data-table tbody td:nth-child(5)::before { content: "Kondisi Awal"; font-weight: 600; color: var(--text-secondary); }
        .brw-body .data-table tbody td:nth-child(6)::before { content: "Kembali"; font-weight: 600; color: var(--text-secondary); }
    }
    @media (max-width: 768px) {
        .brw-body .data-table thead,
        .brw-body .data-table thead tr,
        .brw-body .data-table thead th {
            display: none !important;
            position: static !important;
            visibility: hidden !important;
            height: 0 !important;
            overflow: hidden !important;
        }
        .brw-show-header {
            position: relative !important;
            z-index: 2 !important;
            background: var(--card-bg, #ffffff) !important;
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 0.65rem !important;
            padding: 0.9rem 1rem !important;
            border-bottom: 1px solid var(--border-color, #e2e8f0) !important;
        }
        .brw-show-header > div:first-child {
            display: flex !important;
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 0.3rem !important;
            min-width: 0 !important;
        }
        .brw-show-header .table-title {
            font-size: 1.05rem !important;
            font-weight: 800 !important;
            margin: 0 !important;
        }
    }
    @media (max-width: 768px) {
        .sinadas-sticky-header,
        .sinadas-sticky-thead,
        .sticky-table-header,
        [class*="sticky-thead"],
        [class*="sticky-header-clone"],
        .data-table-container > table thead,
        body > div[style*="position: fixed"] table thead {
            display: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
            pointer-events: none !important;
        }
        .brw-show-header {
            background: var(--card-bg, #ffffff) !important;
        }
        body.dark-mode .brw-show-header {
            background: #1e293b !important;
            border-bottom-color: #334155 !important;
        }
    }

    @media (max-width: 768px) {
        .table-wrapper table.data-table tbody tr td:first-child {
            display: block !important;
            width: 100% !important;
            text-align: left !important;
            padding-bottom: 0.55rem !important;
            border-bottom: 1px dashed var(--border-color) !important;
        }
        .table-wrapper table.data-table tbody tr td:first-child::before {
            display: none !important;
        }
        .table-wrapper table.data-table tbody tr td:first-child > div {
            justify-content: flex-start !important;
            width: 100% !important;
        }
        .table-wrapper table.data-table tbody tr td:first-child span {
            white-space: normal !important;
            word-break: break-word !important;
            line-height: 1.35 !important;
            text-align: left !important;
        }
    }
</style>
@endpush

@section('content')
@php
    $displayStatus = $borrowing->isOverdue() ? 'Terlambat' : $borrowing->status;
    $statusBadgeClass = match (true) {
        $borrowing->isOverdue() || in_array($borrowing->status, ['Ditolak', 'Dibatalkan']) => 'maintenance',
        in_array($borrowing->status, ['Selesai', 'Disetujui']) => 'available',
        default => 'borrowed',
    };
@endphp

<div class="data-table-container">
    <div class="table-header brw-show-header">
        <div class="sinadas-title-with-back">
            <x-back-button :href="route('borrowings.index')" title="Kembali" />
            <div style="display: flex; align-items: center; gap: 0.65rem; flex-wrap: wrap;">
            <h3 class="table-title" style="margin: 0;">{{ $borrowing->borrowing_id }}</h3>
        </div>
            <span class="status-badge {{ $statusBadgeClass }}">{{ $displayStatus }}</span>
        </div>
        
    </div>

    <div class="brw-body">
                @php
            $orgUnit = trim((string) ($borrowing->requester_unit_snapshot ?? ''));
            $orgForm = trim((string) ($borrowing->organization_name ?? ''));
            if ($orgForm !== '' && ($orgUnit === '' || stripos($orgForm, $orgUnit) !== false)) {
                $orgDisplay = $orgForm;
            } elseif ($orgUnit !== '' && ($orgForm === '' || stripos($orgUnit, $orgForm) !== false)) {
                $orgDisplay = $orgUnit;
            } elseif ($orgForm !== '' && $orgUnit !== '') {
                $orgDisplay = $orgForm . ' (' . $orgUnit . ')';
            } else {
                $orgDisplay = '-';
            }

            $sameDayPeriod = $borrowing->borrow_date && $borrowing->return_date && $borrowing->borrow_date->equalTo($borrowing->return_date);
            $periodDisplay = $sameDayPeriod
                ? $borrowing->borrow_date->format('d/m/Y')
                : ($borrowing->borrow_date->format('d/m/Y') . ' - ' . $borrowing->return_date->format('d/m/Y'));
            if ($borrowing->start_time || $borrowing->end_time) {
                $periodDisplay .= ' (' . ($borrowing->start_time ?: '08:00') . ' - ' . ($borrowing->end_time ?: '12:00') . ' WIB)';
            }

            $contactDisplay = collect([$borrowing->borrower_phone, $borrowing->borrower_email])->filter()->implode(' | ') ?: '-';
            $isRoomOnlyBorrowing = $borrowing->borrowing_category === 'ruangan'
                && $borrowing->items->every(fn ($it) => ($it->item_kind ?? 'barang') === 'ruangan');
        @endphp

        <div class="brw-meta-grid">
            <div class="brw-meta-card">
                <div class="brw-meta-label">Peminjam</div>
                <div class="brw-meta-val">
                    {{ $borrowing->borrower_name }} ({{ $borrowing->borrower_status_label ?? $borrowing->borrower_role }})
                    @if ($borrowing->borrower_identifier)
                        <div style="font-size: 0.78rem; font-weight: 500; color: var(--text-secondary); margin-top: 2px;">
                            {{ strcasecmp((string) ($borrowing->borrower_status_label ?? $borrowing->borrower_role), 'Mahasiswa') === 0 ? 'NIM' : 'NIP / NIDN' }}: {{ $borrowing->borrower_identifier }}
                        </div>
                    @endif
                </div>
            </div>
            <div class="brw-meta-card">
                <div class="brw-meta-label">Program Studi / Unit</div>
                <div class="brw-meta-val">{{ $orgDisplay }}</div>
            </div>
            <div class="brw-meta-card">
                <div class="brw-meta-label">Kontak</div>
                <div class="brw-meta-val">{{ $contactDisplay }}</div>
            </div>
            <div class="brw-meta-card">
                <div class="brw-meta-label">Waktu Peminjaman</div>
                <div class="brw-meta-val">{{ $periodDisplay }}</div>
            </div>
            <div class="brw-meta-card">
                <div class="brw-meta-label">Lokasi Penggunaan</div>
                <div class="brw-meta-val">{{ $borrowing->usage_location ?: '-' }}</div>
            </div>
            <div class="brw-meta-card">
                <div class="brw-meta-label">{{ $isRoomOnlyBorrowing ? 'Latar Belakang Kegiatan' : 'Keperluan' }}</div>
                <div class="brw-meta-val">{{ $borrowing->purpose ?: '-' }}</div>
            </div>
        </div>

        <h4 class="brw-section-title">{{ $isRoomOnlyBorrowing ? 'Rincian Ruangan & Kursi PC Dipinjam' : 'Daftar Barang Dipinjam' }}</h4>
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ $isRoomOnlyBorrowing ? 'Ruangan & Rincian Sesi' : 'Aset' }}</th>
                        <th>Kode</th>
                        <th>Unit Pengampu</th>
                        <th>Jumlah</th>
                        @unless ($isRoomOnlyBorrowing)
                            <th>Kondisi Awal</th>
                            <th>Kembali</th>
                        @endunless
                    </tr>
                </thead>
                <tbody>
                    @foreach($borrowing->items as $item)
                    <tr>
                        <td>
                            <strong>{{ $item->asset_name_snapshot }}</strong>
                            @if (($item->item_kind ?? 'barang') === 'ruangan')
                                <div style="margin-top: 0.4rem; display: flex; flex-wrap: wrap; gap: 0.35rem; font-size: 0.76rem; font-weight: 500;">
                                    @if ($borrowing->activity_type)
                                        <span style="padding: 0.18rem 0.5rem; border-radius: 6px; background: var(--card-bg); border: 1px solid var(--border-color);">Kegiatan: <strong>{{ $borrowing->activity_type }}</strong></span>
                                    @endif
                                    @if ($borrowing->participant_count)
                                        <span style="padding: 0.18rem 0.5rem; border-radius: 6px; background: var(--card-bg); border: 1px solid var(--border-color);">Peserta: <strong>{{ $borrowing->participant_count }} Orang</strong></span>
                                    @endif
                                    @if (!empty($borrowing->selected_pcs))
                                        <span style="padding: 0.18rem 0.5rem; border-radius: 6px; background: rgba(37,99,235,0.1); border: 1px solid rgba(37,99,235,0.3); color: var(--primary-color);">Kursi PC: <strong>{{ collect($borrowing->selected_pcs)->map(fn($n) => 'PC ' . $n)->implode(', ') }}</strong></span>
                                    @endif
                                    @if ($borrowing->supervisor_lecturer)
                                        <span style="padding: 0.18rem 0.5rem; border-radius: 6px; background: var(--card-bg); border: 1px solid var(--border-color);">Dosen Pendamping: <strong>{{ $borrowing->supervisor_lecturer }}</strong></span>
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td><code style="font-size: 0.8rem;">{{ $item->asset_code_snapshot }}</code></td>
                        <td>{{ $item->owner_unit_snapshot ?: '-' }}</td>
                        <td>{{ $item->handed_over_quantity ?: $item->requested_quantity }} {{ $item->unit }}</td>
                        @unless ($isRoomOnlyBorrowing)
                            <td>{{ $item->handover_condition ?: '-' }}</td>
                            <td><strong>{{ $item->returned_quantity }}/{{ $item->handed_over_quantity }}</strong></td>
                        @endunless
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($borrowing->borrowing_category !== 'ruangan' || in_array(auth()->user()->level, ['Admin', 'Sarpras', 'Kalab', 'Aslab'], true))
<div class="card" style="margin-top: 16px;">
    <div class="card-header">
        <h4 style="margin: 0;">Dokumen &amp; Berita Acara Terpadu</h4>
    </div>
    <div class="card-body" style="display: flex; flex-direction: column; gap: 12px;">
        @php
            $latestDocsByType = $borrowing->documents->sortByDesc('generated_at')->unique('document_type')->keyBy('document_type');
            $docRows = [
                ['type' => 'form', 'title' => 'Formulir Permohonan Peminjaman', 'desc' => 'Surat pengajuan resmi peminjam & unit pemilik'],
                ['type' => 'handover', 'title' => 'Berita Acara Serah Terima (BAST)', 'desc' => 'Bukti penyerahan & kondisi awal objek pinjaman'],
                ['type' => 'return', 'title' => 'Berita Acara Pengembalian', 'desc' => 'Inspeksi pengembalian & status tindak lanjut'],
            ];
        @endphp

        @foreach ($docRows as $dr)
            @php $archived = $latestDocsByType->get($dr['type']); @endphp
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; padding: 10px 12px; border: 1px solid var(--border-color, #e2e8f0); border-radius: 10px;">
                <div>
                    <div style="font-weight: 700;">{{ $dr['title'] }}</div>
                    <div style="font-size: 0.82rem; color: var(--text-secondary, #64748b);">
                        {{ $dr['desc'] }}
                        @if ($archived)
                            &middot; Terakhir dibuat {{ optional($archived->generated_at)->format('d/m/Y H:i') }}
                        @endif
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 8px;">
                    @if ($archived)
                        <span class="status-badge available">Arsip</span>
                    @endif
                    <a href="{{ route('borrowings.document', [$borrowing, $dr['type']]) }}" target="_blank" class="btn btn-secondary btn-sm">Cetak PDF</a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@else
<div class="card" style="margin-top: 1rem;"><div class="card-body" style="font-size: 0.85rem; color: var(--text-secondary);">Formulir cetak resmi permohonan penggunaan ruangan laboratorium telah diteruskan langsung ke <strong>Asisten Laboratorium</strong> dan <strong>Kepala Laboratorium</strong> untuk proses verifikasi dan persetujuan.</div></div>
@endif

{{-- Batalkan Pengajuan --}}
        @can('cancel', $borrowing)
        <form method="POST" action="{{ route('borrowings.cancel', $borrowing) }}" style="margin-top: 1rem;">
            @csrf
            <button type="submit" class="btn btn-danger" onclick="return confirm('Batalkan pengajuan peminjaman ini?')">Batalkan Pengajuan</button>
        </form>
        @endcan

        {{-- Form Perbaiki Pengajuan --}}
        @can('revise', $borrowing)
        <form method="POST" action="{{ route('borrowings.update-request', $borrowing) }}" class="brw-action-card">
            @csrf
            @method('PUT')
            <h3>Perbaiki Pengajuan</h3>
            <div class="brw-fields-grid">
                <div class="brw-field-group">
                    <label>Nama Unit / Organisasi</label>
                    <input class="form-control" name="organization_name" value="{{ old('organization_name', $borrowing->organization_name) }}" required>
                </div>
                <div class="brw-field-group">
                    <label>Nama Peminjam</label>
                    <input class="form-control" name="borrower_name" value="{{ old('borrower_name', $borrowing->borrower_name) }}" required>
                </div>
                <div class="brw-field-group">
                    <label>No. HP / WhatsApp</label>
                    <input class="form-control" name="borrower_phone" value="{{ old('borrower_phone', $borrowing->borrower_phone) }}" required>
                </div>
                <div class="brw-field-group">
                    <label>Lokasi Penggunaan</label>
                    <input class="form-control" name="usage_location" value="{{ old('usage_location', $borrowing->usage_location) }}" required>
                </div>
                <div class="brw-field-group">
                    <label>Tanggal Pinjam</label>
                    <input type="date" class="form-control" name="borrow_date" value="{{ old('borrow_date', $borrowing->borrow_date->toDateString()) }}" required>
                </div>
                <div class="brw-field-group">
                    <label>Tanggal Kembali</label>
                    <input type="date" class="form-control" name="return_date" value="{{ old('return_date', $borrowing->return_date->toDateString()) }}" required>
                </div>
            </div>
            <div class="brw-field-group">
                <label>Keperluan Peminjaman</label>
                <textarea class="form-control" name="purpose" rows="2" required>{{ old('purpose', $borrowing->purpose) }}</textarea>
            </div>
            <div id="revision-items" style="display: flex; flex-direction: column; gap: 0.75rem;">
                @foreach($borrowing->items as $i => $item)
                <div class="brw-item-check-box revision-item">
                    <div class="brw-fields-grid">
                        <div class="brw-field-group">
                            <label>Pilih Aset</label>
                            <select class="form-control" name="items[{{ $i }}][asset_id]" required>
                                @foreach($availableAssets as $asset)
                                <option value="{{ $asset->id }}" @selected($asset->id === $item->asset_id)>{{ $asset->batch?->name ?? $asset->name }} — {{ $asset->asset_id }} ({{ $asset->unit?->name }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="brw-field-group">
                            <label>Satuan</label>
                            <input class="form-control" name="items[{{ $i }}][unit]" value="{{ $item->unit }}" required>
                        </div>
                    </div>
                    <input type="hidden" name="items[{{ $i }}][quantity]" value="1">
                    <div class="brw-field-group">
                        <label>Keterangan</label>
                        <input class="form-control" name="items[{{ $i }}][note]" value="{{ $item->item_note }}" placeholder="Keterangan">
                    </div>
                    <div>
                        <button type="button" class="btn btn-danger" style="padding: 0.4rem 0.85rem; font-size: 0.82rem;" onclick="if(document.querySelectorAll('.revision-item').length>1)this.closest('.revision-item').remove()">Hapus Item</button>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="brw-form-actions">
                <button class="btn btn-secondary" type="button" onclick="const root=document.getElementById('revision-items'),n=root.querySelectorAll('.revision-item').length,clone=root.querySelector('.revision-item').cloneNode(true);clone.querySelectorAll('select,input').forEach(e=>{e.name=e.name.replace(/items\[\d+\]/,`items[${n}]`);if(e.tagName==='SELECT')e.selectedIndex=0;else if(e.name.endsWith('[note]'))e.value='';});root.append(clone)">+ Tambah Aset</button>
                <button type="submit" class="btn btn-primary">Kirim Perbaikan</button>
            </div>
        </form>
        @endcan

        {{-- Pemeriksaan Sarpras --}}
        @can('review', $borrowing)
        <form method="POST" action="{{ route('borrowings.review', $borrowing) }}" class="brw-action-card">
            @csrf
            <h3>Pemeriksaan Sarpras</h3>
            <div class="brw-field-group">
                <label>Catatan Pemeriksaan / Kekurangan</label>
                <textarea class="form-control" name="notes" rows="2" placeholder="Catatan pemeriksaan / kekurangan"></textarea>
            </div>
            <div class="brw-form-actions">
                <button type="submit" class="btn btn-warning" name="decision" value="revise">Kembalikan untuk Perbaikan</button>
                <button type="submit" class="btn btn-primary" name="decision" value="forward">Teruskan</button>
            </div>
        </form>
        @endcan

        {{-- Keputusan Ketua STTI / Rektor --}}
        @can('approve', $borrowing)
        <form method="POST" action="{{ route('borrowings.approve', $borrowing) }}" class="brw-action-card">
            @csrf
            <h3>Keputusan Ketua STTI / Rektor</h3>
            <div class="brw-field-group">
                <label>Catatan Keputusan (wajib diisi apabila menolak)</label>
                <textarea class="form-control" name="notes" rows="2" placeholder="Catatan; wajib bila menolak"></textarea>
            </div>
            <div class="brw-form-actions">
                <button type="submit" class="btn btn-success" name="decision" value="approve">Setujui</button>
                <button type="submit" class="btn btn-danger" name="decision" value="reject">Tolak</button>
            </div>
        </form>
        @endcan

        {{-- Serah Terima Fisik Sarpras --}}
        @can('handover', $borrowing)
        <form method="POST" action="{{ route('borrowings.handover', $borrowing) }}" class="brw-action-card">
            @csrf
            <h3>Serah Terima Fisik Sarpras</h3>
            @foreach($borrowing->items as $item)
            <div class="brw-item-check-box">
                <label>{{ $item->asset_name_snapshot }} ({{ $item->asset_code_snapshot }})</label>
                <input type="hidden" name="items[{{ $item->id }}][quantity]" value="1">
                <div class="brw-fields-grid">
                    <div class="brw-field-group">
                        <label>Kondisi Saat Diserahkan</label>
                        <select name="items[{{ $item->id }}][condition]" required class="form-control">
                            <option value="B">B — Baik</option>
                            <option value="RR">RR — Rusak Ringan</option>
                            <option value="RB">RB — Rusak Berat</option>
                        </select>
                    </div>
                    <div class="brw-field-group">
                        <label>Keterangan Unit</label>
                        <input name="items[{{ $item->id }}][note]" class="form-control" placeholder="Keterangan">
                    </div>
                </div>
            </div>
            @endforeach
            <div class="brw-field-group">
                <label>Deskripsi Jaminan (opsional)</label>
                <input name="guarantee_description" class="form-control" placeholder="Mis. KTM / KTP">
            </div>
            <div class="brw-form-actions">
                <button type="submit" class="btn btn-primary">Catat Serah Terima</button>
            </div>
        </form>
        @endcan

        {{-- Pemeriksaan Pengembalian oleh Sarpras --}}
        @can('receiveReturn', $borrowing)
        <form method="POST" action="{{ route('borrowings.return', $borrowing) }}" class="brw-action-card">
            @csrf
            <h3>Pemeriksaan Pengembalian oleh Sarpras</h3>
            @foreach($borrowing->items as $item)
            @php($remaining = max(0, $item->handed_over_quantity - $item->returned_quantity - $item->lost_quantity))
            @if($remaining)
            <div class="brw-item-check-box">
                <label>{{ $item->asset_name_snapshot }} — Sisa {{ $remaining }} unit</label>
                <div class="brw-fields-grid">
                    <div class="brw-field-group">
                        <label>Status Pengembalian Unit</label>
                        <select name="items[{{ $item->id }}][return_status]" class="form-control">
                            <option value="returned">Dikembalikan</option>
                            <option value="pending">Belum dikembalikan pada tahap ini</option>
                            <option value="lost">Hilang</option>
                        </select>
                    </div>
                    <div class="brw-field-group">
                        <label>Kondisi Fisik Saat Kembali</label>
                        <select name="items[{{ $item->id }}][condition]" class="form-control">
                            <option value="B">B — Baik</option>
                            <option value="RR">RR — Rusak Ringan</option>
                            <option value="RB">RB — Rusak Berat</option>
                        </select>
                    </div>
                </div>
                <div class="brw-field-group">
                    <label>Catatan Kondisi Unit</label>
                    <input name="items[{{ $item->id }}][note]" class="form-control" placeholder="Catatan kondisi unit">
                </div>
            </div>
            @endif
            @endforeach

            <div class="brw-field-group">
                <label>Status Keseluruhan Pengembalian</label>
                <select name="return_outcome" class="form-control" required>
                    <option value="complete_good">Baik dan Lengkap</option>
                    <option value="damaged">Terdapat Kerusakan</option>
                    <option value="lost">Terdapat Kehilangan</option>
                </select>
            </div>

            @if($borrowing->guarantee_description)
            <div class="brw-field-group">
                <label>Jaminan ({{ $borrowing->guarantee_description }}) Dikembalikan?</label>
                <select name="guarantee_returned" class="form-control">
                    <option value="1">Ya</option>
                    <option value="0">Tidak</option>
                </select>
            </div>
            @endif

            <div class="brw-field-group">
                <label>Catatan Kondisi / Kerusakan / Kehilangan</label>
                <textarea name="return_notes" rows="2" class="form-control" placeholder="Catatan kondisi / kerusakan / kehilangan"></textarea>
            </div>

            <div class="brw-form-actions">
                <button type="submit" class="btn btn-primary">Simpan Pengembalian</button>
            </div>
        </form>
        @endcan

        {{-- Penetapan Ganti Rugi (Rektor) --}}
        @can('compensation', $borrowing)
        <form method="POST" action="{{ route('borrowings.compensation', $borrowing) }}" class="brw-action-card">
            @csrf
            <h3>Penetapan Ganti Rugi (Rektor)</h3>
            <div class="brw-fields-grid">
                <div class="brw-field-group">
                    <label>Keputusan Ganti Rugi</label>
                    <select name="compensation_decision" class="form-control" required>
                        <option value="imposed">Dikenakan</option>
                        <option value="waived">Tidak dikenakan</option>
                    </select>
                </div>
                <div class="brw-field-group">
                    <label>Nilai Nominal (Rp)</label>
                    <input type="number" step="0.01" min="0" name="compensation_amount" class="form-control" value="{{ old('compensation_amount', $borrowing->compensation_amount) }}">
                </div>
            </div>
            <div class="brw-field-group">
                <label>Status Pembayaran</label>
                <select name="compensation_status" class="form-control">
                    <option value="unpaid">Belum Dibayar</option>
                    <option value="paid">Dibayar</option>
                    <option value="waived">Tidak Dikenakan</option>
                </select>
            </div>
            <div class="brw-form-actions">
                <button type="submit" class="btn btn-primary">Simpan Keputusan</button>
            </div>
        </form>
        @endcan

        {{-- Penanganan Sanksi Akademik --}}
        @can('academicSanction', $borrowing)
        <form method="POST" action="{{ route('borrowings.academic-sanction', $borrowing) }}" class="brw-action-card">
            @csrf
            <h3>Penanganan Sanksi Akademik</h3>
            <div class="brw-fields-grid">
                <div class="brw-field-group">
                    <label>Penerapan Sanksi</label>
                    <select name="sanction_decision" class="form-control" required>
                        <option value="imposed">Dikenakan</option>
                        <option value="waived">Tidak dikenakan</option>
                    </select>
                </div>
                <div class="brw-field-group">
                    <label>Status Sanksi</label>
                    <select name="sanction_status" class="form-control">
                        <option value="pending">Menunggu</option>
                        <option value="in_progress">Diproses</option>
                        <option value="completed">Selesai</option>
                        <option value="waived">Tidak Dikenakan</option>
                    </select>
                </div>
            </div>
            <div class="brw-field-group">
                <label>Catatan Sanksi Akademik</label>
                <textarea name="sanction_notes" rows="2" class="form-control" placeholder="Catatan sanksi akademik"></textarea>
            </div>
            <div class="brw-form-actions">
                <button type="submit" class="btn btn-primary">Simpan Catatan</button>
            </div>
        </form>
        @endcan

        {{-- Timeline Histori --}}
        <h4 class="brw-section-title">Histori Peminjaman</h4>
        <?php $timelineEventsList = $borrowing->events()->with('actor')->orderBy('id')->get(); ?>
        <div style="display: flex; flex-direction: column; gap: 0.65rem; position: relative; padding-left: 1.15rem; border-left: 2px solid var(--border-color); margin-left: 0.45rem;">
            @if ($timelineEventsList->count() > 0)
                @foreach ($timelineEventsList as $ev)
                    <?php
                        $toSt = (string) ($ev->to_status ?? '');
                        $fromSt = (string) ($ev->from_status ?? '');
                        $noteStr = (string) ($ev->notes ?? '');
                        $isDone = in_array($toSt, ['Disetujui', 'Selesai', 'Dipinjam', 'Aktif'], true);
                        $isRejected = in_array($toSt, ['Ditolak', 'Dibatalkan', 'Terlambat'], true);
                        $dotColor = $isRejected ? '#dc2626' : ($isDone ? '#10b981' : '#3b82f6');

                        $actorLvl = (string) ($ev->actor?->level ?? '');
                        if ($fromSt === '') {
                            $titleLabel = 'Pengajuan Peminjaman Dibuat';
                        } elseif ($actorLvl === 'Aslab' || stripos($noteStr, 'Asisten Laboratorium') !== false || $fromSt === 'Disetujui Kalab (Menunggu Aslab)') {
                            $titleLabel = $toSt === 'Disetujui'
                                ? 'Diverifikasi Aslab & Resmi Disetujui'
                                : 'Diverifikasi Asisten Laboratorium';
                        } elseif ($actorLvl === 'Kalab' || stripos($noteStr, 'Kepala Laboratorium') !== false || stripos($toSt, 'Kalab') !== false || $fromSt === 'Diverifikasi Aslab (Menunggu Kalab)') {
                            $titleLabel = $toSt === 'Disetujui'
                                ? 'Disahkan Kalab & Resmi Disetujui'
                                : 'Disahkan Kepala Laboratorium';
                        } elseif ($toSt === 'Ditolak') {
                            $titleLabel = 'Permohonan Ditolak';
                        } elseif ($toSt === 'Dipinjam' || $toSt === 'Aktif') {
                            $titleLabel = 'Serah Terima Aset / Ruangan';
                        } elseif ($toSt === 'Selesai') {
                            $titleLabel = 'Pengembalian Selesai';
                        } else {
                            $titleLabel = 'Perubahan Status Peminjaman';
                        }
                    ?>
                    <div style="position: relative; background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 10px; padding: 0.65rem 0.85rem;">
                        <span style="position: absolute; left: -1.52rem; top: 0.9rem; width: 10px; height: 10px; border-radius: 50%; background: {{ $dotColor }}; border: 2px solid var(--card-bg);"></span>
                        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; gap: 0.4rem; align-items: center;">
                            <div style="font-weight: 700; font-size: 0.86rem; color: var(--text-primary);">
                                {{ $titleLabel }}
                                @if ($toSt !== '')
                                    <span style="margin-left: 0.35rem; font-size: 0.72rem; font-weight: 600; padding: 0.12rem 0.48rem; border-radius: 999px; background: var(--light-bg); border: 1px solid var(--border-color); color: var(--text-secondary);">
                                        {{ $toSt }}
                                    </span>
                                @endif
                            </div>
                            <div style="font-size: 0.75rem; color: var(--text-secondary);">
                                {{ $ev->created_at ? $ev->created_at->copy()->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB' : '-' }}
                            </div>
                        </div>
                        @if ($noteStr !== '' || $ev->actor)
                            <div style="margin-top: 0.3rem; font-size: 0.8rem; color: var(--text-secondary);">
                                @if ($noteStr !== '')
                                    {{ $noteStr }}
                                @elseif ($ev->actor)
                                    Diproses oleh <strong>{{ $ev->actor->name }}</strong>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            @else
                <div style="font-size: 0.84rem; color: var(--text-secondary);">Belum ada histori peminjaman.</div>
            @endif
        </div>
    </div>
</div>
@endsection

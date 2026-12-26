@extends('layouts.app')

@section('title', 'Peminjaman')
@section('page-title', 'Manajemen Peminjaman')

@section('content')
<style>
    .btn-ux {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.38rem;
        min-height: 38px;
        padding: 0.44rem 0.85rem;
        border-radius: 8px;
        font-family: inherit;
        font-size: 0.82rem;
        font-weight: 600;
        line-height: 1.2;
        cursor: pointer;
        text-decoration: none;
        transition: transform 0.12s ease, background-color 0.15s ease, border-color 0.15s ease;
    }
    .btn-ux:active { transform: scale(0.98); }
    .btn-ux:focus-visible {
        outline: 3px solid rgba(37, 99, 235, 0.35);
        outline-offset: 1px;
    }
    .btn-ux-primary {
        background: #16a34a;
        color: #ffffff;
        border: 1px solid #15803d;
    }
    .btn-ux-primary:hover { background: #15803d; }
    .btn-ux-secondary {
        background: var(--card-bg, #ffffff);
        color: var(--text-primary, #0f172a);
        border: 1px solid var(--border-color, #cbd5e1);
    }
    .btn-ux-secondary:hover {
        background: var(--light-bg, #f8fafc);
        border-color: #94a3b8;
    }
    .btn-ux-danger {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }
    .btn-ux-danger:hover {
        background: #fee2e2;
        border-color: #f87171;
    }

    body.dark-mode .btn-ux-primary {
        background: #15803d;
        color: #f0fdf4;
        border-color: #22c55e;
    }
    body.dark-mode .btn-ux-secondary {
        background: #1e293b;
        color: #f1f5f9;
        border-color: #334155;
    }
    body.dark-mode .btn-ux-danger {
        background: rgba(239, 68, 68, 0.15);
        color: #fca5a5;
        border-color: rgba(239, 68, 68, 0.35);
    }

    .brw-actions-cell {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.4rem;
    }
    .brw-actions-cell form { margin: 0; }

    @media (max-width: 768px) {
        .btn-ux {
            min-height: 44px;
            font-size: 0.84rem;
        }
        .brw-index-header {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 0.5rem !important;
        }
        .brw-index-header .btn {
            width: auto !important;
            padding: 0.45rem 0.85rem !important;
            font-size: 0.8rem !important;
            white-space: nowrap !important;
        }
        .brw-index-table-wrap { overflow: hidden !important; width: 100% !important; } .brw-index-table tbody { overflow: hidden !important; box-sizing: border-box !important; } .brw-index-table tbody tr { box-sizing: border-box !important; max-width: 100% !important; }
        .brw-index-table,
        .brw-index-table tbody {
            display: block !important;
            width: 100% !important;
            min-width: 0 !important;
        }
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
        .brw-index-table thead { display: none !important; }
        .brw-index-table tbody {
            display: flex !important;
            flex-direction: column !important;
            gap: 0.85rem !important;
            padding: 0.85rem !important;
        }
        .brw-index-table tbody tr {
            display: flex !important;
            flex-direction: column !important;
            gap: 0.5rem !important;
            background: var(--card-bg, #ffffff) !important;
            border: 1px solid var(--border-color, #e2e8f0) !important;
            border-radius: 13px !important;
            padding: 0.95rem !important;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.05) !important;
        }
        body.dark-mode .brw-index-table tbody tr {
            background: #1e293b !important;
            border-color: #334155 !important;
        }
        .brw-index-table tbody td {
            display: flex !important;
            align-items: flex-start !important;
            justify-content: space-between !important;
            gap: 0.65rem !important;
            padding: 0 !important;
            border: none !important;
            width: 100% !important;
            font-size: 0.84rem !important;
            text-align: right !important;
        }
        .brw-index-table tbody td::before {
            content: attr(data-label);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: var(--text-secondary, #64748b);
            text-align: left;
            flex-shrink: 0;
            min-width: 84px;
            padding-top: 2px;
        }
        .brw-td-val {
            text-align: right;
            word-break: break-word;
            color: var(--text-primary);
        }
        .brw-index-table tbody td:first-child {
            padding-bottom: 0.55rem !important;
            border-bottom: 1px dashed var(--border-color, #e2e8f0) !important;
            align-items: center !important;
        }
        .brw-index-table tbody td:first-child::before { display: none !important; }
        .brw-mobile-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.5rem;
            width: 100%;
        }
        .brw-mobile-card-top .brw-code {
            font-size: 1rem;
            font-weight: 800;
            color: var(--primary-color, #2563eb);
            white-space: nowrap;
        }
        .brw-mobile-card-top .status-badge { display: inline-flex !important;
            white-space: normal !important;
            text-align: right !important;
            line-height: 1.25 !important;
            max-width: 66% !important;
            font-size: 0.7rem !important;
        }
        .brw-index-table tbody td.brw-td-status-desktop { display: none !important; }
        .brw-index-table tbody td.brw-td-actions {
            margin-top: 0.35rem !important;
            padding-top: 0.7rem !important;
            border-top: 1px solid var(--border-color, #e2e8f0) !important;
            display: block !important;
        }
        .brw-index-table tbody td.brw-td-actions::before { display: none !important; }
        .brw-actions-cell {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 0.5rem !important;
            width: 100% !important;
        }
        .brw-actions-cell > *:last-child:nth-child(odd) { grid-column: 1 / -1 !important; }
        .brw-actions-cell .btn-ux,
        .brw-actions-cell form { width: 100% !important; }
    }
        .brw-index-table tbody td:nth-child(2),
        .brw-index-table tbody td:nth-child(3) {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 0.2rem !important;
            text-align: left !important;
        }
        .brw-index-table tbody td:nth-child(2) .brw-td-val,
        .brw-index-table tbody td:nth-child(3) .brw-td-val {
            text-align: left !important;
            width: 100% !important;
            overflow-wrap: break-word !important;
        }
    }
    @media (min-width: 769px) {
        .brw-mobile-status-inline { display: none !important; }
    }
</style>

<div class="data-table-container">
    <div class="table-header brw-index-header">
        <h3 class="table-title" style="margin: 0;">Manajemen Peminjaman</h3>
        <a href="{{ route('borrowings.create') }}" class="btn btn-primary">+ Pengajuan Baru</a>
    </div>

    <form method="GET" class="form-row" style="padding: 16px;">
        <input class="form-control" name="q" placeholder="Cari nomor / peminjam" value="{{ request('q') }}">
        <select name="status" class="form-control">
            <option value="">Semua status</option>
            @foreach(['Menunggu Pemeriksaan Sarpras','Perlu Perbaikan','Diajukan Kembali','Menunggu Persetujuan Kalab/Aslab','Menunggu Persetujuan Rektor','Disetujui','Dipinjam','Proses Pengembalian','Perlu Tindak Lanjut','Aktif','Terlambat','Selesai','Ditolak','Dibatalkan'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-secondary">Filter</button>
    </form>

    <div class="table-wrapper brw-index-table-wrap">
        <table class="data-table brw-index-table">
            <thead>
                <tr>
                    <th>No. Peminjaman</th>
                    <th>Peminjam / Unit</th>
                    <th>Daftar Aset</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($borrowings as $borrowing)
                    @php
                        $orgName = $borrowing->organization_name ?? $borrowing->requesterUnit?->name;
                        $borItems = $borrowing->items->pluck('asset_name_snapshot')->filter()->join(', ');
                        $badgeClass = $borrowing->isOverdue() ? 'maintenance' : ($borrowing->isDueSoon() ? 'pending' : 'available');
                        $badgeLabel = $borrowing->isOverdue() ? 'Terlambat' : ($borrowing->isDueSoon() ? 'Mendekati jatuh tempo' : $borrowing->status);
                    @endphp
                    <tr>
                        <td data-label="No. Peminjaman">
                            <div class="brw-mobile-card-top">
                                <strong class="brw-code">{{ $borrowing->borrowing_id }}</strong>
                                <span class="status-badge {{ $badgeClass }} brw-mobile-status-inline" style="display: none;">{{ $badgeLabel }}</span>
                            </div>
                        </td>
                        <td data-label="Peminjam / Unit">
                            <div class="brw-td-val">
                                <div>{{ $borrowing->borrower_name }}</div>
                                <small>{{ \Illuminate\Support\Str::limit($orgName, 36, '...') }}</small>
                            </div>
                        </td>
                        <td data-label="Daftar Aset">
                            <div class="brw-td-val">
                                <div>{{ $borrowing->items->count() }} item</div>
                                <small>{{ \Illuminate\Support\Str::limit($borItems ?: '-', 48, '...') }}</small>
                            </div>
                        </td>
                        <td data-label="Tanggal">
                            <div class="brw-td-val">
                                {{ optional($borrowing->borrow_date)->format('d/m/Y') }} - {{ optional($borrowing->return_date)->format('d/m/Y') }}
                            </div>
                        </td>
                        <td data-label="Status" class="brw-td-status-desktop">
                            <span class="status-badge {{ $badgeClass }}">{{ $badgeLabel }}</span>
                        </td>
                        <td data-label="Aksi" class="brw-td-actions">
                            <div class="brw-actions-cell">
                                <a href="{{ route('borrowings.show', $borrowing) }}" class="btn-ux btn-ux-secondary">Detail</a>

                                @can('approveCrossUnit', $borrowing)
                                    <form method="POST" action="{{ route('borrowings.approve-cross-unit', $borrowing) }}">
                                        @csrf
                                        <button type="submit" class="btn-ux btn-ux-primary">Setujui</button>
                                    </form>
                                    <form method="POST" action="{{ route('borrowings.reject-cross-unit', $borrowing) }}" onsubmit="return confirmReject(this);">
                                        @csrf
                                        <input type="hidden" name="kalab_rejection_notes" value="Ditolak Kalab/Aslab">
                                        <button type="submit" class="btn-ux btn-ux-danger">Tolak</button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 24px;">Belum ada pengajuan peminjaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="padding: 12px 16px;">
        {{ $borrowings->links() }}
    </div>
</div>

<script>
function confirmReject(form) {
    const reason = window.prompt('Masukkan alasan penolakan (wajib):');
    if (reason === null) return false;
    const trimmed = reason.trim();
    if (!trimmed) {
        window.alert('Alasan penolakan harus diisi.');
        return false;
    }
    const input = form.querySelector('input[name="kalab_rejection_notes"]');
    if (input) input.value = trimmed;
    return true;
}
</script>
@endsection
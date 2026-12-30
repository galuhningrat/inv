@extends('layouts.app')

@section('title', 'Pengajuan')
@section('page-title', 'Pengajuan')

@section('content')
<div class="data-table-container req-index-container">
    <div class="table-header req-index-header">
        <div>
            <h3 class="table-title" style="margin: 0;">Riwayat Pengajuan</h3>
            <p style="margin: 0.2rem 0 0; font-size: 0.8rem; color: var(--text-secondary);">
                Pantau status usulan pengadaan aset dan jasa dari seluruh unit
            </p>
        </div>
        @can('create', App\Models\AssetRequest::class)
        <button type="button" class="btn btn-primary req-add-btn" onclick="openNewRequestModal()">
            + Tambah Pengajuan
        </button>
        @endcan
    </div>
    {{-- ==================== BILAH PELACAKAN & FILTER TRACEABILITY ==================== --}}
    <form method="GET" action="{{ route('requests.index') }}" class="req-trace-bar" data-no-mobile-drawer="1">
        <div class="req-trace-search-wrap">
            <svg class="req-trace-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            <input type="text" name="q" class="form-control req-trace-input" placeholder="Lacak ID (REQ-010), nama barang/jasa, atau pengaju..." value="{{ request('q') }}">
        </div>
        <select name="type" class="form-control req-trace-select" aria-label="Filter Tipe Pengajuan">
            <option value="">Semua Tipe</option>
            <option value="aset" @selected(request('type') === 'aset')>Pengajuan Aset</option>
            <option value="jasa" @selected(request('type') === 'jasa')>Pengajuan Jasa</option>
        </select>
        <select name="status" class="form-control req-trace-select" aria-label="Filter Status Pengajuan">
            <option value="">Semua Status</option>
            @foreach (['Pending', 'Diverifikasi', 'Disetujui', 'Dana Cair', 'Dikonfirmasi', 'Diterima', 'Selesai', 'Ditangguhkan', 'Ditolak'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
            @endforeach
        </select>
        <div class="req-trace-btns">
            <button type="submit" class="btn btn-primary">Lacak</button>
            @if (request()->filled('q') || request()->filled('type') || request()->filled('status'))
                <a href="{{ route('requests.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </div>
    </form>

    {{-- ==================== TAMPILAN DESKTOP: TABEL TERSTRUKTUR ==================== --}}
    <div class="table-wrapper req-desktop-table">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 108px;">ID Pengajuan</th>
                    <th style="width: 125px;">Pengaju</th>
                    <th style="width: 95px;">Tipe</th>
                    <th>Rincian Item</th>
                    <th style="width: 85px; text-align: center;">Total Unit</th>
                    <th style="width: 210px;">Status</th>
                    <th style="width: 165px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $request)
                @php
                    $isService = ($request->request_type ?? 'aset') === 'jasa';
                    $fullItemsSummary = $isService
                        ? $request->serviceItems->map(fn ($i) => "{$i->item_name} ({$i->quantity} {$i->unit})")->join(', ')
                        : $request->items->map(fn ($i) => "{$i->item_name} ({$i->quantity} {$i->unit})")->join(', ');
                    $totalQty = $isService ? $request->serviceItems->sum('quantity') : $request->total_quantity;
                    $statusClass = match ($request->status) {
                        'Disetujui', 'Dana Cair', 'Dikonfirmasi', 'Diterima', 'Selesai' => 'available',
                        'Diverifikasi', 'Ditangguhkan' => 'borrowed',
                        'Ditolak' => 'maintenance',
                        default => 'pending',
                    };
                @endphp
                <tr>
                    <td><strong style="font-variant-numeric: tabular-nums;">{{ $request->request_id }}</strong></td>
                    <td>{{ $request->requester->name }}</td>
                    <td>
                        @if ($isService)
                            <span class="status-badge borrowed" style="font-size: 0.72rem;">Jasa</span>
                            @if ($request->service_category)
                                <div style="font-size: 0.72rem; color: var(--text-secondary); margin-top: 0.2rem;">
                                    {{ \App\Models\ServiceRequestItem::CATEGORIES[$request->service_category] ?? $request->service_category }}
                                </div>
                            @endif
                        @else
                            <span class="status-badge available" style="font-size: 0.72rem;">Aset</span>
                        @endif
                    </td>
                    <td title="{{ $fullItemsSummary }}" style="line-height: 1.4;">
                        {{ \Illuminate\Support\Str::limit($fullItemsSummary, 65, '...') }}
                    </td>
                    <td style="text-align: center; font-weight: 700; font-variant-numeric: tabular-nums;">
                        {{ $totalQty }}
                    </td>
                    <td>
                        <span class="status-badge {{ $statusClass }} req-status-pill">{{ $request->status_label }}</span>
                    </td>
                    <td>
                        <div class="action-buttons req-desktop-actions">
                            @can('verify', $request)
                            <form action="{{ route('requests.verify', $request) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success" onclick="return confirm('Verifikasi pengajuan ini?')">Verifikasi</button>
                            </form>
                            @endcan

                            @can('approve', $request)
                            <a href="{{ route('requests.approval', $request) }}" class="btn btn-primary">Tinjau Item</a>
                            <form action="{{ route('requests.approve', $request) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success" onclick="return confirm('Setujui semua item pending pada pengajuan ini?')">Setujui Semua</button>
                            </form>
                            @endcan

                            @can('reject', $request)
                            <button type="button" class="btn btn-danger" onclick="showRejectModal({{ $request->id }})">Tolak</button>
                            @endcan

                            @can('disburse', $request)
                            <form action="{{ route('requests.disburse', $request) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success" onclick="return confirm('Konfirmasi dana sudah dicairkan?')">Konfirmasi Dana Cair</button>
                            </form>
                            @endcan

                            @can('confirmPhysical', $request)
                            <form action="{{ route('requests.confirm', $request) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success" onclick="return confirm('Konfirmasi barang sudah diterima secara fisik?')">Konfirmasi Fisik</button>
                            </form>
                            @endcan

                            @can('receive', $request)
                            <a href="{{ route('requests.receive.form', $request) }}" class="btn btn-success">Registrasi Aset</a>
                            @endcan

                            @can('completeService', $request)
                            <a href="{{ route('requests.complete-service.form', $request) }}" class="btn btn-success">Selesaikan Jasa</a>
                            @endcan

                            @if (in_array($request->status, ['Disetujui', 'Dana Cair']))
                            @can('viewAny', [App\Models\ProcurementOffer::class, $request])
                            <a href="{{ route('procurement.index', $request) }}" class="btn btn-primary" style="background: #7c3aed; color: #fff;">Penawaran</a>
                            @endcan
                            @endif

                            @can('view', $request)
                            <a href="{{ route('requests.show', $request) }}" class="btn btn-secondary">Detail</a>
                            @endcan
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 2rem; color: var(--text-secondary);">Belum ada data pengajuan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- ==================== TAMPILAN MOBILE: KARTU ADAPTIF SENTUH ==================== --}}
    <div class="req-mobile-cards">
        @forelse($requests as $request)
        @php
            $isService = ($request->request_type ?? 'aset') === 'jasa';
            $fullItemsSummary = $isService
                ? $request->serviceItems->map(fn ($i) => "{$i->item_name} ({$i->quantity} {$i->unit})")->join(', ')
                : $request->items->map(fn ($i) => "{$i->item_name} ({$i->quantity} {$i->unit})")->join(', ');
            $totalQty = $isService ? $request->serviceItems->sum('quantity') : $request->total_quantity;
            $statusClass = match ($request->status) {
                'Disetujui', 'Dana Cair', 'Dikonfirmasi', 'Diterima', 'Selesai' => 'available',
                'Diverifikasi', 'Ditangguhkan' => 'borrowed',
                'Ditolak' => 'maintenance',
                default => 'pending',
            };
        @endphp
        <div class="req-m-card">
            <div class="req-m-top">
                <div class="req-m-id-group">
                    <span class="req-m-id">{{ $request->request_id }}</span>
                    <span class="status-badge {{ $isService ? 'borrowed' : 'available' }}" style="font-size: 0.68rem; padding: 0.16rem 0.5rem;">
                        {{ $isService ? 'Jasa' : 'Aset' }}
                    </span>
                </div>
                <span class="req-m-qty">{{ $totalQty }} unit</span>
            </div>

            <div class="req-m-requester">
                Pengaju: <strong>{{ $request->requester->name }}</strong>
            </div>

            <div class="req-m-summary">
                {{ \Illuminate\Support\Str::limit($fullItemsSummary, 110, '...') }}
            </div>

            <div class="req-m-status-row">
                <span class="status-badge {{ $statusClass }} req-m-status-badge">{{ $request->status_label }}</span>
            </div>

            <div class="req-m-actions">
                @can('verify', $request)
                <form action="{{ route('requests.verify', $request) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success" onclick="return confirm('Verifikasi pengajuan ini?')">Verifikasi</button>
                </form>
                @endcan

                @can('approve', $request)
                <a href="{{ route('requests.approval', $request) }}" class="btn btn-primary">Tinjau Item</a>
                <form action="{{ route('requests.approve', $request) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success" onclick="return confirm('Setujui semua item pending pada pengajuan ini?')">Setujui Semua</button>
                </form>
                @endcan

                @can('reject', $request)
                <button type="button" class="btn btn-danger" onclick="showRejectModal({{ $request->id }})">Tolak</button>
                @endcan

                @can('disburse', $request)
                <form action="{{ route('requests.disburse', $request) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success" onclick="return confirm('Konfirmasi dana sudah dicairkan?')">Konfirmasi Dana Cair</button>
                </form>
                @endcan

                @can('confirmPhysical', $request)
                <form action="{{ route('requests.confirm', $request) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success" onclick="return confirm('Konfirmasi barang sudah diterima secara fisik?')">Konfirmasi Fisik</button>
                </form>
                @endcan

                @can('receive', $request)
                <a href="{{ route('requests.receive.form', $request) }}" class="btn btn-success">Registrasi Aset</a>
                @endcan

                @can('completeService', $request)
                <a href="{{ route('requests.complete-service.form', $request) }}" class="btn btn-success">Selesaikan Jasa</a>
                @endcan

                @if (in_array($request->status, ['Disetujui', 'Dana Cair']))
                @can('viewAny', [App\Models\ProcurementOffer::class, $request])
                <a href="{{ route('procurement.index', $request) }}" class="btn btn-primary" style="background: #7c3aed; color: #fff;">Penawaran</a>
                @endcan
                @endif

                @can('view', $request)
                <a href="{{ route('requests.show', $request) }}" class="btn btn-secondary">Detail</a>
                @endcan
            </div>
        </div>
        @empty
        <div style="text-align: center; padding: 2rem; color: var(--text-secondary);">Belum ada data pengajuan.</div>
        @endforelse
    </div>

    <div class="req-pagination-wrap">
        {{ $requests->links() }}
    </div>
</div>

{{-- ===================== MODAL REJECT ===================== --}}
<div id="rejectModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3 style="margin: 0; font-size: 1rem;">Tolak Pengajuan</h3>
            <button type="button" class="btn-close" onclick="closeRejectModal()">&times;</button>
        </div>
        <form id="rejectForm" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group" style="margin: 0;">
                    <label class="form-label">Alasan penolakan seluruh item pending *</label>
                    <textarea name="notes" class="form-control" rows="3" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeRejectModal()">Batal</button>
                <button type="submit" class="btn btn-danger">Tolak Semua Item</button>
            </div>
        </form>
    </div>
</div>

{{-- ===================== MODAL KATALOG LAYANAN ===================== --}}
<div id="catalogModal" class="catalog-modal" style="display: none;">
    <div class="catalog-modal-content">
        <div class="catalog-modal-header">
            <div>
                <h3 id="catalogTitle" style="margin: 0;">Pilih Kategori Pengajuan</h3>
                <p id="catalogSubtitle" style="margin: 0.2rem 0 0; font-size: 0.8rem; color: var(--text-secondary);">
                    Tentukan jenis kebutuhan yang ingin Anda ajukan
                </p>
            </div>
            <button type="button" class="btn-close" onclick="closeCatalogModal()">&times;</button>
        </div>

        <div id="catalogStage1" class="catalog-stage">
            <div class="catalog-grid">
                <a href="{{ route('requests.create', ['type' => 'aset']) }}" class="catalog-card">
                    <div class="catalog-icon">Aset</div>
                    <div class="catalog-card-text">
                        <strong>Pengajuan Aset</strong>
                        <small>Barang fisik atau perangkat lunak baru, penggantian, maupun pengisian kembali</small>
                    </div>
                </a>
                <button type="button" class="catalog-card" onclick="showServiceStage()">
                    <div class="catalog-icon">Jasa</div>
                    <div class="catalog-card-text">
                        <strong>Pengajuan Jasa</strong>
                        <small>Perbaikan, pemasangan, pelatihan, sewa, atau jasa konsultasi</small>
                    </div>
                </button>
            </div>
        </div>

                <div id="catalogStage2" class="catalog-stage" style="display: none;">
            <button type="button" class="sinadas-circle-back" onclick="showTypeStage()" title="Kembali ke pilihan kategori" aria-label="Kembali ke pilihan kategori"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg></button>
            <div class="catalog-grid catalog-grid-sm">
                <a href="{{ route('requests.create-service', ['category' => 'pemeliharaan']) }}" class="catalog-card catalog-card-sm">
                    <div class="catalog-card-text">
                        <strong>Jasa Pemeliharaan &amp; Perbaikan</strong>
                        <small>Servis dan perbaikan aset yang mengalami kendala</small>
                    </div>
                </a>
                <a href="{{ route('requests.create-service', ['category' => 'instalasi']) }}" class="catalog-card catalog-card-sm">
                    <div class="catalog-card-text">
                        <strong>Jasa Instalasi &amp; Pemasangan</strong>
                        <small>Pemasangan perangkat keras atau jaringan baru</small>
                    </div>
                </a>
                <a href="{{ route('requests.create-service', ['category' => 'pelatihan']) }}" class="catalog-card catalog-card-sm">
                    <div class="catalog-card-text">
                        <strong>Jasa Pelatihan &amp; Sertifikasi</strong>
                        <small>Pelatihan teknis, lokakarya, atau uji kompetensi</small>
                    </div>
                </a>
                <a href="{{ route('requests.create-service', ['category' => 'sewa']) }}" class="catalog-card catalog-card-sm">
                    <div class="catalog-card-text">
                        <strong>Jasa Sewa</strong>
                        <small>Penyewaan peralatan, ruangan, atau kendaraan operasional</small>
                    </div>
                </a>
                <a href="{{ route('requests.create-service', ['category' => 'konsultasi']) }}" class="catalog-card catalog-card-sm">
                    <div class="catalog-card-text">
                        <strong>Jasa Konsultasi</strong>
                        <small>Pendampingan teknis dan studi kelayakan</small>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
</div>
@endsection

@push('scripts')
<script>
function showRejectModal(requestId) {
    document.getElementById('rejectForm').action = `/requests/${requestId}/reject`;
    document.getElementById('rejectModal').style.display = 'flex';
}
function closeRejectModal() {
    document.getElementById('rejectModal').style.display = 'none';
}
function openNewRequestModal() {
    showTypeStage();
    document.getElementById('catalogModal').style.display = 'flex';
}
function closeCatalogModal() {
    document.getElementById('catalogModal').style.display = 'none';
}
function showServiceStage() {
    document.getElementById('catalogStage1').style.display = 'none';
    document.getElementById('catalogStage2').style.display = 'block';
    document.getElementById('catalogTitle').textContent = 'Pilih Jenis Layanan Jasa';
    document.getElementById('catalogSubtitle').textContent = 'Pilih kategori jasa sesuai kebutuhan pengajuan';
}
function showTypeStage() {
    document.getElementById('catalogStage1').style.display = 'block';
    document.getElementById('catalogStage2').style.display = 'none';
    document.getElementById('catalogTitle').textContent = 'Pilih Kategori Pengajuan';
    document.getElementById('catalogSubtitle').textContent = 'Tentukan jenis kebutuhan yang ingin Anda ajukan';
}
document.getElementById('catalogModal').addEventListener('click', function(e) {
    if (e.target === this) closeCatalogModal();
});
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && document.getElementById('catalogModal').style.display === 'flex') {
        closeCatalogModal();
    }
});
</script>
@endpush

@push('styles')
<style>
        /* ==================== TRACEABILITY SEARCH & FILTER BAR ==================== */
    html body .data-table-container form.req-trace-bar {
        position: static !important;
        top: auto !important;
        z-index: auto !important;
        display: grid;
        grid-template-columns: minmax(220px, 1.8fr) minmax(135px, 0.8fr) minmax(150px, 0.9fr) auto;
        gap: 0.6rem;
        padding: 0.85rem 1.25rem;
        background: var(--light-bg, #f8fafc);
        border-bottom: 1px solid var(--border-color, #e2e8f0);
        align-items: center;
    }
    body.dark-mode .req-trace-bar {
        background: #0f172a;
        border-bottom-color: #334155;
    }
    .req-trace-search-wrap {
        position: relative;
        width: 100%;
    }
    .req-trace-icon {
        position: absolute;
        left: 0.8rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-secondary, #64748b);
        pointer-events: none;
    }
    .req-trace-input {
        padding-left: 2.3rem !important;
        min-height: 42px;
    }
    .req-trace-btns {
        display: flex;
        gap: 0.45rem;
    }
    .req-trace-btns .btn {
        min-height: 42px;
        padding: 0.45rem 0.95rem;
        white-space: nowrap;
    }
    @media (max-width: 768px) {
        .req-trace-bar {
            grid-template-columns: 1fr;
            padding: 0.85rem 1rem;
            gap: 0.55rem;
        }
        .req-trace-btns {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .req-trace-btns > *:last-child:nth-child(odd) {
            grid-column: 1 / -1;
        }
    }

    /* ==================== DESKTOP COMPACT ERGONOMICS ==================== */
    .req-mobile-cards {
        display: none;
    }
    .req-desktop-table .data-table th,
    .req-desktop-table .data-table td {
        padding: 0.72rem 0.85rem;
        font-size: 0.84rem;
        vertical-align: middle;
    }
    .req-status-pill {
        display: inline-block;
        white-space: normal !important;
        line-height: 1.35 !important;
        padding: 0.28rem 0.65rem !important;
        border-radius: 7px !important;
        font-size: 0.72rem !important;
        text-align: left !important;
    }
    .req-desktop-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.35rem;
    }
    .req-desktop-actions form {
        display: inline-flex;
        margin: 0;
    }
    .req-desktop-actions .btn {
        padding: 0.34rem 0.68rem;
        font-size: 0.76rem;
        min-height: 30px;
        border-radius: 7px;
        white-space: nowrap;
    }
    .req-pagination-wrap {
        padding: 1rem 1.5rem;
    }

    /* ==================== MOBILE ADAPTIVE CARDS (<= 768px) ==================== */
    @media (max-width: 768px) {
        .req-index-header {
            flex-direction: column;
            align-items: stretch !important;
            gap: 0.75rem;
            padding: 1rem !important;
        }
        .req-add-btn {
            width: 100%;
            justify-content: center;
            min-height: 40px;
            font-size: 0.84rem;
        }
        .req-desktop-table {
            display: none !important;
        }
        .req-mobile-cards {
            display: flex !important;
            flex-direction: column;
            gap: 0.75rem;
            padding: 0.9rem;
        }
        .req-m-card {
            background: var(--card-bg, #ffffff);
            border: 1px solid var(--border-color, #e2e8f0);
            border-radius: 12px;
            padding: 0.9rem 1rem;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
            display: flex;
            flex-direction: column;
            gap: 0.45rem;
        }
        .req-m-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
        }
        .req-m-id-group {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
        }
        .req-m-id {
            font-size: 0.95rem;
            font-weight: 800;
            color: var(--text-primary);
            font-variant-numeric: tabular-nums;
        }
        .req-m-qty {
            font-size: 0.76rem;
            font-weight: 700;
            color: var(--text-secondary);
            background: var(--light-bg, #f1f5f9);
            padding: 0.18rem 0.55rem;
            border-radius: 6px;
        }
        .req-m-requester {
            font-size: 0.8rem;
            color: var(--text-secondary);
        }
        .req-m-requester strong {
            color: var(--text-primary);
        }
        .req-m-summary {
            font-size: 0.83rem;
            color: var(--text-primary);
            line-height: 1.42;
            background: var(--light-bg, #f8fafc);
            padding: 0.55rem 0.7rem;
            border-radius: 8px;
            border: 1px solid var(--border-color, #e2e8f0);
        }
        .req-m-status-row {
            margin-top: 0.1rem;
        }
        .req-m-status-badge {
            display: block !important;
            width: 100% !important;
            white-space: normal !important;
            line-height: 1.38 !important;
            padding: 0.38rem 0.65rem !important;
            border-radius: 8px !important;
            font-size: 0.72rem !important;
            text-align: left !important;
        }
        .req-m-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
            margin-top: 0.3rem;
            padding-top: 0.65rem;
            border-top: 1px dashed var(--border-color, #cbd5e1);
        }
        .req-m-actions form {
            flex: 1 1 auto;
            margin: 0;
        }
        .req-m-actions .btn {
            width: 100%;
            flex: 1 1 auto;
            justify-content: center;
            min-height: 36px;
            padding: 0.4rem 0.75rem;
            font-size: 0.78rem;
            border-radius: 8px;
        }
        .req-pagination-wrap {
            padding: 0.75rem 1rem 1.25rem;
        }
        body.dark-mode .req-m-card {
            background: #1e293b;
            border-color: #334155;
        }
        body.dark-mode .req-m-summary,
        body.dark-mode .req-m-qty {
            background: #0f172a;
            border-color: #334155;
        }
    }

    /* ==================== MODAL STYLES ==================== */
    .modal {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(2px);
        justify-content: center;
        align-items: center;
        z-index: 10005;
        padding: 1rem;
    }
    .modal-content {
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        width: 100%;
        max-width: 460px;
        box-shadow: var(--shadow);
        overflow: hidden;
    }
    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid var(--border-color);
    }
    .modal-body { padding: 1.25rem; }
    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 0.5rem;
        padding: 0.9rem 1.25rem;
        border-top: 1px solid var(--border-color);
    }
    .btn-close {
        background: none;
        border: none;
        font-size: 1.45rem;
        cursor: pointer;
        color: var(--text-secondary);
        line-height: 1;
    }
    .catalog-modal {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        justify-content: center;
        align-items: center;
        z-index: 10010;
        padding: 1rem;
        backdrop-filter: blur(2px);
    }
    .catalog-modal-content {
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        width: 100%;
        max-width: 680px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
    }
    .catalog-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 1.25rem 1.5rem 1rem;
        border-bottom: 1px solid var(--border-color);
    }
    .catalog-modal-header h3 { font-size: 1.1rem; font-weight: 700; }
    .catalog-stage { padding: 1.25rem 1.5rem 1.5rem; }
    .catalog-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.9rem; }
    .catalog-grid-sm { grid-template-columns: 1fr 1fr; }
    .catalog-card {
        display: flex;
        align-items: flex-start;
        gap: 0.85rem;
        padding: 1.1rem;
        background: var(--card-bg, #ffffff);
        border: 1.5px solid var(--border-color, #e5e7eb);
        border-radius: 12px;
        text-decoration: none;
        color: inherit;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: left;
        font-family: inherit;
    }
    .catalog-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        border-color: var(--primary-color, #2563eb);
    }
    .catalog-icon {
        flex-shrink: 0;
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--light-bg, #f3f4f6);
        border-radius: 10px;
        font-size: 0.78rem;
        font-weight: 700;
    }
    .catalog-card-text { flex: 1; min-width: 0; }
    .catalog-card-text strong { display: block; font-size: 0.94rem; font-weight: 700; margin-bottom: 0.2rem; }
    .catalog-card-text small { display: block; font-size: 0.78rem; color: var(--text-secondary); line-height: 1.4; }
    .catalog-card-sm { padding: 0.85rem 1rem; }
    .catalog-card-sm .catalog-card-text strong { font-size: 0.86rem; }
    .catalog-back {
        background: none;
        border: none;
        color: var(--primary-color, #2563eb);
        cursor: pointer;
        font-size: 0.84rem;
        font-weight: 600;
        padding: 0;
        margin-bottom: 0.9rem;
    }
    @media (max-width: 640px) {
        .catalog-grid, .catalog-grid-sm { grid-template-columns: 1fr; }
    }
</style>
@endpush
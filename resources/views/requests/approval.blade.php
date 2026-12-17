@extends('layouts.app')

@section('title', 'Approval Pengajuan')
@section('page-title', 'Approval Pengajuan')

@push('styles')
<style>
    .appr-body {
        padding: 1.5rem 2rem;
    }
    .appr-meta-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
        margin-bottom: 1.25rem;
    }
    .appr-meta-card {
        background: var(--light-bg);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        padding: 0.9rem 1.15rem;
        display: grid;
        gap: 0.35rem;
        font-size: 0.9rem;
    }
    .appr-summary-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem;
        margin-bottom: 1.5rem;
    }
    .appr-unit-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
        background: var(--light-bg);
        padding: 0.75rem 1.1rem;
        border-radius: 10px 10px 0 0;
        border: 1px solid var(--border-color);
        border-bottom: none;
    }
    .appr-unit-header.is-service {
        background: rgba(124, 58, 237, 0.08);
        border-color: rgba(124, 58, 237, 0.25);
    }
    .appr-table th,
    .appr-table td {
        padding: 0.65rem 0.65rem !important;
        font-size: 0.84rem !important;
        vertical-align: top !important;
    }
    .appr-action-group {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
        min-width: 108px;
    }
    .appr-action-group .btn {
        width: 100%;
        justify-content: center;
        padding: 0.35rem 0.6rem;
        font-size: 0.78rem;
        font-weight: 600;
        border-radius: 6px;
        white-space: nowrap;
    }
    .appr-total-footer {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 2rem;
        margin-top: 1rem;
        padding: 1rem 1.25rem;
        background: var(--light-bg);
        border: 1px solid var(--border-color);
        border-radius: 10px;
    }
    .btn-warning {
        background: #f59e0b;
        color: #fff;
    }
    .btn-warning:hover {
        background: #d97706;
    }
    .modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        justify-content: center;
        align-items: center;
        z-index: 100005;
        padding: 1rem;
    }
    .modal-content {
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        width: 100%;
        max-width: 480px;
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
    .modal-body {
        padding: 1.25rem;
    }
    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 0.5rem;
        padding: 0.9rem 1.25rem;
        border-top: 1px solid var(--border-color);
    }
    .close-modal {
        background: none;
        border: none;
        font-size: 1.4rem;
        cursor: pointer;
        color: var(--text-secondary);
        line-height: 1;
    }

    @media (max-width: 768px) {
        .appr-body {
            padding: 1rem;
        }
        .appr-meta-grid {
            grid-template-columns: 1fr;
            gap: 0.65rem;
        }
        .appr-summary-bar {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.5rem;
        }
        .appr-summary-bar .status-badge {
            justify-content: center;
            width: 100%;
        }
        .appr-table-wrap {
            border: none !important;
            background: transparent !important;
            overflow: visible !important;
        }
        .appr-table,
        .appr-table tbody,
        .appr-table tr,
        .appr-table td {
            display: block !important;
            width: 100% !important;
        }
        .appr-table thead {
            display: none !important;
        }
        .appr-table tbody tr {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 0 0 10px 10px;
            padding: 0.85rem 1rem;
            margin-bottom: 0.75rem;
        }
        .appr-table tbody tr:not(:first-child) {
            border-radius: 10px;
        }
        .appr-table td {
            padding: 0.3rem 0 !important;
            border: none !important;
            display: flex !important;
            justify-content: space-between;
            align-items: flex-start;
            gap: 0.75rem;
        }
        .appr-table td::before {
            content: attr(data-label);
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--text-secondary);
            flex-shrink: 0;
        }
        .appr-table td.col-no {
            display: none !important;
        }
        .appr-table td.col-name {
            display: block !important;
            padding-bottom: 0.55rem !important;
            margin-bottom: 0.45rem;
            border-bottom: 1px dashed var(--border-color) !important;
        }
        .appr-table td.col-name::before {
            display: none;
        }
        .appr-table td.col-actions {
            display: block !important;
            padding-top: 0.65rem !important;
            margin-top: 0.45rem;
            border-top: 1px dashed var(--border-color) !important;
        }
        .appr-table td.col-actions::before {
            display: none;
        }
        .appr-action-group {
            display: grid !important;
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            gap: 0.45rem !important;
            width: 100%;
        }
        .appr-action-group .btn {
            min-height: 40px !important;
            font-size: 0.78rem !important;
            padding: 0.4rem 0.35rem !important;
        }
        .appr-total-footer {
            justify-content: space-between;
            gap: 1rem;
        }
        .appr-total-footer > div {
            text-align: left !important;
        }
    }
</style>
@endpush

@section('content')
    <div class="data-table-container">
        <div class="table-header">
            <h3 class="table-title">Approval Pengajuan: {{ $assetRequest->request_id }}</h3>
            <div style="display: flex; align-items: center; gap: 0.65rem; flex-wrap: wrap;">
                <span class="status-badge borrowed">Persetujuan per item &middot; {{ $assetRequest->approval_summary['pending'] }} item menunggu</span>
                <a href="{{ route('requests.show', $assetRequest) }}" class="btn btn-secondary">&larr; Kembali</a>
            </div>
        </div>

        <div class="appr-body">
            <div class="appr-meta-grid">
                <div class="appr-meta-card">
                    <div><strong>Pengaju:</strong> {{ $assetRequest->requester->name }}</div>
                    <div><strong>Unit:</strong> {{ $assetRequest->unit->name ?? '-' }}</div>
                    <div><strong>Periode:</strong> {{ $assetRequest->period_month ?? now()->month }}/{{ $assetRequest->period_year ?? now()->year }}</div>
                </div>
                <div class="appr-meta-card">
                    <div><strong>Total Estimasi:</strong> <span class="price-display">Rp {{ number_format($assetRequest->total_estimated_price, 0, ',', '.') }}</span></div>
                    <div><strong>Total Disetujui:</strong> <span class="price-display" style="color: var(--success-color);">Rp {{ number_format($assetRequest->approved_total, 0, ',', '.') }}</span></div>
                </div>
            </div>

            <div class="appr-summary-bar">
                @php $summary = $assetRequest->approval_summary; @endphp
                <span class="status-badge pending">&#9203; Menunggu: {{ $summary['pending'] }}</span>
                <span class="status-badge available">&check; Disetujui: {{ $summary['approved'] }}</span>
                <span class="status-badge maintenance">&times; Ditolak: {{ $summary['rejected'] }}</span>
                <span class="status-badge borrowed">&#9208; Ditangguhkan: {{ $summary['deferred'] }}</span>
            </div>

            @php
                $itemsByUnit = $assetRequest->items
                    ->groupBy(function ($item) use ($assetRequest) {
                        return $item->unit_id ?? ($assetRequest->unit_id ?? 0);
                    })
                    ->sortKeys();
            @endphp

            @forelse ($itemsByUnit as $unitId => $items)
                @php
                    $unitName = $units[$unitId] ?? ($assetRequest->unit->name ?? 'Unit Tidak Diketahui');
                    $unitTotal = $items->sum(fn($i) => $i->subtotal);
                    $unitApproved = $items->where('approval_status', 'approved')->sum(fn($i) => $i->subtotal);
                @endphp

                <div style="margin-bottom: 1.5rem;">
                    <div class="appr-unit-header">
                        <h4 style="margin: 0; font-size: 0.98rem;">
                            {{ $unitName }}
                            <span style="font-weight: normal; color: var(--text-secondary); font-size: 0.84rem;">
                                ({{ $items->count() }} item &mdash; Est. Rp {{ number_format($unitTotal, 0, ',', '.') }})
                            </span>
                        </h4>
                        @if ($unitApproved > 0)
                            <span class="status-badge available">Disetujui: Rp {{ number_format($unitApproved, 0, ',', '.') }}</span>
                        @endif
                    </div>

                    <div class="table-wrapper appr-table-wrap">
                        <table class="data-table appr-table">
                            <thead>
                                <tr>
                                    <th style="width: 42px;">No</th>
                                    <th>Nama Barang</th>
                                    <th>Tipe</th>
                                    <th>Prioritas</th>
                                    <th>Jumlah</th>
                                    <th>Est. Harga</th>
                                    <th>Subtotal</th>
                                    <th>Status</th>
                                    <th style="width: 120px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $item)
                                    @php
                                        $prioClass = match ($item->priority ?? 'Normal') {
                                            'Sangat Mendesak' => 'maintenance',
                                            'Mendesak' => 'borrowed',
                                            default => 'available',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="col-no">{{ $loop->iteration }}</td>
                                        <td class="col-name">
                                            <strong>{{ $item->item_name }}</strong>
                                            @if ($item->specification)
                                                <div style="font-size: 0.78rem; color: var(--text-secondary); margin-top: 0.2rem;">{{ $item->specification }}</div>
                                            @endif
                                            @if ($item->reason)
                                                <div style="font-size: 0.76rem; color: var(--text-secondary); margin-top: 0.15rem;">Alasan: {{ $item->reason }}</div>
                                            @endif
                                        </td>
                                        <td data-label="Tipe">{{ $item->sifat_barang ?? ($item->category ?? '-') }}</td>
                                        <td data-label="Prioritas"><span class="status-badge {{ $prioClass }}">{{ $item->priority ?? 'Normal' }}</span></td>
                                        <td data-label="Jumlah">{{ $item->quantity }} {{ $item->unit }}</td>
                                        <td data-label="Est. Harga">Rp {{ number_format($item->estimated_price_per_unit ?? 0, 0, ',', '.') }}</td>
                                        <td data-label="Subtotal"><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
                                        <td data-label="Status"><span class="status-badge {{ $item->approval_status }}">{{ $item->approval_status_label }}</span></td>
                                        <td class="col-actions">
                                            @can('approveItem', [$assetRequest, $item])
                                                <div class="appr-action-group">
                                                    @if ($item->approval_status !== 'approved')
                                                        <form method="POST" action="{{ route('requests.approve-item', [$assetRequest, $item]) }}">
                                                            @csrf
                                                            <button type="submit" class="btn btn-success">&check; Setujui</button>
                                                        </form>
                                                    @endif
                                                    @if ($item->approval_status !== 'rejected')
                                                        <button type="button" class="btn btn-danger" onclick="showActionModal({{ $item->id }}, 'rejected', 'asset')">&times; Tolak</button>
                                                    @endif
                                                    @if ($item->approval_status !== 'deferred')
                                                        <button type="button" class="btn btn-warning" onclick="showActionModal({{ $item->id }}, 'deferred', 'asset')">&#9208; Tunda</button>
                                                    @endif
                                                </div>
                                            @else
                                                <span style="color: var(--text-secondary); font-size: 0.78rem;">—</span>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @empty
                <div class="appr-meta-card" style="text-align: center; color: var(--text-secondary);">
                    Tidak ada item pada pengajuan ini.
                </div>
            @endforelse

            @if ($assetRequest->serviceItems->isNotEmpty())
                <div style="margin-top: 1.75rem;">
                    <h4 style="margin: 0 0 0.85rem; font-size: 1rem;">Item Jasa</h4>
                    @php
                        $serviceItemsByUnit = $assetRequest->serviceItems
                            ->groupBy(function ($item) use ($assetRequest) {
                                return $item->unit_id ?? ($assetRequest->unit_id ?? 0);
                            })
                            ->sortKeys();
                    @endphp
                    @foreach ($serviceItemsByUnit as $unitId => $items)
                        @php
                            $unitName = $units[$unitId] ?? ($assetRequest->unit->name ?? 'Unit Tidak Diketahui');
                            $unitTotal = $items->sum(fn($i) => $i->subtotal);
                            $unitApproved = $items->where('approval_status', 'approved')->sum(fn($i) => $i->subtotal);
                        @endphp
                        <div style="margin-bottom: 1.25rem;">
                            <div class="appr-unit-header is-service">
                                <h5 style="margin: 0; font-size: 0.94rem;">
                                    {{ $unitName }}
                                    <span style="font-weight: normal; color: var(--text-secondary); font-size: 0.82rem;">
                                        ({{ $items->count() }} item jasa &mdash; Est. Rp {{ number_format($unitTotal, 0, ',', '.') }})
                                    </span>
                                </h5>
                                @if ($unitApproved > 0)
                                    <span class="status-badge available">Disetujui: Rp {{ number_format($unitApproved, 0, ',', '.') }}</span>
                                @endif
                            </div>

                            <div class="table-wrapper appr-table-wrap">
                                <table class="data-table appr-table">
                                    <thead>
                                        <tr>
                                            <th style="width: 42px;">No</th>
                                            <th>Nama Jasa</th>
                                            <th>Kategori</th>
                                            <th>Prioritas</th>
                                            <th>Jumlah</th>
                                            <th>Subtotal</th>
                                            <th>Status</th>
                                            <th style="width: 120px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($items as $item)
                                            @php
                                                $prioClass = match ($item->priority ?? 'Normal') {
                                                    'Sangat Mendesak' => 'maintenance',
                                                    'Mendesak' => 'borrowed',
                                                    default => 'available',
                                                };
                                            @endphp
                                            <tr>
                                                <td class="col-no">{{ $loop->iteration }}</td>
                                                <td class="col-name">
                                                    <strong>{{ $item->item_name }}</strong>
                                                    @if ($item->specification)
                                                        <div style="font-size: 0.78rem; color: var(--text-secondary); margin-top: 0.2rem;">{{ $item->specification }}</div>
                                                    @endif
                                                </td>
                                                <td data-label="Kategori">{{ $item->category ?? '-' }}</td>
                                                <td data-label="Prioritas"><span class="status-badge {{ $prioClass }}">{{ $item->priority ?? 'Normal' }}</span></td>
                                                <td data-label="Jumlah">{{ $item->quantity }} {{ $item->unit }}</td>
                                                <td data-label="Subtotal"><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
                                                <td data-label="Status"><span class="status-badge {{ $item->approval_status }}">{{ $item->approval_status_label }}</span></td>
                                                <td class="col-actions">
                                                    @can('approveServiceItem', [$assetRequest, $item])
                                                        <div class="appr-action-group">
                                                            @if ($item->approval_status !== 'approved')
                                                                <form method="POST" action="{{ route('requests.approve-service-item', [$assetRequest, $item]) }}">
                                                                    @csrf
                                                                    <button type="submit" class="btn btn-success">&check; Setujui</button>
                                                                </form>
                                                            @endif
                                                            @if ($item->approval_status !== 'rejected')
                                                                <button type="button" class="btn btn-danger" onclick="showActionModal({{ $item->id }}, 'rejected', 'service')">&times; Tolak</button>
                                                            @endif
                                                            @if ($item->approval_status !== 'deferred')
                                                                <button type="button" class="btn btn-warning" onclick="showActionModal({{ $item->id }}, 'deferred', 'service')">&#9208; Tunda</button>
                                                            @endif
                                                        </div>
                                                    @else
                                                        <span style="color: var(--text-secondary); font-size: 0.78rem;">—</span>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="appr-total-footer">
                <div>
                    <div style="font-size: 0.8rem; color: var(--text-secondary);">Total Estimasi Keseluruhan</div>
                    <div class="price-display" style="font-size: 1.05rem;">Rp {{ number_format($assetRequest->total_estimated_price, 0, ',', '.') }}</div>
                </div>
                <div>
                    <div style="font-size: 0.8rem; color: var(--text-secondary);">Total Disetujui</div>
                    <div class="price-display" style="font-size: 1.05rem; color: var(--success-color);">Rp {{ number_format($assetRequest->approved_total, 0, ',', '.') }}</div>
                </div>
            </div>

            <div style="margin-top: 1.25rem;">
                <a href="{{ route('requests.show', $assetRequest) }}" class="btn btn-secondary">&larr; Kembali ke Detail Pengajuan</a>
            </div>
        </div>
    </div>

    <div id="actionModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="actionModalTitle" style="margin: 0; font-size: 1rem;">Konfirmasi Tindakan</h3>
                <button type="button" class="close-modal" onclick="closeActionModal()">&times;</button>
            </div>
            <form id="actionForm" method="POST">
                @csrf
                <input type="hidden" id="actionType" name="action" value="rejected">
                <div class="modal-body">
                    <div class="form-group" style="margin: 0;">
                        <label class="form-label">Alasan penolakan / penangguhan *</label>
                        <textarea id="approval_notes_modal" name="notes" class="form-control" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeActionModal()">Batal</button>
                    <button id="actionSubmitBtn" type="submit" class="btn btn-danger">Konfirmasi</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
let currentItemId = null;
let currentAction = null;
let currentItemType = 'asset';

function showActionModal(itemId, action, itemType = 'asset') {
    currentItemId = itemId;
    currentAction = action;
    currentItemType = itemType;

    const modal = document.getElementById('actionModal');
    const title = document.getElementById('actionModalTitle');
    const submitBtn = document.getElementById('actionSubmitBtn');
    const form = document.getElementById('actionForm');
    const actionInput = document.getElementById('actionType');

    const labels = {
        'rejected': {
            title: itemType === 'service' ? 'Tolak Item Jasa' : 'Tolak Item',
            btn: 'Tolak',
            color: 'btn-danger'
        },
        'deferred': {
            title: itemType === 'service' ? 'Tangguhkan Item Jasa' : 'Tangguhkan Item',
            btn: 'Tangguhkan',
            color: 'btn-warning'
        }
    };

    const label = labels[action] || labels['rejected'];
    title.textContent = label.title;
    submitBtn.textContent = label.btn;
    submitBtn.className = 'btn ' + label.color;
    actionInput.value = action;

    const assetRequestId = {{ $assetRequest->id }};
    if (itemType === 'service') {
        form.action = `/requests/${assetRequestId}/service-items/${itemId}/approve`;
    } else {
        form.action = `/requests/${assetRequestId}/items/${itemId}/approve`;
    }

    modal.style.display = 'flex';
    document.getElementById('approval_notes_modal').value = '';
}

function closeActionModal() {
    document.getElementById('actionModal').style.display = 'none';
}
</script>
@endpush
@extends('layouts.app')

@section('title', 'Detail Pengajuan')
@section('page-title', 'Detail Pengajuan')

@section('content')
<div class="data-table-container">
    <div class="table-header">
        <h3 class="table-title">Detail: {{ $assetRequest->request_id }}</h3>
        <a href="{{ route('requests.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>

    <div style="padding: 2rem;">
        {{-- ============ INFO PENGAJUAN + KLASIFIKASI ============ --}}
        <div class="detail-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
            <div>
                <h4 style="margin-bottom: 1rem; border-bottom: 2px solid var(--primary-color); padding-bottom: 0.5rem;">
                    Informasi Pengajuan</h4>
                <p><strong>ID:</strong> {{ $assetRequest->request_id }}</p>
                <p><strong>Pengaju:</strong> {{ optional($assetRequest->requester)->name ?? '-' }}</p>
                <p><strong>Level:</strong> {{ optional($assetRequest->requester)->level ?? '-' }}</p>
                <p><strong>Tanggal:</strong> {{ $assetRequest->created_at->format('d F Y H:i') }}</p>
                <p><strong>Status:</strong>
                    @php
                    $statusClass = match ($assetRequest->status) {
                    'Disetujui', 'Dana Cair', 'Dikonfirmasi', 'Diterima' => 'approved',
                    'Diverifikasi', 'Ditangguhkan' => 'borrowed',
                    'Ditolak' => 'rejected',
                    default => 'pending',
                    };
                    @endphp
                    <span class="status-badge {{ $statusClass }}">{{ $assetRequest->status_label }}</span>
                </p>
            </div>

            <div>
                <h4 style="margin-bottom: 1rem; border-bottom: 2px solid var(--primary-color); padding-bottom: 0.5rem;">
                    Klasifikasi</h4>
                @if ($assetRequest->jenis_barang)
                <p><strong>Jenis Barang:</strong> {{ $assetRequest->jenis_barang }}</p>
                @endif
                @if ($assetRequest->kategori_barang)
                <p><strong>Kategori Barang:</strong> {{ $assetRequest->kategori_barang }}</p>
                @endif
                <p><strong>Alasan Pengajuan:</strong> {{ $assetRequest->alasan_pengajuan }}</p>
                @if ($assetRequest->relatedAsset)
                <p><strong>Aset Terkait:</strong> {{ $assetRequest->relatedAsset->asset_id }} —
                    {{ $assetRequest->relatedAsset->name }}
                </p>
                @endif
                <p><strong>Prioritas:</strong>
                    <span
                        class="status-badge {{ $assetRequest->priority === 'Sangat Mendesak' ? 'maintenance' : ($assetRequest->priority === 'Mendesak' ? 'borrowed' : 'available') }}">
                        {{ $assetRequest->priority }}
                    </span>
                </p>
            </div>
        </div>

        {{-- ============ BANNER ROLLOVER (jika ada) ============ --}}
        @php
        $rolledOverItems = $assetRequest->items->whereNotNull('rolled_from_item_id');
        @endphp
        @if ($rolledOverItems->isNotEmpty())
        <div
            style="margin-bottom: 2rem; background: #fef3c7; border: 1px solid #f59e0b; border-radius: 8px; padding: 1.5rem;">
            <h4 style="margin: 0 0 1rem; color: #92400e;">📋 Riwayat Penangguhan oleh Ketua</h4>
            @foreach ($rolledOverItems as $item)
            @php $original = $item->rolledFrom; @endphp
            @if ($original)
            <div
                style="{{ !$loop->last ? 'margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px dashed #f59e0b;' : '' }}">
                <p style="margin: 0; color: #92400e;"><strong>Barang:</strong> {{ $item->item_name }}</p>
                <p style="margin: 0; color: #92400e;"><strong>Ditangguhkan oleh:</strong>
                    {{ optional($original->approver)->name ?? '-' }}
                </p>
                <p style="margin: 0; color: #92400e;"><strong>Tanggal:</strong>
                    {{ $original->approved_at ? $original->approved_at->format('d F Y H:i') : '-' }}
                </p>
                <p style="margin: 0.5rem 0 0; color: #92400e;"><strong>Alasan:</strong>
                    {{ $original->approval_notes ?? '-' }}
                </p>
            </div>
            @endif
            @endforeach
        </div>
        @endif

        {{-- ============ RINCIAN BARANG — DI-GROUP PER UNIT ============ --}}
        <div style="margin-bottom: 2rem;">
            <h4 style="margin-bottom: 1rem; border-bottom: 2px solid var(--primary-color); padding-bottom: 0.5rem;">
                Rincian Barang yang Diajukan</h4>

            @php
            // Fase 2: grouping by unit, sorted by unit_id supaya urutan
            // konsisten antar refresh. $units sudah di-inject dari controller.
            $itemsByUnit = $assetRequest->items
            ->groupBy(function ($item) use ($assetRequest) {
            return $item->unit_id ?? ($assetRequest->unit_id ?? 0);
            })
            ->sortKeys();
            $approvedTotal = $assetRequest->items->where('approval_status', 'approved')->sum(fn ($item) => $item->subtotal)
                + $assetRequest->serviceItems->where('approval_status', 'approved')->sum(fn ($item) => $item->subtotal);
            @endphp

            @forelse ($itemsByUnit as $unitId => $items)
            @php
            $unitName = $units[$unitId] ?? ($assetRequest->unit->name ?? 'Unit Tidak Diketahui');
            @endphp

            <div style="margin-bottom: 1.5rem;">
                <div
                    style="background: var(--light-bg); padding: 0.6rem 1rem; border-radius: 8px 8px 0 0; border: 1px solid var(--border-color); border-bottom: none;">
                    <strong>🏢 {{ $unitName }}</strong>
                    <span style="color: var(--text-secondary); font-size: 0.85rem;">
                        — {{ $items->count() }} item
                    </span>
                </div>

                <div class="table-wrapper" role="region" aria-label="Rincian barang yang diajukan" tabindex="0">
                <table class="data-table" style="border-radius: 0 0 8px 8px; overflow: hidden;">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Spesifikasi</th>
                            <th>Jenis / Kategori</th>
                            <th>Prioritas</th>
                            <th>Jumlah</th>
                            <th>Est. Harga/Unit</th>
                            <th>Subtotal</th>
                            <th>Keputusan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                {{ $item->item_name }}
                                @if ($item->reason)
                                <br><small style="color: var(--text-secondary); font-style: italic;">
                                    Alasan: {{ $item->reason }}</small>
                                @endif
                                @if ($item->alasan_pengajuan && $item->alasan_pengajuan !== 'Pengadaan Baru')
                                <br><small style="color: #f59e0b;">{{ $item->alasan_pengajuan }}</small>
                                @endif
                                @if ($item->relatedAsset)
                                <br><small style="color: #f59e0b;">
                                    🔄 Menggantikan: {{ $item->relatedAsset->asset_id }} —
                                    {{ $item->relatedAsset->name }}
                                </small>
                                @endif
                                @if ($item->rolled_from_item_id)
                                <br><small style="color: #f59e0b;">🔄 Rollover dari item sebelumnya</small>
                                @endif
                            </td>
                            <td>{{ $item->specification ?? '-' }}</td>
                            <td>
                                @if ($item->item_type === 'Fisik' && $item->sifat_barang === 'Habis Pakai')
                                {{ \App\Models\AssetRequestItem::HABIS_PAKAI_CATEGORIES[$item->category] ?? ($item->category ?? '-') }}
                                @elseif ($item->item_type === 'Fisik')
                                {{ $item->assetType->name ?? '-' }}
                                @else
                                {{ \App\Models\IntangibleAsset::CATEGORIES[$item->category] ?? ($item->category ?? '-') }}
                                @endif
                                @if ($item->sifat_barang && $item->sifat_barang !== 'Tidak Habis Pakai')
                                <br><small
                                    style="color: var(--text-secondary);">({{ $item->sifat_barang }})</small>
                                @endif
                                @if (!is_null($item->received_quantity))
                                <br><small style="color: var(--success-color);">
                                    ✅ Diterima: {{ $item->received_quantity }} {{ $item->unit }}
                                </small>
                                @endif
                            </td>
                            <td>
                                @php
                                $prioClass = match ($item->priority ?? 'Normal') {
                                'Sangat Mendesak' => 'maintenance',
                                'Mendesak' => 'borrowed',
                                default => 'available',
                                };
                                @endphp
                                <span class="status-badge {{ $prioClass }}" style="font-size: 0.7rem;">
                                    {{ $item->priority ?? 'Normal' }}
                                </span>
                            </td>
                            <td>{{ $item->quantity }} {{ $item->unit }}</td>
                            <td>{{ $item->estimated_price_per_unit ? 'Rp ' . number_format($item->estimated_price_per_unit, 0, ',', '.') : '-' }}
                            </td>
                            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            <td>
                                <span class="status-badge {{ $item->approval_badge_class }}">{{ $item->approval_status_label }}</span>
                                @if ($item->approval_notes)
                                <br><small style="color: var(--text-secondary);">Catatan: {{ $item->approval_notes }}</small>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>
            @empty
            <p style="text-align: center; color: var(--text-secondary);">Tidak ada item.</p>
            @endforelse

            {{-- Total keseluruhan --}}
            <div
                style="display: flex; justify-content: flex-end; padding: 0.75rem 1.25rem; background: var(--light-bg); border-radius: 8px;">
                <div>
                    <strong>Total Estimasi:</strong>
                    <span style="font-weight: 700; margin-left: 0.5rem;">
                        Rp {{ number_format($assetRequest->total_estimated_price, 0, ',', '.') }}
                    </span>
                </div>
                <div style="margin-left: 1.5rem;">
                    <strong>Total Disetujui:</strong>
                    <span style="font-weight: 700; margin-left: 0.5rem; color: var(--success-color);">
                        Rp {{ number_format($approvedTotal, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        @if ($assetRequest->serviceItems->isNotEmpty())
        <div style="margin-bottom: 2rem;">
            <h4 style="margin-bottom: 1rem; border-bottom: 2px solid #7c3aed; padding-bottom: 0.5rem;">
                🛠️ Rincian Jasa yang Diajukan</h4>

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
            @endphp

            <div style="margin-bottom: 1.5rem;">
                <div
                    style="background: #f5f3ff; padding: 0.6rem 1rem; border-radius: 8px 8px 0 0; border: 1px solid #ddd6fe; border-bottom: none;">
                    <strong>🏢 {{ $unitName }}</strong>
                    <span style="color: var(--text-secondary); font-size: 0.85rem;">
                        — {{ $items->count() }} item · Est. Rp {{ number_format($unitTotal, 0, ',', '.') }}
                    </span>
                </div>

                <div class="table-wrapper" role="region" aria-label="Rincian jasa yang diajukan" tabindex="0">
                <table class="data-table" style="border-radius: 0 0 8px 8px; overflow: hidden;">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Jasa</th>
                            <th>Kategori</th>
                            <th>Detail</th>
                            <th>Prioritas</th>
                            <th>Jumlah</th>
                            <th>Est. Harga</th>
                            <th>Subtotal</th>
                            <th>Keputusan</th>
                            <th>Penyelesaian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                {{ $item->item_name }}
                                @if ($item->reason)
                                <br><small style="color: var(--text-secondary); font-style: italic;">
                                    Alasan: {{ $item->reason }}</small>
                                @endif
                                @if ($item->rolled_from_item_id)
                                <br><small style="color: #f59e0b;">🔄 Rollover dari item
                                    sebelumnya</small>
                                @endif
                            </td>
                            <td>
                                <span class="status-badge borrowed" style="font-size: 0.7rem;">
                                    {{ \App\Models\ServiceRequestItem::CATEGORIES[$item->service_category] ?? $item->service_category }}
                                </span>
                            </td>
                            <td>
                                @php $sd = $item->service_data ?? []; @endphp
                                @if (!empty($sd['asset_id']))
                                @php $asset = \App\Models\Asset::find($sd['asset_id']); @endphp
                                <small><strong>Aset:</strong> {{ $asset->asset_id ?? '-' }} —
                                    {{ $asset->name ?? '-' }}</small><br>
                                @endif
                                @if (!empty($sd['maintenance_type']))
                                <small><strong>Jenis:</strong>
                                    {{ $sd['maintenance_type'] }}</small><br>
                                @endif
                                @if (!empty($sd['location']))
                                <small><strong>Lokasi:</strong> {{ $sd['location'] }}</small><br>
                                @endif
                                @if (!empty($sd['start_date']) && !empty($sd['end_date']))
                                <small><strong>Waktu:</strong> {{ $sd['start_date'] }} s/d
                                    {{ $sd['end_date'] }}</small><br>
                                @endif
                                @if (!empty($sd['damage_description']))
                                <small><strong>Deskripsi:</strong>
                                    {{ $sd['damage_description'] }}</small>
                                @endif
                            </td>
                            <td>
                                @php
                                $prioClass = match ($item->priority ?? 'Normal') {
                                'Sangat Mendesak' => 'maintenance',
                                'Mendesak' => 'borrowed',
                                default => 'available',
                                };
                                @endphp
                                <span class="status-badge {{ $prioClass }}" style="font-size: 0.7rem;">
                                    {{ $item->priority ?? 'Normal' }}
                                </span>
                            </td>
                            <td>{{ $item->quantity }} {{ $item->unit }}</td>
                            <td>{{ $item->estimated_price_per_unit ? 'Rp ' . number_format($item->estimated_price_per_unit, 0, ',', '.') : '-' }}
                            </td>
                            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            <td>
                                <span class="status-badge {{ $item->approval_badge_class }}">{{ $item->approval_status_label }}</span>
                                @if ($item->approval_notes)
                                <br><small style="color: var(--text-secondary);">Catatan: {{ $item->approval_notes }}</small>
                                @endif
                            </td>

                            {{-- FASE 4: kolom penyelesaian --}}
                            @if ($item->isCompleted())
                            <td>
                                <small style="color: var(--success-color);">
                                    ✅ Selesai: {{ $item->completed_at->format('d M Y') }}
                                </small>
                                @if ($item->executor)
                                <br><small><strong>Oleh:</strong> {{ $item->executor }}</small>
                                @endif
                                @if ($item->actual_cost)
                                <br><small><strong>Biaya:</strong> Rp
                                    {{ number_format($item->actual_cost, 0, ',', '.') }}</small>
                                @endif
                                @if ($item->bast_url)
                                <br><small><a href="{{ $item->bast_url }}" target="_blank">📎 Lihat
                                        BAST</a></small>
                                @endif
                            </td>
                            @else
                            <td><small style="color: var(--text-secondary);">—</small></td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- ============ ALASAN / LATAR BELAKANG (header) ============ --}}
        <div style="margin-bottom: 2rem;">
            <h4 style="margin-bottom: 1rem; border-bottom: 2px solid var(--primary-color); padding-bottom: 0.5rem;">
                Alasan / Latar Belakang</h4>
            <div style="background: var(--light-bg); padding: 1.5rem; border-radius: 8px; line-height: 1.6;">
                {{ $assetRequest->reason }}
            </div>
        </div>

        {{-- ============ VERIFIKASI PJ PENGADAAN ============ --}}
        @if ($assetRequest->verified_by)
        <div style="margin-bottom: 2rem;">
            <h4 style="margin-bottom: 1rem; border-bottom: 2px solid var(--primary-color); padding-bottom: 0.5rem;">
                Verifikasi PJ Pengadaan</h4>
            <p><strong>Diverifikasi oleh:</strong> {{ optional($assetRequest->verifier)->name ?? '-' }}</p>
            <p><strong>Tanggal:</strong>
                {{ $assetRequest->verified_at ? $assetRequest->verified_at->format('d F Y H:i') : '-' }}
            </p>
            @if ($assetRequest->verification_notes)
            <div style="margin-top: 0.5rem; background: var(--light-bg); padding: 1rem; border-radius: 8px;">
                {{ $assetRequest->verification_notes }}
            </div>
            @endif
        </div>
        @endif

        {{-- ============ PERSETUJUAN REKTOR ============ --}}
        @if ($assetRequest->approved_by)
        <div style="margin-bottom: 2rem;">
            <h4 style="margin-bottom: 1rem; border-bottom: 2px solid var(--primary-color); padding-bottom: 0.5rem;">
                Persetujuan Rektor</h4>
            <p><strong>{{ $assetRequest->status === 'Ditolak' ? 'Ditolak oleh' : 'Disetujui oleh' }}:</strong>
                {{ optional($assetRequest->approver)->name ?? '-' }}
            </p>
            <p><strong>Tanggal:</strong>
                {{ $assetRequest->approved_at ? $assetRequest->approved_at->format('d F Y H:i') : '-' }}
            </p>
            @if ($assetRequest->approval_notes)
            <div style="margin-top: 0.5rem; background: var(--light-bg); padding: 1rem; border-radius: 8px;">
                {{ $assetRequest->approval_notes }}
            </div>
            @endif
        </div>
        @endif

        @if ($assetRequest->decisionEvents->isNotEmpty())
        <div style="margin-bottom: 2rem;">
            <h4 style="margin-bottom: 1rem; border-bottom: 2px solid var(--primary-color); padding-bottom: 0.5rem;">
                Riwayat Workflow</h4>
            <div class="table-wrapper" role="region" aria-label="Riwayat workflow pengajuan" tabindex="0">
                <table class="data-table">
                    <thead><tr><th>Waktu</th><th>Tindakan</th><th>Aktor</th><th>Catatan</th></tr></thead>
                    <tbody>
                        @foreach ($assetRequest->decisionEvents as $event)
                        <tr>
                            <td>{{ $event->created_at?->format('d F Y H:i') ?? '-' }}</td>
                            <td>
                                @php
                                $eventItem = $event->assetRequestItem ?? $event->serviceRequestItem;
                                $eventAction = match ($event->action) {
                                    'item_approved' => 'Item Disetujui',
                                    'item_rejected' => 'Item Ditolak',
                                    'item_deferred' => 'Item Ditangguhkan',
                                    'service_item_approved' => 'Jasa Disetujui',
                                    'service_item_rejected' => 'Jasa Ditolak',
                                    'service_item_deferred' => 'Jasa Ditangguhkan',
                                    default => str($event->action)->replace('_', ' ')->title(),
                                };
                                @endphp
                                {{ $eventItem ? $eventAction . ' — ' . $eventItem->item_name : $eventAction }}
                            </td>
                            <td>{{ optional($event->actor)->name ?? 'Pengguna dihapus' }}</td>
                            <td>{{ $event->notes ?: '—' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        {{-- ============ PENCAIRAN DANA ============ --}}
        @if ($assetRequest->disbursed_by)
        <div style="margin-bottom: 2rem;">
            <h4 style="margin-bottom: 1rem; border-bottom: 2px solid var(--primary-color); padding-bottom: 0.5rem;">
                Pencairan Dana (Bagian Keuangan)</h4>
            <p><strong>Dicairkan oleh:</strong> {{ optional($assetRequest->disburser)->name ?? '-' }}</p>
            <p><strong>Tanggal:</strong>
                {{ $assetRequest->disbursed_at ? $assetRequest->disbursed_at->format('d F Y H:i') : '-' }}
            </p>
            @if ($assetRequest->disbursement_notes)
            <div style="margin-top: 0.5rem; background: var(--light-bg); padding: 1rem; border-radius: 8px;">
                {{ $assetRequest->disbursement_notes }}
            </div>
            @endif
        </div>
        @endif

        {{-- ============ KONFIRMASI PENERIMAAN FISIK ============ --}}
        @if ($assetRequest->confirmed_by)
        <div style="margin-bottom: 2rem;">
            <h4 style="margin-bottom: 1rem; border-bottom: 2px solid var(--primary-color); padding-bottom: 0.5rem;">
                Konfirmasi Penerimaan Fisik (PJ Pengadaan)</h4>
            <p><strong>Dikonfirmasi oleh:</strong> {{ optional($assetRequest->confirmer)->name ?? '-' }}</p>
            <p><strong>Tanggal:</strong>
                {{ $assetRequest->confirmed_at ? $assetRequest->confirmed_at->format('d F Y H:i') : '-' }}
            </p>
            @if ($assetRequest->confirmation_notes)
            <div style="margin-top: 0.5rem; background: var(--light-bg); padding: 1rem; border-radius: 8px;">
                {{ $assetRequest->confirmation_notes }}
            </div>
            @endif
        </div>
        @endif

        {{-- ============ TOMBOL AKSI ============ --}}
        <div class="btn-group" style="justify-content: center; margin-top: 2rem;">

            @if (in_array($assetRequest->status, ['Disetujui', 'Dana Cair']))
            @can('show-procurement-offer-management-link')
            @can('viewAny', [App\Models\ProcurementOffer::class, $assetRequest])
            <a href="{{ route('procurement.index', $assetRequest) }}" class="btn btn-primary"
                style="background: #8b5cf6; color: white;">
                💰 Kelola Penawaran Vendor
            </a>
            @endcan
            @endcan
            @endif

            <a href="{{ route('requests.index') }}" class="btn btn-secondary">Kembali</a>

            @can('verify', $assetRequest)
            <form action="{{ route('requests.verify', $assetRequest) }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-success" onclick="return confirm('Verifikasi pengajuan ini?')">✓
                    Verifikasi</button>
            </form>
            @endcan

            @can('approve', $assetRequest)
            <a href="{{ route('requests.approval', $assetRequest) }}" class="btn btn-primary">Tinjau item</a>
            <form action="{{ route('requests.approve', $assetRequest) }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-success" onclick="return confirm('Setujui semua item yang masih menunggu pada pengajuan ini?')">✓
                    Setujui semua item pending</button>
            </form>
            @endcan

            @can('reject', $assetRequest)
            <button type="button" class="btn btn-danger" onclick="showRejectModal()">✗ Tolak</button>
            @endcan

            @can('disburse', $assetRequest)
            <form action="{{ route('requests.disburse', $assetRequest) }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-success"
                    onclick="return confirm('Konfirmasi dana sudah dicairkan?')">✓ Konfirmasi Dana Cair</button>
            </form>
            @endcan

            @can('confirmPhysical', $assetRequest)
            <form action="{{ route('requests.confirm', $assetRequest) }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-success"
                    onclick="return confirm('Konfirmasi barang sudah diterima secara fisik?')">✓ Konfirmasi
                    Fisik</button>
            </form>
            @endcan

            @can('receive', $assetRequest)
            <a href="{{ route('requests.receive.form', $assetRequest) }}" class="btn btn-success">Registrasi Aset</a>
            @endcan
        </div>
    </div>
</div>

{{-- ============ MODAL REJECT ============ --}}
<div id="rejectModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Tolak Pengajuan</h3>
            <button class="close-modal" onclick="closeRejectModal()">×</button>
        </div>
        <form action="{{ route('requests.reject', $assetRequest) }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label for="approval_notes">Alasan penolakan <span style="color: red;">*</span></label>
                    <textarea id="approval_notes" name="approval_notes" class="form-control" rows="4"
                        placeholder="Jelaskan alasan penolakan seluruh item pending" required minlength="3"></textarea>
                </div>
            </div>
            <div class="btn-group"
                style="justify-content: flex-end; padding: 1rem 1.5rem; border-top: 1px solid var(--border-color);">
                <button type="button" class="btn btn-secondary" onclick="closeRejectModal()">Batal</button>
                <button type="submit" class="btn btn-danger" onclick="return confirm('Tolak semua item yang masih menunggu pada pengajuan ini?')">Tolak semua item pending</button>
            </div>
        </form>
    </div>
</div>
        {{-- DOKUMEN FORM PENERIMAAN BARANG (FPB) --}}
        @if ($assetRequest->receipts && $assetRequest->receipts->count() > 0)
            <div style="margin-top: 2rem; background: #f8fafc; border: 1px solid #cbd5e1; border-left: 4px solid #1d4ed8; border-radius: 10px; padding: 1.25rem 1.5rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; flex-wrap: wrap; gap: 0.5rem;">
                    <div>
                        <h4 style="margin: 0; color: #1e293b; font-size: 1.05rem;">&#128196; Dokumen Form Penerimaan Barang (FPB &mdash; STTI)</h4>
                        <p style="margin: 0.25rem 0 0; font-size: 0.85rem; color: #64748b;">
                            Cetak bukti penerimaan resmi untuk ditandatangani, lalu unggah hasil pindaian bertandatangan sebagai arsip audit.
                        </p>
                    </div>
                </div>

                <div style="display: flex; flex-direction: column; gap: 0.85rem;">
                    @foreach ($assetRequest->receipts as $rcp)
                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 1rem 1.25rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                            <div>
                                <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                                    <strong style="font-family: monospace; font-size: 0.95rem; color: #0f172a;">{{ $rcp->receipt_number }}</strong>
                                    <span style="font-size: 0.8rem; color: #64748b;">&bull; Tanggal Terima: {{ $rcp->received_date->format('d M Y') }}</span>
                                    @if ($rcp->signed_file_path)
                                        <span style="background: #dcfce7; color: #166534; font-size: 0.72rem; font-weight: 700; padding: 0.15rem 0.55rem; border-radius: 999px;">&#9989; Arsip Bertandatangan Tersimpan</span>
                                    @else
                                        <span style="background: #fef3c7; color: #92400e; font-size: 0.72rem; font-weight: 600; padding: 0.15rem 0.55rem; border-radius: 999px;">Menunggu Scan Bertandatangan</span>
                                    @endif
                                </div>
                                <div style="font-size: 0.83rem; color: #475569; margin-top: 0.3rem;">
                                    Penerima: <strong>{{ $rcp->receiver_name }}</strong> ({{ $rcp->recipient_department }}) &bull; Kabag Pengadaan: <strong>{{ $rcp->procurement_head_name }}</strong>
                                </div>
                            </div>

                            <div style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
                                <a href="{{ route('asset-receipts.pdf', $rcp) }}" target="_blank" class="btn btn-primary" style="font-size: 0.85rem; padding: 0.45rem 0.9rem;">
                                    &#128424;&#65039; Cetak Form PDF
                                </a>

                                @if ($rcp->signed_file_path)
                                    <a href="{{ route('asset-receipts.download-signed', $rcp) }}" class="btn btn-secondary" style="font-size: 0.85rem; padding: 0.45rem 0.9rem;">
                                        &#11015;&#65039; Unduh Scan Bertandatangan
                                    </a>
                                @endif

                                @can('receive', $assetRequest)
                                    <form action="{{ route('asset-receipts.upload-signed', $rcp) }}" method="POST" enctype="multipart/form-data" style="display: flex; gap: 0.4rem; align-items: center; margin: 0;">
                                        @csrf
                                        <input type="file" name="signed_receipt_file" accept=".pdf,.jpg,.jpeg,.png" required style="font-size: 0.78rem; max-width: 195px;">
                                        <button type="submit" class="btn btn-secondary" style="font-size: 0.82rem; padding: 0.42rem 0.75rem;">
                                            &#128228; {{ $rcp->signed_file_path ? 'Ganti Scan' : 'Unggah Scan' }}
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

@endsection

@push('scripts')
<script>
    function showRejectModal() {
        document.getElementById('rejectModal').classList.add('active');
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').classList.remove('active');
    }
</script>
@endpush

@push('styles')
<style>
    @media (max-width: 768px) {
        .detail-grid {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endpush

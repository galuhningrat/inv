@extends('layouts.app')

@section('title', $title)
@section('page-title', $title)

@php
    $exportFilters = array_filter([
        'type' => $type,
        'unit_id' => $filters['unit_id'] ?? null,
        'start_date' => $filters['start_date'] ?? null,
        'end_date' => $filters['end_date'] ?? null,
        'ids' => $filters['ids'] ?? null,
        'types' => $filters['types'] ?? null,
        'category' => $filters['category'] ?? null,
    ], fn ($value) => $value !== null && $value !== '');
@endphp

@section('content')
    <div class="data-table-container" id="reportContainer">
        <div class="table-header no-print">
            <h3 class="table-title">{{ $title }}</h3>
            <div class="btn-group" style="margin:0">
                <button onclick="printReport()" class="btn btn-primary">Cetak</button>
                <a href="{{ route('reports.export.pdf', $exportFilters) }}" class="btn btn-danger">Export PDF</a>
                <a href="{{ route('reports.export.excel', $exportFilters) }}" class="btn btn-success">Export Excel</a>
                <a href="{{ route('reports.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>

        <div id="printArea" style="padding:2rem">
            <header class="report-header-print">
                <h1>SEKOLAH TINGGI TEKNOLOGI INDONESIA CIREBON</h1>
                <h2>{{ $title }}</h2>
                <p>Disusun oleh {{ $user->name }} · Dicetak {{ $printedAt->format('d/m/Y H:i') }} WIB</p>
                <p>Unit: {{ $unitLabel }} · Periode: {{ $filters['start_date'] ?? 'Awal data' }} s.d. {{ $filters['end_date'] ?? 'Saat ini' }}</p>
                @if (!empty($filters['category']))<p>Kategori: {{ $filters['category'] }}</p>@endif
            </header>

            @if ($type === 'assets')
                @php
                    $totalValue = $data->sum(fn ($asset) => $asset->batch?->price ?? 0);
                    $hasMaskedValue = $data->contains(fn ($asset) => $asset->batch?->price === null);
                @endphp
                <div class="table-wrapper"><table class="data-table">
                    <thead><tr><th>No</th><th>ID Aset</th><th>Nama</th><th>Jenis</th><th>Merek</th><th>Unit</th><th>Lokasi</th><th>Kondisi</th><th>Status</th><th>Nilai Perolehan/unit</th></tr></thead>
                    <tbody>
                    @foreach ($data as $i => $asset)
                        <tr><td>{{ $i + 1 }}</td><td>{{ $asset->asset_id }}</td><td>{{ $asset->batch?->name ?? '-' }}</td><td>{{ $asset->batch?->assetType?->name ?? '-' }}</td><td>{{ $asset->batch?->brand ?? '-' }}</td><td>{{ $asset->unit?->name ?? '-' }}</td><td>{{ $asset->location ?? '-' }}</td><td>{{ $asset->condition ?? '-' }}</td><td>{{ $asset->status ?? '-' }}</td><td>{{ $asset->batch?->price === null ? 'Terbatas' : 'Rp '.number_format((float)$asset->batch->price, 0, ',', '.') }}</td></tr>
                    @endforeach
                    </tbody>
                    <tfoot><tr><th colspan="9">Jumlah aset: {{ $data->count() }} · Total nilai perolehan inventaris</th><th>{{ $hasMaskedValue ? 'Sebagian informasi dibatasi' : 'Rp '.number_format($totalValue, 0, ',', '.') }}</th></tr></tfoot>
                </table></div>
            @elseif ($type === 'intangible')
                <div class="table-wrapper"><table class="data-table">
                    <thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Vendor</th><th>Unit</th><th>PIC</th><th>Aktivasi</th><th>Lisensi</th><th>Kedaluwarsa</th><th>Status tersimpan</th><th>Indikator masa berlaku</th></tr></thead>
                    <tbody>@foreach ($data as $asset)
                        <tr><td>{{ $asset['asset_code'] }}</td><td>{{ $asset['name'] }}</td><td>{{ $asset['category'] }}</td><td>{{ $asset['vendor'] }}</td><td>{{ $asset['unit_name'] ?? '-' }}</td><td>{{ $asset['pic_name'] ?? '-' }}</td><td>{{ $asset['activation_date']?->format('d/m/Y') ?? '-' }}</td><td>{{ $asset['license_type'] }}</td><td>{{ $asset['expiry_date']?->format('d/m/Y') ?? '-' }}</td><td>{{ $asset['status'] }}</td><td>{{ $asset['expiry_indicator'] }}</td></tr>
                    @endforeach</tbody>
                    <tfoot><tr><th colspan="11">Total aset non-fisik: {{ $data->count() }}</th></tr></tfoot>
                </table></div>
            @elseif ($type === 'borrowing')
                <div class="table-wrapper"><table class="data-table">
                    <thead><tr><th>ID</th><th>Peminjam</th><th>Unit/Organisasi</th><th>Tanggal Pinjam</th><th>Wajib Kembali</th><th>Aktual Kembali</th><th>Status</th><th>Terlambat</th><th>Detail aset</th><th>Ganti rugi ditetapkan</th><th>Status ganti rugi</th><th>Status sanksi</th></tr></thead>
                    <tbody>@foreach ($data as $borrowing)
                        <tr>
                            <td>{{ $borrowing->borrowing_id }}</td><td>{{ $borrowing->borrower_name }} ({{ $borrowing->borrower_role }})</td><td>{{ $borrowing->requester_unit_snapshot ?? $borrowing->requesterUnit?->name ?? $borrowing->organization_name ?? '-' }}</td>
                            <td>{{ $borrowing->borrow_date?->format('d/m/Y') ?? '-' }}</td><td>{{ $borrowing->return_date?->format('d/m/Y') ?? '-' }}</td><td>{{ $borrowing->actual_return_date?->format('d/m/Y') ?? '-' }}</td><td>{{ $borrowing->status }}</td><td>{{ $borrowing->isLateForReport() ? 'Ya' : 'Tidak' }}</td>
                            <td>@if ($borrowing->items->isNotEmpty())
                                <ul>@foreach ($borrowing->items as $item)<li>{{ $item->asset_code_snapshot ?? $item->asset?->asset_id ?? '-' }} — {{ $item->asset_name_snapshot ?? $item->asset?->batch?->name ?? '-' }}; disetujui {{ $item->approved_quantity }}, diserahkan {{ $item->handed_over_quantity }}, kembali {{ $item->returned_quantity }}. {{ $item->item_note }}</li>@endforeach</ul>
                            @else {{ $borrowing->asset?->asset_id ?? '-' }} — {{ $borrowing->asset?->batch?->name ?? '-' }} (legacy) @endif</td>
                            <td>{{ $borrowing->compensation_required ? 'Rp '.number_format((float)$borrowing->compensation_amount, 0, ',', '.') : 'Tidak ditetapkan' }}</td><td>{{ $borrowing->compensation_status ?? 'Belum ditetapkan' }}</td><td>{{ $borrowing->academic_sanction_status ?? 'Belum dicatat' }} — {{ $borrowing->academic_sanction_notes }}</td>
                        </tr>
                    @endforeach</tbody>
                    <tfoot><tr><th colspan="12">Jumlah transaksi: {{ $data->count() }}</th></tr></tfoot>
                </table></div>
            @elseif ($type === 'maintenance' && is_array($data))
                <div class="table-wrapper"><table class="data-table">
                    <thead><tr><th>Unit</th><th>Jumlah Tiket</th><th>Biaya Aktual (Rp)</th></tr></thead>
                    <tbody>@foreach ($data['rows'] as $row)<tr><td>{{ $row->unit_name ?? 'Tanpa Unit' }}</td><td>{{ $row->record_count }}</td><td>Rp {{ number_format((float)$row->total_cost, 0, ',', '.') }}</td></tr>@endforeach</tbody>
                    <tfoot><tr><th>Total</th><th>{{ $data['total_records'] }}</th><th>Rp {{ number_format((float)$data['total_cost'], 0, ',', '.') }}</th></tr></tfoot>
                </table></div>
            @elseif ($type === 'maintenance')
                <div class="table-wrapper"><table class="data-table">
                    <thead><tr><th>ID</th><th>Aset</th><th>Unit</th><th>Jenis</th><th>Tanggal</th><th>Deskripsi</th><th>Biaya Aktual (Rp)</th><th>Pelaksana</th><th>Status</th><th>Rekomendasi</th><th>Keputusan Ketua STTI</th><th>Catatan Keputusan</th><th>Kondisi Akhir</th></tr></thead>
                    <tbody>@foreach ($data as $maintenance) @php($incident = $maintenance->incident)
                        <tr><td>{{ $maintenance->maintenance_id }}</td><td>{{ $maintenance->asset?->batch?->name ?? $maintenance->asset?->name ?? '-' }}</td><td>{{ $maintenance->asset?->unit?->name ?? '-' }}</td><td>{{ $maintenance->type }}</td><td>{{ $maintenance->maintenance_date?->format('d/m/Y') ?? '-' }}</td><td>{{ $maintenance->description }}</td><td>{{ number_format((float)$maintenance->cost, 0, ',', '.') }}</td><td>{{ $incident?->technician_type ?? 'Internal/Legacy' }}: {{ $incident?->vendor_name ?? $incident?->technician_name ?? $maintenance->technician ?? '-' }}</td><td>{{ $maintenance->status }}</td><td>{{ $incident?->recommendation ?? '-' }}</td><td>{{ $incident?->rector_decision ?? 'Belum diputuskan' }}</td><td>{{ $incident?->rector_notes ?? '-' }}</td><td>{{ $maintenance->completion_condition ?? '-' }}</td></tr>
                    @endforeach</tbody>
                    <tfoot><tr><th colspan="6">Total biaya aktual (sumber: maintenances.cost)</th><th colspan="7">Rp {{ number_format((float)$data->sum('cost'), 0, ',', '.') }}</th></tr></tfoot>
                </table></div>
            @elseif ($type === 'financial')
                <div class="table-wrapper"><table class="data-table"><thead><tr><th>Metrik</th><th>Nilai</th></tr></thead><tbody>
                    <tr><td>Jumlah aset fisik terdaftar</td><td>{{ $data['total_assets'] }}</td></tr>
                    <tr><td>Nilai Perolehan Inventaris Aset</td><td>Rp {{ number_format($data['inventory_acquisition_value'], 0, ',', '.') }}</td></tr>
                    <tr><td>Estimasi Nilai Pengadaan Disetujui/Cair</td><td>Rp {{ number_format($data['approved_procurement_estimate'], 0, ',', '.') }}</td></tr>
                    <tr><td>Biaya Pemeliharaan Aktual</td><td>Rp {{ number_format($data['maintenance_actual_cost'], 0, ',', '.') }}</td></tr>
                    <tr><td>Jumlah record pemeliharaan</td><td>{{ $data['maintenance_records'] }}</td></tr>
                    <tr><td>Nilai ganti rugi ditetapkan</td><td>Rp {{ number_format($data['compensation_assessed'], 0, ',', '.') }}</td></tr>
                    <tr><td>Nilai ganti rugi berstatus Dibayar</td><td>Rp {{ number_format($data['compensation_reported_paid'], 0, ',', '.') }} <small>(berdasarkan status, tanpa bukti transaksi kas terpisah)</small></td></tr>
                </tbody></table></div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>function printReport(){window.print();}</script>
@endpush

@push('styles')
    <style>
        .report-header-print{text-align:center;border-bottom:3px double #333;margin-bottom:2rem;padding-bottom:1rem}
        .report-header-print h1{font-size:1.2rem;margin:.5rem}.report-header-print h2{font-size:1rem}
        .table-wrapper{overflow-x:auto}.data-table{width:100%;border-collapse:collapse}.data-table th,.data-table td{border:1px solid #bbb;padding:.45rem;text-align:left;vertical-align:top}.data-table th{background:#f0f3f6}
        @media print{.no-print{display:none!important}.data-table-container{box-shadow:none!important;border:0!important}#printArea{padding:0!important}.table-wrapper{overflow:visible}.data-table{font-size:8pt}}
    </style>
@endpush

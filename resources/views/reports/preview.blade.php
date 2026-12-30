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
    $summaryPdfFilters = array_merge($exportFilters, ['mode' => 'summary']);
    $detailPdfFilters = array_merge($exportFilters, ['mode' => 'detail', 'part' => 1]);
@endphp

@section('content')
<div class="data-table-container report-page" id="reportContainer" data-report-type="{{ $type }}">
    <div class="table-header no-print">
        <div class="sinadas-title-with-back">
            <x-back-button :href="route('reports.index')" title="Kembali" />
            <h3 class="table-title">{{ $title }}</h3>
        </div>
        <div class="btn-group report-actions" style="margin:0">
            <button onclick="printReport()" class="btn btn-primary">Cetak</button>
            @if ($type === 'assets')
                <a href="{{ route('reports.export.pdf', $summaryPdfFilters) }}" class="btn btn-danger">PDF Ringkasan</a>
                <a href="{{ route('reports.export.pdf', $detailPdfFilters) }}" class="btn btn-danger">PDF Rincian</a>
            @else
                <a href="{{ route('reports.export.pdf', $exportFilters) }}" class="btn btn-danger">Export PDF</a>
            @endif
            <a href="{{ route('reports.export.excel', $exportFilters) }}" class="btn btn-success">Export Excel</a>
            
        </div>
    </div>

    <div id="printArea" class="report-content">
        <header class="report-header-print">
            <img class="print-only print-letterhead" src="{{ asset('assets/kop-surat-stti-asli.jpg') }}" alt="Kop surat resmi STTI">
            <h1>SEKOLAH TINGGI TEKNOLOGI INDONESIA CIREBON</h1>
            <h2>{{ $title }}</h2>
            <p>Disusun oleh {{ $user->name }} · Dicetak {{ $printedAt->format('d/m/Y H:i') }} WIB</p>
        </header>

        <section class="report-context" aria-label="Filter laporan aktif">
            <strong>Cakupan:</strong> {{ $unitLabel }} · <strong>Periode:</strong> {{ $filters['start_date'] ?? 'Awal data' }} s.d. {{ $filters['end_date'] ?? 'Saat ini' }}
            @if (!empty($filters['category'])) · <strong>Kategori:</strong> {{ $filters['category'] }}@endif
            @if ($type === 'assets' && $assetReportMode === 'summary') · <strong>Mode:</strong> Ringkasan (bukan rincian unit individual)@endif
        </section>

        <section class="report-stats" aria-label="Statistik laporan">
            @foreach ($reportStats as $stat)
                <article class="report-stat"><span>{{ $stat['label'] }}</span><strong>{{ $stat['value'] }}</strong></article>
            @endforeach
        </section>

        @if ($type === 'assets' && ($assetTotalUnits ?? 0) > 500)
            <section class="asset-pdf-options no-print" aria-label="Pilihan PDF aset">
                <p>Dataset berisi {{ number_format($assetTotalUnits, 0, ',', '.') }} unit. PDF rincian dibagi menjadi {{ $assetPartCount }} bagian dengan maksimum 500 unit per dokumen.</p>
                <a class="btn btn-danger" href="{{ route('reports.export.pdf', $summaryPdfFilters) }}">Unduh PDF Ringkasan</a>
                <form action="{{ route('reports.export.pdf') }}" method="get" class="part-picker">
                    @foreach ($exportFilters as $key => $value)<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endforeach
                    <input type="hidden" name="mode" value="detail">
                    <label for="assetPdfPart">Bagian PDF rincian</label>
                    <select id="assetPdfPart" name="part" class="form-control">
                        @for ($part = 1; $part <= $assetPartCount; $part++)<option value="{{ $part }}">Bagian {{ $part }} dari {{ $assetPartCount }}</option>@endfor
                    </select>
                    <button type="submit" class="btn btn-primary">Unduh Bagian</button>
                </form>
            </section>
        @endif

        @if ($type === 'assets' && is_array($data))
            <h3 class="report-section-title">Ringkasan Inventaris — bukan rincian unit individual</h3>
            <div class="table-wrapper"><table class="data-table">
                <thead><tr><th>Unit</th><th>Jenis</th><th>Kondisi</th><th class="num">Jumlah Unit</th></tr></thead>
                <tbody>@forelse ($data['by_unit_type_condition'] as $row)<tr><td>{{ $row->unit_name ?? 'Tanpa Unit' }}</td><td>{{ $row->type_name }}</td><td>{{ $row->condition ?? 'Tidak dicatat' }}</td><td class="num">{{ number_format($row->unit_count, 0, ',', '.') }}</td></tr>@empty<tr><td colspan="4" class="empty-state">Tidak ada aset yang sesuai filter.</td></tr>@endforelse</tbody>
            </table></div>
            <h3 class="report-section-title">Rincian per Batch / Model</h3>
            <div class="table-wrapper"><table class="data-table">
                <thead><tr><th>Unit</th><th>Jenis</th><th>Nama / Model</th><th>Merek</th><th>Lokasi</th><th>Kondisi</th><th class="num">Jumlah Unit</th><th class="num">Nilai Total</th></tr></thead>
                <tbody>@forelse ($data['batches'] as $row)<tr><td>{{ $row->unit_name ?? 'Tanpa Unit' }}</td><td>{{ $row->type_name }}</td><td>{{ $row->asset_name }}@if($row->model) / {{ $row->model }}@endif</td><td>{{ $row->brand ?? '-' }}</td><td>{{ $row->condition ?? 'Tidak dicatat' }}</td><td class="num">{{ number_format($row->unit_count, 0, ',', '.') }}</td><td class="num">{{ $row->price_visible ? 'Rp '.number_format($row->total_value, 0, ',', '.') : 'Terbatas' }}</td></tr>@empty<tr><td colspan="7" class="empty-state">Tidak ada batch yang sesuai filter.</td>@endforelse</tbody>
            </table></div>
            <div class="closing-summary"><strong>Total unit:</strong> {{ number_format($data['total_units'], 0, ',', '.') }} · <strong>Total batch:</strong> {{ number_format($data['total_batches'], 0, ',', '.') }} · <strong>Nilai:</strong> {{ $data['has_masked_value'] ? 'Sebagian informasi dibatasi' : 'Rp '.number_format((float)$data['total_value'], 0, ',', '.') }}</div>
        @elseif ($type === 'assets')
            @php($totalValue = $data->sum(fn ($asset) => $asset->batch?->price ?? 0))
            @php($hasMaskedValue = $data->contains(fn ($asset) => $asset->batch?->price === null))
            <div class="table-wrapper"><table class="data-table">
                <thead><tr><th>No</th><th>ID Aset</th><th>Nama</th><th>Jenis</th><th>Merek</th><th>Unit</th><th>Lokasi</th><th>Kondisi</th><th>Status</th><th class="num">Nilai Perolehan/unit</th></tr></thead>
                <tbody>@forelse ($data as $i => $asset)<tr><td>{{ $i + 1 }}</td><td>{{ $asset->asset_id }}</td><td>{{ $asset->batch?->name ?? '-' }}</td><td>{{ $asset->batch?->assetType?->name ?? '-' }}</td><td>{{ $asset->batch?->brand ?? '-' }}</td><td>{{ $asset->unit?->name ?? '-' }}</td><td>{{ $asset->location ?? '-' }}</td><td>{{ $asset->condition ?? '-' }}</td><td>{{ $asset->status ?? '-' }}</td><td class="num">{{ $asset->batch?->price === null ? 'Terbatas' : 'Rp '.number_format((float)$asset->batch->price, 0, ',', '.') }}</td></tr>@empty<tr><td colspan="10" class="empty-state">Tidak ada aset yang sesuai filter.</td></tr>@endforelse</tbody>
            </table></div>
            <div class="closing-summary"><strong>Jumlah aset:</strong> {{ number_format($data->count(), 0, ',', '.') }} · <strong>Total nilai perolehan inventaris:</strong> {{ $hasMaskedValue ? 'Sebagian informasi dibatasi' : 'Rp '.number_format($totalValue, 0, ',', '.') }}</div>
        @elseif ($type === 'intangible')
            <div class="table-wrapper"><table class="data-table">
                <thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Vendor</th><th>Unit</th><th>PIC</th><th>Aktivasi</th><th>Lisensi</th><th>Kedaluwarsa</th><th>Status tersimpan</th><th>Indikator masa berlaku</th></tr></thead>
                <tbody>@forelse ($data as $asset)<tr><td>{{ $asset['asset_code'] }}</td><td>{{ $asset['name'] }}</td><td>{{ $asset['category'] }}</td><td>{{ $asset['vendor'] }}</td><td>{{ $asset['unit_name'] ?? '-' }}</td><td>{{ $asset['pic_name'] ?? '-' }}</td><td>{{ $asset['activation_date']?->format('d/m/Y') ?? '-' }}</td><td>{{ $asset['license_type'] }}</td><td>{{ $asset['expiry_date']?->format('d/m/Y') ?? '-' }}</td><td>{{ $asset['status'] }}</td><td>{{ $asset['expiry_indicator'] }}</td></tr>@empty<tr><td colspan="11" class="empty-state">Tidak ada aset non-fisik yang sesuai filter.</td></tr>@endforelse</tbody>
            </table></div>
            <div class="closing-summary"><strong>Total aset non-fisik:</strong> {{ number_format($data->count(), 0, ',', '.') }}</div>
        @elseif ($type === 'borrowing')
            <div class="table-wrapper"><table class="data-table borrowing-table">
                <thead><tr><th>ID</th><th>Peminjam</th><th>Unit/Organisasi</th><th>Tanggal Pinjam</th><th>Wajib Kembali</th><th>Aktual Kembali</th><th>Status</th><th>Terlambat</th><th>Detail aset</th><th>Ganti rugi ditetapkan</th><th>Status ganti rugi</th><th>Status sanksi</th></tr></thead>
                <tbody>@forelse ($data as $borrowing)<tr>
                    <td>{{ $borrowing->borrowing_id }}</td><td>{{ $borrowing->borrower_name }}<br><small>{{ $borrowing->borrower_role }}</small></td><td>{{ $borrowing->requester_unit_snapshot ?? $borrowing->requesterUnit?->name ?? $borrowing->organization_name ?? '-' }}</td>
                    <td>{{ $borrowing->borrow_date?->format('d/m/Y') ?? '-' }}</td><td>{{ $borrowing->return_date?->format('d/m/Y') ?? '-' }}</td><td>{{ $borrowing->actual_return_date?->format('d/m/Y') ?? '-' }}</td><td>{{ $borrowing->status }}</td><td>{{ $borrowing->isLateForReport() ? 'Ya' : 'Tidak' }}</td>
                    <td><ul class="item-list">@forelse ($borrowing->items as $item)<li><strong>{!! preg_replace('/([\/-])/', '$1<wbr>', e($item->asset_code_snapshot ?? $item->asset?->asset_id ?? '-')) !!}</strong> — {{ $item->asset_name_snapshot ?? $item->asset?->batch?->name ?? '-' }}; disetujui {{ $item->approved_quantity }}, diserahkan {{ $item->handed_over_quantity }}, kembali {{ $item->returned_quantity }}@if($item->item_note). {{ $item->item_note }}@endif</li>@empty{{ $borrowing->asset?->asset_id ?? '-' }} — {{ $borrowing->asset?->batch?->name ?? '-' }} (legacy)@endforelse</ul></td>
                    <td>{{ $borrowing->compensation_required ? 'Rp '.number_format((float)$borrowing->compensation_amount, 0, ',', '.') : 'Tidak ditetapkan' }}</td><td>{{ $borrowing->compensation_status ?? 'Belum ditetapkan' }}</td><td>{{ $borrowing->academic_sanction_status ?? 'Belum dicatat' }}@if($borrowing->academic_sanction_notes)<br>{{ $borrowing->academic_sanction_notes }}@endif</td>
                </tr>@empty<tr><td colspan="12" class="empty-state">Tidak ada transaksi peminjaman yang sesuai filter.</td></tr>@endforelse</tbody>
            </table></div>
            <div class="closing-summary"><strong>Jumlah transaksi:</strong> {{ number_format($data->count(), 0, ',', '.') }}</div>
        @elseif ($type === 'maintenance' && is_array($data))
            <div class="table-wrapper"><table class="data-table">
                <thead><tr><th>Unit</th><th>Jumlah Tiket</th><th class="num">Biaya Aktual (Rp)</th></tr></thead>
                <tbody>@forelse ($data['rows'] as $row)<tr><td>{{ $row->unit_name ?? 'Tanpa Unit' }}</td><td>{{ number_format($row->record_count,0,',','.') }}</td><td class="num">Rp {{ number_format((float)$row->total_cost, 0, ',', '.') }}</td></tr>@empty<tr><td colspan="3" class="empty-state">Tidak ada biaya pemeliharaan pada cakupan ini.</td></tr>@endforelse</tbody>
            </table></div>
            <div class="closing-summary"><strong>Total tiket:</strong> {{ number_format($data['total_records'],0,',','.') }} · <strong>Total biaya:</strong> Rp {{ number_format((float)$data['total_cost'], 0, ',', '.') }}</div>
        @elseif ($type === 'maintenance')
            <div class="table-wrapper"><table class="data-table maintenance-table">
                <thead><tr><th>ID</th><th>Aset</th><th>Unit</th><th>Jenis</th><th>Tanggal</th><th>Deskripsi</th><th>Biaya Aktual (Rp)</th><th>Pelaksana</th><th>Status</th><th>Rekomendasi</th><th>Keputusan Ketua STTI</th><th>Catatan Keputusan</th><th>Kondisi Akhir</th></tr></thead>
                <tbody>@forelse ($data as $maintenance) @php($incident = $maintenance->incident) @php($performerLabel = \App\Support\MaintenancePerformerLabel::normalize($incident?->technician_type))<tr><td>{{ $maintenance->maintenance_id }}</td><td>{{ $maintenance->asset?->batch?->name ?? $maintenance->asset?->name ?? '-' }}</td><td>{{ $maintenance->asset?->unit?->name ?? '-' }}</td><td>{{ $maintenance->type }}</td><td>{{ $maintenance->maintenance_date?->format('d/m/Y') ?? '-' }}</td><td>{{ $maintenance->description }}@if($incident)<br><small>{{ $incident->chronology }} {{ $incident->emergency_actions }}</small>@endif</td><td class="num">Rp {{ number_format((float)$maintenance->cost, 0, ',', '.') }}</td><td>{{ $performerLabel }}: {{ $incident?->vendor_name ?? $incident?->technician_name ?? $maintenance->technician ?? '-' }}</td><td>{{ $maintenance->status }}</td><td>{{ $incident?->recommendation ?? '-' }}</td><td>{{ $incident?->rector_decision ?? 'Belum diputuskan' }}</td><td>{{ $incident?->rector_notes ?? '-' }}</td><td>{{ $maintenance->completion_condition ?? '-' }}</td></tr>@empty<tr><td colspan="13" class="empty-state">Tidak ada catatan pemeliharaan yang sesuai filter.</td></tr>@endforelse</tbody>
            </table></div>
            <div class="closing-summary"><strong>Total record:</strong> {{ number_format($data->count(),0,',','.') }} · <strong>Total biaya aktual (maintenances.cost):</strong> Rp {{ number_format((float)$data->sum('cost'), 0, ',', '.') }}</div>
        @elseif ($type === 'financial')
            <div class="table-wrapper"><table class="data-table financial-table"><thead><tr><th>Metrik</th><th>Nilai</th></tr></thead><tbody>
                <tr><td>Jumlah aset fisik terdaftar</td><td class="num">{{ number_format($data['total_assets'],0,',','.') }}</td></tr>
                <tr><td>Nilai Perolehan Inventaris Aset</td><td class="num">Rp {{ number_format($data['inventory_acquisition_value'], 0, ',', '.') }}</td></tr>
                <tr><td>Estimasi Nilai Pengadaan Disetujui/Cair</td><td class="num">Rp {{ number_format($data['approved_procurement_estimate'], 0, ',', '.') }}</td></tr>
                <tr><td>Biaya Pemeliharaan Aktual</td><td class="num">Rp {{ number_format($data['maintenance_actual_cost'], 0, ',', '.') }}</td></tr>
                <tr><td>Jumlah record pemeliharaan</td><td class="num">{{ number_format($data['maintenance_records'],0,',','.') }}</td></tr>
                <tr><td>Nilai ganti rugi ditetapkan</td><td class="num">Rp {{ number_format($data['compensation_assessed'], 0, ',', '.') }}</td></tr>
                <tr><td>Nilai ganti rugi berstatus Dibayar</td><td class="num">Rp {{ number_format($data['compensation_reported_paid'], 0, ',', '.') }} <small>(berdasarkan status, tanpa bukti transaksi kas terpisah)</small></td></tr>
            </tbody></table></div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    let reportPrintInProgress = false;

    function settlePrintImage(image, timeoutMs) {
        if (image.complete) return Promise.resolve(image.naturalWidth > 0);

        return new Promise((resolve) => {
            let settled = false;
            const finish = () => {
                if (settled) return;
                settled = true;
                window.clearTimeout(timer);
                image.removeEventListener('load', finish);
                image.removeEventListener('error', finish);
                resolve(image.complete && image.naturalWidth > 0);
            };
            const timer = window.setTimeout(finish, timeoutMs);
            image.addEventListener('load', finish, { once: true });
            image.addEventListener('error', finish, { once: true });
        });
    }

    async function waitForPrintImage(image) {
        if (!image) return true;
        if (image.complete) return image.naturalWidth > 0;

        if (typeof image.decode === 'function') {
            try {
                await Promise.race([
                    image.decode(),
                    new Promise((resolve) => window.setTimeout(resolve, 3000)),
                ]);
            } catch (_) {
                // A broken or unsupported image must not block printing.
            }
        }

        return image.complete ? image.naturalWidth > 0 : settlePrintImage(image, 3000);
    }

    async function printReport() {
        if (reportPrintInProgress) return;
        reportPrintInProgress = true;

        const letterhead = document.querySelector('.print-letterhead');
        try {
            const imageReady = await waitForPrintImage(letterhead);
            if (letterhead && !imageReady) letterhead.classList.add('print-image-unavailable');
            window.print();
        } finally {
            reportPrintInProgress = false;
        }
    }
</script>
@endpush

@push('styles')
<style>
    .report-content{padding:2rem}.report-header-print{text-align:center;border-bottom:3px double #333;margin-bottom:1rem;padding-bottom:.8rem}.report-header-print h1{font-size:1.2rem;margin:.5rem}.report-header-print h2{font-size:1rem;margin:.35rem}.report-header-print p{margin:.3rem}.print-only{display:none!important}.print-letterhead{max-width:100%;height:auto;max-height:100px;margin:0 auto .4rem}
    .report-context{margin:0 0 1rem;padding:.75rem 1rem;background:#f8fafc;border:1px solid #cbd5e1;border-radius:8px}.report-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:.75rem;margin-bottom:1rem}.report-stat{display:flex;flex-direction:column;gap:.25rem;padding:.85rem 1rem;border:1px solid #dbe2ea;border-radius:10px;background:#fff;box-shadow:0 1px 3px #0f172a12}.report-stat span{font-size:.8rem;color:#475569}.report-stat strong{font-size:1.1rem;color:#0f172a}.asset-pdf-options{display:flex;align-items:center;gap:1rem;flex-wrap:wrap;margin:0 0 1.25rem;padding:1rem;border:1px solid #cbd5e1;border-radius:10px;background:#f8fafc}.asset-pdf-options p{flex-basis:100%;margin:0}.part-picker{display:flex;align-items:center;gap:.5rem;flex-wrap:wrap}.part-picker .form-control{width:auto;min-width:150px}
    .table-wrapper{overflow-x:auto}.data-table{width:100%;border-collapse:collapse;table-layout:auto}.data-table th,.data-table td{border:1px solid #bbb;padding:.45rem;text-align:left;vertical-align:top;overflow-wrap:anywhere}.data-table th{background:#f0f3f6}.data-table .num{text-align:right;white-space:nowrap}.data-table .empty-state{text-align:center;padding:1rem;color:#475569}.report-section-title{margin:1.2rem 0 .5rem;font-size:1rem}.closing-summary{margin-top:.75rem;padding:.7rem 1rem;border:1px solid #94a3b8;background:#f1f5f9;font-weight:500;page-break-inside:avoid}.item-list{padding-left:1rem;margin:0}.item-list li{margin-bottom:.35rem}.financial-table{max-width:900px;margin-inline:auto}
    @media(max-width:700px){.report-content{padding:1rem}.report-actions{flex-wrap:wrap}.report-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.asset-pdf-options{align-items:stretch}.part-picker{width:100%}.part-picker .form-control{flex:1}}
    @media print{
        @page{size:A4 {{ in_array($type,['assets','intangible','borrowing','maintenance'],true)?'landscape':'portrait' }};margin:10mm}
        html,body{width:100%!important;margin:0!important;padding:0!important;background:#fff!important;color:#111!important;-webkit-print-color-adjust:exact;print-color-adjust:exact}
        .no-print,.sidebar,.navbar,.topbar,.app-header,.main-header,.breadcrumb,.breadcrumbs,.app-footer,footer,.tooltip,.toast,.sidebar-overlay{display:none!important;visibility:hidden!important}
        body *{visibility:hidden!important}#printArea,#printArea *{visibility:visible!important}#printArea{position:absolute;left:0;top:0;width:100%!important;padding:0!important;margin:0!important}
        .report-header-print{display:block!important;text-align:center;margin:0 0 6mm;padding:0 0 3mm;border-bottom:2px double #333}.print-only{display:block!important}.print-letterhead{width:auto;max-width:100%;max-height:24mm;object-fit:contain}.print-letterhead.print-image-unavailable{display:none!important}.report-header-print h1{font-size:11pt;margin:2mm}.report-header-print h2{font-size:10pt}.report-context{margin:0 0 4mm;padding:2mm;border:0;border-bottom:1px solid #555;border-radius:0;background:#fff!important}.report-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:2mm;margin:0 0 4mm}.report-stat{box-shadow:none;border:1px solid #777;border-radius:0;padding:2mm;background:#fff!important}.report-stat span{font-size:7pt}.report-stat strong{font-size:9pt}.asset-pdf-options{display:none!important}
        .data-table-container{width:100%!important;max-width:none!important;margin:0!important;padding:0!important;border:0!important;box-shadow:none!important;background:#fff!important}.table-wrapper{width:100%!important;max-width:none!important;overflow:visible!important}.data-table{width:100%!important;max-width:none!important;table-layout:fixed!important;font-size:7pt!important;border-collapse:collapse!important}.data-table th,.data-table td{font-size:7pt!important;padding:2px!important;overflow-wrap:break-word!important;word-break:normal!important}.data-table thead{display:table-header-group}.data-table tr{break-inside:avoid;page-break-inside:avoid}.closing-summary{break-inside:avoid;page-break-inside:avoid;background:#fff!important}.financial-table{max-width:none!important}
    }
body.dark-mode .report-context,
body.dark-mode .asset-pdf-options,
body.dark-mode .closing-summary {
    background: #0f172a !important;
    border-color: #334155 !important;
    color: #e2e8f0 !important;
}
body.dark-mode .report-stat {
    background: #0f172a !important;
    border-color: #334155 !important;
}
body.dark-mode .report-stat span { color: #94a3b8 !important; }
body.dark-mode .report-stat strong { color: #f8fafc !important; }
body.dark-mode .data-table th {
    background: #1e293b !important;
    color: #f8fafc !important;
    border-color: #334155 !important;
}
body.dark-mode .data-table td {
    border-color: #334155 !important;
    color: #e2e8f0 !important;
}
</style>
@endpush

<!doctype html>
<html><head><meta charset="utf-8"><title>{{ $title }}</title>@include('reports.pdf.partials.styles')</head>
<body>
@include('reports.pdf.partials.header')
@if (($assetReportMode ?? 'detail') === 'summary')
    <p class="report-notice"><strong>Ringkasan Inventaris (Bukan Rincian Unit Individual)</strong> &middot; {{ number_format($data['total_units'], 0, ',', '.') }} unit pada {{ number_format($data['total_batches'], 0, ',', '.') }} batch.</p>
    <h2>Ringkasan per Unit, Jenis, dan Kondisi</h2>
    <table class="report">
        <thead><tr><th>Unit</th><th>Jenis Aset</th><th>Kondisi</th><th>Jumlah Unit</th></tr></thead>
        <tbody>@forelse ($data['by_unit_type_condition'] as $row)
            <tr><td class="nw">{{ $row->unit_name ?? 'Tanpa Unit' }}</td><td class="nw">{{ $row->type_name }}</td><td class="nw">{{ $row->condition ?? 'Tidak dicatat' }}</td><td class="num">{{ number_format($row->unit_count, 0, ',', '.') }}</td></tr>
        @empty<tr><td colspan="4" class="empty">Tidak ada aset yang sesuai filter.</td></tr>@endforelse</tbody>
    </table>
    <h2>Rincian per Batch / Model</h2>
    <table class="report">
        <thead><tr><th>Unit</th><th>Jenis</th><th>Nama / Model</th><th>Merek</th><th>Lokasi</th><th>Kondisi</th><th>Jumlah Unit</th><th>Nilai Total</th></tr></thead>
        <tbody>@forelse ($data['batches'] as $row)
            <tr><td class="nw">{{ $row->unit_name ?? 'Tanpa Unit' }}</td><td class="nw">{{ $row->type_name }}</td><td>{{ $row->asset_name }}@if($row->model) / {{ $row->model }}@endif</td><td class="nw">{{ $row->brand ?? '-' }}</td><td>{{ $row->location ?? '-' }}</td><td class="nw">{{ $row->condition ?? 'Tidak dicatat' }}</td><td class="num">{{ number_format($row->unit_count, 0, ',', '.') }}</td><td class="num">{{ $row->price_visible ? 'Rp '.number_format($row->total_value, 0, ',', '.') : 'Terbatas' }}</td></tr>
        @empty<tr><td colspan="8" class="empty">Tidak ada aset yang sesuai filter.</td></tr>@endforelse</tbody>
    </table>
    <div class="closing-summary"><strong>Total unit:</strong> {{ number_format($data['total_units'], 0, ',', '.') }} &middot; <strong>Total batch:</strong> {{ number_format($data['total_batches'], 0, ',', '.') }} &middot; <strong>Nilai perolehan:</strong> {{ $data['has_masked_value'] ? 'Sebagian informasi dibatasi' : 'Rp '.number_format((float)$data['total_value'], 0, ',', '.') }}</div>
@else
    <p class="report-notice">Rincian Unit Individual &middot; Bagian {{ $assetPart ?? 1 }} dari {{ $assetPartCount ?? 1 }} &middot; Maksimal 500 unit per dokumen. Total hasil filter: {{ number_format($assetTotalUnits ?? $data->count(), 0, ',', '.') }} unit.</p>
    <table class="report">
        <thead><tr><th>No</th><th>ID Aset</th><th>No. Seri</th><th>Nama Aset / Model</th><th>Jenis</th><th>Merek</th><th>Unit</th><th>Lokasi</th><th>Kondisi</th><th>Status</th><th>Nilai per Unit</th></tr></thead>
        <tbody>@forelse ($data as $i => $asset)
            <tr><td class="ctr">{{ $i + 1 + (($assetPart ?? 1) - 1) * 500 }}</td><td class="nw">{{ $asset->asset_id }}</td><td class="nw">{{ $asset->serial_number ?? 'Terbatas' }}</td><td>{{ $asset->batch?->name ?? '-' }}</td><td class="nw">{{ $asset->batch?->assetType?->name ?? '-' }}</td><td class="nw">{{ $asset->batch?->brand ?? '-' }}</td><td class="nw">{{ $asset->unit?->name ?? '-' }}</td><td>{{ $asset->location ?? '-' }}</td><td class="nw">{{ $asset->condition ?? '-' }}</td><td class="nw">{{ $asset->status ?? '-' }}</td><td class="num">{{ $asset->batch?->price === null ? 'Terbatas' : 'Rp '.number_format((float)$asset->batch->price, 0, ',', '.') }}</td></tr>
        @empty<tr><td colspan="11" class="empty">Tidak ada aset yang sesuai filter.</td></tr>@endforelse</tbody>
    </table>
    <div class="closing-summary"><strong>Jumlah unit pada bagian ini:</strong> {{ number_format($data->count(), 0, ',', '.') }} &middot; <strong>Total nilai bagian:</strong> {{ $data->contains(fn ($asset) => $asset->batch?->price === null) ? 'Sebagian informasi dibatasi' : 'Rp '.number_format((float)$data->sum(fn ($asset) => $asset->batch?->price ?? 0), 0, ',', '.') }}</div>
@endif
@include('reports.pdf.partials.signatures')
</body></html>
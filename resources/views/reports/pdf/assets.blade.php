<!doctype html><html><head><meta charset="utf-8"><title>{{ $title }}</title>@include('reports.pdf.partials.styles')</head><body>
@include('reports.pdf.partials.header')
@php($masked = $data->contains(fn ($asset) => $asset->batch?->price === null))
@php($total = $data->sum(fn ($asset) => $asset->batch?->price ?? 0))
<table class="report"><thead><tr><th>No</th><th>ID Aset</th><th>Nama</th><th>Jenis</th><th>Merek</th><th>Unit</th><th>Lokasi</th><th>Kondisi</th><th>Status</th><th>Nilai per unit</th></tr></thead><tbody>
@foreach ($data as $i => $asset)<tr><td>{{ $i+1 }}</td><td>{{ $asset->asset_id }}</td><td>{{ $asset->batch?->name ?? '-' }}</td><td>{{ $asset->batch?->assetType?->name ?? '-' }}</td><td>{{ $asset->batch?->brand ?? '-' }}</td><td>{{ $asset->unit?->name ?? '-' }}</td><td>{{ $asset->location ?? '-' }}</td><td>{{ $asset->condition ?? '-' }}</td><td>{{ $asset->status ?? '-' }}</td><td>{{ $asset->batch?->price === null ? 'Terbatas' : 'Rp '.number_format((float)$asset->batch->price,0,',','.') }}</td></tr>@endforeach
</tbody><tfoot><tr class="total"><td colspan="9">{{ $data->count() }} aset · Total nilai perolehan inventaris</td><td>{{ $masked ? 'Sebagian informasi dibatasi' : 'Rp '.number_format((float)$total,0,',','.') }}</td></tr></tfoot></table>
@include('reports.pdf.partials.signatures')</body></html>

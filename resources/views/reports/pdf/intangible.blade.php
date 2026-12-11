<!doctype html><html><head><meta charset="utf-8"><title>{{ $title }}</title>@include('reports.pdf.partials.styles')</head><body>
@include('reports.pdf.partials.header')
<table class="report">
<colgroup><col style="width:9%"><col style="width:17%"><col style="width:10%"><col style="width:10%"><col style="width:10%"><col style="width:10%"><col style="width:8%"><col style="width:8%"><col style="width:8%"><col style="width:5%"><col style="width:5%"></colgroup>
<thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Vendor</th><th>Unit</th><th>PIC</th><th>Aktivasi</th><th>Lisensi</th><th>Kedaluwarsa</th><th>Status</th><th>Indikator</th></tr></thead>
<tbody>@forelse ($data as $asset)<tr><td>{{ $asset['asset_code'] }}</td><td>{{ $asset['name'] }}</td><td>{{ $asset['category'] }}</td><td>{{ $asset['vendor'] }}</td><td>{{ $asset['unit_name'] ?? '-' }}</td><td>{{ $asset['pic_name'] ?? '-' }}</td><td>{{ $asset['activation_date']?->format('d/m/Y') ?? '-' }}</td><td>{{ $asset['license_type'] }}</td><td>{{ $asset['expiry_date']?->format('d/m/Y') ?? '-' }}</td><td>{{ $asset['status'] }}</td><td>{{ $asset['expiry_indicator'] }}</td></tr>@empty<tr><td colspan="11" class="empty">Tidak ada aset non-fisik yang sesuai filter.</td></tr>@endforelse</tbody>
</table>
<div class="closing-summary"><strong>Total aset non-fisik:</strong> {{ number_format($data->count(), 0, ',', '.') }}</div>
@include('reports.pdf.partials.signatures')
</body></html>

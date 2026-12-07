<!doctype html><html><head><meta charset="utf-8"><title>{{ $title }}</title>@include('reports.pdf.partials.styles')</head><body>
@include('reports.pdf.partials.header')
<table class="report"><thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Vendor</th><th>Unit</th><th>PIC</th><th>Aktivasi</th><th>Lisensi</th><th>Kedaluwarsa</th><th>Status tersimpan</th><th>Indikator</th></tr></thead><tbody>
@foreach ($data as $asset)<tr><td>{{ $asset['asset_code'] }}</td><td>{{ $asset['name'] }}</td><td>{{ $asset['category'] }}</td><td>{{ $asset['vendor'] }}</td><td>{{ $asset['unit_name'] ?? '-' }}</td><td>{{ $asset['pic_name'] ?? '-' }}</td><td>{{ $asset['activation_date']?->format('d/m/Y') ?? '-' }}</td><td>{{ $asset['license_type'] }}</td><td>{{ $asset['expiry_date']?->format('d/m/Y') ?? '-' }}</td><td>{{ $asset['status'] }}</td><td>{{ $asset['expiry_indicator'] }}</td></tr>@endforeach
</tbody><tfoot><tr class="total"><td colspan="11">Total aset non-fisik: {{ $data->count() }}</td></tr></tfoot></table>
@include('reports.pdf.partials.signatures')</body></html>

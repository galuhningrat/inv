<!doctype html><html><head><meta charset="utf-8"><title>{{ $title }}</title>@include('reports.pdf.partials.styles')</head><body>
@include('reports.pdf.partials.header')
<table class="report"><thead><tr><th>Unit</th><th>Jumlah Tiket</th><th>Biaya Aktual (Rp)</th></tr></thead><tbody>@foreach ($data['rows'] as $row)<tr><td>{{ $row->unit_name ?? 'Tanpa Unit' }}</td><td>{{ $row->record_count }}</td><td>Rp {{ number_format((float)$row->total_cost,0,',','.') }}</td></tr>@endforeach</tbody><tfoot><tr class="total"><td>Total</td><td>{{ $data['total_records'] }}</td><td>Rp {{ number_format((float)$data['total_cost'],0,',','.') }}</td></tr></tfoot></table>
@include('reports.pdf.partials.signatures')</body></html>

<!doctype html><html><head><meta charset="utf-8"><title>{{ $title }}</title>@include('reports.pdf.partials.styles')</head><body>
@include('reports.pdf.partials.header')
<table class="report">
<colgroup><col style="width:42%"><col style="width:24%"><col style="width:34%"></colgroup>
<thead><tr><th>Unit</th><th class="num">Jumlah Tiket</th><th class="num">Biaya Aktual (Rp)</th></tr></thead>
<tbody>@forelse ($data['rows'] as $row)<tr><td>{{ $row->unit_name ?? 'Tanpa Unit' }}</td><td class="num">{{ number_format($row->record_count,0,',','.') }}</td><td class="num">Rp {{ number_format((float)$row->total_cost,0,',','.') }}</td></tr>@empty<tr><td colspan="3" class="empty">Tidak ada biaya pemeliharaan pada cakupan ini.</td></tr>@endforelse</tbody>
</table>
<div class="closing-summary"><strong>Total tiket:</strong> {{ number_format($data['total_records'],0,',','.') }} · <strong>Total biaya aktual:</strong> Rp {{ number_format((float)$data['total_cost'],0,',','.') }}</div>
@include('reports.pdf.partials.signatures')
</body></html>

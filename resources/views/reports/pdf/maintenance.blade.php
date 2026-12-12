<!doctype html><html><head><meta charset="utf-8"><title>{{ $title }}</title>@include('reports.pdf.partials.styles')</head><body>
@include('reports.pdf.partials.header')
<table class="report maintenance-report">
<colgroup><col style="width:5%"><col style="width:9%"><col style="width:6%"><col style="width:5%"><col style="width:6%"><col style="width:23%"><col style="width:7%"><col style="width:8%"><col style="width:6%"><col style="width:11%"><col style="width:8%"><col style="width:6%"></colgroup>
<thead><tr><th>ID</th><th>Aset</th><th>Unit</th><th>Jenis</th><th>Tanggal</th><th>Masalah / Pekerjaan</th><th>Biaya Aktual</th><th>Pelaksana</th><th>Status</th><th>Rekomendasi</th><th>Keputusan dan Catatan</th><th>Kondisi Akhir</th></tr></thead>
<tbody>@forelse ($data as $maintenance) @php($incident = $maintenance->incident) @php($performerLabel = \App\Support\MaintenancePerformerLabel::normalize($incident?->technician_type))
<tr><td>{{ $maintenance->maintenance_id }}</td><td>{{ $maintenance->asset?->batch?->name ?? $maintenance->asset?->name ?? '-' }}</td><td>{{ $maintenance->asset?->unit?->name ?? '-' }}</td><td>{{ $maintenance->type }}</td><td>{{ $maintenance->maintenance_date?->format('d/m/Y') ?? '-' }}</td>
<td>{{ $maintenance->description }}@if($incident)<br><small><strong>Kronologi:</strong> {{ $incident->chronology }}@if($incident->emergency_actions)<br><strong>Tindakan darurat:</strong> {{ $incident->emergency_actions }}@endif</small>@endif</td>
<td class="num">Rp {{ number_format((float)$maintenance->cost,0,',','.') }}</td><td>{{ $performerLabel }}<br>{{ $incident?->vendor_name ?? $incident?->technician_name ?? $maintenance->technician ?? '-' }}</td><td>{{ $maintenance->status }}</td>
<td>{{ $incident?->recommendation ?? '-' }}</td><td>{{ $incident?->rector_decision ?? 'Belum diputuskan' }}@if($incident?->rector_notes)<br><small>{{ $incident->rector_notes }}</small>@endif</td><td>{{ $maintenance->completion_condition ?? '-' }}</td></tr>
@empty<tr><td colspan="12" class="empty">Tidak ada catatan pemeliharaan yang sesuai filter.</td></tr>@endforelse</tbody>
</table>
<div class="closing-summary"><strong>Total record:</strong> {{ number_format($data->count(), 0, ',', '.') }} · <strong>Total biaya aktual (sumber: maintenances.cost):</strong> Rp {{ number_format((float)$data->sum('cost'),0,',','.') }}</div>
@include('reports.pdf.partials.signatures')
</body></html>

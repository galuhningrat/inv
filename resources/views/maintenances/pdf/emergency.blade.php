<!doctype html><html><head><meta charset="utf-8"><style>
@page{margin:22mm 18mm}body{font-family:DejaVu Sans,Arial,sans-serif;font-size:9.5pt;color:#172033}.letterhead{width:100%;height:105px;object-fit:contain;margin-bottom:15px}.title{text-align:center;font-size:14pt;text-decoration:underline;margin:12px 0 18px}table{width:100%;border-collapse:collapse;margin:9px 0}td,th{border:1px solid #555;padding:5px;vertical-align:top}.label{width:28%;font-weight:bold}.sign{margin-top:30px;width:100%;text-align:center}.sign td{border:0;width:33%;height:85px}.page-break{page-break-before:always}
</style></head><body>
<img class="letterhead" src="{{ $letterhead }}">
<div class="title">LAPORAN INSIDEN DAN REKOMENDASI EMERGENCY</div>
<p>Nomor laporan: <b>{{ $maintenance->maintenance_id }}</b> · Tanggal laporan: {{ $maintenance->incident->report_submitted_at?->format('d/m/Y H:i') }}</p>
<table><tbody>
<tr><td class="label">Aset</td><td>{{ $maintenance->asset->name ?? '-' }} ({{ $maintenance->asset->asset_id }})</td></tr>
<tr><td class="label">Unit / Lokasi</td><td>{{ $maintenance->asset->unit?->name ?? '-' }} / {{ $maintenance->incident->location }}</td></tr>
<tr><td class="label">Pelapor / Deteksi</td><td>{{ $maintenance->recorder?->name ?? '-' }} / {{ $maintenance->incident->detected_at?->format('d/m/Y H:i') }}</td></tr>
<tr><td class="label">Kondisi / Urgensi</td><td>{{ $maintenance->incident->incident_condition ?? '-' }} / {{ $maintenance->incident->urgency }}</td></tr>
<tr><td class="label">Kronologi</td><td>{{ $maintenance->incident->chronology }}</td></tr>
<tr><td class="label">Dampak operasional</td><td>{{ $maintenance->incident->operational_impact ?? '-' }}</td></tr>
<tr><td class="label">Tindakan darurat</td><td>{{ $maintenance->incident->emergency_actions ?? '-' }}</td></tr>
<tr><td class="label">Pelaksana</td><td>{{ $maintenance->incident->technician?->name ?? $maintenance->incident->technician_name ?? $maintenance->incident->vendor_name ?? '-' }} ({{ $maintenance->incident->technician_type ?? '-' }}) · {{ $maintenance->incident->technician_contact ?? $maintenance->incident->vendor_contact }}</td></tr>
<tr><td class="label">Uraian perbaikan</td><td>{{ $maintenance->completion_notes ?? $maintenance->description }}</td></tr>
<tr><td class="label">Kondisi akhir</td><td>{{ $maintenance->completion_condition ?? '-' }}</td></tr>
</tbody></table>
<table><thead><tr><th>Kategori</th><th>Uraian</th><th>Jumlah</th><th>Subtotal</th></tr></thead><tbody>
@forelse($maintenance->costItems as $item)<tr><td>{{ $item->category }}</td><td>{{ $item->description }}</td><td>{{ $item->quantity }}</td><td>Rp {{ number_format($item->subtotal,0,',','.') }}</td></tr>@empty<tr><td colspan="4">Tidak ada rincian biaya.</td></tr>@endforelse
<tr><th colspan="3">TOTAL BIAYA</th><th>Rp {{ number_format($maintenance->cost,0,',','.') }}</th></tr></tbody></table>
<table><tbody><tr><td class="label">Rekomendasi Sarpras</td><td>{{ $maintenance->incident->recommendation }}</td></tr><tr><td class="label">Keputusan Ketua STTI</td><td>{{ $maintenance->incident->rector_decision }} · {{ $maintenance->incident->rector_notes }}</td></tr><tr><td class="label">Tanggal keputusan</td><td>{{ $maintenance->incident->rector_decided_at?->format('d/m/Y H:i') }}</td></tr></tbody></table>
@if($maintenance->attachments->isNotEmpty())<p><b>Lampiran pendukung:</b> @foreach($maintenance->attachments as $attachment){{ $attachment->category }} — {{ $attachment->original_name }}@if(!$loop->last); @endif @endforeach</p>@endif
<table class="sign"><tr><td>Teknisi / Vendor<br><br><br><u>{{ $maintenance->incident->technician?->name ?? $maintenance->incident->technician_name ?? $maintenance->incident->vendor_name ?? '________________' }}</u></td><td>Koordinator Sarpras<br><br><br><u>{{ $maintenance->incident->emergencyActivator?->name ?? '________________' }}</u></td><td>Ketua STTI / Rektor<br><br><br><u>{{ $maintenance->incident->rector?->name ?? '________________' }}</u></td></tr></table>
</body></html>

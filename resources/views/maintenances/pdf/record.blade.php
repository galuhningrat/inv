<!doctype html><html><head><meta charset="utf-8"><style>
@page{margin:22mm 18mm}body{font-family:DejaVu Sans,Arial,sans-serif;font-size:10pt;color:#172033}.letterhead{width:100%;height:105px;object-fit:contain;margin-bottom:15px}.title{text-align:center;font-size:14pt;text-decoration:underline;margin:12px 0 18px}table{width:100%;border-collapse:collapse;margin:10px 0}td,th{border:1px solid #555;padding:6px;vertical-align:top}.label{width:27%;font-weight:bold}.sign{margin-top:38px;width:100%;text-align:center}.sign td{border:0;width:50%;height:85px}.muted{color:#555}
</style></head><body>
<img class="letterhead" src="{{ $letterhead }}">
<div class="title">BERITA ACARA PEMELIHARAAN ASET</div>
<p>Nomor tiket: <b>{{ $maintenance->maintenance_id }}</b></p>
<table><tbody>
<tr><td class="label">Nama / ID Aset</td><td>{{ $maintenance->asset->name ?? '-' }} / {{ $maintenance->asset->asset_id }}</td></tr>
<tr><td class="label">Jenis / Tanggal</td><td>{{ $maintenance->type }} / {{ $maintenance->maintenance_date?->format('d/m/Y') }}</td></tr>
<tr><td class="label">Unit / Lokasi</td><td>{{ $maintenance->asset->unit?->name ?? '-' }} / {{ $maintenance->asset->location_detail ?? $maintenance->asset->location ?? '-' }}</td></tr>
<tr><td class="label">Uraian</td><td>{{ $maintenance->description }}</td></tr>
<tr><td class="label">Pelaksana</td><td>{{ $maintenance->technician }}</td></tr>
<tr><td class="label">Catatan penyelesaian</td><td>{{ $maintenance->completion_notes ?? '-' }}</td></tr>
<tr><td class="label">Kondisi akhir</td><td>{{ $maintenance->completion_condition ?? '-' }}</td></tr>
</tbody></table>
<table><thead><tr><th>Kategori</th><th>Uraian</th><th>Qty</th><th>Harga satuan</th><th>Subtotal</th></tr></thead><tbody>
@forelse($maintenance->costItems as $item)<tr><td>{{ $item->category }}</td><td>{{ $item->description }}</td><td>{{ $item->quantity }}</td><td>Rp {{ number_format($item->unit_price,0,',','.') }}</td><td>Rp {{ number_format($item->subtotal,0,',','.') }}</td></tr>@empty<tr><td colspan="5" class="muted">Tidak ada rincian biaya.</td></tr>@endforelse
<tr><th colspan="4">TOTAL</th><th>Rp {{ number_format($maintenance->cost,0,',','.') }}</th></tr></tbody></table>
@if($maintenance->attachments->isNotEmpty())<p><b>Lampiran pendukung:</b> @foreach($maintenance->attachments as $attachment){{ $attachment->category }} — {{ $attachment->original_name }}@if(!$loop->last); @endif @endforeach</p>@endif
<table class="sign"><tr><td>Teknisi / Vendor<br><br><br><u>{{ $maintenance->incident?->technician?->name ?? $maintenance->incident?->technician_name ?? $maintenance->incident?->vendor_name ?? $maintenance->technician }}</u></td><td>Bagian Sarpras<br><br><br><u>{{ $maintenance->verifier?->level === 'Sarpras' ? $maintenance->verifier->name : '____________________' }}</u></td></tr></table>
</body></html>

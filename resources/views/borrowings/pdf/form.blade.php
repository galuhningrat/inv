<!doctype html><html><head><meta charset="utf-8"><style>@page{margin:4mm 14mm 10mm}body{font-family:Arial,sans-serif;font-size:10pt;color:#111;margin:0;padding:0}img.kop{display:block;width:100%;height:auto;margin:-3mm 0 4mm 0}h2{text-align:center;font-size:13.5pt;margin:4mm 0}h3{font-size:10.5pt;margin:4.5mm 0 2mm}table{width:100%;border-collapse:collapse}td,th{border:1px solid #222;padding:5.5px 6px}th{text-align:center;background:#f3f4f6}td.label{width:29%;font-weight:bold}.sign{page-break-inside:avoid;margin-top:8mm}.sign td{text-align:center;vertical-align:bottom;padding:6px 8px}.sig-box{height:18mm;text-align:center;vertical-align:middle}.sig-box img{max-height:16mm;max-width:48mm}.small{font-size:9pt}</style></head><body>
@php
    $resolveSigBase64 = static function ($user) {
        if (! $user || empty($user->signature_path)) return null;
        $fullPath = public_path('storage/' . ltrim($user->signature_path, '/'));
        if (! is_file($fullPath)) return null;
        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION)) ?: 'png';
        return 'data:image/' . ($ext === 'jpg' ? 'jpeg' : $ext) . ';base64,' . base64_encode(file_get_contents($fullPath));
    };

    $requesterUser = $borrowing->borrowerUser ?? \App\Models\User::where('name', $borrowing->borrower_name)->first();
    $ownerUnitId = $borrowing->owner_unit_id ?? $borrowing->items->pluck('owner_unit_id')->filter()->first();
    $ownerApproverUser = $borrowing->kalabApprovedBy
        ?? ($ownerUnitId ? \App\Models\User::where('unit_id', $ownerUnitId)->whereIn('level', ['Kalab', 'Aslab'])->whereNotNull('signature_path')->first() : null)
        ?? ($ownerUnitId ? \App\Models\User::where('unit_id', $ownerUnitId)->whereIn('level', ['Kalab', 'Aslab'])->first() : null)
        ?? \App\Models\User::where('level', 'Sarpras')->whereNotNull('signature_path')->first();

    $requesterLabel = $borrowing->organization_name ?? $borrowing->requesterUnit?->name ?? '-';
    $ownerUnitLabel = $borrowing->owner_unit_snapshot
        ?? ($borrowing->items->pluck('owner_unit_snapshot')->filter()->unique()->implode(', ') ?: 'Sarana dan Prasarana');

    $reqSigData = $resolveSigBase64($requesterUser);
    $ownerSigData = $resolveSigBase64($ownerApproverUser);
@endphp
<img class="kop" src="{{ $kop }}"><h2>FORMULIR PERMOHONAN PEMINJAMAN ASET</h2>
<h3>A. DATA PEMOHON &amp; KEGIATAN</h3><table>@foreach([['Unit / Organisasi Pemohon',$requesterLabel],['Unit Pemilik / Pengampu',$ownerUnitLabel],['Nama Peminjam',$borrowing->borrower_name.' ('.$borrowing->borrower_role.')'],['No. HP / WhatsApp',$borrowing->borrower_phone],['Keperluan / Kegiatan',$borrowing->purpose],['Lokasi Penggunaan',$borrowing->usage_location],['Tanggal Pinjam',$borrowing->borrow_date?->format('d/m/Y')],['Tanggal Kembali',$borrowing->return_date?->format('d/m/Y')]] as [$label,$value])<tr><td class="label">{{ $label }}</td><td style="width:4%;text-align:center">:</td><td>{{ $value }}</td></tr>@endforeach</table>
<h3>B. DAFTAR OBJEK / ASET YANG DIPINJAM</h3><table><thead><tr><th>No</th><th>Nama Aset / Ruangan</th><th>Kode</th><th>Unit Pemilik</th><th>Jumlah</th><th>Satuan</th><th>Keterangan</th></tr></thead><tbody>@foreach($borrowing->items as $i=>$item)<tr><td style="text-align:center">{{ $i+1 }}</td><td>{{ $item->asset_name_snapshot ?? $item->asset?->batch?->name }}</td><td>{{ $item->asset_code_snapshot ?? $item->asset?->asset_id }}</td><td>{{ $item->owner_unit_snapshot ?? $ownerUnitLabel }}</td><td style="text-align:center">1</td><td style="text-align:center">{{ $item->unit }}</td><td>{{ $item->item_note }}</td></tr>@endforeach</tbody></table>
<table class="sign"><tr><th style="width:50%">Pemohon</th><th style="width:50%">Mengetahui / Unit Pemilik</th></tr><tr><td><div class="sig-box">@if($reqSigData)<img src="{{ $reqSigData }}" alt="TTD Pemohon">@endif</div>( <strong>{{ $borrowing->borrower_name }}</strong> )<br><i>{{ $requesterLabel }}</i></td><td><div class="sig-box">@if($ownerSigData)<img src="{{ $ownerSigData }}" alt="TTD Unit Pemilik">@endif</div>( <strong>{{ $ownerApproverUser?->name ?? '_________________________' }}</strong> )<br><i>{{ $ownerUnitLabel }}</i></td></tr></table>
<p class="small" style="margin-top:6mm">Nomor Formulir: {{ $borrowing->borrowing_id }}</p></body></html>
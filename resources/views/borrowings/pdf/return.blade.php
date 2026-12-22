<!doctype html><html><head><meta charset="utf-8"><style>@page{margin:4mm 13mm 7mm}body{font-family:Arial,sans-serif;font-size:8.6pt;color:#111;line-height:1.2;margin:0;padding:0}img.kop{display:block;width:100%;height:auto;margin:-3mm 0 2.5mm 0}h2{text-align:center;font-size:12pt;margin:2mm 0}h3{font-size:9.4pt;margin:2.8mm 0 1.4mm}p{margin:1.4mm 0}table{width:100%;border-collapse:collapse}td,th{border:1px solid #222;padding:3px 5px}th{text-align:center;background:#f3f4f6}.label{width:25%;font-weight:bold}.chk{display:inline-block;width:8px;height:8px;border:1px solid #222;text-align:center;line-height:8px;font-size:7pt;font-weight:bold;margin-right:2px}.sign{page-break-inside:avoid;margin-top:2.5mm}.sign td{text-align:center;vertical-align:bottom;padding:3px 6px}.sig-box{height:12mm;text-align:center;vertical-align:middle}.sig-box img{max-height:11mm;max-width:42mm}.small{font-size:7.8pt}</style></head><body>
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
@php
    $lastReturn = $borrowing->returns->last();
    $returnOfficer = $lastReturn?->receivedBy ?? $ownerApproverUser;
    $returnSigData = $resolveSigBase64($returnOfficer);
    $isGoodReturn = $lastReturn?->overall_status === 'Baik dan Lengkap';
    $compNo = $borrowing->compensation_required === false || ($lastReturn && $isGoodReturn && $borrowing->compensation_required === null);
    $sancNo = $borrowing->academic_sanction_required === false || ($lastReturn && $isGoodReturn && $borrowing->academic_sanction_required === null);
    $guarYes = $borrowing->guarantee_returned === true || ($lastReturn && $isGoodReturn && $borrowing->guarantee_returned === null);
@endphp
<img class="kop" src="{{ $kop }}"><h2>BERITA ACARA PENGEMBALIAN ASET</h2><p>Pada hari ini, telah dilaksanakan pengembalian aset/fasilitas kampus dari <strong>{{ $requesterLabel }}</strong> kepada <strong>{{ $ownerUnitLabel }}</strong> dengan rincian sebagai berikut:</p>
<h3>A. DATA PENGEMBALIAN</h3><table>@foreach([['No. Formulir Peminjaman',$borrowing->borrowing_id],['No. BA Serah Terima',$borrowing->borrowing_id.'-ST'],['Unit / Organisasi Pemohon',$requesterLabel],['Unit Pemilik / Pengampu',$ownerUnitLabel],['Nama Penanggung Jawab',$borrowing->borrower_name],['Tanggal Peminjaman',$borrowing->borrow_date?->format('d/m/Y')],['Tanggal Pengembalian',$lastReturn?->returned_at?->format('d/m/Y') ?? '-']] as [$label,$value])<tr><td class="label">{{ $label }}</td><td style="width:4%;text-align:center">:</td><td>{{ $value ?? '' }}</td></tr>@endforeach</table>
<h3>B. DAFTAR OBJEK / ASET YANG DIKEMBALIKAN</h3><table><thead><tr><th>No</th><th>Nama Aset / Ruangan</th><th>Kode</th><th>Jml Pinjam</th><th>Jml Kembali</th><th>Kondisi Awal</th><th>Kondisi Kembali</th><th>Keterangan</th></tr></thead><tbody>@foreach($borrowing->items as $i=>$item)@php($returnItem=$borrowing->returns->flatMap->items->where('borrowing_item_id',$item->id)->last())<tr><td style="text-align:center">{{ $i+1 }}</td><td>{{ $item->asset_name_snapshot }}</td><td>{{ $item->asset_code_snapshot }}</td><td style="text-align:center">{{ $item->handed_over_quantity ?: 1 }}</td><td style="text-align:center">{{ $item->returned_quantity }}</td><td style="text-align:center">{{ $item->handover_condition ?? 'B' }}</td><td style="text-align:center">{{ $returnItem?->condition ?? '-' }}</td><td>{{ $returnItem?->notes }}</td></tr>@endforeach</tbody></table><p class="small"><i>Kondisi: B = Baik &nbsp; | &nbsp; RR = Rusak Ringan &nbsp; | &nbsp; RB = Rusak Berat</i></p>
<h3>C. STATUS PENGEMBALIAN</h3><table><tr><td class="label">Status Pengembalian</td><td style="width:4%;text-align:center">:</td><td><span class="chk">{{ $isGoodReturn ? 'V' : '' }}</span> Baik dan Lengkap &nbsp;&nbsp; <span class="chk">{{ $lastReturn?->overall_status==='Terdapat Kerusakan' ? 'V' : '' }}</span> Terdapat Kerusakan &nbsp;&nbsp; <span class="chk">{{ $lastReturn?->overall_status==='Terdapat Kehilangan' ? 'V' : '' }}</span> Terdapat Kehilangan</td></tr><tr><td class="label">Catatan Kondisi</td><td style="text-align:center">:</td><td>{{ $lastReturn?->condition_notes ?? '-' }}</td></tr></table>
<h3>D. TINDAK LANJUT</h3><table>
<tr><td class="label">Dikenakan Ganti Rugi</td><td style="width:4%;text-align:center">:</td><td><span class="chk">{{ $borrowing->compensation_required===true ? 'V' : '' }}</span> Ya &nbsp;&nbsp; <span class="chk">{{ $compNo ? 'V' : '' }}</span> Tidak &nbsp; (Nilai: Rp {{ number_format((float)$borrowing->compensation_amount,0,',','.') }})</td></tr>
<tr><td class="label">Sanksi Akademik</td><td style="text-align:center">:</td><td><span class="chk">{{ $borrowing->academic_sanction_required===true ? 'V' : '' }}</span> Dikenakan &nbsp;&nbsp; <span class="chk">{{ $sancNo ? 'V' : '' }}</span> Tidak Dikenakan @if($borrowing->academic_sanction_notes) ({{ $borrowing->academic_sanction_notes }}) @endif</td></tr>
<tr><td class="label">Jaminan Dikembalikan</td><td style="text-align:center">:</td><td><span class="chk">{{ $guarYes ? 'V' : '' }}</span> Ya &nbsp;&nbsp; <span class="chk">{{ $borrowing->guarantee_returned===false ? 'V' : '' }}</span> Tidak</td></tr>
</table>
<p>Demikian Berita Acara Pengembalian ini dibuat dengan sebenarnya dan ditandatangani oleh kedua pihak.</p>
<table class="sign"><tr><th style="width:50%">Yang Mengembalikan</th><th style="width:50%">Mengetahui / Penerima</th></tr><tr><td><div class="sig-box">@if($reqSigData)<img src="{{ $reqSigData }}" alt="TTD Pengembali">@endif</div>( <strong>{{ $borrowing->borrower_name }}</strong> )<br><i>Peminjam &middot; {{ $requesterLabel }}</i></td><td><div class="sig-box">@if($returnSigData)<img src="{{ $returnSigData }}" alt="TTD Penerima">@endif</div>( <strong>{{ $returnOfficer?->name ?? '_________________________' }}</strong> )<br><i>{{ $ownerUnitLabel }}</i></td></tr></table></body></html>
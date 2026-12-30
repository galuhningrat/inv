<!doctype html><html><head><meta charset="utf-8"><style>@page{margin:4mm 14mm 7mm}body{font-family:Arial,sans-serif;font-size:9.5pt;line-height:1.25;color:#111;margin:0;padding:0}img.kop{display:block;width:100%;height:auto;margin:-2mm 0 2.5mm 0}h2{text-align:center;font-size:12.5pt;margin:2.5mm 0}h3{font-size:9.8pt;margin:3mm 0 1.5mm}p{margin:2mm 0}ol{margin:1.5mm 0 2.5mm;padding-left:18px}ol li{margin-bottom:1.5px;line-height:1.24}table{width:100%;border-collapse:collapse}td,th{border:1px solid #222;padding:3.5px 6px;font-size:9pt}th{text-align:center;background:#f3f4f6}.label{width:28%;font-weight:bold}.sign{page-break-inside:avoid;margin-top:4mm}.sign td{text-align:center;vertical-align:bottom;padding:4px 8px}.sig-box{height:13mm;text-align:center;vertical-align:middle}.sig-box img{max-height:12mm;max-width:44mm}.small{font-size:8.5pt;margin:1.5mm 0}</style></head><body>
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
    $handoverOfficer = $borrowing->handedOverBy ?? $ownerApproverUser;
    $handoverSigData = $resolveSigBase64($handoverOfficer);
@endphp
<img class="kop" src="{{ $kop }}"><h2>BERITA ACARA SERAH TERIMA ASET</h2><p>Pada hari ini, telah dilaksanakan serah terima aset/fasilitas kampus dari <strong>{{ $ownerUnitLabel }}</strong> kepada <strong>{{ $requesterLabel }}</strong> dengan rincian sebagai berikut:</p>
<h3>A. DATA PEMINJAMAN</h3><table>@foreach([['No. Formulir Peminjaman',$borrowing->borrowing_id],['Unit / Organisasi Pemohon',$requesterLabel],['Unit Pemilik / Pengampu',$ownerUnitLabel],['Nama Penanggung Jawab',$borrowing->borrower_name],['Tanggal Serah Terima',$borrowing->handed_over_at?->format('d/m/Y') ?? '-'],['Tanggal Wajib Kembali',$borrowing->return_date?->format('d/m/Y')],['Lokasi Penggunaan',$borrowing->usage_location]] as [$label,$value])<tr><td class="label">{{ $label }}</td><td style="width:4%;text-align:center">:</td><td>{{ $value ?? '' }}</td></tr>@endforeach</table>
<h3>B. DAFTAR OBJEK / ASET YANG DISERAHTERIMAKAN</h3><table><thead><tr><th>No</th><th>Nama Aset / Ruangan</th><th>Kode</th><th>Jumlah</th><th>Satuan</th><th>Kondisi</th><th>Keterangan</th></tr></thead><tbody>@foreach($borrowing->items as $i=>$item)<tr><td style="text-align:center">{{ $i+1 }}</td><td>{{ $item->asset_name_snapshot }}</td><td>{{ $item->asset_code_snapshot }}</td><td style="text-align:center">{{ $item->handed_over_quantity ?: 1 }}</td><td style="text-align:center">{{ $item->unit }}</td><td style="text-align:center">{{ $item->handover_condition ?? 'B' }}</td><td>{{ $item->handover_note ?? $item->item_note }}</td></tr>@endforeach</tbody></table><p class="small"><i>Kondisi: B = Baik &nbsp; | &nbsp; RR = Rusak Ringan &nbsp; | &nbsp; RB = Rusak Berat</i></p>
<h3>C. KETENTUAN PEMINJAMAN</h3><p>Dalam serah terima ini, kedua pihak telah menyepakati ketentuan sebagai berikut:</p><ol><li>Peminjam wajib menjaga dan merawat aset/fasilitas selama masa peminjaman.</li><li>Aset hanya boleh digunakan untuk kepentingan kegiatan resmi kampus, bukan kepentingan pribadi atau komersial.</li><li>Peminjam wajib mengembalikan aset pada tanggal yang telah disepakati.</li><li>Apabila aset mengalami kerusakan atau kehilangan, peminjam wajib bertanggung jawab sesuai ketentuan yang berlaku di STTI Cirebon.</li></ol><p>Demikian Berita Acara Serah Terima ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.</p>
<table class="sign"><tr><th style="width:50%">Yang Menerima</th><th style="width:50%">Yang Menyerahkan</th></tr><tr><td><div class="sig-box">@if($reqSigData)<img src="{{ $reqSigData }}" alt="TTD Penerima">@endif</div>( <strong>{{ $borrowing->borrower_name }}</strong> )<br><i>Peminjam &middot; {{ $requesterLabel }}</i></td><td><div class="sig-box">@if($handoverSigData)<img src="{{ $handoverSigData }}" alt="TTD Penyerah">@endif</div>( <strong>{{ $handoverOfficer?->name ?? '_________________________' }}</strong> )<br><i>{{ $ownerUnitLabel }}</i></td></tr></table></body></html>
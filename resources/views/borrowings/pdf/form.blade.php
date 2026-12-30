@if ($borrowing->borrowing_category === 'ruangan')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Permohonan Penggunaan Ruangan Laboratorium - {{ $borrowing->borrowing_id }}</title>
    <style>
        @page { margin: 8mm 14mm 10mm; }
        body { font-family: "Times New Roman", DejaVu Serif, serif; font-size: 10.5pt; line-height: 1.32; color: #000000; margin: 0; padding: 0; }
        img.kop { display: block; width: 100%; height: auto; margin: -2mm 0 4mm 0; }
        .doc-title { text-align: center; font-weight: bold; font-size: 12pt; text-transform: uppercase; margin: 2mm 0 1mm; }
        .doc-subtitle { text-align: center; font-size: 9.5pt; margin-bottom: 4mm; }
        .sec-title { font-weight: bold; font-size: 10.5pt; margin: 3.5mm 0 1.5mm; }
        table.form-tbl { width: 100%; border-collapse: collapse; margin-bottom: 2mm; }
        table.form-tbl td { border: 1px solid #000000; padding: 4px 7px; vertical-align: top; }
        table.form-tbl td.lbl { width: 32%; }
        table.form-tbl td.sep { width: 3%; text-align: center; }
        table.form-tbl td.val { width: 65%; }
        .bg-box { border: 1px solid #000000; min-height: 16mm; padding: 5px 8px; margin-bottom: 3mm; }
        .status-box { margin: 1.5mm 0 3mm; font-size: 10.5pt; }
        table.sign-tbl { width: 100%; border-collapse: collapse; margin-top: 2mm; page-break-inside: avoid; }
        table.sign-tbl td { border: 1px solid #000000; width: 33.33%; text-align: center; padding: 4px 6px; vertical-align: top; }
        table.sign-tbl tr.sign-space td { height: 17mm; vertical-align: middle; }
        table.sign-tbl tr.sign-space img { max-height: 15mm; max-width: 44mm; }
        .footnote { font-size: 8.5pt; margin-top: 2.5mm; line-height: 1.35; }
        .strike { text-decoration: line-through; color: #555555; }
    </style>
</head>
<body>
@php
    $resolveSigBase64 = static function ($user) {
        if (! $user || empty($user->signature_path)) return null;
        $fullPath = public_path('storage/' . ltrim($user->signature_path, '/'));
        if (! is_file($fullPath)) return null;
        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION)) ?: 'png';
        return 'data:image/' . ($ext === 'jpg' ? 'jpeg' : $ext) . ';base64,' . base64_encode(file_get_contents($fullPath));
    };

    $requesterUser = $borrowing->requester ?? \App\Models\User::where('name', $borrowing->borrower_name)->first();
    $statusVal = $borrowing->borrower_status_label ?? $borrowing->borrower_role ?? 'Mahasiswa';
    $actVal = $borrowing->activity_type ?? 'Praktikum mandiri';
    $isApproved = in_array($borrowing->status, ['Disetujui', 'Menunggu Serah Terima', 'Dipinjam', 'Aktif', 'Selesai'], true);
    $isRejected = in_array($borrowing->status, ['Ditolak'], true);

    $aslabUser = ($borrowing->owner_unit_id ? \App\Models\User::where('level', 'Aslab')->where('unit_id', $borrowing->owner_unit_id)->first() : null)
        ?? \App\Models\User::where('username', 'galuh')->first();
    $kalabUser = $borrowing->kalabApprover
        ?? ($borrowing->owner_unit_id ? \App\Models\User::where('level', 'Kalab')->where('unit_id', $borrowing->owner_unit_id)->first() : null)
        ?? \App\Models\User::where('username', 'siswo')->first();

    $aslabName = $aslabUser?->name ?? 'Galuh Rokhmannudin';
    $kalabName = $kalabUser?->name ?? 'Siswo Teguh Adinugraha, S.Kom.';
    $reqSigData = $resolveSigBase64($requesterUser);
    $aslabSigData = $isApproved ? $resolveSigBase64($aslabUser) : null;
    $kalabSigData = $isApproved ? $resolveSigBase64($kalabUser) : null;
    $yearNow = ($borrowing->borrow_date ?? now('Asia/Jakarta'))->format('Y');
@endphp

@if (! empty($kop))
    <img src="{{ $kop }}" alt="Kop Surat" class="kop">
@endif

<div class="doc-title">FORMULIR PERMOHONAN PENGGUNAAN {{ strtoupper($borrowing->usage_location ?? 'LABORATORIUM KOMPUTER') }}</div>
<div class="doc-subtitle">Nomor Registrasi: {{ $borrowing->borrowing_id }}</div>

<div class="sec-title">A. DATA PEMOHON</div>
<table class="form-tbl">
    <tr>
        <td class="lbl">Nama Pemohon</td>
        <td class="sep">:</td>
        <td class="val">{{ $borrowing->borrower_name }}</td>
    </tr>
    <tr>
        <td class="lbl">NIM / NIP / NIDN</td>
        <td class="sep">:</td>
        <td class="val">{{ $borrowing->borrower_identifier ?: '-' }}</td>
    </tr>
    <tr>
        <td class="lbl">Status</td>
        <td class="sep">:</td>
        <td class="val">
            @foreach (['Mahasiswa', 'Dosen', 'Peneliti', 'Lainnya'] as $idx => $stOpt)
                @if ($idx > 0) / @endif
                <span class="{{ strcasecmp($statusVal, $stOpt) === 0 ? '' : 'strike' }}">{{ $stOpt }}</span>
            @endforeach
            *
        </td>
    </tr>
    <tr>
        <td class="lbl">Program Studi / Unit</td>
        <td class="sep">:</td>
        <td class="val">{{ $borrowing->requester_unit_snapshot ?? $borrowing->requesterUnit?->name ?? $borrowing->organization_name ?? '-' }}</td>
    </tr>
    <tr>
        <td class="lbl">No. HP / Email</td>
        <td class="sep">:</td>
        <td class="val">{{ collect([$borrowing->borrower_phone, $borrowing->borrower_email])->filter()->implode(' / ') ?: '-' }}</td>
    </tr>
</table>

<div class="sec-title">B. RINCIAN PERMOHONAN</div>
<table class="form-tbl">
    <tr>
        <td class="lbl">Tujuan / Kegiatan</td>
        <td class="sep">:</td>
        <td class="val">
            @foreach (['Praktikum mandiri', 'Penelitian', 'Lainnya'] as $idx => $actOpt)
                @if ($idx > 0) / @endif
                <span class="{{ strcasecmp($actVal, $actOpt) === 0 ? '' : 'strike' }}">{{ $actOpt }}</span>
            @endforeach
            *
        </td>
    </tr>
    <tr>
        <td class="lbl">Tanggal Penggunaan</td>
        <td class="sep">:</td>
        <td class="val">
            {{ $borrowing->borrow_date?->translatedFormat('d F Y') ?? '-' }}
            @if ($borrowing->return_date && ! $borrowing->return_date->equalTo($borrowing->borrow_date))
                s.d. {{ $borrowing->return_date->translatedFormat('d F Y') }}
            @endif
        </td>
    </tr>
    <tr>
        <td class="lbl">Waktu Mulai</td>
        <td class="sep">:</td>
        <td class="val">{{ $borrowing->start_time ? $borrowing->start_time . ' WIB' : '-' }}</td>
    </tr>
    <tr>
        <td class="lbl">Waktu Selesai</td>
        <td class="sep">:</td>
        <td class="val">{{ $borrowing->end_time ? $borrowing->end_time . ' WIB' : '-' }}</td>
    </tr>
    <tr>
        <td class="lbl">Jumlah Peserta</td>
        <td class="sep">:</td>
        <td class="val">{{ $borrowing->participant_count ? $borrowing->participant_count . ' Orang' : '-' }}</td>
    </tr>
    <tr>
        <td class="lbl">Perangkat Diperlukan</td>
        <td class="sep">:</td>
        <td class="val">{{ $borrowing->required_devices ?: '-' }}</td>
    </tr>
    <tr>
        <td class="lbl">Dosen Pendamping</td>
        <td class="sep">:</td>
        <td class="val">{{ $borrowing->supervisor_lecturer ?: '-' }}</td>
    </tr>
</table>

<div class="sec-title">C. LATAR BELAKANG KEGIATAN</div>
<div class="bg-box">{{ $borrowing->purpose }}</div>

<div class="sec-title">D. STATUS PERMOHONAN</div>
<div class="status-box">
    [ &nbsp;{{ $isApproved ? '✓' : ' ' }}&nbsp; ] Disetujui** &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    [ &nbsp;{{ $isRejected ? '✓' : ' ' }}&nbsp; ] Ditolak**
    @if ($isRejected && $borrowing->kalab_rejection_notes)
        <div style="margin-top: 2mm; font-size: 9.5pt;">Alasan Penolakan: {{ $borrowing->kalab_rejection_notes }}</div>
    @endif
</div>

<div class="sec-title">E. KEPUTUSAN PERSETUJUAN</div>
<table class="sign-tbl">
    <tr>
        <td>Pemohon</td>
        <td>Asisten Laboratorium</td>
        <td>Kepala Laboratorium</td>
    </tr>
    <tr class="sign-space">
        <td>@if ($reqSigData)<img src="{{ $reqSigData }}" alt="TTD Pemohon">@endif</td>
        <td>@if ($aslabSigData)<img src="{{ $aslabSigData }}" alt="TTD Aslab">@endif</td>
        <td>@if ($kalabSigData)<img src="{{ $kalabSigData }}" alt="TTD Kalab">@endif</td>
    </tr>
    <tr>
        <td>({{ $borrowing->borrower_name }})</td>
        <td>({{ $aslabName }})</td>
        <td>({{ $kalabName }})</td>
    </tr>
    <tr>
        <td>Tgl: {{ $borrowing->created_at?->format('d / m / Y') ?? '___ / ___ / ' . $yearNow }}</td>
        <td>Tgl: {{ $borrowing->kalab_approved_at?->format('d / m / Y') ?? '___ / ___ / ' . $yearNow }}</td>
        <td>Tgl: {{ $borrowing->kalab_approved_at?->format('d / m / Y') ?? '___ / ___ / ' . $yearNow }}</td>
    </tr>
</table>

<div class="footnote">
    <strong>Keterangan:</strong><br>
    * Coret yang tidak perlu<br>
    ** Pilih salah satu dengan memberi tanda (✓)
</div>
</body>
</html>
@else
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
@endif

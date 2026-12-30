@if ($borrowing->borrowing_category === 'ruangan' && (stripos((string) $borrowing->usage_location, 'komputer') !== false || stripos((string) $borrowing->ownerUnit?->name, 'komputer') !== false))
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Form Permohonan Penggunaan Lab - {{ $borrowing->borrowing_id }}</title>
<style>
@page { margin: 8mm 14mm 7mm; }
body { font-family: "Times New Roman", DejaVu Serif, serif; font-size: 10pt; line-height: 1.24; color: #000000; margin: 0; padding: 0; }
table.kop-tbl { width: 100%; border-collapse: collapse; margin-bottom: 3mm; }
table.kop-tbl td { border: 1.2pt solid #000000; padding: 4px 6px; text-align: center; vertical-align: middle; }
.kop-title { font-weight: bold; font-size: 11pt; line-height: 1.28; text-transform: uppercase; }
.kop-sub { font-weight: bold; font-size: 9.5pt; text-transform: none; margin-top: 2px; }
.kop-meta { font-size: 8.5pt; line-height: 1.25; }
.kop-meta strong { display: block; text-decoration: underline; margin-bottom: 1px; }
.sec-title { font-weight: bold; font-size: 10pt; margin: 2.5mm 0 1mm; }
table.form-tbl { width: 100%; border-collapse: collapse; margin-bottom: 2.5mm; }
table.form-tbl td { border: 1pt solid #000000; padding: 2.5px 6px; vertical-align: top; }
table.form-tbl td.lbl { width: 32%; }
table.form-tbl td.sep { width: 3%; text-align: center; }
table.form-tbl td.val { width: 65%; }
.bg-box { border: 1pt solid #000000; min-height: 12mm; padding: 4px 7px; margin-bottom: 2.5mm; }
.status-box { margin: 1mm 0 2.5mm; font-size: 10pt; }
table.sign-open { width: 100%; border-collapse: collapse; margin-top: 2mm; page-break-inside: avoid; }
table.sign-open td { border: none; width: 33.33%; text-align: center; padding: 2px 4px; vertical-align: top; }
table.sign-open tr.sign-space td { height: 14mm; vertical-align: middle; }
table.sign-open tr.sign-space img { max-height: 13mm; max-width: 40mm; }
.footnote { font-size: 8.5pt; margin-top: 2.5mm; line-height: 1.28; }
.strike { text-decoration: line-through; color: #333333; }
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
    $checkImgBase64 = null;
    if (function_exists('imagecreatetruecolor')) {
        $cim = imagecreatetruecolor(24, 24);
        imagesavealpha($cim, true);
        $ctrans = imagecolorallocatealpha($cim, 0, 0, 0, 127);
        imagefill($cim, 0, 0, $ctrans);
        $cink = imagecolorallocate($cim, 0, 0, 0);
        imagesetthickness($cim, 3);
        imageline($cim, 4, 13, 10, 19, $cink);
        imageline($cim, 10, 19, 21, 5, $cink);
        ob_start();
        imagepng($cim);
        $pngRaw = ob_get_clean();
        imagedestroy($cim);
        if ($pngRaw) {
            $checkImgBase64 = 'data:image/png;base64,' . base64_encode($pngRaw);
        }
    }
    $checkHtml = $checkImgBase64
        ? '<img src="' . $checkImgBase64 . '" style="width: 11px; height: 11px; vertical-align: -1px;" alt="v">'
        : 'V';

    $logoFullPath = public_path('assets/logo-stti-tight.png');
$logoBase64 = is_file($logoFullPath)
    ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoFullPath))
    : null;
$requesterUser = $borrowing->requester ?? \App\Models\User::where('name', $borrowing->borrower_name)->first();
$statusVal = $borrowing->borrower_status_label ?? $borrowing->borrower_role ?? 'Mahasiswa';
$actVal = $borrowing->activity_type ?? 'Praktikum mandiri';
$isApproved = in_array($borrowing->status, ['Disetujui', 'Menunggu Serah Terima', 'Dipinjam', 'Aktif', 'Selesai'], true);
$isRejected = in_array($borrowing->status, ['Ditolak'], true);
        $aslabUser = $borrowing->aslabApprover
        ?? \App\Models\User::where('username', 'galuh')->first()
        ?? \App\Models\User::where('level', 'Aslab')->first();

    $kalabUser = ($borrowing->kalabApprover && $borrowing->kalabApprover->level !== 'Aslab')
        ? $borrowing->kalabApprover
        : (\App\Models\User::where('username', 'siswo')->first() ?? \App\Models\User::where('level', 'Kalab')->first());

    $aslabName = $aslabUser?->name ?: 'Galuh Rokhmannudin';
    $kalabName = $kalabUser?->name ?: 'Siswo Teguh Adinugraha, S.Kom.';
    $reqSigData = $resolveSigBase64($requesterUser);
    $aslabSigData = $borrowing->aslab_approved_at ? $resolveSigBase64($aslabUser) : null;
    $kalabSigData = ($isApproved && $borrowing->kalab_approved_at) ? $resolveSigBase64($kalabUser) : null;
$yearNow = ($borrowing->borrow_date ?? now('Asia/Jakarta'))->format('Y');
$idRowLabel = strcasecmp($statusVal, 'Mahasiswa') === 0 ? 'NIM' : (strcasecmp($statusVal, 'Dosen') === 0 ? 'NIP / NIDN' : 'NIM / NIP / NIDN');
@endphp

<table class="kop-tbl">
    <tr>
        <td style="width: 22%;">
            @if ($logoBase64)
                <img src="{{ $logoBase64 }}" style="height: 62px; width: auto;" alt="Logo STTI">
            @endif
        </td>
        <td colspan="4" class="kop-title">
            DOKUMEN OPERASIONAL HARIAN<br>
            FORM PERMOHONAN PENGGUNAAN {{ strtoupper($borrowing->usage_location ?: 'LAB') }}
            <div class="kop-sub">Penggunaan Lab di Luar Jadwal Resmi / Keperluan Penelitian</div>
        </td>
    </tr>
    <tr>
        <td colspan="2" class="kop-meta" style="width: 68%; font-weight: bold; padding: 3px 5px;">No. Dokumen</td>
        <td class="kop-meta" style="width: 10%; font-weight: bold; padding: 3px 5px;">Revisi</td>
        <td class="kop-meta" style="width: 12%; font-weight: bold; padding: 3px 5px;">Berlaku</td>
        <td class="kop-meta" style="width: 10%; font-weight: bold; padding: 3px 5px;">Hal.</td>
    </tr>
    <tr>
        <td colspan="2" class="kop-meta" style="padding: 3px 5px;">STTI/TI-LAB/E-04/{{ $yearNow }}</td>
        <td class="kop-meta" style="padding: 3px 5px;">00</td>
        <td class="kop-meta" style="padding: 3px 5px;">Juli {{ $yearNow }}</td>
        <td class="kop-meta" style="padding: 3px 5px;">1 dari 1</td>
    </tr>
</table>

<div class="sec-title">A. DATA PEMOHON</div>
<table class="form-tbl">
    <tr><td class="lbl">Nama Pemohon</td><td class="sep">:</td><td class="val">{{ $borrowing->borrower_name }}</td></tr>
    <tr><td class="lbl">{{ $idRowLabel }}</td><td class="sep">:</td><td class="val">{{ $borrowing->borrower_identifier ?: '-' }}</td></tr>
    <tr>
        <td class="lbl">Status</td><td class="sep">:</td>
        <td class="val">
            @foreach (['Mahasiswa', 'Dosen', 'Peneliti', 'Lainnya'] as $idx => $stOpt)
                @if ($idx > 0) / @endif
                <span class="{{ strcasecmp($statusVal, $stOpt) === 0 ? '' : 'strike' }}">{{ $stOpt }}</span>
            @endforeach *
        </td>
    </tr>
    <tr><td class="lbl">Program Studi / Unit</td><td class="sep">:</td><td class="val">{{ $borrowing->requester_unit_snapshot ?? $borrowing->requesterUnit?->name ?? $borrowing->organization_name ?? '-' }}</td></tr>
    <tr><td class="lbl">No. HP / Email</td><td class="sep">:</td><td class="val">{{ collect([$borrowing->borrower_phone, $borrowing->borrower_email])->filter()->implode(' / ') ?: '-' }}</td></tr>
</table>

<div class="sec-title">B. RINCIAN PERMOHONAN</div>
<table class="form-tbl">
    <tr>
        <td class="lbl">Tujuan / Kegiatan</td><td class="sep">:</td>
        <td class="val">
            @foreach (['Praktikum mandiri', 'Penelitian', 'Lainnya'] as $idx => $actOpt)
                @if ($idx > 0) / @endif
                <span class="{{ strcasecmp($actVal, $actOpt) === 0 ? '' : 'strike' }}">{{ $actOpt }}</span>
            @endforeach *
        </td>
    </tr>
    <tr><td class="lbl">Tanggal Penggunaan</td><td class="sep">:</td><td class="val">{{ $borrowing->borrow_date?->format('d / m / Y') ?? '-' }}</td></tr>
    <tr><td class="lbl">Waktu Mulai</td><td class="sep">:</td><td class="val">{{ $borrowing->start_time ? $borrowing->start_time . ' WIB' : '-' }}</td></tr>
    <tr><td class="lbl">Waktu Selesai</td><td class="sep">:</td><td class="val">{{ $borrowing->end_time ? $borrowing->end_time . ' WIB' : '-' }}</td></tr>
    <tr><td class="lbl">Jumlah Peserta</td><td class="sep">:</td><td class="val">{{ $borrowing->participant_count ? $borrowing->participant_count . ' Orang' : '-' }}</td></tr>
    <tr><td class="lbl">Perangkat Diperlukan</td><td class="sep">:</td><td class="val">{{ $borrowing->required_devices ?: (!empty($borrowing->selected_pcs) ? collect($borrowing->selected_pcs)->map(fn($n) => 'PC ' . $n)->implode(', ') : '-') }}</td></tr>
    <tr><td class="lbl">Dosen Pendamping</td><td class="sep">:</td><td class="val">{{ $borrowing->supervisor_lecturer ?: '-' }}</td></tr>
</table>

<div class="sec-title">C. LATAR BELAKANG KEGIATAN</div>
<div class="bg-box">{{ $borrowing->purpose }}</div>

<div class="sec-title">D. STATUS PERMOHONAN</div>
<div class="status-box">
    [ {!! $isApproved ? $checkHtml : '&nbsp;&nbsp;' !!} ] Disetujui** &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; [ {!! $isRejected ? $checkHtml : '&nbsp;&nbsp;' !!} ] Ditolak**
</div>

<div class="sec-title">E. KEPUTUSAN PERSETUJUAN</div>
<table class="sign-open">
    <tr><td>Pemohon</td><td>Asisten Laboratorium</td><td>Kepala Laboratorium</td></tr>
    <tr class="sign-space">
        <td>@if ($reqSigData)<img src="{{ $reqSigData }}" alt="TTD Pemohon">@endif</td>
        <td>@if ($aslabSigData)<img src="{{ $aslabSigData }}" alt="TTD Aslab">@endif</td>
        <td>@if ($kalabSigData)<img src="{{ $kalabSigData }}" alt="TTD Kalab">@endif</td>
    </tr>
    <tr><td>({{ $borrowing->borrower_name }})</td><td>{{ $aslabName }}</td><td>{{ $kalabName }}</td></tr>
    <tr>
        <td>Tgl: {{ $borrowing->created_at?->format('d / m / Y') ?? '___ / ___ / ' . $yearNow }}</td>
        <td>Tgl: {{ $borrowing->aslab_approved_at?->format('d / m / Y') ?? '___ / ___ / ' . $yearNow }}</td>
        <td>Tgl: {{ ($isApproved && $borrowing->kalab_approved_at) ? $borrowing->kalab_approved_at->format('d / m / Y') : '___ / ___ / ' . $yearNow }}</td>
    </tr>
</table>

<div class="footnote">
    Keterangan:<br>
    * Coret yang tidak perlu<br>
    ** Pilih salah satu dengan memberi tanda ( {!! $checkHtml !!} )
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

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Form Penerimaan Barang - {{ $receipt->receipt_number }}</title>
    <style>
        @page {
            margin: 18mm 18mm 18mm 18mm;
        }
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 11pt;
            color: #000000;
            line-height: 1.35;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2.5px solid #2b6cb0;
            padding-bottom: 6px;
            margin-bottom: 14px;
        }
        .kop-table td {
            border: none;
            vertical-align: middle;
        }
        .kop-logo {
            width: 72px;
            text-align: left;
        }
        .kop-logo img {
            width: 64px;
            height: auto;
        }
        .kop-text {
            text-align: center;
            padding-right: 40px;
        }
        .kop-title {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13.5pt;
            font-weight: 700;
            color: #1e4e8c;
            letter-spacing: 0.3px;
            margin: 0;
        }
        .kop-sub {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8.5pt;
            color: #334155;
            margin: 2px 0 0;
        }
        .doc-title-wrap {
            text-align: center;
            margin: 10px 0 16px;
        }
        .doc-title-wrap p {
            margin: 2px 0;
            font-weight: 700;
            font-size: 11.5pt;
            letter-spacing: 0.5px;
        }
        .meta-line {
            margin-bottom: 10px;
            font-size: 11pt;
        }
        .meta-info {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .meta-info td {
            border: none;
            padding: 2px 4px;
            font-size: 10.5pt;
        }
        .section-heading {
            font-weight: 700;
            font-size: 10.5pt;
            margin: 8px 0 6px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        .items-table th,
        .items-table td {
            border: 1px solid #000000;
            padding: 6px 8px;
            font-size: 10.5pt;
            vertical-align: top;
        }
        .items-table th {
            text-align: left;
            font-weight: 700;
        }
        .items-table td.num {
            text-align: center;
            font-weight: 700;
        }
        .notes-block {
            margin: 14px 0 36px;
            font-size: 10.5pt;
        }
        .notes-label {
            font-weight: 700;
            margin-bottom: 6px;
        }
        .notes-content {
            min-height: 22px;
            border-bottom: 1px solid #000000;
            padding-bottom: 4px;
            width: 78%;
        }
        .sign-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 24px;
        }
        .sign-table td {
            border: none;
            width: 50%;
            vertical-align: top;
            font-size: 10.5pt;
        }
        .sign-space {
            height: 68px;
        }
        .sign-name {
            font-weight: 700;
        }
    </style>
</head>
<body>
    @php
        $logoPath = public_path('assets/logo.png');
        $logoBase64 = null;
        if (file_exists($logoPath)) {
            $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
        }
        $items = $receipt->items_snapshot ?? [];
        $minRows = max(6, count($items));
    @endphp

    <table class="kop-table">
        <tr>
            <td class="kop-logo">
                @if ($logoBase64)
                    <img src="{{ $logoBase64 }}" alt="Logo STTI">
                @endif
            </td>
            <td class="kop-text">
                <p class="kop-title">SEKOLAH TINGGI TEKNOLOGI INDONESIA (STT INDONESIA)</p>
                <p class="kop-sub">Jalan Raya Cirebon Kuningan Desa Kondangsari RT/RW 04/12 Kec. Beber Kab. Cirebon - Jawa Barat</p>
                <p class="kop-sub">Telp: 0813 9263 7640 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; E-mail: <span style="color:#1d4ed8; text-decoration:underline;">akademik@stti.ac.id</span></p>
            </td>
        </tr>
    </table>

    <div class="doc-title-wrap">
        <p>FORM</p>
        <p>PENERIMAAN BARANG</p>
    </div>

    <div class="meta-line">
        Nomor: <strong>{{ $receipt->receipt_number }}</strong>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        Tanggal: <strong>{{ $receipt->received_date->translatedFormat('d F Y') }}</strong>
    </div>

    <table class="meta-info">
        <tr>
            <td style="width: 24px;"></td>
            <td style="width: 195px;">DITERIMA OLEH</td>
            <td style="width: 14px;">:</td>
            <td><strong>{{ $receipt->receiver_name }}</strong></td>
        </tr>
        <tr>
            <td></td>
            <td>DEPARTEMEN PENERIMA</td>
            <td>:</td>
            <td><strong>{{ $receipt->recipient_department }}</strong></td>
        </tr>
        @if ($receipt->assetRequest)
        <tr>
            <td></td>
            <td>REFERENSI PENGAJUAN</td>
            <td>:</td>
            <td>{{ $receipt->assetRequest->request_id }}</td>
        </tr>
        @endif
    </table>

    <div class="section-heading">RINCIAN BARANG</div>

    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 42px; text-align: center;">No.</th>
                <th style="width: 225px;">Nama Barang</th>
                <th>Spesifikasi</th>
                <th style="width: 115px;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @for ($i = 0; $i < $minRows; $i++)
                @php $row = $items[$i] ?? null; @endphp
                <tr>
                    <td class="num">{{ $i + 1 }}</td>
                    <td>{{ $row['name'] ?? '' }}</td>
                    <td>{{ $row['specification'] ?? '' }}</td>
                    <td>{{ isset($row['quantity']) ? ($row['quantity'] . ' ' . ($row['unit'] ?? '')) : '' }}</td>
                </tr>
            @endfor
        </tbody>
    </table>

    <div class="notes-block">
        <div class="notes-label">Catatan/Keterangan Tambahan:</div>
        <div class="notes-content">{{ $receipt->notes ?? '' }}</div>
    </div>

    <table class="sign-table">
        <tr>
            <td>
                <div>Penerima,</div>
                <div class="sign-space"></div>
                <div class="sign-name">{{ $receipt->receiver_name }}</div>
            </td>
            <td>
                <div>Mengetahui,</div>
                <div>Kepala Bagian Pengadaan,</div>
                <div class="sign-space"></div>
                <div class="sign-name">{{ $receipt->procurement_head_name ?? 'Khaerul Rizal' }}</div>
            </td>
        </tr>
    </table>
</body>
</html>
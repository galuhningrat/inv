<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Form Penerimaan Barang - {{ $receipt->receipt_number }}</title>
    <style>
        @page {
            margin: 3mm 16mm 15mm 16mm;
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
            margin-bottom: 10px;
        }
        .kop-table td {
            border: none;
            vertical-align: middle;
            padding: 0 0 6px 0;
        }
        .kop-logo {
            width: 86px;
            text-align: left;
            padding-right: 10px !important;
        }
        .kop-logo img {
            width: 82px;
            height: auto;
            display: block;
        }
        .kop-text {
            text-align: left;
        }
        .kop-title {
            font-family: "Times New Roman", Times, serif;
            font-size: 16.4pt;
            font-weight: 700;
            color: #1b4f9c;
            display: inline-block;
            transform: scale(0.84, 1.38);
            transform-origin: left center;
            margin: 2px 0 6px 0;
            white-space: nowrap;
        }
        .kop-sub {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8.6pt;
            color: #1f4e79;
            margin: 1px 0 0 0;
            line-height: 1.25;
        }
        .doc-title-wrap {
            text-align: center;
            margin: 8px 0 14px;
        }
        .doc-title-wrap p {
            margin: 2px 0;
            font-weight: 700;
            font-size: 11.5pt;
            letter-spacing: 0.4px;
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
        $logoCandidates = [
            public_path('assets/logo-stti.png'),
            public_path('assets/logo-stti-01.png'),
        ];
        $logoBase64 = null;
        foreach ($logoCandidates as $candidate) {
            if (file_exists($candidate)) {
                $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($candidate));
                break;
            }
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
                <p class="kop-sub">Telp: 0813 9263 7640 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; E-mail: <span style="text-decoration: underline;">akademik@stti.ac.id</span></p>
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
            <td style="padding-left: 16px;">
                <div>DITERIMA OLEH</div>
                <div class="sign-space"></div>
                <div class="sign-name">{{ $receipt->receiver_name ?: '........................' }}</div>
            </td>
            <td style="padding-left: 48px;">
                <div>KEPALA BAGIAN PENGADAAN</div>
                <div class="sign-space"></div>
                <div class="sign-name">{{ $receipt->procurement_head_name ?: 'Khaerul Rizal' }}</div>
            </td>
        </tr>
    </table>
</body>
</html>
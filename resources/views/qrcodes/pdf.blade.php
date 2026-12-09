<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Label QR Code Terkelompok - SINADAS</title>
    <style>
        @page { size: A4 portrait; margin: 6mm; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 8pt; color: #000; margin: 0; padding: 0; }
        .group-banner {
            background: #e2e8f0;
            border: 0.35mm solid #334155;
            border-left: 1.5mm solid #1d4ed8;
            padding: 1.8mm 3mm;
            margin: 3mm 2mm 1.5mm 2mm;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8.5pt;
            font-weight: bold;
            color: #0f172a;
            page-break-after: avoid;
        }
        .group-banner span.sub { font-weight: normal; color: #475569; font-size: 7.5pt; }
        table.grid { width: 100%; border-collapse: collapse; margin-bottom: 2mm; }
        table.grid > tbody > tr > td { width: 50%; vertical-align: top; padding: 1.8mm 2mm; }
        .sticker { width: 100%; height: 35mm; border: 0.3mm solid #000; padding: 2mm; box-sizing: border-box; page-break-inside: avoid; position: relative; border-radius: 1mm; }
        table.inner { width: 100%; height: 100%; border-collapse: collapse; }
        td.qr-col { width: 27mm; vertical-align: middle; text-align: center; border-right: 0.3mm dashed #000; padding-right: 2mm; }
        .qr-img { width: 23mm; height: 23mm; display: block; margin: 0 auto; border: 0.2mm solid #000; padding: 0.5mm; }
        .scan-text { font-size: 4.5pt; font-weight: bold; color: #64748b; text-align: center; margin-top: 1mm; line-height: 1.1; }
        td.info-col { vertical-align: top; padding-left: 3mm; position: relative; overflow: hidden; }
        .watermark-logo { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 68%; opacity: 0.12; z-index: 0; }
        .info-content { position: relative; z-index: 1; }
        .header { text-align: center; border-bottom: 0.2mm solid #000; padding-bottom: 0.8mm; margin-bottom: 1.2mm; }
        .header-1 { font-size: 5.5pt; font-weight: bold; }
        .header-2 { font-family: Georgia, serif; font-style: italic; font-weight: bold; font-size: 14pt; line-height: 1; margin: 0.4mm 0; }
        .header-3 { font-size: 5pt; font-weight: bold; }
        .data-row { margin-bottom: 0.8mm; font-size: 6pt; }
        .label { font-weight: bold; color: #555; text-transform: uppercase; font-size: 5.2pt; }
        .value { font-weight: bold; color: #000; font-size: 6.8pt; }
        .id-box { border: 0.2mm solid #000; padding: 0.8mm 1mm; margin-bottom: 0.8mm; }
        .id-label { font-size: 5pt; font-weight: bold; color: #555; text-transform: uppercase; }
        .id-value { font-size: 6.5pt; font-weight: bold; word-break: break-all; line-height: 1.1; margin-top: 0.3mm; }
    </style>
</head>
<body>
    @php
        $grouped = [];
        foreach ($qrCodesData as $item) {
            $qr = $item['qrCode'];
            $unitName = $qr->asset->unit->name ?? 'Unit Umum';
            $typeName = $qr->asset->batch->assetType->name ?? 'Lainnya';
            $groupKey = $unitName . ' — ' . $typeName;
            $grouped[$groupKey][] = $item;
        }
    @endphp

    @foreach($grouped as $groupTitle => $items)
        <div class="group-banner">
            {{ $groupTitle }} <span class="sub">({{ count($items) }} Label QR)</span>
        </div>

        <table class="grid">
            @foreach(array_chunk($items, 2) as $chunk)
                <tr>
                    @foreach($chunk as $data)
                        @php $qrCode = $data['qrCode']; @endphp
                        <td>
                            <div class="sticker">
                                <table class="inner">
                                    <tr>
                                        <td class="qr-col">
                                            <img src="{{ $data['qrCodeBase64'] }}" class="qr-img" alt="QR">
                                            <div class="scan-text">PINDAI UNTUK<br>LIHAT DETAIL</div>
                                        </td>
                                        <td class="info-col">
                                            <img src="{{ public_path('assets/logo-stti.png') }}" class="watermark-logo" alt="Watermark">
                                            <div class="info-content">
                                                <div class="header">
                                                    <div class="header-1">Diterbitkan melalui sistem:</div>
                                                    <div class="header-2">SINADAS</div>
                                                    <div class="header-3">Sistem Informasi Inventaris dan Administrasi Aset</div>
                                                </div>
                                                <div class="data-row">
                                                    <span class="label">Nama Model / Aset:</span>
                                                    <span class="value">{{ $qrCode->asset->name ?? '-' }}</span>
                                                </div>
                                                <div class="id-box">
                                                    <div class="id-label">ID ASET</div>
                                                    <div class="id-value">{{ $qrCode->asset->asset_id ?? '-' }}</div>
                                                </div>
                                                <div class="data-row">
                                                    <span class="label">Unit &amp; Jenis:</span>
                                                    <span class="value">{{ $qrCode->asset->unit->name ?? '-' }} &bull; {{ $qrCode->asset->batch->assetType->name ?? '-' }}</span>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </td>
                    @endforeach
                    @if(count($chunk) == 1)
                        <td></td>
                    @endif
                </tr>
            @endforeach
        </table>
    @endforeach
</body>
</html>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    @include('reports.pdf.partials.styles')
    <style>
        table.report td:nth-child(1), table.report th:nth-child(1),
        table.report td:nth-child(8), table.report th:nth-child(8),
        table.report td:nth-child(9), table.report th:nth-child(9) { text-align: center; }
        table.report td:nth-child(10), table.report th:nth-child(10) { text-align: right; white-space: nowrap; }
    </style>
</head>
<body>
    @include('reports.pdf.partials.header')
    @php($masked = $data->contains(fn ($asset) => $asset->batch?->price === null))
    @php($total = $data->sum(fn ($asset) => $asset->batch?->price ?? 0))

    <table class="report">
        <thead>
            <tr>
                <th style="width:4%">No</th>
                <th style="width:12%">ID Aset</th>
                <th style="width:18%">Nama Aset / Model</th>
                <th style="width:11%">Jenis</th>
                <th style="width:9%">Merek</th>
                <th style="width:12%">Unit</th>
                <th style="width:11%">Lokasi</th>
                <th style="width:6%">Kondisi</th>
                <th style="width:6%">Status</th>
                <th style="width:11%">Nilai per Unit</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $i => $asset)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $asset->asset_id }}</td>
                    <td>{{ $asset->batch?->name ?? '-' }}</td>
                    <td>{{ $asset->batch?->assetType?->name ?? '-' }}</td>
                    <td>{{ $asset->batch?->brand ?? '-' }}</td>
                    <td>{{ $asset->unit?->name ?? '-' }}</td>
                    <td>{{ $asset->location ?? '-' }}</td>
                    <td>{{ $asset->condition ?? '-' }}</td>
                    <td>{{ $asset->status ?? '-' }}</td>
                    <td>{{ $asset->batch?->price === null ? 'Terbatas' : 'Rp ' . number_format((float) $asset->batch->price, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total">
                <td colspan="9">JUMLAH ASET: {{ number_format($data->count(), 0, ',', '.') }} UNIT &middot; TOTAL NILAI PEROLEHAN INVENTARIS</td>
                <td>{{ $masked ? 'Sebagian dibatasi' : 'Rp ' . number_format((float) $total, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    @include('reports.pdf.partials.signatures')
</body>
</html>
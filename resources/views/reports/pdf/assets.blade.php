<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    @include('reports.pdf.partials.styles')
</head>
<body>
    @include('reports.pdf.partials.header')
    @php($masked = $data->contains(fn ($asset) => $asset->batch?->price === null))
    @php($total = $data->sum(fn ($asset) => $asset->batch?->price ?? 0))

    <table class="report">
        <colgroup>
            <col style="width: 4%;">
            <col style="width: 12%;">
            <col style="width: 18%;">
            <col style="width: 11%;">
            <col style="width: 9%;">
            <col style="width: 12%;">
            <col style="width: 11%;">
            <col style="width: 6%;">
            <col style="width: 6%;">
            <col style="width: 11%;">
        </colgroup>
        <thead>
            <tr>
                <th class="ctr">No</th>
                <th>ID Aset</th>
                <th>Nama Aset / Model</th>
                <th>Jenis</th>
                <th>Merek</th>
                <th>Unit</th>
                <th>Lokasi</th>
                <th class="ctr">Kondisi</th>
                <th class="ctr">Status</th>
                <th class="num">Nilai per Unit</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $i => $asset)
                <tr>
                    <td class="ctr">{{ $i + 1 }}</td>
                    <td>{{ $asset->asset_id }}</td>
                    <td>{{ $asset->batch?->name ?? '-' }}</td>
                    <td>{{ $asset->batch?->assetType?->name ?? '-' }}</td>
                    <td>{{ $asset->batch?->brand ?? '-' }}</td>
                    <td>{{ $asset->unit?->name ?? '-' }}</td>
                    <td>{{ $asset->location ?? '-' }}</td>
                    <td class="ctr">{{ $asset->condition ?? '-' }}</td>
                    <td class="ctr">{{ $asset->status ?? '-' }}</td>
                    <td class="num">{{ $asset->batch?->price === null ? 'Terbatas' : 'Rp ' . number_format((float) $asset->batch->price, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total">
                <td colspan="9">JUMLAH ASET: {{ number_format($data->count(), 0, ',', '.') }} UNIT &middot; TOTAL NILAI PEROLEHAN INVENTARIS</td>
                <td class="num">{{ $masked ? 'Sebagian dibatasi' : 'Rp ' . number_format((float) $total, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    @include('reports.pdf.partials.signatures')
</body>
</html>
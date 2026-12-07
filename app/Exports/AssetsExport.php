<?php

namespace App\Exports;

use App\Exports\Concerns\ReportExportSupport;
use App\Models\Asset;
use App\Models\AssetType;
use App\Support\AssetSensitiveData;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class AssetsExport implements FromCollection, WithHeadings, WithMapping, WithEvents, WithCustomStartCell, WithColumnFormatting
{
    use ReportExportSupport;

    public function __construct(private $assets = null, array $metadata = [])
    {
        $this->metadata = $metadata;
    }

    public function collection()
    {
        $assets = $this->assets ?: Asset::with(['batch.assetType'])->get();
        $assets = AssetSensitiveData::maskCollection($assets, Auth::user());

        return $assets->values()->map(function ($asset, $index) {
            $asset->setAttribute('report_row_number', $index + 1);

            return $asset;
        });
    }

    public function headings(): array
    {
        return ['No', 'ID Aset', 'Nama Aset', 'Jenis', 'Merek', 'Nomor Seri', 'Nilai Perolehan per Unit (Rp)', 'Tanggal Pembelian', 'Lokasi', 'Kondisi', 'Status', 'Spesifikasi Batch', 'Spesifikasi Unit'];
    }

    public function map($asset): array
    {
        $batch = $asset->batch;
        $type = $batch?->assetType;
        $batchSpecs = $this->safeSpecs((array) $batch?->category_data, $type);
        $unitSpecs = $this->safeSpecs((array) $asset->unit_data, $type);

        return $this->safeRow([
            (int) $asset->report_row_number,
            $asset->asset_id ?? '-',
            $batch?->name ?? $asset->name ?? '-',
            $type?->name ?? '-',
            $batch?->brand ?? $asset->brand ?? '-',
            $asset->serial_number ?? 'Terbatas',
            $batch?->price === null ? 'Terbatas' : (float) $batch->price,
            $batch?->purchase_date?->format('d/m/Y') ?? '-',
            $asset->location ?? '-',
            $asset->condition ?? '-',
            $asset->status ?? '-',
            $batchSpecs,
            $unitSpecs,
        ]);
    }

    protected function summaryRows(): array
    {
        $collection = $this->collection();
        $sum = $collection->contains(fn ($asset) => $asset->batch?->price === null)
            ? 'Sebagian informasi dibatasi'
            : ($collection->isEmpty() ? 0 : '=SUM(G5:G'.(4 + $collection->count()).')');

        return [[
            'A' => 'Total nilai perolehan inventaris (Rp)',
            'G' => $sum,
        ]];
    }

    public function columnFormats(): array
    {
        return ['G' => '#,##0.00;[Red](#,##0.00)', 'H' => NumberFormat::FORMAT_TEXT];
    }

    private function safeSpecs(array $values, $type): string
    {
        if (! $type) {
            return '-';
        }
        $schema = AssetType::getSchema($type->code);
        $items = [];
        foreach ($values as $key => $value) {
            $field = $schema[$key] ?? null;
            if (! $field || ($field['type'] ?? null) === 'file' || preg_match('/password|token|secret|credential|key|access|url/i', $key.' '.($field['label'] ?? ''))) {
                continue;
            }
            $items[] = ($field['label'] ?? $key).': '.(is_array($value) ? implode(', ', $value) : (string) $value);
        }

        return implode(' | ', $items) ?: '-';
    }
}

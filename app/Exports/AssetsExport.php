<?php

namespace App\Exports;

use App\Exports\Concerns\ReportExportSupport;
use App\Models\Asset;
use App\Models\AssetType;
use App\Support\AssetSensitiveData;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class AssetsExport implements FromQuery, WithHeadings, WithMapping, WithEvents, WithCustomStartCell, WithColumnFormatting, WithColumnWidths
{
    use ReportExportSupport;

    private int $rowNumber = 0;
    private int $totalRows = 0;
    private bool $hideValueTotal = false;

    public function __construct(private $assets = null, array $metadata = [])
    {
        $this->metadata = $metadata;
        $this->totalRows = (int) ($metadata['totalRows'] ?? ($assets instanceof \Illuminate\Support\Collection ? $assets->count() : 0));
        $user = Auth::user();
        $this->hideValueTotal = $user && ! in_array($user->level, config('permissions.abilities.assets.manageAll', []), true)
            && (($metadata['filters']['scope_unit_id'] ?? null) !== (int) $user->unit_id || $user->unit_id === null);
    }

    public function query(): Builder
    {
        if ($this->assets instanceof Builder) {
            return clone $this->assets;
        }

        $ids = $this->assets instanceof \Illuminate\Support\Collection ? $this->assets->pluck('id')->all() : null;
        return Asset::query()->when($ids !== null, fn ($query) => $query->whereIn('id', $ids), fn ($query) => $query->whereRaw('1 = 0'))
            ->with(['batch:id,name,asset_type_id,brand,price,purchase_date,category_data', 'batch.assetType:id,name,code', 'unit:id,name']);
    }

    public function collection()
    {
        $assets = $this->assets instanceof \Illuminate\Support\Collection ? $this->assets : collect();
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
        $this->rowNumber++;
        AssetSensitiveData::mask($asset, Auth::user());
        $batch = $asset->batch;
        $type = $batch?->assetType;
        $batchSpecs = $this->safeSpecs((array) $batch?->category_data, $type);
        $unitSpecs = $this->safeSpecs((array) $asset->unit_data, $type);

        return $this->safeRow([
            (int) ($asset->report_row_number ?? $this->rowNumber),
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
        $sum = $this->hideValueTotal
            ? 'Sebagian informasi dibatasi'
            : ($this->totalRows === 0 ? 0 : '=SUM(G5:G'.(4 + $this->totalRows).')');

        return [[
            'A' => 'Total nilai perolehan inventaris (Rp)',
            'G' => $sum,
        ]];
    }

    public function columnFormats(): array
    {
        return ['G' => '"Rp" #,##0;[Red]("Rp" #,##0)', 'H' => NumberFormat::FORMAT_TEXT];
    }

    public function columnWidths(): array
    {
        return ['A' => 8, 'B' => 24, 'C' => 34, 'D' => 22, 'E' => 20, 'F' => 24, 'G' => 28, 'H' => 18, 'I' => 28, 'J' => 18, 'K' => 18, 'L' => 48, 'M' => 48];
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

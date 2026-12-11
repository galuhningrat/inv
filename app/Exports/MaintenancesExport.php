<?php

namespace App\Exports;

use App\Exports\Concerns\ReportExportSupport;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Maintenance;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class MaintenancesExport implements FromQuery, WithHeadings, WithMapping, WithEvents, WithCustomStartCell, WithColumnFormatting, WithColumnWidths
{
    use ReportExportSupport;

    private int $rowNumber = 0;
    private int $totalRows = 0;

    public function __construct(private $maintenances, array $metadata = [])
    {
        $this->metadata = $metadata;
        $this->totalRows = (int) ($metadata['totalRows'] ?? ($maintenances instanceof Collection ? $maintenances->count() : 0));
    }

    public function query(): Builder
    {
        if ($this->maintenances instanceof Builder) return clone $this->maintenances;
        $ids = $this->maintenances instanceof Collection ? $this->maintenances->pluck('id')->all() : [];
        return Maintenance::query()->whereIn('id', $ids)->with(['asset.batch.assetType', 'asset.unit', 'incident.technician', 'incident.rector']);
    }

    public function collection(): Collection
    {
        return ($this->maintenances instanceof Collection ? $this->maintenances : collect())->values()->map(function ($maintenance, $index) {
            $maintenance->setAttribute('report_row_number', $index + 1);

            return $maintenance;
        });
    }

    public function headings(): array
    {
        return ['No', 'ID Pemeliharaan', 'ID Aset', 'Nama Aset', 'Unit', 'Jenis', 'Tanggal', 'Biaya Aktual (Rp)', 'Deskripsi', 'Jenis Pelaksana', 'Teknisi/Vendor', 'Status', 'Rekomendasi Emergency', 'Keputusan Ketua STTI', 'Catatan Keputusan', 'Kondisi Akhir'];
    }

    public function map($maintenance): array
    {
        $this->rowNumber++;
        if (! $maintenance->getAttribute('report_row_number')) $maintenance->setAttribute('report_row_number', $this->rowNumber);
        $incident = $maintenance->incident;
        $asset = $maintenance->asset;

        return $this->safeRow([
            (int) $maintenance->report_row_number,
            $maintenance->maintenance_id,
            $asset?->asset_id ?? '-',
            $asset?->batch?->name ?? $asset?->name ?? '-',
            $asset?->unit?->name ?? '-',
            $maintenance->type,
            $maintenance->maintenance_date?->format('d/m/Y') ?? '-',
            (float) $maintenance->cost,
            $maintenance->description,
            $incident?->technician_type ?? ($maintenance->technician ? 'Internal/Legacy' : '-'),
            $incident?->vendor_name ?? $incident?->technician_name ?? $maintenance->technician ?? '-',
            $maintenance->status,
            $incident?->recommendation ?? '-',
            $incident?->rector_decision ?? 'Belum diputuskan',
            $incident?->rector_notes ?? '-',
            $maintenance->completion_condition ?? '-',
        ]);
    }

    protected function summaryRows(): array
    {
        $lastDataRow = 4 + $this->totalRows;
        return [['A' => 'Total biaya pemeliharaan aktual (Rp)', 'H' => $this->totalRows === 0 ? 0 : '=SUM(H5:H'.$lastDataRow.')']];
    }

    public function columnFormats(): array
    {
        return ['G' => NumberFormat::FORMAT_TEXT, 'H' => '"Rp" #,##0;[Red]("Rp" #,##0)'];
    }

    public function columnWidths(): array
    {
        return ['A' => 8, 'B' => 22, 'C' => 23, 'D' => 34, 'E' => 25, 'F' => 20, 'G' => 18, 'H' => 27, 'I' => 54, 'J' => 24, 'K' => 30, 'L' => 26, 'M' => 48, 'N' => 30, 'O' => 50, 'P' => 26];
    }
}

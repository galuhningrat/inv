<?php

namespace App\Exports;

use App\Exports\Concerns\ReportExportSupport;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class MaintenanceCostSummaryExport implements FromArray, WithHeadings, WithTitle, WithEvents, WithCustomStartCell, WithColumnFormatting
{
    use ReportExportSupport;

    public function __construct(private array $summary, array $metadata = [])
    {
        $this->metadata = $metadata;
    }

    public function array(): array
    {
        return $this->summary['rows']->map(fn ($row) => $this->safeRow([
            $row->unit_name ?? 'Tanpa Unit', (int) $row->record_count, (float) $row->total_cost,
        ]))->all();
    }

    public function headings(): array
    {
        return ['Unit', 'Jumlah Tiket', 'Total Biaya Aktual (Rp)'];
    }

    public function title(): string
    {
        return 'Ringkasan Biaya';
    }

    protected function summaryRows(): array
    {
        return [['A' => 'Total', 'B' => (int) $this->summary['total_records'], 'C' => (float) $this->summary['total_cost']]];
    }

    public function columnFormats(): array
    {
        return ['C' => '#,##0.00;[Red](#,##0.00)'];
    }
}

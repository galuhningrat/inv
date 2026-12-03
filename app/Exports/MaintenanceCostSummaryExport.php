<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class MaintenanceCostSummaryExport implements FromArray, WithHeadings, WithTitle
{
    public function __construct(private array $summary) {}

    public function array(): array
    {
        return $this->summary['rows']->map(fn ($row) => [
            $row->unit_name ?? 'Tanpa Unit',
            (int) $row->record_count,
            (float) $row->total_cost,
        ])->all();
    }

    public function headings(): array
    {
        return ['Unit', 'Jumlah Tiket', 'Total Biaya'];
    }

    public function title(): string
    {
        return 'Ringkasan Biaya';
    }
}

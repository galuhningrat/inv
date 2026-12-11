<?php

namespace App\Exports;

use App\Exports\Concerns\ReportExportSupport;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithColumnWidths;

class FinancialExport implements FromArray, WithHeadings, WithTitle, WithEvents, WithCustomStartCell, WithColumnFormatting, WithColumnWidths
{
    use ReportExportSupport;

    public function __construct(private array $summary, array $metadata = [])
    {
        $this->metadata = $metadata;
    }

    public function array(): array
    {
        return [
            ['Jumlah aset fisik terdaftar', (int) $this->summary['total_assets']],
            ['Nilai Perolehan Inventaris Aset (Rp)', (float) $this->summary['inventory_acquisition_value']],
            ['Estimasi Nilai Pengadaan Disetujui/Cair (Rp)', (float) $this->summary['approved_procurement_estimate']],
            ['Biaya Pemeliharaan Aktual (Rp)', (float) $this->summary['maintenance_actual_cost']],
            ['Jumlah record pemeliharaan', (int) $this->summary['maintenance_records']],
            ['Nilai Ganti Rugi Ditetapkan (Rp)', (float) $this->summary['compensation_assessed']],
            ['Nilai Ganti Rugi berstatus Dibayar (Rp)', (float) $this->summary['compensation_reported_paid']],
        ];
    }

    public function headings(): array
    {
        return ['Metrik', 'Nilai'];
    }

    public function title(): string
    {
        return 'Laporan Keuangan';
    }

    protected function formatExtraCells($sheet): void
    {
        $sheet->getStyle('B5')->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle('B6:B8')->getNumberFormat()->setFormatCode('"Rp" #,##0;[Red]("Rp" #,##0)');
        $sheet->getStyle('B9')->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle('B10:B11')->getNumberFormat()->setFormatCode('"Rp" #,##0;[Red]("Rp" #,##0)');
    }

    public function columnFormats(): array
    {
        return ['B' => '"Rp" #,##0;[Red]("Rp" #,##0)'];
    }

    public function columnWidths(): array
    {
        return ['A' => 58, 'B' => 30];
    }
}

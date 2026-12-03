<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class FinancialExport implements FromArray, WithHeadings, WithTitle
{
    public function __construct(private array $summary) {}

    public function array(): array
    {
        return [
            ['Total Aset', $this->summary['total_assets']],
            ['Total Nilai Aset', 'Rp ' . number_format($this->summary['total_value'], 0, ',', '.')],
            ['Total Pengadaan Disetujui', 'Rp ' . number_format($this->summary['procurement_total'], 0, ',', '.')],
            ['Total Biaya Pemeliharaan', 'Rp ' . number_format($this->summary['maintenance_cost'], 0, ',', '.')],
            ['Rata-rata Nilai Aset', 'Rp ' . number_format($this->summary['average_value'], 0, ',', '.')],
            ['Jumlah Record Pemeliharaan', $this->summary['maintenance_records']],
        ];
    }

    public function headings(): array
    {
        return ['Keterangan', 'Nilai'];
    }

    public function title(): string
    {
        return 'Laporan Keuangan';
    }
}

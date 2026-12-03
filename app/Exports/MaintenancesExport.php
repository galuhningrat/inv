<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MaintenancesExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private Collection $maintenances) {}

    public function collection()
    {
        return $this->maintenances;
    }

    public function headings(): array
    {
        return [
            'No', 'ID Maintenance', 'Nama Aset', 'Jenis Pemeliharaan',
            'Tanggal', 'Biaya', 'Deskripsi', 'Teknisi', 'Status', 'Dicatat Oleh',
        ];
    }

    public function map($maintenance): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $maintenance->maintenance_id,
            $maintenance->asset->batch->name ?? '-',
            $maintenance->type,
            $maintenance->maintenance_date ? $maintenance->maintenance_date->format('d/m/Y') : '-',
            'Rp '.number_format($maintenance->cost, 0, ',', '.'),
            $maintenance->description,
            $maintenance->technician,
            $maintenance->status,
            $maintenance->recorder->name ?? '-',
        ];
    }
}

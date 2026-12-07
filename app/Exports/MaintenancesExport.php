<?php

namespace App\Exports;

use App\Exports\Concerns\ReportExportSupport;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class MaintenancesExport implements FromCollection, WithHeadings, WithMapping, WithEvents, WithCustomStartCell, WithColumnFormatting
{
    use ReportExportSupport;

    public function __construct(private Collection $maintenances, array $metadata = [])
    {
        $this->metadata = $metadata;
    }

    public function collection(): Collection
    {
        return $this->maintenances->values()->map(function ($maintenance, $index) {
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
        $lastDataRow = 4 + $this->maintenances->count();
        return [['A' => 'Total biaya pemeliharaan aktual (Rp)', 'H' => $this->maintenances->isEmpty() ? 0 : '=SUM(H5:H'.$lastDataRow.')']];
    }

    public function columnFormats(): array
    {
        return ['H' => '#,##0.00;[Red](#,##0.00)'];
    }
}

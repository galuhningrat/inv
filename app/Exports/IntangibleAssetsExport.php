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
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class IntangibleAssetsExport implements FromCollection, WithHeadings, WithMapping, WithTitle, WithEvents, WithCustomStartCell, WithColumnFormatting
{
    use ReportExportSupport;

    public function __construct(private Collection $assets, array $metadata = [])
    {
        $this->metadata = $metadata;
    }

    public function collection(): Collection
    {
        return $this->assets;
    }

    public function headings(): array
    {
        return ['Kode Aset', 'Nama', 'Kategori', 'Vendor', 'Unit', 'Penanggung Jawab', 'Tanggal Aktivasi', 'Jenis Lisensi', 'Tanggal Kedaluwarsa', 'Status Tersimpan', 'Indikator Masa Berlaku'];
    }

    public function map($asset): array
    {
        return $this->safeRow([
            $asset['asset_code'] ?? '-', $asset['name'] ?? '-', $asset['category'] ?? '-', $asset['vendor'] ?? '-',
            $asset['unit_name'] ?? '-', $asset['pic_name'] ?? '-', $asset['activation_date']?->format('d/m/Y') ?? '-',
            $asset['license_type'] ?? '-', $asset['expiry_date']?->format('d/m/Y') ?? '-', $asset['status'] ?? '-',
            $asset['expiry_indicator'] ?? '-',
        ]);
    }

    public function title(): string
    {
        return 'Aset Non-Fisik';
    }

    protected function summaryRows(): array
    {
        return [['A' => 'Total aset non-fisik', 'B' => $this->assets->count()]];
    }

    public function columnFormats(): array
    {
        return ['G' => NumberFormat::FORMAT_DATE_DDMMYYYY, 'I' => NumberFormat::FORMAT_DATE_DDMMYYYY];
    }
}

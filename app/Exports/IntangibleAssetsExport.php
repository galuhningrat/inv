<?php

namespace App\Exports;

use App\Exports\Concerns\ReportExportSupport;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Builder;
use App\Models\IntangibleAsset;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class IntangibleAssetsExport implements FromQuery, WithHeadings, WithMapping, WithTitle, WithEvents, WithCustomStartCell, WithColumnFormatting, WithColumnWidths
{
    use ReportExportSupport;

    private int $totalRows = 0;

    public function __construct(private $assets, array $metadata = [])
    {
        $this->metadata = $metadata;
        $this->totalRows = (int) ($metadata['totalRows'] ?? ($assets instanceof Collection ? $assets->count() : 0));
    }

    public function query(): Builder
    {
        if ($this->assets instanceof Builder) return clone $this->assets;
        $ids = $this->assets instanceof Collection ? $this->assets->pluck('id')->filter()->all() : [];
        return IntangibleAsset::query()->whereIn('id', $ids)->with(['unit:id,name', 'pic:id,name']);
    }

    public function collection(): Collection
    {
        return $this->assets instanceof Collection ? $this->assets : collect();
    }

    public function headings(): array
    {
        return ['Kode Aset', 'Nama', 'Kategori', 'Vendor', 'Unit', 'Penanggung Jawab', 'Tanggal Aktivasi', 'Jenis Lisensi', 'Tanggal Kedaluwarsa', 'Status Tersimpan', 'Indikator Masa Berlaku'];
    }

    public function map($asset): array
    {
        if ($asset instanceof IntangibleAsset) {
            $today = now(config('app.timezone', 'Asia/Jakarta'))->startOfDay();
            $days = $asset->expiry_date ? $today->diffInDays($asset->expiry_date->copy()->startOfDay(), false) : null;
            $asset = [
                'asset_code' => $asset->asset_code, 'name' => $asset->name, 'category' => $asset->category,
                'vendor' => $asset->vendor, 'unit_name' => $asset->unit?->name, 'pic_name' => $asset->pic?->name,
                'activation_date' => $asset->activation_date, 'license_type' => $asset->license_type,
                'expiry_date' => $asset->expiry_date, 'status' => $asset->status,
                'expiry_indicator' => $days === null ? 'Tidak ditentukan' : ($days < 0 ? 'Kedaluwarsa' : (($asset->reminder_days !== null && $days <= $asset->reminder_days) ? 'Akan berakhir' : 'Masih berlaku')),
            ];
        }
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
        return [['A' => 'Total aset non-fisik', 'B' => $this->totalRows]];
    }

    public function columnFormats(): array
    {
        return ['G' => NumberFormat::FORMAT_TEXT, 'I' => NumberFormat::FORMAT_TEXT];
    }

    public function columnWidths(): array
    {
        return ['A' => 22, 'B' => 34, 'C' => 22, 'D' => 28, 'E' => 25, 'F' => 28, 'G' => 18, 'H' => 20, 'I' => 18, 'J' => 20, 'K' => 24];
    }
}

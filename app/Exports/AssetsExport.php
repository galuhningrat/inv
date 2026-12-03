<?php

namespace App\Exports;

use App\Models\Asset;
use App\Models\AssetType;
use App\Support\AssetSensitiveData;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AssetsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $assets;

    public function __construct($assets = null)
    {
        $this->assets = $assets;
    }

    public function collection()
    {
        if ($this->assets) {
            return AssetSensitiveData::maskCollection($this->assets, Auth::user());
        }

        return AssetSensitiveData::maskCollection(Asset::with(['batch.assetType'])->get(), Auth::user());
    }

    public function headings(): array
    {
        return [
            'No',
            'ID Aset',
            'Nama Aset',
            'Jenis',
            'Merek',
            'Nomor Seri',
            'Harga',
            'Tanggal Pembelian',
            'Lokasi',
            'Kondisi',
            'Status',
            'Spesifikasi Batch (Kategori)',
            'Spesifikasi Unit (Kategori)',
        ];
    }

    public function map($asset): array
    {
        static $no = 0;
        $no++;

        $name = $asset->name ?? $asset->batch->name ?? '-';
        $brand = $asset->brand ?? $asset->batch->brand ?? '-';
        $price = $asset->batch->price;
        $purchaseDate = $asset->purchase_date ?? $asset->batch->purchase_date ?? null;
        $assetTypeName = $asset->assetType->name ?? $asset->batch->assetType->name ?? '-';

        // 🔥 AMBIL SPESIFIKASI DINAMIS (JSON) 🔥
        $batchSpecs = '-';
        $unitSpecs = '-';

        if ($asset->batch && $asset->batch->assetType) {
            $schema = AssetType::getSchema($asset->batch->assetType->code);

            // Format Data Batch
            if (!empty($asset->batch->category_data) && is_array($asset->batch->category_data)) {
                $specs = [];
                foreach ($asset->batch->category_data as $key => $val) {
                    if (!empty($val) && isset($schema[$key]['label'])) {
                        $label = $schema[$key]['label'];
                        if (($schema[$key]['type'] ?? null) === 'file') {
                            continue;
                        }
                        $value = is_array($val) ? implode(', ', $val) : $val;
                        $specs[] = "{$label}: {$value}";
                    }
                }
                if (count($specs) > 0) {
                    $batchSpecs = implode(' | ', $specs);
                }
            }

            // Format Data Unit
            if (!empty($asset->unit_data) && is_array($asset->unit_data)) {
                $specs = [];
                foreach ($asset->unit_data as $key => $val) {
                    if (!empty($val) && isset($schema[$key]['label'])) {
                        $label = $schema[$key]['label'];
                        if (($schema[$key]['type'] ?? null) === 'file') {
                            continue;
                        }
                        $value = is_array($val) ? implode(', ', $val) : $val;
                        $specs[] = "{$label}: {$value}";
                    }
                }
                if (count($specs) > 0) {
                    $unitSpecs = implode(' | ', $specs);
                }
            }
        }

        return [
            $no,
            $asset->asset_id ?? '-',
            $name,
            $assetTypeName,
            $brand,
            $asset->serial_number ?? 'Terbatas',
            $price === null ? 'Terbatas' : 'Rp ' . number_format($price, 0, ',', '.'),
            $purchaseDate ? $purchaseDate->format('d/m/Y') : ($price === null ? 'Terbatas' : '-'),
            $asset->location ?? '-',
            $asset->condition ?? '-',
            $asset->status ?? '-',
            $batchSpecs,
            $unitSpecs,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }
}

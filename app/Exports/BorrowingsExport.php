<?php

namespace App\Exports;

use App\Exports\Concerns\ReportExportSupport;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Borrowing;
use App\Models\BorrowingItem;
use Generator;
use Maatwebsite\Excel\Concerns\FromGenerator;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BorrowingsExport implements FromGenerator, WithHeadings, WithMapping, WithEvents, WithCustomStartCell, WithColumnFormatting, WithColumnWidths
{
    use ReportExportSupport;

    private int $totalTransactions = 0;

    public function __construct(private $borrowings, array $metadata = [])
    {
        $this->metadata = $metadata;
        $this->totalTransactions = (int) ($metadata['totalRows'] ?? ($borrowings instanceof Collection ? $borrowings->count() : 0));
    }

    public function generator(): Generator
    {
        $borrowings = $this->borrowings instanceof Builder ? (clone $this->borrowings)->lazyById(200, 'id', 'id') : ($this->borrowings instanceof Collection ? $this->borrowings : collect());
        foreach ($borrowings as $borrowing) {
            $items = $borrowing->items;
            if ($items->isEmpty() && $borrowing->asset) {
                $items = collect([(object) [
                    'asset_name_snapshot' => $borrowing->asset->batch?->name,
                    'asset_code_snapshot' => $borrowing->asset->asset_id,
                    'requested_quantity' => 1,
                    'handed_over_quantity' => 1,
                    'returned_quantity' => $borrowing->status === 'Selesai' ? 1 : 0,
                    'item_note' => 'Data legacy',
                ]]);
            }
            if ($items->isEmpty()) {
                $items = collect([null]);
            }
            foreach ($items as $index => $item) {
                yield (object) ['borrowing' => $borrowing, 'item' => $item, 'first_item' => $index === 0];
            }
        }
    }

    public function collection(): Collection
    {
        return collect(iterator_to_array($this->generator(), false));
    }

    public function headings(): array
    {
        return ['ID Peminjaman', 'Peminjam', 'Jabatan', 'Unit/Organisasi Pemohon', 'Tanggal Pinjam', 'Wajib Kembali', 'Pengembalian Aktual', 'Status Tersimpan', 'Terlambat (Dinamis)', 'Kode Aset', 'Nama Aset', 'Qty Disetujui', 'Qty Diserahkan', 'Qty Dikembalikan', 'Catatan Item', 'Ganti Rugi Ditetapkan (Rp)', 'Status Ganti Rugi', 'Status Sanksi Akademik', 'Catatan Sanksi'];
    }

    public function map($row): array
    {
        $borrowing = $row->borrowing;
        $item = $row->item;
        $asset = $item?->asset;
        return $this->safeRow([
            $borrowing->borrowing_id,
            $borrowing->borrower_name,
            $borrowing->borrower_role,
            $borrowing->requester_unit_snapshot ?? $borrowing->requesterUnit?->name ?? '-',
            $borrowing->borrow_date?->format('d/m/Y') ?? '-',
            $borrowing->return_date?->format('d/m/Y') ?? '-',
            $borrowing->actual_return_date?->format('d/m/Y') ?? '-',
            $borrowing->status,
            $borrowing->isLateForReport() ? 'Ya' : 'Tidak',
            $item?->asset_code_snapshot ?? $asset?->asset_id ?? '-',
            $item?->asset_name_snapshot ?? $asset?->batch?->name ?? '-',
            (int) ($item?->approved_quantity ?? 1),
            (int) ($item?->handed_over_quantity ?? 0),
            (int) ($item?->returned_quantity ?? 0),
            $item?->item_note ?? '-',
            $row->first_item && $borrowing->compensation_required ? (float) ($borrowing->compensation_amount ?? 0) : null,
            $row->first_item ? ($borrowing->compensation_status ?? 'Belum ditetapkan') : null,
            $row->first_item ? ($borrowing->academic_sanction_status ?? 'Belum dicatat') : null,
            $row->first_item ? ($borrowing->academic_sanction_notes ?? '-') : null,
        ]);
    }

    protected function summaryRows(): array
    {
        if ($this->borrowings instanceof Builder) {
            $ids = (clone $this->borrowings)->select('borrowings.id');
            $itemCount = BorrowingItem::query()->whereIn('borrowing_id', $ids)->count();
            $noItemCount = Borrowing::query()->whereIn('id', $ids)->doesntHave('items')->count();
            $itemRows = $itemCount + $noItemCount;
        } else {
            $itemRows = $this->collection()->count();
        }
        return [[
            'A' => 'Total transaksi',
            'B' => $this->totalTransactions,
            'C' => 'Total baris item',
            'D' => $itemRows,
        ]];
    }

    public function columnFormats(): array
    {
        return ['E' => \PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT, 'F' => \PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT, 'G' => \PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT, 'P' => '"Rp" #,##0;[Red]("Rp" #,##0)'];
    }

    public function columnWidths(): array
    {
        return ['A' => 23, 'B' => 28, 'C' => 20, 'D' => 30, 'E' => 18, 'F' => 18, 'G' => 18, 'H' => 21, 'I' => 18, 'J' => 24, 'K' => 36, 'L' => 16, 'M' => 16, 'N' => 17, 'O' => 44, 'P' => 26, 'Q' => 22, 'R' => 24, 'S' => 48];
    }
}

<?php

namespace App\Exports;

use App\Exports\Concerns\ReportExportSupport;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BorrowingsExport implements FromCollection, WithHeadings, WithMapping, WithEvents, WithCustomStartCell, WithColumnFormatting
{
    use ReportExportSupport;

    public function __construct(private Collection $borrowings, array $metadata = [])
    {
        $this->metadata = $metadata;
    }

    public function collection(): Collection
    {
        $rows = collect();
        foreach ($this->borrowings as $borrowing) {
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
                $rows->push((object) ['borrowing' => $borrowing, 'item' => $item, 'first_item' => $index === 0]);
            }
        }

        return $rows->values();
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
        return [[
            'A' => 'Total transaksi',
            'B' => $this->borrowings->count(),
            'C' => 'Total baris item',
            'D' => $this->collection()->count(),
        ]];
    }

    public function columnFormats(): array
    {
        return ['P' => '#,##0.00;[Red](#,##0.00)'];
    }
}

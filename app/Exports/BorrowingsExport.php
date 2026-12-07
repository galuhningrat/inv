<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BorrowingsExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private Collection $borrowings) {}

    public function collection()
    {
        return $this->borrowings;
    }

    public function headings(): array
    {
        return [
            'No', 'ID Peminjaman', 'Daftar Aset', 'Peminjam', 'Jabatan',
            'Tanggal Pinjam', 'Tanggal Kembali', 'Tanggal Aktual Kembali',
            'Tujuan', 'Status', 'Disetujui Oleh',
        ];
    }

    public function map($borrowing): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $borrowing->borrowing_id,
            $borrowing->items->map(fn ($item) => ($item->asset_name_snapshot ?? $item->asset?->batch?->name ?? '-').' ['.($item->asset_code_snapshot ?? $item->asset?->asset_id ?? '-').']')->implode('; ')
                ?: ($borrowing->asset?->batch?->name ?? '-'),
            $borrowing->borrower_name,
            $borrowing->borrower_role,
            $borrowing->borrow_date ? $borrowing->borrow_date->format('d/m/Y') : '-',
            $borrowing->return_date ? $borrowing->return_date->format('d/m/Y') : '-',
            $borrowing->actual_return_date ? $borrowing->actual_return_date->format('d/m/Y') : '-',
            $borrowing->purpose,
            $borrowing->status,
            $borrowing->approver->name ?? '-',
        ];
    }
}

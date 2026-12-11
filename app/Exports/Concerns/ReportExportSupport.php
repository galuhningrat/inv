<?php

namespace App\Exports\Concerns;

use Maatwebsite\Excel\Events\AfterSheet;

trait ReportExportSupport
{
    protected array $metadata = [];

    public function startCell(): string
    {
        return 'A4';
    }

    public function registerEvents(): array
    {
        return [AfterSheet::class => function (AfterSheet $event): void {
            $filters = $this->metadata['filters'] ?? [];
            $start = $filters['start_date'] ?? 'Awal data';
            $end = $filters['end_date'] ?? 'Saat ini';
            $event->sheet->setCellValue('A1', 'Cakupan unit');
            $event->sheet->setCellValue('B1', $this->safeRow([$this->metadata['unitLabel'] ?? 'Semua unit sesuai kewenangan'])[0]);
            $event->sheet->setCellValue('A2', 'Periode');
            $event->sheet->setCellValue('B2', $this->safeRow([$start.' s.d. '.$end])[0]);
            if (! empty($filters['category'])) {
                $event->sheet->setCellValue('C1', 'Kategori');
                $event->sheet->setCellValue('D1', $this->safeRow([$filters['category']])[0]);
            }
            $event->sheet->getStyle('A4:Z4')->getFont()->setBold(true);
            $lastColumn = $event->sheet->getHighestColumn();
            $event->sheet->getStyle('A4:'.$lastColumn.'4')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF1F3A5F');
            $event->sheet->getStyle('A4:'.$lastColumn.'4')->getFont()->getColor()->setARGB('FFFFFFFF');
            $event->sheet->freezePane('A5');
            $event->sheet->setAutoFilter('A4:'.$event->sheet->getHighestColumn().'4');
            $row = $event->sheet->getHighestRow() + 1;
            foreach ($this->summaryRows() as $summary) {
                foreach ($summary as $column => $value) {
                    $event->sheet->setCellValue($column.$row, $value);
                }
                $row++;
            }
            $lastRow = $event->sheet->getHighestRow();
            if ($lastRow >= 5) {
                $event->sheet->getStyle('A5:'.$lastColumn.$lastRow)->getAlignment()->setWrapText(true)->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP);
            }
            $event->sheet->getStyle('A4:'.$lastColumn.$lastRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)->getColor()->setARGB('FFD1D5DB');
            $this->formatExtraCells($event->sheet);
        }];
    }

    protected function summaryRows(): array
    {
        return [];
    }

    protected function formatExtraCells($sheet): void
    {
        // Individual exports may apply row-specific number formats.
    }

    protected function safeRow(array $values): array
    {
        return array_map(function ($value) {
            if (! is_string($value)) {
                return $value;
            }

            if (trim($value) === '-' || trim($value) === '—') {
                return $value;
            }

            return preg_match('/^\s*[=+@-]/u', $value) ? "'".$value : $value;
        }, $values);
    }
}

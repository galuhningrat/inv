<?php

namespace Tests\Feature;

use App\Support\MaintenancePerformerLabel;
use Tests\TestCase;

class ReportPresentationTest extends TestCase
{
    public function test_non_physical_category_filter_is_inside_its_report_card_and_conditionally_submitted(): void
    {
        $source = file_get_contents(resource_path('views/reports/index.blade.php'));
        $cardStart = strpos($source, 'report-card-intangible');
        $filter = strpos($source, 'id="report_category"');
        $cardEnd = strpos($source, '@endcan', $cardStart);

        $this->assertNotFalse($cardStart);
        $this->assertNotFalse($filter);
        $this->assertNotFalse($cardEnd);
        $this->assertGreaterThan($cardStart, $filter);
        $this->assertLessThan($cardEnd, $filter);
        $this->assertStringContainsString('type === \'intangible\' && category', $source);
        $this->assertStringContainsString("type === 'intangible' ? (document.getElementById('report_category')?.value || '') : ''", $source);
    }

    public function test_browser_print_waits_for_letterhead_and_continues_safely_on_load_failure(): void
    {
        $source = file_get_contents(resource_path('views/reports/preview.blade.php'));

        $this->assertStringContainsString("asset('assets/kop-surat-stti-asli.jpg')", $source);
        $this->assertStringContainsString('class="print-only print-letterhead"', $source);
        $this->assertStringContainsString('@media print', $source);
        $this->assertStringContainsString('image.decode()', $source);
        $this->assertStringContainsString("image.addEventListener('error', finish", $source);
        $this->assertStringContainsString('print-image-unavailable', $source);
        $this->assertStringContainsString('if (reportPrintInProgress) return;', $source);
        $this->assertLessThan(strpos($source, 'window.print();'), strpos($source, 'await waitForPrintImage(letterhead)'));
    }

    public function test_borrowing_pdf_uses_readable_headers_and_balanced_columns(): void
    {
        $html = view('reports.pdf.borrowings', [
            'data' => collect(),
            'title' => 'Laporan Peminjaman',
            'user' => (object) ['name' => 'Admin Test', 'level' => 'Admin'],
            'filters' => [],
            'unitLabel' => 'Semua Unit',
            'printedAt' => now(),
        ])->render();

        $this->assertStringContainsString('Unit / Org.', $html);
        $this->assertStringContainsString('Rincian Item &amp; Pengembalian', $html);
        $this->assertStringNotContainsString('Unit/Organisasi', $html);
        $this->assertStringNotContainsString('Rincian Item dan Pengembalian', $html);
        preg_match_all('/<col style="width:(\d+)%">/', $html, $matches);
        $this->assertSame(9, count($matches[1]));
        $this->assertSame(100, array_sum(array_map('intval', $matches[1])));
    }

    public function test_maintenance_labels_are_shared_and_normalized_without_changing_source_values(): void
    {
        $this->assertSame('Internal', MaintenancePerformerLabel::normalize(null));
        $this->assertSame('Internal', MaintenancePerformerLabel::normalize('Internal/Legacy'));
        $this->assertSame('Internal', MaintenancePerformerLabel::normalize('Internal'));
        $this->assertSame('Vendor Eksternal', MaintenancePerformerLabel::normalize('Eksternal'));
        $this->assertSame('Vendor Eksternal', MaintenancePerformerLabel::normalize('Vendor Eksternal'));

        $preview = file_get_contents(resource_path('views/reports/preview.blade.php'));
        $pdf = file_get_contents(resource_path('views/reports/pdf/maintenance.blade.php'));
        $invocation = 'MaintenancePerformerLabel::normalize($incident?->technician_type)';
        $this->assertStringContainsString($invocation, $preview);
        $this->assertStringContainsString($invocation, $pdf);
        $this->assertStringNotContainsString("'Internal/Legacy'", $preview);
        $this->assertStringNotContainsString("'Internal/Legacy'", $pdf);
    }
}

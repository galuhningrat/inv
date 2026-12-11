<?php

namespace Tests\Feature;

use App\Models\AssetBatch;
use App\Models\AssetCategory;
use App\Models\AssetType;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ReportPdfScaleBenchmarkTest extends TestCase
{
    use DatabaseTransactions;

    public function test_synthetic_asset_pdf_scales_at_100_500_1000_and_5422_units(): void
    {
        $category = AssetCategory::firstOrCreate(['code' => 'BMR'], ['name' => 'Benchmark', 'is_active' => true]);
        $type = AssetType::firstOrCreate(['code' => 'BMA'], ['name' => 'Benchmark Asset', 'asset_category_id' => $category->id]);
        $sizes = [100, 500, 1000, 5422];
        $units = [];

        foreach ($sizes as $size) {
            $unit = Unit::factory()->create(['name' => 'PDF Benchmark '.$size, 'category' => 'Benchmark']);
            $units[$size] = $unit;
            $batch = AssetBatch::forceCreate([
                'asset_type_id' => $type->id,
                'name' => 'Synthetic '.$size.' unit batch',
                'brand' => 'Benchmark',
                'price' => 125000,
                'purchase_date' => '2026-01-15',
            ]);

            for ($offset = 0; $offset < $size; $offset += 500) {
                $rows = [];
                $limit = min(500, $size - $offset);
                for ($index = 0; $index < $limit; $index++) {
                    $sequence = $offset + $index + 1;
                    $code = 'BMR/'.$size.'/'.str_pad((string) $sequence, 5, '0', STR_PAD_LEFT);
                    $rows[] = [
                        'asset_batch_id' => $batch->id,
                        'asset_id' => $code,
                        'serial_number' => 'SN-'.$size.'-'.$sequence,
                        'unit_id' => $unit->id,
                        'location' => 'Ruang Benchmark '.($sequence % 20),
                        'condition' => ['Baik', 'Rusak Ringan', 'Rusak Berat'][$sequence % 3],
                        'status' => 'Tersedia',
                        'qr_code' => 'QR-'.$size.'-'.$sequence,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
                DB::table('assets')->insert($rows);
            }
        }

        $admin = User::factory()->create(['level' => 'Admin']);
        $results = [];
        foreach ($sizes as $size) {
            if (function_exists('memory_reset_peak_usage')) {
                memory_reset_peak_usage();
            }
            $startedAt = hrtime(true);
            $filename = $size > 500 ? 'laporan-assets-ringkasan.pdf' : 'laporan-assets-rincian-bagian-1-dari-1.pdf';
            $response = $this->actingAs($admin)->get(route('reports.export.pdf', [
                'type' => 'assets', 'unit_id' => $units[$size]->id,
            ]))->assertDownload($filename);
            $elapsedMs = (hrtime(true) - $startedAt) / 1_000_000;
            $pdfContent = $response->getContent();
            $pdfBytes = strlen($pdfContent);
            preg_match_all('/\/Type\s*\/Page\b/', $pdfContent, $matches);
            $results[] = [
                'units' => $size,
                'mode' => $size > 500 ? 'summary' : 'detail',
                'duration_ms' => round($elapsedMs, 1),
                'peak_memory_mb' => round(memory_get_peak_usage(true) / 1024 / 1024, 1),
                'pdf_bytes' => $pdfBytes,
                'page_objects' => count($matches[0]),
            ];
            $this->assertGreaterThan(0, $pdfBytes);
            $this->assertGreaterThanOrEqual(1, count($matches[0]));
        }

        $partResponse = $this->actingAs($admin)->get(route('reports.export.pdf', [
            'type' => 'assets', 'unit_id' => $units[5422]->id, 'mode' => 'detail', 'part' => 11,
        ]))->assertDownload('laporan-assets-rincian-bagian-11-dari-11.pdf');
        $this->assertGreaterThan(0, strlen($partResponse->getContent()));

        fwrite(STDERR, "REPORT_PDF_BENCHMARK ".json_encode($results, JSON_UNESCAPED_SLASHES).PHP_EOL);
    }
}

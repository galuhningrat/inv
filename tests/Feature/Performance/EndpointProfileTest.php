<?php

namespace Tests\Feature\Performance;

use App\Models\Asset;
use App\Models\AssetBatch;
use App\Models\AssetCategory;
use App\Models\AssetType;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class EndpointProfileTest extends TestCase
{
    use DatabaseTransactions;

    public function test_profile_primary_index_endpoints_and_emit_measured_samples(): void
    {
        $this->assertSame('testing', app()->environment());
        $this->assertSame('pgsql', DB::connection()->getDriverName());
        $user = User::factory()->create(['level' => 'Admin', 'status' => 'Aktif']);
        $unit = Unit::factory()->create(['name' => 'Performance Fixture Unit']);
        $category = AssetCategory::firstOrCreate(['code' => 'PFT'], ['name' => 'Performance Fixture', 'is_active' => true]);
        $type = AssetType::firstOrCreate(['code' => 'PFT'], ['name' => 'Performance Fixture', 'asset_category_id' => $category->id]);
        $batch = AssetBatch::forceCreate([
            'asset_type_id' => $type->id, 'name' => 'Synthetic 100 asset batch',
            'price' => 250000, 'purchase_date' => now()->subYear(),
        ]);

        for ($i = 1; $i <= 100; $i++) {
            Asset::forceCreate([
                'asset_id' => sprintf('PFT/%s/%04d', $unit->id, $i), 'asset_batch_id' => $batch->id,
                'serial_number' => sprintf('PFT-SN-%s-%04d', $unit->id, $i), 'unit_id' => $unit->id,
                'location' => 'Synthetic Lab', 'condition' => 'Baik', 'status' => 'Tersedia',
                'qr_code' => sprintf('PFT-QR-%s-%04d', $unit->id, $i),
            ]);
        }

        $paths = [
            '/dashboard', '/assets-inv', '/requests', '/borrowings',
            '/maintenances', '/reports', '/qrcodes', '/activity-logs',
        ];
        $samples = [];
        DB::listen(function (QueryExecuted $query) use (&$samples): void {
            $samples['active']['queries']++;
            $samples['active']['query_ms'] += $query->time;
        });

        foreach ($paths as $path) {
            $pathSamples = [];
            // One cold request followed by seven warm requests; retain each request's DB event totals.
            for ($iteration = 0; $iteration < 8; $iteration++) {
                $samples['active'] = ['queries' => 0, 'query_ms' => 0.0];
                if (function_exists('memory_reset_peak_usage')) {
                    memory_reset_peak_usage();
                }
                $beforeMemory = memory_get_usage(false);
                $started = hrtime(true);
                $response = $this->actingAs($user)->get($path);
                $durationMs = (hrtime(true) - $started) / 1_000_000;
                $response->assertOk();
                $pathSamples[] = [
                    'backend_ms' => round($durationMs, 2),
                    'queries' => $samples['active']['queries'],
                    'query_ms' => round($samples['active']['query_ms'], 2),
                    'response_bytes' => strlen($response->getContent()),
                    'peak_memory_delta_bytes' => max(0, memory_get_peak_usage(false) - $beforeMemory),
                ];
            }

            $warm = array_slice($pathSamples, 1);
            $times = array_column($warm, 'backend_ms');
            sort($times);
            $median = $times[(int) floor((count($times) - 1) / 2)];
            $p95 = $times[(int) ceil(count($times) * .95) - 1];
            $pathResult = [
                'cold' => $pathSamples[0], 'warm_median_ms' => $median, 'warm_p95_ms' => $p95,
                'warm_query_counts' => array_column($warm, 'queries'),
                'warm_query_ms' => array_column($warm, 'query_ms'),
                'response_bytes' => array_column($warm, 'response_bytes'),
                'peak_memory_delta_bytes' => array_column($warm, 'peak_memory_delta_bytes'),
            ];
            fwrite(STDERR, "PERF_PROFILE " . $path . ' ' . json_encode($pathResult, JSON_UNESCAPED_SLASHES) . PHP_EOL);
            $this->assertCount(7, $warm);
        }
    }
}

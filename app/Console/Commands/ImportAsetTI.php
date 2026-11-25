<?php

namespace App\Console\Commands;

use App\Models\Asset;
use App\Models\AssetBatch;
use App\Models\AssetCategory;
use App\Models\AssetType;
use App\Models\QrCode;
use App\Models\Unit;
use App\Models\User;
use App\Services\AssetClassifier;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportAsetTI extends Command
{
    protected $signature = 'import:aset-ti
        {--dry-run : Uji coba tanpa menulis ke DB}
        {--review-out=storage/app/import-review.csv : Output CSV review}';

    protected $description = 'Import data Aset TI dari CSV ke SINADAS (skema 9 kategori baru)';

    public function handle(AssetClassifier $classifier)
    {
        $db = DB::connection()->getDatabaseName();
        $this->info("🔗 Database: {$db}");
        $dryRun = $this->option('dry-run');

        if (str_contains($db, 'testing')) {
            $this->error('❌ Database TESTING. Berhenti.');
            return;
        }

        // Pastikan AssetType fallback ada (HANYA JIKA BUKAN DRY-RUN)
        if (! $dryRun) {
            $this->ensureFallbackTypes();
            if (! $this->confirm("Lanjut import ke {$db}?")) {
                return;
            }
        }

        $file = storage_path('app/aset_ti.csv');
        if (! file_exists($file)) {
            $this->error("❌ File tidak ada: {$file}");
            return;
        }

        $handle = fopen($file, 'r');
        if (! $handle) return;

        // Unit
        $unitTI = Unit::firstOrCreate(
            ['name' => 'Teknik Informatika'],
            ['category' => 'Akademik', 'type' => 'prodi', 'asset_id_code' => 'TI']
        );
        $unitLab = Unit::firstOrCreate(
            ['name' => 'Laboratorium Komputer'],
            ['category' => 'Akademik', 'type' => 'laboratorium', 'asset_id_code' => 'TI']
        );

        $row = 0;
        $success = 0;
        $skip = 0;
        $stats = ['HIGH' => 0, 'MEDIUM' => 0, 'LOW' => 0];
        $catStats = [];
        $reviewRows = [];

        while (($data = fgetcsv($handle, 10000, ',')) !== false) {
            $row++;
            if ($row <= 4 || empty(trim($data[0] ?? '')) || empty(trim($data[2] ?? ''))) {
                continue;
            }

            try {
                $kodeBarang    = trim($data[1] ?? '');
                $namaBarang    = trim($data[2] ?? '');
                $kategoriExcel = trim($data[3] ?? '');
                $merk          = trim($data[4] ?? '');
                $spesifikasi   = trim($data[5] ?? '');
                $jumlah        = max(1, (int) ($data[6] ?? 1));

                preg_match('/\b(20\d{2}|19\d{2})\b/', trim($data[8] ?? ''), $ym);
                $tahun = $ym[1] ?? date('Y');

                $price = (int) preg_replace('/[^0-9]/', '', $data[9] ?? '0');

                $kondisi = trim($data[11] ?? 'Baik');
                if (! in_array($kondisi, ['Baik', 'Rusak Ringan', 'Rusak Berat'])) {
                    $kondisi = 'Baik';
                }

                $picName    = trim($data[13] ?? '');
                $lokasiStr  = trim($data[14] ?? '');
                $keterangan = trim($data[15] ?? '');

                // ── Klasifikasi ──
                $class = $classifier->classify([
                    'kode' => $kodeBarang,
                    'nama' => $namaBarang,
                    'merk' => $merk,
                    'spesifikasi' => $spesifikasi,
                    'kategori_excel' => $kategoriExcel,
                    'lokasi' => $lokasiStr,
                ]);

                $stats[$class['confidence']]++;
                $catStats[$class['type_code']] = ($catStats[$class['type_code']] ?? 0) + 1;

                // ── Pastikan AssetType ada, atau siapkan dummy untuk dry-run ──
                $assetType = AssetType::where('code', $class['type_code'])->first();

                if (! $assetType && ! $dryRun) {
                    $assetType = $this->createAssetType($class['type_code']);
                    if (! $assetType) {
                        throw new \Exception("Tidak bisa membuat AssetType '{$class['type_code']}' (kategori induk tidak ditemukan)");
                    }
                } elseif (! $assetType && $dryRun) {
                    // Dummy object agar script tidak crash saat dry-run
                    $assetType = new AssetType(['id' => 999, 'code' => $class['type_code'], 'name' => $class['type_code']]);
                }

                // ── Subkategori ──
                $subData = $classifier->detectSubcategory(
                    $class['type_code'],
                    $namaBarang,
                    $kodeBarang,
                    $spesifikasi
                );
                if (! empty($keterangan)) {
                    $subData['keterangan_tambahan'] = $keterangan;
                }

                // ── Split batch vs unit via schema ──
                $schema = AssetType::getSchema($assetType->code) ?: [];
                $batchData = [];
                $unitData = [];
                foreach ($subData as $key => $value) {
                    if (isset($schema[$key]['in_unit']) && $schema[$key]['in_unit'] === true) {
                        $unitData[$key] = $value;
                    } else {
                        $batchData[$key] = $value;
                    }
                }

                // ── Unit lokasi & PIC ──
                $lowerLokasi = strtolower($lokasiStr);
                $unitId = (str_contains($lowerLokasi, 'lab') || str_contains($lowerLokasi, 'laboratorium'))
                    ? $unitLab->id : $unitTI->id;

                $picId = null;
                if (! empty($picName)) {
                    $picId = User::where('name', 'LIKE', "%{$picName}%")->first()?->id;
                }

                // ── Review log (LOW confidence) ──
                if ($class['confidence'] === 'LOW') {
                    $reviewRows[] = [
                        'row' => $row,
                        'kode' => $kodeBarang,
                        'nama' => $namaBarang,
                        'merk' => $merk,
                        'kategori_excel' => $kategoriExcel,
                        'predicted_type' => $class['type_code'],
                        'confidence' => $class['confidence'],
                        'scores' => json_encode($class['scores']),
                        'reasons' => implode(' | ', $class['reasons']),
                    ];
                }

                // ── Dry run ──
                if ($dryRun) {
                    $icon = match ($class['confidence']) {
                        'HIGH' => '✅',
                        'MEDIUM' => '🟡',
                        'LOW' => '⚠️ '
                    };
                    $this->line(sprintf(
                        "  %s Row %d: %-40s → %s [%s]",
                        $icon,
                        $row,
                        mb_substr($namaBarang, 0, 40),
                        $class['type_code'],
                        $class['confidence']
                    ));
                    $success++;
                    continue;
                }

                // ── Create Batch ──
                $batch = AssetBatch::create([
                    'asset_type_id' => $assetType->id,
                    'name' => $namaBarang,
                    'brand' => $merk ?: null,
                    'model' => null,
                    'price' => $price,
                    'purchase_date' => "{$tahun}-01-01",
                    'funding_source' => null,
                    'category_data' => $batchData,
                ]);

                // ── Create Units ──
                for ($i = 0; $i < $jumlah; $i++) {
                    $assetId = Asset::generateAssetId($assetType->id);
                    $serial = ($kodeBarang ?: 'SN-' . date('ymd')) . '-' . ($i + 1);

                    $asset = Asset::create([
                        'asset_id' => $assetId,
                        'asset_batch_id' => $batch->id,
                        'serial_number' => $serial,
                        'location' => $lokasiStr,
                        'unit_id' => $unitId,
                        'condition' => $kondisi,
                        'status' => 'Tersedia',
                        'qr_code' => QrCode::generateCodeContent($assetType->code),
                        'penanggung_jawab_id' => $picId,
                        'unit_data' => $unitData,
                    ]);

                    QrCode::create([
                        'qr_code_id' => 'QCD-' . str_pad($asset->id, 3, '0', STR_PAD_LEFT),
                        'asset_id' => $asset->id,
                        'code_content' => $asset->qr_code,
                        'status' => 'Aktif',
                    ]);
                }

                $success++;
                $icon = match ($class['confidence']) {
                    'HIGH' => '✅',
                    'MEDIUM' => '🟡',
                    'LOW' => '⚠️ '
                };
                $this->info("{$icon} Row {$row}: {$namaBarang} ({$jumlah} unit) → {$class['type_code']} [{$class['confidence']}]");
            } catch (\Exception $e) {
                $skip++;
                $this->error("❌ Row {$row}: {$e->getMessage()}");
            }
        }

        fclose($handle);

        // ── Export review CSV ──
        if (! empty($reviewRows)) {
            $out = base_path($this->option('review-out'));
            $fp = fopen($out, 'w');
            fputcsv($fp, array_keys($reviewRows[0]));
            foreach ($reviewRows as $r) fputcsv($fp, $r);
            fclose($fp);
            $this->warn("⚠️  Review LOW confidence tersimpan di: {$out}");
        }

        if (! $dryRun) {
            \App\Models\ActivityLog::record('IMPORT', "Import CSV Aset TI: {$success} batch, {$skip} gagal.");
        }

        // ── Summary ──
        $this->info('═════════════════════════════════════════');
        $this->info($dryRun ? '🎯 DRY RUN SELESAI' : '🎉 IMPORT SELESAI');
        $this->info("Batch sukses : {$success}");
        $this->info("Baris gagal  : {$skip}");
        $this->info("Confidence   : HIGH={$stats['HIGH']} MEDIUM={$stats['MEDIUM']} LOW={$stats['LOW']}");
        $this->info('Distribusi tipe:');
        arsort($catStats);
        foreach ($catStats as $t => $n) {
            $this->line("  {$t}: {$n}");
        }
        $this->info('═════════════════════════════════════════');
    }

    private function ensureFallbackTypes(): void
    {
        $needed = [
            'KSC' => ['code' => 'KSC', 'name' => 'Komponen Umum'],
        ];

        foreach ($needed as $catCode => $info) {
            if (AssetType::where('code', $info['code'])->exists()) continue;

            $cat = AssetCategory::where('code', $catCode)->first();
            if (! $cat) {
                $this->warn("⚠️  Kategori '{$catCode}' tidak ada di DB — skip auto-create '{$info['code']}'");
                continue;
            }
            AssetType::create([
                'asset_category_id' => $cat->id,
                'code' => $info['code'],
                'name' => $info['name'],
            ]);
            $this->info("✓ Auto-create AssetType: {$info['code']} ({$info['name']}) di kategori {$catCode}");
        }
    }

    private function createAssetType(string $typeCode): ?AssetType
    {
        $categoryMap = [
            'KOM' => 'SPB',
            'JAR' => 'SPB',
            'LAB' => 'SPB',
            'KPB' => 'SPB',
            'LAN' => 'SPB',
            'ELK' => 'EQU',
            'APK' => 'EQU',
            'FUR' => 'FUR',
            'ATK' => 'ATK',
            'OTO' => 'KEN',
            'GDG' => 'BNG',
            'PRS' => 'BNG',
            'TNH' => 'BNG',
            'ARS' => 'ARS',
            'KSC' => 'KSC',
        ];
        $catCode = $categoryMap[$typeCode] ?? null;
        if (! $catCode) return null;

        $cat = AssetCategory::where('code', $catCode)->first();
        if (! $cat) return null;

        return AssetType::create([
            'asset_category_id' => $cat->id,
            'code' => $typeCode,
            'name' => ucwords(strtolower(str_replace(['-', '_'], ' ', $typeCode))),
        ]);
    }
}

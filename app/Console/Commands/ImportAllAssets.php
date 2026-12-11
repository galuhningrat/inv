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
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportAllAssets extends Command
{
    protected $signature = 'import:all-assets
        {file=storage/app/master_aset_stti.xlsx : Path file .xlsx atau .csv master aset STTI}
        {--fresh-assets : Hapus data aset/batch/qr lama sebelum impor ulang}
        {--dry-run : Uji coba tanpa menulis ke DB}';

    protected $description = 'Import seluruh Master Data Aset STTI (TI, TE, TM, Umum, dan Bangunan/Ruang) dengan penomoran urut murni tanpa akhiran -1/-2';

    public function handle(AssetClassifier $classifier): int
    {
        $db = DB::connection()->getDatabaseName();
        $this->info("Database aktif: {$db}");

        if (str_contains($db, 'testing')) {
            $this->error('Database TESTING terdeteksi. Proses dihentikan.');
            return self::FAILURE;
        }

        $relPath = $this->argument('file');
        $fullPath = str_starts_with($relPath, '/') || preg_match('/^[A-Za-z]:\\\\/', $relPath)
            ? $relPath
            : base_path($relPath);

        if (! file_exists($fullPath)) {
            $this->error("File tidak ditemukan: {$fullPath}");
            return self::FAILURE;
        }

        $dryRun = (bool) $this->option('dry-run');

        $units = [
            'TI'     => Unit::firstOrCreate(['name' => 'Teknik Informatika'], ['category' => 'Akademik', 'type' => 'prodi', 'asset_id_code' => 'TI']),
            'LAB_TI' => Unit::firstOrCreate(['name' => 'Laboratorium Komputer'], ['category' => 'Laboratorium', 'type' => 'laboratorium', 'asset_id_code' => 'TI']),
            'TE'     => Unit::firstOrCreate(['name' => 'Teknik Elektro'], ['category' => 'Akademik', 'type' => 'prodi', 'asset_id_code' => 'TE']),
            'LAB_TE' => Unit::firstOrCreate(['name' => 'Laboratorium Elektro'], ['category' => 'Laboratorium', 'type' => 'laboratorium', 'asset_id_code' => 'TE']),
            'TM'     => Unit::firstOrCreate(['name' => 'Teknik Mesin'], ['category' => 'Akademik', 'type' => 'prodi', 'asset_id_code' => 'TM']),
            'LAB_TM' => Unit::firstOrCreate(['name' => 'Laboratorium Mesin'], ['category' => 'Laboratorium', 'type' => 'laboratorium', 'asset_id_code' => 'TM']),
            'UM'     => Unit::firstOrCreate(['name' => 'Fasilitas Umum'], ['category' => 'Prasarana', 'type' => 'biro', 'asset_id_code' => 'UM']),
            'REK'    => Unit::firstOrCreate(['name' => 'Rektorat'], ['category' => 'Non-Akademik', 'type' => 'biro', 'asset_id_code' => 'UM']),
            'ADM'    => Unit::firstOrCreate(['name' => 'Unit Kerja Administratif'], ['category' => 'Non-Akademik', 'type' => 'biro', 'asset_id_code' => 'UM']),
        ];

        foreach (['TI', 'LAB_TI'] as $k) { $units[$k]->update(['asset_id_code' => 'TI']); }
        foreach (['TE', 'LAB_TE'] as $k) { $units[$k]->update(['asset_id_code' => 'TE']); }
        foreach (['TM', 'LAB_TM'] as $k) { $units[$k]->update(['asset_id_code' => 'TM']); }
        foreach (['UM', 'REK', 'ADM'] as $k) { $units[$k]->update(['asset_id_code' => 'UM']); }

        if (! $dryRun && $this->option('fresh-assets')) {
            DB::statement('TRUNCATE TABLE qr_codes, assets, asset_batches RESTART IDENTITY CASCADE');
            $this->warn('Tabel qr_codes, assets, dan asset_batches telah dibersihkan sebelum impor.');
        }

        $rowsBySection = $this->loadRows($fullPath);
        $totalImported = 0;
        $totalUnitsCreated = 0;

        // 1. Proses 4 sheet barang inventaris (TI, TE, TM, UM) dengan nomor urut murni 001, 002, 003...
        foreach (['TI', 'TE', 'TM', 'UM'] as $sectionCode) {
            $rows = $rowsBySection[$sectionCode] ?? [];
            $secImported = 0;
            $secUnits = 0;
            $seqCounter = 1;
            $usedSerials = [];

            foreach ($rows as $data) {
                $noVal = trim((string) ($data[0] ?? ''));
                $kode  = trim((string) ($data[1] ?? ''));
                $nama  = trim((string) ($data[2] ?? ''));

                if ($nama === '' || strcasecmp($nama, 'Nama Barang') === 0 || ($noVal === '' && $kode === '')) {
                    continue;
                }

                $katExcel = trim((string) ($data[3] ?? ''));
                $merk     = trim((string) ($data[4] ?? ''));
                $spek     = trim((string) ($data[5] ?? ''));
                $qtyRaw   = preg_replace('/[^0-9]/', '', (string) ($data[6] ?? '1'));
                $jumlah   = max(1, (int) ($qtyRaw !== '' ? $qtyRaw : 1));

                preg_match('/\b(20\d{2}|19\d{2})\b/', trim((string) ($data[8] ?? '')), $ym);
                $tahun = $ym[1] ?? date('Y');
                $price = (int) preg_replace('/[^0-9]/', '', (string) ($data[9] ?? '0'));

                $kondisiRaw = strtolower(trim((string) ($data[11] ?? 'baik')));
                $kondisi = match (true) {
                    str_contains($kondisiRaw, 'berat') || str_contains($kondisiRaw, 'hilang') => 'Rusak Berat',
                    str_contains($kondisiRaw, 'ringan') => 'Rusak Ringan',
                    default => 'Baik',
                };

                $statusRaw = strtolower(trim((string) ($data[12] ?? 'aktif')));
                $statusAset = match (true) {
                    str_contains($statusRaw, 'perbaikan') || str_contains($statusRaw, 'hilang') => 'Maintenance',
                    default => 'Tersedia',
                };

                $picName   = trim((string) ($data[13] ?? ''));
                $lokasiStr = trim((string) ($data[14] ?? ''));
                $ket       = trim((string) ($data[15] ?? ''));

                $class = $classifier->classify([
                    'kode' => $kode, 'nama' => $nama, 'merk' => $merk,
                    'spesifikasi' => $spek, 'kategori_excel' => $katExcel, 'lokasi' => $lokasiStr,
                ]);

                $assetType = AssetType::where('code', $class['type_code'])->first()
                    ?? $this->ensureAssetType($class['type_code']);

                $subData = $classifier->detectSubcategory($class['type_code'], $nama, $kode, $spek);
                if ($ket !== '') {
                    $subData['keterangan_tambahan'] = $ket;
                }

                $schema = AssetType::getSchema($assetType->code) ?: [];
                $batchData = [];
                $unitData = [];
                foreach ($subData as $k => $v) {
                    if (! empty($schema[$k]['in_unit'])) {
                        $unitData[$k] = $v;
                    } else {
                        $batchData[$k] = $v;
                    }
                }

                $targetUnitId = $this->resolveUnitId($sectionCode, $lokasiStr, $units);
                $picId = $picName !== '' ? User::where('name', 'LIKE', "%{$picName}%")->value('id') : null;

                // Ekstrak prefix kode & nomor awal (contoh: "2024/UM/KIPAS-ANGI/079" -> prefix "2024/UM/KIPAS-ANGI/", start 79, pad 3)
                $prefix = "{$tahun}/{$sectionCode}/" . Str::upper(Str::slug(Str::limit($nama, 10, ''), '')) . "/";
                $padLen = 3;
                if (preg_match('/^(.*\/)(\d+)$/', $kode, $km)) {
                    $prefix = $km[1];
                    $padLen = max(3, strlen($km[2]));
                    $excelNum = (int) $km[2];
                    if ($excelNum > $seqCounter) {
                        $seqCounter = $excelNum;
                    }
                }

                if (! $dryRun) {
                    DB::transaction(function () use (
                        $assetType, $nama, $merk, $spek, $tahun, $price, $jumlah, $targetUnitId,
                        $lokasiStr, $batchData, $unitData, $kondisi, $statusAset, $picId,
                        $prefix, $padLen, &$seqCounter, &$usedSerials, &$secImported, &$secUnits
                    ) {
                        $batch = AssetBatch::create([
                            'asset_type_id' => $assetType->id,
                            'name'          => $nama,
                            'brand'         => $merk !== '' && $merk !== '-' ? $merk : null,
                            'specification' => $spek !== '' ? $spek : null,
                            'purchase_date' => "{$tahun}-01-01",
                            'price'         => $price,
                            'quantity'      => $jumlah,
                            'unit_id'       => $targetUnitId,
                            'location'      => $lokasiStr !== '' ? $lokasiStr : 'Gudang / Ruang Unit',
                            'category_data' => $batchData,
                        ]);

                        $unitCode = Unit::find($targetUnitId)?->asset_id_code ?: 'UM';
                        for ($u = 1; $u <= $jumlah; $u++) {
                            do {
                                $candidate = $prefix . str_pad((string) $seqCounter, $padLen, '0', STR_PAD_LEFT);
                                $seqCounter++;
                            } while (isset($usedSerials[$candidate]) || Asset::where('serial_number', $candidate)->exists());

                            $usedSerials[$candidate] = true;

                            $qrContent = $assetType->code . '-' . $unitCode . '-' . strtoupper(base_convert((string) time(), 10, 36)) . '-' . strtoupper(Str::random(6));
                            $asset = Asset::create([
                                'asset_batch_id' => $batch->id,
                                'unit_id'        => $targetUnitId,
                                'location'       => $lokasiStr !== '' ? $lokasiStr : 'Gudang / Ruang Unit',
                                'condition'      => $kondisi,
                                'status'         => $statusAset,
                                'pic_id'         => $picId,
                                'serial_number'  => $candidate,
                                'qr_code'        => $qrContent,
                                'unit_data'      => $unitData,
                            ]);

                            QrCode::firstOrCreate(
                                ['asset_id' => $asset->id],
                                ['code_content' => $asset->qr_code, 'status' => 'Aktif']
                            );
                            $secUnits++;
                        }
                        $secImported++;
                    });
                } else {
                    $secImported++;
                    $secUnits += $jumlah;
                    $seqCounter += $jumlah;
                }
            }

            $this->info("Blok [{$sectionCode}]: {$secImported} batch ({$secUnits} unit aset fisik) diproses.");
            $totalImported += $secImported;
            $totalUnitsCreated += $secUnits;
        }

        // 2. Proses Sheet Khusus: Bangun dan Ruang -> Kategori Bangunan (GDG)
        $bngRows = $rowsBySection['BNG'] ?? [];
        $bngCount = 0;
        $typeGdg = AssetType::where('code', 'GDG')->first() ?? $this->ensureAssetType('GDG');

        foreach ($bngRows as $data) {
            $noVal   = trim((string) ($data[0] ?? ''));
            $ruangan = trim((string) ($data[1] ?? ''));

            if ($ruangan === '' || strcasecmp($ruangan, 'Sarana Prasarana') === 0 || ! ctype_digit($noVal)) {
                continue;
            }

            $dayaTampung = trim((string) ($data[2] ?? ''));
            $luasRuang   = trim((string) ($data[3] ?? ''));
            $layanan     = trim((string) ($data[4] ?? ''));
            $jamLayanan  = trim((string) ($data[5] ?? ''));
            $perangkat   = trim((string) ($data[6] ?? ''));

            $spekParts = array_filter([
                $luasRuang !== '' ? "Luas: {$luasRuang}" : null,
                $dayaTampung !== '' ? "Daya Tampung: {$dayaTampung}" : null,
                $layanan !== '' ? "Kapasitas Layanan: {$layanan}" : null,
                $jamLayanan !== '' ? "Jam Layanan: {$jamLayanan}" : null,
                $perangkat !== '' ? "Perangkat: {$perangkat}" : null,
            ]);
            $spekText = implode(' | ', $spekParts);

            $targetUnitId = $this->resolveUnitId('UM', $ruangan, $units);
            if (str_contains(strtolower($ruangan), 'mesin')) {
                $targetUnitId = $units['LAB_TM']->id;
            } elseif (str_contains(strtolower($ruangan), 'elektro')) {
                $targetUnitId = $units['LAB_TE']->id;
            }

            if (! $dryRun) {
                DB::transaction(function () use ($typeGdg, $ruangan, $spekText, $luasRuang, $dayaTampung, $targetUnitId, $noVal, &$bngCount) {
                    $unitCode = Unit::find($targetUnitId)?->asset_id_code ?: 'UM';
                    $batch = AssetBatch::create([
                        'asset_type_id' => $typeGdg->id,
                        'name'          => ucfirst($ruangan),
                        'specification' => $spekText !== '' ? $spekText : null,
                        'purchase_date' => '2024-01-01',
                        'price'         => 0,
                        'quantity'      => 1,
                        'unit_id'       => $targetUnitId,
                        'location'      => ucfirst($ruangan),
                        'category_data' => [
                            'jenis_bangunan' => 'Gedung Pendidikan / Laboratorium',
                            'luas_bangunan'  => $luasRuang,
                            'daya_tampung'   => $dayaTampung,
                        ],
                    ]);

                    $qrContent = 'GDG-' . $unitCode . '-' . strtoupper(base_convert((string) time(), 10, 36)) . '-' . strtoupper(Str::random(6));
                    $asset = Asset::create([
                        'asset_batch_id' => $batch->id,
                        'unit_id'        => $targetUnitId,
                        'location'       => ucfirst($ruangan),
                        'condition'      => 'Baik',
                        'status'         => 'Tersedia',
                        'serial_number'  => "2024/{$unitCode}/RUANG/" . str_pad($noVal, 3, '0', STR_PAD_LEFT),
                        'qr_code'        => $qrContent,
                        'unit_data'      => [],
                    ]);

                    QrCode::firstOrCreate(
                        ['asset_id' => $asset->id],
                        ['code_content' => $asset->qr_code, 'status' => 'Aktif']
                    );
                    $bngCount++;
                });
            } else {
                $bngCount++;
            }
        }

        $this->info("Blok [BNG - Bangun & Ruang]: {$bngCount} ruangan/fasilitas diproses.");
        $totalImported += $bngCount;
        $totalUnitsCreated += $bngCount;

        $this->newLine();
        $this->info("TOTAL SELESAI: {$totalImported} batch ({$totalUnitsCreated} unit aset & ruangan) berhasil diimpor!");
        return self::SUCCESS;
    }

    private function loadRows(string $path): array
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $grouped = ['TI' => [], 'TE' => [], 'TM' => [], 'UM' => [], 'BNG' => []];

        if (in_array($ext, ['xlsx', 'xls'])) {
            $spreadsheet = IOFactory::load($path);
            foreach ($spreadsheet->getAllSheets() as $sheet) {
                $title = strtolower($sheet->getTitle());
                if (str_contains($title, 'dashboard') || str_contains($title, 'panduan')) {
                    continue;
                }
                $sec = match (true) {
                    str_contains($title, 'bangun') || str_contains($title, 'ruang') => 'BNG',
                    str_contains($title, 'ti') || str_contains($title, 'informatika') => 'TI',
                    str_contains($title, 'te') || str_contains($title, 'elektro') => 'TE',
                    str_contains($title, 'tm') || str_contains($title, 'mesin') => 'TM',
                    default => 'UM',
                };
                foreach ($sheet->toArray(null, true, true, false) as $row) {
                    $grouped[$sec][] = $row;
                }
            }
            return $grouped;
        }

        return $grouped;
    }

    private function resolveUnitId(string $section, string $lokasi, array $units): int
    {
        $low = strtolower($lokasi);
        $isLab = str_contains($low, 'lab') || str_contains($low, 'gudang elektro') || str_contains($low, 'mesin');

        if ($section === 'TI') return $isLab ? $units['LAB_TI']->id : $units['TI']->id;
        if ($section === 'TE') return $isLab ? $units['LAB_TE']->id : $units['TE']->id;
        if ($section === 'TM') return $isLab ? $units['LAB_TM']->id : $units['TM']->id;
        if (str_contains($low, 'rektor')) return $units['REK']->id;
        if (str_contains($low, 'administrasi')) return $units['ADM']->id;
        return $units['UM']->id;
    }

    private function ensureAssetType(string $code): AssetType
    {
        $cat = AssetCategory::firstOrCreate(['name' => 'Umum'], ['description' => 'Kategori umum']);
        return AssetType::firstOrCreate(['code' => $code], ['name' => $code, 'asset_category_id' => $cat->id]);
    }
}
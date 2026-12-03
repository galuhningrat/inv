<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Models\AssetBatch;
use App\Models\Asset;

return new class extends Migration
{
    public function up(): void
    {
        $kscId = DB::table('asset_types')->where('code', 'KSC')->value('id');

        if ($kscId) {
            // 1. Ambil semua batch KSC
            $batches = AssetBatch::where('asset_type_id', $kscId)->get();

            foreach ($batches as $batch) {
                // Pastikan category_data berupa array
                $data = $batch->category_data;
                if (!is_array($data)) {
                    $data = [];
                }

                // Isi default jika belum ada
                if (empty($data['subkategori'])) {
                    $data['subkategori'] = 'lainnya';
                }
                if (empty($data['satuan'])) {
                    $data['satuan'] = 'pcs';
                }

                $batch->category_data = $data;
                $batch->save();

                // 2. Update unit_data (stok) untuk setiap aset di batch ini
                foreach ($batch->assets as $asset) {
                    $uData = $asset->unit_data;
                    if (!is_array($uData)) {
                        $uData = [];
                    }

                    if (!isset($uData['stok'])) {
                        $uData['stok'] = 0;
                    }

                    $asset->unit_data = $uData;
                    $asset->save();
                }
            }
        }
    }

    public function down(): void
    {
        // Tidak ada rollback untuk pengisian data kosong
    }
};
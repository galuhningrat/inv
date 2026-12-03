<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $mesId = DB::table('asset_categories')->where('code', 'MES')->value('id');
        $kscId = DB::table('asset_categories')->where('code', 'KSC')->value('id');

        if (! $mesId || ! $kscId) {
            throw new \RuntimeException('Kategori MES atau KSC tidak ditemukan. Jalankan migrasi sebelumnya.');
        }

        // 1. Insert MSN (untuk MES)
        DB::table('asset_types')->updateOrInsert(
            ['code' => 'MSN'],
            [
                'name' => 'Mesin',
                'description' => 'Mesin produksi, mesin lab, mesin kantor, mesin utilitas',
                'asset_category_id' => $mesId,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // 2. Insert KSC (untuk KSC)
        // Kita gunakan updateOrInsert agar aman jika KSC sudah ada di DB lokal
        // namun belum ada di DB test.
        DB::table('asset_types')->updateOrInsert(
            ['code' => 'KSC'],
            [
                'name' => 'Komponen Umum',
                'description' => 'Komponen elektronik, suku cadang mekanik, bahan habis pakai',
                'asset_category_id' => $kscId,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    public function down(): void
    {
        $msnId = DB::table('asset_types')->where('code', 'MSN')->value('id');
        $kscId = DB::table('asset_types')->where('code', 'KSC')->value('id');

        if ($msnId && DB::table('asset_batches')->where('asset_type_id', $msnId)->exists()) {
            throw new \RuntimeException('Tidak dapat rollback: MSN sudah punya batch terkait.');
        }
        if ($kscId && DB::table('asset_batches')->where('asset_type_id', $kscId)->exists()) {
            throw new \RuntimeException('Tidak dapat rollback: KSC sudah punya batch terkait.');
        }

        DB::table('asset_types')->whereIn('code', ['MSN', 'KSC'])->delete();
    }
};

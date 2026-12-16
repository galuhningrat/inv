<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('assets', 'legacy_code')) {
            Schema::table('assets', function (Blueprint $table) {
                $table->string('legacy_code', 150)->nullable()->after('asset_id')->index();
            });
        }

        // Pindahkan nilai serial_number yang merupakan kode inventaris lama kampus (mis. 2024/TI/..., 2025/..., INV/..., EQU/...)
        DB::table('assets')
            ->whereNotNull('serial_number')
            ->where(function ($q) {
                $q->where('serial_number', 'LIKE', '202_/%')
                    ->orWhere('serial_number', 'LIKE', 'INV/%')
                    ->orWhere('serial_number', 'LIKE', 'EQU/%')
                    ->orWhere('serial_number', 'LIKE', 'STTI/%');
            })
            ->update([
                'legacy_code' => DB::raw('serial_number'),
                'serial_number' => null,
            ]);
    }

    public function down(): void
    {
        DB::table('assets')
            ->whereNull('serial_number')
            ->whereNotNull('legacy_code')
            ->update([
                'serial_number' => DB::raw('legacy_code'),
            ]);

        if (Schema::hasColumn('assets', 'legacy_code')) {
            Schema::table('assets', function (Blueprint $table) {
                $table->dropColumn('legacy_code');
            });
        }
    }
};
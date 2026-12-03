<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('units')->where('name', 'Laboratorium Komputer')->update(['asset_id_code' => 'TI']);
        DB::table('units')->where('name', 'Laboratorium Elektro')->update(['asset_id_code' => 'TE']);
        DB::table('units')->where('name', 'Laboratorium Mesin')->update(['asset_id_code' => 'TM']);
    }

    public function down(): void
    {
        DB::table('units')->whereIn('name', [
            'Laboratorium Komputer',
            'Laboratorium Elektro',
            'Laboratorium Mesin',
        ])->update(['asset_id_code' => null]);
    }
};
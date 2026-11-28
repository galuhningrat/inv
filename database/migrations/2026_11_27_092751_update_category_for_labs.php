<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ubah kategori unit laboratorium menjadi 'Laboratorium'
        DB::table('units')
            ->whereIn('name', [
                'Laboratorium Komputer',
                'Laboratorium Elektro',
                'Laboratorium Mesin'
            ])
            ->update(['category' => 'Laboratorium']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kembalikan ke 'Akademik' jika migration di-rollback
        DB::table('units')
            ->whereIn('name', [
                'Laboratorium Komputer',
                'Laboratorium Elektro',
                'Laboratorium Mesin'
            ])
            ->update(['category' => 'Akademik']);
    }
};

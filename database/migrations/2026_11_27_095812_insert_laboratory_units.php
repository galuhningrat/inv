<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Daftar laboratorium yang ingin dipastikan ada
        $labs = [
            ['name' => 'Laboratorium Komputer', 'type' => 'Lab', 'category' => 'Laboratorium'],
            ['name' => 'Laboratorium Elektro', 'type' => 'Lab', 'category' => 'Laboratorium'],
            ['name' => 'Laboratorium Mesin', 'type' => 'Lab', 'category' => 'Laboratorium'],
        ];

        foreach ($labs as $lab) {
            // updateOrInsert: Jika nama lab sudah ada, update kategorinya.
            // Jika belum ada, buat baru.
            DB::table('units')->updateOrInsert(
                ['name' => $lab['name']], // Kunci pencarian
                [
                    'type' => $lab['type'],
                    'category' => $lab['category'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }

    public function down(): void
    {
        // Tidak perlu dihapus saat rollback, atau hapus jika memang murni buatan sini
    }
};

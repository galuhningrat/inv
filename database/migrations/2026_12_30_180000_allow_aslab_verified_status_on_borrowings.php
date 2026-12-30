<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            $existing = DB::selectOne("
                SELECT pg_get_constraintdef(c.oid) AS def
                FROM pg_constraint c
                JOIN pg_class t ON c.conrelid = t.oid
                WHERE t.relname = 'borrowings' AND c.conname = 'borrowings_status_check'
            ");

            $allowed = [
                'Menunggu Persetujuan',
                'Menunggu Persetujuan Kalab/Aslab',
                'Diverifikasi Aslab (Menunggu Kalab)',
                'Menunggu Persetujuan Rektor',
                'Disetujui',
                'Menunggu Serah Terima',
                'Dipinjam',
                'Aktif',
                'Selesai',
                'Ditolak',
                'Dibatalkan',
                'Terlambat',
            ];

            if ($existing && preg_match_all("/'([^']+)'/", $existing->def, $m)) {
                $allowed = array_values(array_unique(array_merge($m[1], $allowed)));
            }

            $inList = implode(', ', array_map(fn ($v) => "'" . str_replace("'", "''", $v) . "'", $allowed));
            DB::statement('ALTER TABLE borrowings DROP CONSTRAINT IF EXISTS borrowings_status_check');
            DB::statement("ALTER TABLE borrowings ADD CONSTRAINT borrowings_status_check CHECK (status IN ({$inList}))");
        }
    }

    public function down(): void
    {
        // Biarkan superset constraint aman saat rollback
    }
};
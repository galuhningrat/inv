<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        try {
            DB::statement('ALTER TABLE borrowings DROP CONSTRAINT IF EXISTS borrowings_status_check');
            DB::statement("ALTER TABLE borrowings ADD CONSTRAINT borrowings_status_check CHECK (status IN (
                'Menunggu Pemeriksaan Sarpras',
                'Perlu Perbaikan',
                'Diajukan Kembali',
                'Menunggu Persetujuan Kalab',
                'Menunggu Persetujuan Kalab/Aslab',
                'Menunggu Persetujuan Rektor',
                'Disetujui',
                'Menunggu Serah Terima',
                'Dipinjam',
                'Proses Pengembalian',
                'Perlu Tindak Lanjut',
                'Dibatalkan',
                'Aktif',
                'Terlambat',
                'Selesai',
                'Ditolak'
            ))");
        } catch (\Throwable $e) {
            // Abaikan jika bukan PostgreSQL
        }

        DB::table('borrowings')
            ->where('status', 'Menunggu Persetujuan Kalab')
            ->update(['status' => 'Menunggu Persetujuan Kalab/Aslab']);
    }

    public function down(): void
    {
        DB::table('borrowings')
            ->where('status', 'Menunggu Persetujuan Kalab/Aslab')
            ->update(['status' => 'Menunggu Persetujuan Kalab']);
    }
};
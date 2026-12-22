<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            if (! Schema::hasColumn('borrowings', 'owner_unit_id')) {
                $table->foreignId('owner_unit_id')->nullable()->after('requester_unit_snapshot')->constrained('units')->nullOnDelete();
                $table->string('owner_unit_snapshot')->nullable()->after('owner_unit_id');
            }
            if (! Schema::hasColumn('borrowings', 'borrowing_category')) {
                $table->string('borrowing_category', 30)->default('barang')->after('owner_unit_snapshot');
            }
            if (! Schema::hasColumn('borrowings', 'service_request_id')) {
                $table->foreignId('service_request_id')->nullable()->after('borrowing_category')->constrained('asset_requests')->nullOnDelete();
            }
        });

        Schema::table('borrowing_items', function (Blueprint $table) {
            if (! Schema::hasColumn('borrowing_items', 'item_kind')) {
                $table->string('item_kind', 30)->default('barang')->after('borrowing_id');
            }
            if (! Schema::hasColumn('borrowing_items', 'room_name')) {
                $table->string('room_name')->nullable()->after('asset_name_snapshot');
            }
        });

        // Izinkan asset_id nullable pada borrowing_items untuk objek peminjaman Ruangan Lab / Slot Jasa
        try {
            DB::statement('ALTER TABLE borrowing_items ALTER COLUMN asset_id DROP NOT NULL');
        } catch (\Throwable $e) {
            // Abaikan jika driver non-PostgreSQL atau sudah nullable
        }
    }

    public function down(): void
    {
        Schema::table('borrowing_items', function (Blueprint $table) {
            if (Schema::hasColumn('borrowing_items', 'room_name')) {
                $table->dropColumn(['item_kind', 'room_name']);
            }
        });
        Schema::table('borrowings', function (Blueprint $table) {
            if (Schema::hasColumn('borrowings', 'service_request_id')) {
                $table->dropConstrainedForeignId('service_request_id');
            }
            if (Schema::hasColumn('borrowings', 'owner_unit_id')) {
                $table->dropConstrainedForeignId('owner_unit_id');
                $table->dropColumn(['owner_unit_snapshot', 'borrowing_category']);
            }
        });
    }
};
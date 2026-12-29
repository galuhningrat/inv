<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->index(['unit_id', 'status', 'deleted_at'], 'idx_assets_unit_status_deleted');
            $table->index(['asset_batch_id', 'deleted_at'], 'idx_assets_batch_deleted');
            $table->index('location_id', 'idx_assets_location_id');
        });

        Schema::table('asset_batches', function (Blueprint $table) {
            $table->index(['asset_type_id', 'deleted_at'], 'idx_batches_type_deleted');
        });

        Schema::table('qr_codes', function (Blueprint $table) {
            $table->index(['asset_id', 'status'], 'idx_qrcodes_asset_status');
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->index('created_at', 'idx_activity_logs_created_at');
        });
    }

    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropIndex('idx_assets_unit_status_deleted');
            $table->dropIndex('idx_assets_batch_deleted');
            $table->dropIndex('idx_assets_location_id');
        });

        Schema::table('asset_batches', function (Blueprint $table) {
            $table->dropIndex('idx_batches_type_deleted');
        });

        Schema::table('qr_codes', function (Blueprint $table) {
            $table->dropIndex('idx_qrcodes_asset_status');
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropIndex('idx_activity_logs_created_at');
        });
    }
};
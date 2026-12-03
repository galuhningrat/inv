<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE asset_requests DROP CONSTRAINT IF EXISTS asset_requests_status_check');
        DB::statement("ALTER TABLE asset_requests ADD CONSTRAINT asset_requests_status_check
            CHECK (status IN ('Pending', 'Diverifikasi', 'Disetujui', 'Ditolak', 'Ditangguhkan', 'Dana Cair', 'Dikonfirmasi', 'Diterima', 'Diterima Sebagian', 'Selesai'))");

        Schema::table('asset_requests', function (Blueprint $table) {
            $table->dropUnique('unique_request_per_month');
            $table->index(['unit_id', 'period_year', 'period_month'], 'asset_requests_unit_period_idx');
        });

        Schema::table('rollover_logs', function (Blueprint $table) {
            $table->foreignId('actor_id')->nullable()->after('new_item_id')->constrained('users')->nullOnDelete();
        });

        Schema::create('asset_request_decision_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_request_id')->constrained('asset_requests')->cascadeOnDelete();
            $table->foreignId('asset_request_item_id')->nullable()->constrained('asset_request_items')->nullOnDelete();
            $table->foreignId('service_request_item_id')->nullable()->constrained('service_request_items')->nullOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 40);
            $table->string('from_status', 30)->nullable();
            $table->string('to_status', 30)->nullable();
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['asset_request_id', 'created_at'], 'asset_request_decision_events_request_idx');
        });

        Schema::create('service_rollover_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('original_item_id')->constrained('service_request_items')->cascadeOnDelete();
            $table->foreignId('new_item_id')->constrained('service_request_items')->cascadeOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->integer('source_month');
            $table->integer('source_year');
            $table->integer('target_month');
            $table->integer('target_year');
            $table->text('reason')->nullable();
            $table->timestamps();
            $table->unique('original_item_id', 'service_rollover_original_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_rollover_logs');
        Schema::dropIfExists('asset_request_decision_events');

        Schema::table('rollover_logs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('actor_id');
        });

        Schema::table('asset_requests', function (Blueprint $table) {
            $table->dropIndex('asset_requests_unit_period_idx');
        });

        $duplicatePeriod = DB::table('asset_requests')
            ->select('unit_id', 'period_month', 'period_year')
            ->whereNotNull('unit_id')
            ->groupBy('unit_id', 'period_month', 'period_year')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($duplicatePeriod) {
            throw new RuntimeException('Cannot restore unique_request_per_month while duplicate unit periods exist.');
        }

        Schema::table('asset_requests', function (Blueprint $table) {
            $table->unique(['unit_id', 'period_month', 'period_year'], 'unique_request_per_month');
        });

        DB::statement('ALTER TABLE asset_requests DROP CONSTRAINT IF EXISTS asset_requests_status_check');
        DB::table('asset_requests')->where('status', 'Ditangguhkan')->update(['status' => 'Ditolak']);
        DB::statement("ALTER TABLE asset_requests ADD CONSTRAINT asset_requests_status_check
            CHECK (status IN ('Pending', 'Diverifikasi', 'Disetujui', 'Ditolak', 'Dana Cair', 'Dikonfirmasi', 'Diterima', 'Diterima Sebagian', 'Selesai'))");
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        try {
            DB::statement('CREATE EXTENSION IF NOT EXISTS pg_trgm');
            DB::statement('CREATE INDEX IF NOT EXISTS idx_asset_requests_req_id_trgm ON asset_requests USING gin (request_id gin_trgm_ops)');
            DB::statement('CREATE INDEX IF NOT EXISTS idx_asset_requests_status_type_created ON asset_requests (status, request_type, created_at DESC)');
            DB::statement('CREATE INDEX IF NOT EXISTS idx_asset_req_items_name_trgm ON asset_request_items USING gin (item_name gin_trgm_ops)');
            DB::statement('CREATE INDEX IF NOT EXISTS idx_service_req_items_name_trgm ON service_request_items USING gin (item_name gin_trgm_ops)');
            DB::statement('CREATE INDEX IF NOT EXISTS idx_users_name_trgm ON users USING gin (name gin_trgm_ops)');
        } catch (\Throwable $e) {
            // Aman jika ekstensi tidak tersedia di driver non-PostgreSQL
        }
    }

    public function down(): void
    {
        try {
            DB::statement('DROP INDEX IF EXISTS idx_asset_requests_req_id_trgm');
            DB::statement('DROP INDEX IF EXISTS idx_asset_requests_status_type_created');
            DB::statement('DROP INDEX IF EXISTS idx_asset_req_items_name_trgm');
            DB::statement('DROP INDEX IF EXISTS idx_service_req_items_name_trgm');
            DB::statement('DROP INDEX IF EXISTS idx_users_name_trgm');
        } catch (\Throwable $e) {
        }
    }
};
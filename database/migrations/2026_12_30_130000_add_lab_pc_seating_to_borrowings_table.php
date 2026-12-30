<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            if (! Schema::hasColumn('borrowings', 'selected_pcs')) {
                $table->json('selected_pcs')->nullable()->after('required_devices');
            }
            if (! Schema::hasColumn('borrowings', 'rombel_code')) {
                $table->string('rombel_code', 40)->nullable()->after('borrower_status_label');
            }
            if (! Schema::hasColumn('borrowings', 'session_gender')) {
                $table->string('session_gender', 5)->nullable()->after('rombel_code');
            }
        });
    }

    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            foreach (['selected_pcs', 'rombel_code', 'session_gender'] as $col) {
                if (Schema::hasColumn('borrowings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
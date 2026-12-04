<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('activity_logs', 'module')) {
            Schema::table('activity_logs', function (Blueprint $table) {
                $table->string('module', 40)->default('system')->after('user_id')->index();
            });
        }

        // Klasifikasikan data log yang sudah ada ke modul masing-masing
        DB::table('activity_logs')->where('action', 'like', 'REQUEST_%')->orWhere('action', 'like', 'ITEM_%')->orWhere('action', 'like', 'SERVICE_%')->orWhere('action', 'like', 'PROCUREMENT_%')->update(['module' => 'requests']);
        DB::table('activity_logs')->whereIn('action', ['CREATE', 'UPDATE', 'DELETE', 'BULK_DELETE'])->orWhere('action', 'like', 'QR_%')->update(['module' => 'assets']);
        DB::table('activity_logs')->where('action', 'like', 'INTANGIBLE_%')->update(['module' => 'intangible']);
        DB::table('activity_logs')->where('action', 'like', 'BORROWING_%')->update(['module' => 'borrowings']);
        DB::table('activity_logs')->where('action', 'like', 'MAINTENANCE_%')->update(['module' => 'maintenance']);
    }

    public function down(): void
    {
        if (Schema::hasColumn('activity_logs', 'module')) {
            Schema::table('activity_logs', function (Blueprint $table) {
                $table->dropColumn('module');
            });
        }
    }
};
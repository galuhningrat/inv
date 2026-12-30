<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            if (! Schema::hasColumn('borrowings', 'aslab_approved_by')) {
                $table->unsignedBigInteger('aslab_approved_by')->nullable()->after('kalab_rejection_notes');
            }
            if (! Schema::hasColumn('borrowings', 'aslab_approved_at')) {
                $table->timestamp('aslab_approved_at')->nullable()->after('aslab_approved_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            foreach (['aslab_approved_by', 'aslab_approved_at'] as $col) {
                if (Schema::hasColumn('borrowings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
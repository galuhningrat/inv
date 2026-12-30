<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            if (! Schema::hasColumn('borrowings', 'borrower_identifier')) {
                $table->string('borrower_identifier', 80)->nullable()->after('borrower_name');
            }
            if (! Schema::hasColumn('borrowings', 'borrower_status_label')) {
                $table->string('borrower_status_label', 50)->nullable()->after('borrower_role');
            }
            if (! Schema::hasColumn('borrowings', 'borrower_email')) {
                $table->string('borrower_email', 150)->nullable()->after('borrower_phone');
            }
            if (! Schema::hasColumn('borrowings', 'activity_type')) {
                $table->string('activity_type', 80)->nullable()->after('borrowing_category');
            }
            if (! Schema::hasColumn('borrowings', 'start_time')) {
                $table->string('start_time', 20)->nullable()->after('borrow_date');
            }
            if (! Schema::hasColumn('borrowings', 'end_time')) {
                $table->string('end_time', 20)->nullable()->after('return_date');
            }
            if (! Schema::hasColumn('borrowings', 'participant_count')) {
                $table->unsignedInteger('participant_count')->nullable()->after('end_time');
            }
            if (! Schema::hasColumn('borrowings', 'required_devices')) {
                $table->text('required_devices')->nullable()->after('participant_count');
            }
            if (! Schema::hasColumn('borrowings', 'supervisor_lecturer')) {
                $table->string('supervisor_lecturer', 150)->nullable()->after('required_devices');
            }
        });
    }

    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $cols = [
                'borrower_identifier',
                'borrower_status_label',
                'borrower_email',
                'activity_type',
                'start_time',
                'end_time',
                'participant_count',
                'required_devices',
                'supervisor_lecturer',
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('borrowings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
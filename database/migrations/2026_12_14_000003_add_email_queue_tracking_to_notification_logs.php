<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('email_notification_logs', function (Blueprint $table): void {
            $table->string('queue_connection', 100)->nullable();
            $table->string('queue_job_id', 191)->nullable();
            $table->unsignedSmallInteger('enqueue_attempts')->default(0);
            $table->index(['status', 'error_code', 'updated_at'], 'email_logs_recovery_idx');
        });
    }

    public function down(): void
    {
        Schema::table('email_notification_logs', function (Blueprint $table): void {
            $table->dropIndex('email_logs_recovery_idx');
            $table->dropColumn(['queue_connection', 'queue_job_id', 'enqueue_attempts']);
        });
    }
};

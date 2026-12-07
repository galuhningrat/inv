<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('maintenances', function (Blueprint $table) {
            $table->string('completion_condition')->nullable();
            $table->text('completion_notes')->nullable();
        });

        // MaintenanceLog may be written by a system process. Null represents
        // that there was no authenticated actor; never substitute a real user.
        Schema::table('maintenance_logs', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
        });

        Schema::create('maintenance_incidents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_id')->unique()->constrained()->cascadeOnDelete();
            $table->timestamp('detected_at');
            $table->string('location')->nullable();
            $table->text('chronology');
            $table->string('incident_condition')->nullable();
            $table->text('operational_impact')->nullable();
            $table->string('urgency')->default('Sedang');
            $table->foreignId('unit_confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('unit_confirmed_at')->nullable();
            $table->text('unit_confirmation_notes')->nullable();
            $table->foreignId('emergency_activated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('emergency_activated_at')->nullable();
            $table->string('priority')->nullable();
            $table->string('vendor_name')->nullable();
            $table->string('vendor_contact')->nullable();
            $table->string('technician_type')->nullable();
            $table->foreignId('technician_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('technician_name')->nullable();
            $table->string('technician_contact')->nullable();
            $table->timestamp('response_started_at')->nullable();
            $table->text('emergency_actions')->nullable();
            $table->timestamp('report_submitted_at')->nullable();
            $table->string('recommendation')->nullable();
            $table->string('rector_decision')->nullable();
            $table->foreignId('rector_decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('rector_decided_at')->nullable();
            $table->text('rector_notes')->nullable();
            $table->timestamps();
            $table->index(['emergency_activated_at', 'detected_at']);
        });

        Schema::create('maintenance_cost_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_id')->constrained()->cascadeOnDelete();
            $table->string('category');
            $table->string('description');
            $table->decimal('quantity', 12, 2)->default(1);
            $table->decimal('unit_price', 14, 2);
            $table->decimal('subtotal', 14, 2);
            $table->timestamps();
            $table->index('maintenance_id');
        });

        Schema::create('maintenance_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_id')->constrained()->cascadeOnDelete();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('category');
            $table->string('storage_path')->unique();
            $table->string('original_name');
            $table->string('mime_type', 120);
            $table->unsignedBigInteger('size');
            $table->timestamps();
            $table->index(['maintenance_id', 'category']);
        });

        // Keep every existing value accepted while adding the workflow states.
        DB::statement('ALTER TABLE maintenances DROP CONSTRAINT IF EXISTS maintenances_status_check');
        DB::statement("ALTER TABLE maintenances ADD CONSTRAINT maintenances_status_check CHECK (status IN ('Pending','Menunggu Verifikasi','Diterima','Ditolak','Dalam Proses','Menunggu Komponen','Selesai','Menunggu Konfirmasi Unit','Terkonfirmasi','Respons Diaktifkan','Dalam Penanganan','Laporan Menunggu Review Ketua STTI'))");
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE maintenances DROP CONSTRAINT IF EXISTS maintenances_status_check');
        DB::statement("ALTER TABLE maintenances ADD CONSTRAINT maintenances_status_check CHECK (status IN ('Pending','Menunggu Verifikasi','Diterima','Dalam Proses','Menunggu Komponen','Selesai'))");
        Schema::dropIfExists('maintenance_attachments');
        Schema::dropIfExists('maintenance_cost_items');
        Schema::dropIfExists('maintenance_incidents');
        Schema::table('maintenance_logs', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable(false)->change();
        });
        Schema::table('maintenances', function (Blueprint $table) {
            $table->dropColumn(['completion_condition', 'completion_notes']);
        });
    }
};

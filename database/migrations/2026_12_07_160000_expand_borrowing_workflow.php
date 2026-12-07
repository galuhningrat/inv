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
            $table->string('organization_name')->nullable();
            $table->foreignId('requester_unit_id')->nullable()->constrained('units')->nullOnDelete();
            $table->string('requester_unit_snapshot')->nullable();
            $table->string('borrower_phone', 40)->nullable();
            $table->string('usage_location')->nullable();
            $table->foreignId('sarpras_reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('sarpras_reviewed_at')->nullable();
            $table->text('sarpras_notes')->nullable();
            $table->foreignId('rektor_approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('rektor_approved_at')->nullable();
            $table->text('rektor_rejection_notes')->nullable();
            $table->foreignId('handed_over_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('handed_over_at')->nullable();
            $table->string('guarantee_description')->nullable();
            $table->boolean('guarantee_returned')->nullable();
            $table->boolean('compensation_required')->nullable();
            $table->decimal('compensation_amount', 14, 2)->nullable();
            $table->foreignId('compensation_set_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('compensation_set_at')->nullable();
            $table->string('compensation_status')->nullable();
            $table->boolean('academic_sanction_required')->nullable();
            $table->text('academic_sanction_notes')->nullable();
            $table->string('academic_sanction_status')->nullable();
            $table->foreignId('academic_sanction_recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('academic_sanction_recorded_at')->nullable();
        });

        Schema::create('borrowing_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('borrowing_id')->constrained()->cascadeOnDelete();
            $table->foreignId('asset_id')->constrained()->restrictOnDelete();
            $table->string('asset_code_snapshot')->nullable();
            $table->string('asset_name_snapshot')->nullable();
            $table->foreignId('owner_unit_id')->nullable()->constrained('units')->nullOnDelete();
            $table->string('owner_unit_snapshot')->nullable();
            $table->unsignedInteger('requested_quantity')->default(1);
            $table->unsignedInteger('approved_quantity')->default(1);
            $table->unsignedInteger('handed_over_quantity')->default(0);
            $table->unsignedInteger('returned_quantity')->default(0);
            $table->unsignedInteger('lost_quantity')->default(0);
            $table->string('unit', 50)->default('unit');
            $table->text('item_note')->nullable();
            $table->string('handover_condition', 2)->nullable();
            $table->text('handover_note')->nullable();
            $table->timestamps();
            $table->unique(['borrowing_id', 'asset_id']);
            $table->index(['asset_id', 'borrowing_id']);
        });

        Schema::create('borrowing_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('borrowing_id')->constrained()->cascadeOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('event');
            $table->string('from_status')->nullable();
            $table->string('to_status')->nullable();
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['borrowing_id', 'created_at']);
        });

        Schema::create('borrowing_returns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('borrowing_id')->constrained()->cascadeOnDelete();
            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('returned_at');
            $table->string('overall_status');
            $table->text('condition_notes')->nullable();
            $table->boolean('guarantee_returned')->nullable();
            $table->timestamps();
        });

        Schema::create('borrowing_return_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('borrowing_return_id')->constrained()->cascadeOnDelete();
            $table->foreignId('borrowing_item_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('quantity_returned');
            $table->unsignedInteger('quantity_lost')->default(0);
            $table->string('condition', 2);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['borrowing_return_id', 'borrowing_item_id']);
        });

        Schema::create('borrowing_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('borrowing_id')->constrained()->cascadeOnDelete();
            $table->foreignId('generated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('document_type');
            $table->string('storage_path');
            $table->char('sha256', 64);
            $table->timestamp('generated_at');
            $table->index(['borrowing_id', 'document_type', 'generated_at']);
        });

        // Preserve a normalized item row for every legacy single-asset transaction.
        DB::table('borrowings')->orderBy('id')->chunk(250, function ($borrowings) {
            foreach ($borrowings as $borrowing) {
                $asset = DB::table('assets')->where('id', $borrowing->asset_id)->first();
                $unit = $asset ? DB::table('units')->where('id', $asset->unit_id)->first() : null;
                $handed = in_array($borrowing->status, ['Aktif', 'Terlambat', 'Selesai'], true) ? 1 : 0;
                DB::table('borrowing_items')->insert([
                    'borrowing_id' => $borrowing->id,
                    'asset_id' => $borrowing->asset_id,
                    'asset_code_snapshot' => $asset->asset_id ?? null,
                    'asset_name_snapshot' => $asset ? (DB::table('asset_batches')->where('id', $asset->asset_batch_id)->value('name')) : null,
                    'owner_unit_id' => $asset->unit_id ?? null,
                    'owner_unit_snapshot' => $unit->name ?? null,
                    'requested_quantity' => 1,
                    'approved_quantity' => 1,
                    'handed_over_quantity' => $handed,
                    'returned_quantity' => $borrowing->status === 'Selesai' ? 1 : 0,
                    'unit' => 'unit',
                    'handover_condition' => match ($borrowing->kondisi_dipinjam ?? null) {
                        'Baik' => 'B', 'Rusak Ringan' => 'RR', 'Rusak Berat' => 'RB', default => null,
                    },
                    'created_at' => $borrowing->created_at,
                    'updated_at' => $borrowing->updated_at,
                ]);
            }
        });

        DB::statement('ALTER TABLE borrowings DROP CONSTRAINT IF EXISTS borrowings_status_check');
        DB::statement("ALTER TABLE borrowings ADD CONSTRAINT borrowings_status_check CHECK (status IN ('Menunggu Pemeriksaan Sarpras','Perlu Perbaikan','Diajukan Kembali','Menunggu Persetujuan Kalab','Menunggu Persetujuan Rektor','Disetujui','Menunggu Serah Terima','Dipinjam','Proses Pengembalian','Perlu Tindak Lanjut','Dibatalkan','Aktif','Terlambat','Selesai','Ditolak'))");
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE borrowings DROP CONSTRAINT IF EXISTS borrowings_status_check');
        DB::statement("ALTER TABLE borrowings ADD CONSTRAINT borrowings_status_check CHECK (status IN ('Menunggu Persetujuan Kalab','Aktif','Selesai','Terlambat','Ditolak'))");
        Schema::dropIfExists('borrowing_return_items');
        Schema::dropIfExists('borrowing_returns');
        Schema::dropIfExists('borrowing_documents');
        Schema::dropIfExists('borrowing_events');
        Schema::dropIfExists('borrowing_items');
        Schema::table('borrowings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('sarpras_reviewed_by');
            $table->dropConstrainedForeignId('requester_unit_id');
            $table->dropConstrainedForeignId('rektor_approved_by');
            $table->dropConstrainedForeignId('handed_over_by');
            $table->dropConstrainedForeignId('compensation_set_by');
            $table->dropConstrainedForeignId('academic_sanction_recorded_by');
            $table->dropColumn(['organization_name', 'requester_unit_snapshot', 'borrower_phone', 'usage_location', 'sarpras_reviewed_at', 'sarpras_notes', 'rektor_approved_at', 'rektor_rejection_notes', 'handed_over_at', 'guarantee_description', 'guarantee_returned', 'compensation_required', 'compensation_amount', 'compensation_set_at', 'compensation_status', 'academic_sanction_required', 'academic_sanction_notes', 'academic_sanction_status', 'academic_sanction_recorded_at']);
        });
    }
};

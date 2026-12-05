<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('asset_receipts')) {
            Schema::create('asset_receipts', function (Blueprint $table) {
                $table->id();
                $table->string('receipt_number', 40)->unique();
                $table->foreignId('asset_request_id')->constrained('asset_requests')->cascadeOnDelete();
                $table->date('received_date');
                $table->foreignId('received_by')->constrained('users');
                $table->string('receiver_name');
                $table->string('procurement_head_name')->default('Khaerul Rizal');
                $table->string('recipient_department');
                $table->text('notes')->nullable();
                $table->json('items_snapshot');
                $table->string('signed_file_path')->nullable();
                $table->string('signed_file_name')->nullable();
                $table->foreignId('signed_uploaded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('signed_uploaded_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_receipts');
    }
};
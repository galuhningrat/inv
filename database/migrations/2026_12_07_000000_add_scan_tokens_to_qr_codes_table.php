<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('qr_codes', function (Blueprint $table): void {
            $table->string('scan_token_hash', 64)->nullable()->unique();
            $table->text('scan_token_ciphertext')->nullable();
            $table->timestamp('token_rotated_at')->nullable();
        });

        DB::table('qr_codes')->where('status', 'Aktif')->whereNull('deleted_at')->orderBy('id')->chunkById(200, function ($rows): void {
            foreach ($rows as $row) {
                $token = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
                DB::table('qr_codes')->where('id', $row->id)->update([
                    'scan_token_hash' => hash('sha256', $token),
                    'scan_token_ciphertext' => Crypt::encryptString($token),
                    'token_rotated_at' => now(),
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('qr_codes', function (Blueprint $table): void {
            $table->dropUnique(['scan_token_hash']);
            $table->dropColumn(['scan_token_hash', 'scan_token_ciphertext', 'token_rotated_at']);
        });
    }
};

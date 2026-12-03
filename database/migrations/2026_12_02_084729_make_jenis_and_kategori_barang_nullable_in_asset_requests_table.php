<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asset_requests', function (Blueprint $table) {
            // 🔥 Ubah kolom menjadi nullable
            $table->string('jenis_barang')->nullable()->change();
            $table->string('kategori_barang')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('asset_requests', function (Blueprint $table) {
            $table->string('jenis_barang')->nullable(false)->change();
            $table->string('kategori_barang')->nullable(false)->change();
        });
    }
};

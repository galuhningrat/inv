<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\IntangibleAsset;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('assets', 'asset_request_item_id')) {
            Schema::table('assets', function (Blueprint $table) {
                $table->foreignId('asset_request_item_id')
                    ->nullable()
                    ->after('asset_request_id')
                    ->constrained('asset_request_items')
                    ->nullOnDelete();
            });
        }

        if (! Schema::hasColumn('intangible_assets', 'asset_request_item_id')) {
            Schema::table('intangible_assets', function (Blueprint $table) {
                $table->foreignId('asset_request_item_id')
                    ->nullable()
                    ->after('asset_request_id')
                    ->constrained('asset_request_items')
                    ->nullOnDelete();
            });
        }

        Schema::table('light_receipt_logs', function (Blueprint $table) {
            if (! Schema::hasColumn('light_receipt_logs', 'unit_id')) {
                $table->foreignId('unit_id')->nullable()->constrained('units')->nullOnDelete();
            }
            if (! Schema::hasColumn('light_receipt_logs', 'location_id')) {
                $table->foreignId('location_id')->nullable()->constrained('locations')->nullOnDelete();
            }
            if (! Schema::hasColumn('light_receipt_logs', 'location_detail')) {
                $table->string('location_detail')->nullable();
            }
        });

        // Move any legacy plaintext product keys out of category_data and into
        // the model's encrypted product_key cast without emitting activity logs.
        IntangibleAsset::query()->whereNotNull('category_data')->chunkById(100, function ($assets) {
            foreach ($assets as $asset) {
                $data = $asset->category_data ?? [];
                if (! is_array($data) || ! array_key_exists('product_key', $data)) {
                    continue;
                }

                $legacyKey = $data['product_key'];
                $encryptedKey = $asset->product_key;
                if ($encryptedKey && $legacyKey && $encryptedKey !== $legacyKey) {
                    throw new RuntimeException("Conflicting legacy Product Key on intangible asset {$asset->id}; reconcile before migration.");
                }

                unset($data['product_key']);
                $asset->category_data = $data;
                $asset->product_key = $encryptedKey ?: $legacyKey;
                $asset->saveQuietly();
            }
        });
    }

    public function down(): void
    {
        Schema::table('light_receipt_logs', function (Blueprint $table) {
            foreach (['unit_id', 'location_id'] as $column) {
                if (Schema::hasColumn('light_receipt_logs', $column)) {
                    $table->dropConstrainedForeignId($column);
                }
            }
            if (Schema::hasColumn('light_receipt_logs', 'location_detail')) {
                $table->dropColumn('location_detail');
            }
        });

        foreach (['assets', 'intangible_assets'] as $tableName) {
            if (Schema::hasColumn($tableName, 'asset_request_item_id')) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    $table->dropConstrainedForeignId('asset_request_item_id');
                });
            }
        }
    }
};

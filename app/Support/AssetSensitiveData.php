<?php

namespace App\Support;

use App\Models\Asset;
use App\Models\AssetBatch;
use App\Models\AssetType;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Masks asset fields that are restricted to Admin, Sarpras, or the asset's unit.
 */
class AssetSensitiveData
{
    public static function canView(User|null $user, Asset $asset): bool
    {
        if ($user && in_array($user->level, config('permissions.abilities.assets.manageAll', []), true)) {
            return true;
        }

        return $user?->unit_id !== null && $asset->unit_id !== null && $user->unit_id === $asset->unit_id;
    }

    public static function canViewBatch(User|null $user, AssetBatch $batch): bool
    {
        if ($user && in_array($user->level, config('permissions.abilities.assets.manageAll', []), true)) {
            return true;
        }

        if (! $user?->unit_id) {
            return false;
        }

        $batch->loadMissing('assets');

        return $batch->assets->contains(fn (Asset $asset) => $asset->unit_id !== null && $asset->unit_id === $user->unit_id);
    }

    public static function mask(Asset $asset, User|null $user, bool $maskBatch = true): Asset
    {
        $asset->loadMissing('batch.assetType');

        if (self::canView($user, $asset)) {
            return $asset;
        }

        $asset->setAttribute('serial_number', null);
        $asset->setAttribute('unit_data', self::removeFileFields(
            (array) $asset->unit_data,
            $asset->batch?->assetType
        ));

        if ($maskBatch && $asset->batch) {
            self::maskBatchFields($asset->batch);
        }

        return $asset;
    }

    public static function maskBatch(AssetBatch $batch, User|null $user): AssetBatch
    {
        $batch->loadMissing('assetType', 'assets.batch.assetType');

        if (! self::canViewBatch($user, $batch)) {
            self::maskBatchFields($batch);
        }

        foreach ($batch->assets as $asset) {
            self::mask($asset, $user, false);
        }

        return $batch;
    }

    public static function maskCollection(iterable $assets, User|null $user): Collection
    {
        $collection = $assets instanceof Collection ? $assets : collect($assets);

        foreach ($collection as $asset) {
            if ($asset instanceof Asset) {
                self::mask($asset, $user);
            }
        }

        return $collection;
    }

    private static function maskBatchFields(AssetBatch $batch): void
    {
        foreach (['price', 'purchase_date', 'funding_source', 'economic_life_years', 'residual_value'] as $field) {
            $batch->setAttribute($field, null);
        }

        $batch->setAttribute('category_data', self::removeFileFields(
            (array) $batch->category_data,
            $batch->assetType
        ));
    }

    private static function removeFileFields(array $data, ?AssetType $assetType): array
    {
        if (! $assetType) {
            return $data;
        }

        foreach (AssetType::getSchema($assetType->code) as $key => $field) {
            $label = (string) ($field['label'] ?? '');
            if (($field['type'] ?? null) === 'file' || preg_match('/(nomor|^no_|serial|vin)/i', $key . ' ' . $label)) {
                unset($data[$key]);
            }
        }

        return $data;
    }
}

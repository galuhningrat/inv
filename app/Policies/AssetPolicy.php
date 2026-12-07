<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Asset;
use App\Support\AssetSensitiveData;
use Illuminate\Database\Eloquent\Builder;

class AssetPolicy
{
    // SEMUA user yang login boleh melihat daftar aset (index)
    public function viewAny(User $user): bool
    {
        return in_array($user->level, config('permissions.abilities.assets.viewAny', []), true);
    }

    // SEMUA user boleh melihat detail aset SIAPA PUN (read-only lintas unit)
    public function view(User $user, Asset $asset): bool
    {
        return true; // Semua yang bisa login boleh lihat detail aset
    }

    public function viewSensitive(User $user, Asset $asset): bool
    {
        return AssetSensitiveData::canView($user, $asset);
    }

    public function viewScan(User $user, Asset $asset): bool
    {
        $abilities = config('permissions.abilities.assets');

        if (in_array($user->level, $abilities['scanAll'] ?? [], true)) {
            return true;
        }

        return in_array($user->level, $abilities['scanUnit'] ?? [], true)
            && $user->unit_id !== null
            && $asset->unit_id !== null
            && (int) $user->unit_id === (int) $asset->unit_id;
    }

    public function scopeScanQuery(Builder $query, User $user): Builder
    {
        $abilities = config('permissions.abilities.assets');

        if (in_array($user->level, $abilities['scanAll'] ?? [], true)) {
            return $query;
        }

        if (in_array($user->level, $abilities['scanUnit'] ?? [], true) && $user->unit_id !== null) {
            return $query->where('unit_id', $user->unit_id);
        }

        return $query->whereRaw('1 = 0');
    }

    // CREATE: hanya role tertentu
    public function create(User $user): bool
    {
        return in_array($user->level, config('permissions.abilities.assets.create', []), true);
    }

    // UPDATE: hanya pemilik unit (atau Sarpras/Admin)
    public function update(User $user, Asset $asset): bool
    {
        if (in_array($user->level, config('permissions.abilities.assets.manageAll', []), true)) {
            return true; // Sarpras/Admin bisa edit semua
        }

        if (in_array($user->level, config('permissions.abilities.assets.manageUnit', []), true)) {
            return $user->unit_id !== null && $asset->unit_id !== null && $asset->unit_id === $user->unit_id; // Hanya unit sendiri
        }

        return false;
    }

    // DELETE: hanya Sarpras/Admin
    public function delete(User $user, Asset $asset): bool
    {
        return in_array($user->level, config('permissions.abilities.assets.manageAll', []), true);
    }
}

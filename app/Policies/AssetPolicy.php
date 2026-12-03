<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Asset;
use App\Support\AssetSensitiveData;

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

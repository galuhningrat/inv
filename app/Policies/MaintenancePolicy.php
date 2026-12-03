<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Maintenance;
use App\Models\Asset;

class MaintenancePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->level, config('permissions.abilities.maintenances.viewAny', []), true);
    }

    public function view(User $user, Maintenance $maintenance): bool
    {
        if (in_array($user->level, config('permissions.abilities.maintenances.viewAll', []), true)) {
            return true;
        }
        if (in_array($user->level, config('permissions.abilities.maintenances.viewUnit', []), true)) {
            return $user->unit_id !== null
                && $maintenance->asset?->unit_id !== null
                && $maintenance->asset->unit_id === $user->unit_id;
        }
        return $maintenance->recorded_by === $user->id;
    }

    public function viewAsset(User $user, Asset $asset): bool
    {
        if (in_array($user->level, config('permissions.abilities.maintenances.viewAll', []), true)) {
            return true;
        }

        if (in_array($user->level, config('permissions.abilities.maintenances.viewUnit', []), true)) {
            return $user->unit_id !== null && $asset->unit_id !== null && $asset->unit_id === $user->unit_id;
        }

        return Maintenance::query()
            ->where('asset_id', $asset->id)
            ->where('recorded_by', $user->id)
            ->exists();
    }

    public function create(User $user): bool
    {
        return in_array($user->level, config('permissions.abilities.maintenances.create', []), true);
    }

    /**
     * Hanya Kalab, Sarpras, Admin yang boleh memverifikasi tiket.
     * Hanya tiket berstatus 'Menunggu Verifikasi' yang bisa diverifikasi.
     */
    public function verify(User $user, Maintenance $maintenance): bool
    {
        if ($maintenance->status !== 'Menunggu Verifikasi') {
            return false;
        }

        if (in_array($user->level, config('permissions.abilities.maintenances.verifyAll', []), true)) {
            return true;
        }

        if (in_array($user->level, config('permissions.abilities.maintenances.verifyUnit', []), true)) {
            // Kalab hanya bisa verifikasi aset dalam unit-nya
            return $user->unit_id !== null
                && $maintenance->asset?->unit_id !== null
                && $maintenance->asset->unit_id === $user->unit_id;
        }

        return false;
    }

    public function update(User $user, Maintenance $maintenance): bool
    {
        // Tidak bisa update tiket yang belum diverifikasi
        if ($maintenance->status === 'Menunggu Verifikasi') {
            return false;
        }

        if (in_array($user->level, config('permissions.abilities.maintenances.manageAll', []), true)) {
            return true;
        }

        if (in_array($user->level, config('permissions.abilities.maintenances.manageUnit', []), true)) {
            return $user->unit_id !== null
                && $maintenance->asset?->unit_id !== null
                && $maintenance->asset->unit_id === $user->unit_id;
        }

        return false;
    }

    public function delete(User $user, Maintenance $maintenance): bool
    {
        return in_array($user->level, config('permissions.abilities.maintenances.delete', []), true);
    }
}

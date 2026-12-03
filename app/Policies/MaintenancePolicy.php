<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Maintenance;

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
            return $maintenance->asset->unit_id === $user->unit_id;
        }
        return $maintenance->recorded_by === $user->id;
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
            return $maintenance->asset->unit_id === $user->unit_id;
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
            return $maintenance->asset->unit_id === $user->unit_id;
        }

        return false;
    }

    public function delete(User $user, Maintenance $maintenance): bool
    {
        return in_array($user->level, config('permissions.abilities.maintenances.delete', []), true);
    }
}

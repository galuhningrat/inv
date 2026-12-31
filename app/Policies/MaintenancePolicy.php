<?php

namespace App\Policies;

use App\Models\Asset;
use App\Models\Maintenance;
use App\Models\User;
use Illuminate\Support\Str;

class MaintenancePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->level, config('permissions.abilities.maintenances.viewAny', []), true);
    }

    public function view(User $user, Maintenance $maintenance): bool
    {
        if ($user->level === 'Rektor') {
            return $maintenance->type === 'Emergensi';
        }
        if (in_array($user->level, config('permissions.abilities.maintenances.viewAll', []), true)) {
            return true;
        }
        if (in_array($user->level, config('permissions.abilities.maintenances.viewUnit', []), true)) {
            return $user->unit_id !== null && $maintenance->asset?->unit_id === $user->unit_id;
        }

        return $maintenance->recorded_by === $user->id;
    }

    public function viewAsset(User $user, Asset $asset): bool
    {
        if (in_array($user->level, ['Admin', 'Sarpras'], true)) {
            return true;
        }
        if (in_array($user->level, ['Kalab', 'Kaprodi'], true)) {
            return $user->unit_id !== null && $asset->unit_id === $user->unit_id;
        }

        return $user->unit_id !== null && $asset->unit_id === $user->unit_id
            && Maintenance::query()->where('asset_id', $asset->id)->where('recorded_by', $user->id)->exists();
    }

    public function create(User $user): bool
    {
        return in_array($user->level, config('permissions.abilities.maintenances.create', []), true);
    }

    public function verify(User $user, Maintenance $maintenance): bool
    {
        if ($maintenance->type === 'Emergensi' || $maintenance->status !== 'Menunggu Verifikasi') {
            return false;
        }
        if (in_array($user->level, config('permissions.abilities.maintenances.verifyAll', []), true)) {
            return $user->level !== 'Sarpras' || $user->isSarprasMaintenance();
        }

        return $this->ownsUnit($user, $maintenance)
            && in_array($user->level, config('permissions.abilities.maintenances.verifyUnit', []), true)
            && $this->isUnitCoordinatorForAsset($user, $maintenance->asset);
    }

    public function confirmEmergency(User $user, Maintenance $maintenance): bool
    {
        if ($maintenance->type !== 'Emergensi' || $maintenance->status !== 'Menunggu Konfirmasi Unit') {
            return false;
        }
        $asset = $maintenance->asset;
        if (! $asset || ! $user->unit_id || $asset->unit_id !== $user->unit_id) {
            return false;
        }

        $coordinator = $this->coordinatorLevel($asset);
        if ($coordinator === $user->level) {
            return true;
        }

        // Sarpras/Admin can act directly when this unit has no matching coordinator.
        if ($coordinator === null && in_array($user->level, ['Sarpras', 'Admin'], true)) {
            return true;
        }

        return false;
    }

    public function activateEmergency(User $user, Maintenance $maintenance): bool
    {
        if ($user->level === 'Sarpras' && ! $user->isSarprasMaintenance()) {
            return false;
        }
        return $maintenance->type === 'Emergensi'
            && $maintenance->status === 'Terkonfirmasi'
            && in_array($user->level, config('permissions.abilities.maintenances.confirmEmergencyAll', []), true);
    }

    public function manageEmergency(User $user, Maintenance $maintenance): bool
    {
        if ($user->level === 'Sarpras' && ! $user->isSarprasMaintenance()) {
            return false;
        }
        return $maintenance->type === 'Emergensi'
            && in_array($maintenance->status, ['Respons Diaktifkan', 'Dalam Penanganan', 'Menunggu Komponen'], true)
            && in_array($user->level, config('permissions.abilities.maintenances.manageEmergency', []), true);
    }

    public function decideEmergency(User $user, Maintenance $maintenance): bool
    {
        return $maintenance->type === 'Emergensi'
            && $maintenance->status === 'Laporan Menunggu Review Ketua STTI'
            && in_array($user->level, config('permissions.abilities.maintenances.reviewEmergency', []), true);
    }

    public function update(User $user, Maintenance $maintenance): bool
    {
        if ($maintenance->type === 'Emergensi') {
            return $this->manageEmergency($user, $maintenance);
        }
        if (in_array($maintenance->status, ['Menunggu Verifikasi', 'Ditolak', 'Selesai'], true)) {
            return false;
        }
        if (in_array($user->level, config('permissions.abilities.maintenances.manageAll', []), true)) {
            return $user->level !== 'Sarpras' || $user->isSarprasMaintenance();
        }

        return $this->ownsUnit($user, $maintenance)
            && in_array($user->level, config('permissions.abilities.maintenances.manageUnit', []), true);
    }

    public function delete(User $user, Maintenance $maintenance): bool
    {
        return in_array($user->level, config('permissions.abilities.maintenances.delete', []), true)
            && $maintenance->status === 'Menunggu Verifikasi'
            && $maintenance->recorded_by === $user->id;
    }

    public function downloadAttachment(User $user, Maintenance $maintenance): bool
    {
        return $this->view($user, $maintenance);
    }

    public function downloadPdf(User $user, Maintenance $maintenance): bool
    {
        return $this->view($user, $maintenance)
            && ($maintenance->type !== 'Emergensi' || in_array($user->level, ['Admin', 'Sarpras', 'Rektor'], true));
    }

    public function attach(User $user, Maintenance $maintenance): bool
    {
        return $maintenance->recorded_by === $user->id
            || (in_array($user->level, config('permissions.abilities.maintenances.manageAll', []), true) && ($user->level !== 'Sarpras' || $user->isSarprasMaintenance()))
            || ($user->unit_id !== null && $maintenance->asset?->unit_id === $user->unit_id
                && in_array($user->level, config('permissions.abilities.maintenances.manageUnit', []), true));
    }

    private function ownsUnit(User $user, Maintenance $maintenance): bool
    {
        return $user->unit_id !== null && $maintenance->asset?->unit_id === $user->unit_id;
    }

    private function isUnitCoordinatorForAsset(User $user, ?Asset $asset): bool
    {
        return $asset && $this->coordinatorLevel($asset) === $user->level;
    }

    private function coordinatorLevel(Asset $asset): ?string
    {
        $category = Str::lower((string) (($asset->unit?->category ?? '').' '.($asset->unit?->type ?? '')));
        return str_contains($category, 'lab') ? 'Kalab'
            : ((str_contains($category, 'prodi') || str_contains($category, 'studi')) ? 'Kaprodi' : null);
    }
}

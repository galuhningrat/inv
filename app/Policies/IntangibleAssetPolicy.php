<?php

namespace App\Policies;

use App\Models\IntangibleAsset;
use App\Models\User;

class IntangibleAssetPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->canManage($user) || $this->canViewUnit($user);
    }

    public function view(User $user, IntangibleAsset $intangibleAsset): bool
    {
        if ($this->canManage($user)) {
            return true;
        }

        return $this->canViewUnit($user)
            && $user->unit_id !== null
            && (int) $intangibleAsset->unit_id === (int) $user->unit_id;
    }

    public function create(User $user): bool
    {
        return $this->canManage($user);
    }

    public function update(User $user, IntangibleAsset $intangibleAsset): bool
    {
        return $this->canManage($user);
    }

    public function delete(User $user, IntangibleAsset $intangibleAsset): bool
    {
        return $this->canManage($user);
    }

    public function downloadCertificate(User $user, IntangibleAsset $intangibleAsset): bool
    {
        return $this->view($user, $intangibleAsset);
    }

    private function canManage(User $user): bool
    {
        return in_array($user->level, config('permissions.abilities.intangibleAssets.manageAll', []), true);
    }

    private function canViewUnit(User $user): bool
    {
        return in_array($user->level, config('permissions.abilities.intangibleAssets.viewUnit', []), true);
    }
}
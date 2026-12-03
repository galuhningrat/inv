<?php

namespace App\Policies;

use App\Models\IntangibleAsset;
use App\Models\User;

class IntangibleAssetPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->canManage($user);
    }

    public function view(User $user, IntangibleAsset $intangibleAsset): bool
    {
        return $this->canManage($user);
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
        return $this->canManage($user);
    }

    private function canManage(User $user): bool
    {
        return in_array($user->level, config('permissions.abilities.intangibleAssets.manageAll', []), true);
    }
}

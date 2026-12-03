<?php

namespace App\Policies;

use App\Models\User;
use App\Models\AssetRequest;

class AssetRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->level, config('permissions.abilities.assetRequests.viewAny', []), true);
        // Keuangan tetap masuk meski tidak eksplisit di daftar menu Anda —
        // dibutuhkan supaya bisa akses tombol "Konfirmasi Dana Cair" yang sudah kita bangun.
    }

    public function view(User $user, AssetRequest $assetRequest): bool
    {
        if (in_array($user->level, config('permissions.abilities.assetRequests.viewAll', []), true))
            return true;
        if (in_array($user->level, config('permissions.abilities.assetRequests.viewUnit', []), true))
            return $assetRequest->unit_id === $user->unit_id;
        return $assetRequest->requester_id === $user->id;
    }

    public function create(User $user): bool
    {
        return in_array($user->level, config('permissions.abilities.assetRequests.create', []), true);
    }

    public function update(User $user, AssetRequest $assetRequest): bool
    {
        if (in_array($user->level, config('permissions.abilities.assetRequests.manageAll', []), true))
            return true;
        return in_array($user->level, config('permissions.abilities.assetRequests.viewUnit', []), true)
            && $assetRequest->requester_id === $user->id
            && $assetRequest->status === 'Pending';
    }

    public function delete(User $user, AssetRequest $assetRequest): bool
    {
        return in_array($user->level, config('permissions.abilities.assetRequests.manageAll', []), true) && $assetRequest->status === 'Pending';
    }

    public function verify(User $user, AssetRequest $assetRequest): bool
    {
        return in_array($user->level, config('permissions.abilities.assetRequests.verify', []), true) && $assetRequest->status === 'Pending';
    }

    public function approve(User $user, AssetRequest $assetRequest): bool
    {
        return in_array($user->level, config('permissions.abilities.assetRequests.approve', []), true) && $assetRequest->status === 'Diverifikasi';
    }

    public function reject(User $user, AssetRequest $assetRequest): bool
    {
        return in_array($user->level, config('permissions.abilities.assetRequests.reject', []), true) && $assetRequest->status === 'Diverifikasi';
    }

    public function disburse(User $user, AssetRequest $assetRequest): bool
    {
        return in_array($user->level, config('permissions.abilities.assetRequests.disburse', []), true) && $assetRequest->status === 'Disetujui';
    }

    public function confirmPhysical(User $user, AssetRequest $assetRequest): bool
    {
        return in_array($user->level, config('permissions.abilities.assetRequests.confirmPhysical', []), true) && $assetRequest->status === 'Dana Cair';
    }

    public function receive(User $user, AssetRequest $assetRequest): bool
    {
        return in_array($user->level, config('permissions.abilities.assetRequests.receive', []), true) && $assetRequest->status === 'Dikonfirmasi';
    }
}

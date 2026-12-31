<?php

namespace App\Policies;

use App\Models\AssetRequest;
use App\Models\AssetRequestItem;
use App\Models\ServiceRequestItem;
use App\Models\User;

class AssetRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->level, config('permissions.abilities.assetRequests.viewAny', []), true);
    }

    public function view(User $user, AssetRequest $assetRequest): bool
    {
        if (in_array($user->level, config('permissions.abilities.assetRequests.viewAll', []), true)) {
            return true;
        }

        return in_array($user->level, config('permissions.abilities.assetRequests.viewUnit', []), true)
            && $user->unit_id !== null
            && (int) $assetRequest->unit_id === (int) $user->unit_id;
    }

    public function create(User $user): bool
    {
        if ($user->level === 'Sarpras' && ! $user->isSarprasProcurement()) {
            return false;
        }
        return in_array($user->level, config('permissions.abilities.assetRequests.create', []), true);
    }

    public function update(User $user, AssetRequest $assetRequest): bool
    {
        if ($assetRequest->status !== 'Pending') {
            return false;
        }

        return in_array($user->level, config('permissions.abilities.assetRequests.manageAll', []), true)
            || (in_array($user->level, config('permissions.abilities.assetRequests.viewUnit', []), true)
                && $assetRequest->requester_id === $user->id
                && (int) $assetRequest->unit_id === (int) $user->unit_id);
    }

    public function delete(User $user, AssetRequest $assetRequest): bool
    {
        return in_array($user->level, config('permissions.abilities.assetRequests.manageAll', []), true)
            && $assetRequest->status === 'Pending';
    }

    public function verify(User $user, AssetRequest $assetRequest): bool
    {
        if ($user->level === 'Sarpras' && ! $user->isSarprasProcurement()) {
            return false;
        }
        return in_array($user->level, config('permissions.abilities.assetRequests.verify', []), true)
            && $assetRequest->status === 'Pending';
    }

    public function approve(User $user, AssetRequest $assetRequest): bool
    {
        return in_array($user->level, config('permissions.abilities.assetRequests.approve', []), true)
            && $assetRequest->status === 'Diverifikasi'
            && $assetRequest->requester_id !== $user->id
            && $assetRequest->verified_by !== $user->id;
    }

    public function reject(User $user, AssetRequest $assetRequest): bool
    {
        return in_array($user->level, config('permissions.abilities.assetRequests.reject', []), true)
            && $assetRequest->status === 'Diverifikasi'
            && $assetRequest->requester_id !== $user->id
            && $assetRequest->verified_by !== $user->id;
    }

    public function disburse(User $user, AssetRequest $assetRequest): bool
    {
        if (! in_array($user->level, config('permissions.abilities.assetRequests.disburse', []), true)
            || $assetRequest->status !== 'Disetujui'
            || $assetRequest->requester_id === $user->id) {
            return false;
        }

        $hasApprovedItem = $assetRequest->items()->where('approval_status', 'approved')->exists()
            || $assetRequest->serviceItems()->where('approval_status', 'approved')->exists();
        $hasPendingItem = $assetRequest->items()->where('approval_status', 'pending')->exists()
            || $assetRequest->serviceItems()->where('approval_status', 'pending')->exists();

        return $hasApprovedItem && ! $hasPendingItem;
    }

    public function confirmPhysical(User $user, AssetRequest $assetRequest): bool
    {
        if ($user->level === 'Sarpras' && ! $user->isSarprasProcurement()) {
            return false;
        }
        return in_array($user->level, config('permissions.abilities.assetRequests.confirmPhysical', []), true)
            && $assetRequest->status === 'Dana Cair';
    }

    public function receive(User $user, AssetRequest $assetRequest): bool
    {
        return in_array($user->level, config('permissions.abilities.assetRequests.receive', []), true)
            && in_array($assetRequest->status, ['Dikonfirmasi', 'Diterima Sebagian'], true)
            && $assetRequest->items()->where('approval_status', 'approved')->exists()
            && ! $assetRequest->items()->where('approval_status', 'pending')->exists();
    }

    public function downloadReceiptProof(User $user, AssetRequest $assetRequest, AssetRequestItem $item): bool
    {
        return in_array($user->level, config('permissions.abilities.assetRequests.downloadReceiptProof', []), true)
            && (int) $item->asset_request_id === (int) $assetRequest->id
            && ($item->receipt_proof_file !== null || $item->lightReceiptLogs()->whereNotNull('proof_file')->exists());
    }

    public function completeService(User $user, AssetRequest $assetRequest): bool
    {
        if ($user->level === 'Sarpras' && ! $user->isSarprasProcurement()) {
            return false;
        }
        return in_array($user->level, config('permissions.abilities.assetRequests.completeService', []), true)
            && $assetRequest->isServiceRequest()
            && $assetRequest->status === 'Dana Cair'
            && $assetRequest->serviceItems()->where('approval_status', 'approved')->exists()
            && ! $assetRequest->serviceItems()->where('approval_status', 'pending')->exists();
    }

    public function approveItem(User $user, AssetRequest $assetRequest, AssetRequestItem $item): bool
    {
        $itemUnitId = (int) ($item->unit_id ?? $assetRequest->unit_id);
        $status = strtolower(trim((string) ($item->approval_status ?? 'pending'))) ?: 'pending';

        return in_array($user->level, config('permissions.abilities.assetRequests.approve', []), true)
            && $assetRequest->status === 'Diverifikasi'
            && $assetRequest->requester_id !== $user->id
            && $assetRequest->verified_by !== $user->id
            && $item->asset_request_id === $assetRequest->id
            && $itemUnitId === (int) $assetRequest->unit_id
            && $status === 'pending';
    }

    public function approveServiceItem(User $user, AssetRequest $assetRequest, ServiceRequestItem $item): bool
    {
        $itemUnitId = (int) ($item->unit_id ?? $assetRequest->unit_id);
        $status = strtolower(trim((string) ($item->approval_status ?? 'pending'))) ?: 'pending';

        return in_array($user->level, config('permissions.abilities.assetRequests.approve', []), true)
            && $assetRequest->status === 'Diverifikasi'
            && $assetRequest->requester_id !== $user->id
            && $assetRequest->verified_by !== $user->id
            && $item->asset_request_id === $assetRequest->id
            && $itemUnitId === (int) $assetRequest->unit_id
            && $status === 'pending';
    }
}

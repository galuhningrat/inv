<?php

namespace App\Policies;

use App\Models\AssetRequest;
use App\Models\ProcurementOffer;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class ProcurementOfferPolicy
{
    public function viewAny(User $user, AssetRequest $assetRequest): bool
    {
        return in_array($user->level, config('permissions.abilities.procurementOffers.view', []), true)
            && Gate::forUser($user)->allows('view', $assetRequest);
    }

    public function view(User $user, ProcurementOffer $offer): bool
    {
        return $this->viewAny($user, $offer->assetRequest);
    }

    public function create(User $user, AssetRequest $assetRequest): bool
    {
        return in_array($user->level, config('permissions.abilities.procurementOffers.create', []), true)
            && $assetRequest->isAssetRequest()
            && Gate::forUser($user)->allows('view', $assetRequest)
            && in_array($assetRequest->status, ['Disetujui', 'Dana Cair'], true)
            && $assetRequest->items()->where('approval_status', 'approved')->exists();
    }

    public function select(User $user, ProcurementOffer $offer): bool
    {
        return in_array($user->level, config('permissions.abilities.procurementOffers.select', []), true)
            && Gate::forUser($user)->allows('view', $offer->assetRequest)
            && in_array($offer->assetRequest->status, ['Disetujui', 'Dana Cair'], true)
            && $offer->status !== 'Dipilih';
    }

    public function download(User $user, ProcurementOffer $offer): bool
    {
        return $this->view($user, $offer);
    }
}

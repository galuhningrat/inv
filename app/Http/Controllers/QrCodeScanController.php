<?php

namespace App\Http\Controllers;

use App\Models\QrCode;
use App\Models\User;
use App\Policies\AssetPolicy;
use App\Support\QrScanToken;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class QrCodeScanController extends Controller
{
    public function show(Request $request, string $token)
    {
        $user = $request->user();
        $hash = QrScanToken::hash($token);

        $qrCode = QrCode::query()
            ->where('scan_token_hash', $hash)
            ->where('status', 'Aktif')
            ->whereHas('asset', function (Builder $query) use ($user): void {
                app(AssetPolicy::class)->scopeScanQuery($query, $user);
            })
            ->with(['asset.batch.assetType', 'asset.unit', 'asset.location_ref'])
            ->first();

        if (! $qrCode || ! $qrCode->asset || Gate::forUser($user)->denies('viewScan', $qrCode->asset)) {
            return response()->view('qrcodes.scan', ['asset' => null], 404);
        }

        $asset = $qrCode->asset;
        $scanAsset = [
            'name' => $asset->name,
            'asset_id' => $asset->asset_id,
            'type' => $asset->batch?->assetType?->name,
            'condition' => $asset->condition,
            'status' => $asset->status,
            'unit' => $asset->unit?->name,
            'location' => $asset->location_detail ?: ($asset->location_ref?->name ?: $asset->location),
            'image_url' => $asset->image_url,
        ];

        return response()->view('qrcodes.scan', ['asset' => $scanAsset]);
    }

}

<?php

namespace App\Notifications;

use App\Models\IntangibleAsset;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class IntangibleAssetExpiryReminder extends Notification
{
    use Queueable;

    public function __construct(
        private readonly IntangibleAsset $asset,
        private readonly string $eventType,
        private readonly int $daysUntilExpiry,
        public ?string $dedupeKey = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $eventLabels = [
            'expiring_soon' => 'Masa berlaku aset akan berakhir',
            'expires_today' => 'Masa berlaku aset berakhir hari ini',
            'expired' => 'Aset non-fisik telah kedaluwarsa',
        ];

        return [
            'title' => $eventLabels[$this->eventType] ?? 'Pengingat masa berlaku aset',
            'message' => $eventLabels[$this->eventType] ?? 'Pengingat masa berlaku aset',
            'event_type' => $this->eventType,
            'asset_id' => $this->asset->id,
            'asset_name' => $this->asset->name,
            'asset_code' => $this->asset->asset_code,
            'expiry_date' => $this->asset->expiry_date?->toDateString(),
            'days_until_expiry' => $this->daysUntilExpiry,
            'days_overdue' => max(0, -$this->daysUntilExpiry),
            'unit_name' => $this->asset->unit?->name,
            'dedupe_key' => $this->dedupeKey,
            'url' => route('intangible-assets.show', $this->asset),
        ];
    }
}

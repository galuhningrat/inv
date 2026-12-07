<?php

namespace App\Notifications;

use App\Models\Maintenance;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MaintenanceEmergencyActivated extends Notification
{
    use Queueable;

    public function __construct(private readonly Maintenance $maintenance) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'maintenance_id' => $this->maintenance->id,
            'ticket_number' => $this->maintenance->maintenance_id,
            'message' => 'Respons darurat perlu ditangani.',
            'url' => route('maintenances.show', $this->maintenance),
        ];
    }
}

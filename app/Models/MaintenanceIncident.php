<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceIncident extends Model
{
    protected $fillable = [
        'maintenance_id', 'detected_at', 'location', 'chronology', 'incident_condition',
        'operational_impact', 'urgency', 'unit_confirmed_by', 'unit_confirmed_at',
        'unit_confirmation_notes', 'area_secured', 'emergency_activated_by', 'emergency_activated_at',
        'priority', 'vendor_name', 'vendor_contact', 'technician_type', 'technician_user_id',
        'technician_name', 'technician_contact', 'response_started_at', 'emergency_actions',
        'report_submitted_at', 'recommendation', 'rector_decision', 'rector_decided_by',
        'rector_decided_at', 'rector_notes',
    ];

    protected function casts(): array
    {
        return ['area_secured' => 'boolean'] + array_fill_keys([
            'detected_at', 'unit_confirmed_at', 'emergency_activated_at',
            'response_started_at', 'report_submitted_at', 'rector_decided_at',
        ], 'datetime');
    }

    public function maintenance()
    {
        return $this->belongsTo(Maintenance::class);
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_user_id');
    }

    public function rector()
    {
        return $this->belongsTo(User::class, 'rector_decided_by');
    }

    public function emergencyActivator()
    {
        return $this->belongsTo(User::class, 'emergency_activated_by');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceAttachment extends Model
{
    protected $fillable = ['maintenance_id', 'uploaded_by', 'category', 'storage_path', 'original_name', 'mime_type', 'size'];

    public function maintenance()
    {
        return $this->belongsTo(Maintenance::class);
    }
}

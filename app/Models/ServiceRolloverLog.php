<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRolloverLog extends Model
{
    protected $fillable = [
        'original_item_id',
        'new_item_id',
        'actor_id',
        'source_month',
        'source_year',
        'target_month',
        'target_year',
        'reason',
    ];

    public function originalItem()
    {
        return $this->belongsTo(ServiceRequestItem::class, 'original_item_id');
    }

    public function newItem()
    {
        return $this->belongsTo(ServiceRequestItem::class, 'new_item_id');
    }
}

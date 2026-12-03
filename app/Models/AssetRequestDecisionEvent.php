<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetRequestDecisionEvent extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'asset_request_id',
        'asset_request_item_id',
        'service_request_item_id',
        'actor_id',
        'action',
        'from_status',
        'to_status',
        'notes',
        'metadata',
        'created_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'created_at' => 'datetime',
    ];

    public function assetRequest()
    {
        return $this->belongsTo(AssetRequest::class);
    }

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function assetRequestItem()
    {
        return $this->belongsTo(AssetRequestItem::class);
    }

    public function serviceRequestItem()
    {
        return $this->belongsTo(ServiceRequestItem::class);
    }
}

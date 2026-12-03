<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LightReceiptLog extends Model
{
    use HasFactory;

    protected $table = 'light_receipt_logs';

    protected $fillable = [
        'asset_request_item_id',
        'received_quantity',
        'notes',
        'proof_file',
        'received_by',
        'unit_id',
        'location_id',
        'location_detail',
    ];

    protected function proofDownloadUrl(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return \Illuminate\Database\Eloquent\Casts\Attribute::make(
            get: fn () => $this->proof_file ? route('requests.receipt-proof.download', $this->assetRequestItem) : null,
        );
    }

    // Relasi ke item pengajuan aset
    public function assetRequestItem()
    {
        return $this->belongsTo(AssetRequestItem::class);
    }

    // Relasi ke user yang menerima
    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}

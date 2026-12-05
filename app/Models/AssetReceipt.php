<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class AssetReceipt extends Model
{
    use HasFactory;

    protected $fillable = [
        'receipt_number',
        'asset_request_id',
        'received_date',
        'received_by',
        'receiver_name',
        'procurement_head_name',
        'recipient_department',
        'notes',
        'items_snapshot',
        'signed_file_path',
        'signed_file_name',
        'signed_uploaded_by',
        'signed_uploaded_at',
    ];

    protected $casts = [
        'received_date'      => 'date',
        'items_snapshot'     => 'array',
        'signed_uploaded_at' => 'datetime',
    ];

    public function assetRequest()
    {
        return $this->belongsTo(AssetRequest::class);
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public static function generateNumber($date = null): string
    {
        $dt = $date ? Carbon::parse($date) : now();
        $prefix = sprintf('FPB/%s/%s/', $dt->format('Y'), $dt->format('m'));

        $latest = self::where('receipt_number', 'like', $prefix . '%')
            ->orderByDesc('receipt_number')
            ->value('receipt_number');

        $next = 1;
        if ($latest && preg_match('/(\d+)$/', $latest, $m)) {
            $next = ((int) $m[1]) + 1;
        }

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
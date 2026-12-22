<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BorrowingItem extends Model
{
    protected $fillable = ['borrowing_id', 'item_kind', 'room_name', 'asset_id', 'asset_code_snapshot', 'asset_name_snapshot', 'owner_unit_id', 'owner_unit_snapshot', 'requested_quantity', 'approved_quantity', 'handed_over_quantity', 'returned_quantity', 'lost_quantity', 'unit', 'item_note', 'handover_condition', 'handover_note'];

    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function returnItems()
    {
        return $this->hasMany(BorrowingReturnItem::class);
    }
}

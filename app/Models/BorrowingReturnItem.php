<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BorrowingReturnItem extends Model
{
    protected $fillable = ['borrowing_return_id', 'borrowing_item_id', 'quantity_returned', 'quantity_lost', 'condition', 'notes'];

    public function borrowingItem()
    {
        return $this->belongsTo(BorrowingItem::class);
    }

    public function borrowingReturn()
    {
        return $this->belongsTo(BorrowingReturn::class);
    }
}

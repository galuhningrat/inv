<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BorrowingReturn extends Model
{
    protected $fillable = ['borrowing_id', 'received_by', 'returned_at', 'overall_status', 'condition_notes', 'guarantee_returned'];

    protected $casts = ['returned_at' => 'datetime', 'guarantee_returned' => 'boolean'];

    public function items()
    {
        return $this->hasMany(BorrowingReturnItem::class);
    }

    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }
}

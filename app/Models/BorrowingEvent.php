<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use LogicException;

class BorrowingEvent extends Model
{
    public $timestamps = false;

    protected $fillable = ['borrowing_id', 'actor_id', 'event', 'from_status', 'to_status', 'notes', 'metadata', 'created_at'];

    protected $casts = ['metadata' => 'array', 'created_at' => 'datetime'];

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Borrowing events are append-only.'));
        static::deleting(fn () => throw new LogicException('Borrowing events are append-only.'));
    }

    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}

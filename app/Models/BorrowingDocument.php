<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BorrowingDocument extends Model
{
    public $timestamps = false;

    protected $fillable = ['borrowing_id', 'generated_by', 'document_type', 'storage_path', 'sha256', 'generated_at'];

    protected $casts = ['generated_at' => 'datetime'];

    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }
}

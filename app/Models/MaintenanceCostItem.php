<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceCostItem extends Model
{
    protected $fillable = ['maintenance_id', 'category', 'description', 'quantity', 'unit_price', 'subtotal'];

    protected function casts(): array
    {
        return ['quantity' => 'decimal:2', 'unit_price' => 'decimal:2', 'subtotal' => 'decimal:2'];
    }

    public function maintenance()
    {
        return $this->belongsTo(Maintenance::class);
    }
}

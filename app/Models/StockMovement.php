<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'movement_number',
        'product_id',
        'ruko_id',
        'type',
        'quantity',
        'stock_before',
        'stock_after',
        'notes',
        'created_by',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function ruko()
    {
        return $this->belongsTo(User::class, 'ruko_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
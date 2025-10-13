<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockHistory extends Model
{
    use HasFactory;
    protected $fillable = [
        'stock_id',
        'user_id',
        'type',
        'quantity_before',
        'quantity_after',
        'quantity_change',
        'notes',
    ];
    public function stock()
    {
        return $this->belongsTo(Stock::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
}

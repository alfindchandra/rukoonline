<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockReceipt extends Model
{
    use HasFactory;

    protected $fillable = [
        'receipt_number',
        'ruko_id',
        'receipt_date',
        'supplier_name',
        'notes',
        'total_amount',
        'status',
        'created_by',
    ];

    protected $casts = [
        'receipt_date' => 'date',
        'total_amount' => 'decimal:2',
    ];

    public function ruko()
    {
        return $this->belongsTo(User::class, 'ruko_id');
    }

    public function items()
    {
        return $this->hasMany(StockReceiptItem::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

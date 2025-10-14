<?php
// app/Models/StockTransfer.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockTransfer extends Model
{
    use HasFactory;

    protected $fillable = [
        'transfer_number',
        'from_ruko_id',
        'to_ruko_id',
        'transfer_date',
        'transfer_type',
        'notes',
        'status',
        'created_by',
        'received_by',
        'received_at',
    ];

    protected $casts = [
        'transfer_date' => 'date',
        'received_at' => 'datetime',
    ];

    public function fromRuko()
    {
        return $this->belongsTo(User::class, 'from_ruko_id');
    }

    public function toRuko()
    {
        return $this->belongsTo(User::class, 'to_ruko_id');
    }

    public function items()
    {
        return $this->hasMany(StockTransferItem::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }
    
    // Helper method to check if transfer is from central warehouse
    public function isFromCentral()
    {
        return $this->transfer_type === 'pusat' || $this->from_ruko_id === null;
    }
    
    // Helper method to get source name
    public function getSourceNameAttribute()
    {
        if ($this->isFromCentral()) {
            return 'Pusat';
        }
        return $this->fromRuko ? $this->fromRuko->ruko_name : '-';
    }
}
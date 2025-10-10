<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'barcode',
        'category_id',
        'description',
        'price',
        'cost_price',
        'unit',
        'min_stock',
        'image',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    // Get total stock across all rukos
    public function getTotalStockAttribute()
    {
        return $this->stocks()->sum('quantity');
    }

    // Check if stock is low
    public function getIsLowStockAttribute()
    {
        return $this->total_stock <= $this->min_stock;
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'ingredient_id',
        'qty_on_hand',
        'reorder_point'
    ];

    protected $casts = [
        'qty_on_hand' => 'decimal:3',
        'reorder_point' => 'decimal:3',
    ];

    // Relationships
    public function ingredient()
    {
        return $this->belongsTo(Ingredient::class);
    }

    // Scopes
    public function scopeLowStock($query)
    {
        return $query->whereRaw('qty_on_hand <= reorder_point');
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('qty_on_hand', '<=', 0);
    }

    // Helper Methods
    public function getStockStatusAttribute()
    {
        if ($this->qty_on_hand <= 0) {
            return 'out_of_stock';
        } elseif ($this->qty_on_hand <= $this->reorder_point) {
            return 'low_stock';
        } else {
            return 'in_stock';
        }
    }

    public function getStockValueAttribute()
    {
        return $this->qty_on_hand * $this->ingredient->cost_per_unit;
    }
}
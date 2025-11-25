<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Ingredient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'unit',
        'cost_per_unit'
    ];

    protected $casts = [
        'cost_per_unit' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========== RELATIONSHIPS ==========
    public function bomItems(): HasMany
    {
        return $this->hasMany(BomItem::class);
    }

    public function inventory(): HasOne
    {
        return $this->hasOne(Inventory::class);
    }

    public function purchaseItems(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function menus(): BelongsToMany
    {
        return $this->belongsToMany(Menu::class, 'bom_items')
                    ->withPivot('qty_used')
                    ->withTimestamps();
    }

    // ========== SCOPES ==========
    public function scopeLowStock($query)
    {
        return $query->whereHas('inventory', function ($q) {
            $q->whereRaw('qty_on_hand <= reorder_point');
        });
    }

    public function scopeOutOfStock($query)
    {
        return $query->whereHas('inventory', function ($q) {
            $q->where('qty_on_hand', '<=', 0);
        });
    }

    public function scopeWithStockInfo($query)
    {
        return $query->with(['inventory']);
    }

    // ========== HELPER METHODS ==========
    public function getCurrentStockAttribute(): float
    {
        return $this->inventory ? $this->inventory->qty_on_hand : 0;
    }

    public function getStockValueAttribute(): float
    {
        return $this->current_stock * $this->cost_per_unit;
    }

    public function getFormattedCostAttribute(): string
    {
        return 'Rp ' . number_format($this->cost_per_unit, 0, ',', '.');
    }

    public function getStockStatusAttribute(): string
    {
        if (!$this->inventory) {
            return 'no_data';
        }

        if ($this->inventory->qty_on_hand <= 0) {
            return 'out_of_stock';
        } elseif ($this->inventory->qty_on_hand <= $this->inventory->reorder_point) {
            return 'low_stock';
        } else {
            return 'in_stock';
        }
    }

    public function getStockStatusColorAttribute(): string
    {
        return match($this->stock_status) {
            'out_of_stock' => 'error',
            'low_stock' => 'warning',
            'in_stock' => 'success',
            default => 'neutral'
        };
    }

    public function isLowStock(): bool
    {
        return $this->stock_status === 'low_stock';
    }

    public function isOutOfStock(): bool
    {
        return $this->stock_status === 'out_of_stock';
    }
}
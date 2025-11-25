<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sku',
        'price',
        'category_id',
        'image',
        'prep_time',
        'is_active'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'prep_time' => 'integer',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========== RELATIONSHIPS ==========
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function bomItems(): HasMany
    {
        return $this->hasMany(BomItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class, 'bom_items')
                    ->withPivot('qty_used')
                    ->withTimestamps();
    }

    // ========== SCOPES ==========
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_active', true);
    }

    // ========== HELPER METHODS ==========
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getPreparationTimeFormattedAttribute(): string
    {
        return $this->prep_time . ' menit';
    }

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }

        return asset('storage/menus/' . $this->image);
    }

    public function getCostOfGoodsSoldAttribute(): float
    {
        return $this->bomItems->sum(function ($bomItem) {
            return $bomItem->qty_used * $bomItem->ingredient->cost_per_unit;
        });
    }

    public function getProfitMarginAttribute(): float
    {
        if ($this->price == 0) return 0;
        return (($this->price - $this->cost_of_goods_sold) / $this->price) * 100;
    }

    public function isAvailable(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        // Check if all ingredients are available
        foreach ($this->bomItems as $bomItem) {
            if (!$bomItem->ingredient->inventory || 
                $bomItem->ingredient->inventory->qty_on_hand < $bomItem->qty_used) {
                return false;
            }
        }

        return true;
    }
}
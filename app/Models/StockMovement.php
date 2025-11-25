<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'ingredient_id',
        'qty',
        'movement_type',
        'ref_type',
        'ref_id',
        'user_id'
    ];

    protected $casts = [
        'qty' => 'decimal:3',
    ];

    // Relationships
    public function ingredient()
    {
        return $this->belongsTo(Ingredient::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeIn($query)
    {
        return $query->where('movement_type', 'IN');
    }

    public function scopeOut($query)
    {
        return $query->where('movement_type', 'OUT');
    }

    public function scopeAdjustment($query)
    {
        return $query->where('movement_type', 'ADJ');
    }
}
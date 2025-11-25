<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'menu_id',
        'qty',
        'unit_price',
        'note',
        'status'
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'qty' => 'integer',
    ];

    // Relationships
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    // Scopes
    public function scopeNew($query)
    {
        return $query->where('status', 'new');
    }

    public function scopeCooking($query)
    {
        return $query->where('status', 'cooking');
    }

    public function scopeDone($query)
    {
        return $query->where('status', 'done');
    }

    // Helper Methods
    public function getTotalPriceAttribute()
    {
        return $this->qty * $this->unit_price;
    }

    public function markAsCooking()
    {
        $this->update(['status' => 'cooking']);
    }

    public function markAsDone()
    {
        $this->update(['status' => 'done']);
    }
}
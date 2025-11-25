<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'table_number',
        'waiter_id',
        'status',
        'subtotal',
        'tax',
        'discount',
        'total'
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========== RELATIONSHIPS ==========
    public function waiter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'waiter_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    // ========== SCOPES ==========
    public function scopeHold($query)
    {
        return $query->where('status', 'hold');
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeCancel($query)
    {
        return $query->where('status', 'cancel');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('created_at', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ]);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year);
    }

    // ========== HELPER METHODS ==========
    public function updateTotals(): void
    {
        $subtotal = $this->orderItems->sum(function ($item) {
            return $item->qty * $item->unit_price;
        });

        $this->update([
            'subtotal' => $subtotal,
            'total' => $subtotal + $this->tax - $this->discount,
        ]);
    }

    public function markAsOpen(): void
    {
        $this->update(['status' => 'open']);
    }

    public function markAsPaid(): void
    {
        $this->update(['status' => 'paid']);
    }

    public function markAsCancel(): void
    {
        $this->update(['status' => 'cancel']);
    }

    public function getFormattedSubtotalAttribute(): string
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format($this->total, 0, ',', '.');
    }

    public function getFormattedTaxAttribute(): string
    {
        return 'Rp ' . number_format($this->tax, 0, ',', '.');
    }

    public function getFormattedDiscountAttribute(): string
    {
        return 'Rp ' . number_format($this->discount, 0, ',', '.');
    }

    public function getItemsCountAttribute(): int
    {
        return $this->orderItems->sum('qty');
    }

    public function getItemsByStatus($status)
    {
        return $this->orderItems()->where('status', $status)->get();
    }

    public function hasNewItems(): bool
    {
        return $this->orderItems()->where('status', 'new')->exists();
    }

    public function hasCookingItems(): bool
    {
        return $this->orderItems()->where('status', 'cooking')->exists();
    }

    public function isHold(): bool
    {
        return $this->status === 'hold';
    }

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isCancel(): bool
    {
        return $this->status === 'cancel';
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'hold' => 'warning',
            'open' => 'info',
            'paid' => 'success',
            'cancel' => 'error',
            default => 'neutral'
        };
    }
}
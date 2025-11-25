<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfitDistribution extends Model
{
    use HasFactory;

    protected $fillable = [
        'snapshot_id',
        'investor_id',
        'total_payout',
        'paid_flag'
    ];

    protected $casts = [
        'total_payout' => 'decimal:2',
        'paid_flag' => 'boolean',
    ];

    // Relationships
    public function snapshot()
    {
        return $this->belongsTo(ProfitSnapshot::class, 'snapshot_id');
    }

    public function investor()
    {
        return $this->belongsTo(Investor::class);
    }

    // Scopes
    public function scopePaid($query)
    {
        return $query->where('paid_flag', true);
    }

    public function scopeUnpaid($query)
    {
        return $query->where('paid_flag', false);
    }
}
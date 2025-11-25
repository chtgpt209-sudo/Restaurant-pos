<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Investor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'contact',
        'fixed_amount',
        'fixed_percentage',
        'variable_percentage'
    ];

    protected $casts = [
        'fixed_amount' => 'decimal:2',
        'fixed_percentage' => 'decimal:2',
        'variable_percentage' => 'decimal:2',
    ];

    // Relationships
    public function profitDistributions()
    {
        return $this->hasMany(ProfitDistribution::class);
    }

    // Helper Methods
    public function getTotalInvestmentAttribute()
    {
        return $this->fixed_amount;
    }

    public function getTotalPayoutsAttribute()
    {
        return $this->profitDistributions()->sum('total_payout');
    }
}
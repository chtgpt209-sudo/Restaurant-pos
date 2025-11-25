<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfitSnapshot extends Model
{
    use HasFactory;

    protected $fillable = [
        'month',
        'sales_total',
        'cogs_total',
        'payroll_total',
        'expenses_total',
        'net_profit'
    ];

    protected $casts = [
        'sales_total' => 'decimal:2',
        'cogs_total' => 'decimal:2',
        'payroll_total' => 'decimal:2',
        'expenses_total' => 'decimal:2',
        'net_profit' => 'decimal:2',
    ];

    // Relationships
    public function profitDistributions()
    {
        return $this->hasMany(ProfitDistribution::class, 'snapshot_id');
    }

    // Helper Methods
    public function calculateNetProfit()
    {
        return $this->sales_total - $this->cogs_total - $this->payroll_total - $this->expenses_total;
    }

    public function getProfitMarginAttribute()
    {
        if ($this->sales_total == 0) return 0;
        return ($this->net_profit / $this->sales_total) * 100;
    }
}
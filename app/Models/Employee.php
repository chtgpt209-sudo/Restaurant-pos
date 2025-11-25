<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'position',
        'salary_type',
        'salary_amount',
        'join_date'
    ];

    protected $casts = [
        'salary_amount' => 'decimal:2',
        'join_date' => 'date',
    ];

    // Relationships
    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }
}
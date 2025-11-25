<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'locale',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    // ========== RELATIONSHIPS ==========
    public function orders()
    {
        return $this->hasMany(Order::class, 'waiter_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    // ========== SCOPES ==========
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    public function scopeWaiters($query)
    {
        return $query->where('role', 'waiter');
    }

    public function scopeChefs($query)
    {
        return $query->where('role', 'chef');
    }

    public function scopeCashiers($query)
    {
        return $query->where('role', 'cashier');
    }

    // ========== ROLE CHECK METHODS ==========
    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    public function isCashier(): bool
    {
        return $this->role === 'cashier';
    }

    public function isWaiter(): bool
    {
        return $this->role === 'waiter';
    }

    public function isChef(): bool
    {
        return $this->role === 'chef';
    }

    public function isAdminFinance(): bool
    {
        return $this->role === 'admin_finance';
    }

    public function isPurchasingOfficer(): bool
    {
        return $this->role === 'purchasing_officer';
    }

    // ========== PERMISSION METHODS ==========
    public function canAccessPOS(): bool
    {
        return in_array($this->role, ['owner', 'manager', 'cashier', 'waiter']);
    }

    public function canAccessKDS(): bool
    {
        return in_array($this->role, ['owner', 'manager', 'chef']);
    }

    public function canAccessBackoffice(): bool
    {
        return in_array($this->role, ['owner', 'manager', 'admin_finance', 'purchasing_officer']);
    }

    public function canManageUsers(): bool
    {
        return in_array($this->role, ['owner', 'manager']);
    }

    // ========== HELPER METHODS ==========
    public function getRoleNameAttribute(): string
    {
        return match($this->role) {
            'owner' => 'Owner',
            'manager' => 'Manager',
            'cashier' => 'Cashier',
            'waiter' => 'Waiter',
            'chef' => 'Chef',
            'admin_finance' => 'Admin Finance',
            'purchasing_officer' => 'Purchasing Officer',
            default => 'Unknown'
        };
    }

    public function getInitialsAttribute(): string
    {
        $names = explode(' ', $this->name);
        $initials = '';
        
        foreach ($names as $name) {
            $initials .= strtoupper(substr($name, 0, 1));
        }
        
        return substr($initials, 0, 2);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========== RELATIONSHIPS ==========
    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class);
    }

    // ========== SCOPES ==========
    public function scopeWithActiveMenus($query)
    {
        return $query->whereHas('menus', function ($q) {
            $q->where('is_active', true);
        });
    }

    public function scopeWithMenuCount($query)
    {
        return $query->withCount(['menus as active_menus_count' => function ($q) {
            $q->where('is_active', true);
        }]);
    }

    // ========== HELPER METHODS ==========
    public function getActiveMenusCountAttribute(): int
    {
        return $this->menus()->where('is_active', true)->count();
    }

    public function hasActiveMenus(): bool
    {
        return $this->menus()->where('is_active', true)->exists();
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public static function isAdmin($user): bool
    {
        return $user->role?->slug === 'admin';
    }

    public static function isDeveloper($user): bool
    {
        return $user->role?->slug === 'developer';
    }

    public static function isClient($user): bool
    {
        return $user->role?->slug === 'client';
    }
}

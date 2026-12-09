<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = ['name', 'description', 'permissions', 'is_system'];

    protected $casts = [
        'permissions' => 'array',
        'is_system' => 'boolean',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /** The Administrator role has every permission, also ones added later. */
    public function allows(string $permission): bool
    {
        return $this->is_system || in_array($permission, $this->permissions ?? [], true);
    }

    public static function administrator(): self
    {
        return static::firstOrCreate(['is_system' => true], [
            'name' => 'Administrator',
            'description' => 'Full access to every part of the admin, including users and roles.',
            'permissions' => [],
        ]);
    }
}

<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'is_active',
        'must_change_password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast. (Laravel 10 reads this property, not a casts() method.)
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'must_change_password' => 'boolean',
    ];

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function isAdministrator(): bool
    {
        return (bool) $this->role?->is_system;
    }

    /** May this user open the admin screen with this permission? */
    public function canAccess(string $permission): bool
    {
        return $this->is_active !== false && (bool) $this->role?->allows($permission);
    }

    /** A user can only hand out access they have themselves. */
    public function covers(?Role $role): bool
    {
        if ($this->isAdministrator()) {
            return true;
        }

        return $role !== null && ! $role->is_system && $this->is_active !== false
            && collect($role->permissions ?? [])->every(fn ($permission) => $this->canAccess($permission));
    }

    /** True when this is the only active Administrator. */
    public function isLastAdministrator(): bool
    {
        return $this->isAdministrator() && $this->is_active !== false
            && ! static::query()->whereKeyNot($this->id)->where('is_active', true)->whereHas('role', fn ($role) => $role->where('is_system', true))->exists();
    }
}

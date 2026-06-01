<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ONLINE_MINUTES = 5;

    protected $fillable = [
        'firstname',
        'lastname',
        'email',
        'password',
        'role',
        'is_active',
        'last_seen_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_seen_at' => 'datetime',
        ];
    }

    public function isOnlineAmong(iterable $onlineUserIds): bool
    {
        if (! $this->is_active) {
            return false;
        }

        return in_array($this->id, array_map('intval', [...$onlineUserIds]), true);
    }

    protected function role(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => UserRole::fromStored($value),
            set: function (UserRole|string|null $value): string {
                if ($value instanceof UserRole) {
                    return $value->value;
                }

                return UserRole::fromStored($value)->value;
            },
        );
    }

    public function requestsAsTechnician(): HasMany
    {
        return $this->hasMany(SpareRequest::class, 'requested_by');
    }

    public function requestsAsReviewer(): HasMany
    {
        return $this->hasMany(SpareRequest::class, 'reviewed_by');
    }

    public function requestsAsDispatcher(): HasMany
    {
        return $this->hasMany(SpareRequest::class, 'dispatched_by');
    }

    public function supplies(): HasMany
    {
        return $this->hasMany(Supply::class, 'created_by');
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->firstname} {$this->lastname}");
    }

    public function hasRole(UserRole $role): bool
    {
        if ($this->role === UserRole::Admin) {
            return true;
        }

        return $this->role === $role;
    }

    public function hasAnyRole(UserRole ...$roles): bool
    {
        if ($this->role === UserRole::Admin) {
            return true;
        }

        return in_array($this->role, $roles, true);
    }
}

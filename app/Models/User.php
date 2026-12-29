<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'password',
        'role',
        'is_active',
        'email_verified_at',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Each panel is named after the role that may open it.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->is_active && $this->role === $panel->getId();
    }

    /**
     * Finds people by a part of their name, email or phone number.
     *
     * @param  Builder<User>  $query
     */
    public function scopeSearch(Builder $query, string $search): void
    {
        $query->when($search !== '', fn (Builder $query) => $query->where(fn (Builder $query) => $query
            ->whereLike('name', "%{$search}%")
            ->orWhereLike('email', "%{$search}%")
            ->orWhereLike('phone', "%{$search}%")));
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function adresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }
}

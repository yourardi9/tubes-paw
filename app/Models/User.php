<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'phone', 'role', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Determine whether the user is an administrator.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Determine whether the user is a kos tenant.
     */
    public function isTenant(): bool
    {
        return $this->role === 'penghuni';
    }

    /**
     * Get all tenant records associated with this user account.
     */
    public function tenants(): HasMany
    {
        return $this->hasMany(Tenant::class);
    }

    /**
     * Get the current active tenant profile for this user.
     */
    public function activeTenant(): HasOne
    {
        return $this->hasOne(Tenant::class)->where('status', 'aktif')->latestOfMany('check_in_date');
    }

    /**
     * Get complaints reported by this user.
     */
    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class, 'reported_by_user_id');
    }

    /**
     * Get announcements created by this user.
     */
    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class);
    }
}

<?php

namespace App\Models;

use App\Enums\Language;
use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

// NOTE: no `Notifiable` trait on purpose (conflicts with our own `notifications` table).
class User extends Authenticatable
{
    use HasApiTokens;

    // `role` is intentionally NOT fillable: set it explicitly (Seeder / server side only).
    protected $fillable = ['name', 'phone', 'password', 'preferred_language'];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'role' => UserRole::class,
            'preferred_language' => Language::class,
        ];
    }

    public function isOwner(): bool
    {
        return $this->role === UserRole::Owner;
    }

    public function borrowingRequests(): HasMany
    {
        return $this->hasMany(BorrowingRequest::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function appNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class);
    }
}

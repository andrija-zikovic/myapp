<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'city',
        'address',
        'bio',
        'profile_photo',
        'latitude',
        'longitude',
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
        ];
    }

    public function isTradesperson(): bool
    {
        return $this->role === 'tradesperson';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function jobRequests(): HasMany
    {
        return $this->hasMany(JobRequest::class);
    }

    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class);
    }

    public function reviewsReceived(): HasMany
    {
        return $this->hasMany(Review::class, 'tradesperson_id');
    }

    public function reviewsGiven(): HasMany
    {
        return $this->hasMany(Review::class, 'reviewer_id');
    }

    public function conversations()
    {
        return Conversation::where('user_one_id', $this->id)
            ->orWhere('user_two_id', $this->id);
    }

    public function averageRating(): float
    {
        return $this->reviewsReceived()->avg('rating') ?? 0;
    }

    public function reviewCount(): int
    {
        return $this->reviewsReceived()->count();
    }
}

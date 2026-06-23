<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $fillable = [
        'title', 'slug', 'description', 'venue', 'date',
        'price_cents', 'total_seats', 'available_seats', 'image_url', 'is_active',
    ];

    protected $casts = [
        'date' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function getPriceAttribute(): string
    {
        return number_format($this->price_cents / 100, 2, ',', ' ') . ' €';
    }

    public function isSoldOut(): bool
    {
        return $this->available_seats <= 0;
    }
}

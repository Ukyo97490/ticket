<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'event_id', 'customer_name', 'customer_email', 'quantity',
        'total_cents', 'stripe_session_id', 'stripe_payment_intent_id', 'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function getTotalAttribute(): string
    {
        return number_format($this->total_cents / 100, 2, ',', ' ') . ' €';
    }

    public function fulfill(): void
    {
        if ($this->status === 'paid') {
            return;
        }

        $this->update(['status' => 'paid']);

        for ($i = 0; $i < $this->quantity; $i++) {
            Ticket::create([
                'order_id' => $this->id,
                'event_id' => $this->event_id,
                'code' => strtoupper(substr(md5(uniqid($this->id . $i, true)), 0, 12)),
            ]);
        }

        $this->event()->decrement('available_seats', $this->quantity);
    }
}

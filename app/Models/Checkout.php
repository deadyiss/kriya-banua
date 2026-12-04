<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Checkout extends Model
{
    protected $fillable = [
        'user_id',
        'address_id',
        'code',
        'recipient_name',
        'recipient_phone',
        'shipping_address',
        'shipping_latitude',
        'shipping_longitude',
        'grand_total',
        'status',
        'expires_at',
        'paid_at',
        'expired_at',
    ];

    protected function casts(): array
    {
        return [
            'shipping_latitude' => 'float',
            'shipping_longitude' => 'float',
            'grand_total' => 'decimal:2',
            'expires_at' => 'datetime',
            'paid_at' => 'datetime',
            'expired_at' => 'datetime',
        ];
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'unpaid' => 'Menunggu Pembayaran',
            'paid' => 'Dibayar (Lunas)',
            'expired' => 'Kedaluwarsa',
            default => $this->status,
        };
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}

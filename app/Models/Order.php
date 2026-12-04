<?php

namespace App\Models;

use DomainException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'checkout_id',
        'store_id',
        'order_number',
        'origin_latitude',
        'origin_longitude',
        'distance_km',
        'total_weight_gram',
        'subtotal',
        'shipping_cost',
        'total',
        'platform_fee',
        'seller_net_amount',
        'courier_name',
        'tracking_number',
        'status',
        'processed_at',
        'shipped_at',
        'completed_at',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'origin_latitude' => 'float',
            'origin_longitude' => 'float',
            'distance_km' => 'float',
            'total_weight_gram' => 'integer',
            'subtotal' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'total' => 'decimal:2',
            'platform_fee' => 'decimal:2',
            'seller_net_amount' => 'decimal:2',
            'processed_at' => 'datetime',
            'shipped_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending_payment' => 'Menunggu Pembayaran',
            'paid' => 'Dibayar',
            'processing' => 'Diproses',
            'shipped' => 'Dikirim',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => $this->status,
        };
    }

    /**
     * FR-21: Penjual hanya boleh paid -> processing.
     */
    public function markProcessing(): void
    {
        if ($this->status !== 'paid') {
            throw new DomainException('Pesanan hanya dapat diproses ketika berstatus Dibayar.');
        }

        $this->update([
            'status' => 'processing',
            'processed_at' => now(),
        ]);
    }

    /**
     * FR-21: Penjual hanya boleh processing -> shipped dengan kurir & nomor resi wajib.
     */
    public function markShipped(string $courierName, string $trackingNumber): void
    {
        if ($this->status !== 'processing') {
            throw new DomainException('Pesanan hanya dapat dikirim setelah berstatus Diproses.');
        }

        $this->update([
            'status' => 'shipped',
            'courier_name' => trim($courierName),
            'tracking_number' => trim($trackingNumber),
            'shipped_at' => now(),
        ]);
    }

    /**
     * FR-22: Pembeli mengonfirmasi pesanan diterima (shipped -> completed).
     */
    public function confirmCompleted(): void
    {
        if ($this->status !== 'shipped') {
            throw new DomainException('Pesanan hanya dapat dikonfirmasi selesai setelah berstatus Dikirim.');
        }

        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);
    }

    public function checkout(): BelongsTo
    {
        return $this->belongsTo(Checkout::class);
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}

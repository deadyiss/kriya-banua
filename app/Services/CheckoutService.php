<?php

namespace App\Services;

use App\Models\Address;
use App\Models\Checkout;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutService
{
    public function __construct(
        private readonly ShippingService $shippingService
    ) {}

    /**
     * Pratinjau rincian pengelompokan pesanan & estimasi ongkir per toko sebelum submit checkout.
     */
    public function previewForAddress(User $buyer, ?Address $address): array
    {
        $cartItems = $buyer->cartItems()
            ->with(['product.store.region', 'product.primaryImage'])
            ->get();

        $groups = [];
        $subtotalAll = 0.0;
        $shippingAll = 0.0;

        foreach ($cartItems->groupBy(fn ($ci) => $ci->product->store_id) as $storeId => $items) {
            $store = $items->first()->product->store;
            $storeSubtotal = 0.0;
            $storeWeight = 0;

            foreach ($items as $ci) {
                $storeSubtotal += (float) $ci->product->price * $ci->quantity;
                $storeWeight += (int) $ci->product->weight_gram * $ci->quantity;
            }

            $shipCalc = $address
                ? $this->shippingService->calculate(
                    (float) $store->latitude,
                    (float) $store->longitude,
                    (float) $address->latitude,
                    (float) $address->longitude,
                    $storeWeight
                )
                : null;

            $shipCost = $shipCalc ? (float) $shipCalc['shipping_cost'] : 0.0;
            $feeRate = (float) config('shipping.platform_fee_rate', 0.05);
            $fee = round($storeSubtotal * $feeRate, 2);

            $groups[] = [
                'store' => $store,
                'items' => $items,
                'subtotal' => $storeSubtotal,
                'total_weight_gram' => $storeWeight,
                'shipping' => $shipCalc,
                'shipping_cost' => $shipCost,
                'total' => $storeSubtotal + $shipCost,
                'platform_fee' => $fee,
                'seller_net_amount' => ($storeSubtotal - $fee) + $shipCost,
            ];

            $subtotalAll += $storeSubtotal;
            $shippingAll += $shipCost;
        }

        return [
            'groups' => $groups,
            'subtotal_all' => $subtotalAll,
            'shipping_all' => $shippingAll,
            'grand_total' => $subtotalAll + $shippingAll,
        ];
    }

    /**
     * UC-01, FR-17, FR-18, NFR-05:
     * Membuat Checkout & memecah Order per toko secara atomik dengan SELECT ... FOR UPDATE.
     */
    public function createCheckout(User $buyer, Address $address): Checkout
    {
        if ((int) $address->user_id !== (int) $buyer->id) {
            throw new DomainException('Alamat pengiriman bukan milik akun pembeli ini.');
        }

        return DB::transaction(function () use ($buyer, $address): Checkout {
            $cartItems = $buyer->cartItems()->orderBy('product_id')->get();
            if ($cartItems->isEmpty()) {
                throw new DomainException('Keranjang belanja Anda masih kosong.');
            }

            // Kunci baris produk secara berurutan (mencegah deadlock & race condition stok terakhir)
            $productIds = $cartItems->pluck('product_id')->unique()->sort()->values();
            $lockedProducts = Product::with(['store.user'])
                ->whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($cartItems as $ci) {
                /** @var Product|null $product */
                $product = $lockedProducts->get($ci->product_id);
                if (! $product || ! $product->is_active || ! $product->store?->isVerified() || ! ($product->store?->user?->is_active ?? false)) {
                    throw new DomainException("Produk \"{$ci->product?->name}\" sudah tidak tersedia untuk dibeli.");
                }
                if ($product->stock < $ci->quantity) {
                    throw new DomainException("Stok produk \"{$product->name}\" tidak mencukupi (tersisa {$product->stock}).");
                }
            }

            $expiryHours = (int) config('shipping.payment_expiry_hours', 24);
            $feeRate = (float) config('shipping.platform_fee_rate', 0.05);

            $checkout = Checkout::create([
                'user_id' => $buyer->id,
                'address_id' => $address->id,
                'code' => 'CHK-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'recipient_name' => $address->recipient_name,
                'recipient_phone' => $address->phone,
                'shipping_address' => $address->full_address,
                'shipping_latitude' => $address->latitude,
                'shipping_longitude' => $address->longitude,
                'grand_total' => 0,
                'status' => 'unpaid',
                'expires_at' => now()->addHours($expiryHours),
            ]);

            $grandTotal = 0.0;
            $grouped = $cartItems->groupBy(fn ($ci) => $lockedProducts->get($ci->product_id)->store_id);

            foreach ($grouped as $storeId => $storeCartItems) {
                $firstProduct = $lockedProducts->get($storeCartItems->first()->product_id);
                $store = $firstProduct->store;

                $subtotal = 0.0;
                $totalWeightGram = 0;

                foreach ($storeCartItems as $ci) {
                    $prod = $lockedProducts->get($ci->product_id);
                    $subtotal += (float) $prod->price * $ci->quantity;
                    $totalWeightGram += (int) $prod->weight_gram * $ci->quantity;
                }

                $ship = $this->shippingService->calculate(
                    (float) $store->latitude,
                    (float) $store->longitude,
                    (float) $address->latitude,
                    (float) $address->longitude,
                    $totalWeightGram
                );

                $shippingCost = (float) $ship['shipping_cost'];
                $orderTotal = $subtotal + $shippingCost;
                $platformFee = round($subtotal * $feeRate, 2);
                $sellerNet = ($subtotal - $platformFee) + $shippingCost;

                $order = Order::create([
                    'checkout_id' => $checkout->id,
                    'store_id' => $store->id,
                    'order_number' => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                    'origin_latitude' => $store->latitude,
                    'origin_longitude' => $store->longitude,
                    'distance_km' => $ship['distance_km'],
                    'total_weight_gram' => $totalWeightGram,
                    'subtotal' => $subtotal,
                    'shipping_cost' => $shippingCost,
                    'total' => $orderTotal,
                    'platform_fee' => $platformFee,
                    'seller_net_amount' => $sellerNet,
                    'status' => 'pending_payment',
                ]);

                foreach ($storeCartItems as $ci) {
                    $prod = $lockedProducts->get($ci->product_id);
                    $prod->decrement('stock', $ci->quantity);

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $prod->id,
                        'product_name' => $prod->name,
                        'price' => $prod->price,
                        'weight_gram' => $prod->weight_gram,
                        'quantity' => $ci->quantity,
                        'subtotal' => (float) $prod->price * $ci->quantity,
                    ]);
                }

                $grandTotal += $orderTotal;
            }

            $checkout->update(['grand_total' => $grandTotal]);
            $buyer->cartItems()->delete();

            return $checkout->fresh(['orders.items', 'orders.store']);
        });
    }

    /**
     * FR-19: Pembayaran simulasi sebelum batas waktu expires_at.
     */
    public function pay(Checkout $checkout): Checkout
    {
        return DB::transaction(function () use ($checkout): Checkout {
            /** @var Checkout $locked */
            $locked = Checkout::whereKey($checkout->id)->lockForUpdate()->firstOrFail();

            if ($locked->status === 'paid') {
                return $locked;
            }

            if ($locked->status !== 'unpaid') {
                throw new DomainException('Tagihan checkout ini sudah kedaluwarsa dan tidak dapat dibayar.');
            }

            if ($locked->expires_at->isPast()) {
                $this->expireSingleLockedCheckout($locked);
                throw new DomainException('Batas waktu pembayaran telah terlewati; pesanan dibatalkan otomatis.');
            }

            $now = now();
            $locked->update([
                'status' => 'paid',
                'paid_at' => $now,
            ]);

            $locked->orders()->where('status', 'pending_payment')->update([
                'status' => 'paid',
                'updated_at' => $now,
            ]);

            return $locked->fresh(['orders.items', 'orders.store']);
        });
    }

    /**
     * UC-03, FR-20, NFR-07: Pembatalan otomatis checkout kedaluwarsa (idempoten, tepat 1x).
     */
    public function expireUnpaid(): int
    {
        $candidateIds = Checkout::where('status', 'unpaid')
            ->where('expires_at', '<=', now())
            ->pluck('id');

        $expiredCount = 0;

        foreach ($candidateIds as $checkoutId) {
            DB::transaction(function () use ($checkoutId, &$expiredCount): void {
                /** @var Checkout|null $locked */
                $locked = Checkout::whereKey($checkoutId)->lockForUpdate()->first();

                if (! $locked || $locked->status !== 'unpaid' || $locked->expires_at->isFuture()) {
                    return;
                }

                $this->expireSingleLockedCheckout($locked);
                $expiredCount++;
            });
        }

        return $expiredCount;
    }

    private function expireSingleLockedCheckout(Checkout $locked): void
    {
        $now = now();
        $orders = $locked->orders()->with('items')->lockForUpdate()->get();

        foreach ($orders as $order) {
            if ($order->status === 'pending_payment') {
                foreach ($order->items as $item) {
                    Product::withTrashed()
                        ->whereKey($item->product_id)
                        ->lockForUpdate()
                        ->increment('stock', $item->quantity);
                }

                $order->update([
                    'status' => 'cancelled',
                    'cancelled_at' => $now,
                ]);
            }
        }

        $locked->update([
            'status' => 'expired',
            'expired_at' => $now,
        ]);
    }
}

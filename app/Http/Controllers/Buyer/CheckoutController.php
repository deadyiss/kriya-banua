<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Checkout;
use App\Services\CheckoutService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CheckoutService $checkoutService
    ) {}

    public function show(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        if ($user->cartItems()->count() === 0) {
            return redirect()->route('buyer.cart.index')
                ->withErrors(['cart' => 'Keranjang belanja masih kosong.']);
        }

        $addresses = $user->addresses()->orderByDesc('is_default')->latest('id')->get();
        $selectedAddress = null;

        if ($request->filled('address_id')) {
            $selectedAddress = $addresses->firstWhere('id', (int) $request->input('address_id'));
        }
        $selectedAddress ??= $addresses->first();

        $preview = $this->checkoutService->previewForAddress($user, $selectedAddress);

        return view('buyer.checkout', compact('addresses', 'selectedAddress', 'preview'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'address_id' => ['required', 'exists:addresses,id'],
        ]);

        /** @var Address $address */
        $address = Address::findOrFail($data['address_id']);
        if ((int) $address->user_id !== (int) $request->user()->id) {
            abort(403);
        }

        try {
            $checkout = $this->checkoutService->createCheckout($request->user(), $address);
        } catch (DomainException $e) {
            return redirect()->route('buyer.cart.index')->withErrors(['checkout' => $e->getMessage()]);
        }

        return redirect()->route('buyer.checkouts.payment', $checkout)
            ->with('success', 'Pesanan berhasil dibuat per toko! Silakan selesaikan pembayaran simulasi sebelum batas waktu.');
    }

    public function payment(Checkout $checkout): View
    {
        Gate::authorize('view', $checkout);
        $checkout->load(['orders.store.region', 'orders.items']);

        return view('buyer.payment', compact('checkout'));
    }

    public function pay(Checkout $checkout): RedirectResponse
    {
        Gate::authorize('pay', $checkout);

        try {
            $this->checkoutService->pay($checkout);
        } catch (DomainException $e) {
            return back()->withErrors(['payment' => $e->getMessage()]);
        }

        return redirect()->route('buyer.checkouts.payment', $checkout)
            ->with('success', 'Pembayaran simulasi berhasil! Seluruh pesanan toko telah berstatus Dibayar dan diteruskan ke masing-masing penjual.');
    }
}

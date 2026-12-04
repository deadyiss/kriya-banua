<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::whereHas('checkout', fn ($q) => $q->where('user_id', $request->user()->id))
            ->with(['checkout', 'store.region', 'items'])
            ->latest('id')
            ->paginate(10);

        return view('buyer.orders', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load(['checkout', 'store.region', 'items.product']);
        Gate::authorize('viewBuyer', $order);

        return view('buyer.order-show', compact('order'));
    }

    public function confirmReceived(Order $order): RedirectResponse
    {
        $order->load('checkout');
        Gate::authorize('confirmReceived', $order);

        try {
            $order->confirmCompleted();
        } catch (DomainException $e) {
            return back()->withErrors(['status' => $e->getMessage()]);
        }

        return back()->with('success', 'Terima kasih! Pesanan telah dikonfirmasi selesai diterima dan hak bersih penjual tercatat cair.');
    }
}

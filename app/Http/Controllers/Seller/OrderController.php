<?php

namespace App\Http\Controllers\Seller;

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
        $store = $request->user()->store()->firstOrFail();

        $query = $store->orders()->with(['checkout.user', 'items']);
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $orders = $query->latest('id')->paginate(12)->withQueryString();

        return view('seller.orders.index', compact('store', 'orders'));
    }

    public function show(Order $order): View
    {
        Gate::authorize('viewSeller', $order);
        $order->load(['checkout.user', 'items.product', 'store']);

        return view('seller.orders.show', compact('order'));
    }

    public function markProcessing(Order $order): RedirectResponse
    {
        Gate::authorize('manageSeller', $order);

        try {
            $order->markProcessing();
        } catch (DomainException $e) {
            return back()->withErrors(['status' => $e->getMessage()]);
        }

        return back()->with('success', "Pesanan {$order->order_number} berhasil diubah ke status Diproses.");
    }

    public function markShipped(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('manageSeller', $order);

        $data = $request->validate([
            'courier_name' => ['required', 'string', 'max:60'],
            'tracking_number' => ['required', 'string', 'max:80'],
        ]);

        try {
            $order->markShipped($data['courier_name'], $data['tracking_number']);
        } catch (DomainException $e) {
            return back()->withErrors(['status' => $e->getMessage()]);
        }

        return back()->with('success', "Pesanan {$order->order_number} telah ditandai Dikirim dengan kurir {$data['courier_name']} (Resi: {$data['tracking_number']}).");
    }
}

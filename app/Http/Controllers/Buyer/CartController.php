<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cartItems = $request->user()->cartItems()
            ->with(['product.store.region', 'product.primaryImage'])
            ->get();

        $grouped = $cartItems->groupBy(fn ($ci) => $ci->product->store_id);
        $totalAmount = $cartItems->sum(fn ($ci) => (float) $ci->product->price * $ci->quantity);

        return view('buyer.cart', compact('cartItems', 'grouped', 'totalAmount'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        /** @var Product $product */
        $product = Product::with(['store.user'])->findOrFail($data['product_id']);

        if (! $product->is_active || ! $product->store?->isVerified() || ! ($product->store?->user?->is_active ?? false)) {
            return back()->withErrors(['quantity' => 'Produk ini tidak tersedia di katalog aktif.']);
        }

        if ($product->stock <= 0) {
            return back()->withErrors(['quantity' => 'Maaf, stok produk ini sedang habis (0).']);
        }

        $existing = CartItem::where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->first();

        $newQty = ($existing?->quantity ?? 0) + (int) $data['quantity'];
        if ($newQty > $product->stock) {
            return back()->withErrors(['quantity' => "Jumlah di keranjang ({$newQty}) melebihi sisa stok yang tersedia ({$product->stock})."]);
        }

        CartItem::updateOrCreate(
            ['user_id' => $request->user()->id, 'product_id' => $product->id],
            ['quantity' => $newQty]
        );

        return redirect()->route('buyer.cart.index')
            ->with('success', "Produk \"{$product->name}\" berhasil ditambahkan ke keranjang multi-penjual.");
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        if ((int) $cartItem->user_id !== (int) $request->user()->id) {
            abort(403);
        }

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        if ($data['quantity'] > $cartItem->product->stock) {
            return back()->withErrors(['quantity' => "Jumlah melebihi stok produk tersedia ({$cartItem->product->stock})."]);
        }

        $cartItem->update(['quantity' => $data['quantity']]);

        return back()->with('success', 'Jumlah barang di keranjang diperbarui.');
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        if ((int) $cartItem->user_id !== (int) $request->user()->id) {
            abort(403);
        }

        $cartItem->delete();

        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}

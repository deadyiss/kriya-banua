<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Region;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $store = $request->user()->store()->with('region')->firstOrFail();

        $totalProducts = $store->products()->count();
        $lowStockCount = $store->products()->where('stock', '<=', 2)->count();
        $actionableOrdersCount = $store->orders()->whereIn('status', ['paid', 'processing'])->count();
        $completedNetAmount = (float) $store->orders()->where('status', 'completed')->sum('seller_net_amount');

        $recentOrders = $store->orders()
            ->with(['checkout.user', 'items'])
            ->latest('id')
            ->take(6)
            ->get();

        $regions = Region::orderBy('type', 'desc')->orderBy('name')->get();

        return view('seller.dashboard', compact(
            'store',
            'totalProducts',
            'lowStockCount',
            'actionableOrdersCount',
            'completedNetAmount',
            'recentOrders',
            'regions'
        ));
    }

    public function editStore(Request $request): View
    {
        $store = $request->user()->store()->with('region')->firstOrFail();
        $regions = Region::orderBy('type', 'desc')->orderBy('name')->get();

        return view('seller.store-profile', compact('store', 'regions'));
    }

    public function updateStore(Request $request): RedirectResponse
    {
        $store = $request->user()->store()->firstOrFail();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'region_id' => ['required', 'exists:regions,id'],
            'address' => ['required', 'string', 'max:1000'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $wasRejected = $store->status === 'rejected';

        $store->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'region_id' => $data['region_id'],
            'address' => $data['address'],
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'status' => ($wasRejected && $request->boolean('resubmit')) ? 'pending' : $store->status,
        ]);

        $msg = ($wasRejected && $request->boolean('resubmit'))
            ? 'Data toko diperbarui dan diajukan ulang ke Admin untuk verifikasi (status: pending).'
            : 'Profil dan titik koordinat toko berhasil diperbarui (berlaku untuk perhitungan ongkir pesanan berikutnya).';

        return redirect()->route('seller.dashboard')->with('success', $msg);
    }
}

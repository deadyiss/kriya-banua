<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AddressController extends Controller
{
    public function index(Request $request): View
    {
        $addresses = $request->user()->addresses()->orderByDesc('is_default')->latest('id')->get();

        return view('buyer.addresses', compact('addresses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'recipient_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'full_address' => ['required', 'string', 'max:1000'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $user = $request->user();

        DB::transaction(function () use ($user, $data): void {
            $isFirst = $user->addresses()->count() === 0;
            $makeDefault = $isFirst || ! empty($data['is_default']);

            if ($makeDefault) {
                $user->addresses()->update(['is_default' => false]);
            }

            $user->addresses()->create([
                'recipient_name' => $data['recipient_name'],
                'phone' => $data['phone'],
                'full_address' => $data['full_address'],
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'is_default' => $makeDefault,
            ]);
        });

        return back()->with('success', 'Alamat pengiriman beserta titik peta berhasil disimpan.');
    }

    public function update(Request $request, Address $address): RedirectResponse
    {
        Gate::authorize('update', $address);

        $data = $request->validate([
            'recipient_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'full_address' => ['required', 'string', 'max:1000'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($request, $address, $data): void {
            if (! empty($data['is_default'])) {
                $request->user()->addresses()->update(['is_default' => false]);
            }

            $address->update([
                'recipient_name' => $data['recipient_name'],
                'phone' => $data['phone'],
                'full_address' => $data['full_address'],
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'is_default' => ! empty($data['is_default']) ? true : $address->is_default,
            ]);
        });

        return back()->with('success', 'Alamat pengiriman berhasil diperbarui.');
    }

    public function setDefault(Request $request, Address $address): RedirectResponse
    {
        Gate::authorize('update', $address);

        DB::transaction(function () use ($request, $address): void {
            $request->user()->addresses()->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        });

        return back()->with('success', 'Alamat utama berhasil diubah.');
    }

    public function destroy(Address $address): RedirectResponse
    {
        Gate::authorize('delete', $address);
        $address->delete();

        return back()->with('success', 'Alamat dihapus dari buku alamat (riwayat checkout lama tetap utuh melalui snapshot).');
    }
}

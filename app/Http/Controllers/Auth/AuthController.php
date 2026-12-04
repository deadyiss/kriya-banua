<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Region;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $credentials['email'])->first();
        if ($user && ! $user->is_active) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun Anda berstatus nonaktif dan tidak dapat masuk ke sistem (FR-07).']);
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau kata sandi yang Anda masukkan salah.']);
        }

        $request->session()->regenerate();

        return $this->redirectByRole($request->user());
    }

    public function showRegisterBuyer(): View
    {
        return view('auth.register-buyer');
    }

    public function registerBuyer(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
            'role' => 'buyer',
            'is_active' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('catalog.index')
            ->with('success', 'Pendaftaran akun pembeli berhasil! Selamat berbelanja kerajinan khas Kalimantan Selatan.');
    }

    public function showRegisterSeller(): View
    {
        $regions = Region::orderBy('type')->orderBy('name')->get();

        return view('auth.register-seller', compact('regions'));
    }

    public function registerSeller(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'store_name' => ['required', 'string', 'max:120'],
            'store_description' => ['nullable', 'string', 'max:2000'],
            'region_id' => ['required', 'exists:regions,id'],
            'address' => ['required', 'string', 'max:1000'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $user = DB::transaction(function () use ($data): User {
            $u = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => $data['password'],
                'role' => 'seller',
                'is_active' => true,
            ]);

            Store::create([
                'user_id' => $u->id,
                'region_id' => $data['region_id'],
                'name' => $data['store_name'],
                'description' => $data['store_description'] ?? null,
                'address' => $data['address'],
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'status' => 'pending',
            ]);

            return $u;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('seller.dashboard')
            ->with('success', 'Pendaftaran toko berhasil dikirim! Toko Anda kini berstatus Menunggu Verifikasi Admin.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah keluar dari akun.');
    }

    private function redirectByRole(User $user): RedirectResponse
    {
        return match ($user->role) {
            'admin' => redirect()->route('admin.stores.index'),
            'seller' => redirect()->route('seller.dashboard'),
            default => redirect()->route('catalog.index'),
        };
    }
}

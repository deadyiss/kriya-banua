<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Region;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function stores(Request $request): View
    {
        $status = $request->input('status');
        $query = Store::with(['user', 'region'])->withCount('products');
        if ($status && in_array($status, ['pending', 'verified', 'rejected'], true)) {
            $query->where('status', $status);
        }

        $stores = $query->orderByRaw("FIELD(status, 'pending', 'rejected', 'verified')")
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $counts = [
            'pending' => Store::where('status', 'pending')->count(),
            'verified' => Store::where('status', 'verified')->count(),
            'rejected' => Store::where('status', 'rejected')->count(),
        ];

        return view('admin.stores', compact('stores', 'counts', 'status'));
    }

    public function verifyStore(Store $store): RedirectResponse
    {
        $store->verify();

        return back()->with('success', "Toko \"{$store->name}\" berhasil disetujui (verified) dan produknya kini aktif tampil di katalog.");
    }

    public function rejectStore(Request $request, Store $store): RedirectResponse
    {
        $data = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $store->reject($data['rejection_reason']);

        return back()->with('success', "Pengajuan toko \"{$store->name}\" telah ditolak disertai alasan untuk perbaikan penjual.");
    }

    public function categories(): View
    {
        $categories = Category::withCount('products')->orderBy('name')->get();

        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:categories,name'],
        ]);

        $slug = Str::slug($data['name']);
        if (Category::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::lower(Str::random(4));
        }

        Category::create([
            'name' => $data['name'],
            'slug' => $slug,
        ]);

        return back()->with('success', "Kategori \"{$data['name']}\" berhasil ditambahkan.");
    }

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:categories,name,' . $category->id],
        ]);

        $category->update([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
        ]);

        return back()->with('success', 'Nama kategori berhasil diperbarui.');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        if ($category->products()->withTrashed()->exists()) {
            return back()->withErrors([
                'category' => "Kategori \"{$category->name}\" tidak dapat dihapus karena sedang digunakan oleh produk (FR-05 RESTRICT).",
            ]);
        }

        try {
            $category->delete();
        } catch (QueryException) {
            return back()->withErrors(['category' => 'Kategori tidak dapat dihapus karena masih terhubung ke data produk.']);
        }

        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    public function regions(): View
    {
        $regions = Region::withCount(['stores', 'products'])->orderBy('type', 'desc')->orderBy('name')->get();

        return view('admin.regions', compact('regions'));
    }

    public function updateRegion(Request $request, Region $region): RedirectResponse
    {
        $data = $request->validate([
            'description' => ['required', 'string', 'max:3000'],
        ]);

        $region->update(['description' => $data['description']]);

        return back()->with('success', "Deskripsi narasi kerajinan {$region->name} berhasil diperbarui.");
    }

    public function users(Request $request): View
    {
        $query = User::with('store')->orderBy('role')->orderBy('name');
        if ($request->filled('role')) {
            $query->where('role', $request->input('role'));
        }

        $users = $query->paginate(15)->withQueryString();

        return view('admin.users', compact('users'));
    }

    public function toggleUserActive(Request $request, User $user): RedirectResponse
    {
        if ((int) $user->id === (int) $request->user()->id) {
            return back()->withErrors(['user' => 'Anda tidak dapat menonaktifkan akun administrator yang sedang dipakai.']);
        }

        $user->update(['is_active' => ! $user->is_active]);
        $statusStr = $user->is_active ? 'diaktifkan kembali' : 'dinonaktifkan';

        return back()->with('success', "Akun \"{$user->name}\" ({$user->email}) berhasil {$statusStr}.");
    }
}

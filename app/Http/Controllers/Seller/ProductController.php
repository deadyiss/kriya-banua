<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Region;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $store = $request->user()->store()->firstOrFail();
        $products = $store->products()
            ->with(['category', 'region', 'primaryImage'])
            ->latest('id')
            ->paginate(12);

        return view('seller.products.index', compact('store', 'products'));
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Product::class);
        $store = $request->user()->store()->firstOrFail();
        $categories = Category::orderBy('name')->get();
        $regions = Region::orderBy('type', 'desc')->orderBy('name')->get();

        return view('seller.products.form', [
            'store' => $store,
            'product' => null,
            'categories' => $categories,
            'regions' => $regions,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Product::class);
        $store = $request->user()->store()->firstOrFail();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:4000'],
            'category_id' => ['required', 'exists:categories,id'],
            'region_id' => ['nullable', 'exists:regions,id'],
            'price' => ['required', 'numeric', 'gt:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'weight_gram' => ['required', 'integer', 'gt:0'],
            'is_active' => ['nullable', 'boolean'],
            'images' => ['required', 'array', 'min:1', 'max:5'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'primary_index' => ['nullable', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($request, $store, $data): void {
            $product = Product::create([
                'store_id' => $store->id,
                'category_id' => $data['category_id'],
                'region_id' => $data['region_id'] ?? $store->region_id,
                'name' => $data['name'],
                'description' => $data['description'],
                'price' => $data['price'],
                'stock' => $data['stock'],
                'weight_gram' => $data['weight_gram'],
                'is_active' => $request->boolean('is_active', true),
            ]);

            $primaryIdx = (int) ($data['primary_index'] ?? 0);
            foreach ($request->file('images', []) as $idx => $file) {
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => $path,
                    'is_primary' => $idx === $primaryIdx,
                ]);
            }
        });

        return redirect()->route('seller.products.index')
            ->with('success', 'Produk kerajinan baru berhasil ditambahkan ke katalog.');
    }

    public function edit(Request $request, Product $product): View
    {
        Gate::authorize('update', $product);
        $product->load('images');
        $store = $request->user()->store()->firstOrFail();
        $categories = Category::orderBy('name')->get();
        $regions = Region::orderBy('type', 'desc')->orderBy('name')->get();

        return view('seller.products.form', compact('store', 'product', 'categories', 'regions'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        Gate::authorize('update', $product);
        $store = $request->user()->store()->firstOrFail();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:4000'],
            'category_id' => ['required', 'exists:categories,id'],
            'region_id' => ['required', 'exists:regions,id'],
            'price' => ['required', 'numeric', 'gt:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'weight_gram' => ['required', 'integer', 'gt:0'],
            'is_active' => ['nullable', 'boolean'],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'primary_image_id' => ['nullable', 'integer'],
        ]);

        DB::transaction(function () use ($request, $product, $store, $data): void {
            $product->update([
                'category_id' => $data['category_id'],
                'region_id' => $data['region_id'] ?? $store->region_id,
                'name' => $data['name'],
                'description' => $data['description'],
                'price' => $data['price'],
                'stock' => $data['stock'],
                'weight_gram' => $data['weight_gram'],
                'is_active' => $request->boolean('is_active'),
            ]);

            if ($request->hasFile('images')) {
                $hasPrimary = $product->images()->where('is_primary', true)->exists();
                foreach ($request->file('images') as $idx => $file) {
                    $path = $file->store('products', 'public');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'path' => $path,
                        'is_primary' => (! $hasPrimary && $idx === 0),
                    ]);
                }
            }

            if (! empty($data['primary_image_id'])) {
                $targetImg = $product->images()->where('id', $data['primary_image_id'])->first();
                if ($targetImg) {
                    $product->images()->update(['is_primary' => false]);
                    $targetImg->update(['is_primary' => true]);
                }
            }
        });

        return redirect()->route('seller.products.index')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    public function updateStock(Request $request, Product $product): RedirectResponse
    {
        Gate::authorize('update', $product);
        $data = $request->validate([
            'stock' => ['required', 'integer', 'min:0'],
        ]);
        $product->update(['stock' => $data['stock']]);

        return back()->with('success', "Stok produk \"{$product->name}\" diperbarui menjadi {$data['stock']}.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        Gate::authorize('delete', $product);
        $product->delete(); // Soft delete menjaga riwayat order_items (NFR-05)

        return redirect()->route('seller.products.index')
            ->with('success', 'Produk berhasil dihapus dari katalog aktif (riwayat pesanan lama tetap terjaga melalui soft delete).');
    }

    public function destroyImage(Product $product, ProductImage $image): RedirectResponse
    {
        Gate::authorize('update', $product);
        if ((int) $image->product_id !== (int) $product->id) {
            abort(404);
        }
        if ($product->images()->count() <= 1) {
            return back()->withErrors(['images' => 'Produk wajib memiliki minimal satu foto.']);
        }

        $wasPrimary = $image->is_primary;
        if (! str_starts_with($image->path, 'seed/')) {
            Storage::disk('public')->delete($image->path);
        }
        $image->delete();

        if ($wasPrimary) {
            $first = $product->images()->first();
            $first?->update(['is_primary' => true]);
        }

        return back()->with('success', 'Foto produk berhasil dihapus.');
    }
}

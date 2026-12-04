<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Region;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicCatalogController extends Controller
{
    public function home(): View
    {
        $regions = Region::withCount([
            'products as active_products_count' => fn ($q) => $q->publiclyVisible(),
        ])->orderBy('type', 'desc')->orderBy('name')->get();

        $categories = Category::withCount([
            'products as active_products_count' => fn ($q) => $q->publiclyVisible(),
        ])->orderBy('name')->get();

        $latestProducts = Product::publiclyVisible()
            ->with(['store', 'region', 'category', 'primaryImage'])
            ->latest('id')
            ->take(8)
            ->get();

        return view('public.home', compact('regions', 'categories', 'latestProducts'));
    }

    public function index(Request $request): View
    {
        $query = Product::publiclyVisible()
            ->with(['store', 'region', 'category', 'primaryImage']);

        if ($request->filled('q')) {
            $kw = trim((string) $request->input('q'));
            $query->where('name', 'like', "%{$kw}%");
        }

        if ($request->filled('category')) {
            $catVal = $request->input('category');
            $query->whereHas('category', fn ($c) => is_numeric($catVal) ? $c->where('id', $catVal) : $c->where('slug', $catVal));
        }

        if ($request->filled('region')) {
            $regVal = $request->input('region');
            $query->whereHas('region', fn ($r) => is_numeric($regVal) ? $r->where('id', $regVal) : $r->where('slug', $regVal));
        }

        $sort = $request->input('sort', 'latest');
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            default => $query->latest('id'),
        };

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $regions = Region::orderBy('type', 'desc')->orderBy('name')->get();

        return view('public.catalog', compact('products', 'categories', 'regions'));
    }

    public function regions(): View
    {
        $regions = Region::withCount([
            'products as active_products_count' => fn ($q) => $q->publiclyVisible(),
        ])->orderBy('type', 'desc')->orderBy('name')->get();

        return view('public.regions', compact('regions'));
    }

    public function showRegion(string $slug): View
    {
        $region = Region::where('slug', $slug)->firstOrFail();
        $products = Product::publiclyVisible()
            ->where('region_id', $region->id)
            ->with(['store', 'region', 'category', 'primaryImage'])
            ->latest('id')
            ->paginate(12);

        $allRegions = Region::orderBy('type', 'desc')->orderBy('name')->get();

        return view('public.region-show', compact('region', 'products', 'allRegions'));
    }

    public function showProduct(Product $product): View
    {
        // FR-11: Produk dari toko belum verified atau pemilik nonaktif tidak boleh diakses publik
        $product->load(['store.user', 'store.region', 'category', 'region', 'images']);

        if (! $product->is_active || ! $product->store?->isVerified() || ! ($product->store?->user?->is_active ?? false)) {
            abort(404);
        }

        $related = Product::publiclyVisible()
            ->where('id', '!=', $product->id)
            ->where(function ($q) use ($product) {
                $q->where('region_id', $product->region_id)
                    ->orWhere('category_id', $product->category_id);
            })
            ->with(['store', 'region', 'category', 'primaryImage'])
            ->take(4)
            ->get();

        return view('public.product-show', compact('product', 'related'));
    }

    public function showStore(Store $store): View
    {
        $store->load(['user', 'region']);
        if (! $store->isVerified() || ! ($store->user?->is_active ?? false)) {
            abort(404);
        }

        $products = Product::publiclyVisible()
            ->where('store_id', $store->id)
            ->with(['store', 'region', 'category', 'primaryImage'])
            ->latest('id')
            ->paginate(12);

        return view('public.store-show', compact('store', 'products'));
    }
}

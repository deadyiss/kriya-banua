@extends('layouts.app')

@section('title', $store->name . ' — Profil Toko | Kriya Banua')

@section('content')
<section class="sec">
    <div class="container">
        <div class="card" style="background:var(--sand-50);margin-bottom:22px">
            <span class="tag tag-green">✓ Toko Terverifikasi Admin</span>
            <h1 style="margin:8px 0 4px;color:var(--blue-900)">{{ $store->name }}</h1>
            <p style="margin:0 0 6px;color:var(--ink)">{{ $store->description }}</p>
            <div style="font-size:13px;color:var(--muted)">
                📍 {{ $store->address }} ({{ $store->region->name }}) • Koordinat Asal: {{ number_format($store->latitude, 5) }}, {{ number_format($store->longitude, 5) }}
            </div>
        </div>

        <h2 style="color:var(--blue-900)">Etalase Produk {{ $store->name }} ({{ $products->total() }})</h2>
        <div class="grid-4">
            @foreach($products as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
        <div style="margin-top:20px">
            {{ $products->links('pagination::simple-default') }}
        </div>
    </div>
</section>
@endsection

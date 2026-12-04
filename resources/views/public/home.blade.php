@extends('layouts.app')

@section('title', 'Beranda | Kriya Banua — Kerajinan Lokal Kalimantan Selatan')

@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div>
            <span class="tag tag-coral">Kerajinan Lokal Kalimantan Selatan • 13 Kabupaten/Kota</span>
            <h1>Belanja langsung dari perajin terverifikasi di seluruh Banua</h1>
            <p style="color:var(--muted);font-size:15.5px;margin:0 0 20px">
                Sasirangan Kampung Melayu, anyaman purun rawa gambut, tenun Pagatan, hingga permata Martapura. Satu keranjang untuk banyak toko, ongkos kirim dihitung otomatis dari jarak & berat.
            </p>
            <div class="nav-row">
                <a href="{{ route('regions.index') }}" class="btn btn-primary">Jelajahi 13 Daerah →</a>
                <a href="{{ route('catalog.index') }}" class="btn btn-outline">Lihat Katalog Produk</a>
                @guest
                    <a href="{{ route('register.seller') }}" class="btn btn-soft">Daftar Sebagai Perajin</a>
                @endguest
            </div>
        </div>

        <div class="sasirangan-banner" role="img" aria-label="Motif dekoratif sasirangan Kalimantan Selatan">
            <div class="hero-chip right">✓ Seluruh Toko Diverifikasi Admin</div>
            <div class="hero-chip"><b>13</b> Kabupaten & Kota Kalsel</div>
        </div>
    </div>
</section>

<section class="sec sec-white">
    <div class="container">
        <div class="sec-head">
            <h2>Jelajahi Kerajinan per Kabupaten/Kota</h2>
            <a href="{{ route('regions.index') }}"><b>Lihat semua 13 daerah →</b></a>
        </div>
        <div class="grid-5">
            @foreach($regions->take(10) as $reg)
                <a href="{{ route('regions.show', $reg->slug) }}" class="card card-link" style="padding:15px">
                    <span class="tag {{ $reg->type === 'kota' ? 'tag-coral' : 'tag-blue' }}">{{ ucfirst($reg->type) }}</span>
                    <div style="font-weight:800;color:var(--blue-900);margin:6px 0 4px">{{ $reg->name }}</div>
                    <div style="font-size:12px;color:var(--muted)">{{ Str::limit($reg->description, 58) }}</div>
                    <div style="font-size:12px;font-weight:800;color:var(--coral-700);margin-top:8px">{{ $reg->active_products_count }} produk →</div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="sec sec-warm">
    <div class="container">
        <div class="sec-head">
            <h2>Kategori Kerajinan Unggulan</h2>
        </div>
        <div class="nav-row">
            @foreach($categories as $cat)
                <a href="{{ route('catalog.index', ['category' => $cat->slug]) }}" class="btn btn-outline btn-sm">
                    {{ $cat->name }} ({{ $cat->active_products_count }})
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="sec">
    <div class="container">
        <div class="sec-head">
            <h2>Produk Kriya Terbaru</h2>
            <a href="{{ route('catalog.index') }}"><b>Semua produk →</b></a>
        </div>
        <div class="grid-4">
            @foreach($latestProducts as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endsection

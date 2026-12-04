@extends('layouts.app')

@section('title', $region->name . ' — Jelajahi Daerah | Kriya Banua')

@section('content')
<section class="sec">
    <div class="container">
        <div class="card" style="background:var(--sand-50);border:2px solid var(--coral-700);margin-bottom:22px">
            <span class="tag {{ $region->type === 'kota' ? 'tag-coral' : 'tag-blue' }}">{{ ucfirst($region->type) }} di Kalimantan Selatan</span>
            <h1 style="color:var(--blue-900);margin:8px 0">{{ $region->name }}</h1>
            <p style="margin:0 0 14px;max-width:860px">{{ $region->description }}</p>
            <div class="nav-row">
                @foreach($allRegions as $r)
                    <a href="{{ route('regions.show', $r->slug) }}" class="btn btn-sm {{ $r->id === $region->id ? 'btn-secondary' : 'btn-outline' }}">
                        {{ $r->name }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="sec-head">
            <h2>Produk Kerajinan Asal {{ $region->name }} ({{ $products->total() }})</h2>
            <a href="{{ route('catalog.index', ['region' => $region->slug]) }}"><b>Buka di filter katalog →</b></a>
        </div>

        @if($products->isEmpty())
            <div class="card" style="text-align:center;padding:36px">Belum ada produk aktif untuk daerah ini.</div>
        @else
            <div class="grid-4">
                @foreach($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
            <div style="margin-top:20px">
                {{ $products->links('pagination::simple-default') }}
            </div>
        @endif
    </div>
</section>
@endsection

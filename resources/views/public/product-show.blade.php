@extends('layouts.app')

@section('title', $product->name . ' | Kriya Banua')

@section('content')
<section class="sec">
    <div class="container">
        <div class="grid-2" style="align-items:start">
            <div>
                <div class="card" style="padding:12px">
                    <img id="mainProductImg" src="{{ $product->primaryImageUrl() }}" alt="Foto utama {{ $product->name }}" style="width:100%;aspect-ratio:1/1;object-fit:cover;border-radius:12px">
                </div>

                @if($product->images->count() > 1)
                    <div class="grid-4" style="margin-top:10px">
                        @foreach($product->images as $idx => $img)
                            <button type="button" class="card" style="padding:6px;cursor:pointer" onclick="document.getElementById('mainProductImg').src='{{ $img->url() }}'">
                                <img src="{{ $img->url() }}" alt="Galeri {{ $idx + 1 }}" style="width:100%;aspect-ratio:1/1;object-fit:cover;border-radius:8px">
                                <small style="display:block;margin-top:4px;font-weight:700">{{ $img->is_primary ? '★ Utama' : 'Foto ' . ($idx + 1) }}</small>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="card">
                <div class="nav-row" style="margin-bottom:8px">
                    <a href="{{ route('regions.show', $product->region->slug) }}" class="tag tag-blue">Asal: {{ $product->region->name }}</a>
                    <a href="{{ route('catalog.index', ['category' => $product->category->slug]) }}" class="tag tag-coral">{{ $product->category->name }}</a>
                </div>

                <h1 style="margin:6px 0;color:var(--blue-900);font-size:26px">{{ $product->name }}</h1>
                <div style="font-size:30px;font-weight:800;color:var(--coral-700);margin:8px 0">
                    Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                </div>

                <p style="font-size:13.5px;font-weight:700;color:{{ $product->stock > 0 ? 'var(--green-700)' : 'var(--red-700)' }}">
                    {{ $product->stock > 0 ? "Stok Tersedia: {$product->stock} unit" : 'Stok Habis (0 unit)' }}
                    &nbsp;•&nbsp; Berat Satuan: {{ number_format($product->weight_gram, 0, ',', '.') }} gram
                </p>

                <p style="white-space:pre-line;color:var(--ink)">{{ $product->description }}</p>

                <hr style="border:0;border-top:1px solid var(--line);margin:18px 0">

                @auth
                    @if(auth()->user()->hasRole('buyer'))
                        @if($product->stock > 0)
                            <form action="{{ route('buyer.cart.store') }}" method="POST" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <div style="width:110px">
                                    <label for="qtyInp" style="display:block;font-size:12px;font-weight:700;margin-bottom:4px">Jumlah</label>
                                    <input id="qtyInp" type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control">
                                </div>
                                <button type="submit" class="btn btn-primary">+ Tambah ke Keranjang Multi-Toko</button>
                            </form>
                        @else
                            <button type="button" class="btn btn-outline" disabled>Stok Sedang Habis</button>
                        @endif
                    @else
                        <div class="alert alert-warning" style="margin:0">Anda masuk sebagai <b>{{ auth()->user()->role }}</b>. Gunakan akun Pembeli untuk memesan produk.</div>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Masuk sebagai Pembeli untuk Memesan →</a>
                @endauth

                <div class="card" style="background:var(--sand-50);margin-top:18px;padding:16px">
                    <span class="tag tag-green">✓ Toko Pengrajin Terverifikasi</span>
                    <h3 style="margin:6px 0 4px;color:var(--blue-900)">
                        <a href="{{ route('stores.show', $product->store) }}">{{ $product->store->name }}</a>
                    </h3>
                    <div style="font-size:13px;color:var(--muted)">
                        Wilayah Toko: {{ $product->store->region->name }} • {{ $product->store->address }}
                    </div>
                </div>
            </div>
        </div>

        @if($related->isNotEmpty())
            <div style="margin-top:32px">
                <h2 style="color:var(--blue-900)">Kerajinan Serupa</h2>
                <div class="grid-4">
                    @foreach($related as $rel)
                        @include('partials.product-card', ['product' => $rel])
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection

@extends('layouts.app')

@section('title', 'Katalog Produk Kerajinan | Kriya Banua')

@section('content')
<section class="sec">
    <div class="container split-aside">
        <aside class="card">
            <h2 style="font-size:18px;margin:0 0 14px;color:var(--blue-900)">Filter Pencarian</h2>
            <form action="{{ route('catalog.index') }}" method="GET">
                <div class="form-group">
                    <label for="f_q">Kata Kunci Nama Produk</label>
                    <input id="f_q" type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Mis. sasirangan, purun...">
                </div>

                <div class="form-group">
                    <label for="f_cat">Kategori Kerajinan</label>
                    <select id="f_cat" name="category" class="form-control">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}" @selected(request('category') == $cat->slug || request('category') == $cat->id)>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="f_reg">Kabupaten/Kota Asal</label>
                    <select id="f_reg" name="region" class="form-control">
                        <option value="">Semua 13 Kabupaten/Kota</option>
                        @foreach($regions as $reg)
                            <option value="{{ $reg->slug }}" @selected(request('region') == $reg->slug || request('region') == $reg->id)>
                                {{ $reg->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="f_sort">Urutkan</label>
                    <select id="f_sort" name="sort" class="form-control">
                        <option value="latest" @selected(request('sort', 'latest') === 'latest')>Terbaru</option>
                        <option value="price_asc" @selected(request('sort') === 'price_asc')>Harga Terendah</option>
                        <option value="price_desc" @selected(request('sort') === 'price_desc')>Harga Tertinggi</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary w-full" style="margin-bottom:8px">Terapkan Filter</button>
                <a href="{{ route('catalog.index') }}" class="btn btn-outline btn-sm w-full">Atur Ulang</a>
            </form>
        </aside>

        <div>
            <div class="card" style="padding:13px 18px;margin-bottom:16px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
                <div>
                    <b>Menampilkan {{ $products->total() }} produk kerajinan</b>
                    <span style="color:var(--muted);font-size:12.5px">(Hanya dari toko terverifikasi & pemilik aktif)</span>
                </div>
                <span class="tag tag-blue">Halaman {{ $products->currentPage() }} dari {{ max(1, $products->lastPage()) }}</span>
            </div>

            @if($products->isEmpty())
                <div class="card" style="text-align:center;padding:42px 20px">
                    <h3 style="margin:0 0 8px;color:var(--blue-900)">Tidak ada produk yang cocok dengan filter</h3>
                    <p style="color:var(--muted);margin:0 0 16px">Silakan ubah kata kunci atau pilih wilayah kabupaten/kota lainnya.</p>
                    <a href="{{ route('catalog.index') }}" class="btn btn-outline btn-sm">Tampilkan Semua Produk</a>
                </div>
            @else
                <div class="grid-3">
                    @foreach($products as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
                <div style="margin-top:22px">
                    {{ $products->links('pagination::simple-default') }}
                </div>
            @endif
        </div>
    </div>
</section>
@endsection

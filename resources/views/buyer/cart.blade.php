@extends('layouts.app')

@section('title', 'Keranjang Belanja Multi-Penjual | Kriya Banua')

@section('content')
<section class="sec">
    <div class="container">
        <span class="tag tag-blue">Keranjang Multi-Penjual (FR-16)</span>
        <h1 style="margin:6px 0 18px;color:var(--blue-900)">Keranjang Belanja Anda</h1>

        @if($cartItems->isEmpty())
            <div class="card" style="text-align:center;padding:42px 20px">
                <h3 style="margin:0 0 8px;color:var(--blue-900)">Keranjang belanja Anda masih kosong</h3>
                <p style="color:var(--muted);margin:0 0 16px">Jelajahi produk kerajinan dari 13 kabupaten/kota Kalimantan Selatan.</p>
                <a href="{{ route('catalog.index') }}" class="btn btn-primary">Mulai Belanja di Katalog →</a>
            </div>
        @else
            <div class="split-checkout">
                <div>
                    @foreach($grouped as $storeId => $items)
                        @php
                            $store = $items->first()->product->store;
                            $storeSub = $items->sum(fn($ci) => (float) $ci->product->price * $ci->quantity);
                            $storeWeight = $items->sum(fn($ci) => (int) $ci->product->weight_gram * $ci->quantity);
                        @endphp
                        <div class="card" style="margin-bottom:16px">
                            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:10px">
                                <div>
                                    <b>🏪 {{ $store->name }}</b>
                                    <span class="tag tag-blue">{{ $store->region->name ?? '' }}</span>
                                </div>
                                <span class="tag tag-green">✓ Verified</span>
                            </div>

                            <div class="table-wrap">
                                <table class="data-tbl">
                                    <tr>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th>Berat</th>
                                        <th>Jumlah</th>
                                        <th>Subtotal</th>
                                        <th></th>
                                    </tr>
                                    @foreach($items as $ci)
                                        <tr>
                                            <td>
                                                <a href="{{ route('products.show', $ci->product) }}"><b>{{ $ci->product->name }}</b></a><br>
                                                <small style="color:var(--muted)">Stok tersedia: {{ $ci->product->stock }}</small>
                                            </td>
                                            <td>Rp{{ number_format((float) $ci->product->price, 0, ',', '.') }}</td>
                                            <td>{{ number_format($ci->product->weight_gram * $ci->quantity, 0, ',', '.') }} g</td>
                                            <td>
                                                <form action="{{ route('buyer.cart.update', $ci) }}" method="POST" style="display:flex;gap:6px;align-items:center">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="number" name="quantity" value="{{ $ci->quantity }}" min="1" max="{{ max(1, $ci->product->stock) }}" class="form-control" style="width:74px;min-height:36px;padding:4px 8px">
                                                    <button type="submit" class="btn btn-sm btn-soft">Ubah</button>
                                                </form>
                                            </td>
                                            <td><b>Rp{{ number_format((float) $ci->product->price * $ci->quantity, 0, ',', '.') }}</b></td>
                                            <td>
                                                <form action="{{ route('buyer.cart.destroy', $ci) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </table>
                            </div>

                            <div style="text-align:right;margin-top:10px;font-size:13px;color:var(--coral-700);font-weight:700">
                                Subtotal Toko: Rp{{ number_format($storeSub, 0, ',', '.') }} (Total Berat: {{ number_format($storeWeight, 0, ',', '.') }} g)
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="card">
                    <h2 style="font-size:18px;margin:0 0 12px;color:var(--blue-900)">Ringkasan Keranjang</h2>
                    <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                        <span>Jumlah Toko Pengrajin</span>
                        <b>{{ $grouped->count() }} toko</b>
                    </div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:12px;font-size:18px;color:var(--coral-700)">
                        <b>Total Harga Barang</b>
                        <b>Rp{{ number_format($totalAmount, 0, ',', '.') }}</b>
                    </div>
                    <p style="font-size:12.5px;color:var(--muted);margin:0 0 16px">
                        Ongkos kirim masing-masing toko akan dihitung otomatis berdasarkan jarak Haversine berjenjang dan berat pada halaman Checkout.
                    </p>
                    <a href="{{ route('buyer.checkout.show') }}" class="btn btn-primary w-full">Lanjut ke Checkout & Hitung Ongkir →</a>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection

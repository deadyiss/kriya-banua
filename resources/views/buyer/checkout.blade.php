@extends('layouts.app')

@section('title', 'Checkout & Kalkulasi Ongkir Haversine | Kriya Banua')

@section('content')
<section class="sec">
    <div class="container">
        <span class="tag tag-coral">UC-01 • Pemecahan Pesanan per Toko & Ongkir Haversine (FR-17, FR-18)</span>
        <h1 style="margin:6px 0 8px;color:var(--blue-900)">Checkout Pesanan</h1>
        <p style="margin:0 0 18px;font-size:13.5px;color:var(--muted)">
            Rumus Server: <b>Ongkir = Rp8.000 + BiayaJarakBerjenjang(d) + (⌈W / 1.000⌉ × Rp4.000)</b> (Maksimum komponen jarak Rp120.000).
        </p>

        @if($addresses->isEmpty())
            <div class="card" style="border:2px solid var(--coral-700)">
                <h3 style="margin:0 0 8px;color:var(--blue-900)">Anda belum memiliki alamat pengiriman bertitik peta</h3>
                <p style="margin:0 0 14px;color:var(--muted)">Tambahkan alamat penerima beserta titik koordinat di Buku Alamat terlebih dahulu agar sistem dapat menghitung jarak Haversine dari tiap toko.</p>
                <a href="{{ route('buyer.addresses.index') }}" class="btn btn-primary">+ Tambah Alamat & Titik Peta →</a>
            </div>
        @else
            <div class="split-checkout">
                <div>
                    <div class="card" style="margin-bottom:16px;background:var(--sand-50)">
                        <form action="{{ route('buyer.checkout.show') }}" method="GET">
                            <label for="selAddr" style="display:block;font-weight:700;margin-bottom:6px;color:var(--blue-900)">1. Pilih Alamat Penerima (Otomatis Menghitung Ulang Ongkir Tiap Toko)</label>
                            <div style="display:flex;gap:10px;flex-wrap:wrap">
                                <select id="selAddr" name="address_id" class="form-control" style="flex:1;min-width:240px" onchange="this.form.submit()">
                                    @foreach($addresses as $addr)
                                        <option value="{{ $addr->id }}" @selected($selectedAddress && $selectedAddress->id === $addr->id)>
                                            {{ $addr->recipient_name }} — {{ Str::limit($addr->full_address, 55) }} ({{ number_format($addr->latitude, 4) }}, {{ number_format($addr->longitude, 4) }})
                                        </option>
                                    @endforeach
                                </select>
                                <a href="{{ route('buyer.addresses.index') }}" class="btn btn-outline btn-sm">+ Kelola Alamat</a>
                            </div>
                        </form>
                    </div>

                    @foreach($preview['groups'] as $idx => $grp)
                        @php $sh = $grp['shipping']; @endphp
                        <div class="card" style="margin-bottom:14px">
                            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:8px">
                                <b>Pesanan Toko #{{ $idx + 1 }}: {{ $grp['store']->name }} ({{ $grp['store']->region->name ?? '' }})</b>
                                @if($sh)
                                    <span class="tag tag-blue">Jarak Haversine: {{ number_format($sh['distance_km'], 2, ',', '.') }} km</span>
                                @endif
                            </div>

                            <ul style="margin:0 0 10px;padding-left:18px;font-size:13.5px">
                                @foreach($grp['items'] as $ci)
                                    <li>
                                        {{ $ci->product->name }} × {{ $ci->quantity }}
                                        (Rp{{ number_format((float) $ci->product->price * $ci->quantity, 0, ',', '.') }} • {{ number_format($ci->product->weight_gram * $ci->quantity, 0, ',', '.') }} g)
                                    </li>
                                @endforeach
                            </ul>

                            @if($sh)
                                <div style="background:var(--bg-alt);padding:10px 12px;border-radius:10px;font-size:12.5px;color:var(--muted)">
                                    Berat total {{ number_format($grp['total_weight_gram'], 0, ',', '.') }} g (dibulatkan {{ $sh['billable_kg'] }} kg) •
                                    Rincian Ongkir: Dasar Rp{{ number_format($sh['base_cost'], 0, ',', '.') }}
                                    + Jarak Rp{{ number_format($sh['distance_cost'], 0, ',', '.') }}
                                    + Berat Rp{{ number_format($sh['weight_cost'], 0, ',', '.') }}
                                    = <b style="color:var(--coral-700)">Rp{{ number_format($sh['shipping_cost'], 0, ',', '.') }}</b>
                                </div>
                            @endif

                            <div style="margin-top:10px;font-weight:800;color:var(--blue-900);font-size:14px">
                                Subtotal Rp{{ number_format($grp['subtotal'], 0, ',', '.') }}
                                + Ongkir Rp{{ number_format($grp['shipping_cost'], 0, ',', '.') }}
                                = Total Pesanan Toko: Rp{{ number_format($grp['total'], 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="card" style="border:2px solid var(--blue-700)">
                    <h2 style="font-size:18px;margin:0 0 12px;color:var(--blue-900)">Ringkasan Tagihan Gabungan</h2>
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px">
                        <span>Total Harga Produk ({{ count($preview['groups']) }} Toko)</span>
                        <b>Rp{{ number_format($preview['subtotal_all'], 0, ',', '.') }}</b>
                    </div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:10px">
                        <span>Total Ongkos Kirim</span>
                        <b>Rp{{ number_format($preview['shipping_all'], 0, ',', '.') }}</b>
                    </div>
                    <hr style="border:0;border-top:1px solid var(--line);margin:10px 0">
                    <div style="display:flex;justify-content:space-between;font-size:20px;color:var(--coral-700);margin-bottom:14px">
                        <b>Grand Total</b>
                        <b>Rp{{ number_format($preview['grand_total'], 0, ',', '.') }}</b>
                    </div>

                    <div style="padding:11px;border-radius:10px;background:var(--sand-50);font-size:12px;color:var(--muted);margin-bottom:14px">
                        🔒 Diproses atomik dalam satu transaksi MySQL InnoDB (<code>SELECT ... FOR UPDATE</code>). Stok dikurangi saat pesanan dibuat dan dikembalikan otomatis bila belum dibayar dalam 24 jam.
                    </div>

                    <form action="{{ route('buyer.checkout.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="address_id" value="{{ $selectedAddress?->id }}">
                        <button type="submit" class="btn btn-primary w-full">Buat Pesanan & Lanjut ke Pembayaran →</button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection

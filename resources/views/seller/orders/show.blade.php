@extends('layouts.app')

@section('title', 'Kelola Pesanan ' . $order->order_number . ' | Kriya Banua')

@section('content')
<section class="sec">
    <div class="container split-checkout">
        <div>
            <span class="tag tag-coral">Pemrosesan Pesanan & Input Resi Penjual (FR-21, FR-24)</span>
            <h1 style="margin:6px 0 12px;color:var(--blue-900)">{{ $order->order_number }}</h1>

            <div class="card" style="margin-bottom:16px">
                <h3 style="margin:0 0 8px;color:var(--blue-900)">Alamat Pengiriman Pembeli</h3>
                <p style="margin:0;font-size:13.5px">
                    <b>Penerima:</b> {{ $order->checkout->recipient_name }} ({{ $order->checkout->recipient_phone }})<br>
                    <b>Alamat Lengkap:</b> {{ $order->checkout->shipping_address }}<br>
                    <b>Jarak Haversine:</b> {{ number_format($order->distance_km, 2, ',', '.') }} km (Titik asal snapshot toko: {{ number_format($order->origin_latitude, 5) }}, {{ number_format($order->origin_longitude, 5) }})
                </p>
            </div>

            <div class="card">
                <h3 style="margin:0 0 10px;color:var(--blue-900)">Rincian Item Pesanan</h3>
                <div class="table-wrap">
                    <table class="data-tbl">
                        <tr><th>Produk</th><th>Harga</th><th>Berat</th><th>Qty</th><th>Subtotal</th></tr>
                        @foreach($order->items as $it)
                            <tr>
                                <td><b>{{ $it->product_name }}</b></td>
                                <td>Rp{{ number_format((float) $it->price, 0, ',', '.') }}</td>
                                <td>{{ number_format($it->weight_gram, 0, ',', '.') }} g</td>
                                <td>{{ $it->quantity }}</td>
                                <td><b>Rp{{ number_format((float) $it->subtotal, 0, ',', '.') }}</b></td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <span class="tag tag-blue">Status Saat Ini: {{ $order->statusLabel() }}</span>
            <h2 style="font-size:18px;margin:10px 0;color:var(--blue-900)">Rincian Hak Bersih Toko</h2>
            <div style="font-size:13.5px;display:grid;gap:6px;margin-bottom:14px">
                <div style="display:flex;justify-content:space-between"><span>Subtotal Produk</span><b>Rp{{ number_format((float) $order->subtotal, 0, ',', '.') }}</b></div>
                <div style="display:flex;justify-content:space-between"><span>Potongan Komisi Platform (5%)</span><span style="color:var(--red-700)">− Rp{{ number_format((float) $order->platform_fee, 0, ',', '.') }}</span></div>
                <div style="display:flex;justify-content:space-between"><span>Ongkos Kirim (100% ke Penjual)</span><b>+ Rp{{ number_format((float) $order->shipping_cost, 0, ',', '.') }}</b></div>
                <hr style="border:0;border-top:1px solid var(--line);margin:4px 0">
                <div style="display:flex;justify-content:space-between;font-size:17px;color:var(--green-700)">
                    <b>Hak Bersih Penjual</b>
                    <b>Rp{{ number_format((float) $order->seller_net_amount, 0, ',', '.') }}</b>
                </div>
            </div>

            @if($order->status === 'paid')
                <form action="{{ route('seller.orders.process', $order) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary w-full">Terima & Ubah ke Status Diproses →</button>
                </form>
            @elseif($order->status === 'processing')
                <div style="background:var(--sand-50);padding:14px;border-radius:12px;border:1.5px solid var(--coral-700)">
                    <h3 style="font-size:15px;margin:0 0 10px;color:var(--blue-900)">Input Kurir & Nomor Resi (Wajib FR-21)</h3>
                    <form action="{{ route('seller.orders.ship', $order) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="courier_name">Nama Kurir / Ekspedisi</label>
                            <input id="courier_name" type="text" name="courier_name" value="{{ old('courier_name', 'JNE Reguler') }}" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="tracking_number">Nomor Resi Pengiriman</label>
                            <input id="tracking_number" type="text" name="tracking_number" value="{{ old('tracking_number') }}" placeholder="Contoh: BJM8829104421" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-full">Simpan Resi & Tandai Dikirim →</button>
                    </form>
                </div>
            @elseif($order->status === 'shipped')
                <div class="alert alert-warning" style="margin:0">
                    Dikirim via <b>{{ $order->courier_name }}</b> (Resi: <code>{{ $order->tracking_number }}</code>). Menunggu konfirmasi penerimaan barang oleh Pembeli (FR-22).
                </div>
            @elseif($order->status === 'completed')
                <div class="alert alert-success" style="margin:0">
                    ✓ Pesanan telah dikonfirmasi selesai oleh Pembeli pada {{ $order->completed_at?->format('d M Y H:i') }}.
                </div>
            @endif
        </div>
    </div>
</section>
@endsection

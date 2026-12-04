@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->order_number . ' | Kriya Banua')

@section('content')
<section class="sec">
    <div class="container split-checkout">
        <div>
            <span class="tag tag-blue">Detail Pesanan Toko (FR-22, FR-23)</span>
            <h1 style="margin:6px 0;color:var(--blue-900)">{{ $order->order_number }} — {{ $order->store->name }}</h1>

            @php
                $rank = match($order->status) {
                    'pending_payment' => 0,
                    'paid' => 1,
                    'processing' => 2,
                    'shipped' => 3,
                    'completed' => 4,
                    default => -1,
                };
            @endphp

            <div class="stepper">
                @if($order->status === 'cancelled')
                    <span class="step-pill cancelled">✕ Dibatalkan (Kedaluwarsa Pembayaran)</span>
                @else
                    <span class="step-pill {{ $rank >= 1 ? 'active' : '' }}">1. Dibayar</span>
                    <span class="step-pill {{ $rank >= 2 ? 'active' : '' }}">2. Diproses Penjual</span>
                    <span class="step-pill {{ $rank >= 3 ? 'active' : '' }}">3. Dikirim + Resi</span>
                    <span class="step-pill {{ $rank >= 4 ? 'done' : '' }}">4. Selesai Diterima</span>
                @endif
            </div>

            <div class="card" style="margin-bottom:14px">
                <h3 style="margin:0 0 10px;color:var(--blue-900)">Daftar Barang Pesanan (Snapshot Saat Checkout)</h3>
                <div class="table-wrap">
                    <table class="data-tbl">
                        <tr><th>Produk</th><th>Harga Satuan</th><th>Berat</th><th>Qty</th><th>Subtotal</th></tr>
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

            <div class="card">
                <h3 style="margin:0 0 8px;color:var(--blue-900)">Informasi Pengiriman & Pelacakan Resi</h3>
                <p style="margin:0 0 6px;font-size:13.5px">
                    <b>Penerima:</b> {{ $order->checkout->recipient_name }} ({{ $order->checkout->recipient_phone }})<br>
                    <b>Alamat Tujuan:</b> {{ $order->checkout->shipping_address }}<br>
                    <b>Jarak Haversine Toko → Penerima:</b> {{ number_format($order->distance_km, 2, ',', '.') }} km (Berat total {{ number_format($order->total_weight_gram, 0, ',', '.') }} g)
                </p>
                @if($order->tracking_number)
                    <div class="alert alert-success" style="margin:10px 0 0">
                        Kurir Ekspedisi: <b>{{ $order->courier_name }}</b> &nbsp;|&nbsp; Nomor Resi: <code>{{ $order->tracking_number }}</code>
                    </div>
                @else
                    <div style="font-size:13px;color:var(--muted)">Nomor resi akan tampil setelah penjual mengirim paket.</div>
                @endif
            </div>
        </div>

        <div class="card">
            <h2 style="font-size:18px;margin:0 0 10px;color:var(--blue-900)">Ringkasan Pembayaran Toko</h2>
            <div style="display:flex;justify-content:space-between;margin-bottom:6px">
                <span>Subtotal Produk</span>
                <b>Rp{{ number_format((float) $order->subtotal, 0, ',', '.') }}</b>
            </div>
            <div style="display:flex;justify-content:space-between;margin-bottom:10px">
                <span>Ongkos Kirim</span>
                <b>Rp{{ number_format((float) $order->shipping_cost, 0, ',', '.') }}</b>
            </div>
            <hr style="border:0;border-top:1px solid var(--line);margin:10px 0">
            <div style="display:flex;justify-content:space-between;font-size:20px;color:var(--coral-700);margin-bottom:14px">
                <b>Total Pesanan</b>
                <b>Rp{{ number_format((float) $order->total, 0, ',', '.') }}</b>
            </div>

            @if($order->status === 'pending_payment')
                <a href="{{ route('buyer.checkouts.payment', $order->checkout) }}" class="btn btn-primary w-full">Lanjut ke Halaman Pembayaran →</a>
            @elseif($order->status === 'shipped')
                <div style="background:var(--sand-50);padding:12px;border-radius:10px;font-size:12.5px;margin-bottom:12px">
                    Paket telah dikirim oleh penjual. Konfirmasi penerimaan apabila barang sudah tiba dengan baik untuk menyelesaikan transaksi (FR-22).
                </div>
                <form action="{{ route('buyer.orders.confirm', $order) }}" method="POST" onsubmit="return confirm('Konfirmasi bahwa pesanan telah diterima dengan baik?')">
                    @csrf
                    <button type="submit" class="btn btn-success w-full">✓ Konfirmasi Pesanan Diterima</button>
                </form>
            @elseif($order->status === 'completed')
                <div class="alert alert-success" style="margin:0">
                    ✓ Pesanan selesai dikonfirmasi pada {{ $order->completed_at?->format('d M Y H:i') }}.
                </div>
            @endif
        </div>
    </div>
</section>
@endsection

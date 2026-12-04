@extends('layouts.app')

@section('title', 'Pembayaran Simulasi ' . $checkout->code . ' | Kriya Banua')

@section('content')
<section class="sec">
    <div class="container split-checkout">
        <div>
            <span class="tag {{ $checkout->status === 'paid' ? 'tag-green' : ($checkout->status === 'expired' ? 'tag-red' : 'tag-amber') }}">
                Status Tagihan: {{ $checkout->statusLabel() }}
            </span>
            <h1 style="margin:8px 0;color:var(--blue-900)">Kode Checkout: {{ $checkout->code }}</h1>
            <p style="font-size:13.5px;color:var(--muted);margin:0 0 16px">
                Penerima (Snapshot): <b>{{ $checkout->recipient_name }}</b> ({{ $checkout->recipient_phone }}) — {{ $checkout->shipping_address }}
                ({{ number_format($checkout->shipping_latitude, 5) }}, {{ number_format($checkout->shipping_longitude, 5) }})
            </p>

            @foreach($checkout->orders as $order)
                <div class="card" style="margin-bottom:14px">
                    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px">
                        <div>
                            <b>{{ $order->order_number }} — {{ $order->store->name }}</b>
                            <span class="tag tag-blue">{{ $order->statusLabel() }}</span>
                        </div>
                        <a href="{{ route('buyer.orders.show', $order) }}" class="btn btn-sm btn-outline">Detail & Lacak →</a>
                    </div>
                    <ul style="margin:10px 0;padding-left:18px;font-size:13.5px">
                        @foreach($order->items as $it)
                            <li>{{ $it->product_name }} × {{ $it->quantity }} — Rp{{ number_format((float) $it->subtotal, 0, ',', '.') }}</li>
                        @endforeach
                    </ul>
                    <div style="font-size:13px;color:var(--muted)">
                        Jarak Haversine {{ number_format($order->distance_km, 2, ',', '.') }} km •
                        Subtotal Rp{{ number_format((float) $order->subtotal, 0, ',', '.') }} +
                        Ongkir Rp{{ number_format((float) $order->shipping_cost, 0, ',', '.') }} =
                        <b style="color:var(--ink)">Rp{{ number_format((float) $order->total, 0, ',', '.') }}</b>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card">
            <h2 style="font-size:18px;margin:0 0 8px;color:var(--blue-900)">Pembayaran Simulasi (FR-19)</h2>
            <div style="font-size:28px;font-weight:800;color:var(--coral-700);margin:8px 0">
                Rp{{ number_format((float) $checkout->grand_total, 0, ',', '.') }}
            </div>

            @if($checkout->status === 'unpaid')
                <p style="font-size:13px;color:var(--muted)">
                    Batas waktu pembayaran: <b>{{ $checkout->expires_at->format('d M Y H:i') }} WITA</b>.<br>
                    Sesuai batasan project akademik, pembayaran disimulasikan tanpa payment gateway dan langsung melunasi seluruh pesanan toko di bawah kode checkout ini.
                </p>
                <form action="{{ route('buyer.checkouts.pay', $checkout) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary w-full">✓ Bayar Sekarang (Simulasi Lunas)</button>
                </form>
            @elseif($checkout->status === 'paid')
                <div class="alert alert-success">
                    Lunas dibayar pada {{ $checkout->paid_at?->format('d M Y H:i') }}. Dana ditampung platform hingga Anda mengonfirmasi penerimaan barang per toko.
                </div>
                <a href="{{ route('buyer.orders.index') }}" class="btn btn-secondary w-full">Pantau Status Pesanan Saya →</a>
            @else
                <div class="alert alert-danger">
                    Tagihan melewati batas waktu pembayaran dan telah dibatalkan otomatis pada {{ $checkout->expired_at?->format('d M Y H:i') }}. Stok produk telah dikembalikan.
                </div>
            @endif
        </div>
    </div>
</section>
@endsection

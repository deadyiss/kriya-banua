@extends('layouts.app')

@section('title', 'Riwayat Pesanan Saya | Kriya Banua')

@section('content')
<section class="sec">
    <div class="container">
        <span class="tag tag-blue">Pemantauan Pesanan per Penjual (FR-22, FR-23)</span>
        <h1 style="margin:6px 0 18px;color:var(--blue-900)">Riwayat Pesanan Saya</h1>

        @forelse($orders as $order)
            <div class="card" style="margin-bottom:14px">
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
                    <div>
                        <b>{{ $order->order_number }}</b> • Toko: <b>{{ $order->store->name }}</b> ({{ $order->store->region->name ?? '' }})<br>
                        <small style="color:var(--muted)">Checkout: {{ $order->checkout->code }} • Dibuat {{ $order->created_at->format('d M Y H:i') }}</small>
                    </div>
                    <div class="nav-row">
                        <span class="tag {{ $order->status === 'completed' ? 'tag-green' : ($order->status === 'cancelled' ? 'tag-red' : 'tag-blue') }}">
                            {{ $order->statusLabel() }}
                        </span>
                        @if($order->status === 'pending_payment')
                            <a href="{{ route('buyer.checkouts.payment', $order->checkout) }}" class="btn btn-sm btn-primary">Bayar Tagihan</a>
                        @endif
                        <a href="{{ route('buyer.orders.show', $order) }}" class="btn btn-sm btn-outline">Detail & Resi →</a>
                    </div>
                </div>
                <div style="margin-top:10px;font-size:13.5px">
                    Total Pesanan: <b>Rp{{ number_format((float) $order->total, 0, ',', '.') }}</b>
                    (Termasuk Ongkir Rp{{ number_format((float) $order->shipping_cost, 0, ',', '.') }} • Jarak {{ number_format($order->distance_km, 2, ',', '.') }} km)
                    @if($order->tracking_number)
                        &nbsp;|&nbsp; Kurir: <b>{{ $order->courier_name }}</b> — Resi: <code>{{ $order->tracking_number }}</code>
                    @endif
                </div>
            </div>
        @empty
            <div class="card" style="text-align:center;padding:36px">
                Belum ada riwayat pesanan. <a href="{{ route('catalog.index') }}"><b>Mulai belanja sekarang →</b></a>
            </div>
        @endforelse

        <div style="margin-top:18px">
            {{ $orders->links('pagination::simple-default') }}
        </div>
    </div>
</section>
@endsection

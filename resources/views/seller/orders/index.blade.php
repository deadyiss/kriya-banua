@extends('layouts.app')

@section('title', 'Pesanan Masuk Toko | Kriya Banua')

@section('content')
<section class="sec">
    <div class="container">
        <div class="sec-head">
            <div>
                <span class="tag tag-blue">Pesanan Masuk Khusus Toko Anda (FR-21, FR-24)</span>
                <h1 style="margin:6px 0 0">Daftar Pesanan Masuk — {{ $store->name }}</h1>
            </div>
            <div class="nav-row">
                <a href="{{ route('seller.orders.index') }}" class="btn btn-sm {{ !request('status') ? 'btn-secondary' : 'btn-outline' }}">Semua</a>
                @foreach(['paid' => 'Dibayar', 'processing' => 'Diproses', 'shipped' => 'Dikirim', 'completed' => 'Selesai'] as $stKey => $stLbl)
                    <a href="{{ route('seller.orders.index', ['status' => $stKey]) }}" class="btn btn-sm {{ request('status') === $stKey ? 'btn-secondary' : 'btn-outline' }}">
                        {{ $stLbl }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="card">
            @if($orders->isEmpty())
                <p style="margin:0;color:var(--muted)">Tidak ada pesanan masuk yang sesuai filter.</p>
            @else
                <div class="table-wrap">
                    <table class="data-tbl">
                        <tr>
                            <th>Nomor Pesanan</th>
                            <th>Penerima & Jarak</th>
                            <th>Rincian Dana & Komisi 5%</th>
                            <th>Status & Resi</th>
                            <th>Aksi</th>
                        </tr>
                        @foreach($orders as $ord)
                            <tr>
                                <td><b>{{ $ord->order_number }}</b><br><small>{{ $ord->created_at->format('d/m/Y H:i') }}</small></td>
                                <td>
                                    {{ $ord->checkout->recipient_name }}<br>
                                    <small style="color:var(--muted)">{{ number_format($ord->distance_km, 2, ',', '.') }} km • {{ number_format($ord->total_weight_gram, 0, ',', '.') }} g</small>
                                </td>
                                <td>
                                    Sub Rp{{ number_format((float) $ord->subtotal, 0, ',', '.') }} + Ongkir Rp{{ number_format((float) $ord->shipping_cost, 0, ',', '.') }}<br>
                                    <small style="color:var(--green-700)">Komisi 5%: Rp{{ number_format((float) $ord->platform_fee, 0, ',', '.') }} • <b>Hak Bersih: Rp{{ number_format((float) $ord->seller_net_amount, 0, ',', '.') }}</b></small>
                                </td>
                                <td>
                                    <span class="tag tag-blue">{{ $ord->statusLabel() }}</span>
                                    @if($ord->tracking_number)
                                        <br><small>{{ $ord->courier_name }}: <code>{{ $ord->tracking_number }}</code></small>
                                    @endif
                                </td>
                                <td><a href="{{ route('seller.orders.show', $ord) }}" class="btn btn-sm btn-primary">Proses / Resi →</a></td>
                            </tr>
                        @endforeach
                    </table>
                </div>

                <div style="margin-top:18px">
                    {{ $orders->links('pagination::simple-default') }}
                </div>
            @endif
        </div>
    </div>
</section>
@endsection

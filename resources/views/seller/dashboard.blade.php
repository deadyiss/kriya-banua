@extends('layouts.app')

@section('title', 'Dashboard Penjual — ' . $store->name . ' | Kriya Banua')

@section('content')
<section class="sec">
    <div class="container">
        @if($store->status === 'pending')
            <div class="alert alert-warning">
                ⏱️ <b>Status Toko: Menunggu Verifikasi Admin (pending).</b> Produk Anda baru dapat ditambahkan dan tayang di katalog publik setelah pengajuan toko disetujui oleh Admin (FR-04).
            </div>
        @elseif($store->status === 'rejected')
            <div class="alert alert-danger" style="display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap">
                <div>
                    ✕ <b>Pengajuan Toko Ditolak Admin (FR-04):</b><br>
                    Alasan penolakan: <i>"{{ $store->rejection_reason }}"</i>
                </div>
                <a href="{{ route('seller.store.edit') }}" class="btn btn-danger btn-sm">Perbaiki Data & Ajukan Ulang →</a>
            </div>
        @endif

        <div class="sec-head">
            <div>
                <span class="tag tag-blue">Dashboard Toko Pengrajin</span>
                <h1 style="margin:6px 0 0">{{ $store->name }} ({{ $store->region->name ?? '' }})</h1>
            </div>
            @if($store->isVerified())
                <a href="{{ route('seller.products.create') }}" class="btn btn-primary">+ Tambah Produk Kerajinan</a>
            @endif
        </div>

        <div class="grid-4" style="margin-bottom:22px">
            <div class="card">
                <small style="color:var(--muted)">Status Verifikasi Toko</small>
                <div style="font-size:20px;font-weight:800;margin-top:4px;color:{{ $store->isVerified() ? 'var(--green-700)' : ($store->status === 'rejected' ? 'var(--red-700)' : 'var(--amber-700)') }}">
                    {{ $store->isVerified() ? '✓ Terverifikasi' : ucfirst($store->status) }}
                </div>
            </div>
            <div class="card">
                <small style="color:var(--muted)">Total Produk Toko</small>
                <div style="font-size:20px;font-weight:800;margin-top:4px;color:var(--blue-900)">{{ $totalProducts }} Produk</div>
                <small style="color:var(--coral-700)">{{ $lowStockCount }} produk stok menipis (≤ 2)</small>
            </div>
            <div class="card">
                <small style="color:var(--muted)">Pesanan Perlu Ditindaklanjuti</small>
                <div style="font-size:20px;font-weight:800;margin-top:4px;color:var(--coral-700)">{{ $actionableOrdersCount }} Pesanan</div>
                <small style="color:var(--muted)">Status Dibayar / Diproses</small>
            </div>
            <div class="card">
                <small style="color:var(--muted)">Akumulasi Hak Bersih (Selesai)</small>
                <div style="font-size:20px;font-weight:800;margin-top:4px;color:var(--green-700)">Rp{{ number_format($completedNetAmount, 0, ',', '.') }}</div>
                <small style="color:var(--muted)">95% Subtotal + 100% Ongkir</small>
            </div>
        </div>

        <div class="card">
            <div class="sec-head" style="margin-bottom:12px">
                <h2 style="font-size:18px">Pesanan Masuk Terbaru (FR-24)</h2>
                <a href="{{ route('seller.orders.index') }}"><b>Lihat semua pesanan →</b></a>
            </div>

            @if($recentOrders->isEmpty())
                <p style="color:var(--muted);margin:0">Belum ada pesanan masuk untuk toko Anda.</p>
            @else
                <div class="table-wrap">
                    <table class="data-tbl">
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Pembeli & Jarak</th>
                            <th>Total & Hak Bersih</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                        @foreach($recentOrders as $ord)
                            <tr>
                                <td><b>{{ $ord->order_number }}</b><br><small>{{ $ord->created_at->format('d/m/Y H:i') }}</small></td>
                                <td>{{ $ord->checkout->recipient_name }}<br><small>{{ number_format($ord->distance_km, 2, ',', '.') }} km</small></td>
                                <td>
                                    Total Rp{{ number_format((float) $ord->total, 0, ',', '.') }}<br>
                                    <small style="color:var(--green-700)">Komisi 5%: Rp{{ number_format((float) $ord->platform_fee, 0, ',', '.') }} • <b>Bersih: Rp{{ number_format((float) $ord->seller_net_amount, 0, ',', '.') }}</b></small>
                                </td>
                                <td><span class="tag tag-blue">{{ $ord->statusLabel() }}</span></td>
                                <td><a href="{{ route('seller.orders.show', $ord) }}" class="btn btn-sm btn-outline">Kelola →</a></td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection

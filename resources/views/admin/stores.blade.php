@extends('layouts.app')

@section('title', 'Verifikasi Penjual — Panel Admin | Kriya Banua')

@section('content')
<section class="sec">
    <div class="container">
        <div class="sec-head">
            <div>
                <span class="tag tag-coral">Moderasi & Verifikasi Toko Pengrajin (FR-04)</span>
                <h1 style="margin:6px 0 0">Verifikasi Calon Penjual</h1>
            </div>
            <div class="nav-row">
                <a href="{{ route('admin.stores.index') }}" class="btn btn-sm {{ !$status ? 'btn-secondary' : 'btn-outline' }}">Semua</a>
                <a href="{{ route('admin.stores.index', ['status' => 'pending']) }}" class="btn btn-sm {{ $status === 'pending' ? 'btn-secondary' : 'btn-outline' }}">Menunggu ({{ $counts['pending'] }})</a>
                <a href="{{ route('admin.stores.index', ['status' => 'verified']) }}" class="btn btn-sm {{ $status === 'verified' ? 'btn-secondary' : 'btn-outline' }}">Terverifikasi ({{ $counts['verified'] }})</a>
                <a href="{{ route('admin.stores.index', ['status' => 'rejected']) }}" class="btn btn-sm {{ $status === 'rejected' ? 'btn-secondary' : 'btn-outline' }}">Ditolak ({{ $counts['rejected'] }})</a>
            </div>
        </div>

        @foreach($stores as $st)
            <div class="card" style="margin-bottom:14px">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap">
                    <div style="flex:1;min-width:260px">
                        <span class="tag {{ $st->status === 'verified' ? 'tag-green' : ($st->status === 'rejected' ? 'tag-red' : 'tag-amber') }}">
                            {{ strtoupper($st->status) }}
                        </span>
                        <h3 style="margin:6px 0 4px;color:var(--blue-900)">{{ $st->name }} ({{ $st->region->name ?? '' }})</h3>
                        <div style="font-size:13px;color:var(--muted)">
                            Pemilik: <b>{{ $st->user->name }}</b> ({{ $st->user->email }} • {{ $st->user->phone }}) • Produk: {{ $st->products_count }}<br>
                            Alamat: {{ $st->address }} • Koordinat Peta: <code>{{ number_format($st->latitude, 6) }}, {{ number_format($st->longitude, 6) }}</code>
                        </div>
                        @if($st->description)
                            <p style="margin:6px 0 0;font-size:13px">{{ $st->description }}</p>
                        @endif
                        @if($st->rejection_reason)
                            <div style="margin-top:8px;font-size:12.5px;color:var(--red-700)">
                                <b>Alasan penolakan sebelumnya:</b> "{{ $st->rejection_reason }}"
                            </div>
                        @endif
                    </div>

                    <div style="min-width:300px;max-width:400px;width:100%">
                        @if($st->status !== 'verified')
                            <form action="{{ route('admin.stores.verify', $st) }}" method="POST" style="margin-bottom:8px">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm w-full">✓ Setujui & Verifikasi Toko</button>
                            </form>
                        @endif

                        @if($st->status !== 'rejected')
                            <form action="{{ route('admin.stores.reject', $st) }}" method="POST" style="display:flex;gap:6px">
                                @csrf
                                <input type="text" name="rejection_reason" placeholder="Alasan penolakan (min. 10 karakter)..." class="form-control" style="min-height:36px;font-size:12.5px" required>
                                <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach

        <div style="margin-top:18px">
            {{ $stores->links('pagination::simple-default') }}
        </div>
    </div>
</section>
@endsection

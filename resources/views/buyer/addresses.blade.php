@extends('layouts.app')

@section('title', 'Buku Alamat & Titik Peta Penerima | Kriya Banua')

@section('content')
<section class="sec">
    <div class="container split-checkout">
        <div>
            <span class="tag tag-blue">Buku Alamat Pembeli (FR-15)</span>
            <h1 style="margin:6px 0 16px;color:var(--blue-900)">Daftar Alamat Pengiriman</h1>

            @forelse($addresses as $addr)
                <div class="card" style="margin-bottom:14px;border-color:{{ $addr->is_default ? 'var(--blue-700)' : 'var(--line)' }}">
                    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px">
                        <div>
                            <b>{{ $addr->recipient_name }}</b> ({{ $addr->phone }})
                            @if($addr->is_default)
                                <span class="tag tag-green">Alamat Utama</span>
                            @endif
                        </div>
                        <div class="nav-row">
                            @if(! $addr->is_default)
                                <form action="{{ route('buyer.addresses.default', $addr) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-soft">Jadikan Utama</button>
                                </form>
                            @endif
                            <form action="{{ route('buyer.addresses.destroy', $addr) }}" method="POST" onsubmit="return confirm('Hapus alamat ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline">Hapus</button>
                            </form>
                        </div>
                    </div>
                    <p style="margin:8px 0 4px;font-size:13.5px">{{ $addr->full_address }}</p>
                    <small style="color:var(--muted)">Koordinat Peta: {{ number_format($addr->latitude, 7) }}, {{ number_format($addr->longitude, 7) }}</small>
                </div>
            @empty
                <div class="card">Anda belum memiliki alamat tersimpan. Silakan tambahkan alamat di formulir samping.</div>
            @endforelse
        </div>

        <div class="card">
            <h2 style="font-size:18px;margin:0 0 12px;color:var(--blue-900)">Tambah Alamat Baru + Pilih Titik Peta</h2>
            <form action="{{ route('buyer.addresses.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="recipient_name">Nama Penerima</label>
                    <input id="recipient_name" type="text" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="phone">Nomor Telepon Penerima</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="full_address">Alamat Lengkap (Jalan, Kelurahan, Kecamatan, Kota/Kabupaten)</label>
                    <textarea id="full_address" name="full_address" class="form-control" required>{{ old('full_address') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Klik / Geser Penanda Titik Penerima di Peta</label>
                    @include('partials.leaflet-picker', [
                        'mapId' => 'buyerAddrMap',
                        'latInputId' => 'addrLat',
                        'lngInputId' => 'addrLng',
                    ])
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="addrLat">Latitude</label>
                        <input id="addrLat" type="text" name="latitude" value="{{ old('latitude', '-3.2951000') }}" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="addrLng">Longitude</label>
                        <input id="addrLng" type="text" name="longitude" value="{{ old('longitude', '114.5889000') }}" class="form-control" required>
                    </div>
                </div>

                <label style="display:flex;align-items:center;gap:8px;font-size:13px;margin-bottom:14px">
                    <input type="checkbox" name="is_default" value="1" checked> Jadikan sebagai alamat utama
                </label>

                <button type="submit" class="btn btn-primary w-full">Simpan Alamat Pengiriman</button>
            </form>
        </div>
    </div>
</section>
@endsection

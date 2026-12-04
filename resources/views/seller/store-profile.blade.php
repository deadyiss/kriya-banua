@extends('layouts.app')

@section('title', 'Profil & Titik Peta Toko | Kriya Banua')

@section('content')
<section class="sec">
    <div class="container" style="max-width:860px">
        <div class="card">
            <span class="tag tag-blue">Pengelolaan Profil & Titik Koordinat Toko (FR-04, FR-10)</span>
            <h1 style="margin:8px 0 6px;color:var(--blue-900);font-size:24px">Profil & Lokasi Peta Toko</h1>
            <p style="margin:0 0 16px;font-size:13.5px;color:var(--muted)">
                Perubahan titik koordinat toko pada peta hanya memengaruhi perhitungan ongkos kirim pesanan berikutnya; pesanan lama tetap memakai snapshot <code>origin_latitude/longitude</code> saat checkout.
            </p>

            @if($store->status === 'rejected')
                <div class="alert alert-danger">
                    <b>Alasan Penolakan Admin:</b> "{{ $store->rejection_reason }}"<br>
                    Perbaiki data di bawah lalu centang opsi <b>Ajukan ulang verifikasi ke Admin</b>.
                </div>
            @endif

            <form action="{{ route('seller.store.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid-2">
                    <div class="form-group">
                        <label for="name">Nama Toko</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $store->name) }}" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="region_id">Kabupaten/Kota Toko</label>
                        <select id="region_id" name="region_id" class="form-control" required>
                            @foreach($regions as $reg)
                                <option value="{{ $reg->id }}" @selected(old('region_id', $store->region_id) == $reg->id)>{{ $reg->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi Toko / Sanggar</label>
                    <textarea id="description" name="description" class="form-control">{{ old('description', $store->description) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="address">Alamat Lengkap Toko</label>
                    <textarea id="address" name="address" class="form-control" required>{{ old('address', $store->address) }}</textarea>
                </div>

                <div class="form-group">
                    <label>Titik Lokasi Toko pada Peta Interaktif</label>
                    @include('partials.leaflet-picker', [
                        'mapId' => 'storeEditMap',
                        'latInputId' => 'stLat',
                        'lngInputId' => 'stLng',
                    ])
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="stLat">Latitude Toko</label>
                        <input id="stLat" type="text" name="latitude" value="{{ old('latitude', number_format($store->latitude, 7, '.', '')) }}" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="stLng">Longitude Toko</label>
                        <input id="stLng" type="text" name="longitude" value="{{ old('longitude', number_format($store->longitude, 7, '.', '')) }}" class="form-control" required>
                    </div>
                </div>

                @if($store->status === 'rejected')
                    <label style="display:flex;align-items:center;gap:8px;font-weight:700;color:var(--coral-700);margin-bottom:14px">
                        <input type="checkbox" name="resubmit" value="1" checked> Ajukan ulang verifikasi toko ke Admin (ubah status ke pending)
                    </label>
                @endif

                <button type="submit" class="btn btn-primary w-full">Simpan Perubahan Profil Toko</button>
            </form>
        </div>
    </div>
</section>
@endsection

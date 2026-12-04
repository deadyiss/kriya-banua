@extends('layouts.app')

@section('title', 'Daftar Sebagai Penjual Kerajinan | Kriya Banua')

@section('content')
<section class="sec">
    <div class="container" style="max-width:860px">
        <div class="card">
            <span class="tag tag-coral">UC-02 • Registrasi Perajin & Titik Peta Toko (FR-02)</span>
            <h1 style="margin:8px 0 6px;color:var(--blue-900);font-size:24px">Daftar Sebagai Penjual Kerajinan Lokal</h1>
            <p style="color:var(--muted);margin:0 0 18px;font-size:13.5px">
                Setelah mendaftar, pengajuan toko akan ditinjau oleh Admin platform sebelum produk Anda tampil di katalog publik.
            </p>

            <form action="{{ route('register.seller') }}" method="POST">
                @csrf
                <div class="grid-2">
                    <div class="form-group">
                        <label for="name">Nama Pemilik / Perajin</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Nomor Telepon Aktif</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone') }}" class="form-control" required>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="email">Alamat Email Login</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="region_id">Kabupaten/Kota Lokasi Toko</label>
                        <select id="region_id" name="region_id" class="form-control" required>
                            <option value="">-- Pilih Kabupaten/Kota --</option>
                            @foreach($regions as $reg)
                                <option value="{{ $reg->id }}" @selected(old('region_id') == $reg->id)>{{ $reg->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="password">Kata Sandi (Min. 8 karakter)</label>
                        <input id="password" type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>

                <hr style="border:0;border-top:1px solid var(--line);margin:16px 0">

                <div class="form-group">
                    <label for="store_name">Nama Toko / Sanggar Kriya</label>
                    <input id="store_name" type="text" name="store_name" value="{{ old('store_name') }}" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="store_description">Deskripsi Singkat Kerajinan yang Diproduksi</label>
                    <textarea id="store_description" name="store_description" class="form-control">{{ old('store_description') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="address">Alamat Lengkap Bengkel / Toko</label>
                    <textarea id="address" name="address" class="form-control" required>{{ old('address') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Pilih Titik Koordinat Lokasi Toko pada Peta (Wajib FR-02)</label>
                    @include('partials.leaflet-picker', [
                        'mapId' => 'sellerRegMap',
                        'latInputId' => 'latSeller',
                        'lngInputId' => 'lngSeller',
                    ])
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="latSeller">Latitude Toko</label>
                        <input id="latSeller" type="text" name="latitude" value="{{ old('latitude', '-3.3167000') }}" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="lngSeller">Longitude Toko</label>
                        <input id="lngSeller" type="text" name="longitude" value="{{ old('longitude', '114.6006000') }}" class="form-control" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-full">Kirim Pengajuan Toko Penjual →</button>
            </form>
        </div>
    </div>
</section>
@endsection

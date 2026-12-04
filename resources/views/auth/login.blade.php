@extends('layouts.app')

@section('title', 'Masuk Akun | Kriya Banua')

@section('content')
<section class="sec">
    <div class="container grid-2" style="align-items:start">
        <div class="card">
            <span class="tag tag-blue">Autentikasi Multi-Peran (FR-03)</span>
            <h1 style="margin:8px 0 14px;color:var(--blue-900);font-size:24px">Masuk ke Kriya Banua</h1>

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Kata Sandi</label>
                    <input id="password" type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-full">Masuk Sekarang →</button>
            </form>

            <hr style="border:0;border-top:1px solid var(--line);margin:18px 0">
            <div class="nav-row">
                <a href="{{ route('register.buyer') }}" class="btn btn-outline btn-sm">Daftar Akun Pembeli</a>
                <a href="{{ route('register.seller') }}" class="btn btn-soft btn-sm">Daftar Sebagai Penjual / Perajin</a>
            </div>
        </div>

        <div class="card" style="background:var(--sand-50)">
            <span class="tag tag-coral">Akun Demo Pengujian Cepat (Kata sandi semua: password123)</span>
            <h2 style="font-size:18px;margin:8px 0 10px;color:var(--blue-900)">Daftar Akun Uji Hasil Seeder</h2>
            <table class="data-tbl">
                <tr><th>Peran</th><th>Email Login</th><th>Keterangan</th></tr>
                <tr><td><b>Pembeli</b></td><td><code>pembeli@kriyabanua.test</code></td><td>Punya 3 alamat peta (Banjarmasin, Banjarbaru, Surabaya)</td></tr>
                <tr><td><b>Penjual (Verified)</b></td><td><code>sasirangan@kriyabanua.test</code></td><td>Sasirangan Kampung Melayu (Kota Banjarmasin)</td></tr>
                <tr><td><b>Penjual (Verified)</b></td><td><code>purunhsu@kriyabanua.test</code></td><td>Anyaman Rawa Amuntai (Kab. HSU)</td></tr>
                <tr><td><b>Penjual (Rejected)</b></td><td><code>ditolak@kriyabanua.test</code></td><td>Contoh toko ditolak + alasan & ajukan ulang</td></tr>
                <tr><td><b>Admin Platform</b></td><td><code>admin@kriyabanua.test</code></td><td>Moderasi toko, kategori, 13 daerah, & pengguna</td></tr>
            </table>
        </div>
    </div>
</section>
@endsection

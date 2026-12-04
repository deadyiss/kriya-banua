@extends('layouts.app')

@section('title', 'Daftar Akun Pembeli | Kriya Banua')

@section('content')
<section class="sec">
    <div class="container" style="max-width:560px">
        <div class="card">
            <span class="tag tag-blue">Registrasi Pembeli (FR-01)</span>
            <h1 style="margin:8px 0 14px;color:var(--blue-900);font-size:24px">Buat Akun Pembeli Baru</h1>

            <form action="{{ route('register.buyer') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="phone">Nomor Telepon / WhatsApp</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" class="form-control">
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label for="password">Kata Sandi (Min. 8 karakter)</label>
                        <input id="password" type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation">Ulangi Kata Sandi</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-full">Daftar sebagai Pembeli →</button>
            </form>

            <p style="margin:14px 0 0;font-size:13px;text-align:center">
                Ingin membuka toko kerajinan? <a href="{{ route('register.seller') }}"><b>Daftar sebagai Penjual di sini</b></a>
            </p>
        </div>
    </div>
</section>
@endsection

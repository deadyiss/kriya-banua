@extends('layouts.app')
@section('title', '404 Halaman Tidak Ditemukan | Kriya Banua')
@section('content')
<section class="sec">
    <div class="container" style="max-width:620px;text-align:center">
        <div class="card" style="padding:40px 24px">
            <span class="tag tag-amber">HTTP 404 — Tidak Ditemukan</span>
            <h1 style="color:var(--blue-900);margin:10px 0">Halaman atau produk tidak tersedia</h1>
            <p style="color:var(--muted);margin:0 0 20px">Data yang Anda cari mungkin telah dihapus atau berasal dari toko yang belum terverifikasi.</p>
            <a href="{{ route('catalog.index') }}" class="btn btn-primary">Lihat Katalog Aktif</a>
        </div>
    </div>
</section>
@endsection

@extends('layouts.app')
@section('title', '403 Akses Ditolak | Kriya Banua')
@section('content')
<section class="sec">
    <div class="container" style="max-width:620px;text-align:center">
        <div class="card" style="padding:40px 24px">
            <span class="tag tag-red">HTTP 403 — Akses Ditolak (NFR-03)</span>
            <h1 style="color:var(--blue-900);margin:10px 0">Anda tidak memiliki izin ke halaman ini</h1>
            <p style="color:var(--muted);margin:0 0 20px">{{ $exception->getMessage() ?: 'Halaman atau data yang diminta dibatasi hanya untuk peran atau pemilik yang berwenang.' }}</p>
            <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Beranda</a>
        </div>
    </div>
</section>
@endsection

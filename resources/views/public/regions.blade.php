@extends('layouts.app')

@section('title', 'Jelajahi 13 Kabupaten & Kota | Kriya Banua')

@section('content')
<section class="sec">
    <div class="container">
        <span class="tag tag-blue">Eksplorasi Geografis Kerajinan Daerah (FR-13)</span>
        <h1 style="color:var(--blue-900);margin:8px 0">Jelajahi 13 Kabupaten & Kota Kalimantan Selatan</h1>
        <p style="color:var(--muted);margin:0 0 22px;max-width:780px">
            Pilih wilayah kabupaten atau kota untuk membaca narasi kekhasan kriya lokal dan menelusuri produk buatan perajin asal daerah tersebut.
        </p>

        <div class="grid-4">
            @foreach($regions as $reg)
                <a href="{{ route('regions.show', $reg->slug) }}" class="card card-link">
                    <span class="tag {{ $reg->type === 'kota' ? 'tag-coral' : 'tag-blue' }}">{{ ucfirst($reg->type) }}</span>
                    <h2 style="font-size:17px;margin:8px 0 6px;color:var(--blue-900)">{{ $reg->name }}</h2>
                    <p style="font-size:13px;color:var(--muted);margin:0 0 12px">{{ $reg->description }}</p>
                    <span style="font-weight:800;font-size:13px;color:var(--coral-700)">Lihat {{ $reg->active_products_count }} produk →</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection

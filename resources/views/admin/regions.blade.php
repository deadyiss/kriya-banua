@extends('layouts.app')

@section('title', 'Data 13 Daerah Kalsel — Panel Admin | Kriya Banua')

@section('content')
<section class="sec">
    <div class="container">
        <span class="tag tag-blue">Manajemen Narasi 13 Kabupaten & Kota (FR-06)</span>
        <h1 style="margin:6px 0 16px;color:var(--blue-900)">Data Wilayah Jelajahi Daerah</h1>

        <div class="grid-2">
            @foreach($regions as $reg)
                <div class="card">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                        <b>{{ $reg->name }}</b>
                        <span class="tag {{ $reg->type === 'kota' ? 'tag-coral' : 'tag-blue' }}">
                            {{ ucfirst($reg->type) }} • {{ $reg->stores_count }} toko • {{ $reg->products_count }} produk
                        </span>
                    </div>
                    <form action="{{ route('admin.regions.update', $reg) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group" style="margin-bottom:10px">
                            <textarea name="description" class="form-control" rows="3" required>{{ $reg->description }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary">Simpan Deskripsi Daerah</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

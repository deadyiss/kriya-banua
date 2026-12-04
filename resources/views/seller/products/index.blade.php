@extends('layouts.app')

@section('title', 'Kelola Produk & Stok | Kriya Banua')

@section('content')
<section class="sec">
    <div class="container">
        <div class="sec-head">
            <div>
                <span class="tag tag-blue">Manajemen Produk & Stok Penjual (FR-08, FR-09)</span>
                <h1 style="margin:6px 0 0">Daftar Produk — {{ $store->name }}</h1>
            </div>
            @if($store->isVerified())
                <a href="{{ route('seller.products.create') }}" class="btn btn-primary">+ Tambah Produk Baru</a>
            @endif
        </div>

        @if(! $store->isVerified())
            <div class="alert alert-warning">Toko belum berstatus <b>verified</b>, sehingga penambahan produk baru dikunci (FR-04).</div>
        @endif

        <div class="card">
            @if($products->isEmpty())
                <p style="margin:0;color:var(--muted)">Belum ada produk pada toko ini.</p>
            @else
                <div class="table-wrap">
                    <table class="data-tbl">
                        <tr>
                            <th>Foto</th>
                            <th>Nama Produk & Daerah Asal</th>
                            <th>Harga & Berat</th>
                            <th>Perbarui Stok Cepat (FR-09)</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                        @foreach($products as $prod)
                            <tr>
                                <td style="width:68px">
                                    <img src="{{ $prod->primaryImageUrl() }}" alt="{{ $prod->name }}" style="width:54px;height:54px;border-radius:8px;object-fit:cover">
                                </td>
                                <td>
                                    <b>{{ $prod->name }}</b><br>
                                    <small style="color:var(--muted)">{{ $prod->category->name ?? '' }} • Asal: {{ $prod->region->name ?? '' }}</small>
                                </td>
                                <td>
                                    <b>Rp{{ number_format((float) $prod->price, 0, ',', '.') }}</b><br>
                                    <small style="color:var(--muted)">{{ number_format($prod->weight_gram, 0, ',', '.') }} gram</small>
                                </td>
                                <td>
                                    <form action="{{ route('seller.products.stock', $prod) }}" method="POST" style="display:flex;gap:6px;align-items:center">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="stock" value="{{ $prod->stock }}" min="0" class="form-control" style="width:82px;min-height:36px;padding:4px 8px">
                                        <button type="submit" class="btn btn-sm btn-soft">Simpan</button>
                                    </form>
                                </td>
                                <td>
                                    <span class="tag {{ $prod->is_active ? 'tag-green' : 'tag-amber' }}">
                                        {{ $prod->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="nav-row">
                                        <a href="{{ route('seller.products.edit', $prod) }}" class="btn btn-sm btn-outline">Ubah</a>
                                        <form action="{{ route('seller.products.destroy', $prod) }}" method="POST" onsubmit="return confirm('Hapus produk ini dari katalog?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>

                <div style="margin-top:18px">
                    {{ $products->links('pagination::simple-default') }}
                </div>
            @endif
        </div>
    </div>
</section>
@endsection

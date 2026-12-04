@extends('layouts.app')

@section('title', 'Master Kategori — Panel Admin | Kriya Banua')

@section('content')
<section class="sec">
    <div class="container split-checkout">
        <div class="card">
            <span class="tag tag-blue">Manajemen Kategori Kerajinan (FR-05)</span>
            <h1 style="margin:6px 0 14px;color:var(--blue-900);font-size:22px">Daftar Kategori Produk</h1>
            <p style="font-size:13px;color:var(--muted);margin:0 0 14px">
                Kategori yang sedang digunakan oleh produk dilindungi aturan integritas <code>ON DELETE RESTRICT</code> dan tidak dapat dihapus.
            </p>

            <div class="table-wrap">
                <table class="data-tbl">
                    <tr><th>Nama Kategori</th><th>Jumlah Produk</th><th>Ubah / Hapus</th></tr>
                    @foreach($categories as $cat)
                        <tr>
                            <td>
                                <form action="{{ route('admin.categories.update', $cat) }}" method="POST" style="display:flex;gap:6px">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="name" value="{{ $cat->name }}" class="form-control" style="min-height:36px" required>
                                    <button type="submit" class="btn btn-sm btn-soft">Simpan</button>
                                </form>
                            </td>
                            <td><b>{{ $cat->products_count }}</b> produk</td>
                            <td>
                                <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>

        <div class="card">
            <h2 style="font-size:18px;margin:0 0 12px;color:var(--blue-900)">Tambah Kategori Baru</h2>
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="catName">Nama Kategori</label>
                    <input id="catName" type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Contoh: Kerajinan Gerabah" required>
                </div>
                <button type="submit" class="btn btn-primary w-full">+ Simpan Kategori Baru</button>
            </form>
        </div>
    </div>
</section>
@endsection

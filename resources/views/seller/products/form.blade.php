@extends('layouts.app')

@section('title', ($product ? 'Ubah Produk' : 'Tambah Produk Baru') . ' | Kriya Banua')

@section('content')
<section class="sec">
    <div class="container" style="max-width:860px">
        <div class="card">
            <span class="tag tag-coral">Formulir Produk Multi-Foto (FR-08, FR-25)</span>
            <h1 style="margin:8px 0 16px;color:var(--blue-900);font-size:24px">
                {{ $product ? 'Ubah Produk: ' . $product->name : 'Tambah Produk Kerajinan Baru' }}
            </h1>

            <form action="{{ $product ? route('seller.products.update', $product) : route('seller.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if($product) @method('PUT') @endif

                <div class="form-group">
                    <label for="name">Nama Produk Kerajinan</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $product?->name) }}" class="form-control" required>
                </div>

                <div class="grid-3">
                    <div class="form-group">
                        <label for="price">Harga Satuan (Rp > 0)</label>
                        <input id="price" type="number" step="1" min="1" name="price" value="{{ old('price', $product ? (int) $product->price : '') }}" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="stock">Stok Tersedia (≥ 0)</label>
                        <input id="stock" type="number" min="0" name="stock" value="{{ old('stock', $product?->stock ?? 10) }}" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="weight_gram">Berat Satuan (gram > 0)</label>
                        <input id="weight_gram" type="number" min="1" name="weight_gram" value="{{ old('weight_gram', $product?->weight_gram ?? 400) }}" class="form-control" required>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="category_id">Kategori Kerajinan</label>
                        <select id="category_id" name="category_id" class="form-control" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('category_id', $product?->category_id) == $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="region_id">Daerah Asal Kerajinan (Default: Daerah Toko)</label>
                        <select id="region_id" name="region_id" class="form-control" required>
                            @foreach($regions as $reg)
                                <option value="{{ $reg->id }}" @selected(old('region_id', $product?->region_id ?? $store->region_id) == $reg->id)>
                                    {{ $reg->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi Lengkap Bahan, Ukuran, dan Motif</label>
                    <textarea id="description" name="description" class="form-control" required>{{ old('description', $product?->description) }}</textarea>
                </div>

                @if($product && $product->images->isNotEmpty())
                    <div class="form-group">
                        <label>Galeri Foto Saat Ini (Pilih Foto Utama — FR-25)</label>
                        <div class="grid-4">
                            @foreach($product->images as $img)
                                <div class="card" style="padding:10px;text-align:center">
                                    <img src="{{ $img->url() }}" alt="Foto" style="width:100%;aspect-ratio:1/1;object-fit:cover;border-radius:8px;margin-bottom:6px">
                                    <label style="font-size:12px;display:flex;align-items:center;justify-content:center;gap:5px">
                                        <input type="radio" name="primary_image_id" value="{{ $img->id }}" @checked($img->is_primary)> Foto Utama
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="form-group">
                    <label for="images">{{ $product ? 'Tambah Foto Baru (Opsional, JPG/PNG/WebP maks. 2 MB per foto)' : 'Unggah Foto Produk (Wajib 1–5 foto, JPG/PNG/WebP maks. 2 MB)' }}</label>
                    <input id="images" type="file" name="images[]" multiple accept=".jpg,.jpeg,.png,.webp" class="form-control" {{ $product ? '' : 'required' }}>
                </div>

                <label style="display:flex;align-items:center;gap:8px;font-size:13.5px;margin-bottom:16px">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product?->is_active ?? true))>
                    Tampilkan produk ini secara aktif di katalog publik
                </label>

                <div class="nav-row">
                    <button type="submit" class="btn btn-primary">{{ $product ? 'Simpan Perubahan Produk' : 'Simpan Produk ke Katalog' }}</button>
                    <a href="{{ route('seller.products.index') }}" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
